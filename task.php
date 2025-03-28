<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validation Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: blue;
            text-align: center;
        }
        .container {
            width: 40%;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px 0px gray;
            margin-top: 50px;
        }
        input {
            width: 80%;
            padding: 8px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        input[type="submit"] {
            background-color: #28a745;
            color: white;
            border: none;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #218838;
        }
        .error {
            color: red;
        }
        .success {
            color: green;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Validation Form</h2>
    <form method="post">
        <label>Username: </label>
        <input type="text" name="username" required><br>

        <label>Email: </label>
        <input type="text" name="email" required><br>

        <label>Password: </label>
        <input type="password" name="password" required><br>

        <input type="submit" name="submit" value="Validate">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        $errors = [];

        // Username validation
        if (!preg_match("/^[a-zA-Z][a-zA-Z0-9_-]{4,14}$/", $username)) {
            $errors[] = "<p class='error'>Invalid username. It must start with a letter, be 5-15 characters long, and contain only letters, numbers, underscores, or dashes.</p>";
        }

        // Email validation
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "<p class='error'>Invalid email format.</p>";
        }

        // Password validation
        if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@#$%^&*!]).{8,}$/", $password)) {
            $errors[] = "<p class='error'>Invalid password. It must be at least 8 characters long and include at least one uppercase letter, one lowercase letter, one digit, and one special character (@, #, $, %, etc.).</p>";
        }

        // Display results
        if (empty($errors)) {
            echo "<p class='success'>Login Successful</p>";
        } else {
            foreach ($errors as $error) {
                echo $error;
            }
        }
    }
    ?>
</div>

</body>
</html>
