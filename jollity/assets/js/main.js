/* Jollity Education — front-end interactions (no dependencies). */
( function () {
	'use strict';
	var d = document;
	var cfg = window.JEC || {};
	var reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	d.documentElement.classList.add( 'js' );

	function $( s, c ) { return ( c || d ).querySelector( s ); }
	function $$( s, c ) { return Array.prototype.slice.call( ( c || d ).querySelectorAll( s ) ); }

	/* Sticky header shadow + back to top */
	var header = $( '[data-header]' );
	var toTop = $( '[data-to-top]' );
	var ticking = false;
	function onScroll() {
		var y = window.scrollY;
		if ( header ) header.classList.toggle( 'is-scrolled', y > 10 );
		if ( toTop ) toTop.hidden = y < 700;
		ticking = false;
	}
	window.addEventListener( 'scroll', function () {
		if ( ! ticking ) { window.requestAnimationFrame( onScroll ); ticking = true; }
	}, { passive: true } );
	onScroll();
	if ( toTop ) toTop.addEventListener( 'click', function () { window.scrollTo( { top: 0, behavior: reduce ? 'auto' : 'smooth' } ); } );

	/* Mobile navigation drawer */
	var nav = $( '[data-nav]' );
	var openBtn = $( '[data-nav-open]' );
	var closeBtn = $( '[data-nav-close]' );
	var overlay = $( '[data-nav-overlay]' );
	function setNav( open ) {
		if ( ! nav ) return;
		nav.classList.toggle( 'is-open', open );
		if ( overlay ) overlay.hidden = ! open;
		if ( openBtn ) openBtn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		d.body.style.overflow = open ? 'hidden' : '';
		if ( open ) {
			var first = $( 'a, button', nav );
			if ( first ) setTimeout( function () { first.focus(); }, 50 );
		} else if ( openBtn ) {
			openBtn.focus();
		}
	}
	if ( openBtn ) openBtn.addEventListener( 'click', function () { setNav( true ); } );
	if ( closeBtn ) closeBtn.addEventListener( 'click', function () { setNav( false ); } );
	if ( overlay ) overlay.addEventListener( 'click', function () { setNav( false ); } );
	d.addEventListener( 'keydown', function ( e ) {
		if ( e.key === 'Escape' ) {
			if ( nav && nav.classList.contains( 'is-open' ) ) setNav( false );
			closeSearch();
			$$( '.primary-nav li.is-open' ).forEach( function ( li ) { li.classList.remove( 'is-open' ); } );
		}
	} );
	window.addEventListener( 'resize', function () {
		if ( window.innerWidth > 1279 && nav && nav.classList.contains( 'is-open' ) ) setNav( false );
	} );
	$$( '.submenu-toggle' ).forEach( function ( btn ) {
		btn.addEventListener( 'click', function ( e ) {
			e.preventDefault();
			var li = btn.parentElement;
			var open = ! li.classList.contains( 'is-open' );
			$$( ':scope > li.is-open', li.parentElement ).forEach( function ( o ) {
				if ( o !== li ) { o.classList.remove( 'is-open' ); var b = $( '.submenu-toggle', o ); if ( b ) b.setAttribute( 'aria-expanded', 'false' ); }
			} );
			li.classList.toggle( 'is-open', open );
			btn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		} );
	} );

	/* Header search panel */
	var searchBtn = $( '[data-search-open]' );
	var searchPanel = $( '[data-search-panel]' );
	function closeSearch() {
		if ( searchPanel && ! searchPanel.hidden ) {
			searchPanel.hidden = true;
			searchBtn.setAttribute( 'aria-expanded', 'false' );
		}
	}
	if ( searchBtn && searchPanel ) {
		searchBtn.addEventListener( 'click', function () {
			var open = searchPanel.hidden;
			searchPanel.hidden = ! open;
			searchBtn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			if ( open ) { var i = $( 'input[type="search"]', searchPanel ); if ( i ) i.focus(); }
		} );
	}

	/* Reveal on scroll + counters */
	function countUp( el ) {
		var target = parseFloat( el.getAttribute( 'data-count' ) );
		if ( isNaN( target ) ) return;
		var decimals = ( el.getAttribute( 'data-count' ).split( '.' )[ 1 ] || '' ).length;
		if ( reduce ) { el.textContent = target.toFixed( decimals ); return; }
		var start = null;
		var dur = 1600;
		function step( ts ) {
			if ( ! start ) start = ts;
			var p = Math.min( 1, ( ts - start ) / dur );
			var eased = 1 - Math.pow( 1 - p, 3 );
			el.textContent = ( target * eased ).toFixed( decimals );
			if ( p < 1 ) window.requestAnimationFrame( step );
		}
		el.textContent = ( 0 ).toFixed( decimals );
		window.requestAnimationFrame( step );
	}
	if ( 'IntersectionObserver' in window ) {
		var io = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( en ) {
				if ( ! en.isIntersecting ) return;
				en.target.classList.add( 'is-in' );
				$$( '[data-count]', en.target ).forEach( countUp );
				io.unobserve( en.target );
			} );
		}, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 } );
		$$( '[data-reveal]' ).forEach( function ( el ) { io.observe( el ); } );
	} else {
		$$( '[data-reveal]' ).forEach( function ( el ) { el.classList.add( 'is-in' ); } );
	}

	/* Course filter tabs */
	$$( '.filter-tabs' ).forEach( function ( bar ) {
		var grid = bar.parentElement.querySelector( '[data-filter-grid]' );
		if ( ! grid ) return;
		bar.addEventListener( 'click', function ( e ) {
			var btn = e.target.closest( '.filter-tab' );
			if ( ! btn ) return;
			var f = btn.getAttribute( 'data-filter' );
			$$( '.filter-tab', bar ).forEach( function ( b ) {
				var on = b === btn;
				b.classList.toggle( 'is-active', on );
				b.setAttribute( 'aria-pressed', on ? 'true' : 'false' );
			} );
			$$( '.course-card', grid ).forEach( function ( card ) {
				var cats = ( card.getAttribute( 'data-cats' ) || '' ).split( ' ' );
				card.classList.toggle( 'is-hidden', f !== '*' && cats.indexOf( f ) === -1 );
			} );
		} );
	} );

	/* Slider buttons */
	$$( '[data-slider]' ).forEach( function ( s ) {
		var track = $( '.slider__track', s );
		var nav = $( '.slider__nav', s );
		var sync = function () { if ( nav ) nav.hidden = track.scrollWidth <= track.clientWidth + 4; };
		sync();
		window.addEventListener( 'resize', sync );
		$$( '.slider__btn', s ).forEach( function ( b ) {
			b.addEventListener( 'click', function () {
				var card = track.firstElementChild;
				var w = card ? card.getBoundingClientRect().width + 24 : track.clientWidth;
				track.scrollBy( { left: w * parseInt( b.getAttribute( 'data-dir' ), 10 ), behavior: reduce ? 'auto' : 'smooth' } );
			} );
		} );
	} );

	/* Enquiry forms (AJAX with graceful fallback) */
	$$( '[data-enquiry]' ).forEach( function ( form ) {
		form.addEventListener( 'submit', function ( e ) {
			if ( ! window.fetch || ! window.FormData ) return;
			e.preventDefault();
			var status = $( '.enquiry-form__status', form );
			var btn = $( 'button[type="submit"]', form );
			if ( ! form.checkValidity() ) {
				form.reportValidity();
				return;
			}
			var label = btn.innerHTML;
			btn.disabled = true;
			btn.innerHTML = '<span>' + ( cfg.i18n && cfg.i18n.sending ) + '</span>';
			fetch( cfg.ajaxUrl, { method: 'POST', body: new FormData( form ), credentials: 'same-origin' } )
				.then( function ( r ) { return r.json(); } )
				.then( function ( res ) {
					var ok = res && res.success;
					var msg = ( res && res.data && res.data.message ) || ( cfg.i18n && cfg.i18n.error );
					status.innerHTML = '';
					var p = d.createElement( 'p' );
					p.className = ok ? 'is-success' : 'is-error';
					p.textContent = msg;
					status.appendChild( p );
					if ( ok ) form.reset();
				} )
				.catch( function () {
					status.innerHTML = '<p class="is-error"></p>';
					status.firstChild.textContent = cfg.i18n && cfg.i18n.error;
				} )
				.finally( function () { btn.disabled = false; btn.innerHTML = label; } );
		} );
	} );

	/* Lightbox */
	$$( '[data-lightbox]' ).forEach( function ( g ) {
		var box;
		g.addEventListener( 'click', function ( e ) {
			var a = e.target.closest( 'a' );
			if ( ! a ) return;
			e.preventDefault();
			if ( ! box ) {
				box = d.createElement( 'div' );
				box.className = 'lightbox';
				box.setAttribute( 'role', 'dialog' );
				box.setAttribute( 'aria-modal', 'true' );
				box.innerHTML = '<button type="button" class="icon-btn" aria-label="' + ( ( cfg.i18n && cfg.i18n.close ) || 'Close' ) + '">✕</button><figure><img alt=""><p></p></figure>';
				d.body.appendChild( box );
				box.addEventListener( 'click', function ( ev ) { if ( ev.target === box || ev.target.closest( '.icon-btn' ) ) box.hidden = true; } );
				d.addEventListener( 'keydown', function ( ev ) { if ( ev.key === 'Escape' ) box.hidden = true; } );
			}
			$( 'img', box ).src = a.href;
			$( 'img', box ).alt = a.getAttribute( 'data-caption' ) || '';
			$( 'p', box ).textContent = a.getAttribute( 'data-caption' ) || '';
			box.hidden = false;
			$( '.icon-btn', box ).focus();
		} );
	} );

	/* three.js scenes — loaded lazily only when a scene is near the viewport */
	var scenes = $$( '[data-jec-scene]' );
	function webglOK() {
		try {
			var c = d.createElement( 'canvas' );
			return !! ( window.WebGLRenderingContext && ( c.getContext( 'webgl2' ) || c.getContext( 'webgl' ) ) );
		} catch ( err ) { return false; }
	}
	if ( scenes.length && cfg.enable3d && cfg.scene && webglOK() && 'IntersectionObserver' in window ) {
		var modPromise = null;
		var sio = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( en ) {
				if ( ! en.isIntersecting ) return;
				sio.unobserve( en.target );
				modPromise = modPromise || import( cfg.scene );
				modPromise.then( function ( m ) {
					m.mount( en.target, en.target.getAttribute( 'data-jec-scene' ), { reduce: reduce } );
				} ).catch( function ( err ) {
					if ( window.console ) console.warn( 'Jollity 3D scene unavailable', err );
				} );
			} );
		}, { rootMargin: '200px 0px' } );
		scenes.forEach( function ( s ) { sio.observe( s ); } );
	}
} )();
