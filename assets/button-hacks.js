document.addEventListener('DOMContentLoaded', function () {
	// Find the login form, if present
	const loginForm = document.getElementById('loginform');
	if(!loginForm) return;

	// Find elements with button class names
	const buttonElements = loginForm.querySelectorAll('.button');
	buttonElements.forEach(button => {
		// Skip some buttons
		if(button.classList.contains('wp-hide-pw')) return;

		// For my older sites that use .btn naming conventions
		button.classList.add('btn');

		if(button.classList.contains('button-primary')) {
			// Basic method used on my older sites
			button.classList.add('btn-primary');
			// Comet Components method
			button.setAttribute('data-color-theme', 'primary');
		}

		if(button.classList.contains('button-secondary')) {
			// Basic method used on my older sites
			button.classList.add('btn-secondary');
			// Comet Components method
			button.setAttribute('data-color-theme', 'secondary');
		}
	});
});
