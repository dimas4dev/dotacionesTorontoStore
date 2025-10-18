    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h5><i class="fas fa-store"></i> Dotaciones Toronto</h5>
                    <p>Tu tienda de confianza para tecnología y productos de calidad.</p>
                </div>
                <div class="footer-section footer-section-right">
                    <p>&copy; <?php echo date('Y'); ?> Dotaciones Toronto. Todos los derechos reservados.</p>
                    <p>
                        <i class="fas fa-envelope"></i> info@dotacionestoronto.com |
                        <i class="fas fa-phone"></i> +1 (555) 123-4567
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script src="view/js/main.js"></script>
    <script>
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                alert.style.opacity = '0';
                setTimeout(function() {
                    alert.remove();
                }, 300);
            });
        }, 5000);
    </script>
</body>
</html>
