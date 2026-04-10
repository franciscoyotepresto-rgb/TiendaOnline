function validarPerfil() {
    let nombre = document.getElementById('nombre').value.trim();
    let apellido_p = document.getElementById('apellido_p').value.trim();
    let apellido_m = document.getElementById('apellido_m').value.trim();
    let edad = document.getElementById('edad').value;
    let telefono = document.getElementById('telefono').value.trim();
    let password = document.getElementById('password').value;
    let confirm = document.getElementById('confirm_password').value;

    // Validar nombre (solo letras)
    if (nombre === '') {
        alert('El nombre es obligatorio.');
        return false;
    }
    if (!/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/.test(nombre)) {
        alert('El nombre solo puede contener letras y espacios.');
        return false;
    }

    // Validar apellido paterno
    if (apellido_p === '') {
        alert('El apellido paterno es obligatorio.');
        return false;
    }
    if (!/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/.test(apellido_p)) {
        alert('El apellido paterno solo puede contener letras y espacios.');
        return false;
    }

    // Apellido materno opcional
    if (apellido_m !== '' && !/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/.test(apellido_m)) {
        alert('El apellido materno solo puede contener letras y espacios.');
        return false;
    }

    // Edad
    if (edad === '' || edad < 18 || edad > 99) {
        alert('La edad debe estar entre 18 y 99 años.');
        return false;
    }

    // Teléfono
    if (telefono !== '' && !/^[0-9\-]+$/.test(telefono)) {
        alert('El teléfono solo puede contener números y guiones.');
        return false;
    }

    // Contraseña (si se ingresa)
    if (password !== '' && password.length < 6) {
        alert('La contraseña debe tener al menos 6 caracteres.');
        return false;
    }
    if (password !== confirm) {
        alert('Las contraseñas no coinciden.');
        return false;
    }

    return true;
}