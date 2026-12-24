<?php
/**
 * Admin - Banner Management
 */
require_once '../includes/config.php';
requireAdmin();

$pdo = getDB();
$action = $_GET['action'] ?? 'list';
$editBanner = null;

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $subtitle = trim($_POST['subtitle'] ?? '');
    $cta_text = trim($_POST['cta_text'] ?? 'Learn More');
    $cta_link = trim($_POST['cta_link'] ?? '#');
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $sort_order = intval($_POST['sort_order'] ?? 0);

    // Handle image upload
    $image_path = $_POST['existing_image'] ?? '';
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = '../uploads/banners/';
        $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $_FILES['image']['name']);
        $uploadPath = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
            $image_path = 'uploads/banners/' . $fileName;
        }
    }

    if ($pdo && $image_path) {
        try {
            if (isset($_POST['banner_id']) && $_POST['banner_id']) {
                // Update
                $stmt = $pdo->prepare("UPDATE banners SET title=?, subtitle=?, cta_text=?, cta_link=?, image_path=?, is_active=?, sort_order=? WHERE id=?");
                $stmt->execute([$title, $subtitle, $cta_text, $cta_link, $image_path, $is_active, $sort_order, $_POST['banner_id']]);
                setFlash('success', 'Banner updated successfully!');
            } else {
                // Insert
                $stmt = $pdo->prepare("INSERT INTO banners (title, subtitle, cta_text, cta_link, image_path, is_active, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$title, $subtitle, $cta_text, $cta_link, $image_path, $is_active, $sort_order]);
                setFlash('success', 'Banner added successfully!');
            }
        } catch (Exception $e) {
            setFlash('error', 'Error: ' . $e->getMessage());
        }
    }
    header('Location: banners.php');
    exit;
}

// Handle delete
if (isset($_GET['delete']) && $pdo) {
    try {
        $pdo->prepare("DELETE FROM banners WHERE id = ?")->execute([$_GET['delete']]);
        setFlash('success', 'Banner deleted successfully!');
    } catch (Exception $e) {
        setFlash('error', 'Error deleting banner.');
    }
    header('Location: banners.php');
    exit;
}

// Handle toggle active
if (isset($_GET['toggle']) && $pdo) {
    try {
        $pdo->prepare("UPDATE banners SET is_active = NOT is_active WHERE id = ?")->execute([$_GET['toggle']]);
        setFlash('success', 'Banner status updated!');
    } catch (Exception $e) {}
    header('Location: banners.php');
    exit;
}

// Load banner for editing
if ($action === 'edit' && isset($_GET['id']) && $pdo) {
    $stmt = $pdo->prepare("SELECT * FROM banners WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $editBanner = $stmt->fetch();
}

// Fetch all banners
$banners = [];
if ($pdo) {
    try {
        $banners = $pdo->query("SELECT * FROM banners ORDER BY sort_order ASC, id DESC")->fetchAll();
    } catch (Exception $e) {}
}

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Banners — Admin | Mahla Hospitality</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/admin.css">
</head>
<body>
    <div class="admin-wrapper">
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="sidebar-brand">
                <h4>Mahla <span>Admin</span></h4>
                <p>Content Management</p>
            </div>
            <ul class="sidebar-nav">
                <li><a href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="banners.php" class="active"><i class="fas fa-images"></i> Banner Slides</a></li>
                <li><a href="articles.php"><i class="fas fa-newspaper"></i> Articles / Blog</a></li>
                <li><a href="../" target="_blank"><i class="fas fa-external-link-alt"></i> View Website</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </aside>

        <main class="admin-main">
            <div class="admin-topbar">
                <div>
                    <button class="btn btn-sm btn-outline-secondary d-lg-none me-2" onclick="document.getElementById('adminSidebar').classList.toggle('open')">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1><i class="fas fa-images me-2"></i>Banner Management</h1>
                </div>
                <div class="user-info">
                    <span>Welcome, <?= e($_SESSION['admin_name'] ?? 'Admin') ?></span>
                </div>
            </div>

            <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show">
                <?= e($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <?php if ($action === 'add' || $action === 'edit'): ?>
            <!-- Add/Edit Form -->
            <div class="admin-card">
                <div class="admin-card-header">
                    <h5><?= $editBanner ? 'Edit Banner' : 'Add New Banner' ?></h5>
                    <a href="banners.php" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Back to List
                    </a>
                </div>
                <form method="POST" enctype="multipart/form-data" class="admin-form">
                    <?php if ($editBanner): ?>
                    <input type="hidden" name="banner_id" value="<?= $editBanner['id'] ?>">
                    <input type="hidden" name="existing_image" value="<?= e($editBanner['image_path']) ?>">
                    <?php endif; ?>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" value="<?= e($editBanner['title'] ?? '') ?>" required placeholder="e.g. Crafting Culinary Excellence">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Banner Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*" <?= $editBanner ? '' : 'required' ?> onchange="previewImg(this)">
                            <?php if ($editBanner && !empty($editBanner['image_path'])): ?>
                            <img src="../<?= e($editBanner['image_path']) ?>" class="preview-image mt-2" id="imgPreview">
                            <?php else: ?>
                            <img src="" class="preview-image mt-2 d-none" id="imgPreview">
                            <?php endif; ?>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Subtitle</label>
                            <textarea name="subtitle" class="form-control" rows="3" placeholder="Descriptive subtitle for the banner"><?= e($editBanner['subtitle'] ?? '') ?></textarea>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">CTA Button Text</label>
                            <input type="text" name="cta_text" class="form-control" value="<?= e($editBanner['cta_text'] ?? 'Learn More') ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">CTA Link</label>
                            <input type="text" name="cta_link" class="form-control" value="<?= e($editBanner['cta_link'] ?? '#about') ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control" value="<?= e($editBanner['sort_order'] ?? 0) ?>">
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" id="isActive" <?= ($editBanner['is_active'] ?? 1) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="isActive">Active</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-admin btn-admin-primary px-4 py-2">
                                <i class="fas fa-save me-1"></i> <?= $editBanner ? 'Update Banner' : 'Add Banner' ?>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <?php else: ?>
            <!-- Banner List -->
            <div class="admin-card">
                <div class="admin-card-header">
                    <h5>All Banner Slides</h5>
                    <a href="banners.php?action=add" class="btn btn-admin btn-admin-primary">
                        <i class="fas fa-plus me-1"></i> Add New Banner
                    </a>
                </div>

                <?php if (empty($banners)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-images fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No banners found. Add your first banner slide!</p>
                    <a href="banners.php?action=add" class="btn btn-admin btn-admin-primary">Add Banner</a>
                </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Title</th>
                                <th>CTA</th>
                                <th>Order</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($banners as $banner): ?>
                            <tr>
                                <td><img src="../<?= e($banner['image_path']) ?>" class="thumb-img" alt=""></td>
                                <td><strong><?= e($banner['title']) ?></strong></td>
                                <td><?= e($banner['cta_text']) ?></td>
                                <td><?= $banner['sort_order'] ?></td>
                                <td>
                                    <a href="banners.php?toggle=<?= $banner['id'] ?>" class="<?= $banner['is_active'] ? 'badge-active' : 'badge-inactive' ?>">
                                        <?= $banner['is_active'] ? 'Active' : 'Inactive' ?>
                                    </a>
                                </td>
                                <td>
                                    <a href="banners.php?action=edit&id=<?= $banner['id'] ?>" class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="banners.php?delete=<?= $banner['id'] ?>" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Delete this banner?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function previewImg(input) {
        const preview = document.getElementById('imgPreview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
    </script>
</body>
</html>
