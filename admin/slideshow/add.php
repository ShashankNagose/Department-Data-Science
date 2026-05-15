<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit();
}
include '../../includes/db.php';
include '../../includes/header.php';

// Ensure directory exists
$uploadDir = __DIR__ . '/../../assets/images/slideshow';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

// Ensure table exists
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS slideshow_images (
        id INT AUTO_INCREMENT PRIMARY KEY,
        filename VARCHAR(255) NOT NULL,
        caption VARCHAR(255) DEFAULT NULL,
        link VARCHAR(1000) DEFAULT NULL,
        display_order INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
} catch (PDOException $e) {}

$error = '';
if (isset($_POST['upload'])) {
    $caption = trim($_POST['caption'] ?? '');
    $link = trim($_POST['link'] ?? '');
    $order = isset($_POST['display_order']) ? (int) $_POST['display_order'] : 0;

    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        $error = 'Please choose a valid image file.';
    } else {
        $f = $_FILES['image'];
        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];
        if (!in_array($ext, $allowed)) {
            $error = 'Only JPG/PNG/WEBP files are allowed.';
        } else {
            $newName = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
            $dest = $uploadDir . '/' . $newName;
            if (move_uploaded_file($f['tmp_name'], $dest)) {
                $ins = $pdo->prepare('INSERT INTO slideshow_images (filename, caption, link, display_order) VALUES (?, ?, ?, ?)');
                $ins->execute([$newName, $caption ?: null, $link ?: null, $order]);
                header('Location: index.php');
                exit();
            } else {
                $error = 'Failed to move uploaded file.';
            }
        }
    }
}
?>

<div class="d-flex justify-content-between align-items-center my-4">
    <h2 class="mb-0"><i class="fas fa-plus me-2"></i>Add Slide</h2>
    <a href="index.php" class="btn btn-secondary">Back</a>
</div>

<div class="card shadow">
    <div class="card-body">
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Image (JPG/PNG/WEBP)</label>
                <input type="file" name="image" accept="image/*" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Caption (optional)</label>
                <input type="text" name="caption" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Link (optional)</label>
                <input type="url" name="link" class="form-control" placeholder="https://example.com">
            </div>
            <div class="mb-3">
                <label class="form-label">Display Order (lower numbers show first)</label>
                <input type="number" name="display_order" class="form-control" value="0">
            </div>
            <div class="d-flex justify-content-end">
                <button type="submit" name="upload" class="btn btn-primary">Upload Slide</button>
            </div>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
