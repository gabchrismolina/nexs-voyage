/* Plugin landing pages: screenshot tabs (click or arrow keys) with a loading spinner. */
( function () {
	var box = document.querySelector( '[data-lp-tabs]' );
	if ( ! box ) {
		return;
	}
	var tabs = [].slice.call( box.querySelectorAll( '[role="tab"]' ) );
	var panel = box.querySelector( '[role="tabpanel"]' );
	var img = box.querySelector( '[data-lp-img]' );
	var stage = box.querySelector( '[data-lp-stage]' );
	var body = box.querySelector( '[data-lp-body]' );
	var url = box.querySelector( '[data-lp-url]' );
	var prefix = box.getAttribute( 'data-url-prefix' ) || '';
	if ( ! tabs.length || ! img ) {
		return;
	}

	function done() { stage.classList.remove( 'is-loading' ); }
	img.addEventListener( 'load', done );
	img.addEventListener( 'error', done );
	if ( ! img.complete ) { stage.classList.add( 'is-loading' ); }

	function pick( tab ) {
		tabs.forEach( function ( t ) {
			var on = t === tab;
			t.setAttribute( 'aria-selected', on ? 'true' : 'false' );
			t.tabIndex = on ? 0 : -1;
		} );
		var src = tab.getAttribute( 'data-src' );
		if ( src && img.getAttribute( 'src' ) !== src ) {
			stage.classList.add( 'is-loading' );
			img.src = src;
			if ( img.complete && img.naturalWidth ) { done(); } // already cached
		}
		img.alt = tab.getAttribute( 'data-alt' ) || '';
		body.scrollTop = 0;
		if ( url ) { url.textContent = tab.getAttribute( 'data-url' ) || prefix + ( tab.getAttribute( 'data-page' ) || '' ); }
		// A portrait screenshot sits centred on grey instead of filling the window.
		body.classList.toggle( 'is-narrow', tab.getAttribute( 'data-narrow' ) === '1' );
		if ( panel ) { panel.setAttribute( 'aria-labelledby', tab.id ); }
	}

	box.addEventListener( 'click', function ( event ) {
		var tab = event.target.closest( '[role="tab"]' );
		if ( tab ) { pick( tab ); }
	} );
	box.addEventListener( 'keydown', function ( event ) {
		var step = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 }[ event.key ];
		if ( ! step || ! event.target.closest( '[role="tab"]' ) ) {
			return;
		}
		var i = tabs.indexOf( event.target.closest( '[role="tab"]' ) );
		var next = tabs[ ( i + step + tabs.length ) % tabs.length ];
		pick( next );
		next.focus();
		event.preventDefault();
	} );
}() );

/* Donate dialog: opened by the Donate button; the Payment method dropdown fades in that method's form or QR code. */
( function () {
	var box = document.querySelector( '[data-lp-dn]' );
	var openers = [].slice.call( document.querySelectorAll( '[data-lp-donate]' ) );
	if ( ! box || ! openers.length ) {
		return;
	}
	var sel = box.querySelector( '[data-lp-dn-sel]' );
	var closer = box.querySelector( '[data-lp-dn-close]' );
	var panes = [].slice.call( box.querySelectorAll( '[data-pane]' ) );
	var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var from = null;
	var timer = 0;

	// The current pane fades out, then the chosen one fades in.
	function show( key ) {
		clearTimeout( timer );
		var next = panes.filter( function ( p ) { return p.getAttribute( 'data-pane' ) === key; } )[ 0 ];
		var cur = panes.filter( function ( p ) { return p.classList.contains( 'is-on' ); } );
		var swap = function () {
			panes.forEach( function ( p ) { p.classList.remove( 'is-on', 'is-vis' ); } );
			if ( next ) {
				next.classList.add( 'is-on' );
				void next.offsetWidth; // Start the fade from the hidden state.
				next.classList.add( 'is-vis' );
			}
		};
		if ( ! cur.length || reduce ) {
			swap();
			return;
		}
		cur.forEach( function ( p ) { p.classList.remove( 'is-vis' ); } );
		timer = setTimeout( swap, 220 );
	}

	function open( trigger ) {
		from = trigger;
		box.classList.add( 'is-open' );
		box.setAttribute( 'aria-hidden', 'false' );
		document.documentElement.style.overflow = 'hidden';
		setTimeout( function () { closer.focus(); }, 30 );
	}

	// Closing resets the dropdown once the dialog has faded out.
	function close() {
		if ( ! box.classList.contains( 'is-open' ) ) {
			return;
		}
		box.classList.remove( 'is-open' );
		box.setAttribute( 'aria-hidden', 'true' );
		document.documentElement.style.overflow = '';
		if ( from ) {
			from.focus();
		}
		from = null;
		setTimeout( function () {
			sel.selectedIndex = 0;
			show( '' );
		}, 300 );
	}

	openers.forEach( function ( b ) {
		b.addEventListener( 'click', function () { open( b ); } );
	} );
	sel.addEventListener( 'change', function () { show( sel.value ); } );
	box.addEventListener( 'click', function ( event ) {
		if ( event.target === box || event.target.closest( '[data-lp-dn-close]' ) ) {
			close();
			return;
		}
		// A link with {amount} in its URL gets the amount typed in its pane.
		var go = event.target.closest( '.lp-dn-go' );
		if ( go ) {
			var input = go.parentNode.querySelector( '[data-lp-dn-amount]' );
			var tpl = go.getAttribute( 'data-url' ) || '';
			if ( input && tpl.indexOf( '{amount}' ) > -1 ) {
				var amount = parseFloat( input.value );
				go.href = tpl.replace( '{amount}', amount > 0 ? String( amount ) : '' );
			}
		}
	} );
	box.addEventListener( 'keydown', function ( event ) {
		if ( event.key === 'Escape' ) {
			event.preventDefault();
			close();
			return;
		}
		// Keep Tab inside the dialog.
		if ( event.key === 'Tab' ) {
			var f = [].filter.call( box.querySelectorAll( 'button, a[href], select, input' ), function ( n ) { return n.offsetParent !== null; } );
			if ( ! f.length ) {
				return;
			}
			var i = f.indexOf( document.activeElement );
			var n = event.shiftKey ? ( i <= 0 ? f.length - 1 : i - 1 ) : ( i === f.length - 1 ? 0 : i + 1 );
			event.preventDefault();
			f[ n ].focus();
		}
	} );
} )();
