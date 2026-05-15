<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
include "../../includes/db.php";
include "../../includes/header.php";

$message = '';

// Fetch HOD
$stmt = $pdo->query("SELECT * FROM hod LIMIT 1");
$hod = $stmt->fetch();

if (!$hod) {
    header("Location: add.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $designation = $_POST['designation'];
    $qualification = $_POST['qualification'];
    $specialization = $_POST['specialization'];
    $experience = $_POST['experience'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $bio = $_POST['bio'];
    
    // Handle image upload
    $image = $hod['image']; // Keep existing image by default
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = uniqid() . '.' . $ext;
            $upload_path = '../../assets/images/hod/' . $new_filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                // Delete old image if it's not default
                if ($hod['image'] != 'default.jpg' && file_exists('../../assets/images/hod/' . $hod['image'])) {
                    unlink('../../assets/images/hod/' . $hod['image']);
                }
                $image = $new_filename;
            }
        }
    }

    $stmt = $pdo->prepare("UPDATE hod SET name = ?, designation = ?, qualification = ?, specialization = ?, experience = ?, email = ?, phone = ?, bio = ?, image = ? WHERE id = ?");
    if ($stmt->execute([$name, $designation, $qualification, $specialization, $experience, $email, $phone, $bio, $image, $hod['id']])) {
        $message = '<div class="alert alert-success">HOD updated successfully!</div>';
        // Refresh data
        $stmt = $pdo->query("SELECT * FROM hod LIMIT 1");
        $hod = $stmt->fetch();
    } else {
        $message = '<div class="alert alert-danger">Error updating HOD.</div>';
    }
}
?>

<div class="d-flex justify-content-between align-items-center my-4">
    <h2 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Head of Department</h2>
    <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i>Back</a>
</div>

<?php echo $message; ?>

<div class="card shadow">
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label">Name *</label>
                    <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($hod['name']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="designation" class="form-label">Designation *</label>
                    <input type="text" class="form-control" id="designation" name="designation" value="<?php echo htmlspecialchars($hod['designation']); ?>" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="qualification" class="form-label">Qualification *</label>
                    <input type="text" class="form-control" id="qualification" name="qualification" value="<?php echo htmlspecialchars($hod['qualification']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="specialization" class="form-label">Specialization *</label>
                    <input type="text" class="form-control" id="specialization" name="specialization" value="<?php echo htmlspecialchars($hod['specialization']); ?>" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="experience" class="form-label">Experience *</label>
                    <input type="text" class="form-control" id="experience" name="experience" value="<?php echo htmlspecialchars($hod['experience']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email *</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($hod['email']); ?>" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="phone" class="form-label">Phone *</label>
                    <input type="text" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($hod['phone']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="image" class="form-label">Profile Image</label>
                    <input type="file" class="form-control" id="image" name="image" accept="image/*">
                    <div class="form-text">Leave empty to keep current image. Supported formats: JPG, PNG, GIF</div>
                    <?php if ($hod['image'] && $hod['image'] != 'default.jpg'): ?>
                        <div class="mt-2">
                            <img src="../../assets/images/hod/<?php echo htmlspecialchars($hod['image']); ?>" alt="Current image" style="max-width: 100px; max-height: 100px;">
                            <small class="text-muted d-block">Current image</small>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="mb-3">
                <label for="bio" class="form-label">Bio</label>
                <textarea class="form-control" id="bio" name="bio" rows="4"><?php echo htmlspecialchars($hod['bio']); ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Update HOD</button>
        </form>
    </div>
</div>

<?php include "../../includes/footer.php"; ?>
