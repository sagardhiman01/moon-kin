    <footer>
        <div class="footer-content">
            <div class="footer-about">
                <h3 class="brand">Moon Kingdom</h3>
                <p><?php echo $settings['about_text'] ?? ''; ?></p>
            </div>
            <div class="footer-links">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="gallery.php">Gallery</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                </ul>
            </div>
            <div class="footer-contact">
                <h3>Contact Info</h3>
                <p style="margin-bottom: 15px;"><i class="fas fa-map-marker-alt" style="color: var(--primary); margin-right: 10px;"></i> <?php echo $settings['address'] ?? 'Railway Station Road, Landhaura'; ?></p>
                <p style="margin-bottom: 15px;"><i class="fas fa-phone" style="color: var(--primary); margin-right: 10px;"></i> <?php echo $settings['contact_phone'] ?? ''; ?></p>
                <p style="margin-bottom: 25px;"><i class="fas fa-envelope" style="color: var(--primary); margin-right: 10px;"></i> <?php echo $settings['contact_email'] ?? 'info@moonkingdom.com'; ?></p>
                
                <div class="social-links" style="display: flex; gap: 15px;">
                    <a href="<?php echo $settings['instagram_url'] ?? '#'; ?>" target="_blank" class="glass" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; color: var(--primary); text-decoration: none; border-radius: 50%;">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="glass" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; color: var(--primary); text-decoration: none; border-radius: 50%;">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="glass" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; color: var(--primary); text-decoration: none; border-radius: 50%;">
                        <i class="fab fa-twitter"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php echo $settings['site_name'] ?? 'Moon Kingdom Public School'; ?>. All Rights Reserved.</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true,
            easing: 'ease-in-out'
        });

        // Navbar Scroll Effect
        window.addEventListener('scroll', function() {
            const nav = document.getElementById('navbar');
            if (window.scrollY > 50) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });
    </script>
</body>
</html>
