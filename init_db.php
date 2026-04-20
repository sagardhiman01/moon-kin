<?php
$dbPath = __DIR__ . '/db/database.sqlite';

try {
    $pdo = new PDO("sqlite:$dbPath");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create settings table
    $pdo->exec("CREATE TABLE IF NOT EXISTS settings (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        key_name TEXT UNIQUE,
        value TEXT
    )");

    // Create gallery table
    $pdo->exec("CREATE TABLE IF NOT EXISTS gallery (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        image_path TEXT,
        caption TEXT
    )");

    // Create admins table
    $pdo->exec("CREATE TABLE IF NOT EXISTS admins (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT UNIQUE,
        password TEXT
    )");

    // Insert default settings
    $settings = [
        'site_name' => 'Moon Kingdom Public School',
        'site_slogan' => 'A Ray of Hope',
        'contact_email' => 'sagarsagar46605@gmail.com',
        'contact_phone' => '+91-8755431982',
        'address' => 'Landhaura, Distt. Haridwar, Uttarakhand - 247664',
        'about_text' => 'Established in 2002, Moon Kingdom Public Inter College has been a beacon of education in Landhaura. Our mission is to provide equal opportunity for every child to excel in life.',
        'hero_title' => 'Nurturing Minds, Building Futures',
        'hero_subtitle' => 'Welcome to Moon Kingdom Public Inter College, Landhaura.',
        'primary_color' => '#D4AF37',
        'secondary_color' => '#000000',
        'established' => '2002'
    ];

    $stmt = $pdo->prepare("INSERT OR IGNORE INTO settings (key_name, value) VALUES (?, ?)");
    foreach ($settings as $key => $value) {
        $stmt->execute([$key, $value]);
    }

    // Create default admin (admin / admin123) - In production use password_hash
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    $pdo->prepare("INSERT OR IGNORE INTO admins (username, password) VALUES (?, ?)")
        ->execute(['admin', $password]);

    echo "Database initialized successfully!";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
