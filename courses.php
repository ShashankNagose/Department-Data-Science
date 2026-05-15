<?php
include "includes/db.php";
include "includes/header.php";
?>

<main class="container my-5">
    <div class="hero p-4 text-center mb-4 rounded">
        <h1 class="mb-0">Courses</h1>
    </div>

    <div class="row">
        <?php
        // fetch distinct semesters from course_schemes
        $stmt = $pdo->query("SELECT DISTINCT semester FROM course_schemes ORDER BY semester ASC");
        $semesters = $stmt->fetchAll(PDO::FETCH_COLUMN);

        if (!$semesters) : ?>
            <div class="col-12">
                <div class="card shadow text-center py-5">
                    <div class="card-body">
                        <h5 class="text-muted">No semester schemes found</h5>
                    </div>
                </div>
            </div>
        <?php else:
            foreach ($semesters as $sem) :
                // fetch schemes for this semester
                $s = $pdo->prepare("SELECT * FROM course_schemes WHERE semester = ? ORDER BY id ASC");
                $s->execute([$sem]);
                $schemes = $s->fetchAll();
        ?>
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card course-card shadow animate-fade-in h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Semester <?php echo htmlspecialchars($sem); ?></h5>
                </div>
                <div class="card-body d-flex flex-column">
                    <div class="mb-3">
                        <?php foreach ($schemes as $sc): ?>
                            <a href="<?php echo htmlspecialchars($sc['url']); ?>" target="_blank" class="d-block mb-2 text-decoration-none scheme-link">
                                <i class="fas fa-file-alt me-2"></i><?php echo htmlspecialchars($sc['name']); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; endif; ?>
    </div>

</main>

<?php include "includes/footer.php"; ?>
