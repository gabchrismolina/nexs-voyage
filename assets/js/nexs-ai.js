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
		// The colour behind the screenshot, when the tab sets one (data-bg), so it blends with the image's edges.
		body.style.background = tab.getAttribute( 'data-bg' ) || '';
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

