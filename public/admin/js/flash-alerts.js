// flash-alerts.js
document.addEventListener('DOMContentLoaded', function() {
    // Función para decodificar cookies de Laravel
    function getCookie(name) {
        const value = `; ${document.cookie}`;
        const parts = value.split(`; ${name}=`);
        if (parts.length === 2) {
            let cookieValue = parts.pop().split(';').shift();
            
            // Intenta parsear como JSON
            try {
                return JSON.parse(decodeURIComponent(cookieValue));
            } catch (e) {
                // Si falla, devuelve el valor crudo
                return cookieValue;
            }
        }
        return null;
    }

    // Obtener y mostrar mensajes flash
    const flashMessage = getCookie('flash_message');
    
    if (flashMessage && typeof flashMessage === 'object') {
        const { type, message } = flashMessage;
        
        Swal.fire({
            position: 'top-end',
            icon: type,
            title: message,
            showConfirmButton: false,
            timer: type === 'success' ? 1500 : 3000,
            toast: true
        });

        // Eliminar la cookie
        document.cookie = 'flash_message=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';
    }

    // Manejar errores de validación
    const validationErrors = getCookie('validation_errors');
    if (validationErrors && Array.isArray(validationErrors)) {
        Swal.fire({
            icon: 'error',
            title: 'Errores de validación',
            html: validationErrors.map(error => `<p>${error}</p>`).join(''),
            confirmButtonText: 'OK'
        });

        document.cookie = 'validation_errors=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';
    }
});