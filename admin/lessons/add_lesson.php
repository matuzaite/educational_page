<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

require '../../database/db.php'; 

header('Content-Type: application/json'); // JSON output

$response = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['title'], $_POST['description'], $_POST['link'])) {
        $title = $_POST['title'];
        $description = $_POST['description'];
        $link = $_POST['link'];

        try {
            // prepare SQL statement
            $sql = "INSERT INTO lessons (title, description, link) VALUES (:title, :description, :link)";
            $stmt = $conn->prepare($sql);

            // bind parameters
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':link', $link);

            // execute statement
            if ($stmt->execute()) {
                $response['message'] = "Lesson added successfully.";
            } else {
                $response['message'] = "Error: " . $stmt->errorInfo()[2];
            }
        } catch (PDOException $e) {
            $response['message'] = "Database error: " . $e->getMessage();
        }
    } else {
        $response['message'] = "Missing required fields.";
    }
} else {
    $response['message'] = "Invalid request method.";
}

// redirection to the admin.php page
header("Location: /COM6011/admin/admin.php");
exit();

// closed db connection
$conn = null;

// Echo the response as JSON
echo json_encode($response);
