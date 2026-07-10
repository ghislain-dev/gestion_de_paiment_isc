<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function app_base_path(): string
{
    $path = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    return rtrim($path === '/' ? '' : $path, '/');
}

function url(string $path = 'index.php', array $params = []): string
{
    $query = $params ? '?' . http_build_query($params) : '';
    return app_base_path() . '/' . ltrim($path, '/') . $query;
}

function redirect(string $path = 'index.php', array $params = []): never
{
    header('Location: ' . url($path, $params));
    exit;
}

function no_cache_headers(): void
{
    if (headers_sent()) {
        return;
    }

    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Cache-Control: post-check=0, pre-check=0', false);
    header('Pragma: no-cache');
    header('Expires: 0');
}

function expire_cookie(string $name, ?string $path = null, ?string $domain = null): void
{
    if ($name === '' || headers_sent()) {
        return;
    }

    $params = session_get_cookie_params();
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (bool) ($params['secure'] ?? false);
    $cookiePath = $path ?? ($params['path'] ?: '/');
    $cookieDomain = $domain ?? ($params['domain'] ?: '');

    setcookie($name, '', [
        'expires' => time() - 3600,
        'path' => $cookiePath,
        'domain' => $cookieDomain,
        'secure' => $secure,
        'httponly' => true,
        'samesite' => $params['samesite'] ?? 'Lax',
    ]);
}

function clear_auth_cookies(): void
{
    $paths = array_unique(array_filter(['/', app_base_path() ?: '/']));
    $cookieNames = array_unique(array_merge(
        [session_name(), 'PHPSESSID', 'remember_token', 'remember_user', 'auth_token', 'login_token'],
        array_keys($_COOKIE)
    ));

    foreach ($cookieNames as $cookieName) {
        foreach ($paths as $path) {
            expire_cookie((string) $cookieName, $path);
        }
        unset($_COOKIE[$cookieName]);
    }
}

function destroy_user_session(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        return;
    }

    session_unset();
    $_SESSION = [];
    clear_auth_cookies();
    session_destroy();
}

function start_fresh_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_write_close();
    }

    session_start();
    session_regenerate_id(true);
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function money(mixed $value): string
{
    return number_format((float) $value, 2, ',', ' ') . ' CDF';
}

function devise_label(?string $devise): string
{
    return strtoupper((string) $devise) === 'USD' ? 'USD' : 'CDF/FC';
}

function amount_with_devise(mixed $value, ?string $devise): string
{
    return number_format((float) $value, 2, ',', ' ') . ' ' . devise_label($devise);
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function user_role(): ?string
{
    return current_user()['role'] ?? null;
}

function require_login(): void
{
    if (!is_logged_in()) {
        no_cache_headers();
        flash('error', 'Veuillez vous connecter.');
        redirect('index.php', ['module' => 'auth', 'action' => 'login']);
    }

    no_cache_headers();
}

function require_role(array $roles): void
{
    require_login();
    if (!in_array((string) user_role(), $roles, true)) {
        flash('error', 'Acces refuse pour votre role.');
        redirect('index.php', ['module' => 'dashboard']);
    }
}

function flash(string $type, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$type] = $message;
        return null;
    }
    if (!isset($_SESSION['flash'][$type])) {
        return null;
    }
    $value = $_SESSION['flash'][$type];
    unset($_SESSION['flash'][$type]);
    return $value;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', (string) $token)) {
        http_response_code(419);
        die('Formulaire invalide ou session expiree.');
    }
}

function request_value(string $key, mixed $default = ''): mixed
{
    return $_POST[$key] ?? $_GET[$key] ?? $default;
}

function active_link(string $module): string
{
    return (($_GET['module'] ?? 'dashboard') === $module) ? 'active' : '';
}

function page_param(): int
{
    return max(1, (int) ($_GET['page'] ?? 1));
}

function academic_year(): string
{
    $year = (int) date('Y');
    return $year . '-' . ($year + 1);
}

function academic_years(int $startYear = 2022, ?string $selectedYear = null): array
{
    $currentYear = (int) date('Y');
    $years = [];

    for ($year = $startYear; $year <= $currentYear; $year++) {
        $academicYear = $year . '-' . ($year + 1);
        $years[$academicYear] = $academicYear;
    }

    $selectedYear = trim((string) $selectedYear);
    if ($selectedYear !== '' && preg_match('/^\d{4}-\d{4}$/', $selectedYear)) {
        $years[$selectedYear] = $selectedYear;
    }

    ksort($years, SORT_STRING);
    return array_values($years);
}

function previous_academic_year(?string $academicYear = null): string
{
    $academicYear = trim((string) ($academicYear ?? academic_year()));
    if (preg_match('/^(\d{4})\s*[-\/]\s*(\d{4})$/', $academicYear, $matches)) {
        return ((int) $matches[1] - 1) . '-' . ((int) $matches[2] - 1);
    }

    $year = (int) date('Y') - 1;
    return $year . '-' . ($year + 1);
}

function pagination_links(array $pagination, string $module, array $extra = []): string
{
    if (($pagination['pages'] ?? 1) <= 1) {
        return '';
    }
    $html = '<nav class="mt-3"><ul class="pagination mb-0">';
    for ($i = 1; $i <= (int) $pagination['pages']; $i++) {
        $params = array_merge($extra, ['module' => $module, 'page' => $i]);
        $active = ((int) $pagination['page'] === $i) ? ' active' : '';
        $html .= '<li class="page-item' . $active . '"><a class="page-link" href="' . e(url('index.php', $params)) . '">' . $i . '</a></li>';
    }
    return $html . '</ul></nav>';
}
