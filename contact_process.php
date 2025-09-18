<?php
// Lokasi database SQLite
$db_dir  = __DIR__ . '/db';
$db_file = $db_dir . '/rinaldi.db';

try {
    // Pastikan folder db ada
    if (!file_exists($db_dir)) {
        mkdir($db_dir, 0777, true);
    }

    // Koneksi ke SQLite
    $conn = new PDO("sqlite:$db_file");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Ambil data dari form
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Validasi sederhana
    if ($name === '' || $email === '' || $message === '') {
        header("Location: index.php?error=1");
        exit;
    }

    // Simpan ke tabel messages
    $stmt = $conn->prepare("
        INSERT INTO messages (name, email, phone, subject, message) 
        VALUES (:name, :email, :phone, :subject, :message)
    ");

    $stmt->execute([
        ':name'    => $name,
        ':email'   => $email,
        ':phone'   => $phone,
        ':subject' => $subject,
        ':message' => $message,
    ]);

    // Redirect balik dengan pesan sukses
    header("Location: index.php?success=1");
    exit;

} catch (Exception $e) {
    // Redirect dengan error jika gagal
    header("Location: index.php?error=1");
    exit;
}
