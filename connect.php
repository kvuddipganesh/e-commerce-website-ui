<?php
// Database Connection
$servername = "localhost";
$username = "root";  // Change if needed
$password = "";      // Change if you set a password
$database = "ecommerce_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handling Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirmPassword = trim($_POST['confirmPassword']);
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];

    // Check for empty fields (additional security check)
    if (empty($username) || empty($email) || empty($password) || empty($confirmPassword) || empty($gender) || empty($dob)) {
        die("All fields are required.");
    }

    // Check if passwords match
    if ($password !== $confirmPassword) {
        die("Error: Passwords do not match.");
    }

    // Hash the password for security
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // Check if email already exists
    $emailCheckQuery = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($emailCheckQuery);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        die("Error: Email is already registered. <a href='registration_form.html'>Try Again</a>");
    }
    $stmt->close();

    // Insert new user into the database
    $insertQuery = "INSERT INTO users (username, email, password, gender, dob) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insertQuery);
    $stmt->bind_param("sssss", $username, $email, $hashedPassword, $gender, $dob);

    if ($stmt->execute()) {
        echo "Registration successful! <a href='login_form.html'>Login Here</a>";
    } else {
        echo "Error: " . $conn->error;
    }

    $stmt->close();
}

// Close database connection
$conn->close();
?>
