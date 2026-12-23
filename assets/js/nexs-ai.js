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

/* Donate dialog: opened by the Donate button. The Payment method list (a listbox) fades in that method's form or QR code. */
( function () {
	var box = document.querySelector( '[data-lp-dn]' );
	var openers = [].slice.call( document.querySelectorAll( '[data-lp-donate]' ) );
	if ( ! box || ! openers.length ) {
		return;
	}
	var dd = box.querySelector( '[data-lp-dd]' );
	var btn = box.querySelector( '[data-lp-dd-btn]' );
	var list = box.querySelector( '[data-lp-dd-list]' );
	var val = box.querySelector( '[data-lp-dd-val]' );
	var mono = box.querySelector( '[data-lp-dd-mono]' );
	var opts = [].slice.call( list.querySelectorAll( '[role="option"]' ) );
	var closer = box.querySelector( '[data-lp-dn-close]' );
	var panes = [].slice.call( box.querySelectorAll( '[data-pane]' ) );
	var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var from = null;
	var timer = 0;
	var cur = -1;
	var active = -1;

	// The current pane fades out, then the chosen one fades in.
	function show( key ) {
		clearTimeout( timer );
		var next = panes.filter( function ( p ) { return p.getAttribute( 'data-pane' ) === key; } )[ 0 ];
		var on = panes.filter( function ( p ) { return p.classList.contains( 'is-on' ); } );
		var swap = function () {
			panes.forEach( function ( p ) { p.classList.remove( 'is-on', 'is-vis' ); } );
			if ( next ) {
				next.classList.add( 'is-on' );
				void next.offsetWidth; // Start the fade from the hidden state.
				next.classList.add( 'is-vis' );
			}
		};
		if ( ! on.length || reduce ) {
			swap();
			return;
		}
		on.forEach( function ( p ) { p.classList.remove( 'is-vis' ); } );
		timer = setTimeout( swap, 220 );
	}

	// Listbox: the highlighted option follows the arrow keys and the mouse.
	function setActive( i ) {
		active = i;
		opts.forEach( function ( o, k ) { o.classList.toggle( 'is-active', k === i ); } );
		if ( i >= 0 ) {
			list.setAttribute( 'aria-activedescendant', opts[ i ].id );
			opts[ i ].scrollIntoView( { block: 'nearest' } );
		} else {
			list.removeAttribute( 'aria-activedescendant' );
		}
	}
	function isOpen() { return list.classList.contains( 'is-open' ); }
	function openList() {
		list.classList.add( 'is-open' );
		btn.setAttribute( 'aria-expanded', 'true' );
		setActive( cur >= 0 ? cur : 0 );
		list.focus();
	}
	function closeList( refocus ) {
		list.classList.remove( 'is-open' );
		btn.setAttribute( 'aria-expanded', 'false' );
		setActive( -1 );
		if ( refocus ) {
			btn.focus();
		}
	}
	function choose( i ) {
		cur = i;
		opts.forEach( function ( o, k ) { o.setAttribute( 'aria-selected', k === i ? 'true' : 'false' ); } );
		val.textContent = opts[ i ].getAttribute( 'data-name' );
		mono.textContent = opts[ i ].getAttribute( 'data-mono' );
		closeList( true );
		show( opts[ i ].getAttribute( 'data-value' ) );
	}
	function resetPick() {
		cur = -1;
		opts.forEach( function ( o ) { o.setAttribute( 'aria-selected', 'false' ); } );
		val.textContent = dd.getAttribute( 'data-choose' ) || '';
		mono.textContent = '?';
		show( '' );
	}

	function open( trigger ) {
		from = trigger;
		box.classList.add( 'is-open' );
		box.setAttribute( 'aria-hidden', 'false' );
		document.documentElement.style.overflow = 'hidden';
		setTimeout( function () { closer.focus(); }, 30 );
	}

	// Closing resets the method once the dialog has faded out.
	function close() {
		if ( ! box.classList.contains( 'is-open' ) ) {
			return;
		}
		closeList( false );
		box.classList.remove( 'is-open' );
		box.setAttribute( 'aria-hidden', 'true' );
		document.documentElement.style.overflow = '';
		if ( from ) {
			from.focus();
		}
		from = null;
		setTimeout( resetPick, 300 );
	}

	openers.forEach( function ( b ) {
		b.addEventListener( 'click', function () { open( b ); } );
	} );
	box.addEventListener( 'click', function ( event ) {
		var t = event.target;
		if ( t === box || t.closest( '[data-lp-dn-close]' ) ) {
			close();
			return;
		}
		if ( t.closest( '[data-lp-dd-btn]' ) ) {
			if ( isOpen() ) {
				closeList( false );
			} else {
				openList();
			}
			return;
		}
		var o = t.closest( '[role="option"]' );
		if ( o ) {
			choose( opts.indexOf( o ) );
			return;
		}
		if ( isOpen() && ! t.closest( '[data-lp-dd-list]' ) ) {
			closeList( false );
		}
		// A link with {amount} in its URL gets the amount typed in its pane.
		var go = t.closest( '.lp-dn-go' );
		if ( go ) {
			var input = go.parentNode.querySelector( '[data-lp-dn-amount]' );
			var tpl = go.getAttribute( 'data-url' ) || '';
			if ( input && tpl.indexOf( '{amount}' ) > -1 ) {
				var amount = parseFloat( input.value );
				go.href = tpl.replace( '{amount}', amount > 0 ? String( amount ) : '' );
			}
		}
	} );
	list.addEventListener( 'mousemove', function ( event ) {
		var o = event.target.closest( '[role="option"]' );
		if ( o ) {
			setActive( opts.indexOf( o ) );
		}
	} );
	box.addEventListener( 'keydown', function ( event ) {
		var k = event.key;
		if ( k === 'Escape' ) {
			event.preventDefault();
			if ( isOpen() ) {
				closeList( true );
			} else {
				close();
			}
			return;
		}
		if ( isOpen() ) {
			var moves = { ArrowDown: ( active + 1 ) % opts.length, ArrowUp: ( active - 1 + opts.length ) % opts.length, Home: 0, End: opts.length - 1 };
			if ( k in moves ) {
				event.preventDefault();
				setActive( moves[ k ] );
				return;
			}
			if ( k === 'Enter' || k === ' ' ) {
				event.preventDefault();
				if ( active >= 0 ) {
					choose( active );
				}
				return;
			}
			if ( k === 'Tab' ) {
				closeList( false );
			}
		} else if ( document.activeElement === btn && ( k === 'ArrowDown' || k === 'ArrowUp' ) ) {
			event.preventDefault();
			openList();
			return;
		}
		// Keep Tab inside the dialog.
		if ( k === 'Tab' ) {
			var f = [].filter.call( box.querySelectorAll( 'button, a[href], input' ), function ( n ) { return n.offsetParent !== null; } );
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
