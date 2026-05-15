<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
include "../../includes/db.php";
include "../../includes/header.php";

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
$stmt->execute([$id]);
$event = $stmt->fetch();

if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $event_date = $_POST['event_date'];
    $location = $_POST['location'];
    $image = $_POST['image'];

    $stmt = $pdo->prepare("UPDATE events SET title=?, description=?, event_date=?, location=?, image=? WHERE id=?");
    $stmt->execute([$title, $description, $event_date, $location, $image, $id]);
    header("Location: index.php");
    exit();
}
?>

<main class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Event</h4>
                </div>
                <div class="card-body">
                    <form method="post">
                        <div class="mb-3">
                            <label for="title" class="form-label"><i class="fas fa-heading me-1"></i>Title</label>
                            <input type="text" class="form-control form-control-lg" id="title" name="title" value="<?php echo htmlspecialchars($event['title']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label"><i class="fas fa-align-left me-1"></i>Description</label>
                            <textarea class="form-control" id="description" name="description" rows="4" required><?php echo htmlspecialchars($event['description']); ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="event_date" class="form-label"><i class="fas fa-calendar-alt me-1"></i>Event Date & Time</label>
                            <input type="datetime-local" class="form-control" id="event_date" name="event_date" value="<?php echo date('Y-m-d\TH:i', strtotime($event['event_date'])); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="location" class="form-label"><i class="fas fa-map-marker-alt me-1"></i>Location</label>
                            <input type="text" class="form-control" id="location" name="location" value="<?php echo htmlspecialchars($event['location']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label"><i class="fas fa-image me-1"></i>Image URL</label>
                            <input type="url" class="form-control" id="image" name="image" value="<?php echo htmlspecialchars($event['image']); ?>">
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="submit" name="update" class="btn btn-success btn-lg me-md-2"><i class="fas fa-save me-1"></i>Update Event</button>
                            <a href="index.php" class="btn btn-secondary btn-lg"><i class="fas fa-arrow-left me-1"></i>Back to List</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include "../../includes/footer.php"; ?>
