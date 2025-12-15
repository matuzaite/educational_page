<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

require '../../database/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // checking if all required POST variables are set
    if (isset($_POST['questionText'], $_POST['optionA'], $_POST['optionB'], $_POST['optionC'], $_POST['optionD'], $_POST['correctAnswer'])) {
        
        // sanitize and assign input values
        $question = $_POST['questionText'];
        $optionA = $_POST['optionA'];
        $optionB = $_POST['optionB'];
        $optionC = $_POST['optionC'];
        $optionD = $_POST['optionD'];
        $correctAnswer = $_POST['correctAnswer'];

        try {
            // prepare SQL statement
            $sql = "INSERT INTO questions (questionText, optionA, optionB, optionC, optionD, correctAnswer) VALUES (:questionText, :optionA, :optionB, :optionC, :optionD, :correctAnswer)";
            $stmt = $conn->prepare($sql);

            // bind parameters
            $stmt->bindParam(':questionText', $question); // Corrected variable
            $stmt->bindParam(':optionA', $optionA);
            $stmt->bindParam(':optionB', $optionB);
            $stmt->bindParam(':optionC', $optionC);
            $stmt->bindParam(':optionD', $optionD);
            $stmt->bindParam(':correctAnswer', $correctAnswer);

            // execute the statement
            if ($stmt->execute()) {
                $_SESSION['message'] = "Question added successfully.";
            } else {
                $_SESSION['message'] = "Error: " . implode(", ", $stmt->errorInfo());
            }
        } catch (PDOException $e) {
            $_SESSION['message'] = "Database error: " . $e->getMessage();
        }
    } else {
        $_SESSION['message'] = "Missing required fields.";
    }

    // redirect explicitly to the admin.php page
    header("Location: /COM6011/admin/admin.php");
    exit();
}

$conn = null; // close the database connection
?>
