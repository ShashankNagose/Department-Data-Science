<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
include "../../includes/db.php";
include "../../includes/header.php";

// Ensure course_schemes table exists to avoid fatal errors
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
    // ignore and allow page to render an error further down if needed
}

// Manage schemes for a given semester
$semester = isset($_GET['semester']) ? (int) $_GET['semester'] : 0;
if ($semester <= 0) {
    echo '<div class="container my-5"><div class="alert alert-danger">Invalid semester.</div></div>';
    include "../../includes/footer.php";
    exit();
}

// Delete specific scheme
if (isset($_GET['delete_id'])) {
    $did = (int) $_GET['delete_id'];
    $d = $pdo->prepare("DELETE FROM course_schemes WHERE id = ? AND semester = ?");
    $d->execute([$did, $semester]);
    header("Location: edit.php?semester=" . $semester);
    exit();
}

// Handle adding a single scheme from this edit page
if (isset($_POST['add_scheme'])) {
    $name = trim($_POST['name']);
    $url = trim($_POST['url']);
    if ($name !== '' && $url !== '') {
        $ins = $pdo->prepare("INSERT INTO course_schemes (semester, name, url) VALUES (?, ?, ?)");
        $ins->execute([$semester, $name, $url]);
    }
    header("Location: edit.php?semester=" . $semester);
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM course_schemes WHERE semester = ? ORDER BY id ASC");
$stmt->execute([$semester]);
$schemes = $stmt->fetchAll();
?>

<main class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3>Semester <?php echo $semester; ?> Schemes</h3>
                <a href="index.php" class="btn btn-secondary">Back</a>
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    <?php if (count($schemes) === 0): ?>
                        <p class="text-muted">No schemes found for this semester. Add one below.</p>
                    <?php else: ?>
                        <ul class="list-group mb-0">
                        <?php foreach ($schemes as $sc): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <a href="<?php echo htmlspecialchars($sc['url']); ?>" target="_blank"><?php echo htmlspecialchars($sc['name']); ?></a>
                                </div>
                                <div>
                                    <a href="?delete_id=<?php echo $sc['id']; ?>&semester=<?php echo $semester; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this scheme?')">Delete</a>
                                </div>
                            </li>
                        <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-primary text-white">Add a Scheme</div>
                <div class="card-body">
                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Scheme Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Scheme URL</label>
                            <input type="url" name="url" class="form-control" placeholder="https://example.com" required>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="submit" name="add_scheme" class="btn btn-primary">Add Scheme</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include "../../includes/footer.php"; ?>
