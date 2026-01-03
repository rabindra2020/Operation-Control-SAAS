<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Restaurant | OpControl</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="auth-wrapper">
    <div class="auth-card animate-fade">
        <div class="auth-header">
            <span class="logo-icon">🏪</span>
            <h1>Launch Your SaaS</h1>
            <p>Register your restaurant and owner account</p>
        </div>

        <form id="regForm">
            <div class="form-group">
                <label>Restaurant Name</label>
                <input type="text" id="restaurant_name" placeholder="e.g. Elite Bistro" required>
            </div>
            <div class="form-group">
                <label>Owner Full Name</label>
                <input type="text" id="name" placeholder="e.g. John Doe" required>
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" id="username" placeholder="Pick a username" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" id="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary">
                Create Account
            </button>
        </form>

        <div class="auth-footer">
            Already registered? <a href="login.php">Login here</a>
        </div>
    </div>

    <script src="assets/js/app.js"></script>
    <script>
        document.getElementById('regForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const data = {
                restaurant_name: document.getElementById('restaurant_name').value,
                name: document.getElementById('name').value,
                username: document.getElementById('username').value,
                password: document.getElementById('password').value
            };

            try {
                const result = await App.apiCall('../api/auth/register.php', 'POST', data);
                if (result.success) {
                    App.showAlert('Success! Please login.', 'success');
                    setTimeout(() => window.location.href = 'login.php', 2000);
                }
            } catch (err) {
                App.showAlert(err.message, 'danger');
            }
        });
    </script>
</body>

</html>