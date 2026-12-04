
<?php
require_once 'functions.php';
$courses = [
    [
        "number" => "01",
        "category" => [
            "Name" => "Web development",
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ],
        "title" => "HTML & CSS Basics",
        "description" => "Learn how webpages are structured with HTML and styled with CSS. Start by building your own simple website.",
        "image" => "images/htmlcode.jpg",
        "alt" => "Code displayed on a computer screen",
        "link" => "https://www.w3schools.com/html/",
        "linkText" => "Start learning",
        "featured" => true
    ],

    [
        "number" => "02",
        "category" => [
            "Name" => "Programming",
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ],
        "title" => "Java Basics",
        "description" => "Understand variables, conditions, loops and methods.",
        "image" => "images/java.jpg",
        "alt" => "Java code on laptop",
        "link" => "https://www.w3schools.com/java/",
        "linkText" => "Start learning",
        "featured" => false
    ],

    [
        "number" => "03",
        "category" => [
            "Name" => "Python",
            "Level" => "Intermediate",
            "Length" => "9 weeks"
        ],
        "title" => "Python",
        "description" => "Explore Python basics and learn how to work with data.",
        "image" => "images/python.jpg",
        "alt" => "Charts and data displayed on a screen",
        "link" => "https://www.w3schools.com/python/",
        "linkText" => "Start learning",
        "featured" => false
    ],

    [
        "number" => "04",
        "category" => [
            "Name" => "Database",
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ],
        "title" => "MySQL",
        "description" => "Understand how databases work.",
        "image" => "images/mysql.jpg",
        "alt" => "Laptop used for database.",
        "link" => "https://www.w3schools.com/mysql/",
        "linkText" => "Start learning",
        "featured" => false
    ],

    [
        "number" => "05",
        "category" => [
            "Name" => "Programming",
            "Level" => "Intermediate",
            "Length" => "12 weeks"
        ],
        "title" => "C++",
        "description" => "Learn how to create computer programs.",
        "image" => "images/c++.jpg",
        "alt" => "Laptop used for C++",
        "link" => "https://www.w3schools.com/cpp/",
        "linkText" => "Start learning",
        "featured" => false
    ]
];

// Task 3 and 4: Function calls

$beginnerCourses = getCoursesByLevel($courses, "Beginner");

$courseSummaries = getCourseSummaries($courses);

$totalWeeks = getTotalWeeks($courses);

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
                <li><a href="#resources">Resources</a></li>
                <li><a href="#tutorial">Tutorials</a></li>
                <li><a href="#about">About</a></li>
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

            <!-- Explore Courses -->

            <section class="gallery-section" id="courses">
                <h2>Explore courses</h2>

                <div class="gallery">

                    <?php
                    foreach ($courses as $course) {
                    ?>

                    <article class="card <?php
                        if ($course["featured"]) {
                            echo "feature";
                        }
                    ?>">

                        <img
                            src="<?php echo $course["image"]; ?>"
                            alt="<?php echo $course["alt"]; ?>">

                        <div class="card-body">

                            <p class="card-meta">
                                <span><?php echo $course["number"]; ?></span>
                                <?php echo $course["category"]["Name"]; ?>
                            </p>

                            <h3><?php echo $course["title"]; ?></h3>

                            <p>
                                <?php echo $course["description"]; ?>
                            </p>

                            <a href="<?php echo $course["link"]; ?>" class="card-link">
                                <?php echo $course["linkText"]; ?>
                            </a>

                        </div>
                    </article>

                    <?php
                    }
                    ?>

                </div>
            </section>
            <section class="gallery-section">
                <h2>Beginner Courses</h2>

                <div class="gallery">

                    <?php
                    foreach ($beginnerCourses as $course) {
                    ?>

                    <article class="card">

                        <img
                            src="<?php echo $course["image"]; ?>"
                            alt="<?php echo $course["alt"]; ?>">

                        <div class="card-body">
                            <p class="card-meta">
                                <span><?php echo $course["number"]; ?></span>
                                <?php echo $course["category"]["Name"]; ?>
                            </p>

                            <h3><?php echo $course["title"]; ?></h3>

                            <p><?php echo $course["description"]; ?></p>

                            <a href="<?php echo $course["link"]; ?>" class="card-link">
                                <?php echo $course["linkText"]; ?>
                            </a>

                        </div>
                    </article>

                    <?php
                    }
                    ?>

                </div>
            </section>

            <section class="resources-section">
                <h2>Course at a glance</h2>

                <ul>
                    <?php
                    foreach ($courseSummaries as $summary) {
                        echo "<li>" . $summary . "</li>";
                    }
                    ?>
                </ul>
            </section>
            <section class="resources-section">
                <h2>Total Study Time</h2>

                <p>
                    <?php
                    echo formatDuration($totalWeeks);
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

        <!-- Sidebar -->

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
