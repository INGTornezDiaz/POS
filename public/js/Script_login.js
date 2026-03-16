document.addEventListener('DOMContentLoaded', function () {
    var toggleBtn = document.getElementById('togglePassword');
    var passwordInput = document.getElementById('password');
    var icon = document.getElementById('togglePasswordIcon');

    if (toggleBtn && passwordInput && icon) {
        toggleBtn.addEventListener('click', function () {
            var isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            icon.classList.remove(isPassword ? 'bi-eye' : 'bi-eye-slash');
            icon.classList.add(isPassword ? 'bi-eye-slash' : 'bi-eye');
            toggleBtn.setAttribute('title', isPassword ? 'Ocultar contraseña' : 'Mostrar contraseña');
            toggleBtn.setAttribute('aria-label', isPassword ? 'Ocultar contraseña' : 'Mostrar contraseña');
        });
    }
});
