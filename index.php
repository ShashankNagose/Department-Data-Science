<?php
// index.php
$pageTitle = "Home";
include 'includes/header.php';
require_once 'includes/db.php';

// Fetch latest events
$eventsStmt = $pdo->query("SELECT * FROM events ORDER BY event_date DESC LIMIT 3");
$events = $eventsStmt->fetchAll();

// Fetch latest achievements
$achievementsStmt = $pdo->query("SELECT * FROM achievements ORDER BY achievement_date DESC LIMIT 3");
$achievements = $achievementsStmt->fetchAll();

// Fetch slides for carousel (if table exists)
try {
    $slidesStmt = $pdo->query("SELECT * FROM slideshow_images ORDER BY display_order ASC, id ASC");
    $slides = $slidesStmt->fetchAll();
} catch (Exception $e) {
    $slides = [];
}
?>

<!-- Hero Section -->
<section class="hero text-center mb-5">
    <div class="container">
        <h2 class="display-4 fw-bold mb-4 glow-text">Welcome to Department of CSE (Data Science)</h>
        <p class="lead mb-4">Empowering the next generation of data scientists with cutting-edge education and research</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="courses.php" class="btn btn-outline-primary btn-lg px-4">Explore Courses</a>
            <a href="contact.php" class="btn btn-outline-primary btn-lg px-4">Contact Us</a>
        </div>
    </div>
</section>



<!-- About Section -->
<section class="mb-5 animate-fade-in">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
               <h2 class="mb-4 glow-text">About Our Department</h2>
                <p class="lead"
                <p>Computing science, applied mathematics, computational statistics, management, and analytics come together to form the specialised multidisciplinary field known as data science.
The Data Science Engineers play a crucial role in the organisation, working together with Data Scientists and Data Analysts to assist businesses solve complicated challenges and make decisions with a strong business sense.</p>
                <p>The program's goal is to focus on fundamental topics in data science, such as analytics, visualisation, modelling, knowledge representation, the internet of things, machine learning, and decision-making, with a strong emphasis on getting hands-on experience through practicals, real-world case studies, and exposure to the data science industry.</p>
                <a href="about.php" class="btn btn-primary mt-3">Learn More</a>
            </div>
            <div class="col-lg-6">
                <?php if (!empty($slides)): ?>
    <section class="mb-4">
        <div id="homepageCarousel" class="carousel slide homepage-carousel" data-bs-ride="carousel" data-bs-interval="2000" data-bs-pause="false">
            <div class="carousel-inner">
                <?php foreach ($slides as $i => $slide): ?>
                    <div class="carousel-item <?php echo $i === 0 ? 'active' : ''; ?>">
                        <img src="assets/images/slideshow/<?php echo htmlspecialchars($slide['filename']); ?>" class="d-block w-100" style="max-height:500px; object-fit:contain;" alt="<?php echo htmlspecialchars($slide['caption'] ?? 'Slide'); ?>">
                        <?php if (!empty($slide['caption']) || !empty($slide['link'])): ?>
                        <div class="carousel-caption d-none d-md-block text-start">
                            <?php if (!empty($slide['caption'])): ?><h5><?php echo htmlspecialchars($slide['caption']); ?></h5><?php endif; ?>
                            <?php if (!empty($slide['link'])): ?><p><a href="<?php echo htmlspecialchars($slide['link']); ?>" target="_blank" class="btn btn-primary">Learn More</a></p><?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Upcoming Events -->
<section class="mb-5 animate-fade-in">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Upcoming Events</h2>
            <a href="events.php" class="btn btn-outline-primary">View All Events</a>
        </div>
        <div class="row g-4">
            <?php if (count($events) > 0): ?>
                <?php foreach ($events as $event): ?>
                    <div class="col-md-4">
                        <div class="card h-100 hover-glow">
                            <?php if ($event['image']): ?>
                                <img src="/ds_department/assets/images/events/<?php echo htmlspecialchars($event['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($event['title']); ?>" style="height: 200px; object-fit: cover;">
                            <?php else: ?>
                                <img src="[https://source.unsplash.com/400x200/?event,<?php](https://source.unsplash.com/400x200/?event,<?php) echo urlencode($event['event_type']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($event['title']); ?>">
                            <?php endif; ?>
                            <div class="card-body">
                                <span class="badge bg-primary mb-2"><?php echo htmlspecialchars($event['event_type']); ?></span>
                                <h5 class="card-title"><?php echo htmlspecialchars($event['title']); ?></h5>
                                <p class="text-muted"><i class="far fa-calendar-alt me-2"></i> <?php echo date('F j, Y', strtotime($event['event_date'])); ?></p>
                                <p class="card-text"><?php echo substr(htmlspecialchars($event['description']), 0, 100); ?>...</p>
                                <a href="event-details.php?id=<?php echo $event['id']; ?>" class="btn btn-sm btn-outline-primary">Read More</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info">No upcoming events at the moment. Please check back later.</div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Student Achievements -->
<section class="mb-5 animate-fade-in">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Student Achievements</h2>
            <a href="achievements.php" class="btn btn-outline-primary">View All Achievements</a>
        </div>
        <div class="row g-4">
            <?php if (count($achievements) > 0): ?>
                <?php foreach ($achievements as $achievement): ?>
                    <div class="col-md-4">
                        <div class="card h-100 hover-glow">
                            <?php if ($achievement['image']): ?>
                                <img src="/ds_department/assets/images/achievements/<?php echo htmlspecialchars($achievement['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($achievement['title']); ?>" style="height: 200px; object-fit: cover;">
                            <?php else: ?>
                                <img src="[https://source.unsplash.com/400x200/?achievement,award,trophy](https://source.unsplash.com/400x200/?achievement,award,trophy)" class="card-img-top" alt="<?php echo htmlspecialchars($achievement['title']); ?>">
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($achievement['title']); ?></h5>
                                <p class="text-muted"><i class="fas fa-user-graduate me-2"></i> <?php echo htmlspecialchars($achievement['student_name']); ?></p>
                                <p class="card-text"><?php echo substr(htmlspecialchars($achievement['description']), 0, 100); ?>...</p>
                                <a href="achievement-details.php?id=<?php echo $achievement['id']; ?>" class="btn btn-sm btn-outline-primary">Read More</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info">No achievements to display at the moment.</div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="py-5 bg-light mb-5 animate-fade-in">
    <div class="container">
        <h2 class="text-center mb-5">What Our Students Say</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body text-center p-4">
                        <img src="[https://randomuser.me/api/portraits/women/32.jpg](https://randomuser.me/api/portraits/women/32.jpg)" class="rounded-circle mb-3" width="80" height="80" alt="Student">
                        <p class="card-text mb-4">"The Data Science program provided me with the perfect blend of theoretical knowledge and practical skills. The faculty is extremely supportive and the industry-relevant curriculum helped me secure my dream job."</p>
                        <h5 class="card-title mb-1">Priya Sharma</h5>
                        <p class="text-muted">Batch of 2023</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body text-center p-4">
                        <img src="[https://randomuser.me/api/portraits/men/45.jpg](https://randomuser.me/api/portraits/men/45.jpg)" class="rounded-circle mb-3" width="80" height="80" alt="Student">
                        <p class="card-text mb-4">"The hands-on projects and industry collaborations gave me the confidence to work on real-world data science problems. The department's focus on research and innovation is truly commendable."</p>
                        <h5 class="card-title mb-1">Rahul Verma</h5>
                        <p class="text-muted">Batch of 2022</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Features Section -->
<section class="py-5 bg-light mb-5 animate-fade-in">
    <div class="container">
        <div class="text-center mb-5">
            <h2>Why Choose Our Program?</h2>
            <p class="lead">We offer a comprehensive curriculum with hands-on learning experiences</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 hover-glow">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon bg-primary bg-gradient text-white rounded-3 mb-3 p-3 d-inline-block">
                            <i class="fas fa-laptop-code fa-2x"></i>
                        </div>
                        <h3 class="h4">Industry-Ready Skills</h3>
                        <p class="mb-0">Learn the latest tools and technologies used in the data science industry including Python, R, TensorFlow, and more.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 hover-glow">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon bg-success bg-gradient text-white rounded-3 mb-3 p-3 d-inline-block">
                            <i class="fas fa-graduation-cap fa-2x"></i>
                        </div>
                        <h3 class="h4">Expert Faculty</h3>
                        <p class="mb-0">Learn from experienced faculty members with expertise in machine learning, deep learning, and data analytics.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 hover-glow">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon bg-warning bg-gradient text-dark rounded-3 mb-3 p-3 d-inline-block">
                            <i class="fas fa-briefcase fa-2x"></i>
                        </div>
                        <h3 class="h4">Career Opportunities</h3>
                        <p class="mb-0">Strong industry connections and placement support to help you launch your career in top companies.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
            