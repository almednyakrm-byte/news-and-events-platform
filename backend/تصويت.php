<?php

require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = [
    '/voting' => [
        'GET' => function() {
            // Get all voting data
            $stmt = $pdo->prepare('SELECT * FROM voting');
            $stmt->execute();
            $votingData = $stmt->fetchAll(PDO::FETCH_ASSOC);
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($votingData);
        },
        'POST' => function() {
            // Validate input data
            if (!isset($input['title']) || !isset($input['description'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Invalid input data']);
                exit;
            }

            // Sanitize input data
            $title = htmlspecialchars($input['title']);
            $description = htmlspecialchars($input['description']);

            // Insert new voting data
            $stmt = $pdo->prepare('INSERT INTO voting (title, description) VALUES (:title, :description)');
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':description', $description);
            $stmt->execute();

            http_response_code(201);
            header('Content-Type: application/json');
            echo json_encode(['message' => 'Voting created successfully']);
        }
    ],
    '/voting/{id}' => [
        'GET' => function($id) {
            // Validate input data
            if (!is_numeric($id)) {
                http_response_code(400);
                echo json_encode(['error' => 'Invalid input data']);
                exit;
            }

            // Get voting data by ID
            $stmt = $pdo->prepare('SELECT * FROM voting WHERE id = :id');
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            $votingData = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$votingData) {
                http_response_code(404);
                echo json_encode(['error' => 'Voting not found']);
                exit;
            }

            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($votingData);
        },
        'PUT' => function($id) {
            // Validate input data
            if (!is_numeric($id)) {
                http_response_code(400);
                echo json_encode(['error' => 'Invalid input data']);
                exit;
            }

            // Check if user is admin
            if ($_SESSION['user_role'] !== 'admin') {
                http_response_code(403);
                echo json_encode(['error' => 'Forbidden']);
                exit;
            }

            // Validate input data
            if (!isset($input['title']) || !isset($input['description'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Invalid input data']);
                exit;
            }

            // Sanitize input data
            $title = htmlspecialchars($input['title']);
            $description = htmlspecialchars($input['description']);

            // Update voting data
            $stmt = $pdo->prepare('UPDATE voting SET title = :title, description = :description WHERE id = :id');
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':description', $description);
            $stmt->execute();

            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode(['message' => 'Voting updated successfully']);
        },
        'DELETE' => function($id) {
            // Validate input data
            if (!is_numeric($id)) {
                http_response_code(400);
                echo json_encode(['error' => 'Invalid input data']);
                exit;
            }

            // Check if user is admin
            if ($_SESSION['user_role'] !== 'admin') {
                http_response_code(403);
                echo json_encode(['error' => 'Forbidden']);
                exit;
            }

            // Delete voting data
            $stmt = $pdo->prepare('DELETE FROM voting WHERE id = :id');
            $stmt->bindParam(':id', $id);
            $stmt->execute();

            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode(['message' => 'Voting deleted successfully']);
        }
    ]
];

// Get route and method
$route = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

// Get route parameters
$matches = [];
preg_match('/\/voting\/(\d+)/', $route, $matches);
$id = $matches[1];

// Call route function
if (isset($routes[$route][$method])) {
    $routes[$route][$method]($id);
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}