<?php
require_once __DIR__ . '/session_config.php';
require_once __DIR__. '/connect.php';

// Get search, filter and page values
$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 3;

$allStmt = $pdo->prepare(
    "SELECT Course_ID, Title, Description, ImagePath, AltText,
            Level, DurationWeeks, Featured, Category_ID
     FROM Course
     ORDER BY Course_ID ASC"
);

$allStmt->execute();
$allCourses = $allStmt->fetchAll(PDO::FETCH_ASSOC);

$beginnerCourses = [];
$totalWeeks = 0;
$courseSummaries = [];

foreach ($allCourses as $course) {

    if ($course['Level'] == "Beginner") {
        $beginnerCourses[] = $course;
    }

    $totalWeeks += (int) $course['DurationWeeks'];

    $courseSummaries[] = htmlspecialchars(
        $course['Title'],
        ENT_QUOTES,
        'UTF-8'
    ) . " - " . (int) $course['DurationWeeks'] . " weeks";
}

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'Level = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$count = $pdo->prepare(
    'SELECT COUNT(*) FROM Course' . $whereSql
);

$count->execute($params);

$totalRecords = (int) $count->fetchColumn();

// Calculate pagination
$totalPages = max(1, (int) ceil($totalRecords / $perPage));

$page = min($page, $totalPages);

$offset = ($page - 1) * $perPage;

// Get courses for the current page
$sql = 'SELECT Course_ID, Title, Description, ImagePath, AltText,
               Level, DurationWeeks, Featured, Category_ID
        FROM Course'
        . $whereSql
        . ' ORDER BY Course_ID ASC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyHub | Student Learning Resource Platform</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="site-header">
        <nav>
            <a href="#" class="logo">Study<span>Hub</span></a>

            <ul class="nav-links">
                <li><a href="#courses">Courses</a></li>
                <li><a href="add.php">Add Course</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="#tutorial">Tutorials</a></li>
                <li><a href="#about">About</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>

                    <li><a href="logout.php">Logout</a></li>
                    <li class="welcome-message">
                        Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>
                    </li>

                <?php else: ?>

                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>

                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <main>
        <div class="content">

            <section class="hero">
                <img src="images/laptop.jpg" alt="Student studying with a laptop">

                <div class="hero-text">
                    <p class="eyebrow">Learn / Practise / Grow</p>
                    <h1>Make learning a daily habit.</h1>

                    <p>
                        Find helpful courses, study materials and tutorials
                        in one simple place. Learn at your own pace and
                        build your knowledge step by step.
                    </p>

                    <a href="#courses" class="button">Explore courses</a>
                </div>
            </section>

           <section class="gallery-section" id="courses">

                <h2>Explore courses</h2>

                <form method="get" action="index.php#courses" class="search-form">

                    <input
                        type="search"
                        name="q"
                        placeholder="Search courses..."
                        value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>"
                    >

                    <select name="filter">
                        <option value="">All Levels</option>

                        <option value="Beginner" <?php echo $filter === 'Beginner' ? 'selected' : ''; ?>>
                            Beginner
                        </option>

                        <option value="Intermediate" <?php echo $filter === 'Intermediate' ? 'selected' : ''; ?>>
                            Intermediate
                        </option>
                    </select>

                    <button type="submit">Search</button>

                    <a href="index.php">Reset</a>

                </form>

                <div class="gallery">

                    <?php if (empty($courses)): ?>

                        <p>No records found.</p>

                     <?php else: ?>

                        <?php foreach ($courses as $course): ?>

                            <article class="card <?php echo $course['Featured'] ? 'feature' : ''; ?>">

                                 <?php if (!empty($course['ImagePath'])): ?>
                                <?php
                                $image = $course['ImagePath'];

                                if (strpos($image, 'images/') === 0) {
                                    $imageSrc = $image;
                                } else {
                                    $imageSrc = 'uploads/' . $image;
                                }
                                ?>

                                <img src="<?php echo htmlspecialchars($imageSrc); ?>"
                                     alt="<?php echo htmlspecialchars($course['AltText']); ?>">
                            <?php endif; ?>

                                <div class="card-body">

                                    <p class="card-meta">
                                        <span>
                                            <?php echo sprintf('%02d', (int) $course['Course_ID']); ?>
                                        </span>

                                        <?php echo htmlspecialchars($course['Level'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                                    </p>

                                    <h3>
                                        <?php echo htmlspecialchars($course['Title'], ENT_QUOTES, 'UTF-8'); ?>
                                    </h3>

                                    <p>
                                        <?php echo htmlspecialchars($course['Description'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                                    </p>

                                    <p>
                                        Duration:
                                        <?php echo (int) $course['DurationWeeks']; ?> weeks
                                    </p>

                                    <?php if ($course['Featured']): ?>
                                        <span class="feature">Featured</span>
                                    <?php endif; ?>
                                    <div class="card-actions">

                                        <a href="edit.php?id=<?php echo (int)$course['Course_ID']; ?>">
                                            Edit
                                        </a>

                                        <a href="delete.php?id=<?php echo (int)$course['Course_ID']; ?>">
                                            Delete
                                        </a>

                                    </div>
                                </div>

                            </article>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </div>

                <div class="pagination">

                    <?php
                    for ($i = 1; $i <= $totalPages; $i++) {

                        $linkParams = ['page' => $i];

                        if ($search !== '') {
                            $linkParams['q'] = $search;
                        }

                        if ($filter !== '') {
                            $linkParams['filter'] = $filter;
                        }

                        $url = 'index.php?' . http_build_query($linkParams) . '#courses';

                        echo '<a href="' . htmlspecialchars($url) . '"';

                        if ($page == $i) {
                            echo ' class="active"';
                        }

                        echo '>' . $i . '</a> ';
                    }
                    ?>

                </div>

            </section>
            <section class="gallery-section">

                <h2>Beginner Courses</h2>

                <div class="gallery">

                    <?php if (empty($beginnerCourses)): ?>

                        <p>No beginner courses found.</p>

                    <?php else: ?>

                        <?php foreach ($beginnerCourses as $course): ?>

                            <article class="card">

                                <?php if (!empty($course['ImagePath'])): ?>
                                    <?php
                                    $image = $course['ImagePath'];

                                    if (strpos($image, 'images/') === 0) {
                                        $imageSrc = $image;
                                    } else {
                                        $imageSrc = 'uploads/' . $image;
                                    }
                                    ?>

                                    <img src="<?php echo htmlspecialchars($imageSrc); ?>"
                                         alt="<?php echo htmlspecialchars($course['AltText']); ?>">
                                <?php endif; ?>

                                <div class="card-body">

                                    <p class="card-meta">
                                        <span>
                                            <?php echo sprintf('%02d', (int) $course['Course_ID']); ?>
                                        </span>
                                        Beginner
                                    </p>

                                    <h3>
                                        <?php echo htmlspecialchars($course['Title'], ENT_QUOTES, 'UTF-8'); ?>
                                    </h3>

                                    <p>
                                        <?php echo htmlspecialchars($course['Description'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                                    </p>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </div>

            </section>

            <section class="resources-section">

                <h2>Course at a glance</h2>

                <ul>
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?php echo $summary; ?></li>
                    <?php endforeach; ?>
                </ul>

            </section>
            <section class="resources-section">
                <h2>Total Study Time</h2>

                <p>
                    <?php
                        echo $totalWeeks . ($totalWeeks == 1 ? " week" : " weeks");
                    ?>
                </p>
            </section>
            <section class="resources-section" id="resources">
                <h2>Useful resources</h2>

                <div class="resource-list">

                    <article>
                        <p class="card-meta">Resource 01</p>
                        <h3>W3Schools</h3>
                        <p>Beginner-friendly tutorials for HTML, CSS, Java and Python.</p>
                        <a href="https://www.w3schools.com/" class="card-link">Visit website</a>
                    </article>

                    <article>
                        <p class="card-meta">Resource 02</p>
                        <h3>MDN Web Docs</h3>
                        <p>Guides and references for learning web development.</p>
                        <a href="https://developer.mozilla.org/" class="card-link">Visit website</a>
                    </article>

                    <article>
                        <p class="card-meta">Resource 03</p>
                        <h3>Khan Academy</h3>
                        <p>Free lessons and practice in different academic subjects.</p>
                        <a href="https://www.khanacademy.org/" class="card-link">Visit website</a>
                    </article>

                </div>
            </section>
            <section class="media-section" id="tutorial">
                <h2>Learn with tutorials</h2>

                <figure class="media-figure">
                    <img
                        src="images/students.jpg"
                        alt="Students learning together at a table">

                    <figcaption>
                        Learning can happen through reading, watching and listening.
                    </figcaption>
                </figure>

                <div class="media-grid">

                    <article>
                        <h3>Web Development Tutorial</h3>
                        <video controls>
                            <source src="videos/WebTutorial.mp4" type="video/mp4">
                            Your browser does not support the video element.
                        </video>
                    </article>

                    <article>
                        <h3>Java Tutorial</h3>
                        <video controls>
                            <source src="videos/JavaTutorial.mp4" type="video/mp4">
                            Your browser does not support the video element.
                        </video>
                    </article>

                    <article>
                        <h3>Python Tutorial</h3>
                        <video controls>
                            <source src="videos/PythonTutorial.mp4" type="video/mp4">
                            Your browser does not support the video element.
                        </video>
                    </article>

                    <article>
                        <h3>Audio lesson</h3>
                        <audio controls>
                            <source src="audio/keyboard.mp3" type="audio/mpeg">
                            Your browser does not support the audio element.
                        </audio>
                    </article>

                </div>
            </section>

        </div>
        <aside id="about">
            <h2>About StudyHub</h2>

            <figure>
                <img
                    src="images/learning.jpg"
                    alt="Students working together">

                <figcaption>A place to learn and share knowledge.</figcaption>
            </figure>

            <p>
                StudyHub brings useful learning materials together
                so students can explore topics and practise new skills.
            </p>

            <h3>Study tips</h3>

            <dl class="meta-list">

                <dt>Plan</dt>
                <dd>Set a small goal for each study session.</dd>

                <dt>Practise</dt>
                <dd>Try examples after learning a new topic.</dd>

                <dt>Review</dt>
                <dd>Revise your notes regularly.</dd>

            </dl>

            <h3>Quick links</h3>

            <ul class="quick-links">
                <li><a href="#courses">Browse courses</a></li>
                <li><a href="#resources">Find resources</a></li>
                <li><a href="#tutorial">Watch and listen</a></li>
            </ul>

        </aside>

    </main>
    <footer id="contact">
        <p>StudyHub / Student Learning Resource Platform</p>

        <p class="footer-mail">
            <a href="mailto:studyhub123@gmail.com">studyhub123@gmail.com</a>
        </p>
    </footer>

</body>
</html>
