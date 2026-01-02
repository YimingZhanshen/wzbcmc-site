<?php
/**
 * 温州商学院Minecraft社团官网 - 服务器状态查询API
 * Server Status Query API
 * 
 * 返回JSON格式的服务器状态信息
 */

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Cache-Control: public, max-age=30');

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../lib/MinecraftPing.php';
require_once __DIR__ . '/../lib/MinecraftPingException.php';

use xPaw\MinecraftPing;
use xPaw\MinecraftPingException;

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
        unlink($cacheFile);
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
 * 查询单个Minecraft服务器状态
 */
function queryServer(array $server): array
{
    $result = [
        'name' => $server['name'],
        'host' => $server['host'],
        'port' => $server['port'],
        'type' => $server['type'],
        'icon' => $server['icon'] ?? '🎮',
        'description' => $server['description'] ?? '',
        'online' => false,
        'players' => [
            'online' => 0,
            'max' => 0,
            'list' => []
        ],
        'version' => '',
        'motd' => '',
        'favicon' => null,
        'ping' => null,
        'queriedAt' => date('Y-m-d H:i:s')
    ];
    
    $ping = null;
    
    try {
        $startTime = microtime(true);
        
        $query = new MinecraftPing(
            $server['host'],
            $server['port'],
            MC_QUERY_TIMEOUT,
            true // 尝试解析SRV记录
        );
        
        $info = $query->Query();
        
        $endTime = microtime(true);
        $ping = round(($endTime - $startTime) * 1000); // 毫秒
        
        if ($info !== false) {
            $result['online'] = true;
            $result['ping'] = $ping;
            
            // 解析玩家信息
            if (isset($info['players'])) {
                $result['players']['online'] = $info['players']['online'] ?? 0;
                $result['players']['max'] = $info['players']['max'] ?? 0;
                
                if (isset($info['players']['sample']) && is_array($info['players']['sample'])) {
                    $result['players']['list'] = array_map(function ($player) {
                        return [
                            'name' => $player['name'] ?? 'Unknown',
                            'uuid' => $player['id'] ?? ''
                        ];
                    }, $info['players']['sample']);
                }
            }
            
            // 版本信息
            if (isset($info['version'])) {
                $result['version'] = $info['version']['name'] ?? '';
            }
            
            // MOTD (移除颜色代码)
            if (isset($info['description'])) {
                if (is_array($info['description'])) {
                    $result['motd'] = $info['description']['text'] ?? '';
                    // 处理extra字段
                    if (isset($info['description']['extra']) && is_array($info['description']['extra'])) {
                        foreach ($info['description']['extra'] as $extra) {
                            if (isset($extra['text'])) {
                                $result['motd'] .= $extra['text'];
                            }
                        }
                    }
                } else {
                    $result['motd'] = (string)$info['description'];
                }
                // 清理颜色代码
                $result['motd'] = preg_replace('/§[0-9a-fk-or]/i', '', $result['motd']);
            }
            
            // 服务器图标
            if (isset($info['favicon'])) {
                $result['favicon'] = $info['favicon'];
            }
        }
        
        $query->Close();
        
    } catch (MinecraftPingException $e) {
        $result['error'] = '无法连接到服务器';
    } catch (Exception $e) {
        $result['error'] = '查询出错';
    }
    
    return $result;
}

// 主逻辑
$cacheKey = 'server_status_all';
$cachedData = getCache($cacheKey);

if ($cachedData !== null) {
    echo json_encode([
        'success' => true,
        'cached' => true,
        'servers' => $cachedData
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

// 查询所有服务器
$servers = [];
foreach (MC_SERVERS as $server) {
    $servers[] = queryServer($server);
}

// 保存到缓存
setCache($cacheKey, $servers, CACHE_SERVER_STATUS_TTL);

// 输出结果
echo json_encode([
    'success' => true,
    'cached' => false,
    'servers' => $servers
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
