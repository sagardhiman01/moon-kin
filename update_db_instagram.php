<?php
$dbPath = 'db/database.sqlite';
$pdo = new PDO("sqlite:$dbPath");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// 1. Create events table if not exists
$pdo->exec("CREATE TABLE IF NOT EXISTS events (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT,
    date TEXT,
    description TEXT,
    image_url TEXT
)");

// 2. Clear and Add Recent Events from Instagram
$pdo->exec("DELETE FROM events");
$events = [
    ['Ambedkar Jayanti Celebration', 'April 14, 2026', 'Celebrating the legacy of Babasaheb Ambedkar with students and teachers.', 'assets/images/ambedkar.jpg'],
    ['Baisakhi Festival', 'April 13, 2026', 'A vibrant celebration of harvest and culture at Moon Kingdom.', 'assets/images/baisakhi.jpg'],
    ['22nd Establishment Day', 'April 13, 2026', 'Celebrating 22 years of excellence in education (Established 2002).', 'assets/images/establishment.jpg'],
    ['Admission Open 2026-27', 'Ongoing', 'Enroll now for the new academic session. Quality education meets core values.', 'assets/images/admission.jpg']
];

$stmt = $pdo->prepare("INSERT INTO events (title, date, description, image_url) VALUES (?, ?, ?, ?)");
foreach ($events as $event) {
    $stmt->execute($event);
}

// 3. Update Settings
$updates = [
    'site_name' => 'Moon Kingdom Public Inter College',
    'site_slogan' => 'Light of Education | A Ray of Hope',
    'established' => '2002',
    'contact_phone' => '+91 8755431982',
    'address' => 'Railway Station Road, Landhaura, 247664',
    'instagram_url' => 'https://www.instagram.com/moonkingdompublicschool/',
    'about_text' => 'Established on April 13, 2002, Moon Kingdom Public Inter College has been a beacon of hope and excellence in Landhaura for over 22 years. We focus on nurturing young minds where high-quality education meets deep-rooted values, preparing students for a bright and successful future.'
];

foreach ($updates as $key => $value) {
    $stmt = $pdo->prepare("UPDATE settings SET value = ? WHERE key_name = ?");
    $stmt->execute([$value, $key]);
    
    // If key doesn't exist, insert it
    if ($stmt->rowCount() == 0) {
        $stmt = $pdo->prepare("INSERT INTO settings (key_name, value) VALUES (?, ?)");
        $stmt->execute([$key, $value]);
    }
}

echo "Database updated successfully with Instagram content.\n";
