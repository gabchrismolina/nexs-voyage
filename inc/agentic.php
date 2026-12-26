<?php
/**
 * Agentic showcase: the live agent graph in the Agents section.
 *
 * The nexs-agentic orchestrator (a Docker stack on the owner's machine) pushes a
 * snapshot of its agents and jobs here every few seconds while it runs. This file
 * checks the push, keeps only the fields the graph draws, and writes them to
 * uploads/nexs-agentic/live.json. The Agents section reads that file (assets/js/agentic.js),
 * so it still shows the last snapshot while the machine is off. An offline snapshot
 * (sent as the orchestrator stops) can't check the LLMs, so each agent keeps the last
 * sign-in and usage an online one reported.
 *
 * Setup: put the orchestrator's NEXS_SHOWCASE_SECRET in wp-config.php:
 *   define( 'NEXS_AGENTIC_SECRET', '…' );
 * Without it the endpoint refuses every push.
 *
 * Endpoint: POST /?rest_route=/nexs-agentic/v1/snapshot
 *   X-Nexs-Timestamp: unix seconds
 *   X-Nexs-Signature: sha256=<hex HMAC-SHA256 of "<timestamp>.<body>">
 *
 * @package Voyage
 */

defined( 'ABSPATH' ) || exit;

/** A snapshot older than this (seconds) counts as offline, even without the orchestrator saying so. */
define( 'VOYAGE_AGENTS_LIVE_SECONDS', 90 );

/**
 * Agents in the order the graph uses, with their display names.
 *
 * @return array
 */
function voyage_agents() {
	return array(
		'lead'       => 'Lead',
		'researcher' => 'Researcher',
		'designer'   => 'Designer',
		'developer'  => 'Web App Builder',
		'mobile'     => 'Mobile App Builder',
		'tester'     => 'Tester',
	);
}

/**
 * Where the snapshot lives.
 *
 * @return array{path: string, url: string}
 */
function voyage_agents_file() {
	$up = wp_upload_dir( null, false );
	return array(
		'path' => trailingslashit( $up['basedir'] ) . 'nexs-agentic/live.json',
		'url'  => trailingslashit( $up['baseurl'] ) . 'nexs-agentic/live.json',
	);
}

/**
 * The last snapshot, or null before the first push.
 *
 * @return array|null
 */
function voyage_agents_snapshot() {
	$file = voyage_agents_file()['path'];
	if ( ! is_readable( $file ) ) {
		return null;
	}
	$data = json_decode( (string) file_get_contents( $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local file.
	return is_array( $data ) ? $data : null;
}

/**
 * Whether the Agents section, with the live agent graph, is shown.
 *
 * @return bool
 */
function voyage_agents_enabled() {
	return (bool) voyage_mod( 'show_agents' );
}

add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'nexs-agentic/v1',
			'/snapshot',
			array(
				'methods'             => 'POST',
				'callback'            => 'voyage_agents_receive',
				'permission_callback' => 'voyage_agents_verify',
			)
		);
	}
);

/**
 * Checks the push's signature and age.
 *
 * @param WP_REST_Request $request The push.
 * @return true|WP_Error
 */
function voyage_agents_verify( $request ) {
	if ( ! defined( 'NEXS_AGENTIC_SECRET' ) || strlen( (string) NEXS_AGENTIC_SECRET ) < 32 ) {
		return new WP_Error( 'nexs_agentic_off', 'NEXS_AGENTIC_SECRET is not set in wp-config.php.', array( 'status' => 503 ) );
	}
	$body = (string) $request->get_body();
	if ( strlen( $body ) > 65536 ) {
		return new WP_Error( 'nexs_agentic_size', 'Snapshot too large.', array( 'status' => 413 ) );
	}
	$ts  = (string) $request->get_header( 'x_nexs_timestamp' );
	$sig = (string) $request->get_header( 'x_nexs_signature' );
	if ( ! ctype_digit( $ts ) || abs( time() - (int) $ts ) > 300 ) {
		return new WP_Error( 'nexs_agentic_time', 'Missing or stale timestamp.', array( 'status' => 401 ) );
	}
	$want = 'sha256=' . hash_hmac( 'sha256', $ts . '.' . $body, (string) NEXS_AGENTIC_SECRET );
	if ( ! hash_equals( $want, $sig ) ) {
		return new WP_Error( 'nexs_agentic_signature', 'Bad signature.', array( 'status' => 401 ) );
	}
	// Refuse a replay of an older push, so the graph never steps back in time.
	if ( (int) $ts < (int) get_option( 'voyage_agents_last_ts', 0 ) ) {
		return new WP_Error( 'nexs_agentic_replay', 'Older than the last snapshot.', array( 'status' => 409 ) );
	}
	return true;
}

/**
 * The LLM behind an agent's CLI, from a snapshot: its sign-in, the CLI version, when a
 * usage-limit pause ends, and subscription usage when the CLI reports it.
 *
 * @param mixed    $in   The agent's llm object from the snapshot.
 * @param callable $pick Whitelist helper from voyage_agents_receive().
 * @param callable $time ISO time helper from voyage_agents_receive().
 * @return array
 */
function voyage_agents_llm( $in, $pick, $time ) {
	$in  = is_array( $in ) ? $in : array();
	$out = array( 'auth' => $pick( $in['auth'] ?? '', array( 'signed in', 'signed out', 'unknown' ), 'unknown' ) );
	if ( ! empty( $in['cliVersion'] ) && is_string( $in['cliVersion'] ) ) {
		$out['cliVersion'] = mb_substr( sanitize_text_field( $in['cliVersion'] ), 0, 40 );
	}
	$paused = $time( $in['pausedUntil'] ?? null );
	if ( $paused ) {
		$out['pausedUntil'] = $paused;
	}
	if ( is_array( $in['usage'] ?? null ) && is_numeric( $in['usage']['pct'] ?? null ) ) {
		$out['usage'] = array( 'pct' => max( 0, min( 100, (int) round( (float) $in['usage']['pct'] ) ) ) );
		$resets       = $time( $in['usage']['resetsAt'] ?? null );
		if ( $resets ) {
			$out['usage']['resetsAt'] = $resets;
		}
	}
	return $out;
}

/**
 * Keeps only what the graph draws, cleaned, and writes it to the snapshot file.
 *
 * @param WP_REST_Request $request The push (already verified).
 * @return WP_REST_Response|WP_Error
 */
function voyage_agents_receive( $request ) {
	$in = json_decode( (string) $request->get_body(), true );
	if ( ! is_array( $in ) || ! isset( $in['agents'], $in['jobs'] ) || ! is_array( $in['agents'] ) || ! is_array( $in['jobs'] ) ) {
		return new WP_Error( 'nexs_agentic_shape', 'Not a snapshot.', array( 'status' => 400 ) );
	}
	$ids    = array_keys( voyage_agents() );
	$pick   = function ( $value, $allowed, $fallback ) {
		return in_array( $value, $allowed, true ) ? $value : $fallback;
	};
	$time   = function ( $value ) {
		$t = is_string( $value ) ? strtotime( $value ) : false;
		return $t ? gmdate( 'c', $t ) : null;
	};
	$count  = function ( $value ) {
		return is_numeric( $value ) ? max( 0, min( 1000000, (int) $value ) ) : 0;
	};

	$agents = array();
	foreach ( $in['agents'] as $a ) {
		if ( ! is_array( $a ) || ! in_array( $a['id'] ?? '', $ids, true ) ) {
			continue;
		}
		$agents[ $a['id'] ] = array(
			'id'     => $a['id'],
			'cli'    => $pick( $a['cli'] ?? '', array( 'Claude Code', 'Codex' ), '' ),
			'state'  => $pick( $a['state'] ?? '', array( 'idle', 'queued', 'working', 'failed' ), 'idle' ),
			'worker' => $pick( $a['worker'] ?? '', array( 'idle', 'working', 'paused', 'signed out', 'offline' ), 'offline' ),
			'queued' => $count( $a['queued'] ?? 0 ),
			'active' => $count( $a['active'] ?? 0 ),
			'done'   => $count( $a['done'] ?? 0 ),
			'llm'    => voyage_agents_llm( $a['llm'] ?? null, $pick, $time ),
		);
	}

	$jobs = array();
	// Rows, not requests: each request comes with all its steps (nexs-agentic sends the newest 5, up to 13 rows each).
	foreach ( array_slice( $in['jobs'], 0, 100 ) as $j ) {
		if ( ! is_array( $j ) || ! in_array( $j['agent'] ?? '', $ids, true ) ) {
			continue;
		}
		$job = array(
			'id'        => $count( $j['id'] ?? 0 ),
			'title'     => mb_substr( sanitize_text_field( (string) ( $j['title'] ?? '' ) ), 0, 120 ),
			'agent'     => $j['agent'],
			'state'     => $pick( $j['state'] ?? '', array( 'queued', 'running', 'done', 'failed' ), 'queued' ),
			'createdAt' => $time( $j['createdAt'] ?? null ),
		);
		if ( ! empty( $j['parentId'] ) ) {
			$job['parentId'] = $count( $j['parentId'] );
			$job['step']     = $count( $j['step'] ?? 0 );
		}
		foreach ( array( 'startedAt', 'finishedAt' ) as $k ) {
			$t = $time( $j[ $k ] ?? null );
			if ( $t ) {
				$job[ $k ] = $t;
			}
		}
		$jobs[] = $job;
	}

	// Offline, nothing checked the LLMs: keep the last sign-in and usage that was checked.
	if ( empty( $in['online'] ) ) {
		$prev = voyage_agents_snapshot();
		foreach ( (array) ( $prev['agents'] ?? array() ) as $p ) {
			$id = $p['id'] ?? '';
			if ( isset( $agents[ $id ] ) && 'unknown' === ( $agents[ $id ]['llm']['auth'] ?? 'unknown' ) && is_array( $p['llm'] ?? null ) && 'unknown' !== ( $p['llm']['auth'] ?? 'unknown' ) ) {
				$agents[ $id ]['llm'] = $p['llm'];
			}
		}
	}

	$totals = is_array( $in['totals'] ?? null ) ? $in['totals'] : array();
	$out    = array(
		'v'          => 1,
		'sentAt'     => $time( $in['sentAt'] ?? null ) ?: gmdate( 'c' ),
		'receivedAt' => gmdate( 'c' ),
		'online'     => ! empty( $in['online'] ),
		'agents'     => array_values( $agents ),
		'jobs'       => $jobs,
		'totals'     => array(
			'jobs'   => $count( $totals['jobs'] ?? 0 ),
			'done'   => $count( $totals['done'] ?? 0 ),
			'failed' => $count( $totals['failed'] ?? 0 ),
		),
	);

	$file = voyage_agents_file()['path'];
	if ( ! wp_mkdir_p( dirname( $file ) ) ) {
		return new WP_Error( 'nexs_agentic_write', 'Cannot create the snapshot folder.', array( 'status' => 500 ) );
	}
	// Write then rename, so a reader never sees half a file.
	$tmp = $file . '.' . wp_generate_password( 8, false ) . '.tmp';
	if ( false === file_put_contents( $tmp, wp_json_encode( $out ) ) || ! rename( $tmp, $file ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions -- local file.
		@unlink( $tmp ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged, WordPress.WP.AlternativeFunctions.unlink_unlink
		return new WP_Error( 'nexs_agentic_write', 'Cannot write the snapshot.', array( 'status' => 500 ) );
	}
	update_option( 'voyage_agents_last_ts', (int) $request->get_header( 'x_nexs_timestamp' ), false );

	return new WP_REST_Response( array( 'ok' => true ), 200 );
}

/**
 * Scripts for the agent graph, on the front page only.
 */
function voyage_agents_assets() {
	if ( ! is_front_page() || ! voyage_agents_enabled() ) {
		return;
	}
	wp_enqueue_script(
		'voyage-agentic',
		get_template_directory_uri() . '/assets/js/agentic.js',
		array(),
		VOYAGE_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'voyage_agents_assets', 20 );
