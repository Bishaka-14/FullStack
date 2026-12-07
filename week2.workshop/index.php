
<?php
require_once 'functions.php';
require_once 'functions.php';

$learningCourses = [
    [
        "title" => "Web Development",
        "description" => "Learn HTML and CSS to create your own websites.",
        "image" => "images/web.jpg",
        "alt" => "Student learning web development",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6"
        ]
    ],
    [
        "title" => "Python Programming",
        "description" => "Understand programming and write simple Python programs.",
        "image" => "images/programming.png",
        "alt" => "Python programming on a computer",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5"
        ]
    ],
    [
        "title" => "Database Management",
        "description" => "Learn how to store and manage information in databases.",
        "image" => "images/database.jpg",
        "alt" => "Database information on a screen",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "4"
        ]
    ],
    [
        "title" => "Computer Networking",
        "description" => "Learn about computer networks and internet connections.",
        "image" => "images/networking.jpg",
        "alt" => "Computer networking equipment",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "4"
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($learningCourses, "Beginner");

$courseSummaries = getCourseSummaries($learningCourses);

$totalWeeks = getTotalWeeks($learningCourses);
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

<nav>
    <a href="#home">Home</a>
    <a href="#courses">Courses</a>
    <a href="#resources">Resources</a>
    <a href="#multimedia">Multimedia</a>
    <a href="#contact">Contact</a>
</nav>

<main>

    <section id="home">
        <h2>Welcome Students!</h2>
        <p>
            Welcome to our student learning platform.
            Explore different subjects, improve your skills
            and find useful learning materials.
        </p>
    </section>

    <section id="courses">
        <h2>Our Courses</h2>

        <div class="course-grid">

            <?php foreach ($learningCourses as $course): ?>

            <article class="course-card">

                <img src="<?= $course["image"] ?>"
                     alt="<?= $course["alt"] ?>">

                <h3><?= $course["title"] ?></h3>

                <p><?= $course["description"] ?></p>

                <span class="level">
                    <?= $course["category"]["Level"] ?>
                </span>

                <p>
                    Duration:
                    <?= formatDuration((int)$course["category"]["Length"]) ?>
                </p>

            </article>

            <?php endforeach; ?>

        </div>
    </section>

    <section id="beginner">

        <h2>Beginner Courses</h2>

        <div class="course-grid">

            <?php foreach ($beginnerCourses as $course): ?>

            <article class="course-card">

                <h3><?= $course["title"] ?></h3>

                <p><?= $course["description"] ?></p>

                <span class="level">
                    <?= $course["category"]["Level"] ?>
                </span>

            </article>

            <?php endforeach; ?>

        </div>

    </section>

    <section id="summaries">

        <h2>Course at a Glance</h2>

        <ul>
            <?php foreach ($courseSummaries as $summary): ?>

                <li><?= $summary ?></li>

            <?php endforeach; ?>
        </ul>

        <p class="total">
            Total study time: <?= formatDuration($totalWeeks) ?>
        </p>

    </section>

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

    <section id="multimedia">

        <h2>Learning Images and Videos</h2>

        <h3>Learning Images</h3>

        <img src="https://img.magnific.com/free-photo/young-man-writing-notebook-study-session_23-2149285403.jpg?semt=ais_hybrid&w=740&q=80"
             alt="Student writing in a notebook">

        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTKMVonetOItHYh-Sy_c1Z66P04D8RkH37TDjuL8k3RXA&s=10"
             alt="Students studying">

        <h3>Learning Video</h3>

        <video controls>
            <source src="images/lesson.mp4" type="video/mp4">
        </video>

        <h3>Learning Audio</h3>

        <audio controls>
            <source src="images/podcast.mp3" type="audio/mpeg">
        </audio>

    </section>

    <aside>

        <h3>Important Information</h3>

        <p>Study regularly and complete your assignments.</p>

        <p>Explore different subjects to improve your knowledge.</p>

    </aside>

</main>

<section id="contact">

    <h2>Contact Us</h2>

    <p>Email: studentlearning@gmail.com</p>

</section>

<footer>

    <p>Copyright 2026 Student Learning Platform</p>

</footer>

</body>
</html>
