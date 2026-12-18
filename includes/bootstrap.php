<?php
declare(strict_types=1);
date_default_timezone_set('Asia/Manila');
if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params(['httponly'=>true,'secure'=>false,'samesite'=>'Lax']);
    session_start();
}
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';
function e(?string $v): string { return htmlspecialchars($v ?? '', ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function verify_csrf(): void {
    if (!is_string($_POST['csrf_token'] ?? null) || !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])) {
        http_response_code(419); exit('Form expired. Refresh and try again.');
    }
}
function require_login(): void {
    if (empty($_SESSION['user_id'])) { header('Location: '.APP_BASE_URL.'/login.php'); exit; }
    if (!empty($_SESSION['must_change_password']) && basename($_SERVER['SCRIPT_NAME'] ?? '') !== 'change_password.php') { header('Location: '.APP_BASE_URL.'/change_password.php'); exit; }
}
function require_admin(): void {
    require_login();
    if (($_SESSION['role'] ?? '') !== 'admin') { http_response_code(403); exit('Access denied.'); }
}
function page_start(string $title): void {
    $role = $_SESSION['role'] ?? '';
    $isSignedIn = !empty($_SESSION['user_id']) && ($_SESSION['account_status'] ?? '') === 'approved' && empty($_SESSION['must_change_password']) && in_array($role, ['admin', 'student_assistant'], true);
    $current = basename($_SERVER['SCRIPT_NAME'] ?? '');
    $links = [];
    if ($isSignedIn && $role === 'admin') {
        $links = [
            ['Dashboard', '/admin/dashboard.php', 'dashboard.php'],
            ['Applications', '/admin/applications.php', 'applications.php'],
            ['Assistants', '/admin/assistants.php', 'assistants.php'],
            ['Schedules', '/admin/schedules.php', 'schedules.php'],
            ['Attendance', '/admin/attendance.php', 'attendance.php'],
            ['Working Hours', '/admin/work-hours.php', 'work-hours.php'],
            ['Reports', '/admin/reports.php', 'reports.php'],
            ['Workplace', '/admin/location.php', 'location.php'],
        ];
    } elseif ($isSignedIn && $role === 'student_assistant') {
        $links = [
            ['Dashboard', '/student/dashboard.php', 'dashboard.php'],
            ['My Attendance', '/student/attendance.php', 'attendance.php'],
            ['My Working Hours', '/student/work-hours.php', 'work-hours.php'],
        ];
    }

    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#183b66"><title>'.e($title).' · Student Assistant DTR</title><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"><link rel="stylesheet" href="'.APP_BASE_URL.'/assets/css/style.css"></head><body><canvas id="gradient-waves-bg" aria-hidden="true"></canvas><main class="wrap">';
    echo '<header class="app-header"><a class="brand" href="'.APP_BASE_URL.'/">Student Assistant <span>DTR</span></a>';
    if ($isSignedIn) {
        echo '<nav class="main-nav" aria-label="Main navigation">';
        foreach ($links as [$label, $path, $file]) {
            $active = $current === $file;
            echo '<a'.($active ? ' class="active" aria-current="page"' : '').' href="'.APP_BASE_URL.$path.'">'.e($label).'</a>';
        }
        echo '</nav><a class="logout-link" href="'.APP_BASE_URL.'/logout.php">Log out</a>';
    } else {
        echo '<a class="header-login" href="'.APP_BASE_URL.'/login.php">Sign in</a>';
    }
    echo '</header><div class="page-heading"><span class="page-kicker">'.($role === 'admin' ? 'ADMINISTRATOR' : ($role === 'student_assistant' ? 'STUDENT ASSISTANT' : '')) .'</span></div>';
}
function page_end(): void {
    echo '<link rel="stylesheet" href="'.APP_BASE_URL.'/assets/css/phase9.css"><link rel="stylesheet" href="'.APP_BASE_URL.'/assets/css/phase9-glass.css"></main><script src="'.APP_BASE_URL.'/assets/js/gradient-waves.js" defer></script><script src="'.APP_BASE_URL.'/assets/js/border-glow.js" defer></script><script>
    (function () {
      document.documentElement.classList.add("motion-ready");
      var reduce = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
      if (reduce) return;
      document.querySelectorAll("main.wrap > .card, main.wrap > section, main.wrap > .notice").forEach(function (el, index) {
        el.style.setProperty("--enter-delay", Math.min(index * 55, 220) + "ms");
        el.classList.add("motion-in");
      });
    })();
    </script></body></html>';
}
function log_action(PDO $pdo, ?int $uid, string $action): void {
    $s=$pdo->prepare('INSERT INTO account_logs(user_id,action,ip_address) VALUES(?,?,?)');
    $s->execute([$uid,$action,$_SERVER['REMOTE_ADDR']??null]);
}
