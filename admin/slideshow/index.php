<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit();
}
include '../../includes/db.php';
include '../../includes/header.php';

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

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare('SELECT filename FROM slideshow_images WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row) {
        $file = __DIR__ . '/../../assets/images/slideshow/' . $row['filename'];
        if (file_exists($file)) @unlink($file);
    }
    $d = $pdo->prepare('DELETE FROM slideshow_images WHERE id = ?');
    $d->execute([$id]);
    header('Location: index.php');
    exit();
}

$stmt = $pdo->query('SELECT * FROM slideshow_images ORDER BY display_order ASC, id ASC');
$slides = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center my-4">
    <h2 class="mb-0"><i class="fas fa-images me-2"></i>Homepage Slideshow</h2>
    <a href="add.php" class="btn btn-success"><i class="fas fa-plus me-1"></i>Add Slide</a>
</div>

<div class="card shadow">
    <div class="card-body">
        <?php if (count($slides) === 0): ?>
            <div class="text-center py-5">
                <i class="fas fa-images fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No slides found</h5>
                <p class="text-muted">Add images to the slideshow from the button above.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Preview</th>
                            <th>Caption</th>
                            <th>Link</th>
                            <th>Order</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($slides as $s): ?>
                        <tr>
                            <td style="width:150px;"><img src="/ds_department/assets/images/slideshow/<?php echo htmlspecialchars($s['filename']); ?>" style="height:70px; object-fit:cover;" alt=""></td>
                            <td><?php echo htmlspecialchars($s['caption']); ?></td>
                            <td><?php echo $s['link'] ? '<a href="' . htmlspecialchars($s['link']) . '" target="_blank">Open</a>' : ''; ?></td>
                            <td><?php echo (int)$s['display_order']; ?></td>
                            <td>
                                <a href="edit.php?id=<?php echo $s['id']; ?>" class="btn btn-sm btn-warning me-1">Edit</a>
                                <a href="?delete=<?php echo $s['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this slide?')">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="mt-3">
    <a href="../dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i>Back to Dashboard</a>
</div>

<?php include '../../includes/footer.php'; ?>
