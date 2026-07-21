<?php
// Start the session to handle user authentication
session_start();

// Include the database connection file
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response with their user data
    $user_id = $_SESSION['user_id'];
    $query = "SELECT * FROM users WHERE id = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user_data = $result->fetch_assoc();
    echo json_encode($user_data);
    exit;
}

// Handle the login action
if (isset($_POST['action']) && $_POST['action'] == 'login') {
    // Check if the username and password are set
    if (isset($_POST['username']) && isset($_POST['password'])) {
        // Sanitize the input fields
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

        // Prepare the SQL query to select the user
        $query = "SELECT * FROM users WHERE username = ?";
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user_data = $result->fetch_assoc();

        // Check if the user exists
        if ($user_data) {
            // Verify the password using password_verify()
            if (password_verify($password, $user_data['password'])) {
                // If the password is correct, log the user in and return a JSON response
                $_SESSION['user_id'] = $user_data['id'];
                echo json_encode(['message' => 'Login successful']);
            } else {
                // If the password is incorrect, return an error message
                echo json_encode(['message' => 'Invalid password']);
            }
        } else {
            // If the user does not exist, return an error message
            echo json_encode(['message' => 'Invalid username']);
        }
    } else {
        // If the username or password is missing, return an error message
        echo json_encode(['message' => 'Missing username or password']);
    }
}

// Handle the register action
if (isset($_POST['action']) && $_POST['action'] == 'register') {
    // Check if the username, email, and password are set
    if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
        // Sanitize the input fields
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

        // Check for duplicate usernames and emails
        $query = "SELECT * FROM users WHERE username = ? OR email = ?";
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user_data = $result->fetch_assoc();

        // If the username or email is already taken, return an error message
        if ($user_data) {
            echo json_encode(['message' => 'Username or email already taken']);
        } else {
            // Hash the password using password_hash()
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert the new user into the database
            $query = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
            $stmt = $mysqli->prepare($query);
            $stmt->bind_param("sss", $username, $email, $hashed_password);
            $stmt->execute();

            // Return a JSON response with the new user's data
            $user_id = $mysqli->insert_id;
            $query = "SELECT * FROM users WHERE id = ?";
            $stmt = $mysqli->prepare($query);
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $user_data = $result->fetch_assoc();
            echo json_encode($user_data);
        }
    } else {
        // If the username, email, or password is missing, return an error message
        echo json_encode(['message' => 'Missing username, email, or password']);
    }
}

// Handle the logout action
if (isset($_POST['action']) && $_POST['action'] == 'logout') {
    // Destroy the session to log the user out
    session_destroy();
    echo json_encode(['message' => 'Logout successful']);
}

// Handle GET requests to check the session status
if (isset($_GET['action']) && $_GET['action'] == 'check_session') {
    // Return a JSON response with the session status
    if (isset($_SESSION['user_id'])) {
        echo json_encode(['logged_in' => true]);
    } else {
        echo json_encode(['logged_in' => false]);
    }
}