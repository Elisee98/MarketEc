<!DOCTYPE html>
<html>
<head>
    <title>Minimal Test</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .test { background: #f0f9ff; padding: 15px; margin: 10px 0; border-radius: 5px; }
        .error { background: #fef2f2; color: #dc2626; }
        .success { background: #f0fdf4; color: #16a34a; }
    </style>
</head>
<body>
    <h1>🔍 Minimal Loading Test</h1>
    
    <div class="test">
        <h3>1. Basic HTML Loading</h3>
        <p>✅ If you can see this, basic HTML is working</p>
    </div>

    <div class="test">
        <h3>2. JavaScript Test</h3>
        <p id="js-test">❌ JavaScript not working</p>
        <script>
            document.getElementById('js-test').innerHTML = '✅ JavaScript is working';
            console.log('✅ JavaScript console working');
        </script>
    </div>

    <div class="test">
        <h3>3. CSS Test</h3>
        <p>✅ If this box has a blue background, CSS is working</p>
    </div>

    <div class="test">
        <h3>4. PHP Test</h3>
        <?php
        echo "<p>✅ PHP is working - Current time: " . date('Y-m-d H:i:s') . "</p>";
        ?>
    </div>

    <div class="test">
        <h3>5. Database Test (Direct Connection)</h3>
        <?php
        try {
            $pdo = new PDO('mysql:host=localhost;dbname=markethub;charset=utf8mb4', 'root', '');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            $stmt = $pdo->query("SELECT COUNT(*) as count FROM products");
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            echo "<p class='success'>✅ Database connected - {$result['count']} products found</p>";
        } catch (Exception $e) {
            echo "<p class='error'>❌ Database error: " . htmlspecialchars($e->getMessage()) . "</p>";
        }
        ?>
    </div>

    <div class="test">
        <h3>6. AJAX Test</h3>
        <p id="ajax-test">⏳ Testing AJAX...</p>
        <script>
            fetch('minimal-test.php?ajax=1')
                .then(response => response.text())
                .then(data => {
                    document.getElementById('ajax-test').innerHTML = '✅ AJAX working';
                    console.log('✅ AJAX response received');
                })
                .catch(error => {
                    document.getElementById('ajax-test').innerHTML = '❌ AJAX failed: ' + error.message;
                    console.error('❌ AJAX error:', error);
                });
        </script>
    </div>

    <div class="test">
        <h3>7. Network Speed Test</h3>
        <p id="speed-test">⏳ Testing network speed...</p>
        <script>
            const startTime = performance.now();
            
            fetch('minimal-test.php?speed=1')
                .then(response => response.text())
                .then(data => {
                    const endTime = performance.now();
                    const duration = Math.round(endTime - startTime);
                    document.getElementById('speed-test').innerHTML = `✅ Network speed: ${duration}ms`;
                    
                    if (duration > 3000) {
                        document.getElementById('speed-test').innerHTML += ' ⚠️ SLOW CONNECTION DETECTED';
                        document.getElementById('speed-test').className = 'error';
                    }
                })
                .catch(error => {
                    document.getElementById('speed-test').innerHTML = '❌ Network test failed';
                });
        </script>
    </div>

    <div class="test">
        <h3>8. Browser Console Check</h3>
        <p>Press F12 and check the Console tab for any red errors</p>
        <script>
            // Check for common issues
            if (typeof jQuery === 'undefined') {
                console.log('ℹ️ jQuery not loaded (this is normal for this test)');
            }
            
            // Log browser info
            console.log('Browser:', navigator.userAgent);
            console.log('URL:', window.location.href);
            console.log('Document ready state:', document.readyState);
            
            // Monitor for errors
            window.addEventListener('error', function(e) {
                console.error('❌ JavaScript Error:', e.error);
                document.body.innerHTML += '<div class="test error"><h3>JavaScript Error Detected</h3><p>' + e.error + '</p></div>';
            });
        </script>
    </div>

    <div class="test">
        <h3>9. Page Load Test</h3>
        <p><a href="index.php" target="_blank">Test Index Page</a></p>
        <p><a href="products.php" target="_blank">Test Products Page</a></p>
        <p><a href="product.php?id=27" target="_blank">Test Product Detail</a></p>
        <p><strong>Instructions:</strong> Click each link above. If any page shows "loading..." forever, that's our problem page.</p>
    </div>

    <div class="test">
        <h3>10. Real-Time Error Monitor</h3>
        <div id="error-monitor">⏳ Monitoring for errors...</div>
        <script>
            // Monitor for any network failures
            let errorCount = 0;
            
            setInterval(() => {
                fetch('minimal-test.php?ping=1')
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Server response not OK');
                        }
                        document.getElementById('error-monitor').innerHTML = '✅ Server responding normally';
                    })
                    .catch(error => {
                        errorCount++;
                        document.getElementById('error-monitor').innerHTML = `❌ Server error detected (${errorCount} times): ${error.message}`;
                        document.getElementById('error-monitor').className = 'error';
                    });
            }, 5000); // Check every 5 seconds
        </script>
    </div>

    <?php
    // Handle AJAX requests
    if (isset($_GET['ajax']) || isset($_GET['speed']) || isset($_GET['ping'])) {
        echo "OK";
        exit;
    }
    ?>

    <script>
        // Final load confirmation
        window.addEventListener('load', function() {
            console.log('✅ Page fully loaded');
            document.body.innerHTML += '<div class="test success"><h3>✅ Page Load Complete</h3><p>This minimal test page loaded successfully.</p></div>';
        });
    </script>
</body>
</html>
