
<?php
require_once 'functions.php';
require_once 'functions.php';

// Course information stored in an array
$featuredCourses = [

    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS and JavaScript to build your own websites.",
        "image" => "web.jpg",
        "alt" => "Laptop displaying web development code",
        "subject" => "Development",
        "link" => "https://developer.mozilla.org/en-US/docs/Learn_web_development",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "Python Programming",
        "description" => "Understand programming concepts and develop problem-solving skills.",
        "image" => "python.jpg",
        "alt" => "Python programming displayed on a computer",
        "subject" => "Programming",
        "link" => "https://www.python.org/about/gettingstarted/",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "4 weeks"
        ]
    ],

    [
        "title" => "UI/UX Design",
        "description" => "Explore user interface design and create better digital experiences.",
        "image" => "design.jpg",
        "alt" => "Creative user interface and graphic design workspace",
        "subject" => "Creative",
        "link" => "https://www.figma.com/resource-library/",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ]

];


$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>StudyForFun | Learn Something New</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Header -->
    <header class="header">
        <nav class="navbar">

            <a href="#" class="logo">Study<span>ForFun.</span></a>

            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#courses">Courses</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="#media">Media</a></li>
                <li><a href="#about">About</a></li>
            </ul>

            <a href="#courses" class="nav-button">Explore Now</a>

        </nav>
    </header>

    <!-- Main Content -->
    <main>

        <!-- Hero Section -->
        <section class="hero" id="home">

            <div class="hero-content">

                <p class="small-heading">WELCOME TO STUDYFORFUN</p>

                <h1>
                    Learn Today,<br>
                    <span>Lead Tomorrow.</span>
                </h1>

                <p class="hero-description">
                    Discover new skills, explore educational resources
                    and make your learning journey easier with StudySphere.
                </p>

                <a href="#courses" class="primary-button">
                    Explore Courses →
                </a>

                <div class="hero-stats">

                    <div>
                        <h3>20+</h3>
                        <p>Learning Resources</p>
                    </div>

                    <div>
                        <h3>10+</h3>
                        <p>Study Topics</p>
                    </div>

                    <div>
                        <h3>100%</h3>
                        <p>Free Learning</p>
                    </div>

                </div>

            </div>

            <figure class="hero-image">

                <img src="images.jpg"
                     alt="Student studying with a laptop and books">

                <figcaption>Your journey to knowledge starts here.</figcaption>

            </figure>

        </section>


        <!-- Popular Courses Section -->
        <section class="courses section-padding" id="courses">

            <div class="section-heading">

                <p class="small-heading">EXPLORE AND LEARN</p>

                <h2>Popular Courses</h2>

                <p>Choose a subject and start developing your skills.</p>

            </div>

            <div class="course-grid">

                <?php foreach ($featuredCourses as $course): ?>

                    <article class="course-card">

                        <img src="<?php echo htmlspecialchars($course['image']); ?>"
                             alt="<?php echo htmlspecialchars($course['alt']); ?>">

                        <div class="card-content">

                            <span class="category">
                                <?php echo htmlspecialchars($course['subject']); ?>
                            </span>

                            <h3>
                                <?php echo htmlspecialchars($course['title']); ?>
                            </h3>

                            <p>
                                <?php echo htmlspecialchars($course['description']); ?>
                            </p>

                            <a href="<?php echo htmlspecialchars($course['link']); ?>"
                               target="_blank">
                                Start Learning →
                            </a>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>


        <!-- Beginner Courses Section -->
        <section class="courses section-padding">

            <div class="section-heading">

                <p class="small-heading">START YOUR JOURNEY</p>

                <h2>Beginner Courses</h2>

                <p>Explore courses suitable for beginners.</p>

            </div>

            <div class="course-grid">

                <?php foreach ($beginnerCourses as $course): ?>

                    <article class="course-card">

                        <img src="<?php echo htmlspecialchars($course['image']); ?>"
                             alt="<?php echo htmlspecialchars($course['alt']); ?>">

                        <div class="card-content">

                            <span class="category">
                                <?php echo htmlspecialchars($course['category']['Level']); ?>
                            </span>

                            <h3>
                                <?php echo htmlspecialchars($course['title']); ?>
                            </h3>

                            <p>
                                <?php echo htmlspecialchars($course['description']); ?>
                            </p>

                            <p>
                                Duration:
                                <?php echo formatDuration((int)$course['category']['Length']); ?>
                            </p>

                            <a href="<?php echo htmlspecialchars($course['link']); ?>"
                               target="_blank">
                                Start Learning →
                            </a>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>


        <!-- Course at a Glance -->
        <section class="section-padding">

            <div class="section-heading">

                <p class="small-heading">QUICK COURSE OVERVIEW</p>

                <h2>Course at a Glance</h2>

                <p>Check the duration of all available courses.</p>

            </div>

            <div class="course-card card-content">

                <ul>

                    <?php foreach ($courseSummaries as $summary): ?>

                        <li><?php echo htmlspecialchars($summary); ?></li>

                    <?php endforeach; ?>

                </ul>

                <h3>
                    Total Study Time:
                    <?php echo formatDuration($totalWeeks); ?>
                </h3>

            </div>

        </section>


        <!-- Resources and Sidebar -->
        <section class="learning-layout section-padding" id="resources">

            <div class="resources">

                <div class="section-heading left-heading">

                    <p class="small-heading">YOUR STUDY SPACE</p>

                    <h2>Learning Resources</h2>

                    <p>Useful materials to support your studies.</p>

                </div>

                <article class="resource-item">

                    <div class="resource-icon">📘</div>

                    <div>
                        <h3>Programming Notes</h3>

                        <p>Learn programming fundamentals and basic concepts.</p>

                        <a href="https://www.w3schools.com/"
                           target="_blank">Read Notes →</a>
                    </div>

                </article>

                <article class="resource-item">

                    <div class="resource-icon">💻</div>

                    <div>
                        <h3>Online Tutorials</h3>

                        <p>Follow step-by-step tutorials to improve your skills.</p>

                        <a href="https://www.freecodecamp.org/learn/"
                           target="_blank">View Tutorials →</a>
                    </div>

                </article>

                <article class="resource-item">

                    <div class="resource-icon">📝</div>

                    <div>
                        <h3>Practice Exercises</h3>

                        <p>Test your knowledge through practical exercises.</p>

                        <a href="https://www.geeksforgeeks.org/"
                           target="_blank">Practice Now →</a>
                    </div>

                </article>

            </div>


            <aside class="sidebar">

                <h2>📢 Announcements</h2>

                <div class="announcement">

                    <span>19 DECEMBER</span>

                    <h3>New Learning Materials</h3>

                    <p>Explore our latest programming and design resources.</p>

                </div>

                <div class="announcement">

                    <span>UPCOMING</span>

                    <h3>Study Group Session</h3>

                    <p>Join other students and share your learning experiences.</p>

                </div>

                <div class="study-tip">

                    <h3>💡 Study Tip</h3>

                    <p>Take short breaks between study sessions to stay focused and productive.</p>

                </div>

            </aside>

        </section>


        <!-- Multimedia Section -->
        <section class="media-section section-padding" id="media">

            <div class="section-heading">

                <p class="small-heading">LEARN THROUGH MEDIA</p>

                <h2>Watch & Listen</h2>

                <p>Improve your learning experience with multimedia resources.</p>

            </div>

            <div class="media-grid">

                <article class="media-card">

                    <h3>🎥 Video Tutorial</h3>

                    <p>Watch an educational video to understand web development.</p>

                    <video controls poster="web.jpg">

                        <source src="videos/tutorial.mp4" type="video/mp4">

                        Your browser does not support video.

                    </video>

                </article>


                <article class="media-card">

                    <h3>🎧 Audio Learning</h3>

                    <p>Listen to educational audio while studying or relaxing.</p>

                    <audio controls>

                        <source src="audio/study.mp3" type="audio/mpeg">

                        Your browser does not support audio.

                    </audio>

                </article>

            </div>

        </section>


        <!-- About Section -->
        <section class="about-section section-padding" id="about">

            <div class="about-content">

                <p class="small-heading">ABOUT STUDYFORFUN</p>

                <h2>Making Learning Simple and Accessible</h2>

                <p>
                    StudyForFun is a student-focused learning platform
                    designed to make educational resources easier to access.
                    Our goal is to encourage students to explore new topics,
                    develop useful skills and become independent learners.
                </p>

                <ul>
                    <li>✓ Easy access to learning materials</li>
                    <li>✓ Helpful educational resources</li>
                    <li>✓ Interactive multimedia content</li>
                    <li>✓ Learning at your own pace</li>
                </ul>

            </div>

        </section>

    </main>


    <!-- Footer -->
    <footer class="footer">

        <div class="footer-content">

            <div>

                <a href="#" class="logo footer-logo">
                    Study<span>ForFun.</span>
                </a>

                <p>Learn. Explore. Grow.</p>

            </div>


            <div>

                <h3>Quick Links</h3>

                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#courses">Courses</a></li>
                    <li><a href="#resources">Resources</a></li>
                    <li><a href="#about">About Us</a></li>
                </ul>

            </div>


            <div>

                <h3>Contact</h3>

                <p>Email: hello@studyforfun.com</p>

                <p>Location: Kathmandu, Nepal</p>

            </div>

        </div>


        <div class="copyright">

            <p>© 2026 StudyForFun. All rights reserved.</p>

        </div>

    </footer>

</body>
</html>
