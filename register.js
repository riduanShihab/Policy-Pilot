// Show the registration modal
function showRegisterModal() {
  document.getElementById('registerModal').style.display = 'block';
  document.getElementById('loginModal').style.display = 'none';
}

// Hide the registration modal
function hideRegisterModal() {
  document.getElementById('registerModal').style.display = 'none';
}

// Optional: validate registration form before submitting
function register(event) {
  event.preventDefault(); // prevent form from submitting immediately

  var email = document.getElementById('reg_email').value;
  var password = document.getElementById('reg_password').value;

  if (email.trim() === '' || password.trim() === '') {
    alert('Please fill in all fields.');
    return false;
  }

  // If using PHP backend, you can now submit the form
  document.getElementById('registrationForm').submit();
}
