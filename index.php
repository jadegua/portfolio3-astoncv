<?php
    // Include the database connection file and start the session
    include("database.php");
    session_start();
    // Check if the user has submitted a search query
    if (!empty($_GET["search"])) {
        // Add wildcards to the search term
        $search = "%" . $_GET["search"] . "%";
        // Use a prepared statement to prevent SQL injection attacks
        $sql = $connection->prepare("SELECT id, name, email, keyprogramming FROM cvs
                WHERE name LIKE ? OR keyprogramming LIKE ?");
        // Bind the search term to both placeholders
        $sql->bind_param("ss", $search, $search);
        // Execute the search query and store the result
        $sql->execute();
        $result = $sql->get_result();
    } else {
        // If no search query is present, fetch all CVs from the database
        $result = $connection->query("SELECT id, name, email, keyprogramming FROM cvs");
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="style.css"/>
    <script src="script.js"></script>
    <title>AstonCV - Home</title>
</head>
    <body>
        <header class="main-header">
            <a href="index.php" class="home-logo"><h1>AstonCV</h1></a>
            <nav class="nav-links">
                <a href="index.php" class="active">Home</a>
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
            <div class="search-container">
                <h2>Programmer CV Directory</h2>                
                <form method="GET" class="search-form">
                    <input type="text" id="search-input" name="search" placeholder="Search by name or key programming language">
                    <button type="submit">Find CVs</button>
                </form>
            </div>

            <p class="info-text"><?php echo $result->num_rows; ?> CV(s) Found</p>

            <div class="cv-container">
            <?php
            if ($result->num_rows > 0) {
                // Loop through each row in the result set
                while ($row = $result->fetch_assoc()) {
                    // Generate a card for each CV
                    echo '<div class="cv-card">';
                    // Use htmlspecialchars to prevent Cross-Site Scripting injections
                    echo '<h3>' . htmlspecialchars($row['name']) . '</h3>';
                    echo '<p><strong>Email:</strong> ' . htmlspecialchars($row['email']) . '</p>';
                    echo '<p><strong>Key Programming Language:</strong> ' . htmlspecialchars($row['keyprogramming']) . '</p>';
                    // Link to the detailed view page, which passes the specific ID for the CV in the URL
                    echo '<a class="view-btn" href="viewcv.php?id=' . $row["id"] . '">View CV</a>';
                    echo '</div>';
                }
            } else {
                echo "<p>No CVs Found.</p>";
            }
            ?>
            </div>
        </main>
        <footer class="footer">
        </footer>
    </body>
</html>