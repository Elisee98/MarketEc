            </div>
        </main>
    </div>

    <!-- Mobile Overlay -->
    <div class="overlay" id="overlay" onclick="closeSidebar()"></div>

    <script>
        // Sidebar Functions
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            
            sidebar.classList.toggle('open');
            overlay.classList.toggle('active');
        }

        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            
            sidebar.classList.remove('open');
            overlay.classList.remove('active');
        }

        // Close sidebar on window resize if desktop
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                closeSidebar();
            }
        });

        // AJAX Navigation System
        let currentPage = 'dashboard';

        // Page titles mapping
        const pageTitles = {
            'dashboard': 'Dashboard',
            'products': 'My Products',
            'add-product': 'Add Product',
            'inventory': 'Inventory Management',
            'orders': 'Order Management',
            'shipping': 'Shipping & Fulfillment',
            'analytics': 'Sales Analytics',
            'reports': 'Reports',
            'store-settings': 'Store Settings',
            'profile': 'My Profile'
        };

        // Load page content
        function loadPage(page) {
            if (page === currentPage) return;

            const loading = document.getElementById('loading');
            const contentArea = document.getElementById('content-area');
            const pageTitle = document.getElementById('page-title');

            // Show loading
            loading.style.display = 'block';
            contentArea.style.display = 'none';

            // Update page title
            pageTitle.textContent = pageTitles[page] || 'Vendor Panel';

            // Update active navigation
            document.querySelectorAll('.nav-item').forEach(item => {
                item.classList.remove('active');
            });
            document.querySelector(`[data-page="${page}"]`).classList.add('active');

            // Load content via AJAX
            fetch(`ajax/load-page.php?page=${page}`)
                .then(response => response.text())
                .then(html => {
                    contentArea.innerHTML = html;
                    loading.style.display = 'none';
                    contentArea.style.display = 'block';
                    currentPage = page;

                    // Close sidebar on mobile after navigation
                    if (window.innerWidth <= 768) {
                        closeSidebar();
                    }

                    // Initialize any page-specific JavaScript
                    initPageScripts(page);
                })
                .catch(error => {
                    console.error('Error loading page:', error);
                    contentArea.innerHTML = `
                        <div style="text-align: center; padding: 3rem; color: #ef4444;">
                            <i class="fas fa-exclamation-triangle" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                            <h3>Error Loading Page</h3>
                            <p>Unable to load the requested page. Please try again.</p>
                            <button onclick="loadPage('dashboard')" class="btn btn-primary" style="margin-top: 1rem;">
                                <i class="fas fa-home"></i> Return to Dashboard
                            </button>
                        </div>
                    `;
                    loading.style.display = 'none';
                    contentArea.style.display = 'block';
                });
        }

        // Initialize page-specific scripts
        function initPageScripts(page) {
            // Add any page-specific JavaScript initialization here
            switch(page) {
                case 'dashboard':
                    // Initialize dashboard charts, etc.
                    break;
                case 'products':
                    // Initialize product management scripts
                    break;
                case 'add-product':
                    // Initialize add product form scripts
                    initAddProductForm();
                    break;
                case 'analytics':
                    // Initialize analytics charts
                    break;
                // Add more cases as needed
            }
        }

        // Initialize add product form functionality
        function initAddProductForm() {
            console.log('🚀 Initializing Add Product Form');

            // Wait a bit for DOM to be ready
            setTimeout(() => {
                const form = document.getElementById('addProductForm');
                if (!form) {
                    console.error('❌ Add product form not found');
                    return;
                }

                console.log('✅ Add product form found');

                // Set up form submission
                form.addEventListener('submit', function(e) {
                    console.log('🔍 Form submit event triggered');
                    e.preventDefault();

                    const formData = new FormData(this);
                    const messageDiv = document.getElementById('message');

                    // Debug: Log form data
                    console.log('🔍 Form data contents:');
                    for (let [key, value] of formData.entries()) {
                        if (value instanceof File) {
                            console.log(`  ${key}: File - ${value.name} (${value.size} bytes, ${value.type})`);
                        } else {
                            console.log(`  ${key}: ${value}`);
                        }
                    }

                    console.log('🔍 Sending AJAX request');

                    if (messageDiv) {
                        messageDiv.innerHTML = '<div style="background: #dbeafe; color: #1e40af; padding: 15px; border-radius: 5px;">Adding product...</div>';
                    }

                    fetch('ajax/add-product.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => {
                        console.log('🔍 Response received:', response.status);
                        return response.json();
                    })
                    .then(data => {
                        console.log('🔍 Response data:', data);
                        if (data.success) {
                            if (messageDiv) {
                                messageDiv.innerHTML = '<div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 5px;">Product added successfully!</div>';
                            }
                            setTimeout(() => {
                                loadPage('products');
                            }, 2000);
                        } else {
                            if (messageDiv) {
                                messageDiv.innerHTML = '<div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px;">Error: ' + data.message + '</div>';
                            }
                        }
                    })
                    .catch(error => {
                        console.error('🔍 AJAX Error:', error);
                        if (messageDiv) {
                            messageDiv.innerHTML = '<div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px;">Error: ' + error.message + '</div>';
                        }
                    });
                });

                // Image upload functionality
                const imageUpload = document.getElementById('imageUpload');
                const imagesInput = document.getElementById('images');

                if (imageUpload && imagesInput) {
                    imageUpload.addEventListener('click', function(e) {
                        e.preventDefault();
                        console.log('🖼️ Image upload clicked');
                        imagesInput.click();
                    });

                    imagesInput.addEventListener('change', function(e) {
                        console.log('📁 Files selected:', e.target.files.length);
                        // Handle image preview
                        const preview = document.getElementById('preview');
                        if (preview) {
                            preview.innerHTML = '';
                            Array.from(e.target.files).forEach(file => {
                                if (file.type.startsWith('image/')) {
                                    const reader = new FileReader();
                                    reader.onload = function(e) {
                                        const img = document.createElement('img');
                                        img.src = e.target.result;
                                        preview.appendChild(img);
                                    };
                                    reader.readAsDataURL(file);
                                }
                            });
                        }
                    });
                }

                console.log('✅ Add Product Form initialized');
            }, 200);
        }

        // Remove global step navigation functions to avoid conflicts
        // Step navigation will be handled directly in the add-product page

        window.validateAllSteps = function() {
            // Validate all required fields across all steps
            const requiredFields = document.querySelectorAll('input[required], select[required], textarea[required]');
            let isValid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('error');
                    console.log('Missing required field:', field.name);
                }
            });

            if (!isValid) {
                showNotification('Please fill in all required fields', 'error');
            }

            return isValid;
        };

        // Global tab switching function for add product form
        window.switchFormTab = function(tabName, buttonElement) {
            console.log('📋 Switching to tab:', tabName);

            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });

            // Remove active class from all tab buttons
            document.querySelectorAll('.form-tab').forEach(button => {
                button.classList.remove('active');
            });

            // Show selected tab content
            const targetTab = document.getElementById(tabName);
            if (targetTab) {
                targetTab.classList.add('active');
                console.log('✅ Tab switched successfully');
            } else {
                console.error('❌ Tab not found:', tabName);
                return;
            }

            // Add active class to clicked button
            if (buttonElement) {
                buttonElement.classList.add('active');
            }

            // Update progress steps if function exists
            if (typeof updateProgressSteps === 'function') {
                updateProgressSteps(tabName);
            }
        };

        // Global back function for add product form
        window.goBackToProducts = function() {
            console.log('🔙 Going back to products');
            loadPage('products');
        };

        // Global notification function
        window.showNotification = function(message, type = 'info') {
            console.log(`📢 Notification: ${message} (${type})`);

            // Create notification element
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 15px 20px;
                border-radius: 8px;
                color: white;
                font-weight: 500;
                z-index: 10000;
                max-width: 400px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
                transform: translateX(100%);
                transition: transform 0.3s ease;
            `;

            // Set background color based on type
            switch(type) {
                case 'success':
                    notification.style.background = '#10b981';
                    break;
                case 'error':
                    notification.style.background = '#ef4444';
                    break;
                case 'warning':
                    notification.style.background = '#f59e0b';
                    break;
                default:
                    notification.style.background = '#3b82f6';
            }

            notification.innerHTML = `
                <div style="display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : type === 'warning' ? 'exclamation-triangle' : 'info-circle'}"></i>
                    <span>${message}</span>
                </div>
            `;

            document.body.appendChild(notification);

            // Animate in
            setTimeout(() => {
                notification.style.transform = 'translateX(0)';
            }, 100);

            // Auto remove after 5 seconds
            setTimeout(() => {
                notification.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.parentNode.removeChild(notification);
                    }
                }, 300);
            }, 5000);
        };

        // Navigation click handlers
        document.addEventListener('DOMContentLoaded', function() {
            // Load initial dashboard content
            loadPage('dashboard');

            // Add click handlers to navigation items
            document.querySelectorAll('.nav-item[data-page]').forEach(item => {
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    const page = this.getAttribute('data-page');
                    loadPage(page);
                });
            });

            // Update pending orders count periodically
            setInterval(updatePendingOrders, 30000); // Every 30 seconds
        });

        // Update pending orders count
        function updatePendingOrders() {
            fetch('ajax/get-pending-orders.php')
                .then(response => response.json())
                .then(data => {
                    const badge = document.getElementById('pending-orders-badge');

                    // Check if request was successful
                    if (data.success !== false && data.count > 0) {
                        if (badge) {
                            badge.textContent = data.count;
                        } else {
                            // Create badge if it doesn't exist
                            const ordersNavItem = document.querySelector('[data-page="orders"]');
                            if (ordersNavItem) {
                                const newBadge = document.createElement('span');
                                newBadge.className = 'nav-badge';
                                newBadge.id = 'pending-orders-badge';
                                newBadge.textContent = data.count;
                                ordersNavItem.appendChild(newBadge);
                            }
                        }
                    } else if (badge) {
                        badge.remove();
                    }

                    // Handle access denied silently (user might not be logged in)
                    if (data.error && data.error.includes('Access denied')) {
                        console.log('Session expired or user not logged in');
                    }
                })
                .catch(error => {
                    console.error('Error updating pending orders:', error);
                    // Remove badge on error
                    const badge = document.getElementById('pending-orders-badge');
                    if (badge) {
                        badge.remove();
                    }
                });
        }

        // Utility functions
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: ${type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : '#3b82f6'};
                color: white;
                padding: 1rem 1.5rem;
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                z-index: 10000;
                max-width: 300px;
                animation: slideIn 0.3s ease-out;
            `;
            notification.innerHTML = `
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
                    <span>${message}</span>
                </div>
            `;

            document.body.appendChild(notification);

            // Auto remove after 5 seconds
            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s ease-in';
                setTimeout(() => notification.remove(), 300);
            }, 5000);
        }

        // Add CSS animations
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideIn {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
            @keyframes slideOut {
                from { transform: translateX(0); opacity: 1; }
                to { transform: translateX(100%); opacity: 0; }
            }
        `;
        document.head.appendChild(style);

        // Global product action functions
        window.editProduct = function(productId) {
            showNotification('Full product editing feature coming soon! Use quick edit buttons for now.', 'info');
        };

        window.viewProduct = function(productId) {
            window.open(`../product.php?id=${productId}`, '_blank');
        };

        window.quickEditStock = function(productId, currentStock) {
            const newStock = prompt(`Update stock quantity:\n\nCurrent: ${currentStock}`, currentStock);

            if (newStock !== null && newStock !== currentStock) {
                const stockValue = parseInt(newStock);

                if (isNaN(stockValue) || stockValue < 0) {
                    showNotification('Please enter a valid stock quantity (0 or greater)', 'error');
                    return;
                }

                const formData = new FormData();
                formData.append('action', 'update_stock');
                formData.append('product_id', productId);
                formData.append('stock', stockValue);
                formData.append('csrf_token', '<?php echo generateCSRFToken(); ?>');

                fetch('ajax/product-actions.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification('Stock updated successfully!', 'success');
                        loadPage('products');
                    } else {
                        showNotification(data.message || 'Error updating stock', 'error');
                    }
                })
                .catch(error => {
                    showNotification('Error updating stock', 'error');
                });
            }
        };

        window.quickEditPrice = function(productId, currentPrice) {
            const newPrice = prompt(`Update price:\n\nCurrent: RWF ${currentPrice}`, currentPrice);

            if (newPrice !== null && newPrice !== currentPrice) {
                const priceValue = parseFloat(newPrice);

                if (isNaN(priceValue) || priceValue <= 0) {
                    showNotification('Please enter a valid price (greater than 0)', 'error');
                    return;
                }

                const formData = new FormData();
                formData.append('action', 'update_price');
                formData.append('product_id', productId);
                formData.append('price', priceValue);
                formData.append('csrf_token', '<?php echo generateCSRFToken(); ?>');

                fetch('ajax/product-actions.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification('Price updated successfully!', 'success');
                        loadPage('products');
                    } else {
                        showNotification(data.message || 'Error updating price', 'error');
                    }
                })
                .catch(error => {
                    showNotification('Error updating price', 'error');
                });
            }
        };

        window.deleteProduct = function(productId) {
            if (confirm('Are you sure you want to delete this product?\n\nThis action cannot be undone.')) {
                const formData = new FormData();
                formData.append('action', 'delete');
                formData.append('product_id', productId);
                formData.append('csrf_token', '<?php echo generateCSRFToken(); ?>');

                fetch('ajax/product-actions.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification('Product deleted successfully!', 'success');
                        loadPage('products');
                    } else {
                        showNotification(data.message || 'Error deleting product', 'error');
                    }
                })
                .catch(error => {
                    showNotification('Error deleting product', 'error');
                });
            }
        };

        window.toggleProductStatus = function(productId, newStatus) {
            const formData = new FormData();
            formData.append('action', 'toggle_status');
            formData.append('product_id', productId);
            formData.append('status', newStatus);
            formData.append('csrf_token', '<?php echo generateCSRFToken(); ?>');

            fetch('ajax/product-actions.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification(`Product ${newStatus}d successfully!`, 'success');
                    loadPage('products'); // Reload products page
                } else {
                    showNotification(data.message || 'Error updating product status', 'error');
                }
            })
            .catch(error => {
                showNotification('Error updating product status', 'error');
            });
        };

        // Global order management functions
        window.viewOrderDetails = function(orderId) {
            // Create modal for order details
            fetch(`ajax/get-order-details.php?id=${orderId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        showOrderModal(data.order);
                    } else {
                        showNotification(data.message || 'Error loading order details', 'error');
                    }
                })
                .catch(error => {
                    console.error('Order details error:', error);
                    if (error.message.includes('403')) {
                        showNotification('Access denied - Please log in again', 'error');
                    } else {
                        showNotification('Error loading order details', 'error');
                    }
                });
        };

        window.showOrderModal = function(order) {
            // Remove existing modal if any
            const existingModal = document.getElementById('orderModal');
            if (existingModal) {
                existingModal.remove();
            }

            const modal = document.createElement('div');
            modal.id = 'orderModal';
            modal.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0,0,0,0.5);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 1000;
            `;

            modal.innerHTML = `
                <div style="background: white; border-radius: 12px; max-width: 800px; width: 90%; max-height: 90%; overflow-y: auto;">
                    <div style="padding: 2rem; border-bottom: 1px solid #e5e7eb;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <h3>Order #${order.id}</h3>
                            <button onclick="closeModal()" style="background: none; border: none; font-size: 1.5rem; cursor: pointer;">&times;</button>
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-top: 1rem;">
                            <div>
                                <p><strong>Customer:</strong> ${order.customer_name}</p>
                                <p><strong>Email:</strong> ${order.customer_email}</p>
                                <p><strong>Phone:</strong> ${order.customer_phone || 'N/A'}</p>
                            </div>
                            <div>
                                <p><strong>Status:</strong> <span class="status-badge status-${order.status}">${order.status}</span></p>
                                <p><strong>Date:</strong> ${new Date(order.created_at).toLocaleDateString()}</p>
                                <p><strong>Total:</strong> ${order.vendor_total} RWF</p>
                            </div>
                        </div>

                        <h4 style="margin-top: 2rem;">Order Items</h4>
                        <table style="width: 100%; border-collapse: collapse; margin-top: 1rem;">
                            <thead>
                                <tr style="background: #f9fafb;">
                                    <th style="padding: 0.75rem; text-align: left; border: 1px solid #e5e7eb;">Product</th>
                                    <th style="padding: 0.75rem; text-align: left; border: 1px solid #e5e7eb;">Quantity</th>
                                    <th style="padding: 0.75rem; text-align: left; border: 1px solid #e5e7eb;">Unit Price</th>
                                    <th style="padding: 0.75rem; text-align: left; border: 1px solid #e5e7eb;">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${order.items.map(item => `
                                    <tr>
                                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">${item.product_name}</td>
                                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">${item.quantity}</td>
                                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">${item.unit_price} RWF</td>
                                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">${item.total_price} RWF</td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>

                        ${order.shipping_address ? `
                            <h4 style="margin-top: 2rem;">Shipping Address</h4>
                            <div style="background: #f9fafb; padding: 1rem; border-radius: 8px; margin-top: 1rem;">
                                ${JSON.parse(order.shipping_address).address_line_1}<br>
                                ${JSON.parse(order.shipping_address).city}, ${JSON.parse(order.shipping_address).country}
                            </div>
                        ` : ''}
                    </div>
                    <div style="padding: 1.5rem; display: flex; gap: 1rem; justify-content: flex-end;">
                        <button onclick="closeModal()" style="padding: 0.5rem 1rem; border: 1px solid #d1d5db; background: white; border-radius: 6px; cursor: pointer;">Close</button>
                        <button onclick="printOrder(${order.id})" style="padding: 0.5rem 1rem; background: #10b981; color: white; border: none; border-radius: 6px; cursor: pointer;">Print</button>
                    </div>
                </div>
            `;

            document.body.appendChild(modal);

            // Close modal when clicking outside
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    closeModal();
                }
            });
        };

        window.closeModal = function() {
            const modal = document.getElementById('orderModal');
            if (modal) {
                modal.remove();
            }
        };

        window.updateOrderStatus = function(orderId, newStatus) {
            const statusNames = {
                'pending': 'confirm',
                'confirmed': 'confirm',
                'processing': 'process',
                'shipped': 'ship',
                'delivered': 'deliver',
                'cancelled': 'cancel'
            };

            const action = statusNames[newStatus] || newStatus;

            if (confirm(`Are you sure you want to ${action} this order?`)) {
                fetch('ajax/order-actions.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `action=update_status&order_id=${orderId}&status=${newStatus}&csrf_token=<?php echo generateCSRFToken(); ?>`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification(`Order ${action}ed successfully!`, 'success');
                        // Reload current page
                        if (currentPage === 'orders') {
                            loadPage('orders');
                        } else if (currentPage === 'shipping') {
                            loadPage('shipping');
                        }
                        updatePendingOrders(); // Update badge
                    } else {
                        showNotification(data.message || `Error ${action}ing order`, 'error');
                    }
                })
                .catch(error => {
                    showNotification(`Error ${action}ing order`, 'error');
                });
            }
        };

        window.printOrder = function(orderId) {
            window.open(`ajax/print-order.php?id=${orderId}`, '_blank');
        };

        // Add CSS for status badges and modals
        const additionalStyles = document.createElement('style');
        additionalStyles.textContent = `
            .status-badge {
                padding: 0.25rem 0.75rem;
                border-radius: 12px;
                font-size: 0.75rem;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.025em;
            }

            .status-pending {
                background: #fef3c7;
                color: #92400e;
            }

            .status-confirmed {
                background: #dbeafe;
                color: #1e40af;
            }

            .status-processing {
                background: #e0e7ff;
                color: #3730a3;
            }

            .status-shipped {
                background: #d1fae5;
                color: #065f46;
            }

            .status-delivered {
                background: #dcfce7;
                color: #166534;
            }

            .status-cancelled {
                background: #fee2e2;
                color: #991b1b;
            }

            .order-actions {
                display: flex;
                gap: 0.5rem;
                flex-wrap: wrap;
            }

            .btn-sm {
                padding: 0.375rem 0.75rem;
                font-size: 0.875rem;
                border-radius: 6px;
                border: none;
                cursor: pointer;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                gap: 0.25rem;
                transition: all 0.2s;
            }

            .btn-primary {
                background: #10b981;
                color: white;
            }

            .btn-primary:hover {
                background: #059669;
            }

            .btn-secondary {
                background: #6b7280;
                color: white;
            }

            .btn-secondary:hover {
                background: #4b5563;
            }

            .btn-warning {
                background: #f59e0b;
                color: white;
            }

            .btn-warning:hover {
                background: #d97706;
            }

            .btn-success {
                background: #10b981;
                color: white;
            }

            .btn-success:hover {
                background: #059669;
            }

            .btn-danger {
                background: #ef4444;
                color: white;
            }

            .btn-danger:hover {
                background: #dc2626;
            }
        `;
        document.head.appendChild(additionalStyles);
    </script>
</body>
</html>
