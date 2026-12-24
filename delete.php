<?php
require_once __DIR__. '/session_config.php';
require_once __DIR__.'/auth_check.php';
require_once __DIR__ . '/connect.php';
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT Course_ID, Title, ImagePath FROM Course WHERE Course_ID = :id'
);

$stmt->execute(['id' => $id]);

$course = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$course) {
    exit('Course not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        $delete = $pdo->prepare(
            'DELETE FROM Course WHERE Course_ID = :id'
        );

        $delete->execute(['id' => $id]);

        if (!empty($course['ImagePath'])) {

            $image = $course['ImagePath'];

            if (strpos($image, 'images/') !== 0) {

                $path = __DIR__ . '/uploads/'
                    . basename($image);

                if (is_file($path)) {
                    unlink($path);
                }
            }
        }

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {

        error_log($e->getMessage());
        $error = 'This course could not be deleted. It may have related records.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Course | StudyHub</title>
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

    <h1>Delete Course</h1>

    <?php if ($error): ?>
        <p><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <p>
        Are you sure you want to delete
        <strong><?php echo htmlspecialchars($course['Title']); ?></strong>?
    </p>

    <form method="post">
        <button type="submit">Yes, Delete</button>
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
