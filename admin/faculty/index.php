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
    $stmt = $pdo->prepare("DELETE FROM faculty WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: index.php");
    exit();
}

// Fetch faculty
$stmt = $pdo->query("SELECT * FROM faculty ORDER BY id DESC");
$faculty = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center my-4">
    <h2 class="mb-0"><i class="fas fa-chalkboard-teacher me-2"></i>Manage Faculty</h2>
    <a href="add.php" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Add New Faculty</a>
</div>

<div class="card shadow">
    <div class="card-body">
        <?php if (count($faculty) > 0): ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th><i class="fas fa-hashtag me-1"></i>ID</th>
                        <th><i class="fas fa-user me-1"></i>Name</th>
                        <th><i class="fas fa-briefcase me-1"></i>Designation</th>
                        <th><i class="fas fa-envelope me-1"></i>Email</th>
                        <th><i class="fas fa-phone me-1"></i>Phone</th>
                        <th><i class="fas fa-cogs me-1"></i>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($faculty as $f): ?>
                    <tr>
                        <td><?php echo $f['id']; ?></td>
                        <td><?php echo htmlspecialchars($f['name']); ?></td>
                        <td><?php echo htmlspecialchars($f['designation']); ?></td>
                        <td><a href="mailto:<?php echo htmlspecialchars($f['email']); ?>"><?php echo htmlspecialchars($f['email']); ?></a></td>
                        <td><?php echo htmlspecialchars($f['phone']); ?></td>
                        <td>
                            <a href="edit.php?id=<?php echo $f['id']; ?>" class="btn btn-sm btn-warning me-1"><i class="fas fa-edit"></i> Edit</a>
                            <a href="?delete=<?php echo $f['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this faculty member?')"><i class="fas fa-trash"></i> Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-chalkboard-teacher fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">No faculty members found</h5>
            <p class="text-muted">Start by adding your first faculty member.</p>
            <a href="add.php" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Add Faculty</a>
        </div>
        <?php endif; ?>
    </div>
</div>

<div class="mt-3">
    <a href="../dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i>Back to Dashboard</a>
</div>

<?php include "../../includes/footer.php"; ?>
