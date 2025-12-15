<?php
// DB credentials
$servername = "localhost";            
$username = "cyp6wba_stu148444";  
$password = "poratvora";   
$dbname = "cyp6wba_MERN_DATABASE"; 


try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>