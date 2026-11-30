    <?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($str): string {
    return htmlspecialchars((string)($str ?? ''), ENT_QUOTES, 'UTF-8');
}

function is_logged_in(): bool {
    return isset($_SESSION['userid']);
}

function current_role(): string {
    return $_SESSION['role'] ?? 'guest';
}

function require_login(string $basePath = '../'): void {
    if (!is_logged_in()) {
        header("Location: {$basePath}login.php");
        exit;
    }
}

function require_admin(string $basePath = '../'): void {
    require_login($basePath);
    if (current_role() !== 'admin') {
        header("Location: {$basePath}resident/dashboard.php");
        exit;
    }
}

function require_resident(string $basePath = '../'): void {
    require_login($basePath);
    if (current_role() === 'admin') {
        header("Location: {$basePath}admin/dashboard.php");
        exit;
    }
}

function notify_user(PDO $pdo, int $userId, string $message): void {
    $stmt = $pdo->prepare("INSERT INTO notifications (user_id, message, status) VALUES (?, ?, 'unread')");
    $stmt->execute([$userId, mb_substr($message, 0, 250)]);
}

function set_flash(string $type, string $msg): void {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function get_flash(): ?array {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

function badge_class(string $status): string {
    return match (strtolower($status)) {
        'paid', 'resolved', 'accepted', 'read', 'admin' => 'badge-success',
        'pending', 'unread', 'user' => 'badge-warning',
        'rejected', 'cancelled' => 'badge-danger',
        default => 'badge-neutral',
    };
}
