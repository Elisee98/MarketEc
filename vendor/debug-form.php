<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Debug Add Product Form</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background: #f5f5f5;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .debug-section {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 15px;
            margin: 15px 0;
        }
        .debug-title {
            font-weight: bold;
            color: #495057;
            margin-bottom: 10px;
        }
        .test-button {
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            margin: 5px;
        }
        .test-button:hover {
            background: #0056b3;
        }
        .result {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
            display: none;
        }
        .error {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
        .form-tabs {
            display: flex;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            margin: 20px 0;
        }
        .form-tab {
            flex: 1;
            padding: 15px;
            background: none;
            border: none;
            cursor: pointer;
            font-weight: 500;
            color: #64748b;
            transition: all 0.2s;
        }
        .form-tab.active {
            background: white;
            color: #10b981;
            border-bottom: 3px solid #10b981;
        }
        .tab-content {
            display: none;
            padding: 20px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            min-height: 100px;
        }
        .tab-content.active {
            display: block;
        }
        .image-upload {
            border: 2px dashed #cbd5e1;
            border-radius: 8px;
            padding: 40px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        .image-upload:hover {
            border-color: #10b981;
            background: #f0fdf4;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Add Product Form Debug Tool</h1>
        
        <!-- Console Output -->
        <div class="debug-section">
            <div class="debug-title">Console Output:</div>
            <div id="console-output" style="background: #000; color: #0f0; padding: 10px; border-radius: 5px; font-family: monospace; min-height: 100px; overflow-y: auto;"></div>
        </div>

        <!-- Basic Tests -->
        <div class="debug-section">
            <div class="debug-title">Basic JavaScript Tests:</div>
            <button class="test-button" onclick="testBasicJS()">Test Basic JS</button>
            <button class="test-button" onclick="testDOMReady()">Test DOM Ready</button>
            <button class="test-button" onclick="testConsole()">Test Console</button>
            <div id="basic-result" class="result"></div>
        </div>

        <!-- Tab Functionality Test -->
        <div class="debug-section">
            <div class="debug-title">Tab Switching Test:</div>
            
            <div class="form-tabs">
                <button type="button" class="form-tab active" onclick="testSwitchTab('tab1', this)">
                    <i class="fas fa-info-circle"></i> Tab 1
                </button>
                <button type="button" class="form-tab" onclick="testSwitchTab('tab2', this)">
                    <i class="fas fa-dollar-sign"></i> Tab 2
                </button>
                <button type="button" class="form-tab" onclick="testSwitchTab('tab3', this)">
                    <i class="fas fa-images"></i> Tab 3
                </button>
            </div>

            <div id="tab1" class="tab-content active">
                <h3>Tab 1 Content</h3>
                <p>This is the first tab content.</p>
            </div>
            <div id="tab2" class="tab-content">
                <h3>Tab 2 Content</h3>
                <p>This is the second tab content.</p>
            </div>
            <div id="tab3" class="tab-content">
                <h3>Tab 3 Content</h3>
                <p>This is the third tab content.</p>
            </div>
            
            <div id="tab-result" class="result"></div>
        </div>

        <!-- Image Upload Test -->
        <div class="debug-section">
            <div class="debug-title">Image Upload Test:</div>
            
            <div class="image-upload" id="testImageUpload">
                <i class="fas fa-cloud-upload-alt" style="font-size: 2rem; color: #10b981; margin-bottom: 10px;"></i>
                <div>Click here to test image upload</div>
            </div>
            <input type="file" id="testImages" multiple accept="image/*" style="display: none;">
            
            <div id="upload-result" class="result"></div>
        </div>

        <!-- Form Submission Test -->
        <div class="debug-section">
            <div class="debug-title">Form Submission Test:</div>
            
            <form id="testForm">
                <input type="text" placeholder="Test input" style="padding: 10px; margin: 10px; border: 1px solid #ccc; border-radius: 5px;">
                <button type="submit" class="test-button">Test Submit</button>
            </form>
            
            <div id="form-result" class="result"></div>
        </div>

        <!-- Error Log -->
        <div class="debug-section">
            <div class="debug-title">Error Log:</div>
            <div id="error-log" style="background: #fff3cd; border: 1px solid #ffeaa7; padding: 10px; border-radius: 5px; min-height: 50px;"></div>
        </div>
    </div>

    <script>
        // Console capture
        const originalLog = console.log;
        const originalError = console.error;
        const consoleOutput = document.getElementById('console-output');
        const errorLog = document.getElementById('error-log');

        function addToConsole(message, type = 'log') {
            const timestamp = new Date().toLocaleTimeString();
            const color = type === 'error' ? '#ff6b6b' : '#0f0';
            consoleOutput.innerHTML += `<div style="color: ${color};">[${timestamp}] ${message}</div>`;
            consoleOutput.scrollTop = consoleOutput.scrollHeight;
        }

        function addToErrorLog(message) {
            const timestamp = new Date().toLocaleTimeString();
            errorLog.innerHTML += `<div>[${timestamp}] ${message}</div>`;
        }

        console.log = function(...args) {
            originalLog.apply(console, args);
            addToConsole(args.join(' '));
        };

        console.error = function(...args) {
            originalError.apply(console, args);
            addToConsole(args.join(' '), 'error');
            addToErrorLog(args.join(' '));
        };

        // Capture all errors
        window.addEventListener('error', function(e) {
            console.error(`JavaScript Error: ${e.message} at ${e.filename}:${e.lineno}`);
        });

        // Test functions
        function testBasicJS() {
            console.log('Testing basic JavaScript functionality...');
            try {
                const result = 2 + 2;
                console.log(`Basic math test: 2 + 2 = ${result}`);
                showResult('basic-result', 'Basic JavaScript is working!', 'success');
            } catch (e) {
                console.error('Basic JS test failed:', e.message);
                showResult('basic-result', 'Basic JavaScript failed: ' + e.message, 'error');
            }
        }

        function testDOMReady() {
            console.log('Testing DOM ready state...');
            console.log(`Document ready state: ${document.readyState}`);
            console.log(`DOM elements found: ${document.querySelectorAll('*').length}`);
            showResult('basic-result', `DOM is ${document.readyState}. Found ${document.querySelectorAll('*').length} elements.`, 'success');
        }

        function testConsole() {
            console.log('This is a test console message');
            console.error('This is a test error message');
            showResult('basic-result', 'Console test completed - check console output above', 'success');
        }

        function testSwitchTab(tabName, buttonElement) {
            console.log(`Attempting to switch to tab: ${tabName}`);
            
            try {
                // Hide all tab contents
                document.querySelectorAll('.tab-content').forEach(content => {
                    content.classList.remove('active');
                    console.log(`Hiding tab: ${content.id}`);
                });
                
                // Remove active class from all tab buttons
                document.querySelectorAll('.form-tab').forEach(button => {
                    button.classList.remove('active');
                    console.log('Removing active class from button');
                });
                
                // Show selected tab content
                const targetTab = document.getElementById(tabName);
                if (targetTab) {
                    targetTab.classList.add('active');
                    console.log(`Showing tab: ${tabName}`);
                } else {
                    throw new Error(`Tab ${tabName} not found`);
                }
                
                // Add active class to clicked button
                if (buttonElement) {
                    buttonElement.classList.add('active');
                    console.log('Added active class to button');
                } else {
                    throw new Error('Button element not provided');
                }
                
                showResult('tab-result', `Successfully switched to ${tabName}`, 'success');
                
            } catch (e) {
                console.error('Tab switching failed:', e.message);
                showResult('tab-result', 'Tab switching failed: ' + e.message, 'error');
            }
        }

        function showResult(elementId, message, type) {
            const element = document.getElementById(elementId);
            element.textContent = message;
            element.className = type === 'error' ? 'result error' : 'result';
            element.style.display = 'block';
            
            setTimeout(() => {
                element.style.display = 'none';
            }, 5000);
        }

        // DOM Ready test
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOMContentLoaded event fired');
            
            // Test image upload
            const testImageUpload = document.getElementById('testImageUpload');
            const testImages = document.getElementById('testImages');
            
            if (testImageUpload && testImages) {
                testImageUpload.addEventListener('click', function() {
                    console.log('Image upload area clicked');
                    testImages.click();
                    showResult('upload-result', 'Image upload click detected', 'success');
                });
                
                testImages.addEventListener('change', function(e) {
                    console.log(`Files selected: ${e.target.files.length}`);
                    showResult('upload-result', `${e.target.files.length} files selected`, 'success');
                });
                
                console.log('Image upload handlers attached');
            } else {
                console.error('Image upload elements not found');
            }
            
            // Test form submission
            const testForm = document.getElementById('testForm');
            if (testForm) {
                testForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    console.log('Form submission detected');
                    showResult('form-result', 'Form submission working', 'success');
                });
                console.log('Form submission handler attached');
            } else {
                console.error('Test form not found');
            }
        });

        // Initial load
        console.log('Debug script loaded');
        console.log(`User agent: ${navigator.userAgent}`);
        console.log(`Current URL: ${window.location.href}`);
    </script>
</body>
</html>
