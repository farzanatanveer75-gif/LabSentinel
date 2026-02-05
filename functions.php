<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf(?string $token): bool
{
    return is_string($token) && isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function require_login(): void
{
    if (empty($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }
}

function current_admin(): ?array
{
    if (empty($_SESSION['admin_id'])) {
        return null;
    }

    $stmt = db()->prepare('SELECT id, username, full_name, last_login_at FROM admins WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $_SESSION['admin_id']]);

    return $stmt->fetch() ?: null;
}

function attempt_login(string $username, string $password, string $ipAddress, string $userAgent): bool
{
    $stmt = db()->prepare('SELECT id, username, password_hash FROM admins WHERE username = :username LIMIT 1');
    $stmt->execute(['username' => $username]);
    $admin = $stmt->fetch();

    if (!$admin || !password_verify($password, $admin['password_hash'])) {
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['admin_id'] = (int) $admin['id'];
    $_SESSION['username'] = $admin['username'];

    $update = db()->prepare('UPDATE admins SET last_login_at = NOW() WHERE id = :id');
    $update->execute(['id' => $admin['id']]);

    $insertSession = db()->prepare('INSERT INTO admin_sessions (admin_id, session_id, ip_address, user_agent, is_active, created_at) VALUES (:admin_id, :session_id, :ip_address, :user_agent, 1, NOW())');
    $insertSession->execute([
        'admin_id' => $admin['id'],
        'session_id' => session_id(),
        'ip_address' => $ipAddress,
        'user_agent' => mb_substr($userAgent, 0, 255),
    ]);

    return true;
}

function logout_admin(): void
{
    if (!empty($_SESSION['admin_id'])) {
        $stmt = db()->prepare('UPDATE admin_sessions SET is_active = 0, ended_at = NOW() WHERE session_id = :session_id');
        $stmt->execute(['session_id' => session_id()]);
    }

    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], (bool) $params['secure'], (bool) $params['httponly']);
    }

    session_destroy();
}

function get_system_stats(): array
{
    $load = sys_getloadavg();
    $cpu = $load[0] ?? 0;

    $memInfo = @file_get_contents('/proc/meminfo') ?: '';
    preg_match('/MemTotal:\s+(\d+)/', $memInfo, $totalMatch);
    preg_match('/MemAvailable:\s+(\d+)/', $memInfo, $availMatch);

    $totalKb = isset($totalMatch[1]) ? (int) $totalMatch[1] : 0;
    $availKb = isset($availMatch[1]) ? (int) $availMatch[1] : 0;
    $usedKb = max($totalKb - $availKb, 0);

    return [
        'cpu_load_1m' => round($cpu, 2),
        'memory_total_mb' => round($totalKb / 1024, 2),
        'memory_used_mb' => round($usedKb / 1024, 2),
        'memory_percent' => $totalKb > 0 ? round(($usedKb / $totalKb) * 100, 1) : 0,
    ];
}

function get_active_sessions(): array
{
    $stmt = db()->prepare('SELECT s.session_id, s.ip_address, s.user_agent, s.created_at, a.username FROM admin_sessions s INNER JOIN admins a ON a.id = s.admin_id WHERE s.is_active = 1 ORDER BY s.created_at DESC LIMIT 20');
    $stmt->execute();

    return $stmt->fetchAll();
}

function hostinger_api_request(string $method, string $endpoint, array $payload = []): array
{
    $url = 'https://developers.hostinger.com/api/dns/v1' . $endpoint;
    $ch = curl_init($url);

    $headers = [
        'Authorization: Bearer ' . HOSTINGER_API_TOKEN,
        'Content-Type: application/json',
        'Accept: application/json',
    ];

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => strtoupper($method),
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_TIMEOUT => 20,
    ]);

    if (!empty($payload)) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload, JSON_THROW_ON_ERROR));
    }

    $response = curl_exec($ch);
    $error = curl_error($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);

    if ($error) {
        return ['ok' => false, 'status' => 0, 'error' => $error];
    }

    $decoded = json_decode((string) $response, true);
    return [
        'ok' => $status >= 200 && $status < 300,
        'status' => $status,
        'data' => $decoded,
        'raw' => $response,
    ];
}

function list_dns_records(string $domain): array
{
    return hostinger_api_request('GET', '/zones/' . urlencode($domain));
}

function add_dns_record(string $domain, string $type, string $name, string $content, int $ttl = 300): array
{
    return hostinger_api_request('POST', '/zones/' . urlencode($domain) . '/records', [
        'type' => strtoupper($type),
        'name' => $name,
        'content' => $content,
        'ttl' => $ttl,
    ]);
}

function delete_dns_record(string $domain, string $recordId): array
{
    return hostinger_api_request('DELETE', '/zones/' . urlencode($domain) . '/records/' . urlencode($recordId));
}

function run_service_command(string $service, string $action): string
{
    if (!isset(SERVICE_COMMANDS[$service][$action])) {
        return 'Invalid service or action.';
    }

    $command = SERVICE_COMMANDS[$service][$action] . ' 2>&1';
    $output = shell_exec($command);

    return trim((string) $output);
}

function tail_log(string $key, int $lines = 100): string
{
    if (!isset(LOG_FILES[$key])) {
        return 'Invalid log requested.';
    }

    $path = LOG_FILES[$key];
    if (!is_readable($path)) {
        return 'Log file is not readable: ' . $path;
    }

    $lines = max(10, min($lines, 500));
    $command = sprintf('tail -n %d %s 2>&1', $lines, escapeshellarg($path));

    return trim((string) shell_exec($command));
}

function get_evilginx_lures(): array
{
    $command = 'evilginx -p lure get-url 2>&1';
    $output = trim((string) shell_exec($command));

    if ($output === '') {
        return [];
    }

    $lines = preg_split('/\R/', $output) ?: [];
    $lures = [];

    foreach ($lines as $line) {
        if (preg_match('/https?:\/\/[\w.-]+[^\s]*/', $line, $match)) {
            $lures[] = [
                'label' => $line,
                'url' => $match[0],
            ];
        }
    }

    return $lures;
}
