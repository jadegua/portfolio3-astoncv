<?php
    // Include the database connection file and start the session
    include("database.php");
    session_start();

    // Check if the form has been submitted using the POST method
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Retrieve email and password from the submitted form
        $email = $_POST['email'];
        $password = $_POST['password'];
        // Prepare a SQL query to find the user securely using prepared statements
        $query = "SELECT id, name, password FROM cvs WHERE email = ?";
        $loginQuery = $connection->prepare($query);
        $loginQuery->bind_param("s", $email);
        // Execute the query and get the result set from the executed query
        $loginQuery->execute();
        $result = $loginQuery->get_result();

        // Check if a user with that email exists in the database
        if ($result->num_rows > 0) {
            // Fetch the users data
            $user = $result->fetch_assoc();
            // verify if the entered password matches the hashed password in the database
            if (password_verify($password, $user['password'])) {
                // If the password is correct then set the session variables to log the user in
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email'] = $user['email'];
                // Redirect the user to the home page and stop the script
                header("Location: index.php");
                exit();
            } else {
                $error = "Invalid email or password.";
            }
        } else {
            $error = "Invalid email or password.";
        }
        // Close the prepared statement
        $loginQuery->close();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="style.css"/>
    <script src="script.js"></script>
    <title>AstonCV - Login</title>
</head>
    <body>
        <header class="main-header">
            <a href="index.php" class="home-logo"><h1>AstonCV</h1></a>
            <nav class="nav-links">
                <a href="index.php">Home</a>
                <?php
                
                if(isset($_SESSION['user_id'])) {
                    // Show logged-in specific links
                    echo '<a href="editcv.php">Edit CV</a>';
                    echo '<a href="logout.php">Logout</a>';
                } else {
                    // Show public links for guests
                    echo '<a href="register.php">Register</a>';
                    echo '<a href="login.php" class="active">Login</a>';
                }
                ?>
            </nav>
        </header>
        <main>
            <form method="POST" class="form-container">
                <h2>Login</h2>
                <?php
                    // Display the error message if the login failed
                    if (!empty($error)) {
                        echo "<div class='alert-error'>" . htmlspecialchars($error) . "</div>";
                    }
                ?>
                <label>Email:</label>
                <input type="email" name="email" required>
                <label>Password:</label>
                <div>
                    <input type="password" id="password" name="password" required>
                    <button type="button" id="togglePassword">Show</button><br>
                </div>
                <button type="submit" id="submit" name="login">Login</button>
            </form>
        </main>
        <footer class="footer">
        </footer>
    <body>
</html>