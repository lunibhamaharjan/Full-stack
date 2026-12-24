<?php
require_once __DIR__.'/session_config.php';
require_once  __DIR__.'/auth_check.php';
require_once __DIR__ . '/connect.php';
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT * FROM Course WHERE Course_ID = :id'
);
$stmt->execute(['id' => $id]);

$course = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$course) {
    exit('Course not found.');
}

$title = $course['Title'];
$description = $course['Description'];
$imagePath = $course['ImagePath'];
$altText = $course['AltText'];
$level = $course['Level'];
$duration = $course['DurationWeeks'];
$category_ID = $course['Category_ID'];
$featured = $course['Featured'];

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $altText = trim($_POST['altText'] ?? '');
    $level = trim($_POST['level'] ?? '');
    $duration = trim($_POST['duration'] ?? '');
    $category_ID = trim($_POST['category_ID'] ?? '');
    $featured = isset($_POST['featured']) ? 1 : 0;

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must not exceed 150 characters.';
    }

    if ($description === '') {
        $errors[] = 'Description is required.';
    }

    if ($altText !== '' && mb_strlen($altText) > 255) {
        $errors[] = 'Alt text is too long.';
    }

    if (!in_array($level, ['Beginner', 'Intermediate'], true)) {
        $errors[] = 'Please select a valid level.';
    }

    if (filter_var($duration, FILTER_VALIDATE_INT) === false || (int)$duration < 1) {
        $errors[] = 'Duration must be a positive whole number.';
    }

    if (filter_var($category_ID, FILTER_VALIDATE_INT) === false || (int)$category_ID < 1) {
        $errors[] = 'Please enter a valid category ID.';
    }

    if (!$errors) {
        $check = $pdo->prepare(
            'SELECT Category_ID FROM Category WHERE Category_ID = :id'
        );
        $check->execute(['id' => $category_ID]);

        if (!$check->fetch()) {
            $errors[] = 'The selected category does not exist.';
        }
    }

    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $imageFile = null;
    $newImagePath = null;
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

        $newImagePath = __DIR__ . '/uploads/' . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $newImagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $newImagePath = null;
        }
    }

    if (!$errors) {

        try {
            $update = $pdo->prepare(
                'UPDATE Course SET
                    Title = :title,
                    Description = :description,
                    ImagePath = COALESCE(:image, ImagePath),
                    AltText = :alt,
                    Level = :level,
                    DurationWeeks = :duration,
                    Featured = :featured,
                    Category_ID = :category
                 WHERE Course_ID = :id'
            );

            $update->execute([
                'title' => $title,
                'description' => $description,
                'image' => $imageFile,
                'alt' => $altText,
                'level' => $level,
                'duration' => $duration,
                'featured' => $featured,
                'category' => $category_ID,
                'id' => $id
            ]);

            if ($imageFile !== null && !empty($course['ImagePath'])) {

                $oldImage = $course['ImagePath'];

                if (strpos($oldImage, 'images/') !== 0) {

                    $oldPath = __DIR__ . '/uploads/'
                        . basename($oldImage);

                    if (is_file($oldPath)) {
                        unlink($oldPath);
                    }
                }
            }

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            if ($newImagePath !== null && is_file($newImagePath)) {
                unlink($newImagePath);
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
    <title>Edit Course | StudyHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
    <nav>
        <a href="index.php" class="logo">Study<span>Hub</span></a>

        <ul class="nav-links">
            <li><a href="index.php#courses">Courses</a></li>
            <li><a href="index.php#resources">Resources</a></li>
            <li><a href="index.php#tutorial">Tutorials</a></li>
            <li><a href="index.php#about">About</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
</header>
<main class="form-page">

    <h1>Edit Course</h1>

    <?php if ($errors): ?>
        <ul class="errors">
            <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">

        <label>Course Title</label>
        <input type="text" name="title"
               value="<?php echo htmlspecialchars($title); ?>" required>

        <label>Description</label>
        <textarea name="description" required><?php echo htmlspecialchars($description); ?></textarea>

        <label>Current Image</label>

        <?php if (!empty($course['ImagePath'])): ?>
            <?php
            $currentImage = $course['ImagePath'];

            if (strpos($currentImage, 'images/') === 0) {
                $currentImageSrc = $currentImage;
            } else {
                $currentImageSrc = 'uploads/' . $currentImage;
            }
            ?>

            <img src="<?php echo htmlspecialchars($currentImageSrc); ?>"
                 alt="<?php echo htmlspecialchars($course['AltText']); ?>"
                 style="max-width: 150px;">
        <?php endif; ?>

        <label for="file">Upload New Image (Optional)</label>
        <input type="file" id="file" name="file"
               accept="image/jpeg,image/png,image/webp">

        <label>Image Alt Text</label>
        <input type="text" name="altText"
               value="<?php echo htmlspecialchars($altText); ?>">

        <label>Level</label>
        <select name="level" required>
            <option value="Beginner" <?php if ($level === 'Beginner') echo 'selected'; ?>>Beginner</option>
            <option value="Intermediate" <?php if ($level === 'Intermediate') echo 'selected'; ?>>Intermediate</option>
        </select>

        <label>Duration (Weeks)</label>
        <input type="number" name="duration" min="1"
               value="<?php echo htmlspecialchars((string)$duration); ?>" required>

        <label>Category ID</label>
        <input type="number" name="category_ID" min="1"
               value="<?php echo htmlspecialchars((string)$category_ID); ?>" required>

        <label>
            <input type="checkbox" name="featured" value="1"
                <?php if ($featured) echo 'checked'; ?>>
            Featured Course
        </label>

        <button type="submit">Save Changes</button>

        <a href="index.php">Cancel</a>

    </form>

</main>
<footer id="contact">
        <p>StudyHub / Student Learning Resource Platform</p>

        <p class="footer-mail">
            <a href="mailto:studyhub123@gmail.com">studyhub123@gmail.com</a>
        </p>
    </footer>
</body>
</html>
