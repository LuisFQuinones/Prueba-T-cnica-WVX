<?php
session_start();

// CORS Headers
header('Access-Control-Allow-Origin: http://localhost:3000');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
header('Access-Control-Allow-Credentials: true');
header('Content-Type: application/json; charset=utf-8');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Load dependencies
require_once '../config/database.php';
require_once '../models/Product.php';
require_once '../models/User.php';

// Get request method and URI
$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];
$path = parse_url($uri, PHP_URL_PATH);
$path = str_replace('/api', '', $path);
$segments = explode('/', trim($path, '/'));

// Database connection
try {
    $database = new Database();
    $db = $database->getConnection();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed']);
    exit();
}

// Initialize models
$productModel = new Product($db);
$userModel = new User($db);

// Helper function to get JSON input
function getJsonInput() {
    return json_decode(file_get_contents('php://input'), true);
}

// Helper function to send JSON response
function sendResponse($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data);
    exit();
}

// Authentication check for protected routes
function requireAuth() {
    if (!isset($_SESSION['user_id'])) {
        sendResponse(['error' => 'Authentication required'], 401);
    }
    return $_SESSION['username'];
}

// Routes
try {
    switch ($segments[0]) {
        case 'auth':
            if ($method === 'POST' && $segments[1] === 'login') {
                $input = getJsonInput();
                if (!$input || !isset($input['username']) || !isset($input['password'])) {
                    sendResponse(['error' => 'Username and password required'], 400);
                }
                
                $user = $userModel->authenticate($input['username'], $input['password']);
                if ($user) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    sendResponse(['message' => 'Login successful', 'user' => $user['username']]);
                } else {
                    sendResponse(['error' => 'Invalid credentials'], 401);
                }
            } elseif ($method === 'POST' && $segments[1] === 'register') {
                $input = getJsonInput();
                if (!$input || !isset($input['username']) || !isset($input['password'])) {
                    sendResponse(['error' => 'Username and password required'], 400);
                }
                
                $userId = $userModel->register($input['username'], $input['password']);
                if ($userId) {
                    $_SESSION['user_id'] = $userId;
                    $_SESSION['username'] = $input['username'];
                    sendResponse(['message' => 'Registration successful', 'user' => $input['username']], 201);
                } else {
                    sendResponse(['error' => 'Registration failed. Username may already exist.'], 400);
                }
            } elseif ($method === 'POST' && $segments[1] === 'logout') {
                session_destroy();
                sendResponse(['message' => 'Logout successful']);
            } elseif ($method === 'GET' && $segments[1] === 'check') {
                if (isset($_SESSION['user_id'])) {
                    sendResponse(['authenticated' => true, 'user' => $_SESSION['username']]);
                } else {
                    sendResponse(['authenticated' => false]);
                }
            }
            break;

        case 'products':
            if ($method === 'GET' && empty($segments[1])) {
                // GET /api/products - List all products
                $products = $productModel->getAll();
                sendResponse($products);
                
            } elseif ($method === 'GET' && !empty($segments[1])) {
                // GET /api/products/{id} - Get single product
                $product = $productModel->getById($segments[1]);
                if ($product) {
                    sendResponse($product);
                } else {
                    sendResponse(['error' => 'Product not found'], 404);
                }
                
            } elseif ($method === 'POST') {
                // POST /api/products - Create product
                $username = requireAuth();
                $input = getJsonInput();
                
                if (!$input || !isset($input['nombre']) || !isset($input['precio'])) {
                    sendResponse(['error' => 'Name and price are required'], 400);
                }
                
                $productId = $productModel->create($input['nombre'], $input['precio'], $username);
                if ($productId) {
                    $product = $productModel->getById($productId);
                    sendResponse($product, 201);
                } else {
                    sendResponse(['error' => 'Failed to create product'], 500);
                }
                
            } elseif ($method === 'PUT' && !empty($segments[1])) {
                // PUT /api/products/{id} - Update product
                $username = requireAuth();
                $input = getJsonInput();
                
                if (!$input || !isset($input['nombre']) || !isset($input['precio'])) {
                    sendResponse(['error' => 'Name and price are required'], 400);
                }
                
                $success = $productModel->update($segments[1], $input['nombre'], $input['precio'], $username);
                if ($success) {
                    $product = $productModel->getById($segments[1]);
                    sendResponse($product);
                } else {
                    sendResponse(['error' => 'Failed to update product'], 500);
                }
                
            } elseif ($method === 'DELETE' && !empty($segments[1])) {
                // DELETE /api/products/{id} - Delete product
                requireAuth();
                $success = $productModel->delete($segments[1]);
                if ($success) {
                    sendResponse(['message' => 'Product deleted successfully']);
                } else {
                    sendResponse(['error' => 'Failed to delete product'], 500);
                }
            }
            break;

        default:
            sendResponse(['error' => 'Endpoint not found'], 404);
    }
} catch (Exception $e) {
    error_log("API Error: " . $e->getMessage());
    sendResponse(['error' => 'Internal server error'], 500);
}
