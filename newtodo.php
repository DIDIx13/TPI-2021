<?php
include("connect.php");
if (isset($_POST['create'])) {
    if ($_POST['title'] != "") {
        if (!$conn->query("INSERT INTO `todo` (`title`) VALUES ('" . $_POST['title'] . "')")) {
            echo ("Error description: " . $conn->error);
        }

        header("Location: index.php");
    } else {
        $message = "Title is required !";
    }
}
?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <style>
        body {
            padding: 30px;
        }

        #btn-crea {
            margin-left: 10px;
            margin-right: 10px;
        }
    </style>
</head>

<body>
    <h2>New task</h2>
    <?php echo $message; ?>
    <form method="POST">
        <div class="input-group mb-3">
            <div class="input-group-prepend">
                <span class="input-group-text" id="basic-addon3">Title</span>
            </div>
            <input type="text" name="title">
            <input id="btn-crea" class="btn btn-primary" type="submit" name="create" value="Create"><br><br>
    </form>
    <a id="btn-new" class="btn btn-primary" href="index.php" role="button">Cancel</a>
</body>

</html>