<?php
include("connect.php");
if (isset($_GET['id'])) {
    if (!$stmt = $conn->query("SELECT * FROM todo WHERE id='" . $_GET['id'] . "'")) {
        echo ("Error description: " . $conn->error);
    }
    $row = $stmt->fetch_assoc();
}
?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <style>
        body {
            padding: 30px;
        }
        #btn-updt {
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <h2>Update todo</h2>
    <form method="POST" action="update.php">
        <label for="basic-url">Update your task</label>
        <div class="input-group mb-3">
            <div class="input-group-prepend">
                <span class="input-group-text" id="basic-addon3">Title</span>
            </div>
            <input type="text" name="title" value="<?php echo $row['title'] ?>"><br><br>
        </div>
        Completed : <input type="checkbox" name="completed" <?php echo $row['completed'] ? "checked" : ""; ?>>
        <br><input id="btn-updt" class="btn btn-primary" type="submit" name="update" value="Update">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    </form>
    <a id="btn-new" class="btn btn-primary" href="index.php" role="button">Cancel</a>
</body>

</html>