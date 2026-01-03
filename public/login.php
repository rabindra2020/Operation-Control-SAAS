<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | OpControl</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="auth-wrapper">
    <div class="auth-card animate-fade">
        <div class="auth-header">
            <span class="logo-icon">🚀</span>
            <h1>OpControl</h1>
            <p>Welcome back, login to manage operations</p>
        </div>

        <form id="loginForm">
            <div class="form-group">
                <label>Username</label>
                <input type="text" id="username" placeholder="Enter username" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" id="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary">
                Login to Dashboard
            </button>
        </form>

        <div class="auth-footer">
            Don't have an account? <a href="register.php">Setup Restaurant</a>
        </div>
    </div>

    <script src="assets/js/app.js"></script>
    <script>
        document.getElementById('loginForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;

            try {
                const result = await App.apiCall('../api/auth/login.php', 'POST', { username, password });
                if (result.success) {
                    localStorage.setItem('op_user', JSON.stringify(result.user));
                    window.location.href = 'index.php';
                }
            } catch (err) {
                App.showAlert(err.message, 'danger');
            }
        });
    </script>
</body>

</html>