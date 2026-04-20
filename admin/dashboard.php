<?php
require_once __DIR__ . '/../includes/db.php';
require_once 'auth.php';
checkAuth();

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_settings'])) {
    foreach ($_POST['setting'] as $key => $value) {
        $stmt = $pdo->prepare("INSERT OR REPLACE INTO settings (key_name, value) VALUES (?, ?)");
        $stmt->execute([$key, $value]);
    }

    $uploadDir = '../assets/images/';
    if (!file_exists($uploadDir)) { mkdir($uploadDir, 0777, true); }
    
    $imageKeys = ['hero_bg', 'about_image'];
    foreach ($imageKeys as $key) {
        if (!empty($_FILES[$key]['name'])) {
            $fileName = $key . '_' . time() . '_' . basename($_FILES[$key]['name']);
            if (move_uploaded_file($_FILES[$key]['tmp_name'], $uploadDir . $fileName)) {
                $dbPath = 'assets/images/' . $fileName;
                $stmt = $pdo->prepare("INSERT OR REPLACE INTO settings (key_name, value) VALUES (?, ?)");
                $stmt->execute([$key, $dbPath]);
            }
        }
    }

    $message = "Settings updated successfully!";
}

$settings = getSettings($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | Moon Kingdom</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-container { padding: 40px 10%; margin-top: 50px; }
        .sidebar { width: 250px; height: 100vh; background: #050505; position: fixed; left: 0; top: 0; padding: 40px 20px; border-right: 1px solid var(--glass-border); }
        .main-content { margin-left: 250px; min-height: 100vh; background: #0a0a0a; padding: 40px; }
        .sidebar h2 { font-size: 1.2rem; color: var(--primary); margin-bottom: 40px; }
        .sidebar ul { list-style: none; }
        .sidebar ul li { margin-bottom: 20px; }
        .sidebar ul li a { color: var(--text-muted); text-decoration: none; font-weight: 500; transition: var(--transition); display: block; }
        .sidebar ul li a:hover, .sidebar ul li a.active { color: var(--primary); }
        
        form label { display: block; margin: 20px 0 10px; color: var(--primary); font-weight: 600; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; }
        form input, form textarea { width: 100%; padding: 15px; background: #1a1a1a; border: 1px solid var(--glass-border); color: #fff; border-radius: 8px; font-family: inherit; }
        .alert { padding: 15px; background: #1a4a1a; color: #fff; border-radius: 8px; margin-bottom: 30px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>MOON KINGDOM</h2>
        <ul>
            <li><a href="dashboard.php" class="active">SITE SETTINGS</a></li>
            <li><a href="events.php">MANAGE EVENTS</a></li>
            <li><a href="gallery.php">MANAGE GALLERY</a></li>
            <li><a href="../index.php" target="_blank">VIEW WEBSITE</a></li>
            <li><a href="logout.php" style="color: #ff4d4d; margin-top: 50px;">LOGOUT</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h1 class="brand" style="margin-bottom: 40px;">Site Customization</h1>
        
        <?php if ($message): ?>
            <div class="alert"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="glass" style="padding: 40px;">
            <input type="hidden" name="update_settings" value="1">
            
            <div class="grid-cards" style="grid-template-columns: 1fr 1fr; gap: 40px;">
                <div>
                    <label>School Name</label>
                    <input type="text" name="setting[site_name]" value="<?php echo htmlspecialchars($settings['site_name'] ?? ''); ?>">
                    
                    <label>Slogan</label>
                    <input type="text" name="setting[site_slogan]" value="<?php echo htmlspecialchars($settings['site_slogan'] ?? ''); ?>">
                    
                    <label>Contact Phone</label>
                    <input type="text" name="setting[contact_phone]" value="<?php echo htmlspecialchars($settings['contact_phone'] ?? ''); ?>">
                    
                    <label>Contact Email</label>
                    <input type="email" name="setting[contact_email]" value="<?php echo htmlspecialchars($settings['contact_email'] ?? ''); ?>">
                </div>
                
                <div>
                    <label>Hero Title</label>
                    <input type="text" name="setting[hero_title]" value="<?php echo htmlspecialchars($settings['hero_title'] ?? ''); ?>">
                    
                    <label>Hero Subtitle</label>
                    <input type="text" name="setting[hero_subtitle]" value="<?php echo htmlspecialchars($settings['hero_subtitle'] ?? ''); ?>">
                    
                    <label>Established Year</label>
                    <input type="text" name="setting[established]" value="<?php echo htmlspecialchars($settings['established'] ?? ''); ?>">
                </div>
            </div>

            <label>School Address</label>
            <input type="text" name="setting[address]" value="<?php echo htmlspecialchars($settings['address'] ?? ''); ?>">

            <label>About Us Description</label>
            <textarea name="setting[about_text]" rows="6"><?php echo htmlspecialchars($settings['about_text'] ?? ''); ?></textarea>
            
            <h3 class="brand" style="color: var(--primary); margin-top: 40px; margin-bottom: 20px;">Site Images</h3>
            <div class="grid-cards" style="grid-template-columns: 1fr 1fr; gap: 40px;">
                <div>
                    <label>Main Background (Hero)</label>
                    <input type="file" name="hero_bg" accept="image/*" style="padding-top: 10px;">
                    <?php if(!empty($settings['hero_bg'])): ?>
                        <img src="../<?php echo $settings['hero_bg']; ?>" style="max-width: 100%; height: 100px; object-fit: cover; margin-top: 10px; border-radius: 5px;">
                    <?php endif; ?>
                </div>
                <div>
                    <label>About / Legacy Image</label>
                    <input type="file" name="about_image" accept="image/*" style="padding-top: 10px;">
                    <?php if(!empty($settings['about_image'])): ?>
                        <img src="../<?php echo $settings['about_image']; ?>" style="max-width: 100%; height: 100px; object-fit: cover; margin-top: 10px; border-radius: 5px;">
                    <?php endif; ?>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="margin-top: 40px; padding: 15px 60px;">SAVE CHANGES</button>
        </form>
    </div>
</body>
</html>
