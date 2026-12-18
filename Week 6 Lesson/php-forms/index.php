<?php 
// emty array for errors 
$errors = [];

//store form values
$name = "";
$email = "";
$message = "";

// check weather the for is submitted 
if ($_SERVER["REQUEST_METHOD"] === "POST"){

// recieve information from the form 
$name = trim ($_POST["name"] ?? "");
$email = trim ($_POST["email"] ?? "");
$message = trim ($_POST["message"] ?? "");

//validate the name 
if ($name === ""){
    $errors["name"] = "Please enter your name.";
}

//validate the email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors ["email"] = "Please enter a valid email.";
}

//validate the message
if ($message === ""){
    $errors ["message"] = "Please enter your message.";
} 

//check weather there are no errors 
if ( empty($errors)){
    $success = "Your message has been submitted succesfully !";
}
}

// Helper function for safe html output
function escape($value){
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PHP Contact Form</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f1f5f9;
            padding: 40px;
        }

        .container {
            max-width: 450px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            margin-bottom: 5px;
            box-sizing: border-box;
        }

        textarea {
            height: 120px;
        }

        button {
            background: #2563eb;
            color: white;
            padding: 12px;
            border: none;
            cursor: pointer;
            width: 100%;
        }

        .error {
            color: red;
            margin-bottom: 12px;
        }

        .success {
            color: green;
            margin-bottom: 12px;
        }
    </style>

</head>

<body>

<div class="container">

    <h2>Contact Us</h2>

    <?php if (!empty($success)): ?>
        <p class="success"><?= escape($success) ?></p>
    <?php endif; ?>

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


        <label>Email Address</label>

        <input
            type="text"
            name="email"
            value="<?= escape($email) ?>"
        >

        <?php if (isset($errors["email"])): ?>
            <p class="error"><?= escape($errors["email"]) ?></p>
        <?php endif; ?>


        <label>Your Message</label>

        <textarea name="message"><?= escape($message) ?></textarea>

        <?php if (isset($errors["message"])): ?>
            <p class="error"><?= escape($errors["message"]) ?></p>
        <?php endif; ?>


        <button type="submit">Send Message</button>

    </form>

</div>

</body>
</html>