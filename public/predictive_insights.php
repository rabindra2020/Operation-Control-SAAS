<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Predictive Insights | OpControl Premium</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .suggestion-card {
            background: var(--bg-card);
            padding: 25px;
            border-radius: 20px;
            border: 1px solid var(--glass-border);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 20px;
            transition: transform 0.2s;
        }

        .suggestion-card:hover {
            transform: scale(1.01);
            border-color: var(--primary);
        }

        .icon-circle {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
        }

        .danger-bg {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }

        .info-bg {
            background: rgba(99, 102, 241, 0.1);
            color: var(--primary);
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
                    <p class="text-dim" style="font-size: 0.75rem;">AI Smart Suggestions</p>
                </div>
            </a>
            <button onclick="App.logout()" class="btn btn-secondary"
                style="width: auto; padding: 10px 20px;">Logout</button>
        </header>

        <div style="margin-top: 30px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <h1>🔮 Full Predictive Audit</h1>
                <span
                    style="background: var(--primary); padding: 5px 15px; border-radius: 50px; font-size: 0.8rem; font-weight: 700;">LIVE
                    ANALYSIS</span>
            </div>

            <div id="full-predictions-list">
                <p class="text-dim">Consulting AI for market trends...</p>
            </div>
        </div>
    </div>

    <script src="assets/js/app.js"></script>
    <script>
        async function loadAllPredictions() {
            try {
                const list = await App.apiCall('../api/waste/predict.php');
                const container = document.getElementById('full-predictions-list');

                if (list.length === 0) {
                    container.innerHTML = '<p class="text-dim">Not enough data to generate deep insights. Keep logging sales and waste!</p>';
                    return;
                }

                container.innerHTML = list.map(p => `
                    <div class="suggestion-card animate-fade">
                        <div class="icon-circle ${p.level == 'danger' ? 'danger-bg' : 'info-bg'}">
                            ${p.level == 'danger' ? '📉' : '💡'}
                        </div>
                        <div style="flex: 1;">
                            <div style="font-size: 0.8rem; font-weight: 700; color: ${p.level == 'danger' ? 'var(--danger)' : 'var(--primary)'}; opacity: 0.8; text-transform: uppercase;">${p.alert}</div>
                            <h2 style="margin: 5px 0;">${p.item}</h2>
                            <p style="color: var(--text-dim); font-size: 1.1rem;">${p.action}</p>
                        </div>
                        <button class="btn btn-secondary" style="width: auto;" onclick="App.showAlert('Optimization queued!')">Apply Suggestion</button>
                    </div>
                `).join('');
            } catch (e) {
                console.error(e);
            }
        }
        window.onload = loadAllPredictions;
    </script>
</body>

</html>