<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';
require_once __DIR__.'/session_config.php';

// Get course ID from URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit('Invalid course ID.');
}

// Fetch course details
$stmt = $pdo->prepare(
    'SELECT * FROM Courses WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);

$course = $stmt->fetch();

if (!$course) {
    exit('Course not found.');
}

$error = '';

// Delete course when form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        // Start database transaction
        $pdo->beginTransaction();

        // Delete related multimedia records
        $stmt = $pdo->prepare(
            'DELETE FROM Multimedia WHERE CourseID = :id'
        );

        $stmt->execute(['id' => $id]);

        // Delete course record
        $stmt = $pdo->prepare(
            'DELETE FROM Courses WHERE CourseID = :id'
        );

        $stmt->execute(['id' => $id]);

        // Commit database changes
        $pdo->commit();

        // Delete uploaded course image
        if (!empty($course['MainImage'])) {

            $imagePath = __DIR__ . '/uploads/' .
                basename($course['MainImage']);

            if (is_file($imagePath)) {
                unlink($imagePath);
            }
        }

        // Return to homepage
        header('Location: index.php');
        exit;

    } catch (PDOException $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $error = 'Unable to delete this course. Please check related records.';
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Delete Course</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <!-- Header -->

    <header>

        <h1>Delete Course</h1>

    </header>


    <!-- Delete Confirmation Section -->

    <section>

        <h2>Are you sure?</h2>

        <p>
            Do you want to delete
            <strong>
                <?= htmlspecialchars($course['CourseName']) ?>
            </strong>?
        </p>

        <!-- Display error message -->

        <?php if ($error !== ''): ?>

            <p style="color:red;">
                <?= htmlspecialchars($error) ?>
            </p>

        <?php endif; ?>


        <!-- Confirmation Form -->

        <form method="post">

            <button type="submit">
                Yes, Delete Course
            </button>

            <a href="index.php">
                Cancel
            </a>

        </form>

    </section>

</body>

</html>
