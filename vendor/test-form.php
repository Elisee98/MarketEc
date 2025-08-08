<?php
session_start();
require_once '../config/config.php';

if (!isset($_SESSION['user_id'])) {
    echo "Not logged in";
    exit;
}

if ($_POST) {
    echo "<h3>POST Data Received:</h3>";
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
    
    echo "<h3>Session Data:</h3>";
    echo "<pre>";
    echo "Session CSRF: " . ($_SESSION['csrf_token'] ?? 'NOT SET') . "\n";
    echo "Posted CSRF: " . ($_POST['csrf_token'] ?? 'NOT SET') . "\n";
    echo "User ID: " . $_SESSION['user_id'] . "\n";
    echo "User Type: " . $_SESSION['user_type'] . "\n";
    echo "</pre>";
    
    if (isset($_POST['csrf_token'])) {
        $valid = verifyCSRFToken($_POST['csrf_token']);
        echo "<h3>CSRF Validation: " . ($valid ? "VALID" : "INVALID") . "</h3>";
    }
    
    exit;
}

$token = generateCSRFToken();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Test Form</title>
</head>
<body>
    <h2>Test Form Submission</h2>
    
    <form method="POST">
        <p>Name: <input type="text" name="name" value="Test Product"></p>
        <p>Price: <input type="number" name="price" value="100"></p>
        <input type="hidden" name="csrf_token" value="<?php echo $token; ?>">
        <p><button type="submit">Submit</button></p>
    </form>
    
    <h3>Debug Info:</h3>
    <p>Generated CSRF Token: <?php echo $token; ?></p>
    <p>Session ID: <?php echo session_id(); ?></p>
    <p>User ID: <?php echo $_SESSION['user_id'] ?? 'NOT SET'; ?></p>
</body>
</html>
