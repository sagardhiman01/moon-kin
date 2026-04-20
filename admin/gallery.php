<?php
require_once __DIR__ . '/../includes/db.php';
require_once 'auth.php';
checkAuth();

$message = '';
$uploadDir = '../assets/images/uploads/';

// Ensure upload directory exists
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Handle Upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_image'])) {
    $caption = $_POST['caption'] ?? '';
    $fileName = basename($_FILES["image"]["name"]);
    $targetFile = $uploadDir . time() . '_' . $fileName;
    $dbPath = 'assets/images/uploads/' . time() . '_' . $fileName;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
        $stmt = $pdo->prepare("INSERT INTO gallery (image_path, caption) VALUES (?, ?)");
        $stmt->execute([$dbPath, $caption]);
        $message = "Image uploaded successfully!";
    } else {
        $message = "Sorry, there was an error uploading your file.";
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("SELECT image_path FROM gallery WHERE id = ?");
    $stmt->execute([$id]);
    $img = $stmt->fetch();
    
    if ($img) {
        if (file_exists('../' . $img['image_path'])) {
            unlink('../' . $img['image_path']);
        }
        $pdo->prepare("DELETE FROM gallery WHERE id = ?")->execute([$id]);
        $message = "Image deleted successfully!";
    }
}

$stmt = $pdo->query("SELECT * FROM gallery ORDER BY id DESC");
$images = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Gallery | Moon Kingdom</title>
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
        form input { width: 100%; padding: 15px; background: #1a1a1a; border: 1px solid var(--glass-border); color: #fff; border-radius: 8px; }
        .alert { padding: 15px; background: #1a4a1a; color: #fff; border-radius: 8px; margin-bottom: 30px; }
        
        .gallery-admin-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px; margin-top: 40px; }
        .gallery-card { border-radius: 10px; overflow: hidden; position: relative; }
        .gallery-card img { width: 100%; height: 150px; object-fit: cover; }
        .delete-btn { position: absolute; top: 10px; right: 10px; background: #ff4d4d; color: #fff; border: none; padding: 5px 10px; border-radius: 5px; cursor: pointer; text-decoration: none; font-size: 0.8rem; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>MOON KINGDOM</h2>
        <ul>
            <li><a href="dashboard.php">SITE SETTINGS</a></li>
            <li><a href="events.php">MANAGE EVENTS</a></li>
            <li><a href="gallery.php" class="active">MANAGE GALLERY</a></li>
            <li><a href="../index.php" target="_blank">VIEW WEBSITE</a></li>
            <li><a href="logout.php" style="color: #ff4d4d; margin-top: 50px;">LOGOUT</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h1 class="brand" style="margin-bottom: 40px;">Gallery Management</h1>
        
        <?php if ($message): ?>
            <div class="alert"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="glass" style="padding: 40px; margin-bottom: 50px;">
            <input type="hidden" name="upload_image" value="1">
            <h3 style="color: var(--primary); margin-bottom: 20px;">Upload New Image</h3>
            
            <label>Select Image</label>
            <input type="file" name="image" required style="padding-top: 10px;">
            
            <label>Caption (Optional)</label>
            <input type="text" name="caption" placeholder="Enter image caption...">
            
            <button type="submit" class="btn btn-primary" style="margin-top: 30px;">UPLOAD TO GALLERY</button>
        </form>

        <h3 class="brand" style="color: var(--primary); margin-bottom: 20px;">Current Images</h3>
        <div class="gallery-admin-grid">
            <?php foreach($images as $img): ?>
                <div class="gallery-card glass">
                    <img src="../<?php echo $img['image_path']; ?>" alt="">
                    <a href="?delete=<?php echo $img['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure?')">DELETE</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
