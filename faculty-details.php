<?php
// faculty-details.php
$pageTitle = "Faculty Details";
include 'includes/header.php';
require_once 'includes/db.php';

// Check if faculty ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: faculty.php');
    exit();
}

$facultyId = (int)$_GET['id'];

// Get faculty details
$stmt = $pdo->prepare("SELECT * FROM faculty WHERE id = ?");
$stmt->execute([$facultyId]);
$faculty = $stmt->fetch();

if (!$faculty) {
    header('Location: faculty.php');
    exit();
}

// Get courses taught by this faculty (in a real application, this would come from a separate table)
$courses = [
    ['code' => 'DS301', 'name' => 'Machine Learning Fundamentals', 'semester' => 3],
    ['code' => 'DS402', 'name' => 'Deep Learning', 'semester' => 4],
    ['code' => 'DS505', 'name' => 'Natural Language Processing', 'semester' => 5]
];

// Get publications (sample data)
$publications = [
    ['title' => 'Advanced Techniques in Deep Learning', 'journal' => 'Journal of AI Research', 'year' => 2023],
    ['title' => 'Neural Networks for Image Recognition', 'journal' => 'IEEE Transactions on Pattern Analysis', 'year' => 2022],
    ['title' => 'Reinforcement Learning Applications', 'journal' => 'International Conference on ML', 'year' => 2021]
];
?>

<!-- Page Header -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-3 text-center text-md-start">
                <?php if ($faculty['image'] && $faculty['image'] != 'default.jpg' && file_exists('assets/images/faculty/' . $faculty['image'])): ?>
                    <img src="assets/images/faculty/<?php echo htmlspecialchars($faculty['image']); ?>" 
                         class="img-fluid rounded-circle " 
                         alt="<?php echo htmlspecialchars($faculty['name']); ?>"
                         style="width: 200px; height: 200px; object-fit: cover;">
                <?php else: ?>
                    <img src="https://source.unsplash.com/200x200/?portrait,<?php echo urlencode(explode(' ', $faculty['name'])[0]); ?>" 
                         class="img-fluid rounded-circle " 
                         alt="<?php echo htmlspecialchars($faculty['name']); ?>"
                         style="width: 200px; height: 200px; object-fit: cover;">
                <?php endif; ?>
            </div>
            <div class="col-md-9 mt-4 mt-md-0">
                <h1 class="mb-1"><?php echo htmlspecialchars($faculty['name']); ?></h1>
                <p class="h4 text-primary mb-3"><?php echo htmlspecialchars($faculty['designation']); ?></p>
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <p class="mb-1"><i class="fas fa-envelope me-2 text-muted"></i> 
                            <a href="mailto:<?php echo htmlspecialchars($faculty['email']); ?>" class="text-decoration-none">
                                <?php echo htmlspecialchars($faculty['email']); ?>
                            </a>
                        </p>
                        <p class="mb-1"><i class="fas fa-phone me-2 text-muted"></i> <?php echo htmlspecialchars($faculty['phone']); ?></p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1"><i class="fas fa-graduation-cap me-2 text-muted"></i> <?php echo htmlspecialchars($faculty['qualification']); ?></p>
                        <p class="mb-0"><i class="fas fa-briefcase me-2 text-muted"></i> <?php echo htmlspecialchars($faculty['experience']); ?> Experience</p>
                    </div>
                </div>
                
                <div class="mt-3">
                    <span class="badge bg-primary me-2 mb-2"><?php echo htmlspecialchars($faculty['specialization']); ?></span>
                    <span class="badge bg-secondary me-2 mb-2">Machine Learning</span>
                    <span class="badge bg-success me-2 mb-2">Deep Learning</span>
                    <span class="badge bg-info text-dark me-2 mb-2">AI Research</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Left Sidebar -->
            <div class="col-lg-4 mb-4 mb-lg-0">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Interest & Research</h5>
                    </div>
                </div>

        </div>
    </div>
</section>

<div class="mt-3">
    <a href="faculty.php" class="btn btn-outline-secondary">&larr; Back to Faculty</a>
</div>
                
                