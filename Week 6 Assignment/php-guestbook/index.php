
<?php

// 1. Connect to the SQLite database
$pdo = new PDO("sqlite:" . __DIR__ . "/guestbook.sqlite");

// Show database errors when something goes wrong
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// 2. Create the messages table if it does not exist
$pdo->exec("
    CREATE TABLE IF NOT EXISTS messages (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        message TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )
");


// 3. Prepare variables
$name = "";
$message = "";
$errors = [];

// 4. Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get form values and remove extra spaces
    $name = trim($_POST["name"] ?? "");
    $message = trim($_POST["message"] ?? "");

    // 5. Validate the name
    if ($name === "") {
        $errors["name"] = "Please enter your name.";
    } elseif (strlen($name) > 50) {
        $errors["name"] = "Name must be 50 characters or fewer.";
    }

    // 6. Validate the message
    if ($message === "") {
        $errors["message"] = "Please enter your message.";
    } elseif (strlen($message) > 500) {
        $errors["message"] = "Message must be 500 characters or fewer.";
    }

    // 7. Save the message if there are no errors
    if (empty($errors)) {

        // Prepared statement prevents SQL injection
        $stmt = $pdo->prepare(
            "INSERT INTO messages (name, message) VALUES (?, ?)"
        );

        $stmt->execute([$name, $message]);

        // Redirect after successful submission
        // This prevents duplicate messages on refresh
        header("Location: " . $_SERVER["PHP_SELF"] . "?success=1");
        exit;
    }
}

// 8. Get the latest 10 messages
$stmt = $pdo->query(
    "SELECT * FROM messages ORDER BY id DESC LIMIT 10"
);

$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 9. Escape output to prevent XSS
function escape($value) {
    return htmlspecialchars(
        (string) $value,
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

    <title>My Guestbook</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 30px 15px;
            color: #1e293b;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        h1 {
            text-align: center;
            color: #2563eb;
        }

        .intro {
            text-align: center;
            color: #64748b;
        }

        label {
            display: block;
            margin-top: 18px;
            font-weight: bold;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 15px;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        button {
            margin-top: 18px;
            padding: 12px 20px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover {
            background: #1d4ed8;
        }

        .error {
            color: #dc2626;
            font-size: 14px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 6px;
        }

        .message-card {
            background: #f8fafc;
            padding: 16px;
            margin-top: 15px;
            border-left: 4px solid #2563eb;
            border-radius: 5px;
        }

        .message-card h3 {
            margin-top: 0;
        }

        .date {
            color: #64748b;
            font-size: 12px;
        }

        hr {
            margin-top: 30px;
            border: none;
            border-top: 1px solid #e2e8f0;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>My Guestbook</h1>

        <p class="intro">
            Leave your name and a message. We'd love to hear from you!
        </p>

        <!-- Success message after saving -->
        <?php if (
    $_SERVER["REQUEST_METHOD"] === "GET"
    && isset($_GET["success"])
): ?>
    <p class="success">
        Your message has been saved successfully!
    </p>
<?php endif; ?>

        <h2>Leave a Message</h2>

        <form method="POST">

            <label for="name">Your Name</label>

            <input
                type="text"
                id="name"
                name="name"
                value="<?= escape($name) ?>"
                maxlength="50"
            >

            <?php if (isset($errors["name"])): ?>
                <p class="error">
                    <?= escape($errors["name"]) ?>
                </p>
            <?php endif; ?>

            <label for="message">Your Message</label>

            <textarea
                id="message"
                name="message"
                maxlength="500"
            ><?= escape($message) ?></textarea>

            <?php if (isset($errors["message"])): ?>
                <p class="error">
                    <?= escape($errors["message"]) ?>
                </p>
            <?php endif; ?>

            <button type="submit">Submit Message</button>

        </form>

        <hr>

        <h2>Latest Messages</h2>

        <?php if (empty($messages)): ?>

            <p>No messages yet. Be the first to write one!</p>

        <?php else: ?>

            <?php foreach ($messages as $row): ?>

                <div class="message-card">

                    <h3><?= escape($row["name"]) ?></h3>

                    <p><?= nl2br(escape($row["message"])) ?></p>

                    <p class="date">
                        <?= escape($row["created_at"]) ?>
                    </p>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

</body>
</html>
