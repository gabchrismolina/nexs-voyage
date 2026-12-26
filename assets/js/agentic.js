/**
 * Live agent graph in the Agents section (template-parts/section-agents.php, inc/agentic.php).
 *
 * Draws the nexs-agentic agents from the snapshot their orchestrator pushes to this
 * site, then keeps reading that snapshot: every 5 s while the agents are live, every
 * 30 s while they are offline, and not at all while the tab is hidden. The drawing
 * moves only while jobs are running or queued, the rings around Redis turn only
 * while a job is running, and only a running agent's border fades in and out.
 * The section always reads as live. Only the status dot tells the real connection:
 * it blinks while the orchestrator is pushing, and stays still while it is not.
 * Then the drawing shows every agent idle, with the last cards and jobs it sent.
 *
 * The drawing follows the dashboard's agent graph in nexs-agentic
 * (apps/dashboard/src/AgentGraph.tsx): packets show the direction of work. Under it,
 * a card for each agent gives its worker's status and the LLM behind it: whether its
 * CLI is signed in, and a usage-limit pause or usage when there is one, as in the
 * dashboard's usage boxes.
 */
( function () {
	'use strict';

	var box = document.querySelector( '[data-agents]' );
	if ( ! box || ! window.fetch || ! window.JSON ) {
		return;
	}

	var SRC = box.getAttribute( 'data-agents-src' );
	var LIVE_MS = ( parseInt( box.getAttribute( 'data-agents-live' ), 10 ) || 90 ) * 1000;
	var reduced = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var motion = document.body.classList.contains( 'voyage-motion' ) && ! reduced;
	var W = 986, H = 496, NS = 'http://www.w3.org/2000/svg', JOBS_SHOWN = 5;

	var ORDER = [ 'lead', 'researcher', 'designer', 'developer', 'mobile', 'tester' ];
	// The lead sits top right; the five workers in one row of equal boxes, 140 by 100,
	// with the two builders side by side inside the BUILDERS bracket.
	var AGENTS = {
		lead: { name: 'Lead', c: '--ag-lead', x: 703, y: 58, w: 170, h: 84, cli: 'Claude Code' },
		researcher: { name: 'Researcher', c: '--ag-res', x: 20, y: 300, w: 140, h: 100, cli: 'Claude Code' },
		designer: { name: 'Designer', c: '--ag-des', x: 230, y: 300, w: 140, h: 100, cli: 'Claude Code' },
		developer: { name: 'Web App Builder', c: '--ag-dev', x: 452, y: 300, w: 140, h: 100, cli: 'Claude Code' },
		mobile: { name: 'Mobile App Builder', c: '--ag-mob', x: 604, y: 300, w: 140, h: 100, cli: 'Claude Code' },
		tester: { name: 'Tester', c: '--ag-test', x: 826, y: 300, w: 140, h: 100, cli: 'Codex' }
	};
	// The LLM each CLI runs on, through the owner's subscription.
	var LLM = { 'Claude Code': 'Claude', Codex: 'ChatGPT' };
	// How the dashboard words a sign-in.
	var AUTH_WORD = { 'signed in': 'connected', 'signed out': 'disconnected', unknown: 'unknown' };

	function consOn( s ) { return s === 'working' || s === 'queued'; }
	function consPk( s ) { return s === 'working' ? 'go' : s === 'queued' ? 'wait' : ''; }
	function outPk( s ) { return s === 'working' ? 'go' : ''; }

	// `d` is the packet route and `draw` the visible line, which stops short for the arrowhead.
	// on() and pk() take the agent states (st) and whether anything is busy (b).
	var LINES = [
		{ label: 'Orchestrator to Redis: jobs enqueued', c: '--accent', d: 'M283 100 H408', draw: 'M283 100 H404', delays: [ '0s', '-1s' ],
			on: function ( st, b ) { return b; }, pk: function ( st, b ) { return b ? 'go' : ''; } },
		{ label: 'Redis down to the agent queues', c: '--accent', d: '', draw: 'M493 184 V240', flat: true,
			on: function ( st, b ) { return b; }, pk: function () { return ''; } },
		{ label: 'Redis to Lead: the lead queue', c: '--ag-lead', d: 'M535 88 H703', draw: 'M535 88 H699', delays: [ '0s', '-1s' ],
			on: function ( st ) { return consOn( st.lead ); }, pk: function ( st ) { return consPk( st.lead ); } },
		{ label: 'Lead back to Redis: steps queued for the agents', c: '--ag-lead', d: 'M703 112 H535', draw: 'M703 112 H539', delays: [ '-0.5s', '-1.5s' ],
			on: function ( st ) { return st.lead === 'working'; }, pk: function ( st ) { return outPk( st.lead ); } },
		{ label: 'Redis to Researcher: the researcher queue', c: '--ag-res', d: 'M493 184 V240 H90 V299', draw: 'M493 240 H90 V295', delays: [ '0s', '-1s' ],
			on: function ( st ) { return consOn( st.researcher ); }, pk: function ( st ) { return consPk( st.researcher ); } },
		{ label: 'Redis to Designer: the designer queue', c: '--ag-des', d: 'M493 184 V240 H300 V299', draw: 'M493 240 H300 V295', delays: [ '-0.2s', '-1.2s' ],
			on: function ( st ) { return consOn( st.designer ); }, pk: function ( st ) { return consPk( st.designer ); } },
		{ label: 'Redis to Web App Builder: the developer queue', c: '--ag-dev', d: 'M493 184 V240 H522 V299', draw: 'M493 240 H522 V295', delays: [ '-0.4s', '-1.4s' ],
			on: function ( st ) { return consOn( st.developer ); }, pk: function ( st ) { return consPk( st.developer ); } },
		{ label: 'Redis to Mobile App Builder: the mobile queue', c: '--ag-mob', d: 'M493 184 V240 H674 V299', draw: 'M493 240 H674 V295', delays: [ '-0.6s', '-1.6s' ],
			on: function ( st ) { return consOn( st.mobile ); }, pk: function ( st ) { return consPk( st.mobile ); } },
		{ label: 'Redis to Tester: the tester queue', c: '--ag-test', d: 'M493 184 V240 H896 V299', draw: 'M493 240 H896 V295', delays: [ '-0.8s', '-1.8s' ],
			on: function ( st ) { return consOn( st.tester ); }, pk: function ( st ) { return consPk( st.tester ); } },
		{ label: 'Researcher to Designer through research/', c: '--ag-res', d: 'M160 350 H230', draw: 'M160 350 H226', delays: [ '0s', '-1s' ],
			on: function ( st ) { return st.researcher === 'working'; }, pk: function ( st ) { return outPk( st.researcher ); } },
		{ label: 'Designer to the Web App Builder and the Mobile App Builder through design/', c: '--ag-des', d: 'M370 350 H440', draw: 'M370 350 H436', delays: [ '-0.3s', '-1.3s' ],
			on: function ( st ) { return st.designer === 'working'; }, pk: function ( st ) { return outPk( st.designer ); } },
		{ label: 'Web App Builder to Tester through projects/', c: '--ag-dev', d: 'M756 326 H826', draw: 'M756 326 H822', delays: [ '-0.5s', '-1.5s' ],
			on: function ( st ) { return st.developer === 'working'; }, pk: function ( st ) { return outPk( st.developer ); } },
		{ label: 'Mobile App Builder to Tester through projects/', c: '--ag-mob', d: 'M756 342 H826', draw: 'M756 342 H822', delays: [ '-0.9s', '-1.9s' ],
			on: function ( st ) { return st.mobile === 'working'; }, pk: function ( st ) { return outPk( st.mobile ); } },
		{ label: 'Tester back to Web App Builder through qa/', c: '--ag-test', d: 'M826 366 H756', draw: 'M826 366 H760', delays: [ '-0.3s', '-1.3s' ],
			on: function ( st ) { return st.tester === 'working'; }, pk: function ( st ) { return outPk( st.tester ); } },
		{ label: 'Tester back to Mobile App Builder through qa/', c: '--ag-test', d: 'M826 382 H756', draw: 'M826 382 H760', delays: [ '-0.7s', '-1.7s' ],
			on: function ( st ) { return st.tester === 'working'; }, pk: function ( st ) { return outPk( st.tester ); } }
	];

	/* ── helpers ──────────────────────────────────────────────────────── */

	function el( tag, cls, parent, text ) {
		var e = document.createElement( tag );
		if ( cls ) { e.className = cls; }
		if ( text !== undefined ) { e.textContent = text; }
		if ( parent ) { parent.appendChild( e ); }
		return e;
	}

	function svg( tag, attrs, parent ) {
		var e = document.createElementNS( NS, tag );
		Object.keys( attrs ).forEach( function ( k ) { e.setAttribute( k, attrs[ k ] ); } );
		if ( parent ) { parent.appendChild( e ); }
		return e;
	}

	function place( e, x, y, w, h ) {
		e.style.left = x + 'px';
		e.style.top = y + 'px';
		if ( w ) { e.style.width = w + 'px'; }
		if ( h ) { e.style.height = h + 'px'; }
		return e;
	}

	function label( text, x, y, w, cls ) {
		return place( el( 'div', 'v-ag__gl' + ( cls ? ' ' + cls : '' ), graph, text ), x, y, w );
	}

	function ago( iso ) {
		var t = Date.parse( iso || '' );
		if ( ! t ) { return ''; }
		var s = Math.max( 0, Math.round( ( Date.now() - t ) / 1000 ) );
		if ( s < 10 ) { return 'just now'; }
		if ( s < 60 ) { return s + ' s ago'; }
		var m = Math.round( s / 60 );
		if ( m < 60 ) { return m + ' min ago'; }
		var h = Math.round( m / 60 );
		if ( h < 48 ) { return h + ' h ago'; }
		var d = Math.round( h / 24 );
		return d < 60 ? d + ' days ago' : new Date( t ).toLocaleDateString();
	}

	// "2h 10m" until an ISO time; '' once it has passed.
	function until( iso ) {
		var t = Date.parse( iso || '' );
		if ( ! t || t <= Date.now() ) { return ''; }
		var m = Math.max( 1, Math.round( ( t - Date.now() ) / 60000 ) );
		var h = Math.floor( m / 60 );
		return h ? h + 'h ' + ( '0' + ( m % 60 ) ).slice( -2 ) + 'm' : m + 'm';
	}

	function slug( s ) { return String( s ).replace( /\s+/g, '-' ); }

	/* ── build ────────────────────────────────────────────────────────── */

	// The "Initializing" line is only for before the graph exists; the graph labels itself.
	var fallback = box.querySelector( '.v-ag__fallback' );
	if ( fallback ) { fallback.remove(); }
	if ( ! motion ) { box.classList.add( 'is-still' ); }

	var head = el( 'div', 'v-ag__head', box );
	var status = el( 'span', 'v-ag__status', head );
	el( 'i', 'v-ag__dot', status );
	var statusText = el( 'span', '', status, 'Connecting…' );
	var totalsText = el( 'span', 'v-ag__totals', head );

	var stage = el( 'div', 'v-ag__stage', box );
	var graph = el( 'div', 'v-ag__graph', stage );
	graph.setAttribute( 'role', 'img' );

	place( el( 'div', 'v-ag__br v-ag__frame', graph ), 0, 0, W, H );
	el( 'div', 'v-ag__scan', graph );
	var rings = [ 'v-ag__ring0', 'v-ag__ring1 v-ag__spin', 'v-ag__ring2 v-ag__spin v-ag__rev', 'v-ag__ring3 v-ag__spin' ].map( function ( c ) {
		return el( 'div', c, graph );
	} );

	var lines = svg( 'svg', { 'class': 'v-ag__lines', width: W, height: H, viewBox: '0 0 ' + W + ' ' + H, 'aria-hidden': 'true' }, graph );
	var defs = svg( 'defs', {}, lines );
	var colors = [];
	LINES.forEach( function ( l ) {
		if ( colors.indexOf( l.c ) < 0 ) {
			colors.push( l.c );
			var m = svg( 'marker', { id: 'v-ag-ah' + l.c, viewBox: '0 0 4 4', refX: 2, refY: 2, markerWidth: 5, markerHeight: 5, orient: 'auto' }, defs );
			svg( 'path', { d: 'M0 0L4 2L0 4z', style: 'fill: var(' + l.c + ')' }, m );
		}
		l.path = svg( 'path', { d: l.draw, 'class': 'v-ag__ln', style: 'stroke: var(' + l.c + ')' }, lines );
		if ( ! l.flat ) { l.path.setAttribute( 'marker-end', 'url(#v-ag-ah' + l.c + ')' ); }
		l.packets = ( l.d ? l.delays : [] ).map( function ( delay ) {
			var p = el( 'div', 'v-ag__pk', graph );
			p.style.color = 'var(' + l.c + ')';
			p.style.offsetPath = 'path(\'' + l.d + '\')';
			p.style.animationDelay = delay;
			return p;
		} );
	} );

	var redis = el( 'div', 'v-ag__redis', graph );
	el( 'b', '', redis, 'Redis' );
	el( 'span', 'v-ag__sub', redis, 'BullMQ' );

	function hud( x, y, h, c, w ) {
		var e = place( el( 'div', 'v-ag__br v-ag__hud', graph ), x, y, w || 170, h );
		e.style.setProperty( '--c', 'var(' + c + ')' );
		return el( 'span', '', e );
	}

	var orch = hud( 113, 70, 60, '--accent' );
	el( 'b', 'v-ag__name', orch, 'Orchestrator' );
	el( 'span', 'v-ag__sub', orch, 'enqueues jobs' );

	// The light bracket around the two builders, drawn under their boxes.
	place( el( 'div', 'v-ag__br v-ag__builders', graph ), 440, 288, 316, 124 );

	ORDER.forEach( function ( id ) {
		var a = AGENTS[ id ];
		var body = hud( a.x, a.y, a.h, a.c, a.w );
		a.box = body.parentNode;
		el( 'b', 'v-ag__name', body, a.name );
		a.stateLine = el( 'span', 'v-ag__state', body );
		el( 'i', 'v-ag__sdot', a.stateLine );
		a.stateText = el( 'span', '', a.stateLine, 'idle' );
		el( 'span', 'v-ag__sub', body, 'agent.' + id );
	} );

	label( 'BUILDERS', 440, 416, 316, 'is-caps' );
	label( 'research/', 160, 326, 70, 'is-nowrap' );
	label( 'design/', 370, 326, 70, 'is-nowrap' );
	label( 'projects/', 756, 300, 70, 'is-nowrap' );
	label( 'qa/', 756, 392, 70, 'is-nowrap' );
	label( 'enqueue', 291, 72, 64 );
	label( 'agent.lead', 562, 62, 110 );
	label( 'assigns jobs', 556, 120, 130 );
	label( 'SYS // NEXS-AGENTIC', 24, 24, 360, 'is-caps is-left' );
	var counter = label( '', 642, 24, 320, 'is-caps is-right' );
	place( el( 'div', 'v-ag__ticks', graph ), 24, 458, 938, 6 );
	label( 'PACKETS SHOW THE DIRECTION OF WORK', 24, 470, 938, 'is-caps is-left' );

	// One status card per agent: its worker, then the LLM behind it.
	var lanes = el( 'ul', 'v-ag__lanes', box );
	lanes.setAttribute( 'aria-label', 'Agent status' );
	ORDER.forEach( function ( id ) {
		var a = AGENTS[ id ];
		var li = el( 'li', 'v-ag__lane is-' + id, lanes );
		li.style.setProperty( '--c', 'var(' + a.c + ')' );
		var top = el( 'div', 'v-ag__lane-head', li );
		el( 'b', 'v-ag__lane-name', top, a.name );
		a.workerLine = el( 'span', 'v-ag__state', top );
		el( 'i', 'v-ag__sdot', a.workerLine );
		a.workerText = el( 'span', '', a.workerLine );
		a.cliText = el( 'span', 'v-ag__lane-sub', li );
		var counts = el( 'dl', 'v-ag__counts', li );
		a.counts = {};
		[ 'queued', 'active', 'done' ].forEach( function ( k ) {
			var c = el( 'div', '', counts );
			el( 'dt', '', c, k );
			a.counts[ k ] = el( 'dd', '', c, '0' );
		} );
		var llm = el( 'div', 'v-ag__llm', li );
		a.authLine = el( 'span', 'v-ag__auth', llm );
		el( 'i', 'v-ag__sdot', a.authLine );
		a.authText = el( 'span', '', a.authLine );
		a.usageText = el( 'span', 'v-ag__usage', llm );
		a.meter = el( 'span', 'v-ag__meter', llm );
		a.meterFill = el( 'i', '', a.meter );
	} );

	var jobs = el( 'ol', 'v-ag__jobs', box );
	jobs.setAttribute( 'aria-label', 'Latest agent jobs' );

	/* ── fit the fixed 986 × 496 drawing into the column ─────────────── */

	function fit() {
		var s = Math.min( 1, stage.clientWidth / W ) || 1;
		stage.style.height = Math.round( H * s ) + 'px';
		// Centred when the column is wider than the drawing.
		graph.style.left = Math.max( 0, Math.round( ( stage.clientWidth - W * s ) / 2 ) ) + 'px';
		graph.style.transform = 'scale(' + s + ')';
	}
	if ( window.ResizeObserver ) {
		new ResizeObserver( fit ).observe( stage );
	} else {
		window.addEventListener( 'resize', fit );
	}
	fit();

	/* ── render a snapshot ────────────────────────────────────────────── */

	var snap = null;

	function isLive( s ) {
		return !! ( s && s.online && Date.now() - Date.parse( s.receivedAt || s.sentAt ) < LIVE_MS );
	}

	// What the agent's box says under its name.
	function stateWord( a, live ) {
		if ( ! live || ! a ) { return 'idle'; }
		if ( a.state === 'failed' ) { return a.worker === 'signed out' || a.worker === 'offline' ? a.worker : 'failed'; }
		if ( a.state === 'queued' ) { return 'queued · ' + a.queued; }
		if ( a.state === 'idle' && a.worker === 'paused' ) { return 'paused'; }
		return a.state;
	}

	// The agent cards. With the connection down, a worker shows idle (or still signed
	// out), and the LLM line keeps the last sign-in and usage the orchestrator sent.
	function renderLanes( byId, live ) {
		ORDER.forEach( function ( id ) {
			var a = AGENTS[ id ], s = byId[ id ] || {}, llm = s.llm || {};
			var worker = live && s.worker && s.worker !== 'offline' ? s.worker : s.worker === 'signed out' ? 'signed out' : 'idle';
			var cli = s.cli || a.cli;
			a.workerLine.className = 'v-ag__state is-' + slug( worker );
			a.workerText.textContent = worker;
			a.cliText.textContent = llm.cliVersion || cli;
			a.counts.queued.textContent = s.queued || 0;
			a.counts.active.textContent = live ? s.active || 0 : 0;
			a.counts.done.textContent = s.done || 0;

			var auth = llm.auth || 'unknown';
			a.authLine.className = 'v-ag__auth is-' + slug( auth );
			a.authText.textContent = ( LLM[ cli ] || 'LLM' ) + ' · ' + AUTH_WORD[ auth ];

			var u = llm.usage, paused = until( llm.pausedUntil );
			// A signed-out worker also pauses, then checks its sign-in again.
			var signedOut = auth === 'signed out' || worker === 'signed out';
			a.usageText.textContent = signedOut ? 'needs sign-in' + ( paused ? ' · retries in ' + paused : '' )
					: u ? 'usage ' + u.pct + '%' + ( until( u.resetsAt ) ? ' · resets in ' + until( u.resetsAt ) : '' )
						: paused ? 'usage limit · resumes in ' + paused
							: 'usage not reported';
			a.meter.hidden = ! u;
			a.meterFill.style.width = ( u ? u.pct : 0 ) + '%';
			a.meter.classList.toggle( 'is-high', !! u && u.pct >= 90 );
		} );
	}

	var STATE_LABEL = { queued: 'queued', running: 'running', done: 'done', failed: 'failed' };

	// Open or closed, as the visitor left each request's steps; unset means the default.
	var openGroups = {};

	/** One job row (a list item, or the summary of a request's steps). */
	function jobRow( tag, j, live, state, cls ) {
		var row = el( tag, 'v-ag__job is-' + state + ( cls ? ' ' + cls : '' ) );
		row.style.setProperty( '--c', 'var(' + ( AGENTS[ j.agent ] ? AGENTS[ j.agent ].c : '--muted' ) + ')' );
		// Only a request is numbered; a worker step under it is not.
		el( 'span', 'v-ag__id', row, j.parentId ? '' : '#' + j.id );
		var t = el( 'span', 'v-ag__title', row );
		t.title = j.title + ( j.parentId ? ' (step ' + j.step + ' of #' + j.parentId + ')' : '' );
		el( 'span', 'v-ag__agent', row, AGENTS[ j.agent ] ? AGENTS[ j.agent ].name : j.agent );
		var st = el( 'span', 'v-ag__jstate', row );
		el( 'i', 'v-ag__sdot', st );
		// A job the orchestrator saw running before it went offline isn't running now.
		el( 'span', '', st, ! live && ( state === 'running' || state === 'queued' ) ? 'paused' : STATE_LABEL[ state ] );
		var time = el( 'time', 'v-ag__time', row, ago( j.finishedAt || j.startedAt || j.createdAt ) );
		time.dateTime = j.finishedAt || j.startedAt || j.createdAt || '';
		time.setAttribute( 'data-ago', time.dateTime );
		return { row: row, title: t };
	}

	/** A request's state, counting its steps: running until the last step is done, failed if one fails. */
	function groupState( jobs ) {
		var s = jobs.map( function ( j ) { return j.state; } );
		if ( s.indexOf( 'failed' ) >= 0 ) return 'failed';
		if ( s.every( function ( x ) { return x === 'done'; } ) ) return 'done';
		if ( s.every( function ( x ) { return x === 'queued'; } ) ) return 'queued';
		return 'running';
	}

	// What the list last showed; a poll with the same jobs leaves it alone (renderStatus keeps the times fresh).
	var jobsShown = null;

	function renderJobs( list, live ) {
		var sig = JSON.stringify( [ live, list.map( function ( j ) {
			return [ j.id, j.parentId, j.step, j.state, j.agent, j.title, j.createdAt, j.startedAt, j.finishedAt ];
		} ) ] );
		if ( sig === jobsShown ) {
			return;
		}
		jobsShown = sig;
		// Keep keyboard focus on the same request across a refresh.
		var focused = document.activeElement && jobs.contains( document.activeElement ) ? document.activeElement.getAttribute( 'data-job' ) : null;
		// Built off the page and swapped in at once: emptying the live list first made the page shorter for a moment,
		// which moved the scroll position near the bottom of the page.
		var out = document.createDocumentFragment(), refocus = null;
		if ( ! list.length ) {
			el( 'li', 'v-ag__empty', out, 'No jobs yet. The next one shows here as it runs.' );
			jobs.replaceChildren( out );
			return;
		}
		// Each request with its worker steps under it, in step order. A step whose
		// request isn't in the snapshot is left out (older nexs-agentic builds sent
		// the newest 20 rows, which could cut a request off from its steps).
		var ids = {}, steps = {};
		list.forEach( function ( j ) { ids[ j.id ] = true; } );
		list.forEach( function ( j ) {
			if ( j.parentId && ids[ j.parentId ] ) ( steps[ j.parentId ] = steps[ j.parentId ] || [] ).push( j );
		} );
		list.filter( function ( j ) { return ! j.parentId; } ).slice( 0, JOBS_SHOWN ).forEach( function ( j ) {
			var kids = ( steps[ j.id ] || [] ).sort( function ( a, b ) { return ( a.step || 0 ) - ( b.step || 0 ) || a.id - b.id; } );
			if ( ! kids.length ) {
				var one = jobRow( 'li', j, live, j.state );
				one.title.textContent = j.title;
				out.appendChild( one.row );
				return;
			}
			var state = groupState( [ j ].concat( kids ) );
			var li = el( 'li', 'v-ag__group', out );
			var det = el( 'details', '', li );
			// Open while the request is still going; finished ones start closed.
			det.open = openGroups[ j.id ] !== undefined ? openGroups[ j.id ] : state === 'running' || state === 'queued';
			det.addEventListener( 'toggle', function () { openGroups[ j.id ] = det.open; } );
			var main = jobRow( 'summary', j, live, state, 'v-ag__main' );
			main.row.setAttribute( 'data-job', String( j.id ) );
			var caret = el( 'i', 'v-ag__caret', main.title );
			caret.setAttribute( 'aria-hidden', 'true' );
			main.title.appendChild( document.createTextNode( j.title ) );
			el( 'span', 'v-ag__steps-n', main.title, ' · ' + kids.length + ( kids.length === 1 ? ' step' : ' steps' ) );
			det.appendChild( main.row );
			var ol = el( 'ol', 'v-ag__steps', det );
			ol.setAttribute( 'aria-label', 'Worker steps for job #' + j.id );
			kids.forEach( function ( k ) {
				var step = jobRow( 'li', k, live, k.state );
				step.title.textContent = k.title;
				ol.appendChild( step.row );
			} );
			if ( focused === String( j.id ) ) refocus = main.row;
		} );
		jobs.replaceChildren( out );
		// Without preventScroll, focus() scrolled the page back to this row on every refresh.
		if ( refocus ) refocus.focus( { preventScroll: true } );
	}

	function renderStatus() {
		var live = isLive( snap );
		// Always "Live"; the dot blinks only while the orchestrator is really pushing.
		status.setAttribute( 'data-state', live ? 'live' : 'standby' );
		statusText.textContent = live ? 'Live · updated ' + ago( snap.receivedAt || snap.sentAt ) : 'Live · standing by';
		[].forEach.call( jobs.querySelectorAll( '[data-ago]' ), function ( t ) { t.textContent = ago( t.getAttribute( 'data-ago' ) ); } );
		return live;
	}

	function render() {
		var live = renderStatus();
		var byId = {};
		( snap && snap.agents || [] ).forEach( function ( a ) { byId[ a.id ] = a; } );
		var st = {};
		ORDER.forEach( function ( id ) { st[ id ] = live && byId[ id ] ? byId[ id ].state : 'idle'; } );
		// The drawing moves only with work to do: with no job running or queued it
		// is still, even while live. Offline, every agent counts as idle.
		var busy = ORDER.some( function ( id ) { return consOn( st[ id ] ); } );

		box.classList.toggle( 'is-busy', busy );
		// A job running right now (not only queued): the Redis rings turn only then.
		box.classList.toggle( 'is-active', ORDER.some( function ( id ) { return st[ id ] === 'working'; } ) );
		rings.forEach( function ( r ) { r.classList.toggle( 'is-go', busy ); } );
		redis.classList.toggle( 'is-go', busy );
		orch.parentNode.classList.toggle( 'is-go', busy );

		LINES.forEach( function ( l ) {
			l.path.classList.toggle( 'is-on', l.on( st, busy ) );
			var pk = l.pk( st, busy );
			l.packets.forEach( function ( p ) { p.className = 'v-ag__pk' + ( pk ? ' is-' + pk : '' ); } );
		} );

		var words = [];
		ORDER.forEach( function ( id ) {
			var a = AGENTS[ id ], s = st[ id ], word = stateWord( byId[ id ], live );
			// A running agent's border fades in and out (is-fade).
			a.box.className = 'v-ag__br v-ag__hud' + ( s === 'working' ? ' is-go is-fade' : s === 'queued' ? ' is-wait' : s === 'failed' ? ' is-bad' : '' );
			a.stateLine.className = 'v-ag__state is-' + ( live ? s : 'idle' );
			a.stateText.textContent = word;
			words.push( a.name + ' ' + word );
		} );

		var active = ORDER.filter( function ( id ) { return st[ id ] === 'working'; } ).length;
		var queued = ORDER.filter( function ( id ) { return st[ id ] === 'queued'; } ).length;
		counter.textContent = 'ACTIVE ' + active + ' · QUEUED ' + queued;
		graph.setAttribute( 'aria-label', 'Agent graph: ' + words.join( ', ' ) + '.' );

		var t = snap && snap.totals;
		totalsText.textContent = t && t.jobs ? t.jobs + ( t.jobs === 1 ? ' job' : ' jobs' ) + ' · ' + t.done + ' done' + ( t.failed ? ' · ' + t.failed + ' failed' : '' ) : '';
		renderLanes( byId, live );
		renderJobs( snap && snap.jobs || [], live );
	}

	/* ── read the snapshot ────────────────────────────────────────────── */

	try {
		var initial = box.querySelector( '[data-agents-initial]' );
		snap = initial ? JSON.parse( initial.textContent ) : null;
	} catch ( e ) {
		snap = null;
	}
	render();

	var timer = 0;
	function schedule() {
		clearTimeout( timer );
		if ( ! document.hidden ) {
			timer = setTimeout( poll, isLive( snap ) ? 5000 : 30000 );
		}
	}

	function poll() {
		window.fetch( SRC + ( SRC.indexOf( '?' ) < 0 ? '?' : '&' ) + 't=' + Date.now(), { cache: 'no-store', credentials: 'omit' } )
			.then( function ( r ) { return r.ok ? r.json() : null; } )
			.then( function ( d ) {
				if ( d && d.v === 1 ) {
					snap = d;
					render();
				}
			} )
			.catch( function () {} )
			.then( schedule );
	}

	document.addEventListener( 'visibilitychange', function () {
		if ( document.hidden ) {
			clearTimeout( timer );
		} else {
			poll();
		}
	} );
	// Ticks the "updated … ago" text, and redraws when the snapshot ages out of live.
	var wasLive = isLive( snap );
	setInterval( function () {
		if ( document.hidden ) { return; }
		if ( isLive( snap ) !== wasLive ) {
			render();
		} else {
			var live = renderStatus();
			// Counts down "resumes in" and "resets in".
			var byId = {};
			( snap && snap.agents || [] ).forEach( function ( a ) { byId[ a.id ] = a; } );
			renderLanes( byId, live );
		}
		wasLive = isLive( snap );
	}, 1000 );
	poll();
}() );
