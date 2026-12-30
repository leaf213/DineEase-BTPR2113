function togglePassword() {
    const password = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');
    const button = document.querySelector('.toggle-password');

    if (password.type === 'password') {

        // Show password
        password.type = 'text';

        eyeIcon.classList.remove('fa-eye-slash');
        eyeIcon.classList.add('fa-eye');

        button.setAttribute('aria-label', 'Hide password');

    } else {

        // Hide password
        password.type = 'password';

        eyeIcon.classList.remove('fa-eye');
        eyeIcon.classList.add('fa-eye-slash');

        button.setAttribute('aria-label', 'Show password');

    }
}