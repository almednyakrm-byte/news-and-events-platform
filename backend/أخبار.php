<?php
require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Check if user is logged in
if (!$userID) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Handle GET request
if ($method === 'GET') {
    $stmt = $pdo->prepare('SELECT * FROM أخبار');
    $stmt->execute();
    $news = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($news);
    exit;
}

// Handle POST request
if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    // Validate input
    if (!isset($input['title']) || !isset($input['content'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request']);
        exit;
    }
    
    // Sanitize input
    $title = htmlspecialchars($input['title']);
    $content = htmlspecialchars($input['content']);

    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Insert news
    $stmt = $pdo->prepare('INSERT INTO أخبار (title, content, author_id) VALUES (:title, :content, :author_id)');
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':content', $content);
    $stmt->bindParam(':author_id', $userID);
    $stmt->execute();
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'News created successfully']);
    exit;
}

// Handle PUT request
if ($method === 'PUT') {
    $input = json_decode(file_get_contents('php://input'), true);
    // Validate input
    if (!isset($input['id']) || !isset($input['title']) || !isset($input['content'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request']);
        exit;
    }
    
    // Sanitize input
    $id = htmlspecialchars($input['id']);
    $title = htmlspecialchars($input['title']);
    $content = htmlspecialchars($input['content']);

    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Update news
    $stmt = $pdo->prepare('UPDATE أخبار SET title = :title, content = :content WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':content', $content);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'News updated successfully']);
    exit;
}

// Handle DELETE request
if ($method === 'DELETE') {
    $input = json_decode(file_get_contents('php://input'), true);
    // Validate input
    if (!isset($input['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request']);
        exit;
    }
    
    // Sanitize input
    $id = htmlspecialchars($input['id']);

    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Delete news
    $stmt = $pdo->prepare('DELETE FROM أخبار WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'News deleted successfully']);
    exit;
}