
<?php
require __DIR__ . '/connect.php';

// Search and filter values
$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');

// Pagination settings
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

// Build search and filter conditions
$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'm.CourseName LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'm.Level = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where
    ? ' WHERE ' . implode(' AND ', $where)
    : '';

$fromSql = ' FROM courses m';

// Count matching courses
$countSql = 'SELECT COUNT(*)' . $fromSql . $whereSql;

$count = $pdo->prepare($countSql);
$count->execute($params);

$totalRecords = (int) $count->fetchColumn();

// Calculate total pages
$totalPages = max(
    1,
    (int) ceil($totalRecords / $perPage)
);

// Prevent requesting a page beyond the last page
$page = min($page, $totalPages);

$offset = ($page - 1) * $perPage;

// Get courses for the current page
$sql = 'SELECT
            m.CourseID,
            m.CourseName,
            m.Description,
            m.Image,
            m.Level
        ' . $fromSql . $whereSql . '
        ORDER BY m.CourseID DESC
        LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

// Bind search and filter values
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

// Bind pagination values as integers
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$courses = $stmt->fetchAll();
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

            <a href="#" class="logo">
                Study<span>ForFun.</span>
            </a>

            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#courses">Courses</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="#media">Media</a></li>
                <li><a href="#about">About</a></li>
            </ul>

            <a href="#courses" class="nav-button">
                Explore Now
            </a>

        </nav>

    </header>


    <!-- Main Content -->
    <main>

        <!-- Hero Section -->
        <section class="hero" id="home">

            <div class="hero-content">

                <p class="small-heading">
                    WELCOME TO STUDYFORFUN
                </p>

                <h1>
                    Learn Today,<br>
                    <span>Lead Tomorrow.</span>
                </h1>

                <p class="hero-description">
                    Discover new skills, explore educational resources
                    and make your learning journey easier with StudyForFun.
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

                <img
                    src="images.jpg"
                    alt="Student studying with a laptop and books"
                >

                <figcaption>
                    Your journey to knowledge starts here.
                </figcaption>

            </figure>

        </section>


        <!-- Popular Courses Section -->
        <section class="courses section-padding" id="courses">

            <div class="container">

                <div class="section-heading">

                    <p class="small-heading">
                        EXPLORE AND LEARN
                    </p>

                    <h2>Popular Courses</h2>

                    <p>
                        Discover courses and develop new skills.
                    </p>

                </div>

                <!-- Add Course Button -->
                <a href="add.php" class="primary-button">
                    + Add New Course
                </a>


                <!-- Search and Filter Form -->
                <form method="get" action="index.php" class="search-form">

                    <input
                        type="search"
                        name="q"
                        placeholder="Search courses..."
                        value="<?= htmlspecialchars($search) ?>"
                    >

                    <select name="filter">

                        <option value="">
                            All Levels
                        </option>

                        <option
                            value="Beginner"
                            <?= $filter === 'Beginner' ? 'selected' : '' ?>
                        >
                            Beginner
                        </option>

                        <option
                            value="Intermediate"
                            <?= $filter === 'Intermediate' ? 'selected' : '' ?>
                        >
                            Intermediate
                        </option>

                    </select>

                    <button type="submit">
                        Search
                    </button>

                    <a href="index.php">
                        Reset
                    </a>

                </form>


                <!-- Course Cards -->
                <div class="course-grid">

                    <?php if (!$courses): ?>

                        <p>No courses found.</p>

                    <?php endif; ?>


                    <?php foreach ($courses as $course): ?>

                        <article class="course-card">

                            <?php if (!empty($course['Image'])): ?>

                                <img
                                    src="uploads/<?= htmlspecialchars(basename($course['Image'])) ?>"
                                    alt="Course image"
                                >

                            <?php endif; ?>


                            <div class="card-content">

                                <h3>
                                    <?= htmlspecialchars($course['CourseName']) ?>
                                </h3>

                                <p>
                                    <?= htmlspecialchars($course['Description'] ?? '') ?>
                                </p>

                                <span class="category">
                                    <?= htmlspecialchars($course['Level'] ?? '') ?>
                                </span>

                                <br><br>

                                <a href="edit.php?id=<?= (int) $course['CourseID'] ?>">
                                    Edit
                                </a>

                                <a href="delete.php?id=<?= (int) $course['CourseID'] ?>">
                                    Delete
                                </a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>


                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>

                    <div class="pagination">

                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                            <?php

                            $linkParams = [
                                'page' => $i
                            ];

                            if ($search !== '') {
                                $linkParams['q'] = $search;
                            }

                            if ($filter !== '') {
                                $linkParams['filter'] = $filter;
                            }

                            $url = 'index.php?' . http_build_query($linkParams);

                            ?>

                            <a
                                href="<?= htmlspecialchars($url) ?>"
                                class="<?= $page === $i ? 'active' : '' ?>"
                            >
                                <?= $i ?>
                            </a>

                        <?php endfor; ?>

                    </div>

                <?php endif; ?>

            </div>

        </section>


        <!-- Resources and Sidebar -->
        <section class="learning-layout section-padding" id="resources">

            <div class="resources">

                <div class="section-heading left-heading">

                    <p class="small-heading">
                        YOUR STUDY SPACE
                    </p>

                    <h2>Learning Resources</h2>

                    <p>
                        Useful materials to support your studies.
                    </p>

                </div>


                <article class="resource-item">

                    <div class="resource-icon">📘</div>

                    <div>

                        <h3>Programming Notes</h3>

                        <p>
                            Learn programming fundamentals and basic concepts.
                        </p>

                        <a href="https://www.w3schools.com/" target="_blank">
                            Read Notes →
                        </a>

                    </div>

                </article>


                <article class="resource-item">

                    <div class="resource-icon">💻</div>

                    <div>

                        <h3>Online Tutorials</h3>

                        <p>
                            Follow step-by-step tutorials to improve your skills.
                        </p>

                        <a href="https://www.freecodecamp.org/learn/" target="_blank">
                            View Tutorials →
                        </a>

                    </div>

                </article>


                <article class="resource-item">

                    <div class="resource-icon">📝</div>

                    <div>

                        <h3>Practice Exercises</h3>

                        <p>
                            Test your knowledge through practical exercises.
                        </p>

                        <a href="https://www.geeksforgeeks.org/" target="_blank">
                            Practice Now →
                        </a>

                    </div>

                </article>

            </div>


            <!-- Sidebar -->
            <aside class="sidebar">

                <h2>📢 Announcements</h2>

                <div class="announcement">

                    <span>19 DECEMBER</span>

                    <h3>New Learning Materials</h3>

                    <p>
                        Explore our latest programming and design resources.
                    </p>

                </div>


                <div class="announcement">

                    <span>UPCOMING</span>

                    <h3>Study Group Session</h3>

                    <p>
                        Join other students and share your learning experiences.
                    </p>

                </div>


                <div class="study-tip">

                    <h3>💡 Study Tip</h3>

                    <p>
                        Take short breaks between study sessions to stay
                        focused and productive.
                    </p>

                </div>

            </aside>

        </section>


        <!-- Multimedia Section -->
        <section class="media-section section-padding" id="media">

            <div class="section-heading">

                <p class="small-heading">
                    LEARN THROUGH MEDIA
                </p>

                <h2>Watch & Listen</h2>

                <p>
                    Improve your learning experience with multimedia resources.
                </p>

            </div>


            <div class="media-grid">

                <article class="media-card">

                    <h3>🎥 Video Tutorial</h3>

                    <p>
                        Watch an educational video to understand web development.
                    </p>

                    <video controls poster="web.jpg">

                        <source
                            src="videos/tutorial.mp4"
                            type="video/mp4"
                        >

                        Your browser does not support video.

                    </video>

                </article>


                <article class="media-card">

                    <h3>🎧 Audio Learning</h3>

                    <p>
                        Listen to educational audio while studying or relaxing.
                    </p>

                    <audio controls>

                        <source
                            src="audio/study.mp3"
                            type="audio/mpeg"
                        >

                        Your browser does not support audio.

                    </audio>

                </article>

            </div>

        </section>


        <!-- About Section -->
        <section class="about-section section-padding" id="about">

            <div class="about-content">

                <p class="small-heading">
                    ABOUT STUDYFORFUN
                </p>

                <h2>
                    Making Learning Simple and Accessible
                </h2>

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
