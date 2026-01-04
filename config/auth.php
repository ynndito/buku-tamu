<?php
/**
 * Authentication Helper Functions
 */

/**
 * Check if user is logged in as admin
 * @return bool
 */
function isAdminLoggedIn() {
    session_start();
    return isset($_SESSION['logged_in']) && 
           $_SESSION['logged_in'] === true && 
           isset($_SESSION['role']) && 
           $_SESSION['role'] === 'admin';
}

/**
 * Require admin authentication
 * Redirects to login if not authenticated
 */
function requireAdminAuth() {
    if (!isAdminLoggedIn()) {
        http_response_code(401);
        if (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Unauthorized'
            ]);
        } else {
            header('Location: ../login.html');
        }
        exit;
    }
}
?>



