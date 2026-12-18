<?php 
session_start();

// Check whether the visitor submitted the form
if($_SERVER ["REQUEST_METHOD"] === "POST"){

//recieve name 
$name = trim($_POST["name"] ?? "");

//validate name 
if($name === "") {
    $error = "Please enter your name.";
}
else {
    //store name in session
    $_SESSION["name"] = $name;

    //start fresh sessiion ID 
    session_regenerate_id(true);

    //redirect visitor to second page
    header("Location: welcome.php");
    exit;
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choose Your Name</title>
</head>

<body>

    <h1>Welcome to My Website</h1>

    <p>Please enter your name to continue.</p>

    <?php if (!empty($error)): ?>
        <p style="color: red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="post">

        <label>Your Name:</label>

        <input
            type="text"
            name="name"
            value="<?= htmlspecialchars($name ?? "", ENT_QUOTES, "UTF-8") ?>"
        >

        <button type="submit">Continue</button>

    </form>

</body>
</html>