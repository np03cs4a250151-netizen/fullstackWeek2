
<?php

require_once 'functions.php';
require_once 'functions.php';


// Courses Array
$courses = [
    [
        "title" => "Computer Science",
        "description" => "Learn programming, web development, databases, and computer fundamentals.",
        "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600",
        "alt" => "Person coding on a laptop with code on screen",
        "category" => [
            "Name" => "Technology",
            "Level" => "Beginner",
            "Length" => "6"
        ]
    ],

    [
        "title" => "Mathematics",
        "description" => "Improve your problem-solving skills through mathematical concepts and exercises.",
        "image" => "https://images.unsplash.com/photo-1509228468518-180dd4864904?w=600",
        "alt" => "Complex mathematical graphs and equations",
        "category" => [
            "Name" => "Mathematics",
            "Level" => "Intermediate",
            "Length" => "8"
        ]
    ],

    [
        "title" => "English Language",
        "description" => "Improve your grammar, vocabulary, writing, and communication skills.",
        "image" => "https://images.unsplash.com/photo-1457369804613-52c61a468e7d?w=600",
        "alt" => "Open book on a wooden desk with a cup of coffee",
        "category" => [
            "Name" => "Communication",
            "Level" => "Beginner",
            "Length" => "5"
        ]
    ]
];


// Using array_filter
$beginnerCourses = getCoursesByLevel($courses, "Beginner");


// Using array_map
$courseSummaries = getCourseSummaries($courses);


// Using array_reduce
$totalWeeks = getTotalWeeks($courses);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnSpace - Student Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <!-- HEADER SECTION -->
        <header class="site-header">
            <div class="logo">
                <h1>LearnSpace.</h1>
                <p>Your Learning Resource Platform</p>
            </div>

            <!-- NAVIGATION MENU -->
            <nav class="main-nav">
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#courses">Courses</a></li>
                    <li><a href="#materials">Study Materials</a></li>
                    <li><a href="#media">Media</a></li>
                </ul>
            </nav>
        </header>


        <!-- HERO SECTION -->
        <section class="hero" id="home">
            <div class="hero-content">
                <h1>Learn Better. Grow Smarter.</h1>
                <p>
                    Welcome to LearnSpace, your online learning destination.
                    Explore educational resources, discover new subjects,
                    and improve your knowledge anytime, anywhere.
                </p>
                <a href="#courses" class="hero-button">Explore Resources</a>
            </div>

            <div class="hero-image">
                <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=800"
                     alt="Group of students studying and laughing together">
            </div>
        </section>


        <!-- MAIN CONTENT AREA -->
        <main>

            <!-- COURSES SECTION -->
            <section id="courses" class="content-section">
                <h2>Explore Learning Categories</h2>
                <p class="section-description">
                    Discover useful courses and expand your skills.
                </p>

                <div class="course-container">

                    <?php foreach ($courses as $course): ?>

                        <article class="course-card">

                            <img src="<?= htmlspecialchars($course["image"]) ?>"
                                 alt="<?= htmlspecialchars($course["alt"]) ?>">

                            <div class="card-content">

                                <span class="category">
                                    <?= htmlspecialchars($course["category"]["Name"]) ?>
                                </span>

                                <h3>
                                    <?= htmlspecialchars($course["title"]) ?>
                                </h3>

                                <p>
                                    <?= htmlspecialchars($course["description"]) ?>
                                </p>

                                <p>
                                    Level:
                                    <?= htmlspecialchars($course["category"]["Level"]) ?>
                                </p>

                                <p>
                                    Duration:
                                    <?= formatDuration((int)$course["category"]["Length"]) ?>
                                </p>

                                <a href="#materials" class="card-link">
                                    Explore Materials &rarr;
                                </a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>


                <!-- DIAGRAM FIGURE -->
                <figure class="diagram-box">
                    <img src="https://placehold.co/320x170?text=Study+Guide"
                         alt="Study guide for students">
                    <figcaption>
                        Figure 1: A simple study guide for students.
                    </figcaption>
                </figure>

            </section>


            <!-- STUDY MATERIALS & RESOURCES SECTION -->
            <section id="materials" class="content-section">
                <h2>Study Materials &amp; Resources</h2>

                <p>
                    Students can use these websites to improve their programming and technical skills.
                </p>

                <ul class="resource-list">
                    <li>
                        <a href="https://www.w3schools.com/" target="_blank">W3Schools</a>
                        — Learn HTML, CSS and JavaScript.
                    </li>

                    <li>
                        <a href="https://www.geeksforgeeks.org/" target="_blank">GeeksforGeeks</a>
                        — Programming tutorials and practice.
                    </li>

                    <li>
                        <a href="https://www.python.org/" target="_blank">Python.org</a>
                        — Official Python learning resources.
                    </li>
                </ul>
            </section>


            <!-- VIDEO AND AUDIO MEDIA SECTION -->
            <section id="media" class="content-section">
                <h2>Video and Audio Learning</h2>

                <p>
                    Students can use multimedia resources for better learning.
                </p>

                <div class="media-grid">

                    <div class="media-item">
                        <h3>Educational Video</h3>

                        <video controls>
                            <source src="https://www.w3schools.com/html/mov_bbb.mp4"
                                    type="video/mp4">
                            Your browser does not support video.
                        </video>
                    </div>

                    <div class="media-item">
                        <h3>Audio Learning</h3>

                        <audio controls>
                            <source src="https://www.w3schools.com/html/horse.mp3"
                                    type="audio/mpeg">
                            Your browser does not support audio.
                        </audio>
                    </div>

                </div>
            </section>


            <!-- PHP ARRAY FUNCTIONS SECTION -->
            <section class="content-section">

                <!-- BEGINNER COURSES -->
                <h2>Beginner Courses</h2>

                <ul>
                    <?php foreach ($beginnerCourses as $course): ?>
                        <li>
                            <?= htmlspecialchars($course["title"]) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>


                <!-- COURSE SUMMARIES -->
                <h2>Course at a Glance</h2>

                <ul>
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li>
                            <?= htmlspecialchars($summary) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>


                <!-- TOTAL STUDY TIME -->
                <h2>Total Study Time</h2>

                <p>
                    Total study time:
                    <?= formatDuration($totalWeeks) ?>
                </p>

            </section>

        </main>


        <!-- FOOTER SECTION -->
        <footer class="site-footer">
            <p>
                <strong>LearnSpace</strong> — Student Learning Resource Platform
            </p>
            <p>Week 2 Workshop • PHP Project</p>
        </footer>

    </div>

</body>
</html>
