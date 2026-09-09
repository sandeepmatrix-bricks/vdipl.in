{{-- Client-side validation for the Contact & Service enquiry forms.
     Mirrors the server-side rules in HomeController@contact_send / @service_send. --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('ContactApplicationForm');
    if (!form) return;
    const submitBtn = form.querySelector('button[type="submit"]');

    function showError(field, message) {
        const error = document.createElement('span');
        error.className = 'invalid-feedback js-error';
        error.setAttribute('role', 'alert');
        error.style.display = 'block';
        error.innerHTML = '<strong>' + message + '</strong>';
        field.parentNode.insertBefore(error, field.nextSibling);
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        // Clear previous JS errors (leave Laravel server errors untouched).
        form.querySelectorAll('.invalid-feedback.js-error').forEach(function (el) { el.remove(); });

        let isValid = true;
        const fail = function (field, msg) { showError(field, msg); isValid = false; };

        const name    = form.FirstName;
        const email   = form.Email;
        const phone   = form.PhoneNumber;
        const message = form.user_message;

        // First name
        if (!name.value.trim()) fail(name, 'First name is required');

        // Email
        if (!email.value.trim()) fail(email, 'Email is required');
        else if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email.value.trim()))
            fail(email, 'Please enter a valid email address');

        // Phone: 7 to 15 digits
        const phoneVal = phone.value.trim();
        if (!phoneVal) fail(phone, 'Phone number is required');
        else if (!/^\d{7,15}$/.test(phoneVal))
            fail(phone, 'Phone number must be 7 to 15 digits');

        // Message
        if (!message.value.trim()) fail(message, 'Message is required');

        // reCAPTCHA (only if the widget script has loaded; skipped on localhost)
        const isLocalhost = ['localhost', '127.0.0.1', '::1'].includes(location.hostname);
        if (!isLocalhost && typeof grecaptcha !== 'undefined' && !grecaptcha.getResponse()) {
            const box = form.querySelector('.g-recaptcha');
            if (box) {
                const error = document.createElement('span');
                error.className = 'invalid-feedback js-error';
                error.setAttribute('role', 'alert');
                error.style.display = 'block';
                error.style.textAlign = 'center';
                error.innerHTML = '<strong>Please complete the reCAPTCHA</strong>';
                box.parentNode.appendChild(error);
            }
            isValid = false;
        }

        if (!isValid) return;

        submitBtn.disabled = true;
        submitBtn.innerText = 'Sending...';
        form.submit();
    });

    // Block non-numeric typing in the phone field for better UX.
    const phoneInput = form.PhoneNumber;
    if (phoneInput) {
        phoneInput.addEventListener('input', function () {
            this.value = this.value.replace(/[^\d]/g, '');
        });
    }
});
</script>
