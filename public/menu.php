<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu | Elite Experience</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .star-rating {
            display: flex;
            gap: 5px;
            margin-top: 10px;
            cursor: pointer;
        }

        .star {
            font-size: 1.2rem;
            color: #4b5563;
            transition: color 0.2s;
        }

        .star.active {
            color: #facc15;
        }

        .feedback-overlay,
        .order-overlay {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            padding: 25px;
            background: var(--bg-card);
            border-top: 2px solid var(--primary);
            display: none;
            z-index: 1000;
            animation: slideUp 0.3s ease;
            box-shadow: 0 -10px 40px rgba(0, 0, 0, 0.5);
            border-radius: 20px 20px 0 0;
        }

        .cart-bar {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            width: 90%;
            max-width: 500px;
            background: var(--primary);
            color: white;
            padding: 15px 25px;
            border-radius: 50px;
            display: none;
            justify-content: space-between;
            align-items: center;
            z-index: 900;
            box-shadow: 0 10px 25px rgba(99, 102, 241, 0.4);
            cursor: pointer;
            font-weight: 700;
        }

        @keyframes slideUp {
            from {
                transform: translateY(100%);
            }

            to {
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>
    <div class="qr-menu-header" style="padding-top: 40px;">
        <h1 id="rest-name">Elite Bistro</h1>
        <p class="text-dim">Experience fine dining at your fingertips</p>
    </div>

    <div class="menu-grid" id="menu-container" style="padding-bottom: 100px;"></div>

    <!-- Active Cart Bar -->
    <div id="cart-bar" class="cart-bar" onclick="openOrderModal()">
        <span id="cart-count">0 Items</span>
        <span>View Order & Checkout 🛒</span>
        <span id="cart-total">$0.00</span>
    </div>

    <!-- Feedback Modal -->
    <div id="feedback-panel" class="feedback-overlay">
        <h3 id="rate-item-name">Rate Dish</h3>
        <div class="star-rating" id="star-selector">
            <span class="star" data-val="1">★</span>
            <span class="star" data-val="2">★</span>
            <span class="star" data-val="3">★</span>
            <span class="star" data-val="4">★</span>
            <span class="star" data-val="5">★</span>
        </div>
        <textarea id="feedback-comment" placeholder="Optional comments..."
            style="width: 100%; margin-top: 15px; background: var(--glass); border: 1px solid var(--glass-border); padding: 12px; color: white; border-radius: 10px;"></textarea>
        <div style="display: flex; gap: 10px; margin-top: 20px;">
            <button class="btn btn-primary" onclick="submitFeedback()">Submit Review</button>
            <button class="btn btn-secondary" onclick="closeFeedback()">Cancel</button>
        </div>
    </div>

    <!-- Order Checkout Modal -->
    <div id="order-panel" class="order-overlay">
        <h2>🍽️ Confirm Your Order</h2>
        <div class="form-group" style="margin-top: 20px;">
            <label>Select Table Number</label>
            <select id="table-select" class="premium-select" style="background: var(--glass);">
                <option value="1">Table 1</option>
                <option value="2">Table 2</option>
                <option value="3">Table 3</option>
                <option value="4">Table 4</option>
                <option value="5">Table 5 (VIP)</option>
                <option value="6">Bar Counter</option>
            </select>
        </div>

        <div id="order-summary"
            style="max-height: 200px; overflow-y: auto; margin-top: 15px; border-top: 1px solid var(--glass-border); padding-top: 15px;">
            <!-- Cart items injected here -->
        </div>

        <div
            style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px; font-weight: 700; font-size: 1.2rem;">
            <span>Grand Total:</span>
            <span id="checkout-total" style="color: var(--success);">$0.00</span>
        </div>

        <div style="display: flex; gap: 10px; margin-top: 20px;">
            <button class="btn btn-primary" onclick="submitOrder()">Place Order Now</button>
            <button class="btn btn-secondary" onclick="closeOrderModal()">Back to Menu</button>
        </div>
    </div>

    <script src="assets/js/app.js"></script>
    <script>
        let currentItemId = null;
        let selectedRating = 0;
        let cart = [];
        const rid = new URLSearchParams(window.location.search).get('rid') || 1;

        async function loadMenu() {
            try {
                const items = await App.apiCall(`../api/menu/list.php?restaurant_id=${rid}`);
                const container = document.getElementById('menu-container');
                container.innerHTML = items.map(item => `
                    <div class="menu-item-card animate-fade">
                        <img src="${item.image_url}" class="menu-item-img">
                        <div class="menu-item-info">
                            <div style="display: flex; justify-content: space-between;">
                                <h4>${item.name}</h4>
                                <strong style="color: var(--success);">$${item.price}</strong>
                            </div>
                            <p style="font-size: 0.8rem; color: var(--text-dim); margin-top: 5px; height: 35px; overflow: hidden;">${item.description || ''}</p>
                            <div style="display: flex; gap: 8px; margin-top: 15px;">
                                <button onclick="addToCart(${item.id}, '${item.name.replace(/'/g, "\\'")}', ${item.price})" class="btn btn-primary" style="flex: 2; padding: 8px;">Add +</button>
                                <button onclick="openFeedback(${item.id}, '${item.name.replace(/'/g, "\\'")}')" class="btn btn-secondary" style="flex: 1; padding: 8px; font-size: 0.7rem;">⭐ Rate</button>
                            </div>
                        </div>
                    </div>
                `).join('');
            } catch (e) { console.error(e); }
        }

        // Cart Logic
        function addToCart(id, name, price) {
            const existing = cart.find(i => i.id === id);
            if (existing) {
                existing.quantity++;
            } else {
                cart.push({ id, name, price, quantity: 1 });
            }
            updateCartUI();
            App.showAlert(`Added ${name} to order!`, 'success');
        }

        function updateCartUI() {
            const bar = document.getElementById('cart-bar');
            if (cart.length === 0) {
                bar.style.display = 'none';
                return;
            }
            bar.style.display = 'flex';
            const count = cart.reduce((acc, i) => acc + i.quantity, 0);
            const total = cart.reduce((acc, i) => acc + (i.price * i.quantity), 0);
            document.getElementById('cart-count').textContent = `${count} Items`;
            document.getElementById('cart-total').textContent = `$${total.toFixed(2)}`;
        }

        function openOrderModal() {
            const summary = document.getElementById('order-summary');
            const total = cart.reduce((acc, i) => acc + (i.price * i.quantity), 0);

            summary.innerHTML = cart.map(i => `
                <div style="display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 0.9rem;">
                    <span>${i.quantity}x ${i.name}</span>
                    <span>$${(i.price * i.quantity).toFixed(2)}</span>
                </div>
            `).join('');

            document.getElementById('checkout-total').textContent = `$${total.toFixed(2)}`;
            document.getElementById('order-panel').style.display = 'block';
        }

        function closeOrderModal() {
            document.getElementById('order-panel').style.display = 'none';
        }

        async function submitOrder() {
            const table = document.getElementById('table-select').value;
            try {
                await App.apiCall('../api/orders/create.php', 'POST', {
                    restaurant_id: rid,
                    table_number: table,
                    items: cart
                });
                cart = [];
                updateCartUI();
                closeOrderModal();
                App.showAlert('Order placed! Chef is notified 👨‍🍳', 'success');
            } catch (e) { App.showAlert('Failed to place order', 'danger'); }
        }

        // Feedback Logic (Existing)
        function openFeedback(id, name) {
            currentItemId = id;
            document.getElementById('rate-item-name').textContent = `Rate ${name}`;
            document.getElementById('feedback-panel').style.display = 'block';
        }
        function closeFeedback() { document.getElementById('feedback-panel').style.display = 'none'; }
        document.getElementById('star-selector').addEventListener('click', e => {
            if (e.target.classList.contains('star')) {
                selectedRating = parseInt(e.target.dataset.val);
                updateStars(selectedRating);
            }
        });
        function updateStars(val) {
            const stars = document.querySelectorAll('.star');
            stars.forEach((s, i) => s.classList.toggle('active', i < val));
        }
        async function submitFeedback() {
            if (selectedRating === 0) return App.showAlert('Select stars', 'warning');
            try {
                await App.apiCall('../api/menu/rate.php', 'POST', {
                    menu_item_id: currentItemId, rating: selectedRating,
                    comment: document.getElementById('feedback-comment').value
                });
                App.showAlert('Feedback sent!', 'success');
                closeFeedback();
            } catch (e) { App.showAlert('Failed', 'danger'); }
        }

        loadMenu();
    </script>
</body>

</html>