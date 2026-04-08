<?php
// Simple front controller / router
// Usage: index.php?r=aboutus/aboutus or index.php?r=membership
// This router maps a small set of allowed routes to existing PHP files.

$allowed = [
    'index' => 'index/index.php',
    'aboutus' => 'aboutus/aboutus.php',
    'dining' => 'dining/dining.php',
    'membership' => 'membership/membership.php',
    'profile' => 'profile/profile.php',
    'login' => 'login.php',
    'logout' => 'logout.php',
    'changepwd' => 'profile/changepwd.php',
    // Dynamic movie routes - all redirect to single movie.php with ID parameter
    'movie' => 'movies/movie.php', // Base movie route
    'movie-stree2' => 'movies/movie.php?id=stree2',
    'movie-veerzaara' => 'movies/movie.php?id=veerzaara',
    'movie-yudhra' => 'movies/movie.php?id=yudhra',
    'movie-pushpa2' => 'movies/movie.php?id=pushpa2',
    // Legacy routes for backward compatibility
    'movies/stree2' => 'movies/movie.php?id=stree2',
    'movies/veerzaara' => 'movies/movie.php?id=veerzaara',
    'movies/yudhra' => 'movies/movie.php?id=yudhra',
    // Booking flow
    'book' => 'book/book.php',
    'seat' => 'book/seat.php',
    'food' => 'book/food.php',
    'final' => 'book/final.php',
    'payment' => 'payment/payment.php',
    'payment1' => 'payment/payment1.php',
    'payment2' => 'payment/payment2.php',
    // User management
    'create-user' => 'user/create_user.php',
    'otp' => 'user/otp.php',
    'forgot' => 'forgot/forgot.php',
    // add more explicit mappings here as you migrate pages
];

$r = isset($_GET['r']) ? trim($_GET['r'], " /\t\n\r") : 'index';

// Normalize key for lookup (case-insensitive keys)
$key = array_keys(array_filter($allowed, function($v, $k) use ($r){ return strtolower($k) === strtolower($r); }, ARRAY_FILTER_USE_BOTH));
$key = $key ? $key[0] : null;

if ($key && isset($allowed[$key])) {
    $target = $allowed[$key];
    
    // Check if target contains query string (for dynamic movie routes)
    if (strpos($target, '?') !== false) {
        list($file, $queryString) = explode('?', $target, 2);
        // Parse query string and add to $_GET
        parse_str($queryString, $params);
        foreach ($params as $k => $v) {
            $_GET[$k] = $v;
        }
        $target = $file;
    }
    
    if (file_exists($target)) {
        require $target;
        exit;
    }
}

// Fallback: try to treat r as a direct path to a php file (sanitized)
$candidate = str_replace(['..', "\\"], '', $r) . '.php';
if (file_exists($candidate)) {
    require $candidate;
    exit;
}

http_response_code(404);
echo "<h1>404 Not Found</h1><p>The requested page was not found.</p>";

?>
