<?php
    // Include the database connection file and start the session
    include("database.php");
    session_start();
    
    // Check if the registration form was submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Retrieve form data
        $name = $_POST['name'];
        $email = $_POST['email'];
        $passwordInput = $_POST['password'];
        // Defines a regex pattern for password
        $passwordPattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{6,}$/';
        // Validate the password against the regex pattern on the server-side
        if (!preg_match($passwordPattern, $passwordInput)) {
            // If the password doesn't meet the requirements, display an error message and stop the execution
            echo "Password must be at least 6 characters long and include uppercase, lowercase, and a number.";
            exit;
        }
        // Hash the password securely
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        // Prepare an SQL statement to insert the new user into the database
        $insertUser = $connection->prepare("INSERT INTO cvs (name, email, password) VALUES (?, ?, ?)");
        // Check if the prepare statement failed
        if (!$insertUser) {
            die("Prepare Failed") . $connection->error;
        }
        $insertUser->bind_param("sss", $name, $email, $password);
        // Execute the insert query
        if ($insertUser->execute()) {
            $success = "Registration Successful! You can now login.";
        } else {
            $error = "Error" . $insertUser->error;
        }
        // Close the statement and connection to the databse
        $insertUser->close();
        $connection->close();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="style.css"/>
    <script src="script.js"></script>
    <title>AstonCV - Register</title>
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
                    echo '<a href="register.php" class="active">Register</a>';
                    echo '<a href="login.php">Login</a>';
                }
                ?>
            </nav>
        </header>
        <main>
            <form method="POST" class="form-container">
                <h2>Register</h2>
                <?php
                    // Outputs success or error message
                    if (!empty($success)) {
                        echo "<div class='alert-success'>" . htmlspecialchars($success) . "</div>";
                    }
                    if (!empty($error)) {
                        echo "<div class='alert-error'>" . htmlspecialchars($error) . "</div>";
                    }
                ?>
                <label>Name:</label>
                <input type="text" name="name" required>
                <label>Email:</label>
                <input type="email" name="email" required>
                <label>Password:</label>
                <div>
                    <!-- Allows user to input a password, and ensures that it meets the specific requirements -->
                    <input type="password" id="password" name="password" required
                    minlength="6" pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{6,}"
                    title="At least 6 characters, including uppercase, lowercase and a number">
                    <button type="button" id="togglePassword">Show</button><br>
                </div>
                <p class="helper-text">Password must be at least 6 characters long and include uppercase, lowercase, and a number.</p>
                <button type="submit" id="register" name="register">Register</button>
            </form>
        </main>
        <footer class="footer">
        </footer>
    </body>
</html>