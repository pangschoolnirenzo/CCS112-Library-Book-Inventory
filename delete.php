<?php
session_start();
require_once "db.php";

// save a message then go back to the list
function redirectWithMessage($type, $message)
{
    $_SESSION["flash"] = ["type" => $type, "message" => $message];
    header("Location: index.php");
    exit;
}

// user clicked Delete on the confirmation page
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $bookId = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);
    if ($bookId === false || $bookId <= 0) {
        redirectWithMessage("error", "Invalid book ID. No record was deleted.");
    }

    // check if the book exists
    $stmt = $conn->prepare("SELECT title FROM book WHERE id = ?");
    $stmt->bind_param("i", $bookId);
    $stmt->execute();
    $book = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$book) {
        redirectWithMessage("error", "Book record not found. It may have already been deleted.");
    }

    // delete using the id
    $stmt = $conn->prepare("DELETE FROM book WHERE id = ?");
    $stmt->bind_param("i", $bookId);

    if ($stmt->execute() && $stmt->affected_rows === 1) {
        $stmt->close();
        redirectWithMessage("success", "Book \"" . $book["title"] . "\" was deleted successfully.");
    }

    $stmt->close();
    redirectWithMessage("error", "Failed to delete the record. Please try again.");
}

// just opened the page, so only show the confirmation
$errors = [];
$book = null;

$bookId = filter_var($_GET["id"] ?? "", FILTER_VALIDATE_INT);

if ($bookId === false || $bookId <= 0) {
    $errors[] = "Invalid or missing book ID.";
} else {
    $stmt = $conn->prepare("SELECT id, title, author, quantity, genre FROM book WHERE id = ?");
    $stmt->bind_param("i", $bookId);
    $stmt->execute();
    $book = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$book) {
        $errors[] = "Book record not found. It may have already been deleted.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Delete Book</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .delete-details p { margin: 6px 0; }
        .delete-actions { display: flex; gap: 12px; align-items: center; margin-top: 16px; flex-wrap: wrap; }
        .btn-danger { background: #c0392b; color: #fff; border: none; padding: 10px 18px; border-radius: 6px; cursor: pointer; font-size: 1rem; }
        .btn-danger:hover { background: #a93226; }
    </style>
</head>

<body>
    <div class="card">
        <h2>Delete Book</h2>

        <?php if ($errors): ?>
            <div class="alert error">
                <ul>
                    <?php foreach ($errors as $e): ?>
                        <li><?= htmlspecialchars($e) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <a class="link" href="index.php">View all books &rarr;</a>
        <?php else: ?>
            <div class="alert error">
                <strong>Are you sure you want to delete this book?</strong> This action cannot be undone.
            </div>

            <div class="delete-details">
                <p><strong>ID:</strong> <?= (int)$book["id"] ?></p>
                <p><strong>Title:</strong> <?= htmlspecialchars($book["title"]) ?></p>
                <p><strong>Author:</strong> <?= htmlspecialchars($book["author"]) ?></p>
                <p><strong>Genre:</strong> <?= htmlspecialchars($book["genre"]) ?></p>
                <p><strong>Quantity:</strong> <?= (int)$book["quantity"] ?></p>
            </div>

            <!-- POST so it can't be deleted by just opening a link -->
            <form method="POST" action="delete.php" class="delete-actions">
                <input type="hidden" name="id" value="<?= (int)$book["id"] ?>">
                <button type="submit" class="btn-danger">Delete</button>
                <a class="link" href="index.php">Cancel</a>
            </form>
        <?php endif; ?>
    </div>
</body>

</html>
