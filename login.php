<?php
require_once __DIR__ . '/includes/bootstrap.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = getPDO()->prepare(
        'SELECT user_id, username, password_hash, role, account_status, assistant_id, must_change_password
         FROM users WHERE username = ? LIMIT 1'
    );
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password_hash'])) {
        if ($user['account_status'] === 'disabled') {
            $error = 'This account is archived or disabled. Contact the administrator if you believe this is an error.';
        } elseif ($user['account_status'] !== 'approved') {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['account_status'] = $user['account_status'];
            header('Location: ' . APP_BASE_URL . '/application_status.php');
            exit;
        } elseif ($user['role'] === 'student_assistant' && empty($user['assistant_id'])) {
            $error = 'Your account is approved, but the student assistant profile is not linked. Please contact the administrator.';
        } else {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['account_status'] = $user['account_status'];
            $_SESSION['assistant_id'] = $user['assistant_id'] ? (int)$user['assistant_id'] : null;
            $_SESSION['must_change_password'] = (int)$user['must_change_password'];
            if ($user['role'] === 'student_assistant' && (int)$user['must_change_password'] === 1) {
                header('Location: ' . APP_BASE_URL . '/change_password.php'); exit;
            }
            if ($user['role'] === 'admin') {
                log_action(getPDO(), (int)$user['user_id'], 'Administrator logged in');
                header('Location: ' . APP_BASE_URL . '/admin/dashboard.php');
            } else {
                log_action(getPDO(), (int)$user['user_id'], 'Student assistant logged in');
                header('Location: ' . APP_BASE_URL . '/student/dashboard.php');
            }
            exit;
        }
    } else {
        $error = 'Invalid username or password.';
    }
}

page_start('Login');
?>
<section class="card">
  <h1>Student Assistant DTR</h1>
  <p class="muted">Sign in using your registered account.</p>
  <?php if (isset($_GET['registered'])): ?>
    <div class="notice success">Application submitted. You can log in to check its review status.</div>
  <?php endif; ?>
  <?php if ($error): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <label>Username</label><input name="username" required autocomplete="username">
    <label>Password</label><input type="password" name="password" required autocomplete="current-password">
    <button type="submit">Log In</button>
  </form>
  <p><a href="<?= APP_BASE_URL ?>/register.php">Student registration</a> · <a href="<?= APP_BASE_URL ?>/admin/login.php">Administrator login</a></p>
</section>
<?php page_end(); ?>
