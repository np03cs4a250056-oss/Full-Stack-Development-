
<?php
require __DIR__ . '/connect.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit('Invalid course ID.');
}

// Find the course
$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, Image
     FROM courses
     WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);

$course = $stmt->fetch();

if (!$course) {
    exit('Course not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (($_POST['confirm'] ?? '') === 'yes') {

        try {
            $stmt = $pdo->prepare(
                'DELETE FROM courses WHERE CourseID = :id'
            );

            $stmt->execute(['id' => $id]);

            // Remove associated image
            if (!empty($course['Image'])) {

                $path = __DIR__ . '/uploads/'
                    . basename($course['Image']);

                if (is_file($path)) {
                    unlink($path);
                }
            }

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            error_log($e->getMessage());
            exit('The course could not be deleted. It may have associated resources.');
        }
    }

    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Delete Course | StudyForFun</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h2>Delete Course</h2>

    <p>
        Are you sure you want to delete
        <strong><?= htmlspecialchars($course['CourseName']) ?></strong>?
    </p>

    <form method="POST">

        <button type="submit" name="confirm" value="yes">
            Yes, Delete
        </button>

        <a href="index.php">Cancel</a>

    </form>

</body>
</html>
