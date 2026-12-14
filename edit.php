<?php
require_once "db.php";

$errors = [];
$success = "";
$bookNotFound = false;

$genres = [
    "Fiction",
    "Non-Fiction",
    "Science",
    "Technology",
    "History",
    "Biography",
    "Fantasy",
    "Mystery",
    "Romance",
    "Children's",
    "Programming",
    "Software Engineering",
    "Database Systems",
];

$rawId = $_SERVER["REQUEST_METHOD"] === "POST"
    ? ($_POST["id"] ?? "")
    : ($_GET["id"] ?? "");

$bookId = filter_var($rawId, FILTER_VALIDATE_INT);

if ($bookId === false || $bookId <= 0) {
    $bookNotFound = true;
    $errors[] = "Invalid or missing book ID.";
}

$old = [
    "title"    => "",
    "author"   => "",
    "quantity" => "",
    "genre"    => ""
];

if (!$bookNotFound && $_SERVER["REQUEST_METHOD"] === "GET") {
    $stmt = $conn->prepare("SELECT title, author, quantity, genre FROM book WHERE id = ?");
    $stmt->bind_param("i", $bookId);
    $stmt->execute();
    $result = $stmt->get_result();
    $book = $result->fetch_assoc();
    $stmt->close();

    if ($book) {
        $old["title"]    = $book["title"];
        $old["author"]   = $book["author"];
        $old["quantity"] = (string)$book["quantity"];
        $old["genre"]    = $book["genre"];
    } else {
        $bookNotFound = true;
        $errors[] = "Book record not found. No Book is registered with Book ID " . $_GET["id"];
    }
}

if (!$bookNotFound && $_SERVER["REQUEST_METHOD"] === "POST") {
    $old["title"]    = trim($_POST["title"] ?? "");
    $old["author"]   = trim($_POST["author"] ?? "");
    $old["quantity"] = trim($_POST["quantity"] ?? "");
    $old["genre"]    = trim($_POST["genre"] ?? "");

    // Server-side validation
    if ($old["title"] === "") {
        $errors[] = "Title is required.";
    } elseif (mb_strlen($old["title"]) > 250) {
        $errors[] = "Title must not exceed 250 characters.";
    }

    if ($old["author"] === "") {
        $errors[] = "Author is required.";
    } elseif (mb_strlen($old["author"]) > 255) {
        $errors[] = "Author must not exceed 255 characters.";
    }

    if ($old["quantity"] === "") {
        $errors[] = "Quantity is required.";
    } elseif (
        filter_var($old["quantity"], FILTER_VALIDATE_INT) === false
        || (int)$old["quantity"] < 0
    ) {
        $errors[] = "Quantity must be a whole number of 0 or more.";
    }

    if ($old["genre"] === "") {
        $errors[] = "Genre is required.";
    } elseif (!in_array($old["genre"], $genres, true)) {
        $errors[] = "Please select a valid genre.";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare(
            "UPDATE book SET title = ?, author = ?, quantity = ?, genre = ? WHERE id = ?"
        );
        $qty = (int)$old["quantity"];
        $stmt->bind_param("ssisi", $old["title"], $old["author"], $qty, $old["genre"], $bookId);

        if ($stmt->execute()) {
            $success = "Book \"" . htmlspecialchars($old["title"]) . "\" was updated successfully.";
        } else {
            $errors[] = "Failed to update the record. Please try again.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Book</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="card">
        <div style="display: flex; justify-content: end;">
            <a class="btn" href="index.php">Home</a>
        </div>

        <h2>Edit Book</h2>

        <?php if ($success): ?>
            <div class="alert success"><?= $success ?></div>
        <?php endif; ?>

        <?php if ($errors): ?>
            <div class="alert error">
                <strong>Please fix the following:</strong>
                <ul>
                    <?php foreach ($errors as $e): ?>
                        <li><?= htmlspecialchars($e) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if (!$bookNotFound): ?>
            <form method="POST" action="edit.php?id=<?= (int)$bookId ?>" novalidate>
                <input type="hidden" name="id" value="<?= (int)$bookId ?>">

                <label for="title">Title <span class="req">*</span></label>
                <input type="text" id="title" name="title" maxlength="250"
                    value="<?= htmlspecialchars($old["title"]) ?>">

                <label for="author">Author <span class="req">*</span></label>
                <input type="text" id="author" name="author" maxlength="255"
                    value="<?= htmlspecialchars($old["author"]) ?>">

                <label for="quantity">Quantity <span class="req">*</span></label>
                <input type="number" id="quantity" name="quantity" min="0"
                    value="<?= htmlspecialchars($old["quantity"]) ?>">

                <label for="genre">Genre <span class="req">*</span></label>
                <select id="genre" name="genre">
                    <option value="">-- Select genre --</option>
                    <?php
                    foreach ($genres as $g): ?>
                        <option value="<?= htmlspecialchars($g) ?>"
                            <?= $old["genre"] === $g ? "selected" : "" ?>>
                            <?= htmlspecialchars($g) ?>
                        </option>
                    <?php endforeach;
                    ?>
                </select>

                <div style="margin-bottom: 12px;"></div>
                <button type="submit" class="btn btn-add-book">Update Book</button>
                <a class="btn" href="index.php">Cancel</a>
            </form>
        <?php endif; ?>

    </div>
</body>

</html>