<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Management | OpControl Premium</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .edit-badge {
            background: rgba(99, 102, 241, 0.2);
            color: var(--primary);
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 0.75rem;
            cursor: pointer;
            border: 1px solid var(--primary);
        }

        .edit-badge:hover {
            background: var(--primary);
            color: white;
        }


        .table-card {
            background: var(--bg-card);
            border-radius: 20px;
            border: 1px solid var(--glass-border);
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        th {
            background: rgba(255, 255, 255, 0.02);
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 0.05em;
            color: var(--text-dim);
        }

        tr:hover {
            background: rgba(255, 255, 255, 0.01);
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
                    <p class="text-dim" style="font-size: 0.75rem;">Return to Dashboard</p>
                </div>
            </a>
            <div style="display: flex; gap: 10px; align-items: center;">
                <button class="btn btn-primary" style="width: auto; padding: 10px 20px;"
                    onclick="App.showModal('addModal')">
                    <span>+</span> New Dish
                </button>
                <button onclick="App.logout()" class="btn btn-secondary"
                    style="width: auto; padding: 10px 20px;">Logout</button>
            </div>
        </header>

        <div class="table-card">
            <div
                style="padding: 20px; border-bottom: 1px solid var(--glass-border); display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0;">Active Menu Items</h3>
                <input type="text" placeholder="Search menu..."
                    style="width: 200px; padding: 8px 15px; font-size: 0.8rem;" onkeyup="filterTable(this.value)">
            </div>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left;">
                        <th style="padding: 16px;">Product</th>
                        <th style="padding: 16px;">Category</th>
                        <th style="padding: 16px;">Pricing</th>
                        <th style="padding: 16px;">Status</th>
                        <th style="padding: 16px; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody id="menu-table-body">
                    <!-- Dynamic content -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2 style="margin: 0;">Edit Menu Item</h2>
                <span style="cursor: pointer; font-size: 1.5rem;" onclick="App.hideModal('editModal')">&times;</span>
            </div>
            <form id="editMenuForm">
                <input type="hidden" id="edit_id">
                <div class="form-group">
                    <label>Item Name</label>
                    <input type="text" id="edit_name" required>
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <select id="edit_category" class="premium-select">
                        <option value="Main Course">Main Course</option>
                        <option value="Starters">Starters</option>
                        <option value="Desserts">Desserts</option>
                        <option value="Drinks">Drinks</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Price ($)</label>
                    <input type="number" id="edit_price" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <input type="text" id="edit_description" placeholder="Short description of the dish">
                </div>
                <div class="form-group">
                    <label>Availability</label>
                    <div
                        style="display: flex; gap: 20px; align-items: center; padding: 10px; background: var(--glass); border-radius: var(--radius);">
                        <label
                            style="margin: 0; display: flex; align-items: center; gap: 8px; color: white; cursor: pointer;">
                            <input type="checkbox" id="edit_available" style="width: auto;"> Is Available
                        </label>
                    </div>
                </div>
                <div style="display: flex; gap: 10px; margin-top: 30px;">
                    <button type="submit" class="btn btn-primary">Update Item</button>
                    <button type="button" class="btn btn-secondary"
                        onclick="App.hideModal('editModal')">Discard</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Add Modal (Simplified copy for consistency) -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <h2>Create New Dish</h2>
            <form id="addMenuForm" style="margin-top: 20px;">
                <div class="form-group">
                    <label>Item Name</label>
                    <input type="text" id="add_name" placeholder="e.g. Lobster Thermidor" required>
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <select id="add_category" class="premium-select">
                        <option value="Main Course">Main Course</option>
                        <option value="Starters">Starters</option>
                        <option value="Desserts">Desserts</option>
                        <option value="Drinks">Drinks</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Base Price ($)</label>
                    <input type="number" id="add_price" step="0.01" placeholder="0.00" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <input type="text" id="add_description" placeholder="Briefly describe this dish...">
                </div>
                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <button type="submit" class="btn btn-primary">Save to Menu</button>
                    <button type="button" class="btn btn-secondary" onclick="App.hideModal('addModal')">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <style>
        .premium-select {
            width: 100%;
            padding: 12px;
            background: var(--glass);
            border: 1px solid var(--glass-border);
            border-radius: var(--radius);
            color: white;
            font-family: inherit;
            font-size: 1rem;
        }

        .premium-select option {
            background: var(--bg-card);
            color: white;
        }
    </style>

    <script src="assets/js/app.js"></script>
    <script>
        let allItems = [];

        async function loadItems() {
            try {
                allItems = await App.apiCall('../api/menu/list.php');
                renderTable(allItems);
            } catch (e) { console.error(e); }
        }

        function renderTable(items) {
            const tbody = document.getElementById('menu-table-body');
            tbody.innerHTML = items.map(item => `
                <tr style="border-bottom: 1px solid var(--glass-border);">
                    <td style="padding: 16px;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="position: relative;">
                                <img src="${item.image_url}" style="width: 48px; height: 48px; border-radius: 12px; object-fit: cover; border: 1px solid var(--glass-border);">
                                ${item.is_frequently_wasted ? '<span title="High Waste" style="position: absolute; -top: 5px; -right: 5px; font-size: 12px;">⚠️</span>' : ''}
                            </div>
                            <div>
                                <div style="font-weight: 600;">${item.name}</div>
                                <div class="text-dim" style="font-size: 0.75rem;">ID: #${item.id}</div>
                            </div>
                        </div>
                    </td>
                    <td style="padding: 16px;"><span style="color: var(--text-dim);">${item.category}</span></td>
                    <td style="padding: 16px; font-weight: 700; color: var(--success);">$${item.price}</td>
                    <td style="padding: 16px;">
                        <span class="status-indicator ${item.is_available ? 'status-online' : 'status-offline'}" style="padding: 4px 10px; font-size: 0.7rem;">
                            ${item.is_available ? 'Live' : 'Hidden'}
                        </span>
                    </td>
                    <td style="padding: 16px; text-align: right;">
                        <div style="display: flex; gap: 8px; justify-content: flex-end;">
                            <button class="edit-badge" onclick="openEdit(${item.id})">Edit</button>
                            <button class="btn btn-secondary" style="padding: 8px; width: 36px; height: 36px;" onclick="deleteItem(${item.id})">🗑️</button>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        function filterTable(query) {
            const filtered = allItems.filter(i => i.name.toLowerCase().includes(query.toLowerCase()) || i.category.toLowerCase().includes(query.toLowerCase()));
            renderTable(filtered);
        }

        function openEdit(id) {
            const item = allItems.find(i => i.id == id);
            if (!item) return;

            document.getElementById('edit_id').value = item.id;
            document.getElementById('edit_name').value = item.name;
            document.getElementById('edit_category').value = item.category;
            document.getElementById('edit_price').value = item.price;
            document.getElementById('edit_description').value = item.description || '';
            document.getElementById('edit_available').checked = item.is_available == 1;

            App.showModal('editModal');
        }

        document.getElementById('editMenuForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const data = {
                id: document.getElementById('edit_id').value,
                name: document.getElementById('edit_name').value,
                category: document.getElementById('edit_category').value,
                price: document.getElementById('edit_price').value,
                description: document.getElementById('edit_description').value,
                is_available: document.getElementById('edit_available').checked
            };
            try {
                const res = await App.apiCall('../api/menu/update.php', 'POST', data);
                if (res.success) {
                    App.showAlert('Menu item updated successfully!', 'success');
                    App.hideModal('editModal');
                    loadItems();
                }
            } catch (e) { App.showAlert(e.message, 'danger'); }
        });

        document.getElementById('addMenuForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const data = {
                name: document.getElementById('add_name').value,
                category: document.getElementById('add_category').value,
                price: document.getElementById('add_price').value,
                description: document.getElementById('add_description').value
            };
            try {
                const res = await App.apiCall('../api/menu/create.php', 'POST', data);
                if (res.success) {
                    App.showAlert('Item added to menu', 'success');
                    App.hideModal('addModal');
                    loadItems();
                }
            } catch (e) { App.showAlert(e.message, 'danger'); }
        });

        async function deleteItem(id) {
            if (!confirm('Are you sure you want to permanently delete this item?')) return;
            try {
                const res = await App.apiCall('../api/menu/delete.php', 'POST', { id });
                if (res.success) {
                    App.showAlert('Item removed', 'warning');
                    loadItems();
                }
            } catch (e) { App.showAlert(e.message, 'danger'); }
        }

        loadItems();
    </script>
</body>

</html>