<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        try {
            $stmt = $conn->prepare("INSERT INTO subscribers (email) VALUES (?)");
            $stmt->execute([$email]);
            header("Location: index.php?subscription=success");
        } catch(PDOException $e) {
            header("Location: index.php?subscription=error");
        }
    } else {
        header("Location: index.php?subscription=invalid");
    }
} else {
    header("Location: index.php");
}
?>
