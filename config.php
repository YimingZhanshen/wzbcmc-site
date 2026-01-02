<?php
/**
 * 温州商学院Minecraft社团官网 - 配置文件
 * WZBC Minecraft Club Official Website - Configuration
 * 
 * PHP 8.1+
 */

declare(strict_types=1);

// 错误报告设置（生产环境建议关闭display_errors）
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');

// 时区设置
date_default_timezone_set('Asia/Shanghai');

// 网站基本配置
define('SITE_NAME', '温州商学院Minecraft社团');
define('SITE_SHORT_NAME', 'WZBC MC');
define('SITE_URL', 'https://www.wzbcmc.cn');
define('SITE_EMAIL', 'wzbcminecraftclub@163.com');

// Minecraft服务器配置
// 可以配置多个服务器
define('MC_SERVERS', [
    [
        'name' => '主生存服',
        'host' => 'mc.wzbcmc.cn',
        'port' => 25565,
        'type' => 'java',  // java 或 bedrock
        'icon' => '⛏️',
        'description' => '社团主服务器'
    ],
    [
        'name' => '创造服',
        'host' => 'mc.wzbcmc.cn',
        'port' => 25566,
        'type' => 'java',
        'icon' => '🏗️',
        'description' => '创意建筑服务器'
    ]
]);

// 查询超时时间（秒）
define('MC_QUERY_TIMEOUT', 2);

// 皮肤站配置
define('SKIN_SITE_URL', 'https://skin.wzbcmc.cn');
define('SKIN_SITE_ENABLED', true);

/**
 * 皮肤站数据库配置（用于联动 Blessing Skin Server）
 * 
 * Blessing Skin Server 数据库结构：
 * 
 * users 表：
 *   - uid: 用户ID
 *   - email: 邮箱
 *   - nickname: 昵称
 *   - score: 积分
 *   - avatar: 头像材质TID
 *   - permission: 权限(-1封禁, 0普通, 1管理员, 2超管)
 *   - verified: 是否验证
 *   - register_at: 注册时间
 * 
 * players 表：
 *   - pid: 角色ID
 *   - uid: 所属用户ID
 *   - name: 角色名
 *   - tid_skin: 皮肤材质TID
 *   - tid_cape: 披风材质TID
 *   - last_modified: 最后修改时间
 * 
 * textures 表：
 *   - tid: 材质ID
 *   - name: 材质名称
 *   - type: 类型(steve/alex/cape)
 *   - hash: 文件哈希
 *   - size: 文件大小
 *   - uploader: 上传者UID
 *   - public: 是否公开
 *   - upload_at: 上传时间
 * 
 * closets 表：
 *   - id: 衣柜项ID
 *   - uid: 用户ID
 *   - tid: 材质TID
 *   - item_name: 自定义名称
 * 
 * API参考: https://blessing.netlify.app/api/
 */
define('SKIN_DB_ENABLED', false);
define('SKIN_DB_HOST', getenv('SKIN_DB_HOST') ?: 'localhost');
define('SKIN_DB_PORT', (int)(getenv('SKIN_DB_PORT') ?: 3306));
define('SKIN_DB_NAME', getenv('SKIN_DB_NAME') ?: 'blessing_skin');
define('SKIN_DB_USER', getenv('SKIN_DB_USER') ?: 'your_username');
define('SKIN_DB_PASS', getenv('SKIN_DB_PASS') ?: 'your_password');
define('SKIN_DB_PREFIX', getenv('SKIN_DB_PREFIX') ?: ''); // 数据表前缀（如果有的话）

// 缓存配置
define('CACHE_ENABLED', true);
define('CACHE_DIR', __DIR__ . '/cache');
define('CACHE_SERVER_STATUS_TTL', 30); // 服务器状态缓存时间（秒）
define('CACHE_SKIN_STATS_TTL', 300);   // 皮肤站统计缓存时间（秒）

// API配置
define('API_RATE_LIMIT', 60); // 每分钟请求限制

// 创建缓存目录
if (CACHE_ENABLED && !is_dir(CACHE_DIR)) {
    mkdir(CACHE_DIR, 0755, true);
}
