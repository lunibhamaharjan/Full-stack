<?php
require __DIR__ . '/connect.php';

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

</body>
</html>
