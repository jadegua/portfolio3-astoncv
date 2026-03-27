<?php
    // Starts the session to access session variables
    session_start();
    // Destroys all data registered to a session, logging the user out
    session_destroy();
    // Redirects the user back to the home page
    header("Location: index.php");
    exit;
?>