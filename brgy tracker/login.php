<?php
require_once __DIR__ . '/includes/helpers.php';
if (is_logged_in()) {
    redirect('dashboard.php');
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($username === '' || $password === '') {
        $error = 'Please enter both username and password.';
    } else {
        $conn = db_connect();
        $stmt = $conn->prepare('SELECT id, password_hash FROM users WHERE username = ? LIMIT 1');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($user = $result->fetch_assoc()) {
            if (password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['id'];
                $stmt->close();
                $conn->close();
                redirect('dashboard.php');
            }
        }
        $error = 'Invalid username or password.';
        $stmt->close();
        $conn->close();
    }
}
render_header('Login');
?>
<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <div class="logo-container">
                <svg class="brgy-logo" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="50" cy="50" r="45" fill="#1f4e79" stroke="#fff" stroke-width="2"/>
                    <path d="M25 35 L50 20 L75 35 L75 65 L50 80 L25 65 Z" fill="#fff"/>
                    <circle cx="50" cy="45" r="8" fill="#1f4e79"/>
                    <rect x="42" y="55" width="16" height="8" fill="#1f4e79" rx="2"/>
                    <text x="50" y="95" text-anchor="middle" fill="#1f4e79" font-family="Arial, sans-serif" font-size="8" font-weight="bold">BARANGAY</text>
                </svg>
            </div>
            <h1>Barangay Borrow Checker</h1>
            <p class="login-subtitle">Management System</p>
        </div>

        <form method="post" class="login-form">
            <div class="form-group">
                <label for="username">Username</label>
                <div class="input-container">
                    <svg class="input-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20 21V19C20 17.9391 19.5786 16.9217 18.8284 16.1716C18.0783 15.4214 17.0609 15 16 15H8C6.93913 15 5.92172 15.4214 5.17157 16.1716C4.42143 16.9217 4 17.9391 4 19V21M16 7C16 9.20914 14.2091 11 12 11C9.79086 11 8 9.20914 8 7C8 4.79086 9.79086 3 12 3C14.2091 3 16 4.79086 16 7Z" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <input type="text" id="username" name="username" value="<?php echo h($_POST['username'] ?? ''); ?>" placeholder="Enter your username" required>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-container">
                    <svg class="input-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 15V17M6 21H18C19.1046 21 20 20.1046 20 19V13C20 11.8954 19.1046 11 18 11H6C4.89543 11 4 11.8954 4 13V19C4 20.1046 4.89543 21 6 21ZM16 11V7C16 4.79086 14.2091 3 12 3C9.79086 3 8 4.79086 8 7V11" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>
            </div>

            <?php if ($error): ?>
                <div class="error-message">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="12" cy="12" r="10" stroke="#dc2626" stroke-width="2"/>
                        <path d="M15 9L9 15M9 9L15 15" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <?php echo h($error); ?>
                </div>
            <?php endif; ?>

            <button type="submit" class="login-btn">
                <span>Sign In</span>
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M9 12L11 14L15 10M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </form>

        <div class="login-footer">
            <p>&copy; 2024 Barangay Management System. All rights reserved.</p>
        </div>
    </div>
</div>
<?php render_footer();
