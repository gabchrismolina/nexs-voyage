/* Voyage v3 — theme toggle, mobile menu, copy email, scroll reveal, project gallery and the hero "AI network" canvas. */
( function () {
	var root = document.documentElement;
	var reduced = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var motion = document.body.classList.contains( 'voyage-motion' ) && ! reduced;
	var redrawCanvas = null;

	/* ── mobile menu ───────────────────────────────────────────────── */
	var menuBtn = document.querySelector( '[data-menu-toggle]' );
	var menu = menuBtn && document.getElementById( menuBtn.getAttribute( 'aria-controls' ) );

	function setMenu( open ) {
		if ( ! menu ) {
			return;
		}
		menu.hidden = ! open;
		menuBtn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		menuBtn.setAttribute( 'aria-label', menuBtn.getAttribute( open ? 'data-label-close' : 'data-label-open' ) );
	}

	if ( menu ) {
		document.addEventListener( 'keydown', function ( event ) {
			if ( event.key === 'Escape' && ! menu.hidden ) {
				setMenu( false );
				menuBtn.focus();
			}
		} );
		// Close it when the layout switches back to the inline links.
		var wide = window.matchMedia( '(min-width: 900px)' );
		var onWide = function () { if ( wide.matches ) { setMenu( false ); } };
		if ( wide.addEventListener ) { wide.addEventListener( 'change', onWide ); } else if ( wide.addListener ) { wide.addListener( onWide ); }
	}

	/* ── clicks: menu, theme toggle, copy email ───────────────────── */
	function legacyCopy( text ) {
		var ta = document.createElement( 'textarea' );
		ta.value = text;
		ta.setAttribute( 'readonly', '' );
		ta.style.position = 'fixed';
		ta.style.opacity = '0';
		document.body.appendChild( ta );
		ta.select();
		var ok = false;
		try { ok = document.execCommand( 'copy' ); } catch ( e ) {}
		document.body.removeChild( ta );
		return ok ? Promise.resolve() : Promise.reject();
	}

	document.addEventListener( 'click', function ( event ) {
		if ( menu ) {
			if ( event.target.closest( '[data-menu-toggle]' ) ) {
				setMenu( menu.hidden );
				return;
			}
			if ( ! menu.hidden && event.target.closest( '#' + menu.id + ' a' ) ) {
				setMenu( false );
			}
		}

		var toggle = event.target.closest( '[data-theme-toggle]' );
		if ( toggle ) {
			var next = root.getAttribute( 'data-theme' ) === 'light' ? 'dark' : 'light';
			root.setAttribute( 'data-theme', next );
			try { localStorage.setItem( 'voyage-theme', next ); } catch ( e ) {}
			if ( redrawCanvas ) { redrawCanvas(); }
			return;
		}

		var btn = event.target.closest( '[data-copy-email]' );
		if ( ! btn ) {
			return;
		}
		var email = btn.getAttribute( 'data-copy-email' );
		var label = btn.querySelector( '.v-copy__label' );
		// The Clipboard API only exists on HTTPS/localhost; fall back elsewhere (e.g. http dev sites).
		var copy = navigator.clipboard && window.isSecureContext
			? navigator.clipboard.writeText( email ).catch( function () { return legacyCopy( email ); } )
			: legacyCopy( email );

		copy.then( function () {
			label.textContent = btn.getAttribute( 'data-copied' );
			clearTimeout( btn._voyageTimer );
			btn._voyageTimer = setTimeout( function () {
				label.textContent = btn.getAttribute( 'data-label' );
			}, 1600 );
		} ).catch( function () {} );
	} );

	/* ── reveal on scroll (only for elements that start below the fold) ── */
	if ( motion && 'IntersectionObserver' in window ) {
		var vh = window.innerHeight;
		var pending = [].filter.call( document.querySelectorAll( '[data-reveal]' ), function ( el ) {
			return el.getBoundingClientRect().top > vh;
		} );
		var io = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					entry.target.classList.remove( 'is-pending' );
					io.unobserve( entry.target );
				}
			} );
		}, { rootMargin: '0px 0px -8% 0px' } );
		pending.forEach( function ( el ) {
			el.classList.add( 'is-pending' );
			io.observe( el );
		} );
	}

	/* ── project screenshot gallery + full-screen view ──────────────── */
	[].forEach.call( document.querySelectorAll( '[data-gallery]' ), function ( g ) {
		var tabs = [].slice.call( g.querySelectorAll( '[role="tab"]' ) );
		var stage = g.querySelector( '[data-gallery-image]' );
		var openLink = g.querySelector( '[data-gallery-open]' );
		var box = g.querySelector( '[data-gallery-lightbox]' );
		var full = g.querySelector( '[data-gallery-full]' );
		var count = g.querySelector( '[data-gallery-count]' );
		var title = g.querySelector( '[data-gallery-title]' );
		var nextTitle = g.querySelector( '[data-gallery-next-title]' );
		var strip = g.querySelector( '[role="tablist"]' );
		// One entry per screenshot; a single-shot gallery has no tabs, so read it from the stage.
		var shots = tabs.length ? tabs.map( function ( t ) {
			return { full: t.getAttribute( 'data-full' ), alt: t.getAttribute( 'data-alt' ), title: t.getAttribute( 'data-title' ) };
		} ) : [ { full: openLink.getAttribute( 'href' ), alt: stage.alt, title: box ? box.getAttribute( 'aria-label' ) : '' } ];
		var n = shots.length, cur = 0;

		function num( i ) { return ( i < 9 ? '0' : '' ) + ( i + 1 ); }

		function syncBox() {
			if ( ! box ) { return; }
			full.src = shots[ cur ].full;
			full.alt = shots[ cur ].alt;
			count.textContent = num( cur ) + ' / ' + num( n - 1 );
			title.textContent = shots[ cur ].title;
			box.setAttribute( 'aria-label', shots[ cur ].title );
			box.scrollTop = 0;
		}

		function show( i, focusTab ) {
			cur = ( i + n ) % n;
			tabs.forEach( function ( t, k ) {
				var on = k === cur;
				t.setAttribute( 'aria-selected', on ? 'true' : 'false' );
				t.tabIndex = on ? 0 : -1;
				var panel = document.getElementById( t.getAttribute( 'aria-controls' ) );
				if ( panel ) { panel.hidden = ! on; }
			} );
			stage.src = shots[ cur ].full;
			stage.alt = shots[ cur ].alt;
			openLink.setAttribute( 'href', shots[ cur ].full );
			if ( nextTitle ) { nextTitle.textContent = shots[ ( cur + 1 ) % n ].title; }
			if ( box && box.open ) { syncBox(); }
			var tab = tabs[ cur ];
			if ( tab && strip ) {
				if ( focusTab ) { tab.focus( { preventScroll: true } ); }
				// Centre the selected thumbnail in the strip (the strip is the thumbnails' offsetParent).
				var left = Math.max( 0, tab.offsetLeft - ( strip.clientWidth - tab.offsetWidth ) / 2 );
				if ( strip.scrollTo ) { strip.scrollTo( { left: left, behavior: reduced ? 'auto' : 'smooth' } ); } else { strip.scrollLeft = left; }
			}
		}

		g.addEventListener( 'click', function ( event ) {
			var step = event.target.closest( '[data-gallery-step]' );
			if ( step ) {
				show( cur + parseInt( step.getAttribute( 'data-gallery-step' ), 10 ) );
				return;
			}
			var tab = event.target.closest( '[role="tab"]' );
			if ( tab ) {
				show( tabs.indexOf( tab ) );
				return;
			}
			// Without <dialog> support the link simply opens the image.
			if ( event.target.closest( '[data-gallery-open]' ) && box && box.showModal ) {
				event.preventDefault();
				syncBox();
				box.showModal();
				root.style.overflow = 'hidden';
				return;
			}
			// Close on the close button or a click on the dimmed area (not the image or the bar).
			if ( box && box.open && ( event.target.closest( '[data-gallery-close]' ) || event.target === box ) ) {
				box.close();
			}
		} );

		if ( box ) {
			box.addEventListener( 'close', function () { root.style.overflow = ''; } );
			box.addEventListener( 'keydown', function ( event ) {
				if ( event.key === 'ArrowRight' ) { show( cur + 1 ); }
				if ( event.key === 'ArrowLeft' ) { show( cur - 1 ); }
			} );
		}

		if ( strip ) {
			strip.addEventListener( 'keydown', function ( event ) {
				var to = { ArrowRight: cur + 1, ArrowLeft: cur - 1, Home: 0, End: n - 1 }[ event.key ];
				if ( to !== undefined ) {
					event.preventDefault();
					show( to, true );
				}
			} );
		}
	} );

	/* ── hero AI network canvas ────────────────────────────────────── */
	var cv = document.querySelector( '[data-ai-canvas]' );
	var ctx = cv && cv.getContext( '2d' );
	if ( ! ctx ) {
		return;
	}

	var W = 0, H = 0, t = 0, raf = 0, visible = true;
	var dpr = Math.min( window.devicePixelRatio || 1, 2 );
	var N = 46, nodes = [], pulses = [];
	var mouse = { x: -1e4, y: -1e4, on: false };

	function fit() {
		var r = cv.getBoundingClientRect();
		W = r.width;
		H = r.height;
		cv.width = W * dpr;
		cv.height = H * dpr;
		ctx.setTransform( dpr, 0, 0, dpr, 0, 0 );
		if ( ! nodes.length ) {
			for ( var i = 0; i < N; i++ ) {
				var vx = ( Math.random() - 0.5 ) * 0.35, vy = ( Math.random() - 0.5 ) * 0.35;
				// bvx/bvy: the drift each node eases back to after the pointer pushes it.
				nodes.push( { x: Math.random() * W, y: Math.random() * H, vx: vx, vy: vy, bvx: vx, bvy: vy, r: 1.4 + Math.random() * 1.8 } );
			}
		}
		if ( ! motion ) { draw(); }
	}

	function draw() {
		var cs = getComputedStyle( root );
		var A = cs.getPropertyValue( '--accent' ).trim() || '#4ade80';
		var INK = cs.getPropertyValue( '--ink' ).trim() || '#fff';
		var AINK = cs.getPropertyValue( '--accent-ink' ).trim() || '#000';
		var cx = W / 2, cy = H / 2, D = Math.min( W, H ), i, j, n;

		ctx.clearRect( 0, 0, W, H );

		var g = ctx.createRadialGradient( cx, cy, 0, cx, cy, D * 0.45 );
		ctx.globalAlpha = 0.18 + 0.06 * Math.sin( t / 40 );
		g.addColorStop( 0, A );
		g.addColorStop( 1, 'transparent' );
		ctx.fillStyle = g;
		ctx.fillRect( 0, 0, W, H );

		var link = D * 0.3;
		if ( motion ) {
			var near = D * 0.2;
			for ( i = 0; i < N; i++ ) {
				n = nodes[ i ];
				if ( mouse.on ) {
					var mx = n.x - mouse.x, my = n.y - mouse.y, md = Math.hypot( mx, my ) || 1;
					if ( md < near ) {
						var f = ( 1 - md / near ) * 0.9;
						n.vx += mx / md * f;
						n.vy += my / md * f;
					}
				}
				n.vx = n.vx * 0.94 + n.bvx * 0.06;
				n.vy = n.vy * 0.94 + n.bvy * 0.06;
				n.x += n.vx;
				n.y += n.vy;
				if ( n.x < 0 ) { n.x = 0; n.vx = Math.abs( n.vx ); n.bvx = Math.abs( n.bvx ); } else if ( n.x > W ) { n.x = W; n.vx = -Math.abs( n.vx ); n.bvx = -Math.abs( n.bvx ); }
				if ( n.y < 0 ) { n.y = 0; n.vy = Math.abs( n.vy ); n.bvy = Math.abs( n.bvy ); } else if ( n.y > H ) { n.y = H; n.vy = -Math.abs( n.vy ); n.bvy = -Math.abs( n.bvy ); }
			}
		}

		ctx.strokeStyle = A;
		ctx.lineWidth = 1;
		for ( i = 0; i < N; i++ ) {
			for ( j = i + 1; j < N; j++ ) {
				var a = nodes[ i ], b = nodes[ j ], d = Math.hypot( a.x - b.x, a.y - b.y );
				if ( d < link ) {
					ctx.globalAlpha = ( 1 - d / link ) * 0.45;
					ctx.beginPath();
					ctx.moveTo( a.x, a.y );
					ctx.lineTo( b.x, b.y );
					ctx.stroke();
					if ( motion && pulses.length < 14 && Math.random() < 0.0009 ) {
						pulses.push( { a: a, b: b, p: 0 } );
					}
				}
			}
		}

		for ( var k = pulses.length - 1; k >= 0; k-- ) {
			var s = pulses[ k ];
			s.p += 0.018;
			if ( s.p >= 1 ) { pulses.splice( k, 1 ); continue; }
			ctx.globalAlpha = 1;
			ctx.fillStyle = INK;
			ctx.beginPath();
			ctx.arc( s.a.x + ( s.b.x - s.a.x ) * s.p, s.a.y + ( s.b.y - s.a.y ) * s.p, 2.2, 0, 7 );
			ctx.fill();
		}

		// Pointer: lines to nearby nodes plus a small cursor dot and ring.
		if ( mouse.on ) {
			var ml = link * 1.25;
			ctx.strokeStyle = A;
			ctx.lineWidth = 1;
			for ( i = 0; i < N; i++ ) {
				n = nodes[ i ];
				var pd = Math.hypot( n.x - mouse.x, n.y - mouse.y );
				if ( pd < ml ) {
					ctx.globalAlpha = ( 1 - pd / ml ) * 0.8;
					ctx.beginPath();
					ctx.moveTo( mouse.x, mouse.y );
					ctx.lineTo( n.x, n.y );
					ctx.stroke();
				}
			}
			ctx.globalAlpha = 0.9;
			ctx.fillStyle = INK;
			ctx.beginPath();
			ctx.arc( mouse.x, mouse.y, 3, 0, 7 );
			ctx.fill();
			ctx.globalAlpha = 0.4;
			ctx.beginPath();
			ctx.arc( mouse.x, mouse.y, 10 + 2 * Math.sin( t / 8 ), 0, 7 );
			ctx.stroke();
		}

		ctx.fillStyle = A;
		ctx.globalAlpha = 0.9;
		for ( i = 0; i < N; i++ ) {
			n = nodes[ i ];
			ctx.beginPath();
			ctx.arc( n.x, n.y, n.r, 0, 7 );
			ctx.fill();
		}

		var R = D * 0.13 * ( 1 + 0.05 * Math.sin( t / 22 ) );
		ctx.globalAlpha = 1;
		ctx.lineWidth = 1.5;
		ctx.strokeStyle = A;
		ctx.beginPath();
		ctx.arc( cx, cy, R, 0, 7 );
		ctx.stroke();
		ctx.globalAlpha = 0.35;
		ctx.setLineDash( [ 4, 6 ] );
		ctx.lineDashOffset = -t / 2;
		ctx.beginPath();
		ctx.arc( cx, cy, R * 1.55, 0, 7 );
		ctx.stroke();
		ctx.setLineDash( [] );
		ctx.globalAlpha = 1;
		ctx.fillStyle = A;
		ctx.beginPath();
		ctx.arc( cx, cy, R * 0.55, 0, 7 );
		ctx.fill();
		ctx.fillStyle = AINK;
		ctx.font = '600 ' + Math.round( R * 0.5 ) + 'px Sora, sans-serif';
		ctx.textAlign = 'center';
		ctx.textBaseline = 'middle';
		ctx.fillText( 'AI', cx, cy + 1 );
	}

	function frame() {
		draw();
		t++;
		raf = visible ? requestAnimationFrame( frame ) : 0;
	}

	fit();
	if ( 'ResizeObserver' in window ) {
		new ResizeObserver( fit ).observe( cv );
	}

	if ( motion ) {
		// The pointer pushes nodes away; a click sends a stronger burst. Listen on the figure so the chips don't block it.
		var host = cv.parentElement || cv;
		var track = function ( event ) {
			var r = cv.getBoundingClientRect();
			mouse.x = event.clientX - r.left;
			mouse.y = event.clientY - r.top;
			mouse.on = true;
		};
		host.addEventListener( 'pointermove', track );
		host.addEventListener( 'pointerleave', function () { mouse.on = false; } );
		host.addEventListener( 'pointerdown', function ( event ) {
			track( event );
			var R = Math.min( W, H ) * 0.35;
			nodes.forEach( function ( n ) {
				var dx = n.x - mouse.x, dy = n.y - mouse.y, d = Math.hypot( dx, dy ) || 1;
				if ( d < R ) {
					var f = ( 1 - d / R ) * 5;
					n.vx += dx / d * f;
					n.vy += dy / d * f;
				}
			} );
		} );
		cv.style.cursor = 'crosshair';

		// Pause the animation while the hero is off-screen.
		if ( 'IntersectionObserver' in window ) {
			new IntersectionObserver( function ( entries ) {
				visible = entries[ 0 ].isIntersecting;
				if ( visible && ! raf ) { raf = requestAnimationFrame( frame ); }
			} ).observe( cv );
		}
		raf = requestAnimationFrame( frame );
	} else {
		redrawCanvas = draw;
		// Repaint once the display font has loaded so the "AI" label uses Sora.
		if ( document.fonts && document.fonts.ready ) { document.fonts.ready.then( draw ); }
	}
} )();
