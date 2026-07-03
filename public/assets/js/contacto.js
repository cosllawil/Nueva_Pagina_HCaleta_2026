function showValidationModal(message) {
    document.getElementById('modal-message').innerText = message;
    document.getElementById('validation-modal').classList.remove('tw-hidden');
}

function closeValidationModal() {
    document.getElementById('validation-modal').classList.add('tw-hidden');
}

function showFieldError(fieldId, message) {
    const field = document.getElementById(fieldId);
    const errorMsg = document.getElementById('error-' + fieldId);
    if (field && errorMsg) {
        field.classList.add('error');
        errorMsg.innerText = message;
        errorMsg.style.display = 'block';

        field.addEventListener('input', function() {
            field.classList.remove('error');
            errorMsg.style.display = 'none';
        }, { once: true });
    }
}

function clearAllErrors() {
    const fields = ['nombres', 'apellidos', 'correo', 'telefono', 'mensaje'];
    fields.forEach(id => {
        const field = document.getElementById(id);
        const errorMsg = document.getElementById('error-' + id);
        if (field) field.classList.remove('error');
        if (errorMsg) errorMsg.style.display = 'none';
    });
}

function validateContactoForm(event) {
    event.preventDefault(); // Evita que se envíe el formulario nativamente
    
    clearAllErrors();

    const nombres = document.getElementById('nombres').value.trim();
    const apellidos = document.getElementById('apellidos').value.trim();
    const correo = document.getElementById('correo').value.trim();
    const telefono = document.getElementById('telefono').value.trim();
    const mensaje = document.getElementById('mensaje').value.trim();

    let hasError = false;

    if (nombres === '') {
        showFieldError('nombres', 'Este campo es obligatorio.');
        showValidationModal('Por favor, ingrese sus Nombres.');
        return false;
    }

    if (apellidos === '') {
        showFieldError('apellidos', 'Este campo es obligatorio.');
        showValidationModal('Por favor, ingrese sus Apellidos.');
        return false;
    }

    if (correo === '') {
        showFieldError('correo', 'Este campo es obligatorio.');
        showValidationModal('Por favor, ingrese su Correo electrónico.');
        return false;
    }

    // Validación simple de correo electrónico
    const regexCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!regexCorreo.test(correo)) {
        showFieldError('correo', 'Correo válido obligatorio.');
        showValidationModal('Por favor, ingrese un Correo electrónico válido.');
        return false;
    }

    if (telefono === '') {
        showFieldError('telefono', 'Este campo es obligatorio.');
        showValidationModal('Por favor, ingrese su número de Teléfono.');
        return false;
    }

    const regexTelefono = /^[0-9]{9}$/;
    if (!regexTelefono.test(telefono)) {
        showFieldError('telefono', 'Debe tener exactamente 9 dígitos.');
        showValidationModal('El número de Teléfono debe contener exactamente 9 dígitos.');
        return false;
    }

    if (mensaje === '') {
        showFieldError('mensaje', 'Este campo es obligatorio.');
        showValidationModal('Por favor, ingrese su Mensaje.');
        return false;
    }

    // Change button state
    const submitBtn = document.querySelector('.ct2-submit-btn');
    const originalBtnText = submitBtn.innerHTML;
    submitBtn.innerHTML = 'Enviando... <i class="fa-solid fa-spinner fa-spin" style="margin-left: 8px;"></i>';
    submitBtn.disabled = true;

    // Send data to backend
    const formData = new FormData();
    formData.append('nombres', nombres);
    formData.append('apellidos', apellidos);
    formData.append('correo', correo);
    formData.append('telefono', telefono);
    formData.append('mensaje', mensaje);

    fetch('/Nueva_Pagina_HCaleta_2026/api/contacto/enviar', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        submitBtn.innerHTML = originalBtnText;
        submitBtn.disabled = false;
        
        if (data.success) {
            // Limpiar formulario
            document.getElementById('contacto-form').reset();
            showValidationModal(data.message);
        } else {
            showValidationModal('Error: ' + data.message);
        }
    })
    .catch(error => {
        submitBtn.innerHTML = originalBtnText;
        submitBtn.disabled = false;
        showValidationModal('Ocurrió un error al enviar el mensaje. Verifique su conexión y vuelva a intentarlo.');
        console.error('Error:', error);
    });

    return true;
}
