<?php
    // Include the database connection file and start the session
    include("database.php");
    session_start();

    $error = "";
    $success = "";

    // Check if the user is logged in and redirect them to the login page if they are not logged in
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }

    // Get the user's ID from the session
    $id = $_SESSION['user_id'];

    // Fetch the user's CV data to populate the form
    $result = $connection->query("SELECT * FROM cvs WHERE id=$id");
    $row = $result->fetch_assoc();

    // Output message if the CV doesn't exist for the user's ID
    if(!$row) {
        echo "CV Not Found";
    }

    // Check if the form was submitted to update the CV
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Get the updated values from the inputted form details
        $name = $_POST['name'];
        $email = $_POST['email'];
        $keyprogramming = $_POST['keyprogramming'];
        $profile = $_POST['profile'];
        $education = $_POST['education'];
        $URLlinks = $_POST['URLlinks'];
        // Create the SQL update statement with the new data
        $sql = "UPDATE cvs SET
            name = '$name',
            email='$email',
            keyprogramming='$keyprogramming',
            profile='$profile',
            education='$education',
            URLlinks='$URLlinks'
            WHERE id=$id";
        
        // Execute the connection query
        if ($connection->query($sql)) {
            // Set the success message if the query runs sucesfully
            $success = "CV Updated Successfully!";
        } else {
            $error = "Error Updating Record: " . $connection->error;
        }
    
    // Fetch the newly updated data so the form shows the latest changes
    $result = $connection->query("SELECT * FROM cvs WHERE id=$id");
    $row = $result->fetch_assoc();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="style.css"/>
    <script src="script.js"></script>
    <title>AstonCV - Edit CV <?php echo htmlspecialchars($row["name"]);?></title>
</head>
    <body>
        <header class="main-header">
            <a href="index.php" class="home-logo"><h1>AstonCV</h1></a>
            <nav class="nav-links">
                <a href="index.php">Home</a>
                <?php
                if(isset($_SESSION['user_id'])) {
                    // Show logged-in specific links
                    echo '<a href="editcv.php" class="active">Edit CV</a>';
                    echo '<a href="logout.php">Logout</a>';
                } else {
                    // Show public links for guests
                    echo '<a href="register.php">Register</a>';
                    echo '<a href="login.php">Login</a>';
                }
                ?>
            </nav>
        </header>
        <main>
            <form method="POST" class="form-container">
                <h2><?php echo htmlspecialchars($row["name"]); ?></h2>
                <?php
                    // Outputs success or error message
                    if (!empty($success)) {
                        echo "<div class='alert-success'>" . htmlspecialchars($success) . "</div>";
                    }
                    if (!empty($error)) {
                        echo "<div class='alert-error'>" . htmlspecialchars($error) . "</div>";
                    }
                ?>
                <h3>Edit CV:</h3>
                Name:
                <input type="text" name="name" value="<?php echo $row['name']; ?>">
                Email:
                <input type="email" name="email" value="<?php echo $row['email']; ?>">
                Key Programming Langauge:
                <input type="text" name="keyprogramming" value="<?php echo $row['keyprogramming']; ?>">
                Profile:
                <textarea name="profile"><?php echo $row['profile']; ?></textarea>
                Education:
                <textarea name="education"><?php echo $row['education']; ?></textarea>
                URL Links:
                <input type="text" name="URLlinks" value="<?php echo $row['URLlinks']; ?>"><br> 
                <button type="submit"><Update CV>Save</button>
            </form>
        </main>
        <footer class="footer">
        </footer>
    </body>
</html>