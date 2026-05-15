<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
include "../../includes/db.php";
include "../../includes/header.php";

// Fetch HOD
$stmt = $pdo->query("SELECT * FROM hod LIMIT 1");
$hod = $stmt->fetch();
?>

<div class="d-flex justify-content-between align-items-center my-4">
    <h2 class="mb-0"><i class="fas fa-user-tie me-2"></i>Manage Head of Department</h2>
    <?php if (!$hod): ?>
        <a href="add.php" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Add HOD</a>
    <?php else: ?>
        <a href="edit.php" class="btn btn-primary"><i class="fas fa-edit me-1"></i>Edit HOD</a>
    <?php endif; ?>
</div>

<div class="card shadow">
    <div class="card-body">
        <?php if ($hod): ?>
            <div class="row">
                <div class="col-md-4 text-center d-flex align-items-center justify-content-center">
                    <?php
                    // Prefer uploaded image if present, otherwise fallback to Unsplash
                    $uploadedPath = '../../assets/images/hod/' . ($hod['image'] ?? '');
                    if (!empty($hod['image']) && $hod['image'] != 'default.jpg' && file_exists($uploadedPath)) {
                        $imgSrc = $uploadedPath;
                    } else {
                        $imgSrc = 'https://source.unsplash.com/200x200/?portrait,' . urlencode(explode(' ', $hod['name'])[0]);
                    }
                    ?>
                    <img src="<?php echo htmlspecialchars($imgSrc); ?>" class="img-fluid rounded-circle mb-3" alt="<?php echo htmlspecialchars($hod['name']); ?>" style="width: 150px; height: 150px; object-fit: cover;">
                </div>
                <div class="col-md-8">
                    <h4><?php echo htmlspecialchars($hod['name']); ?></h4>
                    <p class="text-muted"><?php echo htmlspecialchars($hod['designation']); ?></p>
                    <p><strong>Qualification:</strong> <?php echo htmlspecialchars($hod['qualification']); ?></p>
                    <p><strong>Specialization:</strong> <?php echo htmlspecialchars($hod['specialization']); ?></p>
                    <p><strong>Experience:</strong> <?php echo htmlspecialchars($hod['experience']); ?></p>
                    <p><strong>Email:</strong> <a href="mailto:<?php echo htmlspecialchars($hod['email']); ?>"><?php echo htmlspecialchars($hod['email']); ?></a></p>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($hod['phone']); ?></p>
                    <?php if ($hod['bio']): ?>
                        <p><strong>Bio:</strong> <?php echo htmlspecialchars($hod['bio']); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-user-tie fa-4x text-muted mb-3"></i>
                <h4>No Head of Department Added</h4>
                <p class="text-muted">Click the button above to add the Head of Department.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="mt-3">
    <a href="../dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i>Back to Dashboard</a>
</div>

<?php include "../../includes/footer.php"; ?>