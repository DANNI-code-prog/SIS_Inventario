document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('loginForm');
    const mensajeError = document.getElementById('mensajeError');

    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);

            fetch(this.action, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'views/productos/index.php';
                } else {
                    mensajeError.textContent = data.message || 'Error de autenticación';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                mensajeError.textContent = 'Error de conexión';
            });
        });
    }
});