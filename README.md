# 温州商学院Minecraft社团官网

## WZBC MC Official Website

这是温州商学院Minecraft社团的官方网站源码，使用 PHP 8.1+ 开发。

> 📖 **新人必读**：如果你是技术组的新成员，请仔细阅读本文档，了解项目结构和维护方法。

---

## 📋 目录

- [功能特性](#功能特性)
- [目录结构](#目录结构)
- [快速开始](#快速开始)
- [配置详解](#配置详解)
- [常见维护任务](#常见维护任务)
- [API接口文档](#api接口文档)
- [皮肤站联动](#皮肤站联动)
- [故障排查](#故障排查)
- [技术栈](#技术栈)

---

## 功能特性

| 功能 | 说明 |
|------|------|
| 🎮 **服务器状态监测** | 实时显示MC服务器在线状态、玩家数量、版本信息 |
| 👤 **皮肤站联动** | 与Blessing Skin Server数据联动，显示用户统计和玩家头像 |
| 📱 **响应式设计** | 完美适配桌面端、平板和手机 |
| 🌓 **日/夜主题切换** | 支持明暗主题自由切换，自动记忆用户偏好 |
| ⚡ **高性能缓存** | API请求结果缓存，减轻服务器压力 |
| 🔄 **自动刷新** | 服务器状态60秒自动刷新 |

---

## 目录结构

```
wzbcmc/
├── api/                        # 🔌 API接口目录
│   ├── server-status.php       #    MC服务器状态查询
│   ├── skin-stats.php          #    皮肤站统计（需数据库）
│   └── skin-proxy.php          #    皮肤站API代理（无需数据库）
│
├── assets/                     # 📦 静态资源目录
│   ├── css/
│   │   └── styles.css          #    ⭐ 主样式表（修改页面样式在这里）
│   ├── js/
│   │   ├── scripts.js          #    主交互脚本（3D背景、动画）
│   │   ├── server-status.js    #    服务器状态前端逻辑
│   │   ├── three.min.js        #    Three.js 3D库
│   │   ├── gsap.min.js         #    GSAP动画库
│   │   └── ...                 #    其他库文件
│   └── images/
│       └── logo.png            #    社团Logo
│
├── cache/                      # 💾 缓存目录（需要写入权限）
│
├── lib/                        # 📚 第三方库
│   ├── MinecraftPing.php       #    MC服务器Ping查询类
│   ├── MinecraftPingException.php
│   ├── MinecraftQuery.php      #    MC服务器Query查询类
│   └── MinecraftQueryException.php
│
├── .htaccess                   # ⚙️ Apache URL重写配置
├── 404.php                     # 🚫 404错误页面
├── config.php                  # ⭐【重要】网站配置文件
├── index.php                   # 🏠 首页主文件
└── README.md                   # 📖 说明文档（本文件）
```

**⭐ 标记的文件是你最常需要修改的**

---

## 快速开始

### 环境要求

| 要求 | 说明 |
|------|------|
| PHP | 8.1 或更高版本 |
| Web服务器 | Apache（推荐）或 Nginx |
| PHP扩展 | `fsockopen`（服务器查询必需）、`pdo_mysql`（皮肤站联动可选） |
| 数据库 | MySQL 5.7+（仅皮肤站联动需要） |

### 部署步骤

#### 1️⃣ 上传文件

将 `wzbcmc/` 目录下所有文件上传到服务器网站根目录。

#### 2️⃣ 设置权限

```bash
# Linux/Mac
chmod 755 cache/
chmod 644 config.php

# 确保Web服务器用户可以写入cache目录
chown www-data:www-data cache/
```

#### 3️⃣ 编辑配置

打开 `config.php`，修改以下配置：

```php
// 1. 修改服务器信息
define('MC_SERVERS', [
    [
        'name' => '你的服务器名称',
        'host' => '你的服务器IP或域名',
        'port' => 25565,
        // ...
    ]
]);

// 2. 修改皮肤站URL
define('SKIN_SITE_URL', 'https://skin.你的域名.cn');
```

#### 4️⃣ 测试访问

访问网站，检查：
- ✅ 页面正常显示
- ✅ 服务器状态能够加载
- ✅ 主题切换功能正常

---

## 配置详解

### 📝 config.php 完整配置项

```php
<?php
// ===== 基本信息 =====
define('SITE_NAME', '温州商学院Minecraft社团');  // 网站全名
define('SITE_SHORT_NAME', 'WZBC MC');            // 网站简称
define('SITE_URL', 'https://www.wzbcmc.cn');     // 网站URL
define('SITE_EMAIL', 'xxx@163.com');             // 联系邮箱

// ===== MC服务器配置 =====
define('MC_SERVERS', [
    [
        'name' => '主生存服',           // 显示名称
        'host' => 'mc.wzbcmc.cn',       // 服务器地址
        'port' => 25565,                // 服务器端口
        'type' => 'java',               // java 或 bedrock
        'icon' => '⛏️',                 // 显示图标（emoji）
        'description' => '社团主服务器'  // 描述文字
    ],
    // 添加更多服务器只需复制上面的数组...
]);

define('MC_QUERY_TIMEOUT', 2);  // 查询超时时间（秒）

// ===== 皮肤站配置 =====
define('SKIN_SITE_URL', 'https://skin.wzbcmc.cn');
define('SKIN_SITE_ENABLED', true);

// 数据库连接（可选，用于获取皮肤站实时统计）
define('SKIN_DB_ENABLED', false);      // 是否启用数据库连接
define('SKIN_DB_HOST', 'localhost');   // 数据库地址
define('SKIN_DB_PORT', 3306);          // 数据库端口
define('SKIN_DB_NAME', 'blessing_skin');// 数据库名
define('SKIN_DB_USER', 'username');    // 数据库用户名
define('SKIN_DB_PASS', 'password');    // 数据库密码
define('SKIN_DB_PREFIX', '');          // 表前缀（一般为空）

// ===== 缓存配置 =====
define('CACHE_ENABLED', true);
define('CACHE_SERVER_STATUS_TTL', 30);  // 服务器状态缓存30秒
define('CACHE_SKIN_STATS_TTL', 300);    // 皮肤站统计缓存5分钟
```

---

## 常见维护任务

### 🔧 添加/修改MC服务器

**文件**：`config.php`

在 `MC_SERVERS` 数组中添加或修改：

```php
define('MC_SERVERS', [
    // 现有服务器...
    [
        'name' => '新服务器',
        'host' => 'new.server.com',
        'port' => 25565,
        'type' => 'java',
        'icon' => '🎮',
        'description' => '新服务器描述'
    ],
]);
```

### 🎨 修改页面样式

**文件**：`assets/css/styles.css`

| 修改内容 | 搜索关键字 |
|----------|-----------|
| 主题颜色变量 | `:root` |
| 日间模式颜色 | `--bg-day` 或 `theme-day` |
| 夜间模式颜色 | `--bg-night` |
| 卡片样式 | `.card` |
| 导航栏样式 | `.topbar` |
| 服务器状态卡片 | `.server-card` |

### 📝 修改页面内容

**文件**：`index.php`

- 页面结构使用HTML
- 配置值通过 `<?= SITE_NAME ?>` 引用
- 主要区块用 `section` 标签分隔

### 🖼️ 更换Logo

替换 `assets/images/logo.png` 文件，保持相同文件名。

### 🔄 清除缓存

如果数据不更新，清除缓存：

```bash
# 删除所有缓存文件
rm cache/*.json
```

或直接删除 `cache/` 目录下的 `.json` 文件。

---

## API接口文档

### 服务器状态 API

**请求**
```
GET /api/server-status.php
```

**响应示例**
```json
{
  "success": true,
  "cached": false,
  "servers": [
    {
      "name": "主生存服",
      "host": "mc.wzbcmc.cn",
      "port": 25565,
      "online": true,
      "players": {
        "online": 5,
        "max": 100,
        "list": [{"name": "Player1", "uuid": "..."}]
      },
      "version": "1.20.4",
      "motd": "欢迎来到WZBC MC",
      "ping": 45
    }
  ]
}
```

### 皮肤站统计 API

**请求**
```
GET /api/skin-stats.php
```

**响应示例**
```json
{
  "success": true,
  "stats": {
    "users": 150,
    "players": 200,
    "skins": 45,
    "capes": 10,
    "recent_players": [
      {"name": "Player1", "avatar_url": "..."}
    ]
  }
}
```

### 皮肤站代理 API

```
GET /api/skin-proxy.php?action=avatar&name=玩家名  # 获取头像
GET /api/skin-proxy.php?action=preview&tid=1       # 获取材质预览
GET /api/skin-proxy.php?action=check               # 检查皮肤站状态
```

---

## 皮肤站联动

### 两种联动方式

| 方式 | 优点 | 缺点 |
|------|------|------|
| **数据库直连** | 数据准确实时 | 需要数据库权限 |
| **HTTP API代理** | 无需数据库配置 | 部分统计数据不可用 |

### Blessing Skin 数据库结构

| 表名 | 说明 | 主要字段 |
|------|------|----------|
| `users` | 用户账号 | uid, email, nickname, permission |
| `players` | 游戏角色 | pid, uid, name, tid_skin, tid_cape |
| `textures` | 皮肤/披风 | tid, name, type, hash, uploader |
| `closets` | 用户衣柜 | id, uid, tid, item_name |

**permission 权限值**：`-1`封禁, `0`普通用户, `1`管理员, `2`超管

### 皮肤站公开API

| 端点 | 说明 |
|------|------|
| `GET /avatar/player/{角色名}?size=64&3d` | 获取3D头像 |
| `GET /avatar/{tid}` | 根据材质ID获取头像 |
| `GET /preview/{tid}` | 获取材质预览图 |

官方文档：https://blessing.netlify.app/api/

---

## 故障排查

### ❌ 服务器状态显示"无法连接"

1. **检查服务器是否在线** - 用MC客户端测试连接
2. **检查防火墙** - 确保端口对外开放
3. **检查config.php** - 确认地址和端口正确
4. **检查PHP函数** - 确认 `fsockopen` 已启用

```php
// 在浏览器测试
<?php var_dump(function_exists('fsockopen')); ?>
```

### ❌ 皮肤站统计不显示

1. 检查 `SKIN_DB_ENABLED` 是否为 `true`
2. 检查数据库用户名密码是否正确
3. 查看PHP错误日志

### ❌ 页面样式错乱

1. Ctrl+F5 强制刷新浏览器
2. 确认 `assets/css/styles.css` 存在
3. F12 查看控制台是否有加载错误

### ❌ 缓存目录无法写入

```bash
chmod 755 cache/
chown www-data:www-data cache/  # www-data换成Web服务器用户
```

---

## 技术栈

| 类别 | 技术 |
|------|------|
| 后端 | PHP 8.1+ |
| 前端 | HTML5, CSS3 (Flexbox, Grid), JavaScript ES6+ |
| 3D效果 | [Three.js](https://threejs.org/) |
| 动画 | [GSAP](https://greensock.com/gsap/) + ScrollTrigger |
| MC查询 | [PHP-Minecraft-Query](https://github.com/xPaw/PHP-Minecraft-Query) |
| 皮肤站 | [Blessing Skin Server](https://github.com/bs-community/blessing-skin-server) |

---

## 开发建议

### 本地测试

```bash
# 需要PHP 8.1+
cd wzbcmc
php -S localhost:8080
# 访问 http://localhost:8080
```

### 代码规范

- PHP文件首行加 `declare(strict_types=1);`
- CSS变量统一在 `:root` 定义
- 重要修改前先备份

### 版本控制

```bash
git init
git add .
git commit -m "描述修改内容"
```

---

## 联系我们

- 📧 邮箱: wzbcminecraftclub@163.com
- 📺 B站: [温州商学院Minecraft社](https://space.bilibili.com/3546555372013692)

---

## 更新日志

### 2025-01
- ✨ 新增服务器状态监测卡片
- ✨ 新增皮肤站联动功能
- 🎨 优化日间模式配色
- 📱 优化移动端布局
- 🗑️ 移除登录/注册/联系页面
- 📖 完善维护文档

---

© 2025 温州商学院Minecraft社团 | MIT License
