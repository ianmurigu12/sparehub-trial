<?php
// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate input fields
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    // Validate username
    if (empty($username)) {
        $error = "Username is required";
    } elseif (!preg_match("/^[a-zA-Z0-9_]*$/", $username)) {
        $error = "Only letters, numbers, and underscores allowed in username";
    }

    // Validate email
    elseif (empty($email)) {
        $error = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format";
    }

    // Validate password
    elseif (empty($password)) {
        $error = "Password is required";
    }

    // If no errors, proceed with registration
    else {
        // Connect to your database (replace placeholders with your actual database credentials)
        $servername = "localhost";
        $db_username = "your_username";
        $db_password = "your_password";
        $dbname = "your_database_name";

        // Create connection
        $conn = new mysqli($servername, $db_username, $db_password, $dbname);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Hash the password before saving to database (for security)
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Prepare SQL statement to insert user data into the database
        $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $username, $email, $hashed_password);

        // Execute the SQL statement
        if ($stmt->execute() === TRUE) {
            // Registration successful
            header("Location: login.html"); // Redirect to login page
            exit();
        } else {
            // Error in SQL execution
            $error = "Error: " . $sql . "<br>" . $conn->error;
        }

        // Close database connection
        $stmt->close();
        $conn->close();
    }
}
?>
