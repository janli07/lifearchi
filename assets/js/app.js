document.addEventListener('DOMContentLoaded', () => {
  // Regex patterns (mirror server-side)
  const patterns = {
    name: /^[A-Za-z\s]{2,50}$/,
    email: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
    password: /^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d!@#$%^&*()_\-={}\[\]:;"'<>,.?\/]{8,}$/
  };

  function setFieldError(field, message) {
    if (!field) return;
    const wrapper = field.closest('.field') || field.parentElement;
    if (!wrapper) return;
    const errorEl = wrapper.querySelector('.field-error-text');
    field.classList.toggle('field-error', !!message);
    if (errorEl) {
      errorEl.textContent = message || '';
    }
  }

  function attachSignupValidation() {
    const form = document.getElementById('register-form');
    if (!form) return;
    const nameInput = form.querySelector('input[name="name"]');
    const emailInput = form.querySelector('input[name="email"]');
    const passInput = form.querySelector('input[name="password"]');
    const confirmInput = form.querySelector('input[name="confirm"]');

    form.addEventListener('submit', (e) => {
      let valid = true;

      // Name
      if (!nameInput.value.trim() || !patterns.name.test(nameInput.value.trim())) {
        setFieldError(nameInput, 'Name must be 2–50 letters and spaces only.');
        valid = false;
      } else {
        setFieldError(nameInput, '');
      }

      // Email
      if (!emailInput.value.trim() || !patterns.email.test(emailInput.value.trim())) {
        setFieldError(emailInput, 'Enter a valid email address.');
        valid = false;
      } else {
        setFieldError(emailInput, '');
      }

      // Password
      if (!patterns.password.test(passInput.value)) {
        setFieldError(passInput, 'Password must be 8+ chars with at least 1 letter and 1 number.');
        valid = false;
      } else {
        setFieldError(passInput, '');
      }

      // Confirm
      if (confirmInput.value !== passInput.value || !confirmInput.value) {
        setFieldError(confirmInput, 'Passwords must match.');
        valid = false;
      } else {
        setFieldError(confirmInput, '');
      }

      if (!valid) {
        e.preventDefault();
      }
    });
  }

  function attachLoginValidation() {
    const form = document.getElementById('login-form');
    if (!form) return;
    const emailInput = form.querySelector('input[name="email"]');
    const passInput = form.querySelector('input[name="password"]');

    form.addEventListener('submit', (e) => {
      let valid = true;

      if (!emailInput.value.trim() || !patterns.email.test(emailInput.value.trim())) {
        setFieldError(emailInput, 'Enter a valid email address.');
        valid = false;
      } else {
        setFieldError(emailInput, '');
      }

      if (!passInput.value) {
        setFieldError(passInput, 'Password is required.');
        valid = false;
      } else {
        setFieldError(passInput, '');
      }

      if (!valid) {
        e.preventDefault();
      }
    });
  }

  attachSignupValidation();
  attachLoginValidation();
});

