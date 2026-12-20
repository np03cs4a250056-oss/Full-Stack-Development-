
<?php
require __DIR__ . '/connect.php';

$errors = [];

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit('Invalid course ID.');
}

// Get existing course
$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, Description, Image
     FROM courses
     WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);

$record = $stmt->fetch();

if (!$record) {
    exit('Course not found.');
}

$title = $record['CourseName'];
$description = $record['Description'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($title === '' || strlen($title) > 150) {
        $errors[] = 'Title is required and must not exceed 150 characters.';
    }

    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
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

    // Save new image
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
                'UPDATE courses
                 SET CourseName = :title,
                     Description = :description,
                     Image = COALESCE(:image, Image)
                 WHERE CourseID = :id'
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'image' => $imageFile,
                'id' => $id,
            ]);

            // Remove old image after successful update
            if ($imageFile !== null && !empty($record['Image'])) {

                $oldPath = __DIR__ . '/uploads/'
                    . basename($record['Image']);

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());
            $errors[] = 'The course could not be updated. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course | StudyForFun</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h2>Edit Course</h2>

    <?php foreach ($errors as $error): ?>
        <p style="color:red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endforeach; ?>

    <form method="post" enctype="multipart/form-data">

        <label for="title">Course Title</label>
        <input
            type="text"
            id="title"
            name="title"
            value="<?= htmlspecialchars($title) ?>"
            maxlength="150"
            required
        >

        <br><br>

        <label for="description">Description</label>
        <textarea id="description" name="description"><?= htmlspecialchars($description) ?></textarea>

        <br><br>

        <?php if (!empty($record['Image'])): ?>
            <p>Current Image:</p>
            <img
                src="uploads/<?= rawurlencode(basename($record['Image'])) ?>"
                alt="Current course image"
                width="150"
            >
        <?php endif; ?>

        <br><br>

        <label for="file">
            Change Image (JPG, PNG or WEBP, maximum 2 MB)
        </label>

        <input
            type="file"
            id="file"
            name="file"
            accept="image/jpeg,image/png,image/webp"
        >

        <br><br>

        <button type="submit">Update Course</button>

    </form>

    <a href="index.php">Back to Courses</a>

</body>
</html>
