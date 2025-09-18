<?php
try {
    $dbPath = __DIR__ . '/db/batik.db';
    if (!file_exists(dirname($dbPath))) {
        mkdir(dirname($dbPath), 0777, true);
    }
    $db = new PDO("sqlite:" . $dbPath);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // ========================
    // TABLE PRODUCTS
    // ========================
    $db->exec("
        CREATE TABLE IF NOT EXISTS products (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            description TEXT,
            category TEXT NOT NULL, -- baju/kain/aksesoris
            price REAL NOT NULL,
            image_url TEXT,
            wa_link TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    // ========================
    // TABLE REVIEWS
    // ========================
    $db->exec("
        CREATE TABLE IF NOT EXISTS reviews (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            initials TEXT,
            message TEXT NOT NULL,
            rating INTEGER CHECK(rating >=1 AND rating <=5),
            image TEXT, -- foto profil atau avatar
            role TEXT DEFAULT 'Pelanggan',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    // ========================
    // TABLE MESSAGES (CONTACT)
    // ========================
    $db->exec("
        CREATE TABLE IF NOT EXISTS messages (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            email TEXT NOT NULL,
            phone TEXT,
            message TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    // ========================
    // TABLE GALLERY
    // ========================
    $db->exec("
        CREATE TABLE IF NOT EXISTS gallery (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            description TEXT,
            category TEXT,
            location TEXT,
            date DATE,
            image TEXT,
            featured INTEGER DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    // ========================
    // TABLE SERVICES
    // ========================
    $db->exec("
        CREATE TABLE IF NOT EXISTS services (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            description TEXT,
            icon TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    // ========================
    // TABLE LINKS (SOSMED/QUICK LINKS)
    // ========================
    $db->exec("
        CREATE TABLE IF NOT EXISTS links (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            url TEXT NOT NULL,
            icon TEXT,
            color TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    // ========================
    // DUMMY DATA
    // ========================

    // Products
    if ($db->query("SELECT COUNT(*) FROM products")->fetchColumn() == 0) {
        $db->exec("
            INSERT INTO products (name, description, category, price, image_url, wa_link) VALUES
            ('Batik Modern Sogan', 'Batik motif sogan modern berkualitas tinggi.', 'baju', 450000,
            'https://awsimages.detik.net.id/community/media/visual/2023/10/20/al-huda-batik-di-taman-pinang-sidoarjo_169.jpeg?w=620',
            'https://wa.me/628123456789?text=Saya%20tertarik%20dengan%20Batik%20Modern%20Sogan'),

            ('Kain Batik Tulis Mega Mendung', 'Kain batik tulis motif Mega Mendung elegan.', 'kain', 850000,
            'https://images.unsplash.com/photo-1580734621911-f6deac583513?auto=format&fit=crop&w=500&q=80',
            'https://wa.me/628123456789?text=Saya%20tertarik%20dengan%20Kain%20Batik%20Mega%20Mendung'),

            ('Tas Batik Parang Rusak', 'Tas batik motif Parang Rusak, cocok untuk casual.', 'aksesoris', 350000,
            'https://images.unsplash.com/photo-1592409065737-a253f2900fa4?auto=format&fit=crop&w=500&q=80',
            'https://wa.me/628123456789?text=Saya%20tertarik%20dengan%20Tas%20Batik%20Parang%20Rusak')
        ");
    }

    // Reviews
    if ($db->query("SELECT COUNT(*) FROM reviews")->fetchColumn() == 0) {
        $db->exec("
            INSERT INTO reviews (name, initials, message, rating, image, role) VALUES
            ('Diana Putri', 'DP', 'Kualitas batiknya premium! Motif detail dan warna tidak luntur.', 5,
            'https://randomuser.me/api/portraits/women/65.jpg', 'Pengusaha Fashion'),

            ('Budi Santoso', 'BS', 'Sudah jadi pelanggan sejak 2005. Selalu konsisten dan motif up to date.', 5,
            'https://randomuser.me/api/portraits/men/32.jpg', 'Kolektor Batik'),

            ('Rina Wijaya', 'RW', 'Batiknya adem dan desain elegan. Cocok untuk formal dan casual.', 5,
            'https://randomuser.me/api/portraits/women/44.jpg', 'Dosen')
        ");
    }

    // Messages
    if ($db->query("SELECT COUNT(*) FROM messages")->fetchColumn() == 0) {
        $db->exec("
            INSERT INTO messages (name, email, phone, message) VALUES
            ('Test User', 'test@example.com', '081234567890', 'Halo, ini hanya pesan percobaan.')
        ");
    }

    // Gallery
    if ($db->query("SELECT COUNT(*) FROM gallery")->fetchColumn() == 0) {
        $db->exec("
            INSERT INTO gallery (title, description, category, location, date, image, featured) VALUES
            ('Proses Membatik', 'Proses pembuatan batik tradisional.', 'proses', 'Sidoarjo', '2023-01-10',
            'https://images.unsplash.com/photo-1544441893-675973e31985?auto=format&fit=crop&w=500&q=80', 1),

            ('Motif Batik Tradisional', 'Motif batik klasik dengan detail indah.', 'motif', 'Solo', '2023-02-05',
            'https://images.unsplash.com/photo-1594620302200-39570c9b4c57?auto=format&fit=crop&w=500&q=80', 0),

            ('Produk Batik Modern', 'Produk batik kontemporer untuk pasar modern.', 'produk', 'Yogyakarta', '2023-03-20',
            'https://images.unsplash.com/photo-1592409065737-a253f2900fa4?auto=format&fit=crop&w=500&q=80', 0)
        ");
    }

    // Services
    if ($db->query("SELECT COUNT(*) FROM services")->fetchColumn() == 0) {
        $db->exec("
            INSERT INTO services (title, description, icon) VALUES
            ('Batik Tulis Premium', 'Menyediakan batik tulis handmade dengan kualitas tinggi.', 'fa-solid fa-feather'),
            ('Custom Design', 'Layanan desain motif sesuai permintaan pelanggan.', 'fa-solid fa-paint-brush'),
            ('Workshop Batik', 'Kegiatan edukasi membuat batik untuk komunitas dan sekolah.', 'fa-solid fa-chalkboard-teacher')
        ");
    }

    // Links
    if ($db->query("SELECT COUNT(*) FROM links")->fetchColumn() == 0) {
        $db->exec("
            INSERT INTO links (title, url, icon, color) VALUES
            ('Facebook', 'https://facebook.com/mhteams', 'fab fa-facebook-f', '#3b5998'),
            ('Instagram', 'https://instagram.com/mhteams', 'fab fa-instagram', '#E1306C'),
            ('WhatsApp', 'https://wa.me/628123456789', 'fab fa-whatsapp', '#25D366'),
            ('YouTube', 'https://youtube.com/mhteams', 'fab fa-youtube', '#FF0000')
        ");
    }

    echo "✅ Database berhasil dibuat + dummy data ditambahkan!";
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
