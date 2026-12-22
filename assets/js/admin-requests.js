/**
 * Voyage → Requests, one request: the access email shows when Approved is picked, and the
 * Save button and the Activity row say what saving will do.
 */
( function () {
	var state = document.querySelector( '[data-rq-state]' );
	if ( ! state ) {
		return;
	}
	var send = document.querySelector( '[data-rq-send]' );
	var check = document.querySelector( '[data-rq-check]' );
	var save = document.querySelector( '[data-rq-save]' );
	var note = document.querySelector( '[data-rq-access]' );
	var dot = document.querySelector( '[data-rq-dot]' );
	var labels = {};
	try {
		labels = JSON.parse( save.getAttribute( 'data-labels' ) ) || {};
	} catch ( e ) {}
	var idle = note ? note.className : '';
	var idleDot = dot ? dot.className : '';

	function sync() {
		var v = state.value;
		var sending = 'approved' === v && check && check.checked;
		if ( send ) {
			send.hidden = 'approved' !== v;
		}
		if ( save ) {
			save.textContent = labels[ 'approved' === v && ! sending ? 'approve' : v ] || save.textContent;
		}
		if ( note && dot ) {
			note.textContent = note.getAttribute( sending ? 'data-soon' : 'data-idle' );
			note.className = sending ? 'v-rq-when' : idle;
			dot.className = sending ? 'v-rq-dot is-soon' : idleDot;
		}
	}

	state.addEventListener( 'change', sync );
	if ( check ) {
		check.addEventListener( 'change', sync );
	}
	sync();
} )();
