<?php
require_once __DIR__ . '/db.php';
$settings = getSettings($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $settings['site_name'] ?? 'Moon Kingdom Public School'; ?> | <?php echo $settings['site_slogan'] ?? 'A Ray of Hope'; ?></title>
    <meta name="description" content="<?php echo substr($settings['about_text'] ?? '', 0, 160); ?>">
    
    <!-- Google Fonts -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body>

    <nav id="navbar">
        <a href="index.php" class="logo">
            <i class="fas fa-moon"></i>
            <span><?php echo $settings['site_name'] ?? 'Moon Kingdom'; ?></span>
        </a>
        <div class="nav-links">
            <a href="index.php">HOME</a>
            <a href="about.php">ABOUT</a>
            <a href="gallery.php">GALLERY</a>
            <a href="contact.php">CONTACT</a>

        </div>
        <div class="mobile-toggle">
            <i class="fas fa-bars"></i>
        </div>
    </nav>
