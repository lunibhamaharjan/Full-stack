<?php
require_once __DIR__ . '/session_config.php';
require_once __DIR__ . '/connect.php';

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must contain at least 8 characters.';
    } else {

        // Check whether username already exists
        $stmt = $pdo->prepare(
            'SELECT id FROM users WHERE username = ?'
        );

        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {

            // Hash the password before storing it
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                'INSERT INTO users (username, password)
                 VALUES (?, ?)'
            );

            $stmt->execute([$username, $hash]);

            header('Location: login.php');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | StudyHub</title>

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
                <li><a href="login.php">Login</a></li>
            </ul>
        </nav>
    </header>

    <!-- Registration Form -->
    <main class="form-page">

        <h1>Create a StudyHub Account</h1>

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
                value="<?php echo htmlspecialchars($username); ?>"
                required
            >

            <label>Password</label>

            <input
                type="password"
                name="password"
                placeholder="Enter password"
                minlength="8"
                required
            >

            <button type="submit">Register</button>

            <p>
                Already have an account?
                <a href="login.php">Login here</a>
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
