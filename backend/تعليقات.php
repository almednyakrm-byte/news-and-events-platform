<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    '/comments' => array(
        'GET' => function() {
            // Get all comments
            $stmt = $pdo->prepare("SELECT * FROM تعليقات");
            $stmt->execute();
            $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($comments);
        },
        'POST' => function() {
            // Validate input
            if (!isset($input['content']) || empty($input['content'])) {
                http_response_code(400);
                echo json_encode(array('error' => 'Invalid input'));
                exit;
            }

            // Sanitize input
            $content = htmlspecialchars($input['content']);

            // Insert comment
            $stmt = $pdo->prepare("INSERT INTO تعليقات (content, user_id) VALUES (:content, :user_id)");
            $stmt->bindParam(':content', $content);
            $stmt->bindParam(':user_id', $_SESSION['user_id']);
            $stmt->execute();

            http_response_code(201);
            header('Content-Type: application/json');
            echo json_encode(array('message' => 'Comment created successfully'));
        }
    ),
    '/comments/:id' => array(
        'GET' => function($id) {
            // Get comment by ID
            $stmt = $pdo->prepare("SELECT * FROM تعليقات WHERE id = :id");
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            $comment = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$comment) {
                http_response_code(404);
                echo json_encode(array('error' => 'Comment not found'));
                exit;
            }

            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($comment);
        },
        'PUT' => function($id) {
            // Validate input
            if (!isset($input['content']) || empty($input['content'])) {
                http_response_code(400);
                echo json_encode(array('error' => 'Invalid input'));
                exit;
            }

            // Sanitize input
            $content = htmlspecialchars($input['content']);

            // Check if user is admin
            if ($_SESSION['role'] !== 'admin') {
                http_response_code(403);
                echo json_encode(array('error' => 'Forbidden'));
                exit;
            }

            // Update comment
            $stmt = $pdo->prepare("UPDATE تعليقات SET content = :content WHERE id = :id");
            $stmt->bindParam(':content', $content);
            $stmt->bindParam(':id', $id);
            $stmt->execute();

            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode(array('message' => 'Comment updated successfully'));
        },
        'DELETE' => function($id) {
            // Check if user is admin
            if ($_SESSION['role'] !== 'admin') {
                http_response_code(403);
                echo json_encode(array('error' => 'Forbidden'));
                exit;
            }

            // Delete comment
            $stmt = $pdo->prepare("DELETE FROM تعليقات WHERE id = :id");
            $stmt->bindParam(':id', $id);
            $stmt->execute();

            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode(array('message' => 'Comment deleted successfully'));
        }
    )
);

// Get route
$route = explode('/', $_SERVER['REQUEST_URI']);
array_shift($route); // Remove empty string
array_shift($route); // Remove 'تعليقات'

// Get method
$method = $_SERVER['REQUEST_METHOD'];

// Get ID (if applicable)
$id = null;
if (count($route) > 0) {
    $id = $route[0];
}

// Get route handler
if (isset($routes['/' . implode('/', $route)]) && isset($routes['/' . implode('/', $route)][$method])) {
    $handler = $routes['/' . implode('/', $route)][$method];
    if ($id) {
        $handler($id);
    } else {
        $handler();
    }
} else {
    http_response_code(404);
    echo json_encode(array('error' => 'Not found'));
}


Note: This code assumes that you have already set up a PDO connection in your `db.php` file. Also, this code does not handle any potential errors that may occur during database operations. You should add proper error handling to make this code more robust.