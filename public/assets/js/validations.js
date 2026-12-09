document.addEventListener('DOMContentLoaded', function () {
    const rxLetras      = /^[A-Za-zÁÉÍÓÚáéíóúÑñÜü\s]{2,100}$/;
    const rxRepetidas   = /([A-Za-zÁÉÍÓÚáéíóúÑñÜü])\1{2,}/i;
    const rxDobleSsFin  = /ss(?=\s|$)/i;
    const rxDobleInval  = /([bfghjkqvwxyz])\1/i;
    function tieneRepeticionInvalida(txt) {
        return rxRepetidas.test(txt) || rxDobleSsFin.test(txt) || rxDobleInval.test(txt);
    }
    const rxUsuario     = /^[a-zA-Z0-9_]{3,50}$/;
    const rxCorreo      = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
    const rxPassword    = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/;
    const rxCodigo      = /^[A-Za-z0-9\-_]{2,50}$/;
    const rxProducto    = /^[A-Za-zÁÉÍÓÚáéíóúÑñÜü0-9\s.\-\/(),%&+]{2,150}$/;
    const rxRazonSocial = /^[A-Za-zÁÉÍÓÚáéíóúÑñÜü0-9\s.\-&,]{2,150}$/;
    const rxDecimal     = /^\d+(\.\d{1,2})?$/;
    const rxEntero      = /^\d{1,7}$/;
    const rxNit         = /^[0-9\-]{5,20}$/;
    const rxTelefono    = /^[0-9+\-\s]{6,20}$/;

    function setError(input, msg) {
        if (!input) return false;
        input.classList.add('is-invalid');
        let errEl = input.parentElement.querySelector('.js-field-error');
        if (!errEl) {
            errEl = document.createElement('div');
            errEl.className = 'text-danger small mt-1 js-field-error';
            input.parentElement.appendChild(errEl);
        }
        errEl.textContent = msg;
        return true;
    }

    function clearErrors(form) {
        form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        form.querySelectorAll('.js-field-error').forEach(el => el.remove());
    }

    document.querySelectorAll('form[data-js-validate]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            clearErrors(form);
            const tipo = form.dataset.jsValidate;
            let hasError = false;

            if (tipo === 'login') {
                const c = form.querySelector('[name="correo"]');
                const p = form.querySelector('[name="password"]');
                if (!c.value.trim()) hasError = setError(c, 'Ingresa tu usuario o correo.') || hasError;
                if (!p.value) hasError = setError(p, 'Ingresa tu contraseña.') || hasError;
            }

            if (tipo === 'producto') {
                const cod = form.querySelector('[name="codigo"]');
                const nom = form.querySelector('[name="nombre_producto"]');
                const pc  = form.querySelector('[name="precio_compra"]');
                const pv  = form.querySelector('[name="precio_venta"]');
                const st  = form.querySelector('[name="stock"]');
                const sm  = form.querySelector('[name="stock_minimo"]');

                if (!rxCodigo.test(cod.value.trim())) hasError = setError(cod, 'Código inválido (2 a 50 caracteres, sin espacios).') || hasError;
                if (!rxProducto.test(nom.value.trim()) || tieneRepeticionInvalida(nom.value.trim())) hasError = setError(nom, 'Nombre inválido (2 a 150 caracteres: letras, números, espacios y . - / ( ) , % & +; sin 3+ letras iguales seguidas).') || hasError;
                if (!rxDecimal.test(pc.value.trim())) hasError = setError(pc, 'Ingresa un precio válido (ej. 5.50).') || hasError;
                if (!rxDecimal.test(pv.value.trim()) || parseFloat(pv.value) <= 0) hasError = setError(pv, 'El precio de venta debe ser mayor a 0.') || hasError;
                if (rxDecimal.test(pc.value.trim()) && rxDecimal.test(pv.value.trim()) && parseFloat(pv.value) < parseFloat(pc.value)) {
                    hasError = setError(pv, 'El precio de venta no puede ser menor al de compra.') || hasError;
                }
                if (!rxEntero.test(st.value.trim())) hasError = setError(st, 'Stock entero no negativo.') || hasError;
                if (!rxEntero.test(sm.value.trim())) hasError = setError(sm, 'Stock mínimo entero no negativo.') || hasError;
            }

            if (tipo === 'categoria') {
                const nom = form.querySelector('[name="nombre_categoria"]');
                if (!rxLetras.test(nom.value.trim()) || tieneRepeticionInvalida(nom.value.trim())) {
                    hasError = setError(nom, 'Solo letras y espacios (2 a 100 caracteres, sin 3+ letras seguidas).') || hasError;
                }
            }

            if (tipo === 'proveedor') {
                const rs  = form.querySelector('[name="razon_social"]');
                const nit = form.querySelector('[name="nit"]');
                const tel = form.querySelector('[name="telefono"]');
                if (!rxRazonSocial.test(rs.value.trim())) hasError = setError(rs, 'Razón social inválida (mín. 2 caracteres).') || hasError;
                if (!rxNit.test(nit.value.trim())) hasError = setError(nit, 'NIT inválido (5 a 20 dígitos o guiones).') || hasError;
                if (!rxTelefono.test(tel.value.trim())) hasError = setError(tel, 'Teléfono inválido (6 a 20 dígitos).') || hasError;
            }

            if (tipo === 'usuario') {
                const rxApellido = /^[A-Za-zÁÉÍÓÚáéíóúÑñÜü\s]{2,20}$/;
                const id  = parseInt(form.querySelector('[name="id_usuario"]')?.value || '0', 10);
                const nom = form.querySelector('[name="nombres"]');
                const app = form.querySelector('[name="apellido_paterno"]');
                const apm = form.querySelector('[name="apellido_materno"]');
                const usu = form.querySelector('[name="usuario"]');
                const cor = form.querySelector('[name="correo"]');
                const pas = form.querySelector('[name="password"]');

                const rxNombres = /^[A-Za-zÁÉÍÓÚáéíóúÑñÜü]{2,30}(?:\s+[A-Za-zÁÉÍÓÚáéíóúÑñÜü]{2,30}){0,2}$/;
                if (!rxNombres.test(nom.value.trim()) || tieneRepeticionInvalida(nom.value.trim())) hasError = setError(nom, 'Ingresa entre 1 y 3 nombres (solo letras, sin números ni 3+ letras iguales seguidas).') || hasError;
                if (!rxApellido.test(app.value.trim()) || tieneRepeticionInvalida(app.value.trim())) hasError = setError(app, 'Solo letras, máx. 20 caracteres (sin 3+ letras seguidas).') || hasError;
                if (!rxApellido.test(apm.value.trim()) || tieneRepeticionInvalida(apm.value.trim())) hasError = setError(apm, 'Solo letras, máx. 20 caracteres (sin 3+ letras seguidas).') || hasError;
                if (!rxUsuario.test(usu.value.trim())) hasError = setError(usu, 'Usuario de 3 a 50 caracteres (letras, números o _).') || hasError;
                if (!rxCorreo.test(cor.value.trim())) hasError = setError(cor, 'Correo electrónico inválido.') || hasError;
                if ((id === 0 || pas.value !== '') && !rxPassword.test(pas.value)) {
                    hasError = setError(pas, 'Mínimo 8 caracteres, mayúscula, minúscula y número.') || hasError;
                }
            }

            if (hasError) {
                e.preventDefault();
            }
        });
    });
});
