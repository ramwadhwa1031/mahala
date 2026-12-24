<?php
/**
 * Admin Dashboard
 */
require_once '../includes/config.php';
requireAdmin();

$pdo = getDB();
$bannerCount = 0;
$articleCount = 0;
$totalViews = 0;

if ($pdo) {
    try {
        $bannerCount = $pdo->query("SELECT COUNT(*) FROM banners WHERE is_active = 1")->fetchColumn();
        $articleCount = $pdo->query("SELECT COUNT(*) FROM articles WHERE is_published = 1")->fetchColumn();
        $totalViews = $pdo->query("SELECT COALESCE(SUM(views), 0) FROM articles")->fetchColumn();
    } catch (Exception $e) {}
}

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Admin | Mahla Hospitality</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/admin.css">
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="sidebar-brand">
                <h4>Mahla <span>Admin</span></h4>
                <p>Content Management</p>
            </div>
            <ul class="sidebar-nav">
                <li><a href="index.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="banners.php"><i class="fas fa-images"></i> Banner Slides</a></li>
                <li><a href="articles.php"><i class="fas fa-newspaper"></i> Articles / Blog</a></li>
                <li><a href="../" target="_blank"><i class="fas fa-external-link-alt"></i> View Website</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <div class="admin-topbar">
                <div>
                    <button class="btn btn-sm btn-outline-secondary d-lg-none me-2" onclick="document.getElementById('adminSidebar').classList.toggle('open')">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1>Dashboard</h1>
                </div>
                <div class="user-info">
                    <i class="fas fa-user-circle fa-lg"></i>
                    <span>Welcome, <?= e($_SESSION['admin_name'] ?? 'Admin') ?></span>
                </div>
            </div>

            <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show">
                <?= e($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <!-- Stats Cards -->
            <div class="row g-4 mb-4">
                <div class="col-lg-3 col-md-6">
                    <div class="admin-stat-card">
                        <div class="stat-icon" style="background: rgba(196,30,58,0.1); color: #C41E3A;">
                            <i class="fas fa-images"></i>
                        </div>
                        <h3><?= $bannerCount ?></h3>
                        <p>Active Banners</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="admin-stat-card">
                        <div class="stat-icon" style="background: rgba(16,185,129,0.1); color: #10B981;">
                            <i class="fas fa-newspaper"></i>
                        </div>
                        <h3><?= $articleCount ?></h3>
                        <p>Published Articles</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="admin-stat-card">
                        <div class="stat-icon" style="background: rgba(245,158,11,0.1); color: #F59E0B;">
                            <i class="fas fa-eye"></i>
                        </div>
                        <h3><?= number_format($totalViews) ?></h3>
                        <p>Total Article Views</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="admin-stat-card">
                        <div class="stat-icon" style="background: rgba(99,102,241,0.1); color: #6366F1;">
                            <i class="fas fa-store"></i>
                        </div>
                        <h3>10+</h3>
                        <p>Stores Running</p>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="admin-card">
                        <div class="admin-card-header">
                            <h5><i class="fas fa-bolt me-2 text-warning"></i>Quick Actions</h5>
                        </div>
                        <div class="d-grid gap-2">
                            <a href="banners.php?action=add" class="btn btn-outline-primary text-start">
                                <i class="fas fa-plus me-2"></i> Add New Banner Slide
                            </a>
                            <a href="articles.php?action=add" class="btn btn-outline-success text-start">
                                <i class="fas fa-pen me-2"></i> Write New Article
                            </a>
                            <a href="../" target="_blank" class="btn btn-outline-secondary text-start">
                                <i class="fas fa-external-link-alt me-2"></i> Preview Website
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="admin-card">
                        <div class="admin-card-header">
                            <h5><i class="fas fa-info-circle me-2 text-primary"></i>Website Info</h5>
                        </div>
                        <table class="admin-table">
                            <tbody>
                                <tr><td><strong>Company</strong></td><td>Mahla Hospitality Pvt. Ltd.</td></tr>
                                <tr><td><strong>Website</strong></td><td><a href="../" target="_blank">View Frontend</a></td></tr>
                                <tr><td><strong>Admin</strong></td><td><?= e($_SESSION['admin_name'] ?? 'Admin') ?></td></tr>
                                <tr><td><strong>PHP Version</strong></td><td><?= phpversion() ?></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
