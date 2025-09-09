<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management - Star Roofing & Construction</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style> 
        /* Inventory Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Montserrat', sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f5f7f9;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
            font-family: 'Montserrat', sans-serif;
            background-color: #f5f7f9;
        }
        
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .top-navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .breadcrumb {
            font-size: 14px;
            color: #7f8c8d;
        }
        
        .breadcrumb a {
            color: #3498db;
            text-decoration: none;
        }
        
        .user-profile {
            position: relative;
            cursor: pointer;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .user-name {
            font-weight: 500;
        }
        
        .user-dropdown {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            width: 200px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            z-index: 100;
            margin-top: 10px;
        }
        
        .user-dropdown.active {
            display: block;
        }
        
        .dropdown-item {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            color: #2c3e50;
            text-decoration: none;
            transition: background-color 0.3s;
        }
        
        .dropdown-item:hover {
            background-color: #f8f9fa;
        }
        
        .dropdown-item i {
            margin-right: 10px;
            width: 16px;
            text-align: center;
        }
        
        .dropdown-divider {
            height: 1px;
            background-color: #eee;
            margin: 5px 0;
        }
        
        .inventory-content {
            flex: 1;
            padding: 30px;
        }
        
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .page-title {
            font-size: 24px;
            font-weight: 600;
            color: #2c3e50;
            margin: 0 0 5px 0;
        }
        
        .page-description {
            color: #7f8c8d;
            margin: 0;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
            gap: 8px;
        }
        
        .btn-primary {
            background-color: #3498db;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #2980b9;
        }
        
        .btn-outline {
            background-color: transparent;
            border: 1px solid #bdc3c7;
            color: #7f8c8d;
        }
        
        .btn-outline:hover {
            background-color: #f8f9fa;
        }
        
        .btn-danger {
            background-color: #e74c3c;
            color: white;
        }
        
        .btn-danger:hover {
            background-color: #c0392b;
        }
        
        .category-filter {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 30px;
        }
        
        .category-btn {
            padding: 8px 16px;
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .category-btn.active,
        .category-btn:hover {
            background-color: #3498db;
            color: white;
            border-color: #3498db;
        }
        
        .inventory-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        
        .product-card {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .product-image {
            height: 200px;
            overflow: hidden;
        }
        
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }
        
        .product-card:hover .product-image img {
            transform: scale(1.05);
        }
        
        .placeholder {
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa;
            color: #bdc3c7;
            font-size: 40px;
        }
        
        .product-info {
            padding: 20px;
        }
        
        .product-category {
            font-size: 12px;
            color: #7f8c8d;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        
        .product-name {
            font-size: 18px;
            font-weight: 600;
            color: #2c3e50;
            margin: 0 0 10px 0;
        }
        
        .product-description {
            color: #7f8c8d;
            font-size: 14px;
            line-height: 1.5;
            margin: 0 0 15px 0;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .product-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
            margin-bottom: 15px;
        }
        
        .product-detail {
            display: flex;
            flex-direction: column;
        }
        
        .detail-label {
            font-size: 12px;
            color: #7f8c8d;
        }
        
        .detail-value {
            font-weight: 500;
            color: #2c3e50;
        }
        
        .status {
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .status.in-stock {
            background-color: #e8f6f3;
            color: #1abc9c;
        }
        
        .status.low-stock {
            background-color: #fef9e7;
            color: #f1c40f;
        }
        
        .status.out-of-stock {
            background-color: #fdedec;
            color: #e74c3c;
        }
        
        .product-actions {
            display: flex;
            gap: 10px;
        }
        
        .product-actions .btn {
            flex: 1;
            padding: 8px 12px;
            font-size: 14px;
        }
        
        .no-products {
            grid-column: 1 / -1;
            text-align: center;
            padding: 40px;
            color: #7f8c8d;
        }
        
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        
        .modal.active {
            display: flex;
        }
        
        .modal-content {
            background-color: white;
            border-radius: 12px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }
        
        .modal-header {
            padding: 20px 25px;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .modal-title {
            font-size: 20px;
            font-weight: 600;
            color: #2c3e50;
            margin: 0;
        }
        
        .modal-close {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #7f8c8d;
            transition: color 0.3s;
        }
        
        .modal-close:hover {
            color: #34495e;
        }
        
        .modal-body {
            padding: 25px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #34495e;
        }
        
        input, select, textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 15px;
            transition: border-color 0.3s;
            font-family: 'Montserrat', sans-serif;
        }
        
        input:focus, select:focus, textarea:focus {
            border-color: #3498db;
            outline: none;
        }
        
        textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        .modal-footer {
            padding: 20px 25px;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: flex-end;
            gap: 15px;
        }
        
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .inventory-grid {
                grid-template-columns: 1fr;
            }
            
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .category-filter {
                overflow-x: auto;
                padding-bottom: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <?php include '../includes/admin_sidebar.php'; ?>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Navigation -->
            <?php include '../includes/admin_navbar.php'; ?>
            
            <!-- Inventory Content -->
            <div class="inventory-content">
                <div class="page-header">
                    <div>
                        <h1 class="page-title">Inventory Management</h1>
                        <p class="page-description">Manage your products and services</p>
                    </div>
                    <button class="btn btn-primary" id="addProductBtn">
                        <i class="fas fa-plus"></i> Add New Product
                    </button>
                </div>
                
                <!-- Category Filter -->
                <div class="category-filter">
                    <button class="category-btn active" data-category="all">All Products</button>
                    <button class="category-btn" data-category="design">Design & Construction</button>
                    <button class="category-btn" data-category="roofing">All Kinds of Roofing</button>
                    <button class="category-btn" data-category="steel">Steel Truss</button>
                    <button class="category-btn" data-category="upvc">uPVC Windows</button>
                    <button class="category-btn" data-category="glass">Glass & Aluminum</button>
                    <button class="category-btn" data-category="cabinet">Modular Cabinet</button>
                    <button class="category-btn" data-category="doors">Combi/Blind & Roll Up Doors</button>
                </div>
                
                <!-- Inventory Grid -->
                <div class="inventory-grid" id="productGrid">
                    <!-- Products will be dynamically inserted here -->
                </div>
            </div>
        </div>
    </div>
    
    <!-- Add/Edit Product Modal -->
    <div class="modal" id="productModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="modalTitle">Add New Product</h2>
                <button class="modal-close" id="closeModal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="productForm">
                    <input type="hidden" id="productId">
                    <div class="form-group">
                        <label for="productCategory">Category</label>
                        <select id="productCategory" required>
                            <option value="">Select Category</option>
                            <option value="design">Design & Construction</option>
                            <option value="roofing">All Kinds of Roofing</option>
                            <option value="steel">Steel Truss</option>
                            <option value="upvc">uPVC Windows</option>
                            <option value="glass">Glass & Aluminum</option>
                            <option value="cabinet">Modular Cabinet</option>
                            <option value="doors">Combi/Blind & Roll Up Doors</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="productName">Product Name</label>
                        <input type="text" id="productName" placeholder="Enter product name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="productDescription">Description</label>
                        <textarea id="productDescription" placeholder="Enter product description" required></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="productPrice">Price (₱)</label>
                            <input type="number" id="productPrice" placeholder="0.00" step="0.01" min="0" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="productStock">Stock Quantity</label>
                            <input type="number" id="productStock" placeholder="0" min="0" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="productUnit">Unit</label>
                            <input type="text" id="productUnit" placeholder="e.g., sqm, piece, set" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="productStatus">Status</label>
                            <select id="productStatus" required>
                                <option value="in-stock">In Stock</option>
                                <option value="low-stock">Low Stock</option>
                                <option value="out-of-stock">Out of Stock</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="productImage">Product Image URL</label>
                        <input type="text" id="productImage" placeholder="Paste image URL here">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline" id="cancelBtn">Cancel</button>
                <button class="btn btn-primary" id="saveProductBtn">Save Product</button>
            </div>
        </div>
    </div>
    
    <!-- Delete Confirmation Modal -->
    <div class="modal" id="deleteModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Confirm Deletion</h2>
                <button class="modal-close" id="closeDeleteModal">&times;</button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete <strong id="deleteProductName"></strong>? This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline" id="cancelDeleteBtn">Cancel</button>
                <button class="btn btn-danger" id="confirmDeleteBtn">Delete Product</button>
            </div>
        </div>
    </div>

    <script>
        // Sample product data
        const products = [
            {
                id: 1,
                category: 'roofing',
                name: 'Metal Roofing Sheets',
                description: 'High-quality galvanized steel roofing sheets with protective coating. Available in various colors and profiles.',
                price: 450,
                stock: 150,
                unit: 'sheet',
                status: 'in-stock',
                image: 'https://images.unsplash.com/photo-1591955506264-3f5a6834570a?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80'
            },
            {
                id: 2,
                category: 'steel',
                name: 'Steel Truss System',
                description: 'Pre-engineered steel truss systems for residential and commercial buildings. Custom sizes available.',
                price: 1200,
                stock: 25,
                unit: 'set',
                status: 'in-stock',
                image: 'https://images.unsplash.com/photo-1581091226033-d5c48150dbaa?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80'
            },
            {
                id: 3,
                category: 'upvc',
                name: 'uPVC Sliding Windows',
                description: 'Energy-efficient uPVC sliding windows with double glazing. Available in standard sizes or custom orders.',
                price: 3500,
                stock: 18,
                unit: 'piece',
                status: 'low-stock',
                image: 'https://images.unsplash.com/photo-1616486029423-aaa4789e8c9a?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto-format&fit=crop&w=600&q=80'
            },
            {
                id: 4,
                category: 'glass',
                name: 'Aluminum Glass Doors',
                description: 'Sliding aluminum glass doors with tempered safety glass. Perfect for modern homes and offices.',
                price: 8500,
                stock: 8,
                unit: 'set',
                status: 'low-stock',
                image: 'https://images.unsplash.com/photo-1571624436279-b272aff752b5?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80'
            },
            {
                id: 5,
                category: 'cabinet',
                name: 'Modular Kitchen Cabinet',
                description: 'Customizable modular kitchen cabinets with durable finish and modern design. Multiple color options available.',
                price: 12500,
                stock: 5,
                unit: 'set',
                status: 'in-stock',
                image: 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80'
            },
            {
                id: 6,
                category: 'doors',
                name: 'Roll Up Door',
                description: 'Commercial-grade roll up doors with secure locking mechanism. Ideal for garages and warehouses.',
                price: 18000,
                stock: 3,
                unit: 'piece',
                status: 'low-stock',
                image: 'https://images.unsplash.com/photo-1586023492125-27a5ce4c2d7f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80'
            }
        ];
        
        // DOM Elements
        const productGrid = document.getElementById('productGrid');
        const productModal = document.getElementById('productModal');
        const deleteModal = document.getElementById('deleteModal');
        const profileModal = document.getElementById('profileModal');
        const productForm = document.getElementById('productForm');
        const profileForm = document.getElementById('profileForm');
        const modalTitle = document.getElementById('modalTitle');
        const deleteProductName = document.getElementById('deleteProductName');
        const profileImage = document.getElementById('profileImage');
        const profileImageInput = document.getElementById('profileImageInput');
        const adminAvatar = document.getElementById('adminAvatar');
        const editProfileBtn = document.getElementById('editProfileBtn');
        const cancelProfileBtn = document.getElementById('cancelProfileBtn');
        const saveProfileBtn = document.getElementById('saveProfileBtn');
        const editProfileImage = document.getElementById('editProfileImage');
        
        // Category names mapping
        const categoryNames = {
            'design': 'Design & Construction',
            'roofing': 'All Kinds of Roofing',
            'steel': 'Steel Truss',
            'upvc': 'uPVC Windows',
            'glass': 'Glass & Aluminum',
            'cabinet': 'Modular Cabinet',
            'doors': 'Combi/Blind & Roll Up Doors'
        };
        
        // Initialize the inventory
        function initInventory() {
            renderProducts('all');
            setupEventListeners();
        }
        
        // Render products based on category
        function renderProducts(category) {
            productGrid.innerHTML = '';
            
            const filteredProducts = category === 'all' 
                ? products 
                : products.filter(product => product.category === category);
            
            if (filteredProducts.length === 0) {
                productGrid.innerHTML = `
                    <div class="no-products">
                        <p>No products found in this category.</p>
                    </div>
                `;
                return;
            }
            
            filteredProducts.forEach(product => {
                const productCard = document.createElement('div');
                productCard.className = 'product-card';
                productCard.innerHTML = `
                    <div class="product-image">
                        ${product.image 
                            ? `<img src="${product.image}" alt="${product.name}">` 
                            : `<div class="placeholder"><i class="fas fa-box"></i></div>`
                        }
                    </div>
                    <div class="product-info">
                        <div class="product-category">${categoryNames[product.category]}</div>
                        <h3 class="product-name">${product.name}</h3>
                        <p class="product-description">${product.description}</p>
                        
                        <div class="product-details">
                            <div class="product-detail">
                                <span class="detail-label">Price</span>
                                <span class="detail-value">₱${product.price.toLocaleString()}</span>
                            </div>
                            <div class="product-detail">
                                <span class="detail-label">Stock</span>
                                <span class="detail-value">${product.stock} ${product.unit}</span>
                            </div>
                            <div class="product-detail">
                                <span class="detail-label">Status</span>
                                <span class="detail-value">
                                    <span class="status ${product.status}">
                                        ${product.status === 'in-stock' ? 'In Stock' : 
                                          product.status === 'low-stock' ? 'Low Stock' : 'Out of Stock'}
                                    </span>
                                </span>
                            </div>
                        </div>
                        
                        <div class="product-actions">
                            <button class="btn btn-outline edit-btn" data-id="${product.id}">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button class="btn btn-danger delete-btn" data-id="${product.id}">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </div>
                    </div>
                `;
                
                productGrid.appendChild(productCard);
            });
        }
        
        // Setup event listeners
        function setupEventListeners() {
            // Category filter buttons
            document.querySelectorAll('.category-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.category-btn').forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    renderProducts(btn.dataset.category);
                });
            });
            
            // Add product button
            document.getElementById('addProductBtn').addEventListener('click', () => {
                openModal();
            });
            
            // Modal close buttons
            document.getElementById('closeModal').addEventListener('click', closeModal);
            document.getElementById('cancelBtn').addEventListener('click', closeModal);
            document.getElementById('closeDeleteModal').addEventListener('click', closeDeleteModal);
            document.getElementById('cancelDeleteBtn').addEventListener('click', closeDeleteModal);
            document.getElementById('closeProfileModal').addEventListener('click', closeProfileModal);
            
            // Save product button
            document.getElementById('saveProductBtn').addEventListener('click', saveProduct);
            
            // Confirm delete button
            document.getElementById('confirmDeleteBtn').addEventListener('click', confirmDelete);
            
            // Edit and delete buttons (delegated event handling)
            productGrid.addEventListener('click', (e) => {
                if (e.target.classList.contains('edit-btn') || e.target.closest('.edit-btn')) {
                    const btn = e.target.classList.contains('edit-btn') ? e.target : e.target.closest('.edit-btn');
                    editProduct(parseInt(btn.dataset.id));
                }
                
                if (e.target.classList.contains('delete-btn') || e.target.closest('.delete-btn')) {
                    const btn = e.target.classList.contains('delete-btn') ? e.target : e.target.closest('.delete-btn');
                    showDeleteModal(parseInt(btn.dataset.id));
                }
            });
            
            // User dropdown
            document.getElementById('userProfile').addEventListener('click', function(e) {
                e.stopPropagation();
                document.getElementById('userDropdown').classList.toggle('active');
            });
            
            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!e.target.closest('#userProfile')) {
                    document.getElementById('userDropdown').classList.remove('active');
                }
            });
            
            // My Profile button
            document.getElementById('myProfileBtn').addEventListener('click', function(e) {
                e.preventDefault();
                document.getElementById('userDropdown').classList.remove('active');
                openProfileModal();
            });
            
            // Profile image edit
            editProfileImage.addEventListener('click', function() {
                profileImageInput.click();
            });
            
            // Profile image change
            profileImageInput.addEventListener('change', function(e) {
                if (e.target.files && e.target.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        profileImage.src = e.target.result;
                        adminAvatar.src = e.target.result;
                    }
                    reader.readAsDataURL(e.target.files[0]);
                }
            });
            
            // Edit profile button
            editProfileBtn.addEventListener('click', function() {
                const inputs = profileForm.querySelectorAll('input');
                inputs.forEach(input => {
                    input.readOnly = false;
                    input.classList.remove('profile-form-input');
                    input.classList.add('profile-form-input-editable');
                });
                
                editProfileBtn.style.display = 'none';
                cancelProfileBtn.style.display = 'block';
                saveProfileBtn.style.display = 'block';
            });
            
            // Cancel profile edit
            cancelProfileBtn.addEventListener('click', function() {
                const inputs = profileForm.querySelectorAll('input');
                inputs.forEach(input => {
                    input.readOnly = true;
                    input.classList.add('profile-form-input');
                    input.classList.remove('profile-form-input-editable');
                    // Reset values to original (in a real app, you would fetch from server)
                    if (input.type === 'text') input.value = 'Admin User';
                    if (input.type === 'email') input.value = 'admin@starroofing.com';
                });
                
                editProfileBtn.style.display = 'block';
                cancelProfileBtn.style.display = 'none';
                saveProfileBtn.style.display = 'none';
            });
            
            // Save profile changes
            saveProfileBtn.addEventListener('click', function() {
                const inputs = profileForm.querySelectorAll('input');
                inputs.forEach(input => {
                    input.readOnly = true;
                    input.classList.add('profile-form-input');
                    input.classList.remove('profile-form-input-editable');
                });
                
                // In a real app, you would send the updated data to the server here
                alert('Profile updated successfully!');
                
                editProfileBtn.style.display = 'block';
                cancelProfileBtn.style.display = 'none';
                saveProfileBtn.style.display = 'none';
            });
        }
        
        // Open modal for adding/editing
        function openModal(product = null) {
            if (product) {
                // Editing existing product
                modalTitle.textContent = 'Edit Product';
                document.getElementById('productId').value = product.id;
                document.getElementById('productCategory').value = product.category;
                document.getElementById('productName').value = product.name;
                document.getElementById('productDescription').value = product.description;
                document.getElementById('productPrice').value = product.price;
                document.getElementById('productStock').value = product.stock;
                document.getElementById('productUnit').value = product.unit;
                document.getElementById('productStatus').value = product.status;
                document.getElementById('productImage').value = product.image || '';
            } else {
                // Adding new product
                modalTitle.textContent = 'Add New Product';
                productForm.reset();
            }
            
            productModal.classList.add('active');
        }
        
        // Close modal
        function closeModal() {
            productModal.classList.remove('active');
        }
        
        // Open profile modal
        function openProfileModal() {
            profileModal.classList.add('active');
        }
        
        // Close profile modal
        function closeProfileModal() {
            profileModal.classList.remove('active');
        }
        
        // Show delete confirmation modal
        function showDeleteModal(productId) {
            const product = products.find(p => p.id === productId);
            if (product) {
                deleteProductName.textContent = product.name;
                deleteModal.classList.add('active');
                deleteModal.dataset.productId = productId;
            }
        }
        
        // Close delete modal
        function closeDeleteModal() {
            deleteModal.classList.remove('active');
        }
        
        // Edit product
        function editProduct(productId) {
            const product = products.find(p => p.id === productId);
            if (product) {
                openModal(product);
            }
        }
        
        // Save product (add or update)
        function saveProduct() {
            // Get form values
            const id = document.getElementById('productId').value;
            const category = document.getElementById('productCategory').value;
            const name = document.getElementById('productName').value;
            const description = document.getElementById('productDescription').value;
            const price = parseFloat(document.getElementById('productPrice').value);
            const stock = parseInt(document.getElementById('productStock').value);
            const unit = document.getElementById('productUnit').value;
            const status = document.getElementById('productStatus').value;
            const image = document.getElementById('productImage').value;
            
            // Validate form
            if (!category || !name || !description || isNaN(price) || isNaN(stock) || !unit || !status) {
                alert('Please fill in all required fields');
                return;
            }
            
            if (id) {
                // Update existing product
                const index = products.findIndex(p => p.id === parseInt(id));
                if (index !== -1) {
                    products[index] = {
                        ...products[index],
                        category,
                        name,
                        description,
                        price,
                        stock,
                        unit,
                        status,
                        image
                    };
                }
            } else {
                // Add new product
                const newId = products.length > 0 ? Math.max(...products.map(p => p.id)) + 1 : 1;
                products.push({
                    id: newId,
                    category,
                    name,
                    description,
                    price,
                    stock,
                    unit,
                    status,
                    image
                });
            }
            
            // Refresh the product grid
            const activeCategory = document.querySelector('.category-btn.active').dataset.category;
            renderProducts(activeCategory);
            
            // Close modal
            closeModal();
            
            // Show success message
            alert(`Product ${id ? 'updated' : 'added'} successfully!`);
        }
        
        // Confirm delete
        function confirmDelete() {
            const productId = parseInt(deleteModal.dataset.productId);
            const index = products.findIndex(p => p.id === productId);
            
            if (index !== -1) {
                products.splice(index, 1);
                
                // Refresh the product grid
                const activeCategory = document.querySelector('.category-btn.active').dataset.category;
                renderProducts(activeCategory);
                
                // Close modal
                closeDeleteModal();
                
                // Show success message
                alert('Product deleted successfully!');
            }
        }
        
        // Initialize the inventory when the page loads
        document.addEventListener('DOMContentLoaded', initInventory);
    </script>
</body>
</html>