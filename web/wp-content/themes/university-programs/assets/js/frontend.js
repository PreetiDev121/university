(function () {
	'use strict';

	const config = window.universitiyProgramsConfig || {};
	const trackUrl = config.trackUrl || '/wp-json/programs/v1/track';

	function sendTracking(payload) {
		try {
			const body = JSON.stringify(payload);
			if (navigator.sendBeacon) {
				navigator.sendBeacon(trackUrl, new Blob([body], { type: 'application/json' }));
				return;
			}
			fetch(trackUrl, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body, keepalive: true }).catch(function () {});
		} catch (error) {
			// Tracking must never affect page behaviour.
		}
	}

	document.addEventListener('click', function (event) {
		const tracked = event.target.closest('[data-track]');
		if (!tracked) return;
		try {
			const payload = JSON.parse(tracked.getAttribute('data-track'));
			sendTracking(payload);
		} catch (error) {
			return;
		}
	});

	const menuButton = document.querySelector('.menu-toggle');
	const navigation = document.querySelector('.primary-navigation');
	if (menuButton && navigation) {
		menuButton.addEventListener('click', function () {
			const open = menuButton.getAttribute('aria-expanded') === 'true';
			menuButton.setAttribute('aria-expanded', String(!open));
			navigation.classList.toggle('is-open', !open);
		});
	}

	const dialog = document.getElementById('enquiry-dialog');
	if (dialog) {
		const form = document.getElementById('lead-form');
		const thankYou = dialog.querySelector('.thank-you');

		const resetEnquiryForm = function () {
			if (form) {
				form.hidden = false;
				form.reset();
			}
			if (thankYou) thankYou.hidden = true;
		};

		document.querySelectorAll('.apply-trigger, .enquiry-trigger').forEach(function (button) {
			button.addEventListener('click', function () {
				resetEnquiryForm();
				const programmeSelect = form && form.querySelector('[name="programme"]');
				if (programmeSelect && button.dataset.programId) {
					programmeSelect.value = button.dataset.programId;
				}
				if (typeof dialog.showModal === 'function') dialog.showModal();
				else dialog.setAttribute('open', '');
			});
		});
		const close = dialog.querySelector('.dialog-close');
		if (close) close.addEventListener('click', function () { dialog.close(); });

		if (form) {
			form.addEventListener('submit', function (event) {
				event.preventDefault();
				form.hidden = true;
				if (thankYou) thankYou.hidden = false;
			});
		}
		dialog.addEventListener('close', resetEnquiryForm);
		dialog.addEventListener('click', function (event) {
			if (event.target === dialog && typeof dialog.close === 'function') dialog.close();
		});
	}

	const carousel = document.querySelector('[data-home-carousel]');
	if (carousel) {
		const slides = Array.from(carousel.querySelectorAll('[data-home-slide]'));
		const dots = Array.from(carousel.querySelectorAll('[data-carousel-dot]'));
		let activeIndex = 0;
		let carouselTimer;

		const showSlide = function (index) {
			activeIndex = (index + slides.length) % slides.length;
			slides.forEach(function (slide, slideIndex) {
				const active = slideIndex === activeIndex;
				slide.classList.toggle('is-active', active);
				slide.setAttribute('aria-hidden', String(!active));
			});
			dots.forEach(function (dot, dotIndex) {
				const active = dotIndex === activeIndex;
				dot.classList.toggle('is-active', active);
				dot.setAttribute('aria-current', String(active));
			});
		};

		const stopCarousel = function () {
			window.clearInterval(carouselTimer);
		};

		const startCarousel = function () {
			stopCarousel();
			if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
				carouselTimer = window.setInterval(function () {
					showSlide(activeIndex + 1);
				}, 6000);
			}
		};

		carousel.addEventListener('click', function (event) {
			const previous = event.target.closest('[data-carousel-previous]');
			const next = event.target.closest('[data-carousel-next]');
			const dot = event.target.closest('[data-carousel-dot]');
			if (previous) showSlide(activeIndex - 1);
			if (next) showSlide(activeIndex + 1);
			if (dot) showSlide(Number(dot.dataset.carouselDot));
		});
		carousel.addEventListener('mouseenter', stopCarousel);
		carousel.addEventListener('mouseleave', startCarousel);
		carousel.addEventListener('focusin', stopCarousel);
		carousel.addEventListener('focusout', function (event) {
			if (!carousel.contains(event.relatedTarget)) startCarousel();
		});
		startCarousel();
	}

	const filterContainer = document.querySelector('.program-listing');
	if (filterContainer) {
		document.querySelectorAll('.filter-link').forEach(function (link) {
			link.addEventListener('click', function (event) {
				event.preventDefault();
				const filter = link.dataset.filter || 'all';
				document.querySelectorAll('.filter-link').forEach(function (item) {
					item.classList.toggle('is-active', item === link);
					item.setAttribute('aria-pressed', String(item === link));
				});
				const loading = filterContainer.querySelector('.loading-state');
				const empty = filterContainer.querySelector('.empty-state');
				if (loading) loading.hidden = false;
				window.setTimeout(function () {
					let visibleCount = 0;
					document.querySelectorAll('.program-group').forEach(function (group) {
						const visible = filter === 'all' || group.dataset.programType === filter;
						group.hidden = !visible;
						if (visible) visibleCount += group.querySelectorAll('.program-card').length;
					});
					if (loading) loading.hidden = true;
					if (empty) empty.hidden = visibleCount !== 0;
					const url = filter === 'all' ? '/programmes/' : '/programmes/' + filter + '/';
					window.history.pushState({ filter }, '', url);
				}, 180);
			});
		});
	}
}());
