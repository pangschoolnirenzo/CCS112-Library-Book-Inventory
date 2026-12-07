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
    <title>Book Inventory Homepage</title>
</head>
<body>
<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>Genre</th>
            <th>Quantity</th>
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
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>
</body>
</html>