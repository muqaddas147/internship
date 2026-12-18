
<?php
session_start();

// Check whether the visitor has entered a name
if (!isset($_SESSION["name"])) {
    header("Location: index.php");
    exit;
}

// Retrieve the stored name
$name = $_SESSION["name"];

// Create the page counter if it does not exist
if (!isset($_SESSION["visits"])) {
    $_SESSION["visits"] = 0;
}

// Increase the page counter
$_SESSION["visits"]++;

// Store the current visit count
$visits = $_SESSION["visits"];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome Page</title>
</head>

<body>

    <h1>
        Welcome, <?= htmlspecialchars($name, ENT_QUOTES, "UTF-8") ?>!
    </h1>

    <p>
        You have visited this page
        <?= htmlspecialchars((string)$visits) ?>
        times.
    </p>

    <a href="logout.php">Logout</a>

</body>
</html>
