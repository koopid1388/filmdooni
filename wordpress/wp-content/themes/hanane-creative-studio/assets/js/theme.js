/* Hanane Creative Studio — interface behaviour */
( function () {
	'use strict';

	var header = document.getElementById( 'site-header' );
	var nav = document.getElementById( 'site-nav' );
	var toggle = document.querySelector( '.nav-toggle' );

	function onScroll() {
		if ( ! header ) {
			return;
		}
		header.classList.toggle( 'is-scrolled', window.scrollY > 24 );
	}

	window.addEventListener( 'scroll', onScroll, { passive: true } );
	onScroll();

	if ( toggle && nav ) {
		toggle.addEventListener( 'click', function () {
			var open = nav.classList.toggle( 'is-open' );
			toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			document.body.classList.toggle( 'nav-open', open );
		} );

		nav.addEventListener( 'click', function ( event ) {
			if ( event.target.closest( 'a' ) ) {
				nav.classList.remove( 'is-open' );
				toggle.setAttribute( 'aria-expanded', 'false' );
				document.body.classList.remove( 'nav-open' );
			}
		} );

		document.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' === event.key && nav.classList.contains( 'is-open' ) ) {
				nav.classList.remove( 'is-open' );
				toggle.setAttribute( 'aria-expanded', 'false' );
				document.body.classList.remove( 'nav-open' );
			}
		} );
	}

	/* Reveal sections */
	var revealItems = document.querySelectorAll( '.section__head, .card, .service, .about__body, .order__intro, .order__form, .video-card' );
	if ( 'IntersectionObserver' in window ) {
		var revealObserver = new IntersectionObserver(
			function ( entries ) {
				entries.forEach( function ( entry ) {
					if ( entry.isIntersecting ) {
						entry.target.classList.add( 'is-visible' );
						revealObserver.unobserve( entry.target );
					}
				} );
			},
			{ threshold: 0.1, rootMargin: '0px 0px -8% 0px' }
		);
		Array.prototype.forEach.call( revealItems, function ( item ) {
			item.classList.add( 'reveal' );
			revealObserver.observe( item );
		} );
	}

	/* ---------- Video theatre ---------- */
	var theater = document.querySelector( '[data-theater]' );
	var stage = theater ? theater.querySelector( '[data-video-stage]' ) : null;
	var titleOut = theater ? theater.querySelector( '[data-video-title-out]' ) : null;

	function embed( type, url, file ) {
		if ( 'file' === type && file ) {
			return '<video class="video-player" controls preload="none" playsinline><source src="' + file + '"></video>';
		}
		var match = /(?:youtu\.be\/|[?&]v=)([A-Za-z0-9_-]{6,})/.exec( url || '' );
		if ( match ) {
			return '<iframe src="https://www.youtube-nocookie.com/embed/' + match[1] + '?rel=0" allowfullscreen allow="accelerometer; autoplay; clipboard-write; encrypted-media; picture-in-picture"></iframe>';
		}
		match = /vimeo\.com\/(\d+)/.exec( url || '' );
		if ( match ) {
			return '<iframe src="https://player.vimeo.com/video/' + match[1] + '" allowfullscreen></iframe>';
		}
		return '<p class="muted">' + ( ( window.hananeData && hananeData.videoMsg ) || 'Video unavailable' ) + '</p>';
	}

	function closeTheater() {
		if ( ! theater ) {
			return;
		}
		theater.classList.remove( 'is-open' );
		theater.setAttribute( 'hidden', '' );
		if ( stage ) {
			stage.innerHTML = '';
		}
		document.body.classList.remove( 'locked' );
	}

	document.addEventListener( 'click', function ( event ) {
		var trigger = event.target.closest( '[data-video-open]' );
		if ( trigger && theater ) {
			event.preventDefault();
			stage.innerHTML = embed( trigger.dataset.videoType, trigger.dataset.videoUrl, trigger.dataset.videoFile );
			titleOut.textContent = trigger.dataset.videoTitle || '';
			theater.removeAttribute( 'hidden' );
			theater.classList.add( 'is-open' );
			document.body.classList.add( 'locked' );
			var close = theater.querySelector( '[data-video-close]' );
			if ( close ) {
				close.focus();
			}
			return;
		}

		if ( event.target.closest( '[data-video-close]' ) ) {
			closeTheater();
		}
	} );

	document.addEventListener( 'keydown', function ( event ) {
		if ( 'Escape' === event.key ) {
			closeTheater();
		}
	} );

	/* ---------- Project overlay from the 3D boards ---------- */
	var overlay = null;

	function ensureOverlay() {
		if ( overlay ) {
			return overlay;
		}
		overlay = document.createElement( 'div' );
		overlay.className = 'video-theater project-modal';
		overlay.setAttribute( 'hidden', '' );
		overlay.innerHTML =
			'<div class="video-theater__bar"><p class="video-theater__title" data-modal-title></p><button type="button" class="btn btn--ghost btn--sm" data-modal-close>&times;</button></div>' +
			'<div class="project-modal__body"><div class="project-modal__media" data-modal-media></div><div class="project-modal__text"><p class="card__cat" data-modal-cat></p><h2 class="single__title" data-modal-heading></h2><p class="single__summary" data-modal-summary></p><a class="btn btn--gold" data-modal-link href="#">' +
			'مشاهدهٔ کامل پروژه</a></div></div>';
		document.body.appendChild( overlay );
		overlay.addEventListener( 'click', function ( event ) {
			if ( event.target === overlay || event.target.closest( '[data-modal-close]' ) ) {
				overlay.setAttribute( 'hidden', '' );
				overlay.classList.remove( 'is-open' );
				document.body.classList.remove( 'locked' );
			}
		} );
		return overlay;
	}

	document.addEventListener( 'hanane:project', function ( event ) {
		var data = event.detail || {};
		var box = ensureOverlay();
		box.querySelector( '[data-modal-title]' ).textContent = data.title || '';
		box.querySelector( '[data-modal-cat]' ).textContent = data.category || '';
		box.querySelector( '[data-modal-heading]' ).textContent = data.title || '';
		box.querySelector( '[data-modal-summary]' ).textContent = data.summary || '';
		box.querySelector( '[data-modal-link]' ).href = data.url || '#';
		var media = box.querySelector( '[data-modal-media]' );
		media.innerHTML = '';
		var images = ( data.gallery && data.gallery.length ? data.gallery : [ data.thumbFull || data.thumb ] ).filter( Boolean );
		images.forEach( function ( src ) {
			var img = document.createElement( 'img' );
			img.src = src;
			img.alt = data.title || '';
			img.loading = 'lazy';
			media.appendChild( img );
		} );
		box.removeAttribute( 'hidden' );
		box.classList.add( 'is-open' );
		document.body.classList.add( 'locked' );
	} );
} )();
