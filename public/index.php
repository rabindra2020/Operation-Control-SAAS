<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SaaS Dashboard | OpControl Hero</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .hero-banner {
            background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        .badge-grid {
            display: flex;
            gap: 10px;
            margin-top: 10px;
            flex-wrap: wrap;
        }

        .badge-icon {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .badge-icon:hover {
            transform: translateY(-5px) scale(1.1);
            background: white;
        }

        .prediction-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 10px;
            border-left: 5px solid;
            background: rgba(255, 255, 255, 0.03);
        }

        .prediction-pill.danger {
            border-color: var(--danger);
        }

        .prediction-pill.info {
            border-color: var(--primary);
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Hero Header -->
        <div class="hero-banner animate-fade">
            <div>
                <h1 id="restaurant-name">Elite Bistro</h1>
                <p style="font-size: 1.1rem; opacity: 0.9;">Hello, <span id="staff-name"
                        style="font-weight: 700;">Admin</span> 👑</p>
                <div class="badge-grid" id="staff-badges">
                    <!-- Badges for Staff Achievements -->
                    <div class="badge-icon" title="Zero Waste Streak">🔥</div>
                    <div class="badge-icon" title="SOP King">🏆</div>
                    <div class="badge-icon" title="Punctual Staff">🕒</div>
                </div>
            </div>

            <div style="text-align: right; display: flex; flex-direction: column; align-items: flex-end; gap: 10px;">
                <div style="display: flex; gap: 10px; align-items: center;">
                    <div id="online-status" class="status-indicator status-online">Online</div>
                    <button onclick="App.logout()" class="btn btn-secondary"
                        style="width: auto; padding: 5px 12px; font-size: 0.75rem; border-radius: 50px;">Logout</button>
                </div>
                <div style="font-weight: 700; font-size: 1.2rem;">Score: <span id="staff-score">0</span> pts</div>
            </div>
        </div>

        <div class="quick-actions" id="role-actions">
            <!-- Dynamically injected based on role -->
        </div>

        <!-- Live Orders Section -->
        <div class="stat-card" style="margin-bottom: 25px; border-left: 5px solid var(--success);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <h2 style="margin: 0; display: flex; align-items: center; gap: 10px;">
                    <span class="animate-pulse"
                        style="width: 12px; height: 12px; background: var(--success); border-radius: 50%;"></span>
                    Active Table Orders
                </h2>
                <div style="display: flex; align-items: center; gap: 15px;">
                    <a href="order_history.php"
                        style="color: var(--primary); font-size: 0.8rem; text-decoration: none; font-weight: 600;">View
                        History</a>
                    <span id="order-count-badge"
                        style="background: var(--glass); padding: 5px 12px; border-radius: 50px; font-size: 0.8rem; font-weight: 700;">0
                        Pending</span>
                </div>
            </div>
            <div id="live-orders-container" class="dashboard-grid"
                style="grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); margin-top: 0;">
                <!-- Orders injected here -->
                <p class="text-dim">No active orders right now.</p>
            </div>
        </div>

        <div class="dashboard-grid">
            <!-- Predictive Section (Managers/Owners Only) -->
            <div class="stat-card" id="predictive-card" style="display: none;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                    <h3 style="margin: 0;">🔮 Predictive Insights</h3>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <span
                            style="font-size: 0.7rem; background: var(--glass); padding: 4px 8px; border-radius: 50px;">AI
                            POWERED</span>
                        <a href="predictive_insights.php"
                            style="color: var(--primary); font-size: 0.8rem; text-decoration: none;">View All</a>
                    </div>
                </div>
                <div id="prediction-list">
                    <p class="text-dim">Analyzing historical data...</p>
                </div>
            </div>

            <!-- Gamification Scoreboard -->
            <!-- Punctual Staff (Admin Only) -->
            <div class="stat-card" id="punctual-card" style="display: none;">
                <h3>🕒 Punctual Staff (7d)</h3>
                <div id="punctual-list" style="margin-top: 15px;">
                    <p class="text-dim">Loading attendance...</p>
                </div>
            </div>

            <div class="stat-card">
                <h3>🏆 Team Leaderboard</h3>
                <div id="leaderboard" style="margin-top: 15px;"></div>
            </div>

            <!-- Advanced Trends -->
            <div class="stat-card">
                <h3>📈 7-Day Efficiency</h3>
                <canvas id="efficiencyChart" height="200"></canvas>
            </div>

            <!-- Recent Waste Details -->
            <div class="stat-card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                    <h3 style="margin: 0;">📊 Recent Waste</h3>
                    <a href="waste_logs.php"
                        style="color: var(--primary); font-size: 0.8rem; text-decoration: none;">View All History</a>
                </div>
                <div id="waste-details-list">
                    <p class="text-dim">Loading...</p>
                </div>
            </div>

            <!-- Shift History (Admin/Manager Only) -->
            <div class="stat-card" id="shift-history-card" style="display: none;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                    <h3 style="margin: 0;">🕒 Shift History & Duration</h3>
                    <a href="staff_shifts.php"
                        style="color: var(--primary); font-size: 0.8rem; text-decoration: none;">View Full Report</a>
                </div>
                <div id="shift-history-list">
                    <p class="text-dim">Loading shifts...</p>
                </div>
            </div>

            <!-- Menu Preview (Admin Only) -->
            <div class="stat-card" id="menu-preview-card" style="display: none;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                    <h3 style="margin: 0;">🥘 Menu Preview</h3>
                    <a href="menu_manage.php"
                        style="color: var(--primary); font-size: 0.8rem; text-decoration: none;">View Full Menu</a>
                </div>
                <div id="menu-preview-list">
                    <p class="text-dim">Loading menu...</p>
                </div>
            </div>
        </div>

        <!-- Alert Center (Real-time Feed) -->
        <div class="stat-card" style="margin-top: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h3>🔔 Real-Time Live Alerts</h3>
                <button onclick="dismissAllAlerts()" class="btn btn-secondary"
                    style="width: auto; padding: 5px 15px; font-size: 0.75rem;">Clear All</button>
            </div>
            <div id="alert-feed" style="margin-top: 15px; display: grid; gap: 10px;">
                <p class="text-dim">Quiet day so far. No alerts.</p>
            </div>
        </div>
    </div>

    <!-- Food Waste Modal -->
    <div id="wasteModal" class="modal">
        <div class="modal-content">
            <h2>Log Food Waste</h2>
            <form id="wasteForm" style="margin-top: 20px;">
                <div class="form-group">
                    <label>Product</label>
                    <select id="waste_item_id" class="premium-select" required></select>
                </div>
                <div class="form-group">
                    <label>Quantity</label>
                    <input type="number" id="waste_qty" step="0.1" required>
                </div>
                <div class="form-group">
                    <label>Reason</label>
                    <input type="text" id="waste_reason" placeholder="e.g. Spoiled" required>
                </div>
                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-primary">Sync Log</button>
                    <button type="button" class="btn btn-secondary"
                        onclick="App.hideModal('wasteModal')">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Manual Alert Modal -->
    <div id="alertModal" class="modal">
        <div class="modal-content">
            <h2>🚨 Send Internal Alert</h2>
            <p class="text-dim" style="font-size: 0.85rem; margin-bottom: 20px;">This will broadcast to all online
                staff/managers instantly.</p>
            <form id="manualAlertForm">
                <div class="form-group">
                    <label>Severity Level</label>
                    <select id="alert_type" class="premium-select">
                        <option value="info">ℹ️ Information</option>
                        <option value="warning">⚠️ Warning</option>
                        <option value="urgent">🚨 Urgent / SOS</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Your Message</label>
                    <textarea id="alert_message"
                        style="width:100%; height:100px; padding:12px; background:var(--glass); border:1px solid var(--glass-border); border-radius:12px; color:white; font-family:inherit;"
                        placeholder="e.g. Kitchen table 5 needs immediate attention!" required></textarea>
                </div>
                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-primary">Broadcast Alert</button>
                    <button type="button" class="btn btn-secondary"
                        onclick="App.hideModal('alertModal')">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script src="assets/js/app.js"></script>
    <script>
        // Init logic
        if (!localStorage.getItem('op_user')) window.location.href = 'login.php';
        const user = JSON.parse(localStorage.getItem('op_user'));
        document.getElementById('restaurant-name').textContent = user.restaurant_name;
        document.getElementById('staff-name').textContent = user.name;

        // Fetch Main Dashboard Data
        async function fetchHeroData() {
            try {
                // 1. Dashboard Summary (Leaderboard, Stats, Recent Waste, Punctual Staff, Menu)
                const mainData = await App.apiCall('../api/dashboard/summary.php');
                renderLeaderboard(mainData.leaderboard);
                renderRecentWaste(mainData.recent_waste);
                document.getElementById('staff-score').textContent = mainData.user_score;

                // 2. Role-Based UI Adjustments
                renderRoleActions();
                if (user.role !== 'staff') {
                    document.getElementById('predictive-card').style.display = 'block';
                    document.getElementById('punctual-card').style.display = 'block';
                    document.getElementById('menu-preview-card').style.display = 'block';
                    document.getElementById('shift-history-card').style.display = 'block';
                    renderRecentShifts(mainData.recent_shifts);
                    renderPredictions(await App.apiCall('../api/waste/predict.php'));
                    renderPunctualStaff(mainData.punctual_staff);
                    renderMenuPreview(mainData.recent_menu);
                }

                // 3. Alerts & Orders (Initial Load)
                await refreshAlerts(true);
                await refreshOrders();

                // 4. Analytics Chart
                renderChart();

            } catch (e) {
                console.error("Hero Data Fetch Fail", e);
            }
        }

        function renderRoleActions() {
            const container = document.getElementById('role-actions');
            let actions = [];

            if (user.role === 'owner') {
                actions = [
                    { icon: '🕒', label: 'Check In', fn: 'checkIn()' },
                    { icon: '🚪', label: 'Check Out', fn: 'checkOut()' },
                    { icon: '📢', label: 'Send Alert', modal: 'alertModal' },
                    { icon: '🗑️', label: 'Waste Log', modal: 'wasteModal' },
                    { icon: '🍱', label: 'Menu Manage', link: 'menu_manage.php' }
                ];
            } else if (user.role === 'manager') {
                actions = [
                    { icon: '🕒', label: 'Check In', fn: 'checkIn()' },
                    { icon: '🚪', label: 'Check Out', fn: 'checkOut()' },
                    { icon: '📢', label: 'Send Alert', modal: 'alertModal' },
                    { icon: '🗑️', label: 'Waste Log', modal: 'wasteModal' },
                    { icon: '📊', label: 'Reports', link: 'staff_shifts.php' }
                ];
            } else { // Staff
                actions = [
                    { icon: '🕒', label: 'Check In', fn: 'checkIn()' },
                    { icon: '🚪', label: 'Check Out', fn: 'checkOut()' },
                    { icon: '📢', label: 'Send Alert', modal: 'alertModal' },
                    { icon: '🗑️', label: 'Waste Log', modal: 'wasteModal' },
                    { icon: '📈', label: 'History', link: 'order_history.php' }
                ];
            }

            container.innerHTML = actions.map(a => `
                <div class="action-btn" onclick="${a.link ? `location.href='${a.link}'` : (a.modal ? `App.showModal('${a.modal}')` : a.fn)}">
                    <span class="action-icon">${a.icon}</span>
                    <strong>${a.label}</strong>
                </div>
            `).join('');
        }

        function renderLeaderboard(lb) {
            const container = document.getElementById('leaderboard');
            container.innerHTML = lb.map((s, i) => `
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px; background: rgba(255,255,255,0.02); border-radius: 12px; margin-bottom: 8px; border-right: 4px solid ${i == 0 ? '#fbbf24' : 'transparent'};">
                    <span>${i + 1}. <strong>${s.name}</strong></span>
                    <span style="font-weight: 700; color: var(--primary);">${s.score} pts</span>
                </div>
            `).join('') || '<p class="text-dim">No data yet</p>';
        }

        function renderRecentWaste(waste) {
            const container = document.getElementById('waste-details-list');
            if (!waste || waste.length === 0) {
                container.innerHTML = '<p class="text-dim">No waste logged recently.</p>';
                return;
            }
            container.innerHTML = waste.slice(0, 5).map(w => `
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px; background: rgba(255,255,255,0.02); border-radius: 10px; margin-bottom: 8px; border-left: 4px solid var(--danger);">
                    <div>
                        <div style="font-weight: 600;">${w.item_name}</div>
                        <div style="font-size: 0.75rem; color: var(--text-dim);">${w.reason}</div>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-weight: 700; color: var(--danger);">${w.quantity} units</div>
                        <div style="font-size: 0.7rem; color: var(--text-dim);">${new Date(w.logged_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}</div>
                    </div>
                </div>
            `).join('');
        }

        function renderPunctualStaff(staff) {
            const container = document.getElementById('punctual-list');
            if (!staff || staff.length === 0) {
                container.innerHTML = '<p class="text-dim">No records yet.</p>';
                return;
            }
            container.innerHTML = staff.map(s => `
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px; background: rgba(16, 185, 129, 0.05); border-radius: 12px; margin-bottom: 8px; border-left: 4px solid var(--success);">
                    <div>
                        <div style="font-weight: 700;">${s.name}</div>
                        <div style="font-size: 0.75rem; color: var(--text-dim);">Top Performer</div>
                    </div>
                    <div style="text-align: right;">
                        <div style="color: var(--success); font-weight: 700;">${s.shift_count} Shifts</div>
                        <div style="font-size: 0.7rem; color: var(--text-dim);">Last 7 Days</div>
                    </div>
                </div>
            `).join('');
        }

        function renderMenuPreview(menu) {
            const container = document.getElementById('menu-preview-list');
            if (!menu || menu.length === 0) {
                container.innerHTML = '<p class="text-dim">No menu items found.</p>';
                return;
            }
            container.innerHTML = menu.slice(0, 5).map(item => `
                <div style="display: flex; align-items: center; gap: 12px; padding: 10px; background: rgba(255,255,255,0.02); border-radius: 12px; margin-bottom: 8px;">
                    <img src="${item.image_url}" style="width: 40px; height: 40px; border-radius: 8px; object-fit: cover; border: 1px solid var(--glass-border);">
                    <div style="flex: 1;">
                        <div style="font-weight: 600; font-size: 0.9rem;">${item.name}</div>
                        <div style="font-size: 0.75rem; color: var(--text-dim);">${item.category}</div>
                    </div>
                    <div style="font-weight: 700; color: var(--success);">$${item.price}</div>
                </div>
            `).join('');
        }

        function renderPredictions(list) {
            const container = document.getElementById('prediction-list');
            if (list.length === 0) {
                container.innerHTML = '<p class="text-dim">Not enough sales history to predict yet. Keep logging!</p>';
                return;
            }
            // Only show top 5 on dashboard
            container.innerHTML = list.slice(0, 5).map(p => `
                <div class="prediction-pill ${p.level} animate-fade">
                    <div style="font-size: 1.5rem;">${p.level == 'danger' ? '📉' : '💡'}</div>
                    <div>
                        <div style="font-size: 0.7rem; font-weight: 700; opacity: 0.8;">${p.alert}</div>
                        <div style="font-weight: 600;">${p.item}</div>
                        <div style="font-size: 0.85rem; opacity: 0.9;">${p.action}</div>
                    </div>
                </div>
            `).join('');
        }

        function renderRecentShifts(shifts) {
            const container = document.getElementById('shift-history-list');
            if (!shifts || shifts.length === 0) {
                container.innerHTML = '<p class="text-dim">No recent shifts recorded.</p>';
                return;
            }
            container.innerHTML = shifts.map(s => `
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px; background: rgba(255,255,255,0.02); border-radius: 12px; margin-bottom: 8px; border-left: 4px solid var(--primary);">
                    <div>
                        <div style="font-weight: 600; font-size: 0.9rem;">${s.user_name}</div>
                        <div style="font-size: 0.7rem; color: var(--text-dim);">${s.user_role} • ${new Date(s.check_in).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})} ${s.check_out ? '-' + new Date(s.check_out).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}) : '(Active)'}</div>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-weight: 700; color: var(--primary);">${parseFloat(s.duration_hours).toFixed(1)} hrs</div>
                        <div style="font-size: 0.7rem; color: var(--success); font-weight: 600;">Est. $${(s.duration_hours * s.hourly_rate).toFixed(2)}</div>
                    </div>
                </div>
            `).join('');
        }

        function renderAlerts(alerts) {
            const container = document.getElementById('alert-feed');
            if (alerts.length === 0) {
                container.innerHTML = '<p class="text-dim">Quiet day so far. No alerts.</p>';
                return;
            }
            container.innerHTML = alerts.map(a => `
                <div class="animate-fade-in" style="padding: 12px 15px; border-radius: 12px; background: ${a.type == 'warning' ? 'rgba(245, 158, 11, 0.1)' : (a.type == 'urgent' ? 'rgba(239, 68, 68, 0.1)' : 'rgba(99, 102, 241, 0.1)')}; display: flex; align-items: center; gap: 15px; border: 1px solid rgba(255,255,255,0.05);">
                    <span style="font-size: 1.2rem;">${a.type == 'warning' ? '⚠️' : (a.type == 'urgent' ? '🚨' : 'ℹ️')}</span>
                    <div style="flex: 1;">
                        <div style="font-size: 0.85rem; font-weight: 500;">${a.message}</div>
                        <div style="font-size: 0.7rem; color: var(--text-dim);">${new Date(a.created_at).toLocaleTimeString()}</div>
                    </div>
                </div>
            `).join('');
        }

        let knownAlertIds = new Set();
        async function refreshAlerts(isInitial = false) {
            try {
                const alerts = await App.apiCall('../api/alerts/fetch.php');

                // Detection of new alerts for Toasts
                if (!isInitial) {
                    alerts.forEach(a => {
                        if (!knownAlertIds.has(a.id)) {
                            App.showAlert(a.message, a.type === 'urgent' ? 'danger' : a.type);
                        }
                    });
                }

                // Update known IDs
                knownAlertIds = new Set(alerts.map(a => a.id));
                renderAlerts(alerts);
            } catch (e) { console.error("Poll fail", e); }
        }

        async function dismissAllAlerts() {
            try {
                await App.apiCall('../api/alerts/read.php', 'POST');
                knownAlertIds.clear();
                renderAlerts([]);
                App.showAlert('All alerts cleared', 'success');
            } catch (e) { App.showAlert(e.message, 'danger'); }
        }

        async function refreshOrders() {
            try {
                const orders = await App.apiCall('../api/orders/list.php');
                const container = document.getElementById('live-orders-container');
                const badge = document.getElementById('order-count-badge');

                badge.textContent = `${orders.length} Active`;

                if (orders.length === 0) {
                    container.innerHTML = '<p class="text-dim" style="grid-column: 1/-1; padding: 20px;">No active orders right now. Scanning for QR activity...</p>';
                    return;
                }

                container.innerHTML = orders.map(order => `
                    <div class="animate-fade-in" style="background: rgba(255,255,255,0.03); border: 1px solid var(--glass-border); padding: 15px; border-radius: 15px; border-top: 3px solid var(--primary);">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                            <span style="font-weight: 800; color: var(--primary);">Table #${order.table_number}</span>
                            <span style="font-size: 0.7rem; color: var(--text-dim);">${new Date(order.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}</span>
                        </div>
                        <div style="margin-bottom: 10px; font-size: 0.85rem; border-top: 1px dashed var(--glass-border); padding-top: 10px;">
                            ${order.items.map(item => `
                                <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                                    <span>${item.quantity}x ${item.item_name}</span>
                                    <span>$${(item.price * item.quantity).toFixed(2)}</span>
                                </div>
                            `).join('')}
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px dashed var(--glass-border); padding-top: 10px; gap: 8px;">
                            <strong>Total: $${parseFloat(order.total_amount).toFixed(2)}</strong>
                            <div style="display: flex; gap: 5px;">
                                <button onclick="window.open('print_bill.php?id=${order.id}', '_blank')" class="btn btn-secondary" style="width: auto; padding: 5px 10px; font-size: 0.7rem; background: rgba(255,255,255,0.05);">Bill 📄</button>
                                <button onclick="updateOrderStatus(${order.id}, 'served')" class="btn btn-primary" style="width: auto; padding: 5px 10px; font-size: 0.7rem;">Served ✓</button>
                            </div>
                        </div>
                    </div>
                `).join('');
            } catch (e) { console.error("Order refresh fail", e); }
        }

        async function updateOrderStatus(id, status) {
            try {
                await App.apiCall('../api/orders/update_status.php', 'POST', { id, status });
                App.showAlert('Order updated!', 'success');
                refreshOrders();
            } catch (e) { App.showAlert(e.message, 'danger'); }
        }

        // Manual Alert Handling
        document.getElementById('manualAlertForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const data = {
                type: document.getElementById('alert_type').value,
                message: document.getElementById('alert_message').value
            };

            try {
                await App.apiCall('../api/alerts/create.php', 'POST', data);
                App.showAlert('Alert broadcasted successfully!', 'success');
                App.hideModal('alertModal');
                document.getElementById('manualAlertForm').reset();
                refreshAlerts(false);
            } catch (e) { App.showAlert(e.message, 'danger'); }
        });

        function renderChart() {
            if (typeof Chart === 'undefined') return;
            const ctx = document.getElementById('efficiencyChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['M', 'T', 'W', 'T', 'F', 'S', 'S'],
                    datasets: [{
                        label: 'SOP Compliance %',
                        data: [95, 88, 92, 100, 85, 90, 98],
                        backgroundColor: 'rgba(99, 102, 241, 0.5)',
                        borderRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: { y: { display: false }, x: { grid: { display: false } } }
                }
            });
        }

        // Shared Logic
        async function checkIn() { try { await App.apiCall('../api/shifts/check-in.php', 'POST'); App.showAlert('Shift Started!', 'success'); } catch (e) { App.showAlert(e.message, 'danger'); } }
        async function checkOut() { try { await App.apiCall('../api/shifts/check-out.php', 'POST'); App.showAlert('Shift Ended!', 'success'); } catch (e) { App.showAlert(e.message, 'danger'); } }

        window.onload = () => {
            fetchHeroData();
            // Start Live Polling (every 10 seconds)
            setInterval(() => refreshAlerts(false), 10000);
            setInterval(() => refreshOrders(), 15000);

            // Populate waste items
            App.apiCall('../api/menu/list.php').then(items => {
                const select = document.getElementById('waste_item_id');
                select.innerHTML = items.map(i => `<option value="${i.id}">${i.name}</option>`).join('');
            });
        }
    </script>
</body>

</html>