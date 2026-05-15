<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
include "../../includes/db.php";
include "../../includes/header.php";

// Ensure course_schemes table exists (safe to run repeatedly)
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
    // ignore; admin will see errors if DB is not writable
}

// Handle POST: add one or more schemes for a semester
if (isset($_POST['add'])) {
    $semester = (int) $_POST['semester'];
    $names = $_POST['name'] ?? [];
    $urls = $_POST['url'] ?? [];

    // server-side require at least one non-empty scheme
    $validCount = 0;
    for ($i = 0; $i < count($names); $i++) {
        $n = trim($names[$i]);
        $u = trim($urls[$i]);
        if ($n !== '' && $u !== '') {
            $validCount++;
        }
    }

    if ($validCount === 0) {
        $error = 'Please provide at least one scheme name and its URL.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO course_schemes (semester, name, url) VALUES (?, ?, ?)");
        for ($i = 0; $i < count($names); $i++) {
            $n = trim($names[$i]);
            $u = trim($urls[$i]);
            if ($n !== '' && $u !== '') {
                $stmt->execute([$semester, $n, $u]);
            }
        }

        header("Location: index.php");
        exit();
    }
}
?>

<main class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Add Semester Schemes</h4>
                </div>
                <div class="card-body">
                    <form method="post" id="schemesForm">
                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>
                        <div class="mb-3">
                            <label for="semester" class="form-label"><i class="fas fa-calendar-week me-1"></i>Semester</label>
                            <input type="number" class="form-control" id="semester" name="semester" placeholder="Enter semester number" min="1" required>
                        </div>

                        <div id="schemesContainer">
                            <div class="scheme-row d-flex gap-2 mb-2">
                                <input type="text" name="name[]" class="form-control" placeholder="Scheme name (e.g., Autonomous Scheme)" required>
                                <input type="url" name="url[]" class="form-control" placeholder="https://example.com/scheme.pdf" required>
                                <button type="button" class="btn btn-danger btn-remove">&times;</button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <button type="button" id="addRow" class="btn btn-outline-primary">Add another scheme</button>
                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="index.php" class="btn btn-secondary me-2">Back</a>
                            <button type="submit" name="add" class="btn btn-primary">Save Schemes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include "../../includes/footer.php"; ?>

<script>
document.addEventListener('click', function(e){
    if (e.target && e.target.classList.contains('btn-remove')) {
        const container = document.getElementById('schemesContainer');
        const rows = container.querySelectorAll('.scheme-row');
        if (rows.length <= 1) {
            // prevent removing the last remaining row
            return;
        }
        const row = e.target.closest('.scheme-row');
        if (row) row.remove();
    }
});
document.getElementById('addRow').addEventListener('click', function(){
    const container = document.getElementById('schemesContainer');
    const div = document.createElement('div');
    div.className = 'scheme-row d-flex gap-2 mb-2';
    // dynamically added rows are optional (not required) so admin can add but not be forced to fill every one
    div.innerHTML = '<input type="text" name="name[]" class="form-control" placeholder="Scheme name">\n                        <input type="url" name="url[]" class="form-control" placeholder="https://example.com">\n                        <button type="button" class="btn btn-danger btn-remove">&times;</button>';
    container.appendChild(div);
});
</script>
