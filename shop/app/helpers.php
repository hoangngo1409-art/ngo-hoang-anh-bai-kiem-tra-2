<?php
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function money(float|string $value): string
{
    return number_format((float) $value, 0, ',', '.') . ' ₫';
}

function url(string $controller, string $action): string
{
    return "index.php?controller=$controller&action=$action";
}

function redirect(string $controller, string $action): never
{
    header('Location: ' . url($controller, $action));
    exit;
}

function view(string $name, array $data = []): void
{
    extract($data);
    require __DIR__ . '/views/layout/header.php';
    require __DIR__ . "/views/$name.php";
    require __DIR__ . '/views/layout/footer.php';
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = compact('type', 'message');
}

function csrfField(): string
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

// Chỉ chấp nhận POST kèm CSRF token hợp lệ
function requirePost(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST'
        || !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(403);
        exit('Yêu cầu không hợp lệ.');
    }
}
