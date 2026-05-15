<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
include "../../includes/db.php";
include "../../includes/header.php";

if (isset($_POST['add'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $student_name = $_POST['student_name'];
    $achievement_date = $_POST['achievement_date'];
    $image = $_POST['image'];

    $stmt = $pdo->prepare("INSERT INTO achievements (title, description, student_name, achievement_date, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$title, $description, $student_name, $achievement_date, $image]);
    header("Location: index.php");
    exit();
}
?>

<div class="row justify-content-center my-5">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Add New Achievement</h4>
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="mb-3">
                        <label for="title" class="form-label"><i class="fas fa-heading me-1"></i>Title</label>
                        <input type="text" class="form-control form-control-lg" id="title" name="title" placeholder="Enter achievement title" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label"><i class="fas fa-align-left me-1"></i>Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4" placeholder="Describe the achievement" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="student_name" class="form-label"><i class="fas fa-user-graduate me-1"></i>Student Name</label>
                        <input type="text" class="form-control" id="student_name" name="student_name" placeholder="Enter student name" required>
                    </div>
                    <div class="mb-3">
                        <label for="achievement_date" class="form-label"><i class="fas fa-calendar-alt me-1"></i>Achievement Date</label>
                        <input type="date" class="form-control" id="achievement_date" name="achievement_date" required>
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label"><i class="fas fa-image me-1"></i>Image URL</label>
                        <input type="url" class="form-control" id="image" name="image" placeholder="https://example.com/image.jpg">
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="submit" name="add" class="btn btn-primary btn-lg me-md-2"><i class="fas fa-save me-1"></i>Add Achievement</button>
                        <a href="index.php" class="btn btn-secondary btn-lg"><i class="fas fa-arrow-left me-1"></i>Back to List</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include "../../includes/footer.php"; ?>
