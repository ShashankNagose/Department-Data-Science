<?php
// includes/header.php
if (!session_id()) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Department of CSE (Data Science)</title>
    <link rel="stylesheet" href="/ds_department/assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="light-theme">
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="/ds_department/">CSE (Data Science)</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="/ds_department/"><i class="fas fa-home"></i> Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="/ds_department/about.php"><i class="fas fa-info-circle"></i> About</a></li>
                    <li class="nav-item"><a class="nav-link" href="/ds_department/faculty.php"><i class="fas fa-chalkboard-teacher"></i> Faculty</a></li>
                    <li class="nav-item"><a class="nav-link" href="/ds_department/courses.php"><i class="fas fa-book"></i> Courses</a></li>
                    <li class="nav-item"><a class="nav-link" href="/ds_department/achievements.php"><i class="fas fa-trophy"></i> Achievements</a></li>
                    <li class="nav-item"><a class="nav-link" href="/ds_department/events.php"><i class="fas fa-calendar-alt"></i> Events</a></li>
                    <li class="nav-item"><a class="nav-link" href="/ds_department/contact.php"><i class="fas fa-envelope"></i> Contact</a></li>
                </ul>
                <div class="d-flex">
                    <a href="/ds_department/admin/login.php" class="btn btn-outline-primary me-2"><i class="fas fa-sign-in-alt"></i> Admin Login</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="container my-4">