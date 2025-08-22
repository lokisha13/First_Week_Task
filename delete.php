<?php
include 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM reservations WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        header("Location: view.php"); // redirect back
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}
?>
