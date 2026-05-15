<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
include "../../includes/db.php";
include "../../includes/header.php";

// Ensure course_schemes table exists to avoid fatal errors on fresh DBs
try {
    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS course_schemes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            semester INT NOT NULL,
            name VARCHAR(255) NOT NULL,
            url VARCHAR(1000) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;"
    );
} catch (PDOException $e) {
    // If creation fails (permissions etc.), continue and let later queries handle the error gracefully
}

// Delete a scheme by id
if (isset($_GET['delete_id'])) {
    $did = (int) $_GET['delete_id'];
    $d = $pdo->prepare("DELETE FROM course_schemes WHERE id = ?");
    $d->execute([$did]);
    header("Location: index.php");
    exit();
}

// Delete all schemes for a semester
if (isset($_GET['delete_semester'])) {
    $sem = (int) $_GET['delete_semester'];
    $d = $pdo->prepare("DELETE FROM course_schemes WHERE semester = ?");
    $d->execute([$sem]);
    header("Location: index.php");
    exit();
}

// Fetch distinct semesters from course_schemes
$stmt = $pdo->query("SELECT semester, COUNT(*) AS cnt FROM course_schemes GROUP BY semester ORDER BY semester ASC");
$semesters = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center my-4">
    <h2 class="mb-0"><i class="fas fa-link me-2"></i>Manage Semester Schemes</h2>
    <a href="add.php" class="btn btn-success"><i class="fas fa-plus me-1"></i>Add Semester / Schemes</a>
    
</div>

<div class="card shadow">
    <div class="card-body">
        <?php if (count($semesters) > 0): ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Semester</th>
                        <th>Scheme Count</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($semesters as $s): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($s['semester']); ?></td>
                        <td><?php echo $s['cnt']; ?></td>
                        <td>
                            <a href="edit.php?semester=<?php echo $s['semester']; ?>" class="btn btn-sm btn-warning me-1"><i class="fas fa-edit"></i> Manage</a>
                            <a href="?delete_semester=<?php echo $s['semester']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete all schemes for semester <?php echo $s['semester']; ?>?')"><i class="fas fa-trash"></i> Delete All</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-link fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">No semester schemes found</h5>
            <p class="text-muted">Add semester schemes from the button above.</p>
            <a href="add.php" class="btn btn-success"><i class="fas fa-plus me-1"></i>Add Semester / Schemes</a>
        </div>
        <?php endif; ?>
    </div>
</div>

<div class="mt-3">
    <a href="../dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i>Back to Dashboard</a>
</div>

<?php include "../../includes/footer.php"; ?>
