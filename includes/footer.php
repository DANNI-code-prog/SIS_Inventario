    </div>
    <footer class="main-footer">
        <p>&copy; <?php echo date('Y'); ?> Sistema de Inventario - Clínica Veterinaria</p>
    </footer>
    <script>
    function logout() {
        fetch('<?php echo $basePath; ?>controllers/UsuarioController.php', {
            method: 'POST',
            body: new URLSearchParams({
                'action': 'logout'
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = '<?php echo $basePath; ?>index.php';
            }
        })
        .catch(error => console.error('Error:', error));
    }
    </script>
</body>
</html>