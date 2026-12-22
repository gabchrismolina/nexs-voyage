<?php
/**
 * Access requests: "Request access" on a finished job in the Agents section.
 *
 * The visitor's form (template-parts/section-agents.php, assets/js/agentic.js) posts to
 * /nexs-agentic/v1/access-request. Each request is kept as a private "voyage_request" post,
 * reviewed under Voyage → Requests (Pending, Approved or Declined), and emailed to the
 * address set under Voyage → Settings (the site admin email when that is empty).
 * Only administrators can see them; they are never shown on the site.
 *
 * @package Voyage
 */

defined( 'ABSPATH' ) || exit;

/** At most this many requests an hour from one address. */
define( 'VOYAGE_ACCESS_PER_HOUR', 5 );

/** The admin list of requests, which is also the Voyage menu's own page. */
define( 'VOYAGE_REQUESTS_MENU', 'edit.php?post_type=voyage_request' );

/**
 * Review states, in the order they are offered.
 *
 * @return array
 */
function voyage_request_states() {
	return array(
		'pending'  => __( 'Pending', 'nexs-voyage' ),
		'approved' => __( 'Approved', 'nexs-voyage' ),
		'declined' => __( 'Declined', 'nexs-voyage' ),
	);
}

/**
 * Where request emails go: Voyage → Settings, else the site admin email.
 *
 * @return string
 */
function voyage_requests_email() {
	$to = sanitize_email( (string) get_option( 'voyage_requests_email', '' ) );
	return is_email( $to ) ? $to : (string) get_option( 'admin_email' );
}

/* ── the post type ─────────────────────────────────────────────────── */

add_action(
	'init',
	function () {
		// Administrators only, and nobody adds one by hand: they come in from the form.
		$admin = 'manage_options';
		register_post_type(
			'voyage_request',
			array(
				'labels'              => array(
					'name'               => __( 'Requests', 'nexs-voyage' ),
					'singular_name'      => __( 'Request', 'nexs-voyage' ),
					'all_items'          => __( 'Requests', 'nexs-voyage' ),
					'edit_item'          => __( 'Edit request', 'nexs-voyage' ),
					'search_items'       => __( 'Search requests', 'nexs-voyage' ),
					'not_found'          => __( 'No requests yet.', 'nexs-voyage' ),
					'not_found_in_trash' => __( 'No requests in the trash.', 'nexs-voyage' ),
					'menu_name'          => __( 'Requests', 'nexs-voyage' ),
				),
				'public'              => false,
				'publicly_queryable'  => false,
				'exclude_from_search' => true,
				'show_in_nav_menus'   => false,
				'show_in_rest'        => false,
				'show_ui'             => true,
				'show_in_menu'        => VOYAGE_REQUESTS_MENU,
				'supports'            => false,
				'rewrite'             => false,
				'query_var'           => false,
				'map_meta_cap'        => false,
				'capabilities'        => array(
					'edit_post'              => $admin,
					'read_post'              => $admin,
					'delete_post'            => $admin,
					'edit_posts'             => $admin,
					'edit_others_posts'      => $admin,
					'edit_private_posts'     => $admin,
					'edit_published_posts'   => $admin,
					'delete_posts'           => $admin,
					'delete_others_posts'    => $admin,
					'delete_private_posts'   => $admin,
					'delete_published_posts' => $admin,
					'publish_posts'          => $admin,
					'read_private_posts'     => $admin,
					'create_posts'           => 'do_not_allow',
				),
			)
		);
	}
);

/* ── the form's endpoint ───────────────────────────────────────────── */

add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'nexs-agentic/v1',
			'/access-request',
			array(
				'methods'             => 'POST',
				'callback'            => 'voyage_access_request',
				'permission_callback' => '__return_true', // Public form: checked in the callback.
				'args'                => array(
					'job'     => array(
						'type'     => 'integer',
						'required' => true,
						'minimum'  => 1,
					),
					'name'    => array(
						'type'     => 'string',
						'required' => true,
					),
					'email'   => array(
						'type'     => 'string',
						'required' => true,
					),
					'message' => array(
						'type'    => 'string',
						'default' => '',
					),
					'website' => array(
						'type'    => 'string',
						'default' => '',
					),
				),
			)
		);
	}
);

/**
 * A visitor asks for access to a finished request: saved as a pending request and emailed.
 *
 * @param WP_REST_Request $request Name, email, optional message and the job's id.
 * @return WP_REST_Response|WP_Error
 */
function voyage_access_request( $request ) {
	// The hidden "website" field is left empty by people; a bot that fills it is thanked and ignored.
	if ( '' !== trim( (string) $request['website'] ) ) {
		return new WP_REST_Response( array( 'ok' => true ), 200 );
	}

	$name    = mb_substr( sanitize_text_field( (string) $request['name'] ), 0, 100 );
	$email   = sanitize_email( mb_substr( (string) $request['email'], 0, 190 ) );
	$message = mb_substr( sanitize_textarea_field( (string) $request['message'] ), 0, 2000 );
	if ( '' === $name || ! is_email( $email ) ) {
		return new WP_Error( 'voyage_access_invalid', __( 'Please enter your full name and a valid email address.', 'nexs-voyage' ), array( 'status' => 400 ) );
	}

	// Only a finished request (not a worker step) in the current snapshot; its title comes from there, never from the visitor.
	$job = null;
	foreach ( (array) ( voyage_agents_snapshot()['jobs'] ?? array() ) as $j ) {
		if ( (int) ( $j['id'] ?? 0 ) === (int) $request['job'] ) {
			$job = $j;
			break;
		}
	}
	if ( ! $job || 'done' !== ( $job['state'] ?? '' ) || ! empty( $job['parentId'] ) ) {
		return new WP_Error( 'voyage_access_job', __( 'That job has left the list. Please pick one that is shown now.', 'nexs-voyage' ), array( 'status' => 404 ) );
	}

	$ip   = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$slot = 'voyage_access_' . md5( $ip );
	$seen = (int) get_transient( $slot );
	if ( $seen >= VOYAGE_ACCESS_PER_HOUR ) {
		return new WP_Error( 'voyage_access_busy', __( 'Too many requests from your network. Please try again in an hour.', 'nexs-voyage' ), array( 'status' => 429 ) );
	}
	set_transient( $slot, $seen + 1, HOUR_IN_SECONDS );

	$label = '#' . (int) $job['id'];
	$title = (string) ( $job['title'] ?? '' );

	// Name as the title and the message as the content; the excerpt holds the email and job so the list's search finds them.
	$id = wp_insert_post(
		array(
			'post_type'    => 'voyage_request',
			'post_status'  => 'private',
			'post_title'   => $name,
			'post_content' => $message,
			'post_excerpt' => $email . ' · ' . $label . ' ' . $title,
			'meta_input'   => array(
				'_voyage_email'     => $email,
				'_voyage_job'       => $label,
				'_voyage_job_title' => $title,
				'_voyage_state'     => 'pending',
			),
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		return new WP_Error( 'voyage_access_save', __( 'The request couldn’t be sent. Please try again in a moment.', 'nexs-voyage' ), array( 'status' => 500 ) );
	}

	$site   = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	$reply  = str_replace( array( '"', '<', '>', ',', ';' ), '', $name );
	$mailed = wp_mail(
		voyage_requests_email(),
		/* translators: 1: site name, 2: job number such as "#12", 3: job title. */
		sprintf( __( '[%1$s] Access request: %2$s %3$s', 'nexs-voyage' ), $site, $label, $title ),
		implode(
			"\n",
			array(
				'Job: ' . $label . ' — ' . $title,
				'Name: ' . $name,
				'Email: ' . $email,
				'',
				'' !== $message ? $message : '(no message)',
				'',
				'Review it: ' . admin_url( 'post.php?post=' . $id . '&action=edit' ),
			)
		),
		array( 'Reply-To: ' . $reply . ' <' . $email . '>' )
	);
	update_post_meta( $id, '_voyage_mailed', $mailed ? 1 : 0 );

	return new WP_REST_Response( array( 'ok' => true ), 200 );
}

/* ── Voyage menu: Requests and Settings ────────────────────────────── */

/**
 * The Voyage mark (a V with a dotted trail) as a menu icon. Filled shapes, so WordPress can recolor it.
 *
 * @return string A data URI.
 */
function voyage_menu_icon() {
	$svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" width="20" height="20" fill="black"><path d="M2.03 3.76L8.93 17.33A1.2 1.2 0 0 0 11.07 16.24L4.17 2.67A1.2 1.2 0 0 0 2.03 3.76Z"/><circle cx="11.73" cy="13.39" r="1"/><circle cx="13.45" cy="10.00" r="1"/><circle cx="15.18" cy="6.61" r="1"/><path fill-rule="evenodd" d="M14.80 3.21a2.1 2.1 0 1 0 4.2 0a2.1 2.1 0 1 0 -4.2 0zM16.05 3.21a0.85 0.85 0 1 1 1.7 0a0.85 0.85 0 1 1 -1.7 0z"/></svg>';
	return 'data:image/svg+xml;base64,' . base64_encode( $svg ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode -- a menu icon.
}


add_action(
	'admin_menu',
	function () {
		// The menu opens the requests list; the post type adds "Requests" under it (at priority 10).
		add_menu_page(
			__( 'Requests', 'nexs-voyage' ),
			__( 'Voyage', 'nexs-voyage' ),
			'manage_options',
			VOYAGE_REQUESTS_MENU,
			'',
			voyage_menu_icon(),
			61
		);
	},
	9
);

add_action(
	'admin_menu',
	function () {
		add_submenu_page(
			VOYAGE_REQUESTS_MENU,
			__( 'Voyage settings', 'nexs-voyage' ),
			__( 'Settings', 'nexs-voyage' ),
			'manage_options',
			'voyage-settings',
			'voyage_settings_page'
		);

		// A count of pending requests beside "Requests", as WordPress does for comments.
		global $submenu;
		$pending = voyage_requests_pending();
		if ( $pending && ! empty( $submenu[ VOYAGE_REQUESTS_MENU ] ) ) {
			foreach ( $submenu[ VOYAGE_REQUESTS_MENU ] as $i => $item ) {
				if ( VOYAGE_REQUESTS_MENU === $item[2] ) {
					$submenu[ VOYAGE_REQUESTS_MENU ][ $i ][0] .= ' <span class="awaiting-mod"><span class="pending-count">' . (int) $pending . '</span></span>'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- adding the count badge.
				}
			}
		}
	},
	11
);

/**
 * How many requests still wait for a review (trash not counted).
 *
 * @return int
 */
function voyage_requests_pending() {
	$q = new WP_Query(
		array(
			'post_type'              => 'voyage_request',
			'post_status'            => 'private',
			'meta_key'               => '_voyage_state', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- a handful of rows.
			'meta_value'             => 'pending', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			'fields'                 => 'ids',
			'posts_per_page'         => 1,
			'no_found_rows'          => false,
			'update_post_meta_cache' => false,
		)
	);
	return (int) $q->found_posts;
}

add_action(
	'admin_init',
	function () {
		register_setting(
			'voyage_settings',
			'voyage_requests_email',
			array(
				'type'              => 'string',
				'default'           => '',
				'sanitize_callback' => function ( $value ) {
					$value = sanitize_email( (string) $value );
					return is_email( $value ) ? $value : '';
				},
			)
		);
	}
);

/**
 * Voyage → Settings.
 */
function voyage_settings_page() {
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Voyage settings', 'nexs-voyage' ); ?></h1>
		<form method="post" action="options.php">
			<?php settings_fields( 'voyage_settings' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="voyage_requests_email"><?php esc_html_e( 'Send requests to', 'nexs-voyage' ); ?></label></th>
					<td>
						<input type="email" class="regular-text" id="voyage_requests_email" name="voyage_requests_email" value="<?php echo esc_attr( get_option( 'voyage_requests_email', '' ) ); ?>" placeholder="<?php echo esc_attr( get_option( 'admin_email' ) ); ?>">
						<p class="description"><?php esc_html_e( 'Each "Request access" from the Agents section is emailed here. Leave it empty to use the site admin email.', 'nexs-voyage' ); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/* ── the Requests list ─────────────────────────────────────────────── */

add_filter(
	'manage_voyage_request_posts_columns',
	function () {
		return array(
			'cb'       => '<input type="checkbox">',
			'title'    => __( 'Name', 'nexs-voyage' ),
			'v_email'  => __( 'Email', 'nexs-voyage' ),
			'v_job'    => __( 'Job', 'nexs-voyage' ),
			'v_state'  => __( 'Status', 'nexs-voyage' ),
			'v_mailed' => __( 'Emailed', 'nexs-voyage' ),
			'v_date'   => __( 'Received', 'nexs-voyage' ),
		);
	}
);

add_filter(
	'manage_edit-voyage_request_sortable_columns',
	function () {
		return array(
			'title'  => 'title',
			'v_date' => array( 'date', true ),
		);
	}
);

add_action(
	'manage_voyage_request_posts_custom_column',
	function ( $column, $id ) {
		switch ( $column ) {
			case 'v_email':
				$email = (string) get_post_meta( $id, '_voyage_email', true );
				printf( '<a href="%s">%s</a>', esc_url( 'mailto:' . $email ), esc_html( $email ) );
				break;
			case 'v_job':
				echo '<strong>' . esc_html( (string) get_post_meta( $id, '_voyage_job', true ) ) . '</strong> ' . esc_html( (string) get_post_meta( $id, '_voyage_job_title', true ) );
				break;
			case 'v_state':
				$states = voyage_request_states();
				$state  = (string) get_post_meta( $id, '_voyage_state', true );
				echo esc_html( $states[ $state ] ?? $states['pending'] );
				break;
			case 'v_mailed':
				echo get_post_meta( $id, '_voyage_mailed', true ) ? esc_html__( 'yes', 'nexs-voyage' ) : esc_html__( 'failed', 'nexs-voyage' );
				break;
			case 'v_date':
				echo esc_html( get_the_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $id ) );
				break;
		}
	},
	10,
	2
);

// No "Private" after each name: every request is private.
add_filter(
	'display_post_states',
	function ( $states, $post ) {
		return 'voyage_request' === $post->post_type ? array() : $states;
	},
	10,
	2
);

// Open and Trash only: no Quick Edit or bulk edit.
add_filter(
	'post_row_actions',
	function ( $actions, $post ) {
		if ( 'voyage_request' === $post->post_type ) {
			unset( $actions['inline hide-if-no-js'] );
			if ( isset( $actions['edit'] ) ) {
				$actions['edit'] = sprintf( '<a href="%s">%s</a>', esc_url( get_edit_post_link( $post->ID ) ), esc_html__( 'Open', 'nexs-voyage' ) );
			}
		}
		return $actions;
	},
	10,
	2
);
add_filter(
	'bulk_actions-edit-voyage_request',
	function ( $actions ) {
		unset( $actions['edit'] );
		return $actions;
	}
);

// Views by review state, in place of WordPress's post statuses.
add_filter(
	'views_edit-voyage_request',
	function ( $views ) {
		$base  = admin_url( VOYAGE_REQUESTS_MENU );
		$now   = isset( $_GET['voyage_state'] ) ? sanitize_key( wp_unslash( $_GET['voyage_state'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- a list filter.
		$trash = isset( $views['trash'] ) ? $views['trash'] : null;
		$all   = wp_count_posts( 'voyage_request' );
		$out   = array(
			'all' => sprintf(
				'<a href="%s"%s>%s <span class="count">(%d)</span></a>',
				esc_url( $base ),
				'' === $now && empty( $_GET['post_status'] ) ? ' class="current" aria-current="page"' : '', // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				esc_html__( 'All', 'nexs-voyage' ),
				(int) ( $all->private ?? 0 )
			),
		);
		foreach ( voyage_request_states() as $key => $label ) {
			$n = ( new WP_Query(
				array(
					'post_type'      => 'voyage_request',
					'post_status'    => 'private',
					'meta_key'       => '_voyage_state', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
					'meta_value'     => $key, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
					'fields'         => 'ids',
					'posts_per_page' => 1,
				)
			) )->found_posts;
			$out[ $key ] = sprintf(
				'<a href="%s"%s>%s <span class="count">(%d)</span></a>',
				esc_url( add_query_arg( 'voyage_state', $key, $base ) ),
				$now === $key ? ' class="current" aria-current="page"' : '',
				esc_html( $label ),
				(int) $n
			);
		}
		if ( $trash ) {
			$out['trash'] = $trash;
		}
		return $out;
	}
);

add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( ! is_admin() || ! $q->is_main_query() || 'voyage_request' !== $q->get( 'post_type' ) ) {
			return;
		}
		$state = isset( $_GET['voyage_state'] ) ? sanitize_key( wp_unslash( $_GET['voyage_state'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- a list filter.
		if ( isset( voyage_request_states()[ $state ] ) ) {
			$q->set( 'meta_key', '_voyage_state' ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			$q->set( 'meta_value', $state ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		}
	}
);

/* ── one request ───────────────────────────────────────────────────── */

add_action(
	'add_meta_boxes_voyage_request',
	function () {
		remove_meta_box( 'submitdiv', 'voyage_request', 'side' );
		remove_meta_box( 'slugdiv', 'voyage_request', 'normal' );
		add_meta_box( 'voyage_request_details', __( 'Request', 'nexs-voyage' ), 'voyage_request_details_box', 'voyage_request', 'normal', 'high' );
		add_meta_box( 'voyage_request_activity', __( 'Activity', 'nexs-voyage' ), 'voyage_request_activity_box', 'voyage_request', 'normal', 'default' );
		add_meta_box( 'voyage_request_review', __( 'Review', 'nexs-voyage' ), 'voyage_request_review_box', 'voyage_request', 'side', 'high' );
	}
);

/**
 * A request's date in the edit screen's format, such as "Dec 22, 2026 11:37 am".
 *
 * @param int|WP_Post $post   The request.
 * @param bool        $year   Whether to show the year.
 * @return string
 */
function voyage_request_when( $post, $year = true ) {
	return (string) get_the_date( $year ? 'M j, Y g:i a' : 'M j, g:i a', $post );
}

/**
 * The access email the reviewer sends on approval: what was last typed, else a draft.
 *
 * @param WP_Post $post The request.
 * @return array Subject and body.
 */
function voyage_request_access_draft( $post ) {
	$job     = (string) get_post_meta( $post->ID, '_voyage_job', true );
	$subject = (string) get_post_meta( $post->ID, '_voyage_access_subject', true );
	$body    = (string) get_post_meta( $post->ID, '_voyage_access_body', true );
	if ( '' === $subject ) {
		/* translators: %s: job number such as "#12". */
		$subject = sprintf( __( 'Your access to job %s', 'nexs-voyage' ), $job );
	}
	if ( '' === $body ) {
		$first = strtok( $post->post_title, ' ' );
		$me    = wp_get_current_user();
		$sign  = '' !== (string) $me->first_name ? $me->first_name : $me->display_name;
		$body  = sprintf(
			/* translators: 1: visitor's first name, 2: job number such as "#12", 3: reviewer's name. */
			__( "Hi %1\$s,\n\nYour request is approved. Here is the result for job %2\$s:\n[link]\n\n%3\$s", 'nexs-voyage' ),
			false !== $first ? $first : $post->post_title,
			$job,
			$sign
		);
	}
	return array( $subject, $body );
}

/**
 * What the visitor sent, read-only.
 *
 * @param WP_Post $post The request.
 */
function voyage_request_details_box( $post ) {
	$email = (string) get_post_meta( $post->ID, '_voyage_email', true );
	$rows  = array(
		__( 'Name', 'nexs-voyage' )    => esc_html( $post->post_title ),
		__( 'Email', 'nexs-voyage' )   => sprintf( '<a href="%s">%s</a>', esc_url( 'mailto:' . $email ), esc_html( $email ) ),
		__( 'Job', 'nexs-voyage' )     => sprintf( '<a href="%s">%s</a> ', esc_url( home_url( '/#agents' ) ), esc_html( (string) get_post_meta( $post->ID, '_voyage_job', true ) ) ) . esc_html( (string) get_post_meta( $post->ID, '_voyage_job_title', true ) ),
		__( 'Message', 'nexs-voyage' ) => '' !== $post->post_content
			? '<div class="v-rq-msg">' . nl2br( esc_html( $post->post_content ) ) . '</div>'
			: '<em>' . esc_html__( 'No message', 'nexs-voyage' ) . '</em>',
	);
	echo '<table class="v-rq-ft" role="presentation"><tbody>';
	foreach ( $rows as $label => $html ) {
		echo '<tr><th scope="row">' . esc_html( $label ) . '</th><td>' . $html . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- each value escaped above.
	}
	echo '</tbody></table>';
}

/**
 * Received, the email to you, and the access email to the visitor.
 *
 * @param WP_Post $post The request.
 */
function voyage_request_activity_box( $post ) {
	$mailed = (bool) get_post_meta( $post->ID, '_voyage_mailed', true );
	$sent   = (int) get_post_meta( $post->ID, '_voyage_access_sent', true );
	$failed = (int) get_post_meta( $post->ID, '_voyage_access_failed', true );
	$format = 'M j, Y g:i a';
	if ( $sent ) {
		$access = array( 'is-ok', wp_date( $format, $sent ) );
	} elseif ( $failed ) {
		$access = array( 'is-bad', __( 'Failed', 'nexs-voyage' ) );
	} else {
		$access = array( 'is-none', __( 'Not sent', 'nexs-voyage' ) );
	}
	echo '<ul class="v-rq-act">';
	printf(
		'<li><span class="v-rq-dot is-ok"></span>%s<span class="v-rq-when">%s</span></li>',
		esc_html__( 'Received', 'nexs-voyage' ),
		esc_html( voyage_request_when( $post ) )
	);
	printf(
		'<li><span class="v-rq-dot %1$s"></span>%2$s<span class="v-rq-when %1$s">%3$s</span></li>',
		$mailed ? 'is-ok' : 'is-bad',
		esc_html__( 'Notification to you', 'nexs-voyage' ),
		$mailed ? esc_html__( 'Sent', 'nexs-voyage' ) : esc_html__( 'Failed', 'nexs-voyage' )
	);
	printf(
		'<li class="%1$s"><span class="v-rq-dot %2$s" data-rq-dot></span>%3$s<span class="v-rq-when %2$s" data-rq-access data-idle="%4$s" data-soon="%5$s">%4$s</span></li>',
		'is-none' === $access[0] ? 'is-muted' : '',
		esc_attr( $access[0] ),
		esc_html__( 'Access email to visitor', 'nexs-voyage' ),
		esc_attr( $access[1] ),
		esc_attr__( 'Sends on save', 'nexs-voyage' )
	);
	echo '</ul>';
}

/**
 * Status, the access email when approving, a reply link, Trash and Save.
 *
 * @param WP_Post $post The request.
 */
function voyage_request_review_box( $post ) {
	$states = voyage_request_states();
	$state  = (string) get_post_meta( $post->ID, '_voyage_state', true );
	$state  = isset( $states[ $state ] ) ? $state : 'pending';
	$email  = (string) get_post_meta( $post->ID, '_voyage_email', true );
	$sent   = (int) get_post_meta( $post->ID, '_voyage_access_sent', true );
	$labels = array(
		'pending'  => __( 'Save', 'nexs-voyage' ),
		'approved' => __( 'Approve and send', 'nexs-voyage' ),
		'approve'  => __( 'Approve', 'nexs-voyage' ),
		'declined' => __( 'Decline', 'nexs-voyage' ),
	);
	list( $subject, $body ) = voyage_request_access_draft( $post );

	wp_nonce_field( 'voyage_request_review', 'voyage_request_nonce' );

	echo '<div class="v-rq-row"><label for="voyage-state">' . esc_html__( 'Status:', 'nexs-voyage' ) . '</label><select id="voyage-state" name="voyage_state" data-rq-state>';
	foreach ( $states as $key => $label ) {
		printf( '<option value="%s"%s>%s</option>', esc_attr( $key ), selected( $state, $key, false ), esc_html( $label ) );
	}
	echo '</select></div>';

	echo '<div class="v-rq-row">' . esc_html__( 'Received:', 'nexs-voyage' ) . ' <strong>' . esc_html( voyage_request_when( $post, false ) ) . '</strong></div>';

	printf( '<div class="v-rq-send" data-rq-send%s>', 'approved' === $state ? '' : ' hidden' );
	printf(
		'<label class="v-rq-check"><input type="checkbox" name="voyage_send" value="1" data-rq-check%s> %s</label>',
		checked( ! $sent, true, false ),
		esc_html__( 'Email access to the visitor', 'nexs-voyage' )
	);
	printf( '<input type="text" class="widefat" name="voyage_subject" value="%s" aria-label="%s" maxlength="200">', esc_attr( $subject ), esc_attr__( 'Email subject', 'nexs-voyage' ) );
	printf( '<textarea class="widefat" name="voyage_body" rows="7" aria-label="%s" maxlength="5000">%s</textarea>', esc_attr__( 'Email message', 'nexs-voyage' ), esc_textarea( $body ) );
	if ( $sent ) {
		/* translators: %s: date and time the access email went out. */
		echo '<p class="description">' . esc_html( sprintf( __( 'Sent %s. Tick the box to send it again.', 'nexs-voyage' ), wp_date( 'M j, g:i a', $sent ) ) ) . '</p>';
	} else {
		echo '<p class="description">' . esc_html__( 'Replace [link] with the result before sending.', 'nexs-voyage' ) . '</p>';
	}
	echo '</div>';

	printf(
		'<div class="v-rq-row"><a href="%s">%s</a></div>',
		esc_url( 'mailto:' . $email . '?subject=' . rawurlencode( 'Re: ' . get_post_meta( $post->ID, '_voyage_job', true ) . ' ' . get_post_meta( $post->ID, '_voyage_job_title', true ) ) ),
		esc_html__( 'Reply by email', 'nexs-voyage' )
	);

	$now = 'approved' === $state ? ( $sent ? 'approve' : 'approved' ) : $state;
	echo '<div class="v-rq-foot">';
	printf( '<a class="submitdelete deletion" href="%s">%s</a>', esc_url( get_delete_post_link( $post->ID ) ), esc_html__( 'Move to Trash', 'nexs-voyage' ) );
	printf(
		'<button type="submit" name="save" class="button button-primary" data-rq-save data-labels="%s">%s</button>',
		esc_attr( wp_json_encode( $labels ) ),
		esc_html( $labels[ $now ] )
	);
	echo '</div>';
}

add_action(
	'save_post_voyage_request',
	function ( $id ) {
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! isset( $_POST['voyage_request_nonce'], $_POST['voyage_state'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['voyage_request_nonce'] ) ), 'voyage_request_review' ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$state = sanitize_key( wp_unslash( $_POST['voyage_state'] ) );
		if ( ! isset( voyage_request_states()[ $state ] ) ) {
			return;
		}
		update_post_meta( $id, '_voyage_state', $state );

		// The access email is kept as typed, so a draft that wasn't sent is still there next time.
		if ( isset( $_POST['voyage_subject'], $_POST['voyage_body'] ) ) {
			update_post_meta( $id, '_voyage_access_subject', mb_substr( sanitize_text_field( wp_unslash( $_POST['voyage_subject'] ) ), 0, 200 ) );
			update_post_meta( $id, '_voyage_access_body', mb_substr( sanitize_textarea_field( wp_unslash( $_POST['voyage_body'] ) ), 0, 5000 ) );
		}
		if ( 'approved' !== $state || empty( $_POST['voyage_send'] ) ) {
			return;
		}

		$to      = (string) get_post_meta( $id, '_voyage_email', true );
		$subject = (string) get_post_meta( $id, '_voyage_access_subject', true );
		$body    = (string) get_post_meta( $id, '_voyage_access_body', true );
		if ( ! is_email( $to ) || '' === trim( $subject ) || '' === trim( $body ) ) {
			$result = 'empty';
		} elseif ( false !== strpos( $body, '[link]' ) ) {
			$result = 'link';
		} else {
			$ok = wp_mail( $to, $subject, $body, array( 'Reply-To: ' . voyage_requests_email() ) );
			if ( $ok ) {
				update_post_meta( $id, '_voyage_access_sent', time() );
				delete_post_meta( $id, '_voyage_access_failed' );
			} else {
				update_post_meta( $id, '_voyage_access_failed', time() );
			}
			$result = $ok ? 'sent' : 'failed';
		}
		set_transient( 'voyage_rq_notice_' . get_current_user_id(), $result, MINUTE_IN_SECONDS );
	}
);

// On a request: a warning when the email to you failed, and how the access email went.
add_action(
	'admin_notices',
	function () {
		$screen = get_current_screen();
		if ( ! $screen || 'voyage_request' !== $screen->id || empty( $GLOBALS['post'] ) ) {
			return;
		}
		$slot   = 'voyage_rq_notice_' . get_current_user_id();
		$result = get_transient( $slot );
		if ( false !== $result ) {
			delete_transient( $slot );
			$notes = array(
				'sent'   => array( 'success', __( 'Approved, and the access email was sent.', 'nexs-voyage' ) ),
				'failed' => array( 'error', __( 'Approved, but the access email couldn’t be sent. Set up SMTP, or reply by email yourself.', 'nexs-voyage' ) ),
				'link'   => array( 'warning', __( 'Approved, but the access email wasn’t sent: replace [link] with the result first.', 'nexs-voyage' ) ),
				'empty'  => array( 'warning', __( 'Approved, but the access email wasn’t sent: it needs a subject and a message.', 'nexs-voyage' ) ),
			);
			if ( isset( $notes[ $result ] ) ) {
				printf( '<div class="notice notice-%s is-dismissible"><p>%s</p></div>', esc_attr( $notes[ $result ][0] ), esc_html( $notes[ $result ][1] ) );
			}
		}
		if ( ! get_post_meta( $GLOBALS['post']->ID, '_voyage_mailed', true ) ) {
			printf(
				'<div class="notice notice-warning"><p><strong>%s</strong> %s</p></div>',
				esc_html__( 'The notification email failed.', 'nexs-voyage' ),
				esc_html__( 'This site couldn’t send mail, so new requests only show up here, and approved visitors won’t get an access email. Set up SMTP to fix both.', 'nexs-voyage' )
			);
		}
	}
);

add_action(
	'admin_enqueue_scripts',
	function () {
		$screen = get_current_screen();
		if ( ! $screen || 'voyage_request' !== $screen->id ) {
			return;
		}
		wp_enqueue_style( 'voyage-requests', get_template_directory_uri() . '/assets/css/admin-requests.css', array(), VOYAGE_VERSION );
		wp_enqueue_script( 'voyage-requests', get_template_directory_uri() . '/assets/js/admin-requests.js', array(), VOYAGE_VERSION, true );
	}
);

// A request always stays private, whatever the edit form sends.
add_filter(
	'wp_insert_post_data',
	function ( $data ) {
		if ( 'voyage_request' === $data['post_type'] && 'trash' !== $data['post_status'] ) {
			$data['post_status'] = 'private';
		}
		return $data;
	}
);

// "Request updated." in place of WordPress's post messages, which would offer to view it.
add_filter(
	'post_updated_messages',
	function ( $messages ) {
		$messages['voyage_request']    = array_fill( 0, 11, __( 'Request updated.', 'nexs-voyage' ) );
		$messages['voyage_request'][0] = '';
		return $messages;
	}
);
