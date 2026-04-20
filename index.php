<?php include 'includes/header.php'; ?>

<section class="hero" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('<?php echo $settings['hero_bg'] ?? 'assets/images/hero-bg.jpg'; ?>');">
    <div data-aos="fade-up">
        <h1 class="brand"><?php echo $settings['hero_title'] ?? 'Nurturing Minds'; ?></h1>
        <p><?php echo $settings['hero_subtitle'] ?? 'Welcome to Moon Kingdom Public Inter College.'; ?></p>
        <div class="hero-btns">
            <a href="about.php" class="btn btn-primary">DISCOVER MORE</a>
            <a href="contact.php" class="btn glass" style="margin-left: 15px; border-color: var(--primary); color: var(--primary);">GET IN TOUCH</a>
        </div>
    </div>
</section>

<section id="features">
    <div class="section-title" data-aos="fade-up">
        <h2>Our Excellence</h2>
        <span></span>
    </div>
    <div class="grid-cards">
        <div class="card glass" data-aos="fade-up" data-aos-delay="100">
            <i class="fas fa-graduation-cap"></i>
            <h3>Quality Education</h3>
            <p>Providing top-tier academic guidance since <?php echo $settings['established'] ?? '2002'; ?>.</p>
        </div>
        <div class="card glass" data-aos="fade-up" data-aos-delay="200">
            <i class="fas fa-microscope"></i>
            <h3>Modern Labs</h3>
            <p>State-of-the-art facilities for practical learning and discovery.</p>
        </div>
        <div class="card glass" data-aos="fade-up" data-aos-delay="300">
            <i class="fas fa-basketball-ball"></i>
            <h3>Sports & Arts</h3>
            <p>Encouraging holistic growth through diverse extracurricular activities.</p>
        </div>
    </div>
</section>

<section id="about-brief" style="background: var(--bg-card);">
    <div style="display: flex; align-items: center; gap: 50px; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 300px;" data-aos="fade-right">
            <div class="section-title" style="text-align: left;">
                <h2 style="margin-left: 0;">Our Legacy</h2>
                <span style="margin: 0;"></span>
            </div>
            <p style="color: var(--text-muted); font-size: 1.1rem; margin-bottom: 30px;">
                <?php echo $settings['about_text'] ?? ''; ?>
            </p>
            <a href="about.php" class="btn btn-primary">READ OUR STORY</a>
        </div>
        <div style="flex: 1; min-width: 300px;" data-aos="fade-left">
            <div class="glass" style="padding: 10px; overflow: hidden;">
                            <img src="<?php echo $settings['about_image'] ?? 'assets/images/hero-bg.jpg'; ?>" alt="School Legacy" style="width: 100%; border-radius: 10px; filter: grayscale(0.5) contrast(1.2);">
            </div>
        </div>
    </div>
</section>

<section id="stats" class="hero" style="height: auto; padding: 100px 10%; background: linear-gradient(rgba(212, 175, 55, 0.1), rgba(0,0,0,0.9)), url('<?php echo $settings['hero_bg'] ?? 'assets/images/hero-bg.jpg'; ?>'); background-attachment: fixed;">
    <div class="grid-cards" style="width: 100%;">
        <div class="stat-item" data-aos="zoom-in">
            <h2 style="font-size: 3.5rem; color: var(--primary);">22+</h2>
            <p>Years of Legacy</p>
        </div>
        <div class="stat-item" data-aos="zoom-in" data-aos-delay="100">
            <h2 style="font-size: 3.5rem; color: var(--primary);">1500+</h2>
            <p>Happy Students</p>
        </div>
        <div class="stat-item" data-aos="zoom-in" data-aos-delay="200">
            <h2 style="font-size: 3.5rem; color: var(--primary);">50+</h2>
            <p>Expert Teachers</p>
        </div>
        <div class="stat-item" data-aos="zoom-in" data-aos-delay="300">
            <h2 style="font-size: 3.5rem; color: var(--primary);">100%</h2>
            <p>Success Rate</p>
        </div>
    </div>
</section>

<section id="events">
    <div class="section-title" data-aos="fade-up">
        <h2>Latest Events & News</h2>
        <span></span>
        <p style="margin-top: 20px; color: var(--text-muted);">Stay updated with the recent happenings at Moon Kingdom.</p>
    </div>
    
    <div class="grid-cards" data-aos="fade-up">
        <?php
        $stmt = $pdo->query("SELECT * FROM events ORDER BY id ASC");
        while($event = $stmt->fetch()) {
            echo '
            <div class="event-card glass">
                <div class="event-image">
                    <img src="'.$event['image_url'].'" alt="'.$event['title'].'">
                    <div class="event-date">'.$event['date'].'</div>
                </div>
                <div class="event-info">
                    <h3>'.$event['title'].'</h3>
                    <p>'.$event['description'].'</p>
                </div>
            </div>';
        }
        ?>
    </div>
    
    <div style="text-align: center; margin-top: 50px;">
        <a href="https://www.instagram.com/moonkingdompublicschool/" target="_blank" class="btn glass" style="border-color: var(--primary); color: var(--primary);">
            <i class="fab fa-instagram" style="margin-right: 10px;"></i> FOLLOW US ON INSTAGRAM
        </a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
