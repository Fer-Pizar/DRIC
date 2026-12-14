<script>
    (() => {
        const form = document.getElementById(@json($emailValidationForm));
        const email = document.getElementById('email');
        const error = document.getElementById(@json($emailValidationError));

        function validateEmail() {
            const value = email.value.trim();
            const valid = value.length <= 255 && email.validity.valid
                && /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value) && !/--|''/.test(value);
            error.textContent = valid ? '' : 'Ingresa un correo válido.';
            error.hidden = valid;
            email.setAttribute('aria-invalid', String(!valid));
            return valid;
        }

        email.addEventListener('blur', validateEmail);
        email.addEventListener('input', validateEmail);
        email.addEventListener('invalid', (event) => {
            event.preventDefault();
            validateEmail();
            email.focus();
        });
        form.addEventListener('submit', (event) => {
            if (!validateEmail()) {
                event.preventDefault();
                email.focus();
            }
        });
    })();
</script>
