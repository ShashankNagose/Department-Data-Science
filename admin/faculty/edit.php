<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
include "../../includes/db.php";
include "../../includes/header.php";

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM faculty WHERE id = ?");
$stmt->execute([$id]);
$faculty = $stmt->fetch();

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $designation = $_POST['designation'];
    $qualification = $_POST['qualification'];
    $specialization = $_POST['specialization'];
    $experience = $_POST['experience'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    
    // Handle image upload
    $image = $faculty['image']; // Keep existing image by default
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = uniqid() . '.' . $ext;
            $upload_path = '../../assets/images/faculty/' . $new_filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                // Delete old image if it's not default
                if ($faculty['image'] != 'default.jpg' && file_exists('../../assets/images/faculty/' . $faculty['image'])) {
                    unlink('../../assets/images/faculty/' . $faculty['image']);
                }
                $image = $new_filename;
            }
        }
    }

    try {
        // Use transaction to guard against accidental mass updates
        $pdo->beginTransaction();
        $stmt = $pdo->prepare("UPDATE faculty SET name=?, designation=?, qualification=?, specialization=?, experience=?, email=?, phone=?, image=? WHERE id=?");
        $stmt->execute([$name, $designation, $qualification, $specialization, $experience, $email, $phone, $image, $id]);

        $affected = $stmt->rowCount();
        if ($affected === 1) {
            $pdo->commit();
            header("Location: index.php");
            exit();
        } else {
            // Unexpected number of affected rows; rollback and show error
            $pdo->rollBack();
            $error = "Update failed: unexpected affected rows ({$affected}). No changes were made.";
        }
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $error = "An error occurred while updating: " . $e->getMessage();
    }
}
?>

<main class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Faculty Member</h4>
                </div>
                <div class="card-body">
                    <?php if (!empty($error ?? null)): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    <form method="post" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label"><i class="fas fa-user me-1"></i>Name</label>
                                <input type="text" class="form-control form-control-lg" id="name" name="name" value="<?php echo htmlspecialchars($faculty['name']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="designation" class="form-label"><i class="fas fa-briefcase me-1"></i>Designation</label>
                                <input type="text" class="form-control" id="designation" name="designation" value="<?php echo htmlspecialchars($faculty['designation']); ?>" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="qualification" class="form-label"><i class="fas fa-graduation-cap me-1"></i>Qualification</label>
                                <input type="text" class="form-control" id="qualification" name="qualification" value="<?php echo htmlspecialchars($faculty['qualification']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="specialization" class="form-label"><i class="fas fa-cogs me-1"></i>Specialization</label>
                                <input type="text" class="form-control" id="specialization" name="specialization" value="<?php echo htmlspecialchars($faculty['specialization']); ?>" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="experience" class="form-label"><i class="fas fa-clock me-1"></i>Experience</label>
                                <input type="text" class="form-control" id="experience" name="experience" value="<?php echo htmlspecialchars($faculty['experience']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label"><i class="fas fa-envelope me-1"></i>Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($faculty['email']); ?>" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label"><i class="fas fa-phone me-1"></i>Phone</label>
                                <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($faculty['phone']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="image" class="form-label"><i class="fas fa-image me-1"></i>Profile Image</label>
                                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                <div class="form-text">Leave empty to keep current image. Supported formats: JPG, PNG, GIF</div>
                                <?php if ($faculty['image'] && $faculty['image'] != 'default.jpg'): ?>
                                    <div class="mt-2">
                                        <img src="../../assets/images/faculty/<?php echo htmlspecialchars($faculty['image']); ?>" alt="Current image" style="max-width: 100px; max-height: 100px;">
                                        <small class="text-muted d-block">Current image</small>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="submit" name="update" class="btn btn-success btn-lg me-md-2"><i class="fas fa-save me-1"></i>Update Faculty</button>
                            <a href="index.php" class="btn btn-secondary btn-lg"><i class="fas fa-arrow-left me-1"></i>Back to List</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include "../../includes/footer.php"; ?>
