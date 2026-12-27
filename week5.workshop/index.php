<?php
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/session_config.php';

// Search
$search = trim($_GET['search'] ?? '');

// Filter
$level = trim($_GET['level'] ?? '');

$allowedLevels = ['Beginner', 'Intermediate', 'Advanced'];

if (!in_array($level, $allowedLevels, true)) {
    $level = '';
}

// Pagination
$perPage = 2;

$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);

if (!$page || $page < 1) {
    $page = 1;
}

// Build SQL conditions
$conditions = [];
$params = [];

if ($search !== '') {
    $conditions[] = '(CourseName LIKE :searchName
                      OR Description LIKE :searchDescription)';

    $params['searchName'] = '%' . $search . '%';
    $params['searchDescription'] = '%' . $search . '%';
}

if ($level !== '') {
    $conditions[] = 'CourseLevel = :level';
    $params['level'] = $level;
}

$where = '';

if (!empty($conditions)) {
    $where = ' WHERE ' . implode(' AND ', $conditions);
}

// Count matching courses
$countStmt = $pdo->prepare(
    'SELECT COUNT(*) FROM Courses' . $where
);

$countStmt->execute($params);

$totalCourses = (int) $countStmt->fetchColumn();

$totalPages = max(1, (int) ceil($totalCourses / $perPage));

if ($page > $totalPages) {
    $page = $totalPages;
}

$offset = ($page - 1) * $perPage;

// Fetch courses for current page
$sql = 'SELECT CourseID, CourseName, Description,
               CourseLevel, DurationWeeks, MainImage
        FROM Courses'
        . $where .
        ' ORDER BY CourseID DESC
          LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value, PDO::PARAM_STR);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$rows = $stmt->fetchAll();

// Fetch all courses
$allStmt = $pdo->query(
    'SELECT CourseID, CourseName, Description,
            CourseLevel, DurationWeeks, MainImage
     FROM Courses
     ORDER BY CourseID DESC'
);

$allRows = $allStmt->fetchAll();

// Calculate total study weeks
$totalWeeks = 0;

foreach ($allRows as $course) {
    $totalWeeks += (int) $course['DurationWeeks'];
}

// Beginner courses
$beginnerCourses = array_filter(
    $allRows,
    fn($course) => $course['CourseLevel'] === 'Beginner'
);

// Course images
$courseImages = [
    'Computer Networking' => 'networking.jpg',
    'Python Programming' => 'programming.png',
    'Database Management' => 'database.jpg',
    'Web Development' => 'web.jpg',
    'Java Programming' => 'programming.png'
];

// Display course image
function displayCourseImage($course, $courseImages) {

    $image = !empty($course['MainImage'])
        ? $course['MainImage']
        : ($courseImages[$course['CourseName']] ?? '');

    if ($image !== '') {

        $imagePath = __DIR__ . '/uploads/' . basename($image);

        if (is_file($imagePath)) {

            echo '<img src="uploads/' .
                rawurlencode(basename($image)) .
                '" alt="' .
                htmlspecialchars($course['CourseName']) .
                '" loading="lazy">';
        }
    }
}

// Pagination URL parameters
$queryParameters = [
    'search' => $search,
    'level' => $level
];
?>

<!DOCTYPE html>
<html>

<head>
    <title>Student Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Student Learning Platform</h1>
    <p>Learn, explore and grow with us</p>
</header>

<!-- Navigation -->

<nav>
    <a href="#home">Home</a>
    <a href="#courses">Courses</a>
    <a href="#resources">Resources</a>
    <a href="#multimedia">Multimedia</a>
    <a href="#contact">Contact</a>

    <?php if (isset($_SESSION['username'])): ?>

        <a href="#">
            Hi, <?= htmlspecialchars($_SESSION['username']) ?>!
        </a>

        <a href="logout.php">Logout</a>

    <?php else: ?>

        <a href="login.php">Login</a>
        <a href="register.php">Register</a>

    <?php endif; ?>

</nav>

<main>

    <!-- Home Section -->

    <section id="home">

        <h2>Welcome Students!</h2>

        <p>
            Welcome to our student learning platform.
            Explore different subjects, improve your skills
            and find useful learning materials.
        </p>

    </section>


    <!-- All Courses Section -->

    <section id="courses">

        <h2>Our Courses</h2>

        <p>
            <a href="add.php">Add New Course</a>
        </p>

        <!-- Search and Filter -->

        <form method="get" action="index.php">

            <input
                type="text"
                name="search"
                placeholder="Search courses..."
                value="<?= htmlspecialchars($search) ?>"
            >

            <select name="level">

                <option value="">All Levels</option>

                <option value="Beginner"
                    <?= $level === 'Beginner' ? 'selected' : '' ?>>
                    Beginner
                </option>

                <option value="Intermediate"
                    <?= $level === 'Intermediate' ? 'selected' : '' ?>>
                    Intermediate
                </option>

                <option value="Advanced"
                    <?= $level === 'Advanced' ? 'selected' : '' ?>>
                    Advanced
                </option>

            </select>

            <button type="submit">Search / Filter</button>

            <a href="index.php">Reset</a>

        </form>


        <!-- Course Cards -->

        <div class="course-grid">

            <?php if (empty($rows)): ?>

                <p>No courses found.</p>

            <?php endif; ?>

            <?php foreach ($rows as $course): ?>

                <article class="course-card">

                    <?php displayCourseImage($course, $courseImages); ?>

                    <h3>
                        <?= htmlspecialchars($course['CourseName']) ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($course['Description']) ?>
                    </p>

                    <span class="level">
                        <?= htmlspecialchars($course['CourseLevel']) ?>
                    </span>

                    <p>
                        Duration:
                        <?= formatDuration((int) $course['DurationWeeks']) ?>
                    </p>

                    <p>

                        <a href="edit.php?id=<?= (int) $course['CourseID'] ?>">
                            Edit
                        </a>

                        |

                        <a href="delete.php?id=<?= (int) $course['CourseID'] ?>"
                           onclick="return confirm('Are you sure you want to delete this course?')">
                            Delete
                        </a>

                    </p>

                </article>

            <?php endforeach; ?>

        </div>


        <!-- Pagination -->

        <div class="pagination">

            <?php if ($page > 1): ?>

                <a href="?<?= htmlspecialchars(http_build_query(
                    array_merge($queryParameters, ['page' => $page - 1])
                )) ?>">
                    Previous
                </a>

            <?php endif; ?>

            <span>
                Page <?= $page ?> of <?= $totalPages ?>
            </span>

            <?php if ($page < $totalPages): ?>

                <a href="?<?= htmlspecialchars(http_build_query(
                    array_merge($queryParameters, ['page' => $page + 1])
                )) ?>">
                    Next
                </a>

            <?php endif; ?>

        </div>

        <p>
            Showing <?= count($rows) ?> of <?= $totalCourses ?>
            matching courses.
        </p>

    </section>


    <!-- Beginner Courses Section -->

    <section id="beginner">

        <h2>Beginner Courses</h2>

        <div class="course-grid">

            <?php foreach ($beginnerCourses as $course): ?>

                <article class="course-card">

                    <?php displayCourseImage($course, $courseImages); ?>

                    <h3>
                        <?= htmlspecialchars($course['CourseName']) ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($course['Description']) ?>
                    </p>

                    <span class="level">
                        <?= htmlspecialchars($course['CourseLevel']) ?>
                    </span>

                    <p>
                        Duration:
                        <?= formatDuration((int) $course['DurationWeeks']) ?>
                    </p>

                </article>

            <?php endforeach; ?>

        </div>

    </section>


    <!-- Course Summary Section -->

    <section id="summaries">

        <h2>Course at a Glance</h2>

        <ul>

            <?php foreach ($allRows as $course): ?>

                <li>

                    <?= htmlspecialchars($course['CourseName']) ?>

                    (<?= formatDuration((int) $course['DurationWeeks']) ?>)

                </li>

            <?php endforeach; ?>

        </ul>

        <p class="total">
            Total study time:
            <?= formatDuration($totalWeeks) ?>
        </p>

    </section>


    <!-- Learning Resources Section -->

    <section id="resources">

        <h2>Learning Resources</h2>

        <ul>
            <li>HTML Study Notes</li>
            <li>CSS Practice Exercises</li>
            <li>Python Programming Notes</li>
            <li>Database Learning Materials</li>
            <li>Video Tutorials</li>
        </ul>

    </section>


    <!-- Announcements Section -->

    <section id="announcements">

        <h2>Announcements</h2>

        <article>
            <h3>Assignment Reminder</h3>
            <p>Complete your assignments on time.</p>
        </article>

        <article>
            <h3>Learning Updates</h3>
            <p>New learning materials are available for students.</p>
        </article>

    </section>


    <!-- Multimedia Section -->

    <section id="multimedia">

        <h2>Learning Images and Videos</h2>

        <h3>Learning Images</h3>

        <img
            src="https://img.magnific.com/free-photo/young-man-writing-notebook-study-session_23-2149285403.jpg?semt=ais_hybrid&w=740&q=80"
            alt="Student writing in a notebook"
        >

        <img
            src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTKMVonetOItHYh-Sy_c1Z66P04D8RkH37TDjuL8k3RXA&s=10"
            alt="Students studying"
        >

        <h3>Learning Video</h3>

        <video controls>
            <source src="images/lesson.mp4" type="video/mp4">
        </video>

        <h3>Learning Audio</h3>

        <audio controls>
            <source src="images/podcast.mp3" type="audio/mpeg">
        </audio>

    </section>


    <!-- Important Information -->

    <aside>

        <h3>Important Information</h3>

        <p>
            Study regularly and complete your assignments.
        </p>

        <p>
            Explore different subjects to improve your knowledge.
        </p>

    </aside>

</main>


<!-- Contact Section -->

<section id="contact">

    <h2>Contact Us</h2>

    <p>Email: studentlearning@gmail.com</p>

</section>


<!-- Footer -->

<footer>

    <p>Copyright 2026 Student Learning Platform</p>

</footer>

</body>
</html>
