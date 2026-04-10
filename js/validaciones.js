function validarRegistro() {
    let nombre = document.getElementById('nombre').value.trim();
    let apellido_p = document.getElementById('apellido_p').value.trim();
    let email = document.getElementById('email').value.trim();
    let password = document.getElementById('password').value;
    let confirm = document.getElementById('confirm_password').value;

    if (nombre === '' || apellido_p === '' || email === '' || password === '') {
        alert('Todos los campos obligatorios deben estar llenos.');
        return false;
    }

    if (password !== confirm) {
        alert('Las contraseñas no coinciden.');
        return false;
    }

    if (password.length < 6) {
        alert('La contraseña debe tener al menos 6 caracteres.');
        return false;
    }

    // Validación de email simple
    let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        alert('Correo electrónico no válido.');
        return false;
    }

    return true;
}