<?php include 'includes/header.php'; ?>

<section class="hero" style="height: 50vh; background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('<?php echo $settings['hero_bg'] ?? 'assets/images/hero-bg.jpg'; ?>');">
    <div data-aos="fade-up">
        <h1 class="brand">About Our Institution</h1>
        <p>A legacy of excellence in education since <?php echo $settings['established'] ?? '2002'; ?>.</p>
    </div>
</section>

<section>
    <div style="display: flex; gap: 60px; flex-wrap: wrap; align-items: start;">
        <div style="flex: 1.5; min-width: 300px;" data-aos="fade-up">
            <div class="section-title" style="text-align: left;">
                <h2 style="margin-left: 0;">Our Story</h2>
                <span style="margin: 0;"></span>
            </div>
            <p style="color: var(--text-muted); font-size: 1.1rem; margin-bottom: 25px;">
                <?php echo $settings['about_text'] ?? ''; ?>
            </p>
            <p style="color: var(--text-muted); font-size: 1.1rem; margin-bottom: 25px;">
                At Moon Kingdom Public Inter College, we believe that education is the most powerful weapon which you can use to change the world. Our dedicated faculty ensures that every student receives personalized attention and a supportive environment to thrive.
            </p>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 40px;">
                <div class="glass" style="padding: 30px; border-left: 5px solid var(--primary);">
                    <h3 style="color: var(--primary); margin-bottom: 10px;">Our Motto</h3>
                    <p style="font-weight: 600; font-style: italic;">"<?php echo $settings['site_slogan'] ?? 'Light of Education | A Ray of Hope'; ?>"</p>
                </div>
                <div class="glass" style="padding: 30px; border-left: 5px solid var(--primary);">
                    <h3 style="color: var(--primary); margin-bottom: 10px;">Our Philosophy</h3>
                    <p style="font-weight: 600; font-style: italic;">"Where Education meets values"</p>
                </div>
            </div>

            <div class="glass" style="padding: 30px; margin-top: 20px; border-left: 5px solid var(--primary);">
                <h3 style="color: var(--primary); margin-bottom: 15px;">Our Vision</h3>
                <p>"To be a center of excellence in education, empowering students with knowledge, values, and skills to become responsible global citizens."</p>
            </div>
        </div>
        
        <div style="flex: 1; min-width: 300px;" data-aos="fade-left">
            <div class="glass" style="padding: 30px; border: 1px solid var(--primary);">
                <h3 class="brand" style="color: var(--primary); margin-bottom: 25px; text-align: center;">School Highlights</h3>
                <ul style="list-style: none;">
                    <li style="margin-bottom: 20px; display: flex; align-items: center; gap: 15px;">
                        <i class="fas fa-check-circle" style="color: var(--primary);"></i>
                        <span>Experienced Faculty</span>
                    </li>
                    <li style="margin-bottom: 20px; display: flex; align-items: center; gap: 15px;">
                        <i class="fas fa-check-circle" style="color: var(--primary);"></i>
                        <span>Modern Infrastructure</span>
                    </li>
                    <li style="margin-bottom: 20px; display: flex; align-items: center; gap: 15px;">
                        <i class="fas fa-check-circle" style="color: var(--primary);"></i>
                        <span>Smart Classrooms</span>
                    </li>
                    <li style="margin-bottom: 20px; display: flex; align-items: center; gap: 15px;">
                        <i class="fas fa-check-circle" style="color: var(--primary);"></i>
                        <span>Spacious Playgrounds</span>
                    </li>
                    <li style="margin-bottom: 20px; display: flex; align-items: center; gap: 15px;">
                        <i class="fas fa-check-circle" style="color: var(--primary);"></i>
                        <span>Advanced Science Labs</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
