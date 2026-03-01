<?php
// Central Router File
// File: index.php
session_start();
require_once 'config.php';

// Simple Router
$request = $_SERVER['REQUEST_URI'];
// Remove the base path to get the actual route
// E.g., if hosted at http://localhost/php-app/
$base_path = '/php-app/';
$route = str_replace($base_path, '/', parse_url($request, PHP_URL_PATH));

// Default to home if route is empty
if ($route === '/' || $route === '') {
    $route = '/home';
}

// Basic Routing Logic
switch ($route) {
    case '/home':
    case '/index':
        require __DIR__ . '/views/home.php';
        break;
        
    case '/about':
        require __DIR__ . '/views/about.php';
        break;
        
    case '/faq':
        require __DIR__ . '/views/faq.php';
        break;
        
    case '/ask-question':
        require __DIR__ . '/views/ask-question.php';
        break;
        
    case '/process-question':
        require __DIR__ . '/backend/process-question.php';
        break;
        
    case '/fatwa':
        // example: /fatwa?id=FG-2026-0012
        require __DIR__ . '/views/fatwa-detail.php';
        break;

    // --- Admin Routes ---
    case '/admin':
    case '/admin/dashboard':
        require __DIR__ . '/views/admin-dashboard.php';
        break;
        
    case '/admin/security':
        require __DIR__ . '/views/admin-security.php';
        break;
        
    // --- AI Drafting Endpoint ---
    case '/admin/generate-draft':
        require __DIR__ . '/backend/ai-drafter.php';
        break;

    default:
        http_response_code(404);
        echo "<div style='text-align:center; padding:50px; font-family:sans-serif;'>";
        echo "<h1>404 - Page Not Found</h1>";
        echo "<a href='" . APP_URL . "'>Go Back Home</a>";
        echo "</div>";
        break;
}
