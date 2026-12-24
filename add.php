<?php
require_once 'session_config.php';
require_once __DIR__.'/auth_check.php';
require_once __DIR__ . '/connect.php';
$categories = $pdo->query(
    'SELECT Category_ID, Category_Name FROM Category ORDER BY Category_Name'
)->fetchAll();
$errors = [];

$title = '';
$description = '';
$imagePath = '';
$altText = '';
$level = '';
$duration = '';
$category_ID = '';
$featured = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $imagePath = trim($_POST['imagePath'] ?? '');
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

    if ($imagePath !== '' && mb_strlen($imagePath) > 255) {
        $errors[] = 'Image path is too long.';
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
                'INSERT INTO Course
                (Title, Description, ImagePath, AltText, Level,
                 DurationWeeks, Featured, Category_ID)
                VALUES
                (:title, :description, :image, :alt, :level,
                 :duration, :featured, :category)'
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'image' => $imageFile,
                'alt' => $altText,
                'level' => $level,
                'duration' => $duration,
                'featured' => $featured,
                'category' => $category_ID
            ]);

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Course | StudyHub</title>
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

    <h1>Add a New Course</h1>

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

        <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
        <input type="file" id="file" name="file"
               accept="image/jpeg,image/png,image/webp">

        <label>Image Alt Text</label>
        <input type="text" name="altText"
               value="<?php echo htmlspecialchars($altText); ?>">

        <label>Level</label>
        <select name="level" required>
            <option value="">Select Level</option>
            <option value="Beginner" <?php if ($level === 'Beginner') echo 'selected'; ?>>Beginner</option>
            <option value="Intermediate" <?php if ($level === 'Intermediate') echo 'selected'; ?>>Intermediate</option>
        </select>

        <label>Duration (Weeks)</label>
        <input type="number" name="duration" min="1"
               value="<?php echo htmlspecialchars($duration); ?>" required>

       <label>Category</label>

        <select name="category_ID" required>
            <option value="">Select Category</option>

            <?php foreach ($categories as $category): ?>
                <option value="<?php echo $category['Category_ID']; ?>"
                    <?php if ($category_ID == $category['Category_ID']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($category['Category_Name']); ?>
                </option>
            <?php endforeach; ?>

        </select>

        <label>
            <input type="checkbox" name="featured" value="1"
                <?php if ($featured) echo 'checked'; ?>>
            Featured Course
        </label>

        <button type="submit">Add Course</button>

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
