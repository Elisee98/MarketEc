<?php
/**
 * MarketHub Email Test & Configuration
 * Test email functionality and view email logs
 */

require_once '../config/config.php';

$page_title = 'Email Test & Configuration';
$test_result = '';
$email_logs = '';

// Handle email test
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['test_email'])) {
    $test_email = sanitizeInput($_POST['email'] ?? '');
    
    if (!empty($test_email) && validateEmailFormat($test_email)) {
        $subject = "MarketHub Email Test - " . date('Y-m-d H:i:s');
        $message = "
            <h2>Email Test Successful!</h2>
            <p>This is a test email from MarketHub.</p>
            <p><strong>Timestamp:</strong> " . date('Y-m-d H:i:s') . "</p>
            <p><strong>Server:</strong> " . $_SERVER['SERVER_NAME'] . "</p>
            <p>If you received this email, your email configuration is working correctly.</p>
            <p>Best regards,<br>MarketHub Team</p>
        ";
        
        $result = sendEmail($test_email, $subject, $message);
        
        if ($result) {
            if (DEVELOPMENT_MODE) {
                $test_result = "✅ Email logged successfully! (Development mode - check logs below)";
            } else {
                $test_result = "✅ Email sent successfully!";
            }
        } else {
            $test_result = "❌ Email sending failed. Check configuration.";
        }
    } else {
        $test_result = "❌ Please enter a valid email address.";
    }
}

// Read email logs if in development mode
if (DEVELOPMENT_MODE) {
    $logFile = __DIR__ . '/../logs/email.log';
    if (file_exists($logFile)) {
        $email_logs = file_get_contents($logFile);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - MarketHub</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .email-container {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 2rem;
        }
        
        .email-header {
            background: linear-gradient(135deg, #2196F3, #1976D2);
            color: white;
            padding: 2rem;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .email-section {
            background: white;
            border-radius: 8px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .status-box {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        
        .status-development {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
        }
        
        .status-production {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        
        .test-result {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            font-weight: bold;
        }
        
        .test-success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        
        .test-error {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
        
        .logs-container {
            background: #1e1e1e;
            color: #ffffff;
            padding: 1.5rem;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
            line-height: 1.4;
            white-space: pre-wrap;
            max-height: 400px;
            overflow-y: auto;
        }
        
        .config-section {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        
        .form-group {
            margin-bottom: 1rem;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary {
            background: #2196F3;
            color: white;
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h1><i class="fas fa-envelope"></i> Email Test & Configuration</h1>
            <p>Test email functionality and configure SMTP settings</p>
        </div>
        
        <!-- Current Status -->
        <div class="email-section">
            <h3>Current Email Configuration</h3>
            
            <?php if (DEVELOPMENT_MODE): ?>
                <div class="status-box status-development">
                    <h4><i class="fas fa-code"></i> Development Mode</h4>
                    <p>Emails are being logged to files instead of being sent. This prevents spam during development.</p>
                    <p><strong>Log Location:</strong> <code>logs/email.log</code></p>
                </div>
            <?php else: ?>
                <div class="status-box status-production">
                    <h4><i class="fas fa-server"></i> Production Mode</h4>
                    <p>Emails will be sent using the configured SMTP settings.</p>
                </div>
            <?php endif; ?>
            
            <div class="config-section">
                <h4>Configuration Details</h4>
                <ul>
                    <li><strong>Site Name:</strong> <?php echo SITE_NAME; ?></li>
                    <li><strong>Admin Email:</strong> <?php echo ADMIN_EMAIL; ?></li>
                    <li><strong>Development Mode:</strong> <?php echo DEVELOPMENT_MODE ? 'Enabled' : 'Disabled'; ?></li>
                    <li><strong>PHP Mail Function:</strong> <?php echo function_exists('mail') ? 'Available' : 'Not Available'; ?></li>
                </ul>
            </div>
        </div>
        
        <!-- Email Test -->
        <div class="email-section">
            <h3>Test Email Functionality</h3>
            
            <?php if ($test_result): ?>
                <div class="test-result <?php echo strpos($test_result, '✅') !== false ? 'test-success' : 'test-error'; ?>">
                    <?php echo $test_result; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="email">Test Email Address:</label>
                    <input type="email" id="email" name="email" class="form-control" 
                           placeholder="Enter email address to test" required>
                </div>
                
                <button type="submit" name="test_email" class="btn btn-primary">
                    <i class="fas fa-paper-plane"></i> Send Test Email
                </button>
            </form>
        </div>
        
        <!-- SMTP Configuration Guide -->
        <div class="email-section">
            <h3>SMTP Configuration for Production</h3>
            
            <div class="config-section">
                <h4>Option 1: Configure XAMPP Sendmail (Recommended for Local Testing)</h4>
                <ol>
                    <li>Open <code>C:\xampp\sendmail\sendmail.ini</code></li>
                    <li>Configure with Gmail SMTP:
                        <pre style="background: #f8f9fa; padding: 1rem; border-radius: 5px; margin: 1rem 0;">
smtp_server=smtp.gmail.com
smtp_port=587
smtp_ssl=tls
auth_username=your-email@gmail.com
auth_password=your-app-password
force_sender=your-email@gmail.com</pre>
                    </li>
                    <li>Open <code>C:\xampp\php\php.ini</code></li>
                    <li>Find and update:
                        <pre style="background: #f8f9fa; padding: 1rem; border-radius: 5px; margin: 1rem 0;">
sendmail_path = "C:\xampp\sendmail\sendmail.exe -t"</pre>
                    </li>
                    <li>Restart Apache</li>
                </ol>
            </div>
            
            <div class="config-section">
                <h4>Option 2: Use PHPMailer (Recommended for Production)</h4>
                <p>For production environments, consider using PHPMailer library for better email handling:</p>
                <ol>
                    <li>Install PHPMailer via Composer: <code>composer require phpmailer/phpmailer</code></li>
                    <li>Update the <code>sendEmail()</code> function to use PHPMailer</li>
                    <li>Configure with your SMTP provider (Gmail, SendGrid, etc.)</li>
                </ol>
            </div>
            
            <div class="config-section">
                <h4>Option 3: Disable Email in Development</h4>
                <p>Keep <code>DEVELOPMENT_MODE = true</code> in config.php to log emails instead of sending them.</p>
                <p>This is the current setting and works well for development and testing.</p>
            </div>
        </div>
        
        <!-- Email Logs (Development Mode) -->
        <?php if (DEVELOPMENT_MODE): ?>
            <div class="email-section">
                <h3>Email Logs</h3>
                
                <?php if ($email_logs): ?>
                    <p>Recent emails logged during development:</p>
                    <div class="logs-container"><?php echo htmlspecialchars($email_logs); ?></div>
                    
                    <div style="margin-top: 1rem;">
                        <a href="?clear_logs=1" class="btn btn-secondary" 
                           onclick="return confirm('Are you sure you want to clear all email logs?')">
                            <i class="fas fa-trash"></i> Clear Logs
                        </a>
                    </div>
                <?php else: ?>
                    <p>No email logs found. Send a test email to see logs here.</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <!-- Quick Actions -->
        <div class="email-section">
            <h3>Quick Actions</h3>
            
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <a href="../index.php" class="btn btn-primary">
                    <i class="fas fa-home"></i> Go to Homepage
                </a>
                <a href="../contact.php" class="btn btn-secondary">
                    <i class="fas fa-envelope"></i> Test Contact Form
                </a>
                <a href="../register.php" class="btn btn-secondary">
                    <i class="fas fa-user-plus"></i> Test Registration
                </a>
                <a href="dashboard.php" class="btn btn-secondary">
                    <i class="fas fa-tachometer-alt"></i> Admin Dashboard
                </a>
            </div>
        </div>
    </div>
</body>
</html>

<?php
// Handle log clearing
if (isset($_GET['clear_logs']) && DEVELOPMENT_MODE) {
    $logFile = __DIR__ . '/../logs/email.log';
    if (file_exists($logFile)) {
        file_put_contents($logFile, '');
        echo "<script>alert('Email logs cleared!'); window.location.href = 'email-test.php';</script>";
    }
}
?>
