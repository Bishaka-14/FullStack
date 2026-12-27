<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';
require_once __DIR__.'/session_config.php';

$errors = [];

$courseName = '';
$description = '';
$courseLevel = '';
$durationWeeks = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $courseName = trim($_POST['courseName'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $courseLevel = trim($_POST['courseLevel'] ?? '');
    $durationWeeks = trim($_POST['durationWeeks'] ?? '');

    if ($courseName === '') {
        $errors[] = 'Course name is required.';
    }

    if ($description === '') {
        $errors[] = 'Description is required.';
    }

    if (!in_array($courseLevel, ['Beginner', 'Intermediate', 'Advanced'], true)) {
        $errors[] = 'Select a valid course level.';
    }

    if (filter_var($durationWeeks, FILTER_VALIDATE_INT) === false ||
        (int)$durationWeeks < 1) {
        $errors[] = 'Enter a valid duration.';
    }

    // Workshop Part 2: secure image upload

    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';

        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';

        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {

        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

        $imagePath = __DIR__ . '/uploads/' . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {

            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {

        try {

            $stmt = $pdo->prepare(
                'INSERT INTO Courses
                (CourseName, Description, CourseLevel, DurationWeeks, MainImage)
                VALUES (:name, :description, :level, :duration, :image)'
            );

            $stmt->execute([
                'name' => $courseName,
                'description' => $description,
                'level' => $courseLevel,
                'duration' => $durationWeeks,
                'image' => $imageFile
            ]);

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());

            $errors[] = 'The course could not be saved. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Course</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Add New Course</h1>
</header>

<section>

    <?php foreach ($errors as $error): ?>
        <p style="color:red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endforeach; ?>

    <form method="post" enctype="multipart/form-data">

        <label>Course Name</label>
        <input type="text" name="courseName"
        value="<?= htmlspecialchars($courseName) ?>" required>

        <br><br>

        <label>Description</label>
        <textarea name="description" required><?= htmlspecialchars($description) ?></textarea>

        <br><br>

        <label>Course Level</label>
        <select name="courseLevel" required>
            <option value="">Select Level</option>

            <?php foreach (['Beginner', 'Intermediate', 'Advanced'] as $level): ?>
                <option value="<?= $level ?>"
                    <?= $courseLevel === $level ? 'selected' : '' ?>>
                    <?= $level ?>
                </option>
            <?php endforeach; ?>

        </select>

        <br><br>

        <label>Duration (Weeks)</label>
        <input type="number" name="durationWeeks"
        value="<?= htmlspecialchars($durationWeeks) ?>" min="1" required>

        <br><br>

        <label for="file">
            Image (JPG, PNG or WEBP, maximum 2 MB)
        </label>

        <input type="file" id="file" name="file"
        accept="image/jpeg,image/png,image/webp">

        <br><br>

        <button type="submit">Add Course</button>

        <a href="index.php">Cancel</a>

    </form>

</section>

</body>
</html>
