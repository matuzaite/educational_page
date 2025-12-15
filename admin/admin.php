<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <!-- scripts -->
  <script src="./lessons/js/fetchLessonDetails.js" defer></script>
  <script src="./lessons/js/deleteLesson.js" defer></script>
  <script src="./quiz/js/fetchQuestionDetails.js" defer></script>
  <script src="./quiz/js/deleteQuestion.js" defer></script>
  <script src="./lessons/js/editLesson.js" defer></script>
  <script src="./quiz/js/editQuestion.js" defer></script>
  <!-- CSS -->
  <link rel="stylesheet" href="../styles/style.css" />
  <title>MERN Course Admin</title>
</head>

<body>

  <?php
  error_reporting(E_ALL);
  ini_set('display_errors', 1);
  include '../database/db.php'; 
  
  // fetching lessons from DB
  try {
    $stmt = $conn->prepare("SELECT id, title FROM lessons");
    $stmt->execute();
    $lessons = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($lessons)) {
      echo "No lessons fetched. Please check your database.";
    }
  } catch (PDOException $e) {
    echo "Error fetching lessons: " . $e->getMessage();
  }

  // fetching questions from DB
  try {
    $stmt = $conn->prepare("SELECT id, questionText FROM questions");
    $stmt->execute();
    $questions = $stmt->fetchAll(PDO::FETCH_ASSOC);
  } catch (PDOException $e) {
    echo "Error fetching questions: " . $e->getMessage();
  }
  ?>

  <header class="header">
    <nav class="main-nav-bar admin-nav-bar">

      <ul class="nav-list admin-nav-list">
        <li class="nav-list-item"> <a href="../">
            <img id="company-logo" src="../assets/company-icon.png" alt="Company Logo" />
          </a></li>

        <li class="nav-list-item"><a href="#addLessonForm">Lessons</a></li>

        <li class="nav-list-item"><a href="#addQuestionForm">Questions</a></li>

      </ul>
    </nav>
  </header>

  <main>
    <!-- Video created by the Bornx Design using Canva, 2024.Used under Canvas licensing terms. -->
    <!--<video autoplay muted loop class="hero-video">-->
    <!--    <source src="../assets/hero2.mp4" type="video/mp4" />-->
    <!--    <img src="../assets/hero2.jpg" alt="Fallback Image" />-->
    <!--    Your browser does not support the video tag.-->
    <!--</video>-->

    <div class="admin-management-wrapper">

      <!-- add lesson section -->
      <section id="add-lesson" class="add-lesson">
        <form id="addLessonForm" action="lessons/add_lesson.php" method="post" class="enrollment-form">
          <h2>Add Lesson</h2>
          <label for="title">Lesson Title:</label>
          <input type="text" name="title" id="title" placeholder="Lesson Title..." required />

          <label for="description">Description:</label>
          <textarea name="description" id="description" placeholder="Lesson Description..." required></textarea>

          <label for="link">Video Link:</label>
          <input type="url" name="link" id="link" placeholder="https://example.com/video" required />

          <button type="submit" class="form-btn">Add Lesson</button>
        </form>
      </section>

      <!-- edit lesson section -->
      <section id="edit-lesson" class="edit-lesson">
        <form id="editLessonForm" action="lessons/edit_lesson.php" method="post" class="enrollment-form">
          <h2>Edit Lesson</h2>

          <label for="lessonSelect">Select Lesson:</label>
          <select name="lessonSelect" id="lessonSelect" onchange="fetchLessonDetails(this.value)">
            <option value="">--Select a Lesson--</option>
            <?php
            if (!empty($lessons)) {
              foreach ($lessons as $lesson) {
                echo "<option value='" . htmlspecialchars($lesson['id']) . "'>" . htmlspecialchars($lesson['title']) . "</option>";
              }
            } else {
              echo "<option value=''>No lessons available</option>";
            }
            ?>
          </select>

          <label for="title">Lesson Title:</label>
          <input type="text" name="title" id="editTitle" placeholder="Lesson Title..." required />

          <label for="description">Description:</label>
          <textarea name="description" id="editDescription" placeholder="Lesson Description..." required></textarea>

          <label for="link">Video Link:</label>
          <input type="url" name="link" id="editLink" placeholder="https://example.com/video" required />
          <div id="responseMessage"></div>
          <button type="submit" class="form-btn">Update Lesson</button>
          <button type="button" class="form-btn delete-btn" onclick="deleteLesson()">Delete Lesson</button>
        </form>
      </section>

      <!-- add question section -->
      <section id="add-question" class="add-question">
        <form action="quiz/add_question.php" id="addQuestionForm" method="post" class="enrollment-form">
          <h2>Add Question</h2>

          <label for="questionText">Question Text:</label>
          <input type="text" name="questionText" id="questionText" placeholder="Enter question text here..." required />

          <label for="optionA">Option A:</label>
          <input type="text" name="optionA" id="optionA" placeholder="Enter Option A" required />

          <label for="optionB">Option B:</label>
          <input type="text" name="optionB" id="optionB" placeholder="Enter Option B" required />

          <label for="optionC">Option C:</label>
          <input type="text" name="optionC" id="optionC" placeholder="Enter Option C" required />

          <label for="optionD">Option D:</label>
          <input type="text" name="optionD" id="optionD" placeholder="Enter Option D" required />

          <label for="correctAnswer">Correct Answer:</label>
          <select id="correctAnswer" name="correctAnswer" required>
            <option value="">Select the correct answer</option>
            <option value="a">Option A</option>
            <option value="b">Option B</option>
            <option value="c">Option C</option>
            <option value="d">Option D</option>
          </select>

          <button type="submit" class="form-btn">Add Question</button>
        </form>
      </section>

      <!-- edit question section -->
      <section id="edit-question" class="edit-question">
        <form id="editQuestionForm" method="post" class="scrollable-container enrollment-form">
          <h2>Edit or Delete Question</h2>
          <label for="questionSelect">Select Question:</label>
          <select name="questionSelect" id="questionSelect" onchange="fetchQuestionDetails(this.value)">
            <option value="">--Select a Question--</option>
            <?php
            if (!empty($questions)) {
              foreach ($questions as $question) {
                echo "<option value='" . htmlspecialchars($question['id']) . "'>" . htmlspecialchars($question['questionText']) . "</option>";
              }
            } else {
              echo "<option value=''>No questions available</option>";
            }
            ?>
          </select>

          <input type="hidden" name="questionId" id="editQuestionId" />
          <input type="hidden" name="action" id="action" value="update" />

          <label for="editQuestionText">Question Text:</label>
          <input type="text" name="questionText" id="editQuestionText" placeholder="Enter question text here..."
            required />

          <label for="editOptionA">Option A:</label>
          <input type="text" name="optionA" id="editOptionA" placeholder="Enter Option A" required />

          <label for="editOptionB">Option B:</label>
          <input type="text" name="optionB" id="editOptionB" placeholder="Enter Option B" required />

          <label for="editOptionC">Option C:</label>
          <input type="text" name="optionC" id="editOptionC" placeholder="Enter Option C" required />

          <label for="editOptionD">Option D:</label>
          <input type="text" name="optionD" id="editOptionD" placeholder="Enter Option D" required />

          <label for="editCorrectAnswer">Correct Answer:</label>
          <select id="editCorrectAnswer" name="correctAnswer" required>
            <option value="">Select the correct answer</option>
            <option value="a">Option A</option>
            <option value="b">Option B</option>
            <option value="c">Option C</option>
            <option value="d">Option D</option>
          </select>
          <div id="responseMessageQuestion"></div>
          <button type="submit" class="form-btn">Update Question</button>
          <button type="button" class="form-btn delete-btn"
            onclick="deleteQuestion(document.getElementById('editQuestionId').value)">Delete Question</button>
        </form>
      </section>

    </div>
  </main>

  <?php
  // Close the database connection
  $conn = null;
  ?>
</body>

</html>