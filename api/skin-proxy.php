<?php
/**
 * 温州商学院Minecraft社团官网 - 皮肤站API代理
 * Blessing Skin Server API Proxy
 * 
 * 通过Blessing Skin的HTTP API获取数据（无需数据库连接）
 * 
 * API参考: https://blessing.netlify.app/api/
 * 
 * 可用端点:
 *   GET /avatar/player/{name}?size=64&3d  - 获取角色头像
 *   GET /preview/{tid}                     - 获取材质预览
 */

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Cache-Control: public, max-age=60');

require_once __DIR__ . '/../config.php';

// 获取请求参数
$action = $_GET['action'] ?? '';
$name = $_GET['name'] ?? '';

$response = [
    'success' => false,
    'data' => null
];

switch ($action) {
    case 'avatar':
        // 获取角色头像URL
        if (empty($name)) {
            $response['error'] = '缺少角色名参数';
            break;
        }
        
        $avatarUrl = SKIN_SITE_URL . '/avatar/player/' . urlencode($name) . '?size=64&3d&png';
        
        // 验证头像是否存在
        $headers = @get_headers($avatarUrl);
        if ($headers && strpos($headers[0], '200') !== false) {
            $response['success'] = true;
            $response['data'] = [
                'name' => $name,
                'avatar_url' => $avatarUrl,
                'avatar_3d_url' => SKIN_SITE_URL . '/avatar/player/' . urlencode($name) . '?size=128&3d&png'
            ];
        } else {
            $response['error'] = '角色不存在或无皮肤';
        }
        break;
        
    case 'preview':
        // 获取材质预览URL
        $tid = (int)($_GET['tid'] ?? 0);
        if ($tid <= 0) {
            $response['error'] = '缺少材质ID参数';
            break;
        }
        
        $previewUrl = SKIN_SITE_URL . '/preview/' . $tid . '?png';
        $response['success'] = true;
        $response['data'] = [
            'tid' => $tid,
            'preview_url' => $previewUrl
        ];
        break;
        
    case 'check':
        // 检查皮肤站是否可用
        $testUrl = SKIN_SITE_URL . '/';
        $context = stream_context_create([
            'http' => [
                'timeout' => 5,
                'method' => 'HEAD'
            ]
        ]);
        
        $headers = @get_headers($testUrl, false, $context);
        $isOnline = $headers && strpos($headers[0], '200') !== false;
        
        $response['success'] = true;
        $response['data'] = [
            'url' => SKIN_SITE_URL,
            'online' => $isOnline
        ];
        break;
        
    default:
        $response['error'] = '未知操作';
        $response['available_actions'] = ['avatar', 'preview', 'check'];
        break;
}

echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
