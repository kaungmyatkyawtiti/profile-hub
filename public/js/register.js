const form = document.querySelector('.register-form');
const password = document.querySelector('input[name="password"]');
const confirmPassword = document.querySelector('input[name="confirm-password"]');
const errorDiv = document.getElementById('password-error');

form.addEventListener('submit', function(event) {
  if (password.value !== confirmPassword.value) {
    event.preventDefault();

    errorDiv.style.display = 'flex';
    errorDiv.innerText = "Passwords do not match!";
  } else {
    errorDiv.style.display = 'none';
  }
});
