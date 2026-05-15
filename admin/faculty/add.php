<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
include "../../includes/db.php";
include "../../includes/header.php";

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $designation = $_POST['designation'];
    $qualification = $_POST['qualification'];
    $specialization = $_POST['specialization'];
    $experience = $_POST['experience'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    
    // Handle image upload
    $image = 'default.jpg'; // Default image
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = uniqid() . '.' . $ext;
            $upload_path = '../../assets/images/faculty/' . $new_filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $image = $new_filename;
            }
        }
    }

    $stmt = $pdo->prepare("INSERT INTO faculty (name, designation, qualification, specialization, experience, email, phone, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $designation, $qualification, $specialization, $experience, $email, $phone, $image]);
    header("Location: index.php");
    exit();
}
?>

<main class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Add New Faculty Member</h4>
                </div>
                <div class="card-body">
                    <form method="post" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label"><i class="fas fa-user me-1"></i>Name</label>
                                <input type="text" class="form-control form-control-lg" id="name" name="name" placeholder="Enter full name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="designation" class="form-label"><i class="fas fa-briefcase me-1"></i>Designation</label>
                                <input type="text" class="form-control" id="designation" name="designation" placeholder="e.g., Professor, Assistant Professor" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="qualification" class="form-label"><i class="fas fa-graduation-cap me-1"></i>Qualification</label>
                                <input type="text" class="form-control" id="qualification" name="qualification" placeholder="e.g., Ph.D. in Computer Science" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="specialization" class="form-label"><i class="fas fa-cogs me-1"></i>Specialization</label>
                                <input type="text" class="form-control" id="specialization" name="specialization" placeholder="e.g., Data Science, Machine Learning" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="experience" class="form-label"><i class="fas fa-clock me-1"></i>Experience</label>
                                <input type="text" class="form-control" id="experience" name="experience" placeholder="e.g., 10 years" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label"><i class="fas fa-envelope me-1"></i>Email</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="faculty@university.edu" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label"><i class="fas fa-phone me-1"></i>Phone</label>
                                <input type="tel" class="form-control" id="phone" name="phone" placeholder="+91 1234567890" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="image" class="form-label"><i class="fas fa-image me-1"></i>Profile Image</label>
                                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                <div class="form-text">Optional. Supported formats: JPG, PNG, GIF</div>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="submit" name="add" class="btn btn-primary btn-lg me-md-2"><i class="fas fa-save me-1"></i>Add Faculty</button>
                            <a href="index.php" class="btn btn-secondary btn-lg"><i class="fas fa-arrow-left me-1"></i>Back to List</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include "../../includes/footer.php"; ?>
