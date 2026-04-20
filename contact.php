<?php include 'includes/header.php'; 
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';
    $to = $settings['contact_email'] ?? 'admin@localhost';
    $subject = "New Inquiry from " . $name;
    $headers = "From: " . $email;
    if (mail($to, $subject, $message, $headers)) {
        $msg = "<div style='color: #4CAF50; padding: 10px; background: rgba(76,175,80,0.1); border-radius: 5px; margin-bottom: 20px; text-align: center;'>Message sent successfully!</div>";
    } else {
        $msg = "<div style='color: #f44336; padding: 10px; background: rgba(244,67,54,0.1); border-radius: 5px; margin-bottom: 20px; text-align: center;'>Failed to send message.</div>";
    }
}
?>

<section class="hero" style="height: 50vh; background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('<?php echo $settings['hero_bg'] ?? 'assets/images/hero-bg.jpg'; ?>');">
    <div data-aos="fade-up">
        <h1 class="brand">Connect With Us</h1>
        <p>We are here to help. Reach out for any queries or admissions.</p>
    </div>
</section>

<section>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 50px;">
        <div data-aos="fade-right">
            <div class="section-title" style="text-align: left;">
                <h2 style="margin-left: 0;">Get In Touch</h2>
                <span style="margin: 0;"></span>
            </div>
            
            <div style="margin-bottom: 40px;">
                <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 30px;">
                    <div class="glass" style="width: 60px; height: 60px; display: flex; justify-content: center; align-items: center; color: var(--primary); font-size: 1.5rem; border-radius: 50%;">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <h4 style="color: var(--primary);">Location</h4>
                        <p style="color: var(--text-muted);"><?php echo $settings['address'] ?? ''; ?></p>
                    </div>
                </div>

                <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 30px;">
                    <div class="glass" style="width: 60px; height: 60px; display: flex; justify-content: center; align-items: center; color: var(--primary); font-size: 1.5rem; border-radius: 50%;">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div>
                        <h4 style="color: var(--primary);">Phone</h4>
                        <p style="color: var(--text-muted);"><?php echo $settings['contact_phone'] ?? ''; ?></p>
                    </div>
                </div>

                <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 30px;">
                    <div class="glass" style="width: 60px; height: 60px; display: flex; justify-content: center; align-items: center; color: var(--primary); font-size: 1.5rem; border-radius: 50%;">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <h4 style="color: var(--primary);">Email</h4>
                        <p style="color: var(--text-muted);"><?php echo $settings['contact_email'] ?? ''; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div data-aos="fade-left">
            <form method="POST" action="" class="glass" style="padding: 40px;">
                <h3 style="color: var(--primary); margin-bottom: 30px; text-align: center;">Send Message</h3>
                <?php echo $msg; ?>
                <div style="margin-bottom: 20px;">
                    <input type="text" name="name" placeholder="Your Name" required style="width: 100%; padding: 15px; background: rgba(255,255,255,0.05); border: 1px solid var(--glass-border); color: #fff; border-radius: 5px;">
                </div>
                <div style="margin-bottom: 20px;">
                    <input type="email" name="email" placeholder="Your Email" required style="width: 100%; padding: 15px; background: rgba(255,255,255,0.05); border: 1px solid var(--glass-border); color: #fff; border-radius: 5px;">
                </div>
                <div style="margin-bottom: 20px;">
                    <textarea name="message" placeholder="Your Message" rows="5" required style="width: 100%; padding: 15px; background: rgba(255,255,255,0.05); border: 1px solid var(--glass-border); color: #fff; border-radius: 5px; font-family: inherit;"></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">SEND MESSAGE</button>
            </form>
        </div>
    </div>
</section>

<!-- Google Map (Placeholder) -->
<section style="padding-top: 0;">
    <div class="glass" style="height: 400px; width: 100%; overflow: hidden;">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d110595.66614430485!2d77.82823617300481!3d29.832226257774213!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390eb3e96f131109%3A0xc63cb27f08c37c2!2sLandhaura%2C%20Uttarakhand!5e0!3m2!1sen!2sin!4v1713430000000!5m2!1sen!2sin" width="100%" height="100%" style="border:0; filter: invert(90%) hue-rotate(180deg);" allowfullscreen="" loading="lazy"></iframe>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
