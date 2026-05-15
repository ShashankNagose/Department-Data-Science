<?php
// about.php
$pageTitle = "About Us";
include 'includes/header.php';
require_once 'includes/db.php';
?>

<!-- About Department Section -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0 animate-fade-in">
                <h2 class="mb-4 glow-text">About Our Department</h2>
                <p class="lead"><b>></b> Year of Establishment:-2021,<br><b>></b> Intake:-150<br>
In order to give students exposure to and competence regarding the paradigm of data science, which has basically become an inherent element of many sectors and organisations, the B.Tech in Computer Science and Engineering (Data Science) is offered in 2021.</p>
                <p>Computing science, applied mathematics, computational statistics, management, and analytics come together to form the specialised multidisciplinary field known as data science.
The Data Science Engineers play a crucial role in the organisation, working together with Data Scientists and Data Analysts to assist businesses solve complicated challenges and make decisions with a strong business sense.</p>
                <p>The program's goal is to focus on fundamental topics in data science, such as analytics, visualisation, modelling, knowledge representation, the internet of things, machine learning, and decision-making, with a strong emphasis on getting hands-on experience through practicals, real-world case studies, and exposure to the data science industry.</p>
                <div class="row mt-4">
                    <div class="col-md-6 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="feature-icon bg-primary bg-gradient text-white rounded-3 me-3 p-2">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <div>
                                <h5 class="mb-1">Expert Faculty</h5>
                                <p class="mb-0">Learn from experienced professionals</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="feature-icon bg-success bg-gradient text-white rounded-3 me-3 p-2">
                                <i class="fas fa-laptop-code"></i>
                            </div>
                            <div>
                                <h5 class="mb-1">Modern Labs</h5>
                                <p class="mb-0">State-of-the-art computing facilities</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 animate-fade-in" style="animation-delay: 0.2s;">
                <div class="position-relative">
                    <img src="/ds_department/assets/images/DataSciencelogo.jpg" alt="Department Logo" class="img-fluid rounded shadow-lg">
                    <div class="position-absolute bottom-0 start-0 bg-primary text-white p-3 rounded-end" style="width: 80%;">
                        <h5 class="mb-0">Join Our Department</h5>
                        <p class="mb-0 small">Be part of the future of data science</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4">
            
            <div class="col-md-6 animate-fade-in" style="animation-delay: 0.2s;">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <div class="feature-icon bg-success bg-gradient text-white rounded-circle p-3 d-inline-block mb-3">
                                <i class="fas fa-eye fa-2x"></i>
                            </div>
                            <h3>Our Vision</h3>
                        </div>
                        <p>To emerge as a Centre of Excellence in Data Science, nurturing expertise in Analytics and Machine Learning for national development.</p>
                        <div class="mt-4">
                            <h5>Core Values</h5>
                            <div class="row g-3 mt-3">
                                <div class="col-6">
                                    <div class="d-flex align-items-center bg-light p-3 rounded">
                                        <i class="fas fa-lightbulb text-warning me-2"></i>
                                        <span>Innovation</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center bg-light p-3 rounded">
                                        <i class="fas fa-shield-alt text-success me-2"></i>
                                        <span>Integrity</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center bg-light p-3 rounded">
                                        <i class="fas fa-users text-info me-2"></i>
                                        <span>Collaboration</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center bg-light p-3 rounded">
                                        <i class="fas fa-star text-primary me-2"></i>
                                        <span>Excellence</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 animate-fade-in">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <div class="feature-icon bg-primary bg-gradient text-white rounded-circle p-3 d-inline-block mb-3">
                                <i class="fas fa-bullseye fa-2x"></i>
                            </div>
                            <h3>Our Mission</h3>
                        </div>
                        <p>To provide high-quality education in Data Science that prepares students for successful careers in industry and research. We aim to:</p>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i> To build a strong foundation in Data Science by fostering professionalism, integrity, and accountability.</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i> To create advanced learning ecosystems and resources that prepare students for industry and societal challenges in the digital era.</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i> To encourage impactful research, innovation and entrepreneurial ventures with emphasis on Data Analytics and Artificial Intelligence</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i> To promote the overall growth of students and faculty by integrating knowledge, values and lifelong learning into practice.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Department Highlights -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2>Department Highlights</h2>
            <p class="lead">Discover what makes our department special</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4 animate-fade-in">
                <div class="card h-100 border-0 shadow-sm hover-glow">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon bg-primary bg-gradient text-white rounded-3 p-3 d-inline-block mb-3">
                            <i class="fas fa-flask fa-2x"></i>
                        </div>
                        <h4>Research Labs</h4>
                        <p>State-of-the-art research facilities with high-performance computing resources and specialized software for data analysis and machine learning.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 animate-fade-in" style="animation-delay: 0.1s;">
                <div class="card h-100 border-0 shadow-sm hover-glow">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon bg-success bg-gradient text-white rounded-3 p-3 d-inline-block mb-3">
                            <i class="fas fa-handshake fa-2x"></i>
                        </div>
                        <h4>Industry Partnerships</h4>
                        <p>Strong collaborations with leading companies for internships, projects, and placements, providing students with real-world experience.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 animate-fade-in" style="animation-delay: 0.2s;">
                <div class="card h-100 border-0 shadow-sm hover-glow">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon bg-warning bg-gradient text-dark rounded-3 p-3 d-inline-block mb-3">
                            <i class="fas fa-chart-line fa-2x"></i>
                        </div>
                        <h4>Placement Record</h4>
                        <p>Consistently high placement rates with students placed in top companies at competitive salary packages.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Faculty Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2>Meet Our Faculty</h2>
            <p class="lead">Dedicated professionals shaping the future of Data Science</p>
            <a href="faculty.php" class="btn btn-outline-primary mt-2">View All Faculty</a>
        </div>
        <div class="row g-4">
            <?php
            $facultyStmt = $pdo->query("SELECT * FROM faculty ORDER BY id LIMIT 3");
            $faculty = $facultyStmt->fetchAll();
            
            if (count($faculty) > 0) {
                foreach ($faculty as $member) {
                    echo '<div class="col-md-4 animate-fade-in">';
                    echo '<div class="card h-100 border-0 shadow-sm hover-glow">';
                    echo '<div class="card-body text-center p-4">';
                    echo '<h5 class="mb-1">' . htmlspecialchars($member['name']) . '</h5>';
                    echo '<p class="text-muted mb-2">' . htmlspecialchars($member['designation']) . '</p>';
                    echo '<p class="small text-muted mb-3">' . htmlspecialchars($member['specialization']) . '</p>';
                    echo '<div class="d-flex justify-content-center gap-2">';
                    echo '<a href="faculty-details.php?id=' . $member['id'] . '" class="btn btn-sm btn-outline-primary">View Profile</a>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                }
            } else {
                echo '<div class="col-12"><div class="alert alert-info">Faculty information coming soon.</div></div>';
            }
            ?>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2>What Our Students Say</h2>
            <p class="lead">Hear from our current students and alumni</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4 animate-fade-in">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <img src="https://randomuser.me/api/portraits/women/45.jpg" class="rounded-circle me-3" width="60" height="60" alt="Student">
                            <div>
                                <h5 class="mb-1">Ananya Patel</h5>
                                <p class="text-muted mb-0">B.Tech CSE (Data Science), 2023</p>
                            </div>
                        </div>
                        <p class="card-text">"The Data Science program provided me with a strong foundation in machine learning and data analysis. The hands-on projects and industry exposure helped me secure an internship at a leading tech company."</p>
                        <div class="text-warning">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 animate-fade-in" style="animation-delay: 0.1s;">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <img src="https://randomuser.me/api/portraits/men/32.jpg" class="rounded-circle me-3" width="60" height="60" alt="Student">
                            <div>
                                <h5 class="mb-1">Rahul Mehta</h5>
                                <p class="text-muted mb-0">M.Tech Data Science, 2022</p>
                            </div>
                        </div>
                        <p class="card-text">"The faculty members are extremely knowledgeable and supportive. The research opportunities and industry collaborations provided by the department helped me grow both academically and professionally."</p>
                        <div class="text-warning">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 animate-fade-in" style="animation-delay: 0.2s;">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <img src="https://randomuser.me/api/portraits/women/68.jpg" class="rounded-circle me-3" width="60" height="60" alt="Student">
                            <div>
                                <h5 class="mb-1">Priya Singh</h5>
                                <p class="text-muted mb-0">Ph.D. Scholar</p>
                            </div>
                        </div>
                        <p class="card-text">"The research environment in the department is excellent. The guidance from faculty and access to computational resources have been instrumental in my research work in deep learning applications."</p>
                        <div class="text-warning">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5 bg-primary text-white">
    <div class="container text-center">
        <h2 class="mb-4">Ready to Start Your Journey in Data Science?</h2>
        <p class="lead mb-4">Join our department and become part of a vibrant community of data science enthusiasts.</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="contact.php" class="btn btn-light btn-lg">Contact Us</a>
            <a href="courses.php" class="btn btn-outline-light btn-lg">Explore Courses</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>