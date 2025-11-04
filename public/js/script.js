// =======================
// LOGIN FORM
// =======================
const loginForm = document.getElementById('loginForm');
const email = document.getElementById('email');
const password = document.getElementById('password');
const togglePassword = document.getElementById('togglePassword');
const emailError = document.getElementById('emailError');
const passwordError = document.getElementById('passwordError');

// Toggle eye icon for login password
if (togglePassword) {
  togglePassword.addEventListener('click', () => {
    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
    password.setAttribute('type', type);
    togglePassword.classList.toggle('fa-eye');
    togglePassword.classList.toggle('fa-eye-slash');
  });
}

// Login form validation
if (loginForm) {
  loginForm.addEventListener('submit', (e) => {
    e.preventDefault();
    let valid = true;
    emailError.textContent = '';
    passwordError.textContent = '';
    email.style.border = '1px solid #ccc';
    password.style.border = '1px solid #ccc';

    if (!email.value.trim()) {
      emailError.textContent = 'Email or Username is required';
      email.style.border = '1px solid red';
      valid = false;
    } else {
      // Optional: if you want, you can enforce minimum username length
      if (email.value.includes('@')) {
        // Simple email check
        if (!/\S+@\S+\.\S+/.test(email.value)) {
          emailError.textContent = 'Please enter a valid email';
          email.style.border = '1px solid red';
          valid = false;
        }
      } else {
        // Optional username validation
        if (email.value.length < 3) {
          emailError.textContent = 'Username must be at least 3 characters';
          email.style.border = '1px solid red';
          valid = false;
        }
      }
    }


    if (!password.value.trim()) {
      passwordError.textContent = 'Password is required';
      password.style.border = '1px solid red';
      valid = false;
    } else if (password.value.length < 6) {
      passwordError.textContent = 'Password must be at least 6 characters';
      password.style.border = '1px solid red';
      valid = false;
    }

    if (valid) {
      loginForm.submit();
    }
  });
}

// =======================
// REGISTRATION FORM
// =======================
const registerForm = document.getElementById('registerForm');
const fullName = document.getElementById('name');
const username = document.getElementById('username');
const regEmail = document.getElementById('regEmail') || document.getElementById('email'); // fallback
const regPassword = document.getElementById('regPassword') || document.getElementById('password');
const confirmPassword = document.getElementById('confirmPassword');
const toggleRegPassword = document.getElementById('toggleRegPassword');
const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');

const nameError = document.getElementById('nameError');
const usernameError = document.getElementById('usernameError');
const regEmailError = document.getElementById('emailError');
const regPasswordError = document.getElementById('passwordError');
const confirmPasswordError = document.getElementById('confirmPasswordError');

// Toggle visibility for registration password fields
if (toggleRegPassword) {
  toggleRegPassword.addEventListener('click', () => {
    const type = regPassword.getAttribute('type') === 'password' ? 'text' : 'password';
    regPassword.setAttribute('type', type);
    toggleRegPassword.classList.toggle('fa-eye');
    toggleRegPassword.classList.toggle('fa-eye-slash');
  });
}

if (toggleConfirmPassword) {
  toggleConfirmPassword.addEventListener('click', () => {
    const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
    confirmPassword.setAttribute('type', type);
    toggleConfirmPassword.classList.toggle('fa-eye');
    toggleConfirmPassword.classList.toggle('fa-eye-slash');
  });
}

// Registration form validation
if (registerForm) {
  registerForm.addEventListener('submit', (e) => {
    e.preventDefault();
    let valid = true;

    // Reset borders and errors
    [fullName, username, regEmail, regPassword, confirmPassword].forEach(el => {
      if (el) el.style.border = '1px solid #ccc';
    });

    [nameError, usernameError, regEmailError, regPasswordError, confirmPasswordError].forEach(el => {
      if (el) el.textContent = '';
    });

    // Validation rules
    if (!fullName.value.trim()) {
      nameError.textContent = 'Full name is required';
      fullName.style.border = '1px solid red';
      valid = false;
    }

    if (!username.value.trim()) {
      usernameError.textContent = 'Username is required';
      username.style.border = '1px solid red';
      valid = false;
    } else if (!/^[a-zA-Z0-9]+$/.test(username.value)) {
      usernameError.textContent = 'Username can only contain letters and numbers';
      username.style.border = '1px solid red';
      valid = false;
    }

    if (!regEmail.value.trim()) {
      regEmailError.textContent = 'Email is required';
      regEmail.style.border = '1px solid red';
      valid = false;
    } else if (!/\S+@\S+\.\S+/.test(regEmail.value)) {
      regEmailError.textContent = 'Enter a valid email address';
      regEmail.style.border = '1px solid red';
      valid = false;
    }

    if (!regPassword.value.trim()) {
      regPasswordError.textContent = 'Password is required';
      regPassword.style.border = '1px solid red';
      valid = false;
    } else if (regPassword.value.length < 6) {
      regPasswordError.textContent = 'Password must be at least 6 characters';
      regPassword.style.border = '1px solid red';
      valid = false;
    }

    if (!confirmPassword.value.trim()) {
      confirmPasswordError.textContent = 'Please confirm your password';
      confirmPassword.style.border = '1px solid red';
      valid = false;
    } else if (confirmPassword.value !== regPassword.value) {
      confirmPasswordError.textContent = 'Passwords do not match';
      confirmPassword.style.border = '1px solid red';
      valid = false;
    }

    if (valid) {
      registerForm.submit();
    }
  });
}
