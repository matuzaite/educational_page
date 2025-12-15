<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="../../styles/style.css" />
    <script defer src="../../scripts/modules/quiz/quiz.js"></script>
        <script defer src="../../scripts/modules/common/navBar.js"></script>
    <title>Quiz for Mern</title>
</head>

<body>
    <header class="header">
        <nav class="main-nav-bar admin-nav-bar ">
            <ul class="nav-list ">
                <li class="nav-list-item"> <a href="../../">
                        <img id="company-logo" src="../../assets/company-icon.png" alt="Company Logo" />
                    </a>
                </li>
            </ul>
        </nav>
    </header>
    <main class="quiz-main">
        <section class="quiz-section">
            <h1 class="quiz-header">Quiz</h1>
            <h2 class="quiz-header">Answer the following questions:</h2>
            <ul id="quiz" class="quiz-list">
                <?php
                require '../../database/db.php';

                $stmt = $conn->query("SELECT * FROM questions");
                if ($stmt && $stmt->rowCount() > 0) {
                    $questions = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    foreach ($questions as $index => $question) {
                        echo "<li class='quiz-question  scrolled-container' data-correct='" . htmlspecialchars($question['correctAnswer']) . "'>";
                        echo "<strong>Question " . ($index + 1) . ":</strong> " . htmlspecialchars($question['questionText']);
                        echo "<ul class='answer-options'>";

                        // Option A
                        echo "<li><label class='option-label'><input type='radio' name='question_$index' value='a'> " . htmlspecialchars($question['optionA']) . "</label></li>";

                        // Option B
                        echo "<li><label class='option-label'><input type='radio' name='question_$index' value='b'> " . htmlspecialchars($question['optionB']) . "</label></li>";

                        // Option C
                        echo "<li><label class='option-label'><input type='radio' name='question_$index' value='c'> " . htmlspecialchars($question['optionC']) . "</label></li>";

                        // Option D
                        echo "<li><label class='option-label'><input type='radio' name='question_$index' value='d'> " . htmlspecialchars($question['optionD']) . "</label></li>";

                        echo "</ul>";
                        echo "</li>";
                    }
                } else {
                    echo "<p>No questions created.</p>";
                }

                $conn = null;
                ?>
            </ul>
            <button id="submitQuiz" class="form-btn">Submit Quiz</button>
            <div id="result" class="result"></div>
        </section>
        <a href="../lessons/lessons.php" class="form-btn">Back to Lessons</a>
    </main>

</body>

</html>