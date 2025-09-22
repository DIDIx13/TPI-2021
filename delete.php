<?php
include("connect.php");
if (isset($_GET['id'])) {
    if (!$conn->query("DELETE FROM todo WHERE id=" . $_GET['id'] . "")) {
        echo ("Error description: " . $conn->error);
    }

    header("Location: index.php");
}
