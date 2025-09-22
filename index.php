<?php
include("connect.php");
$stmt = $conn->query("SELECT * FROM todo");

?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <style>
        body {
            padding: 30px;
        }

        #btn-new {
            margin-top: 15px;
        }
    </style>
    <title>Index</title>
</head>

<body>
    <h2>Todo App 4</h2>
    <table class="table table-striped table-hover">
        <thead class="thead-light">
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Title</th>
                <th scope="col">Completed</th>
                <th scope="col">Created at</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $stmt->fetch_assoc()) : ?>
                <tr class="<?php echo $row['completed'] ? "table-primary" : "table-secondary" ?>">
                    <td scope="row"><?php echo $row['id'] ?></td>
                    <td><?php echo $row['title'] ?></td>
                    <td><?php echo $row['completed'] ? "Yes" : "No" ?></td>
                    <td><?php echo $row['created_at'] ?></td>
                    <td>
                        <a class="btn btn-primary" href="edit.php?id=<?php echo $row['id']; ?>" role="button">Edit</a>
                        <a class="btn btn-primary" href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure ?')" role="button">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <a id="btn-new" class="btn btn-primary" href="newtodo.php" role="button">New task</a>
</body>

</html>