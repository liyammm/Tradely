import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();


document.addEventListener('DOMContentLoaded', () => {
    const forms = document.querySelectorAll('form'); // select all forms on the page

    forms.forEach(form => {
        const button = form.querySelector('#submitBtn');
        const spinner = form.querySelector('#spinner');

        if (button && spinner) {
            form.addEventListener('submit', () => {
                spinner.classList.remove('hidden'); // show spinner
                button.setAttribute('disabled', true); // disable button
            });
        }
    });
});
