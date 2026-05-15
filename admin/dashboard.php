<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include "../includes/db.php";
include "../includes/header.php";
?>

<div class="text-center my-5">
    <h1 class="display-4"><i class="fas fa-tachometer-alt me-2"></i>Admin Dashboard</h1>
    <p class="lead">Welcome, <strong><?php echo htmlspecialchars($_SESSION['admin']); ?></strong>! Manage your website content here.</p>
</div>

<div class="row g-4">
    <div class="col-md-6 col-lg-3">
        <div class="card shadow h-100">
            <div class="card-body text-center">
                <i class="fas fa-user-tie fa-3x text-primary mb-3"></i>
                <h5 class="card-title">Head of Department</h5>
                <p class="card-text">Manage the Head of Department details.</p>
                <a href="hod/index.php" class="btn btn-primary"><i class="fas fa-user me-1"></i>Manage HOD</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card shadow h-100">
            <div class="card-body text-center">
                <i class="fas fa-chalkboard-teacher fa-3x text-success mb-3"></i>
                <h5 class="card-title">Faculty</h5>
                <p class="card-text">Manage faculty members and their details.</p>
                <a href="faculty/index.php" class="btn btn-success"><i class="fas fa-users me-1"></i>Manage Faculty</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card shadow h-100">
            <div class="card-body text-center">
                <i class="fas fa-book fa-3x text-success mb-3"></i>
                <h5 class="card-title">Courses</h5>
                <p class="card-text">Add and edit course information.</p>
                <a href="courses/index.php" class="btn btn-success"><i class="fas fa-graduation-cap me-1"></i>Manage Courses</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card shadow h-100">
            <div class="card-body text-center">
                <i class="fas fa-images fa-3x text-primary mb-3"></i>
                <h5 class="card-title">Slideshow</h5>
                <p class="card-text">Manage homepage slideshow images and captions.</p>
                <a href="slideshow/index.php" class="btn btn-primary"><i class="fas fa-images me-1"></i>Manage Slideshow</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card shadow h-100">
            <div class="card-body text-center">
                <i class="fas fa-trophy fa-3x text-warning mb-3"></i>
                <h5 class="card-title">Achievements</h5>
                <p class="card-text">Showcase student achievements.</p>
                <a href="achievements/index.php" class="btn btn-warning"><i class="fas fa-medal me-1"></i>Manage Achievements</a>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-key me-2"></i>Account Settings</h5>
            </div>
            <div class="card-body">
                <p>Change your admin password for security.</p>
                <a href="change_password.php" class="btn btn-outline-secondary"><i class="fas fa-lock me-1"></i>Change Password</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-sign-out-alt me-2"></i>Logout</h5>
            </div>
            <div class="card-body">
                <p>Securely logout from the admin panel.</p>
                <a href="logout.php" class="btn btn-outline-danger"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
            </div>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
