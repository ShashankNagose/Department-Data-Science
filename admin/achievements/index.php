<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
include "../../includes/db.php";
include "../../includes/header.php";

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM achievements WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: index.php");
    exit();
}

// Fetch achievements
$stmt = $pdo->query("SELECT * FROM achievements ORDER BY id DESC");
$achievements = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center my-4">
    <h2 class="mb-0"><i class="fas fa-trophy me-2"></i>Manage Achievements</h2>
    <a href="add.php" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Add New Achievement</a>
</div>

<div class="card shadow">
    <div class="card-body">
        <?php if (count($achievements) > 0): ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th><i class="fas fa-hashtag me-1"></i>ID</th>
                        <th><i class="fas fa-heading me-1"></i>Title</th>
                        <th><i class="fas fa-user-graduate me-1"></i>Student Name</th>
                        <th><i class="fas fa-calendar-alt me-1"></i>Date</th>
                        <th><i class="fas fa-cogs me-1"></i>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($achievements as $a): ?>
                    <tr>
                        <td><?php echo $a['id']; ?></td>
                        <td><?php echo htmlspecialchars($a['title']); ?></td>
                        <td><?php echo htmlspecialchars($a['student_name']); ?></td>
                        <td><?php echo $a['achievement_date']; ?></td>
                        <td>
                            <a href="edit.php?id=<?php echo $a['id']; ?>" class="btn btn-sm btn-warning me-1"><i class="fas fa-edit"></i> Edit</a>
                            <a href="?delete=<?php echo $a['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this achievement?')"><i class="fas fa-trash"></i> Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-trophy fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">No achievements found</h5>
            <p class="text-muted">Start by adding your first achievement.</p>
            <a href="add.php" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Add Achievement</a>
        </div>
        <?php endif; ?>
    </div>
</div>

<div class="mt-3">
    <a href="../dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i>Back to Dashboard</a>
</div>

<?php include "../../includes/footer.php"; ?>
