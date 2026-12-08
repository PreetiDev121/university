import { store } from '@wordpress/interactivity';

store('universityPrograms', {
	state: {
		filter: 'all',
		loading: false,
		empty: false
	},
	actions: {
		filter(event) {
			event.preventDefault();
			const link = event.target.closest('[data-filter]');
			if (!link) return;
			const context = link.dataset.filter || 'all';
			const path = context === 'all' ? '/programmes/' : '/programmes/' + context + '/';
			window.history.pushState({ filter: context }, '', path);
		}
	}
});
