<?php 
session_start();
$isLoggedIn = isset($_SESSION['user']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Pasttimes · Sell & browse vintage fashion</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&family=Space+Grotesk:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background-color: #FCF9F4; color: #2E241F; line-height: 1.5; }
        h1, h2, h3, .logo { font-family: 'Space Grotesk', monospace; font-weight: 500; letter-spacing: -0.02em; }
        .container { max-width: 1400px; margin: 0 auto; padding: 0 32px; }
        .site-header { background: #FFFFFF; border-bottom: 1px solid #EAE2D7; position: sticky; top: 0; z-index: 100; background: rgba(255, 255, 255, 0.96); backdrop-filter: blur(2px); }
        .header-row { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 20px; padding: 16px 0; }
        .logo { font-size: 1.8rem; font-weight: 600; color: #5F4B3A; }
        .logo span { font-size: 0.7rem; font-weight: 400; color: #AB8E6C; display: block; }
        .search-wrapper { flex: 1; max-width: 380px; position: relative; }
        .search-wrapper input { width: 100%; padding: 10px 16px 10px 42px; background: #F7F3EF; border: 1px solid #E5DCD2; border-radius: 60px; }
        .search-wrapper i { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #9B7B5C; }
        .header-actions { display: flex; gap: 24px; align-items: center; }
        .icon-btn { background: none; border: none; font-size: 1.35rem; cursor: pointer; color: #5F4B3A; position: relative; text-decoration: none; }
        .cart-badge { position: absolute; top: -8px; right: -12px; background: #D67E3A; color: white; font-size: 0.7rem; border-radius: 30px; width: 18px; height: 18px; display: flex; align-items: center; justify-content: center; }
        .btn-primary { background-color: #D67E3A; border: none; padding: 12px 32px; border-radius: 40px; font-weight: 600; color: white; cursor: pointer; }
        .btn-secondary { background: #F2EBE2; border: none; padding: 8px 20px; border-radius: 40px; cursor: pointer; color: #5F4B3A; text-decoration: none; font-size: 0.9rem; }
        .tabs { display: flex; gap: 8px; margin: 32px 0 24px; border-bottom: 1px solid #EFE6DD; padding-bottom: 8px; }
        .tab-btn { background: none; border: none; padding: 8px 24px; font-size: 1rem; font-weight: 500; cursor: pointer; border-radius: 40px; transition: 0.2s; }
        .tab-btn.active { background: #5F4B3A; color: white; }
        .listing-form { background: white; border-radius: 32px; padding: 32px; margin-bottom: 40px; border: 1px solid #EFE5DC; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin-bottom: 24px; }
        .form-field { display: flex; flex-direction: column; gap: 6px; }
        .form-field label { font-weight: 600; font-size: 0.85rem; }
        .form-field input, .form-field select, .form-field textarea { padding: 10px 12px; border: 1px solid #E2D7CD; border-radius: 20px; background: #FCFAF7; }
        .image-upload-wrapper { display: flex; flex-direction: column; gap: 8px; }
        .image-upload-area { position: relative; border: 2px dashed #D9CEC2; border-radius: 20px; padding: 20px; text-align: center; cursor: pointer; transition: 0.2s; background: #FCFAF7; min-height: 100px; display: flex; align-items: center; justify-content: center; flex-direction: column; gap: 8px; overflow: hidden; }
        .image-upload-area:hover { border-color: #AB8E6C; background: #F7F3EF; }
        .image-upload-area.has-image { border-style: solid; border-color: #C4B5A3; padding: 8px; }
        .upload-placeholder { color: #9B8B7A; font-size: 0.9rem; }
        .upload-placeholder i { font-size: 2rem; display: block; margin-bottom: 6px; color: #AB8E6C; }
        .image-upload-area img { max-width: 100%; max-height: 180px; border-radius: 14px; object-fit: contain; }
        .remove-image-btn { position: absolute; top: 8px; right: 8px; background: rgba(0, 0, 0, 0.55); color: white; border: none; border-radius: 50%; width: 28px; height: 28px; cursor: pointer; font-size: 1rem; display: flex; align-items: center; justify-content: center; z-index: 5; transition: 0.2s; }
        .remove-image-btn:hover { background: rgba(180, 60, 40, 0.85); }
        .image-upload-area input[type="file"] { position: absolute; inset: 0; opacity: 0; cursor: pointer; z-index: 2; }
        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 32px; margin-top: 24px; }
        .product-card { background: white; border-radius: 28px; overflow: hidden; border: 1px solid #F0E7DF; transition: 0.2s; cursor: pointer; }
        .product-card:hover { transform: translateY(-4px); box-shadow: 0 20px 30px -12px rgba(0, 0, 0, 0.08); }
        .product-img { background: #F7F1EA; height: 200px; display: flex; align-items: center; justify-content: center; font-size: 3rem; overflow: hidden; }
        .product-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .product-img .emoji-fallback { font-size: 3.5rem; }
        .product-info { padding: 16px; }
        .price { font-weight: 700; color: #D67E3A; margin: 6px 0; }
        .condition-badge { background: #EFF5EA; padding: 2px 10px; border-radius: 40px; font-size: 0.7rem; display: inline-block; }
        .card-buttons { display: flex; gap: 10px; margin-top: 12px; }
        .btn-outline { background: transparent; border: 1px solid #D9CEC2; padding: 6px 12px; border-radius: 40px; cursor: pointer; font-size: 0.75rem; }
        .btn-add { background: #5F4B3A; color: white; border: none; }
        .modal-overlay { position: fixed; top: 0; right: 0; bottom: 0; left: 0; background: rgba(0, 0, 0, 0.5); visibility: hidden; opacity: 0; transition: 0.2s; z-index: 300; display: flex; align-items: center; justify-content: center; }
        .modal-overlay.open { visibility: visible; opacity: 1; }
        .modal-content { background: white; border-radius: 32px; padding: 32px; max-width: 500px; width: 90%; max-height: 80vh; overflow-y: auto; position: relative; box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15); }
        .modal-close { position: absolute; top: 16px; right: 24px; font-size: 1.8rem; background: none; border: none; cursor: pointer; color: #5F4B3A; }
        .modal-product-img { background: #F7F1EA; border-radius: 20px; height: 250px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px; font-size: 4rem; overflow: hidden; }
        .modal-product-img img { width: 100%; height: 100%; object-fit: cover; }
        .modal-details { display: flex; flex-direction: column; gap: 8px; }
        .modal-details .modal-price { font-size: 1.5rem; font-weight: 700; color: #D67E3A; }
        .modal-actions { display: flex; gap: 12px; margin-top: 20px; }
        .cart-overlay { position: fixed; top: 0; right: 0; bottom: 0; left: 0; background: rgba(0, 0, 0, 0.25); visibility: hidden; opacity: 0; transition: 0.2s; z-index: 200; }
        .cart-drawer { position: fixed; top: 0; right: 0; width: 380px; height: 100%; background: white; padding: 28px 24px; transform: translateX(100%); transition: transform 0.3s; z-index: 201; display: flex; flex-direction: column; }
        .cart-overlay.open { visibility: visible; opacity: 1; }
        .cart-overlay.open .cart-drawer { transform: translateX(0); }
        .cart-item { display: flex; gap: 12px; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid #eee; }
        .cart-item-img { width: 55px; height: 55px; background: #F4EDE5; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; overflow: hidden; flex-shrink: 0; }
        .cart-item-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
        footer { margin-top: 48px; text-align: center; padding: 24px; color: #9B8B7A; border-top: 1px solid #EADFD4; }
        @media (max-width: 700px) { .container { padding: 0 16px; } .product-grid { grid-template-columns: 1fr 1fr; } .cart-drawer { width: 100%; max-width: 380px; } .modal-content { padding: 20px; } }
    </style>
</head>
<body>

<div class="site-header">
    <div class="container header-row">
        <div class="logo">PASTTIMES<span>secondhand · timeless</span></div>
        <div class="search-wrapper">
            <i class="fas fa-search"></i>
            <input type="text" id="searchInput" placeholder="Search vintage finds...">
        </div>
        <div class="header-actions">
            <?php if ($isLoggedIn): ?>
                <a href="my_account.php" class="icon-btn" title="My Account"><i class="fas fa-user"></i></a>
            <?php else: ?>
                <a href="loginpage.php" class="btn-secondary" style="padding: 8px 16px;">Login</a>
            <?php endif; ?>
            <button class="icon-btn" id="cartIconBtn"><i class="fas fa-bag-shopping"></i><span id="cartCount" class="cart-badge">0</span></button>
        </div>
    </div>
</div>

<div class="container">
    <?php if (isset($_GET['message'])): ?>
        <div style="background: #EFF5EA; padding: 12px; border-radius: 20px; margin-bottom: 20px; text-align: center;">
            <?php echo htmlspecialchars($_GET['message']); ?>
        </div>
    <?php endif; ?>
    <div class="tabs">
        <button class="tab-btn active" data-tab="browse">🛍️ Browse</button>
        <button class="tab-btn" data-tab="sell">📦 Sell an item</button>
    </div>

    <div id="browseSection">
        <div class="categories-row" id="categoryList" style="display:flex; gap:12px; flex-wrap:wrap; margin-bottom:24px;">
            <button data-cat="all" class="cat-pill active" style="background:#5F4B3A; color:white; border:none; padding:6px 18px; border-radius:40px;">All</button>
            <button data-cat="Women" class="cat-pill" style="background:#F2EBE2; border:none; padding:6px 18px; border-radius:40px;">Women's</button>
            <button data-cat="Men" class="cat-pill">Men's</button>
            <button data-cat="Denim" class="cat-pill">Denim</button>
            <button data-cat="Accessories" class="cat-pill">Accessories</button>
        </div>
        <div class="product-grid" id="productGrid"></div>
    </div>

    <div id="sellSection" style="display: none;">
        <form class="listing-form" action="upload.php" method="post" enctype="multipart/form-data">
            <h2 style="margin-bottom: 24px;">✨ List a new item</h2>
            <div class="form-grid">
                <div class="form-field">
                    <label>Title *</label>
                    <input type="text" name="title" placeholder="e.g., Vintage Levi's jacket" required>
                </div>
                <div class="form-field">
                    <label>Price (R) *</label>
                    <input type="number" name="price" placeholder="29.99" step="0.01" min="0.01" required>
                </div>
                <div class="form-field">
                    <label>Category</label>
                    <select name="category">
                        <option>Women</option>
                        <option>Men</option>
                        <option>Denim</option>
                        <option>Accessories</option>
                    </select>
                </div>
                <div class="form-field">
                    <label>Size</label>
                    <select name="size">
                        <option>XS</option><option>S</option><option>M</option><option>L</option><option>XL</option><option>One</option>
                    </select>
                </div>
                <div class="form-field">
                    <label>Condition</label>
                    <select name="condition">
                        <option>Excellent</option><option>Very Good</option><option>Good</option>
                    </select>
                </div>
                <div class="form-field" style="grid-column: span 2;">
                    <label>Upload Image</label>
                    <div class="image-upload-wrapper">
                        <div class="image-upload-area" id="imageUploadArea">
                            <div class="upload-placeholder" id="uploadPlaceholder">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <span>Click to upload a photo</span>
                            </div>
                            <img id="imagePreview" src="" alt="Preview" style="display: none;">
                            <button class="remove-image-btn" id="removeImageBtn" type="button" style="display: none;" title="Remove image">&times;</button>
                            <input type="file" name="image" accept="image/png, image/jpeg, image/webp, image/gif" id="imageInput">
                        </div>
                        <span style="font-size:0.72rem; color:#9B8B7A;">📸 JPG, PNG, WebP or GIF</span>
                    </div>
                </div>
                <div class="form-field" style="grid-column: span 2;">
                    <label>Description</label>
                    <textarea name="description" rows="2" placeholder="Describe condition, era, fabric..."></textarea>
                </div>
            </div>
            <input type="submit" class="btn-primary" value="➕ Add to marketplace">
        </form>
    </div>
</div>

<div class="modal-overlay" id="productModalOverlay">
    <div class="modal-content">
        <button class="modal-close" id="closeModalBtn">&times;</button>
        <div class="modal-product-img" id="modalProductImg"></div>
        <div class="modal-details">
            <h2 id="modalProductName"></h2>
            <span class="modal-price" id="modalProductPrice"></span>
            <div><span id="modalProductCondition" class="condition-badge"></span></div>
            <p id="modalProductDesc" style="margin-top: 8px; color: #5F4B3A;"></p>
            <p><strong>Size:</strong> <span id="modalProductSize"></span></p>
        </div>
        <div class="modal-actions">
            <button class="btn-primary" id="modalAddToCartBtn">🛒 Add to bag</button>
        </div>
    </div>
</div>

<div id="cartOverlay" class="cart-overlay">
    <div class="cart-drawer">
        <div style="display: flex; justify-content: space-between; margin-bottom: 24px;">
            <h3>Your bag</h3>
            <button id="closeCartBtn" style="background:none; border:none; font-size: 1.8rem;">&times;</button>
        </div>
        <div id="cartItemsList" style="flex:1; overflow-y: auto;"></div>
        <div style="border-top:1px solid #ddd; padding-top: 16px; margin-top: 16px;">
            <div><strong>Total: $<span id="cartTotal">0.00</span></strong></div>
            <button class="btn-primary" id="checkoutBtn" style="width:100%; margin-top: 16px;">Checkout →</button>
        </div>
    </div>
</div>

<footer>
    <p>♻️ Pasttimes — preloved with purpose | every new listing adds character 🌿</p>
</footer>

<script>
    // ---------- Load products from server ----------
    let products = <?php
        require_once 'db_connect.php';
        $baseUrl = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']);
        $result = mysqli_query($conn, "SELECT id, name, price, category, size, `condition`, description, image_path FROM products ORDER BY id DESC");
        $prods = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $prods[] = [
                'id' => $row['id'],
                'name' => $row['name'],
                'price' => (float)$row['price'],
                'category' => $row['category'],
                'size' => $row['size'],
                'condition' => $row['condition'],
                'description' => $row['description'],
                'imageData' => $row['image_path'] ? $baseUrl . '/' . $row['image_path'] : null
            ];
        }
        echo json_encode($prods);
    ?>;

    // ---------- Helper: emoji fallback ----------
    function getDefaultEmoji(category) {
        const map = { 'Women': '👗', 'Men': '🧥', 'Denim': '👖', 'Accessories': '👜' };
        return map[category] || '👕';
    }

    // ---------- Cart logic with localStorage ----------
    let cart = [];

    function loadCart() {
        try {
            const saved = localStorage.getItem('pasttimes_cart');
            if (saved) {
                cart = JSON.parse(saved);
                cart = cart.filter(item => item.id && item.name && item.price && item.qty);
            }
        } catch(e) { cart = []; }
    }

    function saveCart() {
        localStorage.setItem('pasttimes_cart', JSON.stringify(cart));
    }

    function updateCartUI() {
        const totalQty = cart.reduce((s, i) => s + i.qty, 0);
        document.getElementById('cartCount').innerText = totalQty;
        const container = document.getElementById('cartItemsList');
        if (!container) return;
        if (cart.length === 0) {
            container.innerHTML = '<div style="padding: 20px; text-align:center;">Your bag is empty 🛒</div>';
            document.getElementById('cartTotal').innerText = '0.00';
            return;
        }
        let total = 0;
        container.innerHTML = cart.map(item => {
            total += item.price * item.qty;
            const imgHtml = item.imageData ?
                `<img src="${item.imageData}" alt="${item.name}">` :
                `<span>${item.imgIcon || getDefaultEmoji(item.category)}</span>`;
            return `
                <div class="cart-item">
                    <div class="cart-item-img">${imgHtml}</div>
                    <div style="flex:1"><strong>${escapeHtml(item.name)}</strong><br>$${item.price} x ${item.qty}</div>
                    <button class="remove-cart-item" data-id="${item.id}" style="background:none; border:none; cursor:pointer;">🗑️</button>
                </div>
            `;
        }).join('');
        document.getElementById('cartTotal').innerText = total.toFixed(2);
        document.querySelectorAll('.remove-cart-item').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const id = parseInt(btn.dataset.id);
                cart = cart.filter(i => i.id !== id);
                saveCart();
                updateCartUI();
            });
        });
    }

    function addToCart(product) {
        const existing = cart.find(i => i.id === product.id);
        if (existing) {
            existing.qty += 1;
        } else {
            cart.push({ ...product, qty: 1 });
        }
        saveCart();
        updateCartUI();
        const btn = document.querySelector(`.add-to-cart[data-id="${product.id}"]`);
        if (btn) {
            const originalText = btn.innerText;
            btn.innerText = '✓ Added!';
            setTimeout(() => btn.innerText = originalText, 800);
        }
    }

    function escapeHtml(str) {
        if (!str) return '';
        return str.replace(/[&<>]/g, function(m) {
            if (m === '&') return '&amp;';
            if (m === '<') return '&lt;';
            if (m === '>') return '&gt;';
            return m;
        });
    }

    // ---------- Image upload preview ----------
    const imageInput = document.getElementById('imageInput');
    const previewImg = document.getElementById('imagePreview');
    const uploadPlaceholder = document.getElementById('uploadPlaceholder');
    const removeImageBtn = document.getElementById('removeImageBtn');
    const uploadArea = document.getElementById('imageUploadArea');

    if (imageInput && previewImg && uploadPlaceholder && removeImageBtn) {
        imageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(ev) {
                    previewImg.src = ev.target.result;
                    previewImg.style.display = 'block';
                    uploadPlaceholder.style.display = 'none';
                    removeImageBtn.style.display = 'flex';
                    uploadArea.classList.add('has-image');
                };
                reader.readAsDataURL(file);
            } else {
                previewImg.style.display = 'none';
                uploadPlaceholder.style.display = 'flex';
                removeImageBtn.style.display = 'none';
                uploadArea.classList.remove('has-image');
            }
        });

        removeImageBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            imageInput.value = '';
            previewImg.src = '';
            previewImg.style.display = 'none';
            uploadPlaceholder.style.display = 'flex';
            removeImageBtn.style.display = 'none';
            uploadArea.classList.remove('has-image');
        });
    }

    // ---------- Product rendering & filtering ----------
    let currentCategory = 'all';
    let searchTerm = '';

    function renderProducts() {
        const filtered = products.filter(p => {
            if (currentCategory !== 'all' && p.category !== currentCategory) return false;
            if (searchTerm && !p.name.toLowerCase().includes(searchTerm) && !(p.description && p.description.toLowerCase().includes(searchTerm))) return false;
            return true;
        });
        const grid = document.getElementById('productGrid');
        if (!grid) return;
        if (filtered.length === 0) {
            grid.innerHTML = '<div style="grid-column:1/-1; text-align:center; padding:40px;">✨ No vintage pieces found. Be the first to list one! ✨</div>';
            return;
        }
        grid.innerHTML = filtered.map(p => {
            const imgHtml = p.imageData ?
                `<img src="${p.imageData}" alt="${p.name}">` :
                `<span class="emoji-fallback">${getDefaultEmoji(p.category)}</span>`;
            return `
                <div class="product-card" data-product-id="${p.id}">
                    <div class="product-img">${imgHtml}</div>
                    <div class="product-info">
                        <div class="product-title">${escapeHtml(p.name)}</div>
                        <div class="price">$${p.price}</div>
                        <div><span class="condition-badge">${p.condition}</span></div>
                        <div class="card-buttons">
                            <button class="btn-outline quick-view" data-id="${p.id}">Quick view</button>
                            <button class="btn-outline btn-add add-to-cart" data-id="${p.id}">Add</button>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
        attachGridEvents();
    }

    function attachGridEvents() {
        document.querySelectorAll('.add-to-cart').forEach(btn => {
            btn.removeEventListener('click', window.addToCartHandler);
            const handler = (e) => {
                e.stopPropagation();
                const id = parseInt(btn.dataset.id);
                const prod = products.find(p => p.id === id);
                if (prod) addToCart(prod);
            };
            btn.addEventListener('click', handler);
            btn._handler = handler;
        });
        document.querySelectorAll('.quick-view').forEach(btn => {
            btn.removeEventListener('click', window.quickViewHandler);
            const handler = (e) => {
                e.stopPropagation();
                const id = parseInt(btn.dataset.id);
                const prod = products.find(p => p.id === id);
                if (prod) openProductModal(prod);
            };
            btn.addEventListener('click', handler);
            btn._handler = handler;
        });
        document.querySelectorAll('.product-card').forEach(card => {
            card.removeEventListener('click', window.cardClickHandler);
            const handler = () => {
                const id = parseInt(card.dataset.productId);
                const prod = products.find(p => p.id === id);
                if (prod) openProductModal(prod);
            };
            card.addEventListener('click', handler);
            card._handler = handler;
        });
    }

    // ---------- Product modal ----------
    function openProductModal(product) {
        const overlay = document.getElementById('productModalOverlay');
        document.getElementById('modalProductName').innerText = product.name;
        document.getElementById('modalProductPrice').innerText = `$${product.price}`;
        document.getElementById('modalProductCondition').innerText = product.condition;
        document.getElementById('modalProductDesc').innerText = product.description || '';
        document.getElementById('modalProductSize').innerText = product.size;

        const imgContainer = document.getElementById('modalProductImg');
        if (product.imageData) {
            imgContainer.innerHTML = `<img src="${product.imageData}" alt="${product.name}">`;
        } else {
            imgContainer.innerHTML = `<span style="font-size:4rem;">${getDefaultEmoji(product.category)}</span>`;
        }

        const modalAddBtn = document.getElementById('modalAddToCartBtn');
        modalAddBtn.onclick = () => {
            addToCart(product);
            overlay.classList.remove('open');
        };
        overlay.classList.add('open');
    }

    // ---------- UI initialization ----------
    function initTabs() {
        const browseBtn = document.querySelector('[data-tab="browse"]');
        const sellBtn = document.querySelector('[data-tab="sell"]');
        const browseSec = document.getElementById('browseSection');
        const sellSec = document.getElementById('sellSection');
        browseBtn.addEventListener('click', () => {
            browseBtn.classList.add('active');
            sellBtn.classList.remove('active');
            browseSec.style.display = 'block';
            sellSec.style.display = 'none';
        });
        sellBtn.addEventListener('click', () => {
            sellBtn.classList.add('active');
            browseBtn.classList.remove('active');
            browseSec.style.display = 'none';
            sellSec.style.display = 'block';
        });
    }

    function initFilters() {
        const catBtns = document.querySelectorAll('.cat-pill');
        catBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                catBtns.forEach(b => {
                    b.style.background = '#F2EBE2';
                    b.style.color = '#2E241F';
                });
                btn.style.background = '#5F4B3A';
                btn.style.color = 'white';
                currentCategory = btn.getAttribute('data-cat');
                renderProducts();
            });
        });
        document.getElementById('searchInput').addEventListener('input', (e) => {
            searchTerm = e.target.value.toLowerCase();
            renderProducts();
        });
    }

    function initCartDrawer() {
        const cartIcon = document.getElementById('cartIconBtn');
        const overlay = document.getElementById('cartOverlay');
        const closeCart = document.getElementById('closeCartBtn');
        const checkoutBtn = document.getElementById('checkoutBtn');
        cartIcon.addEventListener('click', () => overlay.classList.add('open'));
        closeCart.addEventListener('click', () => overlay.classList.remove('open'));
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) overlay.classList.remove('open');
        });
        if (checkoutBtn) {
            checkoutBtn.addEventListener('click', () => {
                alert('Checkout feature will be implemented soon. Your items are saved in the cart.');
            });
        }
    }

    function initModalClose() {
        const overlay = document.getElementById('productModalOverlay');
        const closeBtn = document.getElementById('closeModalBtn');
        closeBtn.addEventListener('click', () => overlay.classList.remove('open'));
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) overlay.classList.remove('open');
        });
    }

    // Start everything
    loadCart();
    renderProducts();
    initTabs();
    initFilters();
    initCartDrawer();
    initModalClose();
    updateCartUI();
</script>
</body>
</html>