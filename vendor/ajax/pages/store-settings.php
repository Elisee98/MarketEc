<?php
/**
 * Store Settings Page
 */

$vendor_id = $_SESSION['user_id'];

// Get vendor and store information
$vendor = $database->fetch("SELECT * FROM users WHERE id = ?", [$vendor_id]);
$store = $database->fetch("SELECT * FROM vendor_stores WHERE vendor_id = ?", [$vendor_id]);

// If no store exists, create a default one
if (!$store) {
    $database->execute(
        "INSERT INTO vendor_stores (vendor_id, store_name, created_at) VALUES (?, ?, NOW())",
        [$vendor_id, $vendor['first_name'] . "'s Store"]
    );
    $store = $database->fetch("SELECT * FROM vendor_stores WHERE vendor_id = ?", [$vendor_id]);
}
?>

<style>
    .settings-container {
        max-width: 800px;
        margin: 0 auto;
    }

    .settings-header {
        margin-bottom: 2rem;
    }

    .settings-tabs {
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
        background: #10b981;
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
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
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
        background: #10b981;
        color: white;
    }

    .btn-secondary {
        background: #6b7280;
        color: white;
    }

    .btn:hover {
        opacity: 0.9;
        transform: translateY(-1px);
    }

    .logo-upload {
        border: 2px dashed #d1d5db;
        border-radius: 8px;
        padding: 2rem;
        text-align: center;
        transition: all 0.2s;
        cursor: pointer;
    }

    .logo-upload:hover {
        border-color: #10b981;
        background: #f0fdf4;
    }

    .current-logo {
        max-width: 200px;
        max-height: 100px;
        border-radius: 8px;
        margin-bottom: 1rem;
    }

    .notification-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        margin-bottom: 1rem;
    }

    .toggle-switch {
        position: relative;
        width: 50px;
        height: 24px;
        background: #d1d5db;
        border-radius: 12px;
        cursor: pointer;
        transition: background 0.2s;
    }

    .toggle-switch.active {
        background: #10b981;
    }

    .toggle-switch::after {
        content: '';
        position: absolute;
        top: 2px;
        left: 2px;
        width: 20px;
        height: 20px;
        background: white;
        border-radius: 50%;
        transition: transform 0.2s;
    }

    .toggle-switch.active::after {
        transform: translateX(26px);
    }

    @media (max-width: 768px) {
        .settings-tabs {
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

<div class="settings-container">
    <div class="settings-header">
        <h2 style="font-size: 1.875rem; font-weight: 700; color: #1e293b; margin: 0;">
            <i class="fas fa-cog" style="color: #6b7280; margin-right: 0.5rem;"></i>
            Store Settings
        </h2>
        <p style="color: #64748b; margin-top: 0.5rem;">Configure your store information and preferences</p>
    </div>

    <!-- Settings Tabs -->
    <div class="settings-tabs">
        <button class="tab-button active" onclick="switchTab('store-info')">
            <i class="fas fa-store"></i> Store Information
        </button>
        <button class="tab-button" onclick="switchTab('business-info')">
            <i class="fas fa-building"></i> Business Details
        </button>
        <button class="tab-button" onclick="switchTab('notifications')">
            <i class="fas fa-bell"></i> Notifications
        </button>
        <button class="tab-button" onclick="switchTab('shipping')">
            <i class="fas fa-truck"></i> Shipping
        </button>
    </div>

    <!-- Store Information Tab -->
    <div id="store-info" class="tab-content active">
        <form id="storeInfoForm">
            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-info-circle"></i>
                    Basic Store Information
                </h3>

                <div class="form-grid">
                    <div class="form-group full-width">
                        <label for="store_name" class="form-label required">Store Name</label>
                        <input type="text" id="store_name" name="store_name" class="form-control"
                               value="<?php echo htmlspecialchars($store['store_name'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group full-width">
                        <label for="store_description" class="form-label">Store Description</label>
                        <textarea id="store_description" name="store_description" class="form-control" rows="4"
                                  placeholder="Tell customers about your store..."><?php echo htmlspecialchars($store['store_description'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="store_phone" class="form-label">Store Phone</label>
                        <input type="tel" id="store_phone" name="phone" class="form-control"
                               value="<?php echo htmlspecialchars($store['phone'] ?? ''); ?>" placeholder="+250 788 123 456">
                    </div>

                    <div class="form-group">
                        <label for="store_email" class="form-label">Store Email</label>
                        <input type="email" id="store_email" name="store_email" class="form-control"
                               value="<?php echo htmlspecialchars($store['store_email'] ?? ''); ?>" placeholder="store@example.com">
                    </div>

                    <div class="form-group full-width">
                        <label for="store_address" class="form-label">Store Address</label>
                        <textarea id="store_address" name="address" class="form-control" rows="3"
                                  placeholder="Enter your store address..."><?php echo htmlspecialchars($store['address'] ?? ''); ?></textarea>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-image"></i>
                    Store Logo
                </h3>

                <div class="logo-upload" onclick="document.getElementById('logo').click()">
                    <?php if (isset($store['logo_url']) && $store['logo_url']): ?>
                        <img src="<?php echo htmlspecialchars($store['logo_url']); ?>" alt="Store Logo" class="current-logo">
                        <p>Click to change logo</p>
                    <?php else: ?>
                        <i class="fas fa-cloud-upload-alt" style="font-size: 2rem; color: #64748b; margin-bottom: 1rem;"></i>
                        <p style="color: #64748b;">Click to upload store logo</p>
                        <p style="color: #94a3b8; font-size: 0.875rem;">Recommended: 200x100px, PNG or JPG</p>
                    <?php endif; ?>
                    <input type="file" id="logo" name="logo" accept="image/*" style="display: none;">
                </div>
            </div>

            <div style="text-align: right;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Store Information
                </button>
            </div>

            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
        </form>
    </div>

    <!-- Business Information Tab -->
    <div id="business-info" class="tab-content">
        <form id="businessInfoForm">
            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-building"></i>
                    Business Details
                </h3>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="business_name" class="form-label">Business Name</label>
                        <input type="text" id="business_name" name="business_name" class="form-control"
                               value="<?php echo htmlspecialchars($store['business_name'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="business_type" class="form-label">Business Type</label>
                        <select id="business_type" name="business_type" class="form-control">
                            <option value="">Select Business Type</option>
                            <option value="individual" <?php echo ($store['business_type'] ?? '') === 'individual' ? 'selected' : ''; ?>>Individual</option>
                            <option value="company" <?php echo ($store['business_type'] ?? '') === 'company' ? 'selected' : ''; ?>>Company</option>
                            <option value="cooperative" <?php echo ($store['business_type'] ?? '') === 'cooperative' ? 'selected' : ''; ?>>Cooperative</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="tax_id" class="form-label">Tax ID / TIN</label>
                        <input type="text" id="tax_id" name="tax_id" class="form-control"
                               value="<?php echo htmlspecialchars($store['tax_id'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="business_license" class="form-label">Business License</label>
                        <input type="text" id="business_license" name="business_license" class="form-control"
                               value="<?php echo htmlspecialchars($store['business_license'] ?? ''); ?>">
                    </div>

                    <div class="form-group full-width">
                        <label for="business_description" class="form-label">Business Description</label>
                        <textarea id="business_description" name="business_description" class="form-control" rows="4"
                                  placeholder="Describe your business..."><?php echo htmlspecialchars($store['business_description'] ?? ''); ?></textarea>
                    </div>
                </div>
            </div>

            <div style="text-align: right;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Business Information
                </button>
            </div>

            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
        </form>
    </div>

    <!-- Notifications Tab -->
    <div id="notifications" class="tab-content">
        <div class="form-section">
            <h3 class="section-title">
                <i class="fas fa-bell"></i>
                Notification Preferences
            </h3>

            <div class="notification-item">
                <div>
                    <h5 style="margin: 0 0 0.25rem 0; color: #1e293b;">New Orders</h5>
                    <small style="color: #64748b;">Get notified when you receive new orders</small>
                </div>
                <div class="toggle-switch active" onclick="toggleNotification(this)"></div>
            </div>

            <div class="notification-item">
                <div>
                    <h5 style="margin: 0 0 0.25rem 0; color: #1e293b;">Low Stock Alerts</h5>
                    <small style="color: #64748b;">Get notified when products are running low</small>
                </div>
                <div class="toggle-switch active" onclick="toggleNotification(this)"></div>
            </div>

            <div class="notification-item">
                <div>
                    <h5 style="margin: 0 0 0.25rem 0; color: #1e293b;">Product Reviews</h5>
                    <small style="color: #64748b;">Get notified when customers review your products</small>
                </div>
                <div class="toggle-switch" onclick="toggleNotification(this)"></div>
            </div>

            <div class="notification-item">
                <div>
                    <h5 style="margin: 0 0 0.25rem 0; color: #1e293b;">Marketing Updates</h5>
                    <small style="color: #64748b;">Receive marketing tips and platform updates</small>
                </div>
                <div class="toggle-switch" onclick="toggleNotification(this)"></div>
            </div>
        </div>
    </div>

    <!-- Shipping Tab -->
    <div id="shipping" class="tab-content">
        <form id="shippingForm">
            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-truck"></i>
                    Shipping Settings
                </h3>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="shipping_fee" class="form-label">Default Shipping Fee (RWF)</label>
                        <input type="number" id="shipping_fee" name="shipping_fee" class="form-control"
                               value="<?php echo htmlspecialchars($store['shipping_fee'] ?? '1000'); ?>" min="0" step="100">
                    </div>

                    <div class="form-group">
                        <label for="free_shipping_threshold" class="form-label">Free Shipping Threshold (RWF)</label>
                        <input type="number" id="free_shipping_threshold" name="free_shipping_threshold" class="form-control"
                               value="<?php echo htmlspecialchars($store['free_shipping_threshold'] ?? '50000'); ?>" min="0" step="1000">
                    </div>

                    <div class="form-group">
                        <label for="processing_time" class="form-label">Processing Time (Days)</label>
                        <select id="processing_time" name="processing_time" class="form-control">
                            <option value="1" <?php echo ($store['processing_time'] ?? '1') === '1' ? 'selected' : ''; ?>>1 Day</option>
                            <option value="2" <?php echo ($store['processing_time'] ?? '1') === '2' ? 'selected' : ''; ?>>2 Days</option>
                            <option value="3" <?php echo ($store['processing_time'] ?? '1') === '3' ? 'selected' : ''; ?>>3 Days</option>
                            <option value="5" <?php echo ($store['processing_time'] ?? '1') === '5' ? 'selected' : ''; ?>>5 Days</option>
                            <option value="7" <?php echo ($store['processing_time'] ?? '1') === '7' ? 'selected' : ''; ?>>1 Week</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="delivery_time" class="form-label">Delivery Time (Days)</label>
                        <select id="delivery_time" name="delivery_time" class="form-control">
                            <option value="1-2" <?php echo ($store['delivery_time'] ?? '1-2') === '1-2' ? 'selected' : ''; ?>>1-2 Days</option>
                            <option value="3-5" <?php echo ($store['delivery_time'] ?? '1-2') === '3-5' ? 'selected' : ''; ?>>3-5 Days</option>
                            <option value="5-7" <?php echo ($store['delivery_time'] ?? '1-2') === '5-7' ? 'selected' : ''; ?>>5-7 Days</option>
                            <option value="7-14" <?php echo ($store['delivery_time'] ?? '1-2') === '7-14' ? 'selected' : ''; ?>>1-2 Weeks</option>
                        </select>
                    </div>

                    <div class="form-group full-width">
                        <label for="shipping_policy" class="form-label">Shipping Policy</label>
                        <textarea id="shipping_policy" name="shipping_policy" class="form-control" rows="4"
                                  placeholder="Describe your shipping policy..."><?php echo htmlspecialchars($store['shipping_policy'] ?? ''); ?></textarea>
                    </div>
                </div>
            </div>

            <div style="text-align: right;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Shipping Settings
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

// Toggle notification switches
function toggleNotification(element) {
    element.classList.toggle('active');
}

// Form submission handlers
document.getElementById('storeInfoForm').addEventListener('submit', function(e) {
    e.preventDefault();
    saveStoreSettings('store_info', this);
});

document.getElementById('businessInfoForm').addEventListener('submit', function(e) {
    e.preventDefault();
    saveStoreSettings('business_info', this);
});

document.getElementById('shippingForm').addEventListener('submit', function(e) {
    e.preventDefault();
    saveStoreSettings('shipping', this);
});

function saveStoreSettings(type, form) {
    const formData = new FormData(form);
    formData.append('action', type);

    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';

    fetch('ajax/store-settings.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Settings saved successfully!', 'success');
        } else {
            showNotification(data.message || 'Error saving settings', 'error');
        }
    })
    .catch(error => {
        showNotification('Error saving settings', 'error');
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    });
}

// Logo upload preview
document.getElementById('logo').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const logoUpload = document.querySelector('.logo-upload');
            logoUpload.innerHTML = `
                <img src="${e.target.result}" alt="Store Logo" class="current-logo">
                <p>Click to change logo</p>
            `;
        };
        reader.readAsDataURL(file);
    }
});
</script>
