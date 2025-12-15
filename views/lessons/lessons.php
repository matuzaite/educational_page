<?php
// /database/db.php - This file contains the connection to your database.
require '../../database/db.php';

// Fetch lessons from the database
$query = "SELECT * FROM lessons";
$stmt = $conn->query($query);
$lessons = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="../../scripts/modules/common/navBar.js" defer></script>
    <link rel="stylesheet" href="../../styles/style.css">
    <title>MERN Stack Course</title>
</head>

<body>
    <header class="header">
        <nav class="main-nav-bar">
            <ul class="nav-list ">
                <li class="nav-list-item">
                    <a href="../../">
                        <img id="company-logo" src="../../assets/company-icon.png" alt="Company Logo" />
                    </a>
                </li>

                <li class="nav-list-item">
                    <a href="../../admin/admin.php">Admin</a>
                </li>
            </ul>
        </nav>
    </header>

    <!-- wrapper container with sidebar -->
    <div class="course-container">
        <!-- sidebar navigation -->
        <aside class="sidebar">
            <h2>Course Lessons</h2>
            <ul class="lesson-nav">
                <?php foreach ($lessons as $lesson): ?>
                    <li><a
                            href="#lesson<?= htmlspecialchars($lesson['id']); ?>"><?= htmlspecialchars($lesson['title']); ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <h3>Assessments</h3>
            <ul class="lesson-nav">
                <li><a href="#assessments">Assessments and Quizzes</a></li>
            </ul>
        </aside>

        <!--  lesson content -->
        <main class="course-content">
            <section class="lessons">
                <?php foreach ($lessons as $lesson): ?>
                    <div class="scrolled-container" id="lesson<?= htmlspecialchars($lesson['id']); ?>" class="lesson-item">
                        <h3><?= htmlspecialchars($lesson['title']); ?></h3>
                        <p><?= htmlspecialchars($lesson['description']); ?></p>
                        <?php if (!empty($lesson['link'])): ?>
                            <p>Full Lesson: <a href="<?= htmlspecialchars($lesson['link']); ?>"
                                    target="_blank"><?= htmlspecialchars($lesson['link']); ?></a></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </section>

            <section id="assessments" class="course-assessment">
                <h2>Assessments and Quizzes</h2>
                <p>
                    The assessments will range from multiple-choice questions to coding
                    tasks that challenge you to apply what you've learned.
                </p>
                <a href="../quiz/quiz.php">
                    <button class="form-btn">Start Quiz</button>
                </a>
            </section>
        </main>
    </div>
</body>

</html>