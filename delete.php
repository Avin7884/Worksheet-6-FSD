<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Secure Delete: Use Prepared Statement
    $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
    
    if ($stmt->execute([$id])) {
        // Redirect on success
        header("Location: index.php");
        exit();
    } else {
        echo "Error deleting record.";
    }
}
?>
