/* Voyage v3 — mobile menu, section highlight in the nav, scroll reveal, project dialogs and galleries, and the "AI network" canvases (hero and Agents panel). */
( function () {
	var root = document.documentElement;
	var reduced = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var motion = document.body.classList.contains( 'voyage-motion' ) && ! reduced;

	/* ── old links: Projects was #work until 2.35.16; the about section was #about, then labelled Founder ── */
	var oldHashes = { '#work': 'projects', '#about': 'origin', '#founder': 'origin' };
	var moved = oldHashes[ location.hash ] && document.getElementById( oldHashes[ location.hash ] );
	if ( moved ) {
		history.replaceState( null, '', '#' + moved.id );
		var toMoved = function () {
			moved.scrollIntoView( { behavior: 'instant' } );
		};
		toMoved();
		window.addEventListener( 'load', toMoved, { once: true } );
	}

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

	/* ── clicks: menu, theme toggle ───────────────────────────────── */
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
	} );

	/* ── nav: highlight the link for the section on screen ─────────── */
	// A section counts as current while it crosses a line 35% down the window.
	// Links pointing to a section on another page (or to nothing) never light up.
	var spyLinks = [].filter.call( document.querySelectorAll( '.v-nav__links a, .v-menu__links a' ), function ( a ) {
		return a.hash && a.hash.length > 1 && a.pathname === location.pathname && a.host === location.host &&
			document.getElementById( decodeURIComponent( a.hash.slice( 1 ) ) );
	} );
	if ( spyLinks.length ) {
		var spyRaf = 0;
		var spy = function () {
			spyRaf = 0;
			var y = window.innerHeight * 0.35, cur = null;
			spyLinks.forEach( function ( a ) {
				var r = document.getElementById( decodeURIComponent( a.hash.slice( 1 ) ) ).getBoundingClientRect();
				if ( r.top <= y && r.bottom > y ) { cur = a.hash; }
			} );
			spyLinks.forEach( function ( a ) {
				if ( a.hash === cur ) { a.setAttribute( 'aria-current', 'true' ); } else { a.removeAttribute( 'aria-current' ); }
			} );
		};
		var spyOn = function () { if ( ! spyRaf ) { spyRaf = window.requestAnimationFrame( spy ); } };
		window.addEventListener( 'scroll', spyOn, { passive: true } );
		window.addEventListener( 'resize', spyOn );
		spy();
	}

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

	/* ── hero terminal: type the command, then the output ─────────────── */
	var term = document.querySelector( '[data-terminal]' );
	if ( term && motion ) {
		var tCmd = term.querySelector( '[data-term-cmd]' );
		var tName = term.querySelector( '[data-term-name]' );
		var tRole = term.querySelector( '[data-term-role]' );
		var curCmd = term.querySelector( '[data-term-cursor="cmd"]' );
		var curOut = term.querySelector( '[data-term-cursor="out"]' );
		var cmdText = tCmd ? tCmd.textContent : '';
		var nameText = tName ? tName.textContent : '';
		var roleText = tRole ? tRole.textContent : '';
		var outText = nameText + roleText;
		var at = function ( ms, fn ) { setTimeout( fn, ms ); };
		var t = 700;
		if ( tCmd ) { tCmd.textContent = ''; }
		if ( tName ) { tName.textContent = ''; }
		if ( tRole ) { tRole.textContent = ''; }
		if ( curCmd ) { curCmd.hidden = false; }
		if ( curOut ) { curOut.hidden = true; }
		cmdText.split( '' ).forEach( function ( c, i ) {
			t += 90 + Math.random() * 70;
			at( t, function () { tCmd.textContent = cmdText.slice( 0, i + 1 ); } );
		} );
		t += 520;
		at( t, function () {
			if ( curCmd ) { curCmd.hidden = true; }
			if ( curOut ) { curOut.hidden = false; }
		} );
		t += 260;
		outText.split( '' ).forEach( function ( c, i ) {
			t += 28 + Math.random() * 30;
			at( t, function () {
				var shown = outText.slice( 0, i + 1 );
				if ( tName ) { tName.textContent = shown.slice( 0, nameText.length ); }
				if ( tRole ) { tRole.textContent = shown.slice( nameText.length ); }
			} );
		} );
	}

	/* ── project filters ─────────────────────────────────────────────── */
	[].forEach.call( document.querySelectorAll( '[data-project-filters]' ), function ( bar ) {
		var section = bar.closest( 'section' ) || document;
		var buttons = [].slice.call( bar.querySelectorAll( '[data-project-filter]' ) );
		var cards = [].slice.call( section.querySelectorAll( '[data-filters]' ) );
		bar.addEventListener( 'click', function ( event ) {
			var btn = event.target.closest( '[data-project-filter]' );
			if ( ! btn ) { return; }
			var key = btn.getAttribute( 'data-project-filter' );
			buttons.forEach( function ( b ) { b.setAttribute( 'aria-pressed', b === btn ? 'true' : 'false' ); } );
			cards.forEach( function ( card ) {
				card.hidden = ( ' ' + card.getAttribute( 'data-filters' ) + ' ' ).indexOf( ' ' + key + ' ' ) < 0;
			} );
		} );
	} );

	/* ── "Let's connect" opens the Nexs AI chatbot ───────────────────── */
	// The nexs-ai-chatbot plugin mounts its floating widget in an open shadow root on [data-nexs-chat];
	// clicking its own launcher opens the chat. Without the widget the link stays a plain email link.
	var chatLauncher = function () {
		var host = document.querySelector( '[data-nexs-chat]' );
		return host && host.shadowRoot ? host.shadowRoot.querySelector( '.nx-launcher' ) : null;
	};
	var chatButtons = [].slice.call( document.querySelectorAll( '[data-voyage-chat]' ) );
	if ( chatButtons.length ) {
		// Buttons with no email fallback stay hidden unless the widget shows up.
		window.addEventListener( 'load', function () {
			setTimeout( function () {
				if ( chatLauncher() ) { chatButtons.forEach( function ( b ) { b.hidden = false; b.setAttribute( 'aria-haspopup', 'dialog' ); } ); }
			}, 300 );
		} );
		chatButtons.forEach( function ( btn ) {
			btn.addEventListener( 'click', function ( event ) {
				var launcher = chatLauncher();
				if ( ! launcher ) { return; }
				event.preventDefault();
				if ( launcher.getAttribute( 'aria-expanded' ) !== 'true' ) { launcher.click(); }
			} );
		} );
	}

	/* ── reviews carousel ────────────────────────────────────────────── */
	[].forEach.call( document.querySelectorAll( '[data-reviews]' ), function ( wrap ) {
		var track = wrap.querySelector( '[data-reviews-track]' );
		var controls = wrap.querySelector( '[data-reviews-controls]' );
		var dots = [].slice.call( wrap.querySelectorAll( '[data-reviews-dot]' ) );
		var cards = track ? [].slice.call( track.children ) : [];
		if ( ! track || ! cards.length ) { return; }
		var cur = 0;
		var timer = 0;

		function atEnd() { return track.scrollLeft + track.clientWidth >= track.scrollWidth - 4; }
		function mark( i ) {
			cur = i;
			dots.forEach( function ( d, k ) {
				if ( k === i ) { d.setAttribute( 'aria-current', 'true' ); } else { d.removeAttribute( 'aria-current' ); }
			} );
		}
		function go( i ) {
			var k = ( ( i % cards.length ) + cards.length ) % cards.length;
			track.scrollTo( { left: cards[ k ].offsetLeft - cards[ 0 ].offsetLeft, behavior: motion ? 'smooth' : 'auto' } );
			mark( k );
		}
		// Controls only matter when the cards overflow the row.
		function fit() { if ( controls ) { controls.hidden = track.scrollWidth <= track.clientWidth + 4; } }

		wrap.addEventListener( 'click', function ( event ) {
			var dot = event.target.closest( '[data-reviews-dot]' );
			var step = event.target.closest( '[data-reviews-step]' );
			if ( dot ) { go( parseInt( dot.getAttribute( 'data-reviews-dot' ), 10 ) ); }
			if ( step ) {
				var dir = parseInt( step.getAttribute( 'data-reviews-step' ), 10 );
				go( dir > 0 && atEnd() ? 0 : cur + dir );
			}
		} );
		track.addEventListener( 'scroll', function () {
			clearTimeout( timer );
			timer = setTimeout( function () {
				var best = 0;
				var bd = Infinity;
				cards.forEach( function ( c, i ) {
					var d = Math.abs( c.offsetLeft - cards[ 0 ].offsetLeft - track.scrollLeft );
					if ( d < bd ) { bd = d; best = i; }
				} );
				mark( atEnd() ? cards.length - 1 : best );
			}, 80 );
		}, { passive: true } );
		fit();
		window.addEventListener( 'resize', fit );

		// Full review: "…", or a click anywhere else on a card, opens the shared dialog, filled from that card.
		var dlg = wrap.querySelector( '[data-review-dialog]' );
		if ( dlg && dlg.showModal ) {
			var slot = function ( name ) { return dlg.querySelector( '[data-rv="' + name + '"]' ); };
			var trigger = null;
			wrap.classList.add( 'is-enhanced' );
			[].forEach.call( wrap.querySelectorAll( '[data-review-open]' ), function ( b ) { b.hidden = false; } );
			wrap.addEventListener( 'click', function ( event ) {
				var btn = event.target.closest( '[data-review-open]' );
				var card = btn ? btn.closest( '.v-review' ) : event.target.closest( '[data-reviews-track] .v-review' );
				if ( ! card ) { return; }
				if ( ! btn ) {
					// Leave the card's own links alone, and don't open while someone is selecting text.
					var sel = window.getSelection && window.getSelection();
					if ( event.target.closest( 'a, button' ) || ( sel && String( sel ).length ) ) { return; }
					btn = card.querySelector( '[data-review-open]' );
					if ( ! btn ) { return; }
				}
				var text = function ( sel ) { var el = card.querySelector( sel ); return el ? el.textContent : ''; };
				slot( 'source' ).textContent = text( '.v-review__source' );
				slot( 'source' ).hidden = ! slot( 'source' ).textContent;
				slot( 'title' ).textContent = text( '.v-review__title' );
				slot( 'quote' ).textContent = text( '.v-review__quote' );
				var foot = card.querySelector( '.v-review__foot' );
				slot( 'foot' ).replaceChildren( foot ? foot.cloneNode( true ) : '' );
				trigger = btn;
				dlg.showModal();
				root.style.overflow = 'hidden';
				var close = dlg.querySelector( '[data-review-close]' );
				if ( close ) { close.focus(); }
			} );
			// Release the page and return focus; safe to call more than once.
			var done = function () {
				if ( dlg.open ) { dlg.close(); }
				root.style.overflow = '';
				if ( trigger ) { var t = trigger; trigger = null; t.focus(); }
			};
			// Backdrop (the dialog itself, outside the card), ✕ or Escape closes; 'close' covers anything else (e.g. Android back).
			wrap.addEventListener( 'click', function ( event ) {
				if ( dlg.open && ( event.target === dlg || event.target.closest( '[data-review-close]' ) ) ) { done(); }
			} );
			dlg.addEventListener( 'keydown', function ( event ) {
				if ( event.key === 'Escape' ) { event.preventDefault(); done(); }
			} );
			dlg.addEventListener( 'close', done );
		}
	} );

	/* ── project details dialogs: screenshot slider, thumbnails and full-screen view ── */
	[].forEach.call( document.querySelectorAll( '[data-gallery]' ), function ( g ) {
		var dlg = g.querySelector( '[data-project-dialog]' );
		var opener = dlg && dlg.id ? document.querySelector( '[data-project-open="' + dlg.id + '"]' ) : null;
		if ( ! dlg || ! dlg.showModal || ! opener ) { return; }
		var panels = [].slice.call( g.querySelectorAll( '[data-gallery-shot]' ) );
		var track = g.querySelector( '[data-gallery-track]' );
		var strip = g.querySelector( '[data-gallery-strip]' );
		var marks = [].slice.call( g.querySelectorAll( '[data-gallery-go]' ) ); // dots and thumbnails
		var box = g.querySelector( '[data-gallery-lightbox]' );
		var full = g.querySelector( '[data-gallery-full]' );
		var frame = g.querySelector( '[data-gallery-frame]' );
		var count = g.querySelector( '[data-gallery-count]' );
		var title = g.querySelector( '[data-gallery-title]' );
		// One entry per screenshot, read from its text panel.
		var shots = panels.map( function ( p ) {
			return { full: p.getAttribute( 'data-full' ), alt: p.getAttribute( 'data-alt' ), title: p.getAttribute( 'data-title' ) };
		} );
		var n = shots.length, cur = 0, trigger = null, settle = 0, driving = false;

		function num( i ) { return ( i < 9 ? '0' : '' ) + ( i + 1 ); }
		function how( instant ) { return instant || reduced ? 'auto' : 'smooth'; }
		// Keep the page still while this project's dialog or full-screen view is open.
		function lock() { root.style.overflow = dlg.open || ( box && box.open ) ? 'hidden' : ''; }

		// The full-size image has loaded (or failed): drop the spinner.
		function loaded() { if ( frame ) { frame.classList.remove( 'is-loading' ); } }
		if ( full ) {
			full.addEventListener( 'load', loaded );
			full.addEventListener( 'error', loaded );
		}

		function syncBox() {
			if ( ! box || ! n ) { return; }
			if ( full.getAttribute( 'src' ) !== shots[ cur ].full ) {
				if ( frame ) { frame.classList.add( 'is-loading' ); }
				full.src = shots[ cur ].full;
				if ( full.complete && full.naturalWidth ) { loaded(); } // already cached
			}
			full.alt = shots[ cur ].alt;
			count.textContent = num( cur ) + ' / ' + num( n - 1 );
			title.textContent = shots[ cur ].title;
			box.setAttribute( 'aria-label', shots[ cur ].title );
			box.scrollTop = 0;
		}

		function slideTo( instant ) {
			if ( ! track || ! track.clientWidth ) { return; }
			var left = cur * track.clientWidth;
			if ( Math.abs( track.scrollLeft - left ) > 2 ) {
				driving = ! instant; // our own smooth scroll: don't read a slide off it while it's moving
				track.scrollTo( { left: left, behavior: how( instant ) } );
			}
		}

		// Scroll the thumbnail row (not the page) so the current thumbnail sits in the middle.
		function centerThumb( instant ) {
			var th = strip && strip.querySelector( '[data-gallery-go="' + cur + '"]' );
			if ( th ) { strip.scrollTo( { left: Math.max( 0, th.offsetLeft - ( strip.clientWidth - th.offsetWidth ) / 2 ), behavior: how( instant ) } ); }
		}

		// fromSwipe: the slider is already there, so only update what goes with it.
		function show( i, fromSwipe ) {
			if ( ! n ) { return; }
			cur = ( i + n ) % n;
			panels.forEach( function ( p, k ) { p.hidden = k !== cur; } );
			marks.forEach( function ( m ) {
				if ( parseInt( m.getAttribute( 'data-gallery-go' ), 10 ) === cur ) { m.setAttribute( 'aria-current', 'true' ); } else { m.removeAttribute( 'aria-current' ); }
			} );
			if ( ! fromSwipe ) { slideTo(); }
			centerThumb();
			if ( box && box.open ) { syncBox(); }
		}

		// A swipe, trackpad or arrow-key scroll picks the slide it settles on.
		if ( track ) {
			track.addEventListener( 'scroll', function () {
				clearTimeout( settle );
				settle = setTimeout( function () {
					if ( ! track.clientWidth ) { return; }
					if ( driving ) { // a button moved it: finish on the chosen slide
						driving = false;
						slideTo( true );
						return;
					}
					var i = Math.max( 0, Math.min( n - 1, Math.round( track.scrollLeft / track.clientWidth ) ) );
					if ( i !== cur ) { show( i, true ); }
				}, 120 );
			}, { passive: true } );
			window.addEventListener( 'resize', function () { if ( dlg.open ) { slideTo( true ); } } );
		}

		opener.addEventListener( 'click', function () {
			trigger = opener;
			dlg.showModal();
			lock();
			var close = dlg.querySelector( '[data-project-close]' );
			if ( close ) { close.focus(); }
			slideTo( true );
			centerThumb( true );
		} );

		// Close the dialog (and the full-screen view over it), release the page and return focus; safe to call more than once.
		var done = function () {
			if ( box && box.open ) { box.close(); }
			if ( dlg.open ) { dlg.close(); }
			lock();
			if ( trigger ) { var t = trigger; trigger = null; t.focus(); }
		};

		g.addEventListener( 'click', function ( event ) {
			var t = event.target;
			var step = t.closest( '[data-gallery-step]' );
			if ( step ) {
				show( cur + parseInt( step.getAttribute( 'data-gallery-step' ), 10 ) );
				return;
			}
			var go = t.closest( '[data-gallery-go]' );
			if ( go ) {
				show( parseInt( go.getAttribute( 'data-gallery-go' ), 10 ) );
				return;
			}
			var slide = t.closest( '[data-gallery-open]' );
			if ( slide && box ) {
				var i = track ? [].indexOf.call( track.children, slide ) : -1;
				if ( i > -1 && i !== cur ) { show( i, true ); } // a swipe that has not settled yet
				syncBox();
				box.showModal();
				lock();
				return;
			}
			// Full-screen view: its close button or the dimmed area around the image.
			if ( box && box.open ) {
				if ( t.closest( '[data-gallery-close]' ) || t === box ) { box.close(); }
				return;
			}
			// Details dialog: ✕ or the dimmed area outside the card.
			if ( dlg.open && ( t === dlg || t.closest( '[data-project-close]' ) ) ) { done(); }
		} );

		dlg.addEventListener( 'keydown', function ( event ) {
			if ( event.key === 'Escape' ) { event.preventDefault(); done(); }
		} );
		dlg.addEventListener( 'close', done );

		if ( box ) {
			box.addEventListener( 'close', lock );
			box.addEventListener( 'keydown', function ( event ) {
				if ( event.key === 'ArrowRight' ) { show( cur + 1 ); }
				if ( event.key === 'ArrowLeft' ) { show( cur - 1 ); }
			} );
		}
	} );

	/* ── AI network canvas: the hero, and a smaller one behind the Agents panel (data-ai-canvas="small") ── */
	function aiNet( cv ) {
		var ctx = cv.getContext && cv.getContext( '2d' );
		if ( ! ctx ) {
			return;
		}

		var small = cv.getAttribute( 'data-ai-canvas' ) === 'small';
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
			var A = cs.getPropertyValue( '--accent' ).trim() || '#FFB162';
			var INK = cs.getPropertyValue( '--ink' ).trim() || '#fff';
			// The Agents panel is wide and short, so it uses a fixed scale instead of its height.
			var D = small ? 420 : Math.min( W, H ), i, j, n;

			ctx.clearRect( 0, 0, W, H );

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
			// The pointer pushes nodes away; a click sends a stronger burst. Listen on the parent card so its text doesn't block it.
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
				var R = ( small ? 420 : Math.min( W, H ) ) * 0.35;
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

			// Pause the animation while the canvas is off-screen.
			if ( 'IntersectionObserver' in window ) {
				new IntersectionObserver( function ( entries ) {
					visible = entries[ 0 ].isIntersecting;
					if ( visible && ! raf ) { raf = requestAnimationFrame( frame ); }
				} ).observe( cv );
			}
			raf = requestAnimationFrame( frame );
		}
	}

	Array.prototype.forEach.call( document.querySelectorAll( '[data-ai-canvas]' ), aiNet );
} )();
