<?php
require_once __DIR__ . '/../includes/db.php';
require_once 'auth.php';
checkAuth();

$message = '';
$uploadDir = '../assets/images/';

// Handle Add Event
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_event'])) {
    $title = $_POST['title'] ?? '';
    $date = $_POST['date'] ?? '';
    $description = $_POST['description'] ?? '';
    $dbPath = '';

    if (!empty($_FILES['image']['name'])) {
        $fileName = 'event_' . time() . '_' . basename($_FILES['image']['name']);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $fileName)) {
            $dbPath = 'assets/images/' . $fileName;
        }
    }

    $stmt = $pdo->prepare("INSERT INTO events (title, date, description, image_url) VALUES (?, ?, ?, ?)");
    $stmt->execute([$title, $date, $description, $dbPath]);
    $message = "Event added successfully!";
}

// Handle Delete Event
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("SELECT image_url FROM events WHERE id = ?");
    $stmt->execute([$id]);
    $event = $stmt->fetch();
    
    if ($event && $event['image_url']) {
        if (file_exists('../' . $event['image_url'])) {
            unlink('../' . $event['image_url']);
        }
    }
    $pdo->prepare("DELETE FROM events WHERE id = ?")->execute([$id]);
    $message = "Event deleted successfully!";
}

$stmt = $pdo->query("SELECT * FROM events ORDER BY id DESC");
$events = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Events | Moon Kingdom</title>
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
            <li><a href="dashboard.php">SITE SETTINGS</a></li>
            <li><a href="events.php" class="active">MANAGE EVENTS</a></li>
            <li><a href="gallery.php">MANAGE GALLERY</a></li>
            <li><a href="../index.php" target="_blank">VIEW WEBSITE</a></li>
            <li><a href="logout.php" style="color: #ff4d4d; margin-top: 50px;">LOGOUT</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h1 class="brand" style="margin-bottom: 40px;">Manage Events & News</h1>
        
        <?php if ($message): ?>
            <div class="alert"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="glass" style="padding: 40px; margin-bottom: 50px;">
            <input type="hidden" name="add_event" value="1">
            <h3 style="color: var(--primary); margin-bottom: 20px;">Add New Event</h3>
            
            <label>Event Title</label>
            <input type="text" name="title" required>
            
            <label>Date / Status</label>
            <input type="text" name="date" placeholder="e.g. April 14, 2026 or Ongoing" required>
            
            <label>Description</label>
            <textarea name="description" rows="3" required></textarea>

            <label>Event Image</label>
            <input type="file" name="image" accept="image/*" required style="padding-top: 10px;">
            
            <button type="submit" class="btn btn-primary" style="margin-top: 30px;">ADD EVENT</button>
        </form>

        <h3 class="brand" style="color: var(--primary); margin-bottom: 20px;">Current Events</h3>
        <div class="grid-cards" style="grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));">
            <?php foreach($events as $event): ?>
                <div class="glass" style="padding: 20px; position: relative;">
                    <?php if($event['image_url']): ?>
                        <img src="../<?php echo $event['image_url']; ?>" alt="" style="width: 100%; height: 150px; object-fit: cover; border-radius: 5px; margin-bottom: 15px;">
                    <?php endif; ?>
                    <h4 style="color: var(--primary);"><?php echo $event['title']; ?></h4>
                    <span style="font-size: 0.8rem; color: var(--text-muted);"><?php echo $event['date']; ?></span>
                    <p style="font-size: 0.9rem; margin-top: 10px;"><?php echo $event['description']; ?></p>
                    <a href="?delete=<?php echo $event['id']; ?>" class="btn glass" style="display: inline-block; padding: 5px 15px; margin-top: 15px; border-color: #ff4d4d; color: #ff4d4d;" onclick="return confirm('Delete this event?');">Delete</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
