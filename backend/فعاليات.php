<?php

require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get user role
$userRole = $_SESSION['user_role'];

// Check if user is admin
$isAdmin = $userRole === 'admin';

// Get input data
$inputData = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Validate and sanitize input
    $id = filter_var($inputData['id'] ?? null, FILTER_VALIDATE_INT);

    // Check if id is provided
    if (!$id) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Prepare SQL query
    $stmt = $pdo->prepare('SELECT * FROM فعاليات WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Fetch data
    $data = $stmt->fetch();

    // Check if data exists
    if (!$data) {
        http_response_code(404);
        echo json_encode(array('error' => 'Not found'));
        exit;
    }

    // Output data
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($data);
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize input
    $name = filter_var($inputData['name'] ?? null, FILTER_SANITIZE_STRING);
    $description = filter_var($inputData['description'] ?? null, FILTER_SANITIZE_STRING);

    // Check if name and description are provided
    if (!$name || !$description) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Prepare SQL query
    $stmt = $pdo->prepare('INSERT INTO فعاليات (name, description) VALUES (:name, :description)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->execute();

    // Output data
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Created successfully'));
} elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Validate and sanitize input
    $id = filter_var($inputData['id'] ?? null, FILTER_VALIDATE_INT);
    $name = filter_var($inputData['name'] ?? null, FILTER_SANITIZE_STRING);
    $description = filter_var($inputData['description'] ?? null, FILTER_SANITIZE_STRING);

    // Check if id, name, and description are provided
    if (!$id || !$name || !$description) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Check if user is admin
    if (!$isAdmin) {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Prepare SQL query
    $stmt = $pdo->prepare('UPDATE فعاليات SET name = :name, description = :description WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->execute();

    // Output data
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Updated successfully'));
} elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Validate and sanitize input
    $id = filter_var($inputData['id'] ?? null, FILTER_VALIDATE_INT);

    // Check if id is provided
    if (!$id) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Check if user is admin
    if (!$isAdmin) {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Prepare SQL query
    $stmt = $pdo->prepare('DELETE FROM فعاليات WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Output data
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Deleted successfully'));
} else {
    http_response_code(405);
    echo json_encode(array('error' => 'Method not allowed'));
}