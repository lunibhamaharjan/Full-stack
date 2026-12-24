<?php
require_once __DIR__ . '/session_config.php';
require_once __DIR__ . '/connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } else {

        // Find the user in the database
        $stmt = $pdo->prepare(
            'SELECT * FROM users WHERE username = ?'
        );

        $stmt->execute([$username]);

        $user = $stmt->fetch();

        // Check the entered password
        if ($user && password_verify($password, $user['password'])) {

            // Generate a new session ID
            session_regenerate_id(true);

            // Store user information in the session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            // Redirect to StudyHub homepage
            header('Location: index.php');
            exit;

        } else {
            $error = 'Incorrect username or password.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | StudyHub</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Header -->
    <header class="site-header">
        <nav>
            <a href="index.php" class="logo">Study<span>Hub</span></a>

            <ul class="nav-links">
                <li><a href="index.php#courses">Courses</a></li>
                <li><a href="add.php">Add Course</a></li>
                <li><a href="index.php#resources">Resources</a></li>
                <li><a href="index.php#tutorial">Tutorials</a></li>
                <li><a href="index.php#about">About</a></li>
                <li><a href="register.php">Register</a></li>
            </ul>
        </nav>
    </header>

    <!-- Login Form -->
    <main class="form-page">

        <h1>Login to StudyHub</h1>

        <?php if ($error): ?>
            <p class="errors">
                <?php echo htmlspecialchars($error); ?>
            </p>
        <?php endif; ?>

        <form method="post">

            <label>Username</label>

            <input
                type="text"
                name="username"
                placeholder="Enter username"
                required
            >

            <label>Password</label>

            <input
                type="password"
                name="password"
                placeholder="Enter password"
                required
            >

            <button type="submit">Login</button>

            <p>
                Don't have an account?
                <a href="register.php">Register here</a>
            </p>

            <a href="index.php">Back to StudyHub</a>

        </form>

    </main>

    <!-- Footer -->
    <footer id="contact">
        <p>StudyHub / Student Learning Resource Platform</p>

        <p class="footer-mail">
            <a href="mailto:studyhub123@gmail.com">
                studyhub123@gmail.com
            </a>
        </p>
    </footer>

</body>
</html>
