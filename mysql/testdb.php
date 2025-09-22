<?php

$db = "db";
$db_user = "root";
$db_pass = "password";

$conn = new mysqli($db, $db_user, $db_pass);

if ($conn->connect_error) {
	die("Connection failed: " . $conn->connect_error);
}
echo "<br><b>Connected success</b><br><br>";

$stmt = $conn->query("SHOW DATABASES");
while ($row = $stmt->fetch_assoc()) {
	echo $row['Database']."<br><br>";
}

?>
