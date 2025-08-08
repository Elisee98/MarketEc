<?php
/**
 * MarketHub Vendor Registration
 * Multi-Vendor E-Commerce Platform
 */

require_once '../config/config.php';

$page_title = 'Become a Vendor';
$error_message = '';
$success_message = '';

// Redirect if already logged in as vendor
if (isLoggedIn() && hasRole('vendor')) {
    redirect('../vendor/dashboard.php');
}

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error_message = 'Invalid security token. Please try again.';
    } else {
        // Personal Information
        $username = sanitizeInput($_POST['username'] ?? '');
        $email = sanitizeInput($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        $first_name = sanitizeInput($_POST['first_name'] ?? '');
        $last_name = sanitizeInput($_POST['last_name'] ?? '');
        $phone = sanitizeInput($_POST['phone'] ?? '');
        
        // Store Information
        $store_name = sanitizeInput($_POST['store_name'] ?? '');
        $store_description = sanitizeInput($_POST['store_description'] ?? '');
        $business_license = sanitizeInput($_POST['business_license'] ?? '');
        $tax_id = sanitizeInput($_POST['tax_id'] ?? '');
        $address = sanitizeInput($_POST['address'] ?? '');
        $city = sanitizeInput($_POST['city'] ?? '');
        $state = sanitizeInput($_POST['state'] ?? '');
        $postal_code = sanitizeInput($_POST['postal_code'] ?? '');
        $store_phone = sanitizeInput($_POST['store_phone'] ?? '');
        $store_email = sanitizeInput($_POST['store_email'] ?? '');
        $website = sanitizeInput($_POST['website'] ?? '');
        
        try {
            // Validate user data
            $user_data = [
                'username' => $username,
                'email' => $email,
                'password' => $password,
                'first_name' => $first_name,
                'last_name' => $last_name,
                'phone' => $phone
            ];
            
            $user_errors = validateUserRegistration($user_data);
            
            // Validate store data
            $store_data = [
                'store_name' => $store_name,
                'store_description' => $store_description,
                'business_license' => $business_license,
                'address' => $address,
                'city' => $city,
                'phone' => $store_phone,
                'email' => $store_email,
                'website' => $website
            ];
            
            $store_errors = validateVendorStore($store_data);
            
            // Check password confirmation
            if ($password !== $confirm_password) {
                $user_errors['confirm_password'] = 'Passwords do not match';
            }
            
            $all_errors = array_merge($user_errors, $store_errors);
            
            if (!empty($all_errors)) {
                $error_message = 'Please fix the following errors: ' . implode(', ', $all_errors);
            } else {
                // Start transaction
                $database->beginTransaction();
                
                try {
                    // Register user as vendor
                    $user_id = registerUser($username, $email, $password, $first_name, $last_name, $phone, 'vendor');
                    
                    // Create vendor store
                    $store_sql = "INSERT INTO vendor_stores 
                                  (vendor_id, store_name, store_description, business_license, tax_id, 
                                   address, city, state, postal_code, phone, email, website, status, created_at) 
                                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())";
                    
                    $store_params = [
                        $user_id, $store_name, $store_description, $business_license, $tax_id,
                        $address, $city, $state, $postal_code, $store_phone, $store_email, $website
                    ];
                    
                    $database->execute($store_sql, $store_params);
                    
                    // Commit transaction
                    $database->commit();
                    
                    // Send notification emails
                    $subject = "Vendor Application Received - Pending Admin Approval";
                    $message = "
                        <h2>Vendor Application Received</h2>
                        <p>Dear $first_name,</p>
                        <p>Thank you for applying to become a vendor on MarketHub. Your application has been received and is currently pending admin approval.</p>
                        <p><strong>Application Details:</strong></p>
                        <ul>
                            <li>Store Name: $store_name</li>
                            <li>Business License: $business_license</li>
                            <li>Location: $city, $state</li>
                            <li>Application Date: " . date('Y-m-d H:i:s') . "</li>
                            <li>Status: Pending Admin Approval</li>
                        </ul>
                        <p><strong>What happens next?</strong></p>
                        <ul>
                            <li>Our admin team will review your application within 24-48 hours</li>
                            <li>We may contact you if additional information is needed</li>
                            <li>You will receive an email notification once approved</li>
                            <li>After approval, you can login and start adding products</li>
                        </ul>
                        <p>Thank you for your patience!<br>The MarketHub Team</p>
                    ";

                    sendEmail($email, $subject, $message);
                    
                    // Notify admin
                    $admin_subject = "New Vendor Application - Approval Required";
                    $admin_message = "
                        <h2>New Vendor Application - Approval Required</h2>
                        <p>A new vendor has applied to join MarketHub and requires approval:</p>
                        <p><strong>Vendor Details:</strong></p>
                        <ul>
                            <li>Name: $first_name $last_name</li>
                            <li>Username: $username</li>
                            <li>Email: $email</li>
                            <li>Phone: $phone</li>
                            <li>Store Name: $store_name</li>
                            <li>Business License: $business_license</li>
                            <li>Tax ID: $tax_id</li>
                            <li>Location: $city, $state $postal_code</li>
                            <li>Store Phone: $store_phone</li>
                            <li>Store Email: $store_email</li>
                            <li>Website: $website</li>
                            <li>Application Date: " . date('Y-m-d H:i:s') . "</li>
                        </ul>
                        <p><strong>Store Description:</strong></p>
                        <p>$store_description</p>
                        <p><a href='" . SITE_URL . "admin/user-management.php' style='background: #2E7D32; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px;'>Review Application</a></p>
                    ";

                    sendEmail(ADMIN_EMAIL, $admin_subject, $admin_message);

                    $success_message = 'Your vendor application has been submitted successfully! Your account is pending admin approval. You will receive an email notification once approved.';
                    
                } catch (Exception $e) {
                    $database->rollback();
                    throw $e;
                }
            }
            
        } catch (Exception $e) {
            $error_message = $e->getMessage();
        }
    }
}

require_once '../includes/header.php';
?>

<div class="container" style="max-width: 800px; margin: 2rem auto; padding: 2rem;">
    <!-- Header Section -->
    <div class="text-center mb-3">
        <h1 style="color: var(--primary-green);">Become a Vendor</h1>
        <p style="color: var(--dark-gray); font-size: 1.1rem;">Join MarketHub and start selling your products to customers across Musanze District</p>
    </div>
    
    <!-- Benefits Section -->
    <div class="card mb-3">
        <div class="card-body">
            <h3 style="color: var(--primary-green); margin-bottom: 1rem;">Why Sell on MarketHub?</h3>
            <div class="row">
                <div class="col-4 text-center">
                    <i class="fas fa-users" style="font-size: 2rem; color: var(--primary-green); margin-bottom: 0.5rem;"></i>
                    <h6>Reach More Customers</h6>
                    <p style="font-size: 0.9rem; color: var(--dark-gray);">Access thousands of potential customers in your area</p>
                </div>
                <div class="col-4 text-center">
                    <i class="fas fa-chart-line" style="font-size: 2rem; color: var(--primary-green); margin-bottom: 0.5rem;"></i>
                    <h6>Grow Your Business</h6>
                    <p style="font-size: 0.9rem; color: var(--dark-gray);">Use our tools and analytics to expand your reach</p>
                </div>
                <div class="col-4 text-center">
                    <i class="fas fa-handshake" style="font-size: 2rem; color: var(--primary-green); margin-bottom: 0.5rem;"></i>
                    <h6>Easy Management</h6>
                    <p style="font-size: 0.9rem; color: var(--dark-gray);">Simple tools to manage products, orders, and customers</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Registration Form -->
    <div class="card">
        <div class="card-header">
            <h3 style="margin-bottom: 0;">Vendor Registration</h3>
        </div>
        
        <div class="card-body">
            <?php if ($error_message): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success_message): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success_message); ?>
                    <div style="margin-top: 1rem;">
                        <a href="../login.php" class="btn btn-primary">Login to Your Account</a>
                    </div>
                </div>
            <?php else: ?>
            
            <form method="POST" action="" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                
                <!-- Personal Information Section -->
                <h4 style="color: var(--primary-green); margin-bottom: 1rem; border-bottom: 2px solid var(--light-gray); padding-bottom: 0.5rem;">
                    <i class="fas fa-user"></i> Personal Information
                </h4>
                
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label for="first_name" class="form-label">First Name *</label>
                            <input type="text" id="first_name" name="first_name" class="form-control" 
                                   value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>" required>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label for="last_name" class="form-label">Last Name *</label>
                            <input type="text" id="last_name" name="last_name" class="form-control" 
                                   value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>" required>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label for="username" class="form-label">Username *</label>
                            <input type="text" id="username" name="username" class="form-control" 
                                   value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" required>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" id="email" name="email" class="form-control" 
                                   value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label for="password" class="form-label">Password *</label>
                            <input type="password" id="password" name="password" class="form-control" required>
                            <small class="text-muted">Minimum 6 characters</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label for="confirm_password" class="form-label">Confirm Password *</label>
                            <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input type="tel" id="phone" name="phone" class="form-control" 
                           placeholder="+250 788 123 456" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                </div>
                
                <!-- Store Information Section -->
                <h4 style="color: var(--primary-green); margin: 2rem 0 1rem 0; border-bottom: 2px solid var(--light-gray); padding-bottom: 0.5rem;">
                    <i class="fas fa-store"></i> Store Information
                </h4>
                
                <div class="form-group">
                    <label for="store_name" class="form-label">Store Name *</label>
                    <input type="text" id="store_name" name="store_name" class="form-control" 
                           value="<?php echo htmlspecialchars($_POST['store_name'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="store_description" class="form-label">Store Description *</label>
                    <textarea id="store_description" name="store_description" class="form-control" 
                              rows="4" placeholder="Describe your store and the products you sell..." required><?php echo htmlspecialchars($_POST['store_description'] ?? ''); ?></textarea>
                </div>
                
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label for="business_license" class="form-label">Business License Number *</label>
                            <input type="text" id="business_license" name="business_license" class="form-control" 
                                   value="<?php echo htmlspecialchars($_POST['business_license'] ?? ''); ?>" required>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label for="tax_id" class="form-label">Tax ID (Optional)</label>
                            <input type="text" id="tax_id" name="tax_id" class="form-control" 
                                   value="<?php echo htmlspecialchars($_POST['tax_id'] ?? ''); ?>">
                        </div>
                    </div>
                </div>
                
                <!-- Address Information -->
                <h5 style="color: var(--primary-green); margin: 1.5rem 0 1rem 0;">Store Address</h5>
                
                <div class="form-group">
                    <label for="address" class="form-label">Street Address *</label>
                    <input type="text" id="address" name="address" class="form-control" 
                           value="<?php echo htmlspecialchars($_POST['address'] ?? ''); ?>" required>
                </div>
                
                <div class="row">
                    <div class="col-4">
                        <div class="form-group">
                            <label for="city" class="form-label">City *</label>
                            <input type="text" id="city" name="city" class="form-control" 
                                   value="<?php echo htmlspecialchars($_POST['city'] ?? 'Musanze'); ?>" required>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group">
                            <label for="state" class="form-label">Province</label>
                            <select id="state" name="state" class="form-control form-select">
                                <option value="Northern Province" selected>Northern Province</option>
                                <option value="Southern Province">Southern Province</option>
                                <option value="Eastern Province">Eastern Province</option>
                                <option value="Western Province">Western Province</option>
                                <option value="Kigali City">Kigali City</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group">
                            <label for="postal_code" class="form-label">Postal Code</label>
                            <input type="text" id="postal_code" name="postal_code" class="form-control" 
                                   value="<?php echo htmlspecialchars($_POST['postal_code'] ?? ''); ?>">
                        </div>
                    </div>
                </div>
                
                <!-- Contact Information -->
                <h5 style="color: var(--primary-green); margin: 1.5rem 0 1rem 0;">Store Contact Information</h5>
                
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label for="store_phone" class="form-label">Store Phone *</label>
                            <input type="tel" id="store_phone" name="store_phone" class="form-control" 
                                   value="<?php echo htmlspecialchars($_POST['store_phone'] ?? ''); ?>" required>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label for="store_email" class="form-label">Store Email *</label>
                            <input type="email" id="store_email" name="store_email" class="form-control" 
                                   value="<?php echo htmlspecialchars($_POST['store_email'] ?? ''); ?>" required>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="website" class="form-label">Website (Optional)</label>
                    <input type="url" id="website" name="website" class="form-control" 
                           placeholder="https://your-website.com" value="<?php echo htmlspecialchars($_POST['website'] ?? ''); ?>">
                </div>
                
                <!-- Terms and Conditions -->
                <div class="form-group">
                    <label style="display: flex; align-items: flex-start; cursor: pointer;">
                        <input type="checkbox" name="terms" required style="margin-right: 0.5rem; margin-top: 0.25rem;">
                        <span>I agree to the <a href="../terms.php" target="_blank" style="color: var(--primary-green);">Terms of Service</a> 
                              and <a href="../privacy.php" target="_blank" style="color: var(--primary-green);">Privacy Policy</a>. 
                              I understand that my application will be reviewed before approval.</span>
                    </label>
                </div>
                
                <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; margin-top: 1rem;">
                    Submit Vendor Application
                </button>
            </form>
            
            <?php endif; ?>
        </div>
        
        <div class="card-footer text-center">
            <p style="margin-bottom: 0;">Already have an account? 
                <a href="../login.php" style="color: var(--primary-green); font-weight: 600;">Login here</a>
            </p>
        </div>
    </div>
</div>

<style>
.form-control:focus {
    border-color: var(--primary-green);
    box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.1);
}

.card {
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    border: none;
}

.btn:hover {
    transform: translateY(-2px);
}

@media (max-width: 768px) {
    .container {
        margin: 1rem auto;
        padding: 1rem;
    }
    
    .col-6, .col-4 {
        flex: 0 0 100%;
        margin-bottom: 1rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Password confirmation validation
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm_password');
    
    function validatePassword() {
        if (password.value !== confirmPassword.value) {
            confirmPassword.setCustomValidity('Passwords do not match');
        } else {
            confirmPassword.setCustomValidity('');
        }
    }
    
    password.addEventListener('change', validatePassword);
    confirmPassword.addEventListener('keyup', validatePassword);
    
    // Form submission loading state
    const form = document.querySelector('form');
    const submitBtn = document.querySelector('button[type="submit"]');
    
    form.addEventListener('submit', function() {
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting Application...';
        submitBtn.disabled = true;
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>
