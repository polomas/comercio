import './bootstrap';
// Dynamically load admin CKEditor only when an admin description textarea exists
document.addEventListener('DOMContentLoaded', () => {
	const needsEditor = document.querySelector('textarea[name="description"], textarea#description, textarea.description');
	if (needsEditor) {
		import('./admin-ckeditor').then(module => {
			const init = module.default;
			if (typeof init === 'function') init();
		}).catch(err => console.error('Failed to load admin CKEditor chunk:', err));
	}
});
