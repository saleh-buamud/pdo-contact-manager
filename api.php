<?php
// api.php - API using a ContactRepository (separates DB logic)
//
// This script implements a tiny REST-like API for the `contacts` resource.
// - GET  action=list  => returns paginated results (q,page,per_page)
// - POST action=create => creates a contact (JSON body)
// - PUT  action=update => updates a contact (JSON body)
// - DELETE action=delete => deletes a contact (id via query or JSON body)

declare(strict_types=1);
require_once __DIR__ . '/src/config.php';
require_once __DIR__ . '/src/Database.php';
require_once __DIR__ . '/src/ContactRepository.php';

header('Content-Type: application/json; charset=utf-8');

// Load config and initialize repository
$config = require __DIR__ . '/src/config.php';
$db = new Database($config['db']);
$repo = new ContactRepository($db->getConnection());

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

try {
    // LIST (with server-side search + pagination)
    if ($method === 'GET' && $action === 'list') {
        // q: search query (partial match), page, per_page
        $q = trim((string) ($_GET['q'] ?? ''));
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $per_page = (int) ($_GET['per_page'] ?? 10);
        $result = $repo->list($q, $page, $per_page);
        echo json_encode($result);
        exit;
    }

    // Read JSON body for POST/PUT/DELETE. We use php://input so our API accepts
    // application/json requests (Fetch API client uses JSON by default).
    $input = json_decode(file_get_contents('php://input'), true) ?: [];

    // CREATE
    if ($method === 'POST' && $action === 'create') {
        $name = trim($input['name'] ?? '');
        $email = trim($input['email'] ?? '') ?: null;
        $phone = trim($input['phone'] ?? '') ?: null;

        if ($name === '')
            throw new Exception('Name is required');

        $id = $repo->create($name, $email, $phone);
        echo json_encode(['success' => true, 'id' => $id]);
        exit;
    }

    // UPDATE
    if ($method === 'PUT' && $action === 'update') {
        $id = (int) ($input['id'] ?? 0);
        $name = trim($input['name'] ?? '');
        $email = trim($input['email'] ?? '') ?: null;
        $phone = trim($input['phone'] ?? '') ?: null;

        if ($id <= 0)
            throw new Exception('Invalid id');
        if ($name === '')
            throw new Exception('Name is required');

        $repo->update($id, $name, $email, $phone);
        echo json_encode(['success' => true]);
        exit;
    }

    // DELETE
    if ($method === 'DELETE' && $action === 'delete') {
        // allow id via query string or JSON body
        $id = (int) ($_GET['id'] ?? $input['id'] ?? 0);
        if ($id <= 0)
            throw new Exception('Invalid id');

        $ok = $repo->delete($id);
        echo json_encode(['success' => $ok]);
        exit;
    }

    // If we reached here, the route/method is not supported
    http_response_code(400);
    echo json_encode(['error' => 'Bad Request']);

} catch (Exception $e) {
    // Return error messages as JSON. In production, avoid returning raw
    // exception messages to clients; prefer safe, user-friendly messages.
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()]);
}
