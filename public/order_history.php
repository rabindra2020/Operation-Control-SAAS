<?php
require_once '../config.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History | OpControl Premium</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .order-row {
            background: var(--bg-card);
            border-radius: 15px;
            border: 1px solid var(--glass-border);
            margin-bottom: 20px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .order-header {
            padding: 15px 20px;
            background: rgba(255, 255, 255, 0.02);
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--glass-border);
        }

        .order-body {
            padding: 20px;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 20px;
            align-items: start;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status-pending {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }

        .status-served {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }

        .item-list {
            list-style: none;
            padding: 0;
        }

        .item-list li {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 0.9rem;
            color: var(--text-dim);
        }
    </style>
</head>

<body>
    <div class="container animate-fade">
        <header class="top-nav">
            <a href="index.php" class="logo-link">
                <span class="logo-icon" style="font-size: 2rem; margin: 0;">🚀</span>
                <div>
                    <h2 style="font-size: 1.5rem;">OpControl</h2>
                    <p class="text-dim" style="font-size: 0.75rem;">Full Sales & Order History</p>
                </div>
            </a>
            <button onclick="App.logout()" class="btn btn-secondary"
                style="width: auto; padding: 10px 20px;">Logout</button>
        </header>

        <div style="margin-top: 30px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <h1>📈 Sales Audit Log</h1>
                <input type="text" id="orderSearch" placeholder="Search tables or items..."
                    style="width: 300px; padding: 12px; border-radius: 10px; background: var(--glass); border: 1px solid var(--glass-border); color: white;"
                    onkeyup="filterOrders()">
            </div>

            <div id="full-order-history">
                <p class="text-dim">Retrieving financial records...</p>
            </div>
        </div>
    </div>

    <script src="assets/js/app.js"></script>
    <script>
        async function loadOrderHistory() {
            try {
                const orders = await App.apiCall('../api/orders/history.php');
                if (orders.error) throw new Error(orders.error);
                renderOrders(orders);
            } catch (e) {
                console.error("History Load Error:", e);
                document.getElementById('full-order-history').innerHTML = `
                    <div class="stat-card" style="border-left: 5px solid var(--danger);">
                        <h3 class="text-danger">⚠️ Access Error</h3>
                        <p>${e.message}</p>
                        <p style="font-size: 0.8rem; margin-top: 10px;" class="text-dim">Make sure you are logged in as a Manager or Owner. Staff do not have access to sales audit logs.</p>
                        <button onclick="location.reload()" class="btn btn-secondary" style="margin-top: 15px; width: auto;">Retry Connection</button>
                    </div>
                `;
            }
        }

        function renderOrders(orders) {
            const container = document.getElementById('full-order-history');
            if (orders.length === 0) {
                container.innerHTML = '<p class="text-dim">No orders found in the database.</p>';
                return;
            }

            container.innerHTML = orders.map(order => `
                <div class="order-row animate-fade">
                    <div class="order-header">
                        <div style="display: flex; gap: 20px; align-items: center;">
                            <span style="font-weight: 800; font-size: 1.1rem; color: var(--primary);">TABLE #${order.table_number}</span>
                            <span class="status-badge status-${order.status}">${order.status}</span>
                        </div>
                        <div class="text-dim" style="font-size: 0.85rem;">${new Date(order.created_at).toLocaleString()}</div>
                    </div>
                    <div class="order-body">
                        <div>
                            <span style="display: block; font-size: 0.75rem; color: var(--text-dim); margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px;">Items Ordered</span>
                            <ul class="item-list">
                                ${order.items.map(item => `
                                    <li>
                                        <span>${item.quantity}x ${item.item_name}</span>
                                        <span>$${(item.price * item.quantity).toFixed(2)}</span>
                                    </li>
                                `).join('')}
                            </ul>
                        </div>
                        <div style="text-align: center;">
                            <span style="display: block; font-size: 0.75rem; color: var(--text-dim); margin-bottom: 10px; text-transform: uppercase;">Order #</span>
                            <strong style="font-size: 1.2rem;">${order.id}</strong>
                        </div>
                        <div style="text-align: right;">
                            <span style="display: block; font-size: 0.75rem; color: var(--text-dim); margin-bottom: 10px; text-transform: uppercase;">Total Revenue</span>
                            <strong style="font-size: 1.5rem; color: var(--success); display: block; margin-bottom: 10px;">$${parseFloat(order.total_amount).toFixed(2)}</strong>
                            <button onclick="window.open('print_bill.php?id=${order.id}', '_blank')" class="btn btn-secondary" style="width: auto; padding: 5px 12px; font-size: 0.75rem;">Print Bill 📄</button>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        function filterOrders() {
            const query = document.getElementById('orderSearch').value.toLowerCase();
            const cards = document.getElementsByClassName('order-row');
            for (let card of cards) {
                card.style.display = card.innerText.toLowerCase().includes(query) ? 'flex' : 'none';
            }
        }

        window.onload = loadOrderHistory;
    </script>
</body>

</html>