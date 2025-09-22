<?php
include("connect.php");
if (isset($_POST['update'])) {
    if ($_POST['title'] != "") {
        $completed = isset($_POST['completed']) ? "1" : "0";
        if (!$conn->query("UPDATE todo SET title='" . $_POST['title'] . "', completed='" . $completed . "' WHERE id=" . $_POST['id'] . "")) {
            echo ("Error description: " . $conn->error);
        }

        header("Location: index.php");
    } else {
        $message = "Title is required !";
    }
}
