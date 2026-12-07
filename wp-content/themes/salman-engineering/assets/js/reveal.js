/**
 * Reveal-on-scroll.
 *
 * The design system permits exactly one animation: a subtle fade-in as
 * sections enter the viewport. This file is deliberately tiny and has no
 * dependencies, so it cannot break the page if it fails to load.
 *
 * SAFETY MODEL — the important part:
 *
 * Content must never depend on JavaScript to be visible. An earlier version
 * of this file hid every `.ae-reveal` element immediately and revealed them
 * on scroll; if the script failed, or a crawler did not scroll, large parts
 * of the page were invisible.
 *
 * So hiding is opt-in and reversible:
 *
 *   1. Nothing is hidden until this script runs AND confirms it can observe.
 *   2. The `ae-reveal--armed` class on <html> is what enables hiding.
 *   3. A watchdog timer reveals everything after a short delay regardless,
 *      so a missed intersection can never strand a section at opacity 0.
 *   4. `prefers-reduced-motion` disables the whole effect.
 *
 * @package SalmanEngineering
 */

( function () {
	'use strict';

	var root = document.documentElement;

	// Bail out entirely rather than risk hiding content we cannot show again.
	if ( ! ( 'IntersectionObserver' in window ) ) {
		return;
	}

	if ( window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}

	function init() {
		var targets = document.querySelectorAll( '.ae-reveal' );

		if ( ! targets.length ) {
			return;
		}

		var observer = new IntersectionObserver(
			function ( entries ) {
				entries.forEach( function ( entry ) {
					if ( entry.isIntersecting ) {
						entry.target.classList.add( 'is-visible' );
						observer.unobserve( entry.target );
					}
				} );
			},
			{
				rootMargin: '0px 0px -10% 0px',
				threshold: 0.05
			}
		);

		targets.forEach( function ( el ) {
			observer.observe( el );
		} );

		// Arm the animation only now that the observer is watching.
		root.classList.add( 'ae-reveal--armed' );

		// Watchdog: reveal anything still hidden after a few seconds, no matter
		// why the observer did not fire. Guarantees content is never stranded.
		window.setTimeout( function () {
			document.querySelectorAll( '.ae-reveal:not(.is-visible)' ).forEach( function ( el ) {
				// Only reveal elements already within or above the viewport;
				// sections further down should still animate in normally.
				var rect = el.getBoundingClientRect();
				if ( rect.top < window.innerHeight ) {
					el.classList.add( 'is-visible' );
				}
			} );
		}, 3000 );

		// Belt and braces: if anything is still hidden after 10 seconds —
		// for example the user never scrolls and the page is short — show it.
		window.setTimeout( function () {
			root.classList.remove( 'ae-reveal--armed' );
		}, 10000 );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();

/**
 * Clients & Partners logo carousel.
 */
( function () {
	'use strict';

	function initClientsCarousel() {
		var carousels = document.querySelectorAll( '[data-ae-carousel]' );
		if ( ! carousels.length ) {
			return;
		}

		var reducedMotion = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

		carousels.forEach( function ( carousel ) {
			var track = carousel.querySelector( '.ae-clients-track' );
			var section = carousel.closest( '.ae-section' );
			var prevBtn = section ? section.querySelector( '[data-dir="prev"]' ) : null;
			var nextBtn = section ? section.querySelector( '[data-dir="next"]' ) : null;
			if ( ! track || ! track.children.length ) {
				return;
			}

			var index = 0;
			var timer = null;

			function getStepMetrics() {
				var items = track.children;
				var first = items[ 0 ];
				var style = window.getComputedStyle( track );
				var gap = parseFloat( style.columnGap || style.gap || '8' ) || 8;
				var itemW = first.getBoundingClientRect().width + gap;
				var visible = Math.max( 1, Math.round( carousel.getBoundingClientRect().width / itemW ) );
				var maxIdx = Math.max( 0, items.length - visible );
				return { itemW: itemW, maxIdx: maxIdx };
			}

			function goTo( nextIdx ) {
				var m = getStepMetrics();
				if ( nextIdx < 0 ) {
					index = m.maxIdx;
				} else if ( nextIdx > m.maxIdx ) {
					index = 0;
				} else {
					index = nextIdx;
				}
				track.style.transform = 'translate3d(' + ( -index * m.itemW ) + 'px, 0, 0)';
			}

			function stopAuto() {
				if ( timer ) {
					window.clearInterval( timer );
					timer = null;
				}
			}

			function startAuto() {
				if ( reducedMotion ) {
					return;
				}
				stopAuto();
				timer = window.setInterval( function () {
					goTo( index + 1 );
				}, 3000 );
			}

			if ( prevBtn ) {
				prevBtn.addEventListener( 'click', function () {
					goTo( index - 1 );
					startAuto();
				} );
			}

			if ( nextBtn ) {
				nextBtn.addEventListener( 'click', function () {
					goTo( index + 1 );
					startAuto();
				} );
			}

			carousel.addEventListener( 'mouseenter', stopAuto );
			carousel.addEventListener( 'mouseleave', startAuto );
			carousel.addEventListener( 'focusin', stopAuto );
			carousel.addEventListener( 'focusout', startAuto );
			window.addEventListener( 'resize', function () {
				goTo( index );
			} );

			startAuto();
		} );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', initClientsCarousel );
	} else {
		initClientsCarousel();
	}
} )();

/**
 * Lightbox image preview for large facility/project images (excludes logos).
 */
( function () {
	'use strict';

	function initImageLightbox() {
		var imgs = document.querySelectorAll( '.ae-project__media img, .ae-home-about__media img' );
		if ( ! imgs.length ) {
			return;
		}

		var overlay = document.createElement( 'div' );
		overlay.className = 'ae-lightbox';
		overlay.setAttribute( 'role', 'dialog' );
		overlay.setAttribute( 'aria-modal', 'true' );
		overlay.setAttribute( 'aria-label', 'Image preview' );
		overlay.innerHTML =
			'<button type="button" class="ae-lightbox__close" aria-label="Close preview">&times;</button>' +
			'<div class="ae-lightbox__dialog">' +
				'<img class="ae-lightbox__img" src="" alt="">' +
				'<p class="ae-lightbox__caption"></p>' +
			'</div>';
		document.body.appendChild( overlay );

		var previewImg = overlay.querySelector( '.ae-lightbox__img' );
		var captionEl = overlay.querySelector( '.ae-lightbox__caption' );
		var closeBtn = overlay.querySelector( '.ae-lightbox__close' );
		var lastTrigger = null;

		function openPreview( img ) {
			lastTrigger = img;
			previewImg.src = img.currentSrc || img.src;
			previewImg.alt = img.alt || '';
			captionEl.textContent = img.alt || '';
			overlay.classList.add( 'is-open' );
			document.body.style.overflow = 'hidden';
			closeBtn.focus();
		}

		function closePreview() {
			if ( ! overlay.classList.contains( 'is-open' ) ) {
				return;
			}
			overlay.classList.remove( 'is-open' );
			document.body.style.overflow = '';
			if ( lastTrigger && typeof lastTrigger.focus === 'function' ) {
				lastTrigger.focus();
			}
		}

		imgs.forEach( function ( img ) {
			img.setAttribute( 'tabindex', '0' );
			img.setAttribute( 'role', 'button' );
			img.setAttribute( 'aria-label', ( img.alt ? img.alt + ' — ' : '' ) + 'Click to preview image' );

			img.addEventListener( 'click', function () {
				openPreview( img );
			} );

			img.addEventListener( 'keydown', function ( e ) {
				if ( e.key === 'Enter' || e.key === ' ' ) {
					e.preventDefault();
					openPreview( img );
				}
			} );
		} );

		closeBtn.addEventListener( 'click', closePreview );
		overlay.addEventListener( 'click', function ( e ) {
			if ( e.target === overlay ) {
				closePreview();
			}
		} );
		document.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' ) {
				closePreview();
			}
		} );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', initImageLightbox );
	} else {
		initImageLightbox();
	}
} )();
