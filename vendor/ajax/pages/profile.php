<?php
/**
 * Vendor Profile Management Page
 */

$vendor_id = $_SESSION['user_id'];

// Get vendor information
$vendor = $database->fetch("SELECT * FROM users WHERE id = ?", [$vendor_id]);
?>

<style>
    .profile-container {
        max-width: 800px;
        margin: 0 auto;
    }

    .profile-header {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        border: 1px solid #e2e8f0;
        margin-bottom: 2rem;
        text-align: center;
    }

    .profile-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        margin: 0 auto 1rem;
        position: relative;
        cursor: pointer;
    }

    .profile-avatar img {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
    }

    .avatar-upload {
        position: absolute;
        bottom: 0;
        right: 0;
        background: #10b981;
        color: white;
        border-radius: 50%;
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        border: 3px solid white;
    }

    .profile-tabs {
        display: flex;
        background: white;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        margin-bottom: 2rem;
        overflow: hidden;
    }

    .tab-button {
        flex: 1;
        padding: 1rem;
        background: none;
        border: none;
        cursor: pointer;
        font-weight: 500;
        color: #64748b;
        transition: all 0.2s;
        border-right: 1px solid #e2e8f0;
    }

    .tab-button:last-child {
        border-right: none;
    }

    .tab-button.active {
        background: #ef4444;
        color: white;
    }

    .tab-content {
        display: none;
        background: white;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        padding: 2rem;
    }

    .tab-content.active {
        display: block;
    }

    .form-section {
        margin-bottom: 2rem;
    }

    .section-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #e2e8f0;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1rem;
    }

    .form-group {
        margin-bottom: 1rem;
    }

    .form-group.full-width {
        grid-column: 1 / -1;
    }

    .form-label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: #374151;
    }

    .form-label.required::after {
        content: ' *';
        color: #ef4444;
    }

    .form-control {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 0.875rem;
        transition: border-color 0.2s;
    }

    .form-control:focus {
        outline: none;
        border-color: #ef4444;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.5rem;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.2s;
        border: none;
        cursor: pointer;
        font-size: 0.875rem;
    }

    .btn-primary {
        background: #ef4444;
        color: white;
    }

    .btn-secondary {
        background: #6b7280;
        color: white;
    }

    .btn-danger {
        background: #dc2626;
        color: white;
    }

    .btn:hover {
        opacity: 0.9;
        transform: translateY(-1px);
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 1rem;
        margin-top: 2rem;
    }

    .stat-item {
        text-align: center;
        padding: 1rem;
        background: #f8fafc;
        border-radius: 8px;
    }

    .stat-number {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
    }

    .stat-label {
        color: #64748b;
        font-size: 0.875rem;
    }

    @media (max-width: 768px) {
        .profile-tabs {
            flex-direction: column;
        }

        .tab-button {
            border-right: none;
            border-bottom: 1px solid #e2e8f0;
        }

        .tab-button:last-child {
            border-bottom: none;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="profile-container">
    <!-- Profile Header -->
    <div class="profile-header">
        <div class="profile-avatar" onclick="document.getElementById('avatar').click()">
            <?php if (isset($vendor['avatar']) && $vendor['avatar']): ?>
                <img src="<?php echo htmlspecialchars($vendor['avatar']); ?>" alt="Profile Picture">
            <?php else: ?>
                <?php echo strtoupper(substr($vendor['first_name'], 0, 1) . substr($vendor['last_name'], 0, 1)); ?>
            <?php endif; ?>
            <div class="avatar-upload">
                <i class="fas fa-camera"></i>
            </div>
            <input type="file" id="avatar" accept="image/*" style="display: none;">
        </div>

        <h2 style="margin: 0 0 0.5rem 0; color: #1e293b;">
            <?php echo htmlspecialchars($vendor['first_name'] . ' ' . $vendor['last_name']); ?>
        </h2>
        <p style="color: #64748b; margin: 0 0 0.5rem 0;"><?php echo htmlspecialchars($vendor['email']); ?></p>
        <span style="background: #10b981; color: white; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.875rem;">
            Vendor Account
        </span>

        <!-- Quick Stats -->
        <div class="stats-grid">
            <?php
            $stats = [
                'products' => $database->fetch("SELECT COUNT(*) as count FROM products WHERE vendor_id = ? AND status = 'active'", [$vendor_id])['count'],
                'orders' => $database->fetch("SELECT COUNT(DISTINCT oi.order_id) as count FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE oi.vendor_id = ? AND o.payment_status = 'paid'", [$vendor_id])['count'],
                'revenue' => $database->fetch("SELECT COALESCE(SUM(oi.total_price), 0) as total FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE oi.vendor_id = ? AND o.payment_status = 'paid'", [$vendor_id])['total']
            ];
            ?>
            <div class="stat-item">
                <div class="stat-number"><?php echo number_format($stats['products']); ?></div>
                <div class="stat-label">Products</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?php echo number_format($stats['orders']); ?></div>
                <div class="stat-label">Orders</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?php echo formatCurrency($stats['revenue']); ?></div>
                <div class="stat-label">Revenue</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?php echo date('M Y', strtotime($vendor['created_at'])); ?></div>
                <div class="stat-label">Member Since</div>
            </div>
        </div>
    </div>

    <!-- Profile Tabs -->
    <div class="profile-tabs">
        <button class="tab-button active" onclick="switchTab('personal-info')">
            <i class="fas fa-user"></i> Personal Information
        </button>
        <button class="tab-button" onclick="switchTab('security')">
            <i class="fas fa-lock"></i> Security
        </button>
        <button class="tab-button" onclick="switchTab('preferences')">
            <i class="fas fa-cog"></i> Preferences
        </button>
    </div>

    <!-- Personal Information Tab -->
    <div id="personal-info" class="tab-content active">
        <form id="personalInfoForm">
            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-user"></i>
                    Personal Details
                </h3>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="first_name" class="form-label required">First Name</label>
                        <input type="text" id="first_name" name="first_name" class="form-control"
                               value="<?php echo htmlspecialchars($vendor['first_name']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="last_name" class="form-label required">Last Name</label>
                        <input type="text" id="last_name" name="last_name" class="form-control"
                               value="<?php echo htmlspecialchars($vendor['last_name']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label required">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control"
                               value="<?php echo htmlspecialchars($vendor['email']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="tel" id="phone" name="phone" class="form-control"
                               value="<?php echo htmlspecialchars($vendor['phone'] ?? ''); ?>" placeholder="+250 788 123 456">
                    </div>

                    <div class="form-group">
                        <label for="date_of_birth" class="form-label">Date of Birth</label>
                        <input type="date" id="date_of_birth" name="date_of_birth" class="form-control"
                               value="<?php echo htmlspecialchars($vendor['date_of_birth'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="gender" class="form-label">Gender</label>
                        <select id="gender" name="gender" class="form-control">
                            <option value="">Select Gender</option>
                            <option value="male" <?php echo ($vendor['gender'] ?? '') === 'male' ? 'selected' : ''; ?>>Male</option>
                            <option value="female" <?php echo ($vendor['gender'] ?? '') === 'female' ? 'selected' : ''; ?>>Female</option>
                            <option value="other" <?php echo ($vendor['gender'] ?? '') === 'other' ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>

                    <div class="form-group full-width">
                        <label for="address" class="form-label">Address</label>
                        <textarea id="address" name="address" class="form-control" rows="3"
                                  placeholder="Enter your address..."><?php echo htmlspecialchars($vendor['address'] ?? ''); ?></textarea>
                    </div>
                </div>
            </div>

            <div style="text-align: right;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Personal Information
                </button>
            </div>

            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
        </form>
    </div>

    <!-- Security Tab -->
    <div id="security" class="tab-content">
        <form id="securityForm">
            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-lock"></i>
                    Change Password
                </h3>

                <div class="form-grid">
                    <div class="form-group full-width">
                        <label for="current_password" class="form-label required">Current Password</label>
                        <input type="password" id="current_password" name="current_password" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="new_password" class="form-label required">New Password</label>
                        <input type="password" id="new_password" name="new_password" class="form-control" required>
                        <small style="color: #64748b;">Minimum 8 characters with letters and numbers</small>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password" class="form-label required">Confirm New Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-shield-alt"></i>
                    Two-Factor Authentication
                </h3>

                <div style="padding: 1.5rem; background: #f8fafc; border-radius: 8px; border: 1px solid #e2e8f0;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <h5 style="margin: 0 0 0.25rem 0; color: #1e293b;">Two-Factor Authentication</h5>
                            <small style="color: #64748b;">Add an extra layer of security to your account</small>
                        </div>
                        <button type="button" class="btn btn-secondary" onclick="showNotification('Two-factor authentication coming soon!', 'info')">
                            <i class="fas fa-mobile-alt"></i> Enable 2FA
                        </button>
                    </div>
                </div>
            </div>

            <div style="text-align: right;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Password
                </button>
            </div>

            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
        </form>
    </div>

    <!-- Preferences Tab -->
    <div id="preferences" class="tab-content">
        <form id="preferencesForm">
            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-cog"></i>
                    Account Preferences
                </h3>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="language" class="form-label">Language</label>
                        <select id="language" name="language" class="form-control">
                            <option value="en">English</option>
                            <option value="rw">Kinyarwanda</option>
                            <option value="fr">Français</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="timezone" class="form-label">Timezone</label>
                        <select id="timezone" name="timezone" class="form-control">
                            <option value="Africa/Kigali">Africa/Kigali (CAT)</option>
                            <option value="UTC">UTC</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="currency" class="form-label">Currency</label>
                        <select id="currency" name="currency" class="form-control">
                            <option value="RWF">Rwandan Franc (RWF)</option>
                            <option value="USD">US Dollar (USD)</option>
                            <option value="EUR">Euro (EUR)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="date_format" class="form-label">Date Format</label>
                        <select id="date_format" name="date_format" class="form-control">
                            <option value="Y-m-d">YYYY-MM-DD</option>
                            <option value="m/d/Y">MM/DD/YYYY</option>
                            <option value="d/m/Y">DD/MM/YYYY</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-trash-alt"></i>
                    Danger Zone
                </h3>

                <div style="padding: 1.5rem; background: #fef2f2; border-radius: 8px; border: 1px solid #fecaca;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <h5 style="margin: 0 0 0.25rem 0; color: #dc2626;">Delete Account</h5>
                            <small style="color: #7f1d1d;">Permanently delete your account and all associated data</small>
                        </div>
                        <button type="button" class="btn btn-danger" onclick="confirmDeleteAccount()">
                            <i class="fas fa-trash-alt"></i> Delete Account
                        </button>
                    </div>
                </div>
            </div>

            <div style="text-align: right;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Preferences
                </button>
            </div>

            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
        </form>
    </div>
</div>

<script>
// Tab switching functionality
function switchTab(tabName) {
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.remove('active');
    });

    // Remove active class from all tab buttons
    document.querySelectorAll('.tab-button').forEach(button => {
        button.classList.remove('active');
    });

    // Show selected tab content
    document.getElementById(tabName).classList.add('active');

    // Add active class to clicked button
    event.target.classList.add('active');
}

// Form submission handlers
document.getElementById('personalInfoForm').addEventListener('submit', function(e) {
    e.preventDefault();
    saveProfile('personal_info', this);
});

document.getElementById('securityForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const newPassword = document.getElementById('new_password').value;
    const confirmPassword = document.getElementById('confirm_password').value;

    if (newPassword !== confirmPassword) {
        showNotification('Passwords do not match', 'error');
        return;
    }

    if (newPassword.length < 8) {
        showNotification('Password must be at least 8 characters long', 'error');
        return;
    }

    saveProfile('security', this);
});

document.getElementById('preferencesForm').addEventListener('submit', function(e) {
    e.preventDefault();
    saveProfile('preferences', this);
});

function saveProfile(type, form) {
    const formData = new FormData(form);
    formData.append('action', type);

    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';

    fetch('ajax/profile.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Profile updated successfully!', 'success');
            if (type === 'security') {
                form.reset();
            }
        } else {
            showNotification(data.message || 'Error updating profile', 'error');
        }
    })
    .catch(error => {
        showNotification('Error updating profile', 'error');
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    });
}

// Avatar upload
document.getElementById('avatar').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const formData = new FormData();
        formData.append('avatar', file);
        formData.append('action', 'avatar');
        formData.append('csrf_token', '<?php echo generateCSRFToken(); ?>');

        fetch('ajax/profile.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Avatar updated successfully!', 'success');
                // Update avatar display
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.querySelector('.profile-avatar').innerHTML = `
                        <img src="${e.target.result}" alt="Profile Picture">
                        <div class="avatar-upload">
                            <i class="fas fa-camera"></i>
                        </div>
                    `;
                };
                reader.readAsDataURL(file);
            } else {
                showNotification(data.message || 'Error updating avatar', 'error');
            }
        })
        .catch(error => {
            showNotification('Error updating avatar', 'error');
        });
    }
});

function confirmDeleteAccount() {
    if (confirm('Are you sure you want to delete your account? This action cannot be undone.')) {
        if (confirm('This will permanently delete all your products, orders, and data. Are you absolutely sure?')) {
            showNotification('Account deletion feature will be implemented with additional security measures.', 'info');
        }
    }
}
</script>
