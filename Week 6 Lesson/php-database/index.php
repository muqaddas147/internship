
<?php

// 1. Connect to the SQLite database
$pdo = new PDO("sqlite:" . __DIR__ . "/data.sqlite");

// 2. Enable database error reporting
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// 3. Create the messages table if it doesn't exist
$pdo->exec("
    CREATE TABLE IF NOT EXISTS messages (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        body TEXT NOT NULL
    )
");

// 4. Create variables for form data and errors
$name = "";
$body = "";
$errors = [];
$success = "";

// 5. Check whether the form was submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 6. Receive form information
    $name = trim($_POST["name"] ?? "");
    $body = trim($_POST["body"] ?? "");

    // 7. Validate the name
    if ($name === "") {
        $errors["name"] = "Please enter your name.";
    }

    // 8. Validate the message
    if ($body === "") {
        $errors["body"] = "Please enter your message.";
    }

    // 9. Save information if there are no errors
    if (empty($errors)) {

        // Prepare SQL statement
        $stmt = $pdo->prepare(
            "INSERT INTO messages (name, body) VALUES (?, ?)"
        );

        // Execute statement with visitor data
        $stmt->execute([$name, $body]);

        // Clear the form fields
        $name = "";
        $body = "";

        // Show success message
        $success = "Your message was saved successfully!";
    }
}

// 10. Retrieve messages from database
$messages = $pdo->query(
    "SELECT * FROM messages ORDER BY id DESC"
);

// 11. Helper function for safe HTML output
function escape($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        "UTF-8"
    );
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PHP Message Board</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            margin-bottom: 10px;
            box-sizing: border-box;
        }

        textarea {
            height: 120px;
        }

        button {
            background: #2563eb;
            color: white;
            border: none;
            padding: 12px 20px;
            cursor: pointer;
        }

        .error {
            color: red;
        }

        .success {
            color: green;
        }

        .message {
            background: #f8fafc;
            padding: 15px;
            margin-top: 15px;
            border-left: 4px solid #2563eb;
        }

    </style>

</head>

<body>

<div class="container">

    <h1>PHP Message Board</h1>

    <p>Share your thoughts with us!</p>

    <?php if ($success !== ""): ?>
        <p class="success"><?= escape($success) ?></p>
    <?php endif; ?>


    <h2>Write a Message</h2>

    <form method="post">

        <label>Your Name</label>

        <input
            type="text"
            name="name"
            value="<?= escape($name) ?>"
        >

        <?php if (isset($errors["name"])): ?>
            <p class="error"><?= escape($errors["name"]) ?></p>
        <?php endif; ?>


        <label>Your Message</label>

        <textarea name="body"><?= escape($body) ?></textarea>

        <?php if (isset($errors["body"])): ?>
            <p class="error"><?= escape($errors["body"]) ?></p>
        <?php endif; ?>


        <button type="submit">Save Message</button>

    </form>


    <hr>

    <h2>All Messages</h2>

    <?php foreach ($messages as $row): ?>

        <div class="message">

            <h3><?= escape($row["name"]) ?></h3>

            <p><?= escape($row["body"]) ?></p>

        </div>

    <?php endforeach; ?>


</div>

</body>
</html>
