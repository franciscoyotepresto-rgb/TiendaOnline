function validarRegistro() {
    // Obtener valores
    let nombre = document.getElementById('nombre').value.trim();
    let apellido_p = document.getElementById('apellido_p').value.trim();
    let apellido_m = document.getElementById('apellido_m').value.trim();
    let edad = document.getElementById('edad').value.trim();
    let sexo = document.getElementById('sexo').value;
    let telefono = document.getElementById('telefono').value.trim();
    let password = document.getElementById('password').value;
    let confirm = document.getElementById('confirm_password').value;

    // 1. Validar nombre (obligatorio, solo letras)
    if (nombre === '') {
        alert('El nombre es obligatorio.');
        return false;
    }
    if (!/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/.test(nombre)) {
        alert('El nombre solo puede contener letras y espacios.');
        return false;
    }

    // 2. Validar apellido paterno (obligatorio, solo letras)
    if (apellido_p === '') {
        alert('El apellido paterno es obligatorio.');
        return false;
    }
    if (!/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/.test(apellido_p)) {
        alert('El apellido paterno solo puede contener letras y espacios.');
        return false;
    }

    // 3. Validar apellido materno (opcional, pero si tiene contenido, solo letras)
    if (apellido_m !== '' && !/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/.test(apellido_m)) {
        alert('El apellido materno solo puede contener letras y espacios.');
        return false;
    }

    // 4. Validar edad (obligatorio, entero entre 18 y 99)
    if (edad === '') {
        alert('La edad es obligatoria.');
        return false;
    }
    edad = Number(edad);
    if (!Number.isInteger(edad) || edad < 18 || edad > 99) {
        alert('La edad debe ser un número entero entre 18 y 99.');
        return false;
    }

    // 5. Validar sexo (debe estar seleccionado)
    if (sexo === '') {
        alert('Debe seleccionar un sexo.');
        return false;
    }

    // 6. Validar teléfono (opcional, pero si tiene contenido, solo números y guiones)
    if (telefono !== '' && !/^[0-9\-]+$/.test(telefono)) {
        alert('El teléfono solo puede contener números y guiones.');
        return false;
    }

    // 7. Validar contraseñas
    if (password.length < 6) {
        alert('La contraseña debe tener al menos 6 caracteres.');
        return false;
    }
    if (password !== confirm) {
        alert('Las contraseñas no coinciden.');
        return false;
    }

    return true;
}