<?php
require_once "db.php";

$errors = [];
$success = "";
$old = ["title" => "", "author" => "", "quantity" => "", "genre" => ""];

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

if ($_SERVER["REQUEST_METHOD"] === "POST") {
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

    // Insert only if valid
    if (empty($errors)) {
        $stmt = $conn->prepare(
            "INSERT INTO book (title, author, quantity, genre) VALUES (?, ?, ?, ?)"
        );
        $qty = (int)$old["quantity"];
        $stmt->bind_param("ssis", $old["title"], $old["author"], $qty, $old["genre"]);

        if ($stmt->execute()) {
            $success = "Book \"" . htmlspecialchars($old["title"]) . "\" was added successfully.";
            $old = ["title" => "", "author" => "", "quantity" => "", "genre" => ""];
        } else {
            $errors[] = "Failed to save the record. Please try again.";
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
    <title>Add New Book</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 30px;
        }

        .card {
            max-width: 520px;
            margin: auto;
            background: #fff;
            padding: 28px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .1);
        }

        h2 {
            margin-top: 0;
        }

        label {
            display: block;
            margin: 14px 0 6px;
            font-weight: bold;
        }

        .req {
            color: #c0392b;
        }

        input,
        select {
            width: 100%;
            padding: 9px;
            border: 1px solid #bbb;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 14px;
        }

        button {
            margin-top: 20px;
            padding: 10px 20px;
            background: #2c7be5;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover {
            background: #1f63bb;
        }

        .alert {
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 15px;
        }

        .error {
            background: #fdecea;
            color: #a12622;
            border: 1px solid #f5c2c0;
        }

        .success {
            background: #e6f4ea;
            color: #1e6b34;
            border: 1px solid #b7dfc2;
        }

        .link {
            display: inline-block;
            margin-top: 15px;
        }
    </style>
</head>

<body>
    <div class="card">
        <h2>Add New Book</h2>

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

        <form method="POST" action="add_book.php" novalidate>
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
                <?php foreach ($genres as $g): ?>
                    <option value="<?= htmlspecialchars($g) ?>"
                        <?= $old["genre"] === $g ? "selected" : "" ?>>
                        <?= htmlspecialchars($g) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit">Add Book</button>
        </form>

        <a class="link" href="index.php">View all books &rarr;</a>
    </div>
</body>

</html>