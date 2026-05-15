<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
include "../../includes/db.php";
include "../../includes/header.php";

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM events WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: index.php");
    exit();
}

// Fetch events
$stmt = $pdo->query("SELECT * FROM events ORDER BY id DESC");
$events = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center my-4">
    <h2 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Manage Events</h2>
    <a href="add.php" class="btn btn-info"><i class="fas fa-plus me-1"></i>Add New Event</a>
</div>

<div class="card shadow">
    <div class="card-body">
        <?php if (count($events) > 0): ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th><i class="fas fa-hashtag me-1"></i>ID</th>
                        <th><i class="fas fa-heading me-1"></i>Title</th>
                        <th><i class="fas fa-calendar-alt me-1"></i>Event Date</th>
                        <th><i class="fas fa-map-marker-alt me-1"></i>Location</th>
                        <th><i class="fas fa-cogs me-1"></i>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($events as $e): ?>
                    <tr>
                        <td><?php echo $e['id']; ?></td>
                        <td><?php echo htmlspecialchars($e['title']); ?></td>
                        <td><?php echo date('M d, Y H:i', strtotime($e['event_date'])); ?></td>
                        <td><?php echo htmlspecialchars($e['location']); ?></td>
                        <td>
                            <a href="edit.php?id=<?php echo $e['id']; ?>" class="btn btn-sm btn-warning me-1"><i class="fas fa-edit"></i> Edit</a>
                            <a href="?delete=<?php echo $e['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this event?')"><i class="fas fa-trash"></i> Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-calendar-alt fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">No events found</h5>
            <p class="text-muted">Start by adding your first event.</p>
            <a href="add.php" class="btn btn-info"><i class="fas fa-plus me-1"></i>Add Event</a>
        </div>
        <?php endif; ?>
    </div>
</div>

<div class="mt-3">
    <a href="../dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i>Back to Dashboard</a>
</div>

<?php include "../../includes/footer.php"; ?>
