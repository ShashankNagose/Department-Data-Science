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
    $event_date = $_POST['event_date'];
    $location = $_POST['location'];
    $image = $_POST['image'];

    $stmt = $pdo->prepare("INSERT INTO events (title, description, event_date, location, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$title, $description, $event_date, $location, $image]);
    header("Location: index.php");
    exit();
}
?>

<main class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Add New Event</h4>
                </div>
                <div class="card-body">
                    <form method="post">
                        <div class="mb-3">
                            <label for="title" class="form-label"><i class="fas fa-heading me-1"></i>Title</label>
                            <input type="text" class="form-control form-control-lg" id="title" name="title" placeholder="Enter event title" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label"><i class="fas fa-align-left me-1"></i>Description</label>
                            <textarea class="form-control" id="description" name="description" rows="4" placeholder="Describe the event" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="event_date" class="form-label"><i class="fas fa-calendar-alt me-1"></i>Event Date & Time</label>
                            <input type="datetime-local" class="form-control" id="event_date" name="event_date" required>
                        </div>
                        <div class="mb-3">
                            <label for="location" class="form-label"><i class="fas fa-map-marker-alt me-1"></i>Location</label>
                            <input type="text" class="form-control" id="location" name="location" placeholder="Enter event location" required>
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label"><i class="fas fa-image me-1"></i>Image URL</label>
                            <input type="url" class="form-control" id="image" name="image" placeholder="https://example.com/image.jpg">
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="submit" name="add" class="btn btn-primary btn-lg me-md-2"><i class="fas fa-save me-1"></i>Add Event</button>
                            <a href="index.php" class="btn btn-secondary btn-lg"><i class="fas fa-arrow-left me-1"></i>Back to List</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include "../../includes/footer.php"; ?>
