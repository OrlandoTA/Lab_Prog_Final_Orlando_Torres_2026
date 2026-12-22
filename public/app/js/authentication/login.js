document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('form-authentication');
    const usuario = document.getElementById('usuario');
    const clave = document.getElementById('clave');

    function marcar(input, mensaje) {
        input.classList.add('is-invalid');
        input.parentElement.querySelector('.invalid-feedback').textContent = mensaje;
    }

    function limpiar() {
        usuario.classList.remove('is-invalid');
        clave.classList.remove('is-invalid');
    }

    // Al escribir, se quitan las marcas rojas
    [usuario, clave].forEach(input => input.addEventListener('input', limpiar));

    form.addEventListener('submit', (e) => {
        limpiar();
        let primerInvalido = null;

        if (usuario.value.trim() === '') {
            marcar(usuario, 'Ingrese su nombre de usuario.');
            primerInvalido = usuario;
        }
        if (clave.value === '') {
            marcar(clave, 'Ingrese su contraseña.');
            primerInvalido = primerInvalido ?? clave;
        }

        if (primerInvalido) {
            e.preventDefault();   // no se envía el formulario
            primerInvalido.focus();
        }
    });
});