<?php
// faculty.php
$pageTitle = "Our Faculty";
include 'includes/header.php';
require_once 'includes/db.php';

// Get HOD
$hodStmt = $pdo->query("SELECT * FROM hod LIMIT 1");
$hod = $hodStmt->fetch();

// Get all faculty members
$facultyStmt = $pdo->query("SELECT * FROM faculty ORDER BY name");
$faculty = $facultyStmt->fetchAll();
?>

<!-- Head of Department -->
<?php if ($hod): ?>
<section class="py-5 hero">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Head of Department</h2>
            <p class="lead">Meet our esteemed Head of Department</p>
        </div>
        <div class="row align-items-center">
            <div class="col-lg-4 text-center mb-4 mb-lg-0 ">
                <?php if ($hod['image'] && $hod['image'] != 'default.jpg' && file_exists('assets/images/hod/' . $hod['image'])): ?>
                    <img src="assets/images/hod/<?php echo htmlspecialchars($hod['image']); ?>" class="img-fluid rounded-circle shadow-lg" alt="<?php echo htmlspecialchars($hod['name']); ?>" style="width: 300px; height: 300px; object-fit: cover; border: 5px solid rgba(0,123,255,0.3);">
                <?php else: ?>
                    <img src="https://source.unsplash.com/300x300/?portrait,<?php echo urlencode(explode(' ', $hod['name'])[0]); ?>" class="img-fluid rounded-circle shadow-lg" alt="<?php echo htmlspecialchars($hod['name']); ?>" style="width: 250px; height: 250px; object-fit: cover; border: 5px solid rgba(0,123,255,0.3);">
                <?php endif; ?>
            </div>
            <div class="col-lg-8">
                <h3 class="mb-3"><?php echo htmlspecialchars($hod['name']); ?></h3>
                <p class="text-primary fw-bold mb-3"><?php echo htmlspecialchars($hod['designation']); ?></p>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><i class="fas fa-graduation-cap me-2"></i><strong>Qualification:</strong> <?php echo htmlspecialchars($hod['qualification']); ?></p>
                        <p><i class="fas fa-tags me-2"></i><strong>Specialization:</strong> <?php echo htmlspecialchars($hod['specialization']); ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><i class="fas fa-briefcase me-2"></i><strong>Experience:</strong> <?php echo htmlspecialchars($hod['experience']); ?></p>
                        <p><i class="fas fa-envelope me-2"></i><strong>Email:</strong> <a href="mailto:<?php echo htmlspecialchars($hod['email']); ?>" class="text-primary"><?php echo htmlspecialchars($hod['email']); ?></a></p>
                    </div>
                </div>
                <?php if ($hod['bio']): ?>
                    <p class="mb-4"><?php echo htmlspecialchars($hod['bio']); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Page Header -->
<section class="py-2 bg-light mb-5">
    <div class="container text-center">
        <h1 class="display-8 fw-bold">Teaching Staff</h1>
    </div>
</section>

<!-- Faculty Grid -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4">
            <?php if (count($faculty) > 0): ?>
                <?php foreach ($faculty as $member): ?>
                    <div class="col-md-6 col-lg-6 animate-fade-in">
                        <div class="card h-100 border-0 shadow-sm hover-glow">
                            <div class="row g-0">
                                <div class="col-md-4 d-flex align-items-center justify-content-start p-3">
                                    <?php if ($member['image'] && $member['image'] != 'default.jpg' && file_exists('assets/images/faculty/' . $member['image'])): ?>
                                        <div class="faculty-avatar">
                                            <img src="assets/images/faculty/<?php echo htmlspecialchars($member['image']); ?>" class="img-fluid rounded-circle shadow-lg" style="width: 150px; height: 150px; object-fit: cover;" alt="<?php echo htmlspecialchars($member['name']); ?>">
                                        </div>
                                    <?php else: ?>
                                        <div class="faculty-avatar">
                                            <img src="https://source.unsplash.com/300x300/?portrait,<?php echo urlencode(explode(' ', $member['name'])[0]); ?>" class="img-fluid rounded-circle shadow-lg" alt="<?php echo htmlspecialchars($member['name']); ?>">
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body">
                                        <h5 class="card-title mb-1"><?php echo htmlspecialchars($member['name']); ?></h5>
                                        <p class="text-muted small mb-2"><?php echo htmlspecialchars($member['designation']); ?></p>
                                        <p class="card-text small text-muted mb-2">
                                            <i class="fas fa-graduation-cap me-1"></i> <?php echo htmlspecialchars($member['qualification']); ?>
                                        </p>
                                        <p class="card-text small text-muted mb-2">
                                            <i class="fas fa-tags me-1"></i> <?php echo htmlspecialchars($member['specialization']); ?>
                                        </p>
                                        <p class="card-text small text-muted mb-3">
                                            <i class="fas fa-briefcase me-1"></i> <?php echo htmlspecialchars($member['experience']); ?> Experience
                                        </p>
                                        <div class="d-flex gap-2">
                                            <a href="faculty-details.php?id=<?php echo $member['id']; ?>" class="btn btn-sm btn-primary">
                                                View Profile
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info">No faculty members found.</div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2>Non-Teaching Staff</h2>
        </div>
        
        <div class="row g-4">
            <?php
            // Sample visiting faculty data (in a real application, this would come from the database)
            $visitingFaculty = [
                [
                    'name' => 'Prof........',
                    'designation' => '..............',
                    'specialization' => '............',
                    'image' => 'https://randomuser.me/api/portraits/men/45.jpg'
                ],
                [
                    'name' => '..........',
                    'designation' => '...................',
                    'specialization' => '...............',
                    'image' => 'https://randomuser.me/api/portraits/women/32.jpg'
                ],
                [
                    'name' => 'Mr. Rajiv Mehta',
                    'designation' => 'CTO, AI Innovations',
                    'specialization' => 'Deep Learning',
                    'image' => 'https://randomuser.me/api/portraits/men/68.jpg'
                ],
                [
                    'name' => 'Dr. Sneha Reddy',
                    'designation' => 'Research Scientist, Quantum AI Labs',
                    'specialization' => 'Quantum Machine Learning',
                    'image' => 'https://randomuser.me/api/portraits/women/45.jpg'
                ]
            ];
            
            foreach ($visitingFaculty as $expert): 
            ?>
                <div class="col-md-6 col-lg-3 animate-fade-in">
                    <div class="card h-100 border-0 shadow-sm hover-glow">
                        <div class="text-center pt-4">
                            <img src="<?php echo $expert['image']; ?>" class="rounded-circle mb-3" width="120" height="120" alt="<?php echo htmlspecialchars($expert['name']); ?>">
                        </div>
                        <div class="card-body text-center">
                            <h5 class="card-title mb-1"><?php echo htmlspecialchars($expert['name']); ?></h5>
                            <p class="text-muted small mb-2"><?php echo htmlspecialchars($expert['designation']); ?></p>
                            <p class="card-text small text-muted mb-0">
                                <i class="fas fa-tag me-1"></i> <?php echo htmlspecialchars($expert['specialization']); ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Visiting Faculty & Industry Experts -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2>Visiting Faculty & Industry Experts</h2>
            <p class="lead">Industry professionals who contribute to our academic programs</p>
        </div>
        
        <div class="row g-4">
            <?php
            // Sample visiting faculty data (in a real application, this would come from the database)
            $visitingFaculty = [
                [
                    'name' => 'Dr. Amit Patel',
                    'designation' => 'Chief Data Scientist, TechCorp',
                    'specialization' => 'AI & Machine Learning',
                    'image' => 'https://randomuser.me/api/portraits/men/45.jpg'
                ],
                [
                    'name' => 'Ms. Priya Sharma',
                    'designation' => 'Senior Data Analyst, DataMinds',
                    'specialization' => 'Business Analytics',
                    'image' => 'https://randomuser.me/api/portraits/women/32.jpg'
                ],
                [
                    'name' => 'Mr. Rajiv Mehta',
                    'designation' => 'CTO, AI Innovations',
                    'specialization' => 'Deep Learning',
                    'image' => 'https://randomuser.me/api/portraits/men/68.jpg'
                ],
                [
                    'name' => 'Dr. Sneha Reddy',
                    'designation' => 'Research Scientist, Quantum AI Labs',
                    'specialization' => 'Quantum Machine Learning',
                    'image' => 'https://randomuser.me/api/portraits/women/45.jpg'
                ]
            ];
            
            foreach ($visitingFaculty as $expert): 
            ?>
                <div class="col-md-6 col-lg-3 animate-fade-in">
                    <div class="card h-100 border-0 shadow-sm hover-glow">
                        <div class="text-center pt-4">
                            <img src="<?php echo $expert['image']; ?>" class="rounded-circle mb-3" width="120" height="120" alt="<?php echo htmlspecialchars($expert['name']); ?>">
                        </div>
                        <div class="card-body text-center">
                            <h5 class="card-title mb-1"><?php echo htmlspecialchars($expert['name']); ?></h5>
                            <p class="text-muted small mb-2"><?php echo htmlspecialchars($expert['designation']); ?></p>
                            <p class="card-text small text-muted mb-0">
                                <i class="fas fa-tag me-1"></i> <?php echo htmlspecialchars($expert['specialization']); ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Faculty Research Areas -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2>Research Areas</h2>
            <p class="lead">Explore our faculty's research interests and publications</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4 animate-fade-in">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h4 class="mb-3">Machine Learning & AI</h4>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-chevron-right text-primary me-2"></i> Deep Learning</li>
                            <li class="mb-2"><i class="fas fa-chevron-right text-primary me-2"></i> Computer Vision</li>
                            <li class="mb-2"><i class="fas fa-chevron-right text-primary me-2"></i> Natural Language Processing</li>
                            <li class="mb-2"><i class="fas fa-chevron-right text-primary me-2"></i> Reinforcement Learning</li>
                            <li class="mb-0"><i class="fas fa-chevron-right text-primary me-2"></i> Explainable AI</li>
                        </ul>
                        <a href="research.php?area=machine-learning" class="btn btn-sm btn-outline-primary mt-3">View Researchers</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 animate-fade-in" style="animation-delay: 0.1s;">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h4 class="mb-3">Data Science & Analytics</h4>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-chevron-right text-success me-2"></i> Predictive Analytics</li>
                            <li class="mb-2"><i class="fas fa-chevron-right text-success me-2"></i> Statistical Modeling</li>
                            <li class="mb-2"><i class="fas fa-chevron-right text-success me-2"></i> Time Series Analysis</li>
                            <li class="mb-2"><i class="fas fa-chevron-right text-success me-2"></i> Data Visualization</li>
                            <li class="mb-0"><i class="fas fa-chevron-right text-success me-2"></i> Business Intelligence</li>
                        </ul>
                        <a href="research.php?area=data-science" class="btn btn-sm btn-outline-success mt-3">View Researchers</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 animate-fade-in" style="animation-delay: 0.2s;">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h4 class="mb-3">Big Data & Cloud Computing</h4>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-chevron-right text-warning me-2"></i> Distributed Systems</li>
                            <li class="mb-2"><i class="fas fa-chevron-right text-warning me-2"></i> Cloud-Native Applications</li>
                            <li class="mb-2"><i class="fas fa-chevron-right text-warning me-2"></i> Data Engineering</li>
                            <li class="mb-2"><i class="fas fa-chevron-right text-warning me-2"></i> Real-time Analytics</li>
                            <li class="mb-0"><i class="fas fa-chevron-right text-warning me-2"></i> IoT Data Processing</li>
                        </ul>
                        <a href="research.php?area=big-data" class="btn btn-sm btn-outline-warning mt-3">View Researchers</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5 bg-primary text-white">
    <div class="container text-center">
        <h2 class="mb-4">Interested in Joining Our Faculty?</h2>
        <p class="lead mb-4">We're always looking for talented individuals to join our team of educators and researchers.</p>
        <a href="careers.php" class="btn btn-light btn-lg me-3">View Open Positions</a>
        <a href="contact.php" class="btn btn-outline-light btn-lg">Contact Us</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>