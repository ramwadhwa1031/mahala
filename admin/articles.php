<?php
/**
 * Admin - Article / Blog Management
 */
require_once '../includes/config.php';
requireAdmin();

$pdo = getDB();
$action = $_GET['action'] ?? 'list';
$editArticle = null;

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $slug = generateSlug($title);
    $excerpt = trim($_POST['excerpt'] ?? '');
    $content = $_POST['content'] ?? '';
    $meta_title = trim($_POST['meta_title'] ?? '') ?: $title;
    $meta_description = trim($_POST['meta_description'] ?? '') ?: $excerpt;
    $meta_keywords = trim($_POST['meta_keywords'] ?? '');
    $author = trim($_POST['author'] ?? 'Mahla Hospitality');
    $is_published = isset($_POST['is_published']) ? 1 : 0;

    // Handle image upload
    $image_path = $_POST['existing_image'] ?? '';
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = '../uploads/articles/';
        $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $_FILES['image']['name']);
        $uploadPath = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
            $image_path = 'uploads/articles/' . $fileName;
        }
    }

    if ($pdo) {
        try {
            if (isset($_POST['article_id']) && $_POST['article_id']) {
                $stmt = $pdo->prepare("UPDATE articles SET title=?, slug=?, excerpt=?, content=?, image_path=?, meta_title=?, meta_description=?, meta_keywords=?, author=?, is_published=?, updated_at=NOW() WHERE id=?");
                $stmt->execute([$title, $slug, $excerpt, $content, $image_path, $meta_title, $meta_description, $meta_keywords, $author, $is_published, $_POST['article_id']]);
                setFlash('success', 'Article updated successfully!');
            } else {
                $stmt = $pdo->prepare("INSERT INTO articles (title, slug, excerpt, content, image_path, meta_title, meta_description, meta_keywords, author, is_published) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$title, $slug, $excerpt, $content, $image_path, $meta_title, $meta_description, $meta_keywords, $author, $is_published]);
                setFlash('success', 'Article published successfully!');
            }
        } catch (Exception $e) {
            setFlash('error', 'Error: ' . $e->getMessage());
        }
    }
    header('Location: articles.php');
    exit;
}

// Handle delete
if (isset($_GET['delete']) && $pdo) {
    try {
        $pdo->prepare("DELETE FROM articles WHERE id = ?")->execute([$_GET['delete']]);
        setFlash('success', 'Article deleted successfully!');
    } catch (Exception $e) {
        setFlash('error', 'Error deleting article.');
    }
    header('Location: articles.php');
    exit;
}

// Handle toggle publish
if (isset($_GET['toggle']) && $pdo) {
    try {
        $pdo->prepare("UPDATE articles SET is_published = NOT is_published WHERE id = ?")->execute([$_GET['toggle']]);
        setFlash('success', 'Article status updated!');
    } catch (Exception $e) {}
    header('Location: articles.php');
    exit;
}

// Load article for editing
if ($action === 'edit' && isset($_GET['id']) && $pdo) {
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $editArticle = $stmt->fetch();
}

// Fetch all articles
$articles = [];
if ($pdo) {
    try {
        $articles = $pdo->query("SELECT * FROM articles ORDER BY created_at DESC")->fetchAll();
    } catch (Exception $e) {}
}

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Articles — Admin | Mahla Hospitality</title>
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
                <li><a href="banners.php"><i class="fas fa-images"></i> Banner Slides</a></li>
                <li><a href="articles.php" class="active"><i class="fas fa-newspaper"></i> Articles / Blog</a></li>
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
                    <h1><i class="fas fa-newspaper me-2"></i>Articles & Blog</h1>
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
                    <h5><?= $editArticle ? 'Edit Article' : 'Write New Article' ?></h5>
                    <a href="articles.php" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Back to List
                    </a>
                </div>
                <form method="POST" enctype="multipart/form-data" class="admin-form">
                    <?php if ($editArticle): ?>
                    <input type="hidden" name="article_id" value="<?= $editArticle['id'] ?>">
                    <input type="hidden" name="existing_image" value="<?= e($editArticle['image_path'] ?? '') ?>">
                    <?php endif; ?>

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Article Title</label>
                            <input type="text" name="title" class="form-control" value="<?= e($editArticle['title'] ?? '') ?>" required placeholder="Enter article title">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Author</label>
                            <input type="text" name="author" class="form-control" value="<?= e($editArticle['author'] ?? 'Mahla Hospitality') ?>">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Featured Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImg(this)">
                            <?php if ($editArticle && !empty($editArticle['image_path'])): ?>
                            <img src="../<?= e($editArticle['image_path']) ?>" class="preview-image mt-2" id="imgPreview">
                            <?php else: ?>
                            <img src="" class="preview-image mt-2 d-none" id="imgPreview">
                            <?php endif; ?>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_published" id="isPublished" <?= ($editArticle['is_published'] ?? 1) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="isPublished">Publish Immediately</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Excerpt (Short Description)</label>
                            <textarea name="excerpt" class="form-control" rows="3" placeholder="A brief summary for listing pages and SEO"><?= e($editArticle['excerpt'] ?? '') ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Full Content (HTML supported)</label>
                            <textarea name="content" class="form-control" rows="12" placeholder="Write your article content here. HTML tags are supported for formatting."><?= e($editArticle['content'] ?? '') ?></textarea>
                        </div>

                        <!-- SEO Fields -->
                        <div class="col-12 mt-4">
                            <h6 class="text-muted mb-3"><i class="fas fa-search me-1"></i> SEO Settings</h6>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Meta Title</label>
                            <input type="text" name="meta_title" class="form-control" value="<?= e($editArticle['meta_title'] ?? '') ?>" placeholder="SEO title (auto-fills from title if empty)">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Meta Keywords</label>
                            <input type="text" name="meta_keywords" class="form-control" value="<?= e($editArticle['meta_keywords'] ?? '') ?>" placeholder="keyword1, keyword2, keyword3">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Meta Description</label>
                            <textarea name="meta_description" class="form-control" rows="2" placeholder="SEO description (auto-fills from excerpt if empty)"><?= e($editArticle['meta_description'] ?? '') ?></textarea>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-admin btn-admin-primary px-4 py-2">
                                <i class="fas fa-save me-1"></i> <?= $editArticle ? 'Update Article' : 'Publish Article' ?>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <?php else: ?>
            <!-- Article List -->
            <div class="admin-card">
                <div class="admin-card-header">
                    <h5>All Articles</h5>
                    <a href="articles.php?action=add" class="btn btn-admin btn-admin-primary">
                        <i class="fas fa-plus me-1"></i> Write New Article
                    </a>
                </div>

                <?php if (empty($articles)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-newspaper fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No articles yet. Start writing your first article for SEO!</p>
                    <a href="articles.php?action=add" class="btn btn-admin btn-admin-primary">Write Article</a>
                </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Author</th>
                                <th>Views</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($articles as $article): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($article['image_path'])): ?>
                                    <img src="../<?= e($article['image_path']) ?>" class="thumb-img" alt="">
                                    <?php else: ?>
                                    <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?= e($article['title']) ?></strong>
                                    <br><small class="text-muted">/<?= e($article['slug']) ?></small>
                                </td>
                                <td><?= e($article['author']) ?></td>
                                <td><i class="fas fa-eye me-1 text-muted"></i><?= number_format($article['views']) ?></td>
                                <td>
                                    <a href="articles.php?toggle=<?= $article['id'] ?>" class="<?= $article['is_published'] ? 'badge-active' : 'badge-inactive' ?>">
                                        <?= $article['is_published'] ? 'Published' : 'Draft' ?>
                                    </a>
                                </td>
                                <td><small><?= date('d M Y', strtotime($article['created_at'])) ?></small></td>
                                <td>
                                    <a href="../article.php?slug=<?= e($article['slug']) ?>" target="_blank" class="btn btn-sm btn-outline-success me-1" title="Preview">
                                        <i class="fas fa-external-link-alt"></i>
                                    </a>
                                    <a href="articles.php?action=edit&id=<?= $article['id'] ?>" class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="articles.php?delete=<?= $article['id'] ?>" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Delete this article?')">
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
