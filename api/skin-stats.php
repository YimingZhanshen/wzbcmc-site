<?php
/**
 * 温州商学院Minecraft社团官网 - 皮肤站统计API
 * Blessing Skin Server Stats API
 * 
 * 获取皮肤站的统计数据（用户数、皮肤数等）
 * 
 * Blessing Skin Server 数据库结构：
 * - users: uid, email, nickname, score, avatar, permission, verified, ...
 * - players: pid, uid, name, tid_skin, tid_cape, last_modified
 * - textures: tid, name, type(steve/alex/cape), hash, size, uploader, public, upload_at
 * - closets: id, uid, tid, item_name
 */

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Cache-Control: public, max-age=300');

require_once __DIR__ . '/../config.php';

/**
 * 从缓存获取数据
 */
function getCache(string $key): ?array
{
    if (!CACHE_ENABLED) {
        return null;
    }
    
    $cacheFile = CACHE_DIR . '/' . md5($key) . '.json';
    
    if (!file_exists($cacheFile)) {
        return null;
    }
    
    $data = json_decode(file_get_contents($cacheFile), true);
    
    if (!$data || !isset($data['expires']) || $data['expires'] < time()) {
        @unlink($cacheFile);
        return null;
    }
    
    return $data['data'];
}

/**
 * 保存数据到缓存
 */
function setCache(string $key, array $data, int $ttl): void
{
    if (!CACHE_ENABLED) {
        return;
    }
    
    $cacheFile = CACHE_DIR . '/' . md5($key) . '.json';
    $cacheData = [
        'expires' => time() + $ttl,
        'data' => $data
    ];
    
    file_put_contents($cacheFile, json_encode($cacheData, JSON_UNESCAPED_UNICODE));
}

/**
 * 获取皮肤站统计数据
 */
function getSkinStats(): array
{
    $stats = [
        'enabled' => SKIN_SITE_ENABLED,
        'url' => SKIN_SITE_URL,
        'users' => 0,
        'skins' => 0,
        'capes' => 0,
        'players' => 0,
        'db_connected' => false,
        'recent_players' => [],
        'queriedAt' => date('Y-m-d H:i:s')
    ];
    
    if (!SKIN_DB_ENABLED) {
        // 如果未启用数据库连接，返回配置中的静态数据或默认值
        $stats['users'] = 100;
        $stats['skins'] = 15;
        $stats['note'] = '统计数据为预设值，如需实时数据请配置数据库连接';
        return $stats;
    }
    
    try {
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            SKIN_DB_HOST,
            SKIN_DB_PORT,
            SKIN_DB_NAME
        );
        
        $pdo = new PDO($dsn, SKIN_DB_USER, SKIN_DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_TIMEOUT => 5
        ]);
        
        $stats['db_connected'] = true;
        $prefix = SKIN_DB_PREFIX;
        
        // 查询用户数（排除被封禁的用户 permission = -1）
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM {$prefix}users WHERE permission >= 0");
        $stats['users'] = (int)$stmt->fetch()['count'];
        
        // 查询角色数（players表）
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM {$prefix}players");
        $stats['players'] = (int)$stmt->fetch()['count'];
        
        // 查询皮肤数（textures表，type=steve或alex）
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM {$prefix}textures WHERE type IN ('steve', 'alex')");
        $stats['skins'] = (int)$stmt->fetch()['count'];
        
        // 查询披风数
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM {$prefix}textures WHERE type = 'cape'");
        $stats['capes'] = (int)$stmt->fetch()['count'];
        
        // 获取最近活跃的角色（用于展示头像）
        // 根据用户最后登录时间(last_sign_at)排序，获取有皮肤的角色
        $stmt = $pdo->query("
            SELECT p.name, p.tid_skin, t.hash, u.last_sign_at
            FROM {$prefix}players p
            INNER JOIN {$prefix}users u ON p.uid = u.uid
            LEFT JOIN {$prefix}textures t ON p.tid_skin = t.tid
            WHERE u.permission >= 0 AND u.last_sign_at IS NOT NULL
            ORDER BY u.last_sign_at DESC
            LIMIT 8
        ");
        $recentPlayers = $stmt->fetchAll();
        
        foreach ($recentPlayers as $player) {
            $stats['recent_players'][] = [
                'name' => $player['name'],
                'avatar_url' => SKIN_SITE_URL . '/avatar/player/' . urlencode($player['name']) . '?size=64&3d'
            ];
        }
        
    } catch (PDOException $e) {
        $stats['error'] = '数据库连接失败';
        // 使用默认值
        $stats['users'] = 100;
        $stats['skins'] = 15;
    }
    
    return $stats;
}

// 主逻辑
$cacheKey = 'skin_stats';
$cachedData = getCache($cacheKey);

if ($cachedData !== null) {
    echo json_encode([
        'success' => true,
        'cached' => true,
        'stats' => $cachedData
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

// 获取统计数据
$stats = getSkinStats();

// 保存到缓存
setCache($cacheKey, $stats, CACHE_SKIN_STATS_TTL);

// 输出结果
echo json_encode([
    'success' => true,
    'cached' => false,
    'stats' => $stats
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
