<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Waste History | OpControl Premium</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .table-card {
            background: var(--bg-card);
            border-radius: 20px;
            border: 1px solid var(--glass-border);
            overflow: hidden;
            margin-top: 20px;
        }

        th {
            background: rgba(255, 255, 255, 0.02);
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 0.05em;
            color: var(--text-dim);
            padding: 15px;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid var(--glass-border);
        }

        .reason-badge {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
            padding: 4px 10px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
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
                    <p class="text-dim" style="font-size: 0.75rem;">Waste History & Audit</p>
                </div>
            </a>
            <button onclick="App.logout()" class="btn btn-secondary"
                style="width: auto; padding: 10px 20px;">Logout</button>
        </header>

        <div class="table-card">
            <div
                style="padding: 20px; border-bottom: 1px solid var(--glass-border); display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0;">Full Waste Audit Log</h3>
                <input type="text" id="searchInput" placeholder="Search logs..."
                    style="width: 250px; padding: 10px 15px; background: var(--glass); border: 1px solid var(--glass-border); border-radius: 10px; color: white;"
                    onkeyup="filterTable()">
            </div>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;" id="wasteTable">
                    <thead>
                        <tr style="text-align: left;">
                            <th>Date & Time</th>
                            <th>Dish Name</th>
                            <th>Qty</th>
                            <th>Reason</th>
                            <th>Logged By</th>
                        </tr>
                    </thead>
                    <tbody id="waste-body">
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 40px;">Loading historical data...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="assets/js/app.js"></script>
    <script>
        async function loadWasteLogs() {
            try {
                // Using the analytics endpoint or a new one
                const logs = await App.apiCall('../api/dashboard/summary.php');
                // Note: We should ideally have a dedicated full-logs API, but for now we'll fetch from a slightly modified summary or list
                // For the sake of this demo, let's reuse/extend summary or fetch specifically
                const data = await App.apiCall('../api/dashboard/analytics.php');
                const waste = data.waste_trends || []; // Assuming analytics repo has trend data or we add it

                // Let's actually create a dedicated API for full waste logs to be safe
                const fullLogs = await App.apiCall('../api/waste/list.php');

                renderLogs(fullLogs);
            } catch (e) {
                console.error(e);
                document.getElementById('waste-body').innerHTML = `<tr><td colspan="5" style="text-align: center; color: var(--danger);">${e.message}</td></tr>`;
            }
        }

        function renderLogs(logs) {
            const tbody = document.getElementById('waste-body');
            if (logs.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" style="text-align: center; padding: 40px;">No waste logs found.</td></tr>';
                return;
            }
            tbody.innerHTML = logs.map(l => `
                <tr>
                    <td style="font-size: 0.85rem;">${new Date(l.logged_at).toLocaleString()}</td>
                    <td><strong>${l.item_name}</strong></td>
                    <td style="font-weight: 700; color: var(--danger);">${l.quantity} units</td>
                    <td><span class="reason-badge">${l.reason}</span></td>
                    <td style="font-size: 0.85rem; color: var(--text-dim);">${l.user_name}</td>
                </tr>
            `).join('');
        }

        function filterTable() {
            const input = document.getElementById('searchInput').value.toLowerCase();
            const rows = document.getElementById('waste-body').getElementsByTagName('tr');
            for (let row of rows) {
                row.style.display = row.innerText.toLowerCase().includes(input) ? '' : 'none';
            }
        }

        window.onload = loadWasteLogs;
    </script>
</body>

</html>