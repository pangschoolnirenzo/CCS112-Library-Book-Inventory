<?php

include 'db.php';

$sql = "SELECT * FROM book";

// Execute the SQL query
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
    <title>Book Inventory Homepage</title>
</head>

<body>
    <?php

    ?>

    <header class="page-header">
        <h1>Library Book Inventory</h1>
    </header>

    <?php
    if ($result->num_rows === 0) {
        echo "<h1 class='page-title'>No books found in the inventory!</h1>";
        return;
    }
    ?>

    <a href="create.php" class="btn-add-book">Add new book</a>

    <div class="table-wrapper">
        <table class="bs-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Genre</th>
                    <th>Quantity</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <?php
                    $id = htmlspecialchars($row["id"]);
                    $title = htmlspecialchars($row["title"]);
                    $author = htmlspecialchars($row["author"]);
                    $genre = htmlspecialchars($row["genre"]);
                    $quantity = htmlspecialchars($row["quantity"]);
                    ?>
                    <tr>
                        <td><?= $id ?></td>
                        <td><?= $title ?></td>
                        <td><?= $author ?></td>
                        <td><?= $genre ?></td>
                        <td><?= $quantity ?></td>
                        <td>
                            <a href="edit.php?id=<?php echo $id; ?>" class="btn btn-edit">Edit</a>
                            <a href="delete.php?id=<?php echo $id; ?>" class="btn btn-delete">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>

</html>