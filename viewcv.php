<?php
    // Include the database connection file and start the session
    include("database.php");
    session_start();

    // Check if an ID parameter was passed in the URL
    if(!isset($_GET['id'])) {
        echo "No CV selected";
        exit;
    }
    // Get the ID from the URL
    $id = $_GET['id'];
    // Prepare a statement to fetch the CV securely
    $stmt = $connection->prepare("SELECT * FROM cvs WHERE id = ?");
    $stmt->bind_param("i", $id);
    // Execute the query and fetch the result
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    // Check if the CV was found in the database and display an error if no record matches the ID
    if (!$row) {
        echo "CV not found.";
        exit;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="style.css"/>
    <script src="script.js"></script>
    <title>AstonCV - View <?php echo htmlspecialchars($row["name"]);?></title>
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
                    echo '<a href="login.php">Login</a>';
                }
                ?>
            </nav>
        </header>
        <main>
            <div class="form-container cv-view">
                <!-- Displays a full CV retrieved from the database -->
                 <!-- Each record is outputted securely using htmlspecialchars() to prevent cross-site scripting attacks -->
                <h2><?php echo htmlspecialchars($row["name"]); ?></h2>
                <h3>Email: </h3><p><?php echo htmlspecialchars($row["email"]); ?></p>
                <h3>Key Programming Language:</h3>
                <p><?php echo htmlspecialchars($row["keyprogramming"]); ?></p>
                <h3>Profile:</h3>
                <p><?php echo htmlspecialchars($row["profile"]); ?></p>
                <h3>Education:</h3>
                <p><?php echo htmlspecialchars($row["education"]); ?></p>
                <h3>URL Links:</h3>
                <p><?php echo htmlspecialchars($row["URLlinks"]); ?></p>

                <div style="margin-top: 30px;">
                    <a href="index.php" class="view-btn">Back to Directory</a>
                </div>
            </div>
        </main>
        <footer class="footer">
        </footer>
    </body>
</html>

