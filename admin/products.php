<?php
session_start();
include "../config.php";

// -------------------------
// PROTECT HALAMAN ADMIN
// -------------------------
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// -------------------------
// CREATE TABLE PRODUCTS
// -------------------------
$db->exec("
    CREATE TABLE IF NOT EXISTS products (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        description TEXT,
        image TEXT,
        price REAL DEFAULT 0,
        discount REAL DEFAULT 0,
        rating REAL DEFAULT 0,
        url TEXT,
        featured INTEGER DEFAULT 0,
        active INTEGER DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
");

// -------------------------
// AUTO MIGRATE (jika kolom belum ada)
// -------------------------
$columns = $db->query("PRAGMA table_info(products)")->fetchAll(PDO::FETCH_ASSOC);
$colNames = array_column($columns, 'name');

$autoColumns = [
    'price' => "REAL DEFAULT 0",
    'discount' => "REAL DEFAULT 0",
    'rating' => "REAL DEFAULT 0",
    'url' => "TEXT",
    'featured' => "INTEGER DEFAULT 0",
    'active' => "INTEGER DEFAULT 1"
];

foreach ($autoColumns as $col => $definition) {
    if (!in_array($col, $colNames)) {
        $db->exec("ALTER TABLE products ADD COLUMN $col $definition");
    }
}

// -------------------------
// CRUD OPERATIONS
// -------------------------

// CREATE PRODUCT
if (isset($_POST['action']) && $_POST['action'] === 'create') {
    $stmt = $db->prepare("INSERT INTO products (title, description, image, price, discount, rating, url, featured, active) 
                          VALUES (:title, :description, :image, :price, :discount, :rating, :url, :featured, :active)");
    $stmt->execute([
        ':title' => $_POST['title'],
        ':description' => $_POST['description'],
        ':image' => $_POST['image'],
        ':price' => $_POST['price'] ?? 0,
        ':discount' => $_POST['discount'] ?? 0,
        ':rating' => $_POST['rating'] ?? 0,
        ':url' => $_POST['url'] ?? null,
        ':featured' => $_POST['featured'] ?? 0,
        ':active' => $_POST['active'] ?? 1
    ]);
    header("Location: projects.php"); // redirect setelah create
    exit;
}

// UPDATE PRODUCT
if (isset($_POST['action']) && $_POST['action'] === 'update' && isset($_POST['id'])) {
    $stmt = $db->prepare("UPDATE products SET title=:title, description=:description, image=:image, price=:price, 
                          discount=:discount, rating=:rating, url=:url, featured=:featured, active=:active 
                          WHERE id=:id");
    $stmt->execute([
        ':title' => $_POST['title'],
        ':description' => $_POST['description'],
        ':image' => $_POST['image'],
        ':price' => $_POST['price'] ?? 0,
        ':discount' => $_POST['discount'] ?? 0,
        ':rating' => $_POST['rating'] ?? 0,
        ':url' => $_POST['url'] ?? null,
        ':featured' => $_POST['featured'] ?? 0,
        ':active' => $_POST['active'] ?? 1,
        ':id' => $_POST['id']
    ]);
    header("Location: projects.php"); // redirect setelah update
    exit;
}

// DELETE PRODUCT
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $stmt = $db->prepare("DELETE FROM products WHERE id=:id");
    $stmt->execute([':id' => $_GET['id']]);
    header("Location: projects.php"); // redirect setelah delete
    exit;
}

// -------------------------
// READ / FETCH ALL PRODUCTS
// -------------------------
$products = $db->query("SELECT * FROM products ORDER BY featured DESC, created_at DESC, id DESC")
               ->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Links - Admin Panel</title>
    <link rel="shortcut icon" href="images\20250320_190104[1].png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --success: #4cc9f0;
            --danger: #f72585;
            --warning: #f8961e;
            --dark: #212529;
            --light: #f8f9fa;
            --sidebar-width: 250px;
            --transition: all 0.3s ease;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background: #f5f7fa;
            color: var(--dark);
            min-height: 100vh;
        }
        
        .admin-container {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar Styles */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--dark);
            color: white;
            position: fixed;
            height: 100vh;
            transition: var(--transition);
            z-index: 1000;
            box-shadow: 5px 0 15px rgba(0, 0, 0, 0.1);
        }
        
        .sidebar-header {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .sidebar-header h3 {
            font-weight: 600;
            font-size: 1.5rem;
            margin: 0;
        }
        
        .sidebar-header p {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.7);
            margin: 0;
        }
        
        .sidebar-menu {
            padding: 20px 0;
        }
        
        .sidebar-menu ul {
            list-style: none;
            padding: 0;
        }
        
        .sidebar-menu li {
            margin-bottom: 5px;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: var(--transition);
            border-left: 4px solid transparent;
        }
        
        .sidebar-menu a:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-left: 4px solid var(--primary);
        }
        
        .sidebar-menu a.active {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-left: 4px solid var(--primary);
        }
        
        .sidebar-menu i {
            margin-right: 15px;
            font-size: 1.2rem;
            width: 20px;
            text-align: center;
        }
        
        .sidebar-footer {
            position: absolute;
            bottom: 0;
            width: 100%;
            padding: 20px;
            text-align: center;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        /* Main Content Styles */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 30px;
            transition: var(--transition);
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }
        
        .welcome-text h1 {
            font-size: 1.8rem;
            font-weight: 600;
            margin: 0;
        }
        
        .welcome-text p {
            color: #6c757d;
            margin: 0;
        }
        
        .user-info {
            display: flex;
            align-items: center;
        }
        
        .user-info .btn-logout {
            background: var(--danger);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: var(--transition);
        }
        
        .user-info .btn-logout:hover {
            background: #e02c71;
            transform: translateY(-2px);
        }
        
        .user-info .btn-logout i {
            margin-right: 5px;
        }
        
        /* Page Content */
        .page-content {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }
        
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }
        
        .page-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin: 0;
        }
        
        .btn-add {
            background: var(--primary);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            transition: var(--transition);
            text-decoration: none;
        }
        
        .btn-add:hover {
            background: var(--secondary);
            transform: translateY(-2px);
        }
        
        .btn-add i {
            margin-right: 8px;
        }
        
        /* Table Styles */
        .table-container {
            overflow-x: auto;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .custom-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: white;
        }
        
        .custom-table th {
            background: #f8f9fa;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #495057;
            border-bottom: 2px solid #e9ecef;
        }
        
        .custom-table td {
            padding: 15px;
            border-bottom: 1px solid #e9ecef;
            vertical-align: middle;
        }
        
        .custom-table tr:last-child td {
            border-bottom: none;
        }
        
        .custom-table tr:hover {
            background: #f8f9fa;
        }
        
        .badge-color {
            display: inline-block;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            margin-right: 5px;
            vertical-align: middle;
        }
        
        .badge-primary { background: #4361ee; }
        .badge-danger { background: #f72585; }
        .badge-success { background: #4cc9f0; }
        .badge-dark { background: #212529; }
        
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        
        .btn-edit {
            background: var(--warning);
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 5px;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            transition: var(--transition);
        }
        
        .btn-edit:hover {
            background: #e68a1a;
            transform: translateY(-1px);
        }
        
        .btn-delete {
            background: var(--danger);
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 5px;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            transition: var(--transition);
        }
        
        .btn-delete:hover {
            background: #e02c71;
            transform: translateY(-1px);
        }
        
        .btn-view {
            background: var(--success);
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 5px;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            transition: var(--transition);
            text-decoration: none;
        }
        
        .btn-view:hover {
            background: #3ab7d9;
            transform: translateY(-1px);
        }
        
        .btn i {
            margin-right: 5px;
        }
        
        /* Modal Styles */
        .modal-content {
            border-radius: 12px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }
        
        .modal-header {
            background: var(--primary);
            color: white;
            border-radius: 12px 12px 0 0;
            padding: 15px 20px;
        }
        
        .modal-title {
            font-weight: 600;
        }
        
        .modal-body {
            padding: 20px;
        }
        
        .modal-footer {
            padding: 15px 20px;
            border-top: 1px solid #e9ecef;
            border-radius: 0 0 12px 12px;
        }
        
        .form-label {
            font-weight: 500;
            margin-bottom: 8px;
            color: #495057;
        }
        
        .form-control, .form-select {
            border-radius: 8px;
            padding: 10px 15px;
            border: 1px solid #ced4da;
            transition: var(--transition);
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.25rem rgba(67, 97, 238, 0.15);
        }
        
        /* Alert Styles */
        .alert {
            border-radius: 8px;
            padding: 12px 20px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            border: none;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
        }
        
        .alert i {
            margin-right: 10px;
            font-size: 1.2rem;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            color: #ced4da;
        }
        
        .empty-state h4 {
            font-weight: 500;
            margin-bottom: 10px;
        }
        
        /* Responsive Styles */
        @media (max-width: 992px) {
            .sidebar {
                width: 70px;
                overflow: hidden;
            }
            
            .sidebar-header h3, .sidebar-header p, .sidebar-menu span {
                display: none;
            }
            
            .sidebar-menu i {
                margin-right: 0;
                font-size: 1.4rem;
            }
            
            .sidebar-menu a {
                justify-content: center;
                padding: 15px;
            }
            
            .main-content {
                margin-left: 70px;
            }
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                display: none;
            }
            
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
            
            .header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .user-info {
                margin-top: 15px;
            }
            
            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .btn-add {
                margin-top: 15px;
            }
            
            .action-buttons {
                flex-wrap: wrap;
            }
            
            .menu-toggle {
                display: block;
                position: fixed;
                top: 20px;
                left: 20px;
                z-index: 1001;
                background: var(--primary);
                color: white;
                border: none;
                border-radius: 5px;
                width: 40px;
                height: 40px;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
            }
        }
        
        .menu-toggle {
            display: none;
        }
        
        .sidebar.show {
            width: var(--sidebar-width);
            display: block;
        }
        
        .sidebar.show .sidebar-header h3,
        .sidebar.show .sidebar-header p,
        .sidebar.show .sidebar-menu span {
            display: block;
        }
        
        .sidebar.show .sidebar-menu i {
            margin-right: 15px;
        }
        
        .sidebar.show .sidebar-menu a {
            justify-content: flex-start;
            padding: 12px 20px;
        }
    </style>
</head>
<body>
    <button class="menu-toggle" id="menuToggle">
        <i class="fas fa-bars"></i>
    </button>

    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <h3>Admin Panel</h3>
                <p>MHTeams Dashboard</p>
            </div>
            <nav class="sidebar-menu">
                <ul>
                    <li><a href="dashboard.php"><i class="fas fa-home"></i><span>Dashboard</span></a></li>
                    <li class="active"><a href="products.php"><i class="fas fa-box-open"></i><span>Kelola Produk</span></a></li>
                    <li><a href="messages.php"><i class="fas fa-envelope"></i><span>Pesan Kontak</span></a></li>
                    <li><a href="reviews.php"><i class="fas fa-star"></i><span>Kelola Reviews</span></a></li>
                    <li><a href="services.php"><i class="fas fa-cogs"></i><span>Kelola Services</span></a></li>
                </ul>
            </nav>
            <div class="sidebar-footer">
                <p>Made with ❤️ by <strong>MHTeams</strong></p>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="header">
                <div class="welcome-text">
                    <h1>Kelola Produk</h1>
                    <p>Tambah, edit, atau hapus produk</p>
                </div>
                <div class="user-info">
                    <a href="logout.php" class="btn-logout">
                        <i class="fas fa-right-from-bracket"></i> Logout
                    </a>
                </div>
            </header>

            <section class="page-content">
                <div class="page-header d-flex justify-content-between align-items-center">
                    <h2 class="page-title">Daftar Produk</h2>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                        <i class="fas fa-plus"></i> Tambah Produk
                    </button>
                </div>

                <!-- Alert -->
                <?php if (isset($_SESSION['message'])): ?>
                <div class="alert alert-success alert-dismissible fade show mt-3">
                    <?= htmlspecialchars($_SESSION['message']); unset($_SESSION['message']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <!-- Table -->
                <div class="table-container mt-3">
                    <?php if (!empty($products)): ?>
                    <table class="table table-striped table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>Gambar</th>
                                <th>Judul</th>
                                <th>Harga</th>
                                <th>Diskon</th>
                                <th>Rating</th>
                                <th>Featured</th>
                                <th>Aktif</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $p): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($p['image'])): ?>
                                    <img src="../<?= htmlspecialchars($p['image']) ?>" width="80" alt="<?= htmlspecialchars($p['title']) ?>">
                                    <?php else: ?>
                                    <div class="bg-light text-center py-2"><i class="fas fa-image text-muted"></i></div>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($p['title'] ?? $p['name'] ?? '-') ?></td>
                                <td>Rp <?= number_format($p['price'],0,',','.') ?></td>
                                <td><?= htmlspecialchars($p['discount']) ?>%</td>
                                <td><?= htmlspecialchars($p['rating']) ?>/5</td>
                                <td><?= $p['featured'] ? '<span class="badge bg-warning text-dark">Ya</span>' : '<span class="badge bg-secondary">Tidak</span>' ?></td>
                                <td><?= $p['active'] ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-danger">Nonaktif</span>' ?></td>
                                <td class="d-flex gap-2">
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#editModal<?= $p['id'] ?>"><i class="fas fa-edit"></i></button>
                                    <form method="post" onsubmit="return confirm('Hapus produk ini?');">
                                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php else: ?>
                    <div class="text-center mt-5">
                        <i class="fas fa-box-open fa-3x text-muted"></i>
                        <h4 class="mt-2">Belum ada produk</h4>
                        <p>Tambahkan produk baru menggunakan tombol di atas</p>
                    </div>
                    <?php endif; ?>
                </div>
            </section>
        </main>
    </div>

    <!-- Add Modal -->
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="post" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Produk Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add">
                        <div class="mb-3"><label>Judul</label><input type="text" name="title" class="form-control" required></div>
                        <div class="mb-3"><label>Deskripsi</label><textarea name="description" class="form-control"></textarea></div>
                        <div class="mb-3"><label>Harga</label><input type="number" name="price" class="form-control" required></div>
                        <div class="mb-3"><label>Diskon (%)</label><input type="number" name="discount" class="form-control" min="0" max="100"></div>
                        <div class="mb-3"><label>Rating</label><input type="number" step="0.1" name="rating" class="form-control" min="0" max="5"></div>
                        <div class="mb-3"><label>URL Produk</label><input type="text" name="url" class="form-control"></div>
                        <div class="mb-3"><label>Gambar</label><input type="file" name="image" class="form-control" accept="image/*" required></div>
                        <div class="form-check"><input type="checkbox" name="featured" class="form-check-input" value="1"><label class="form-check-label">Featured</label></div>
                        <div class="form-check"><input type="checkbox" name="active" class="form-check-input" value="1" checked><label class="form-check-label">Aktif</label></div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button class="btn btn-success">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Modals -->
    <?php foreach ($products as $p): ?>
    <div class="modal fade" id="editModal<?= $p['id'] ?>" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="post" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Produk</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="action" value="edit">
                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                        <input type="hidden" name="old_image" value="<?= htmlspecialchars($p['image'] ?? '') ?>">

                        <div class="mb-3"><label>Judul</label><input type="text" name="title" class="form-control" value="<?= htmlspecialchars($p['title']) ?>" required></div>
                        <div class="mb-3"><label>Deskripsi</label><textarea name="description" class="form-control"><?= htmlspecialchars($p['description']) ?></textarea></div>
                        <div class="mb-3"><label>Harga</label><input type="number" name="price" class="form-control" value="<?= htmlspecialchars($p['price']) ?>"></div>
                        <div class="mb-3"><label>Diskon (%)</label><input type="number" name="discount" class="form-control" value="<?= htmlspecialchars($p['discount']) ?>" min="0" max="100"></div>
                        <div class="mb-3"><label>Rating</label><input type="number" step="0.1" name="rating" class="form-control" value="<?= htmlspecialchars($p['rating']) ?>" min="0" max="5"></div>
                        <div class="mb-3"><label>URL Produk</label><input type="text" name="url" class="form-control" value="<?= htmlspecialchars($p['url']) ?>"></div>
                        <div class="mb-3">
                            <label>Gambar</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            <?php if (!empty($p['image'])): ?>
                                <img src="../<?= htmlspecialchars($p['image']) ?>" width="120" class="mt-2" alt="Preview">
                            <?php endif; ?>
                        </div>
                        <div class="form-check"><input type="checkbox" name="featured" class="form-check-input" value="1" <?= $p['featured'] ? 'checked' : '' ?>><label class="form-check-label">Featured</label></div>
                        <div class="form-check"><input type="checkbox" name="active" class="form-check-input" value="1" <?= $p['active'] ? 'checked' : '' ?>><label class="form-check-label">Aktif</label></div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button class="btn btn-success">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; ?>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle sidebar on mobile
        document.getElementById('menuToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('show');
        });
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const menuToggle = document.getElementById('menuToggle');
            
            if (window.innerWidth < 768 && 
                !sidebar.contains(event.target) && 
                !menuToggle.contains(event.target) &&
                sidebar.classList.contains('show')) {
                sidebar.classList.remove('show');
            }
        });
        
        // Auto close alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
</body>
</html>