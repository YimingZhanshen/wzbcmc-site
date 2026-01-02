<?php
/**
 * 温州商学院Minecraft社团官网 - 404错误页面
 * 404 Not Found Page
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

http_response_code(404);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>页面未找到 - <?= htmlspecialchars(SITE_NAME) ?></title>
  
  <link rel="icon" href="assets/images/logo.png" type="image/png">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/styles.css">
  
  <style>
    .error-page {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 40px 20px;
    }
    
    .error-icon {
      font-size: 120px;
      margin-bottom: 20px;
      animation: float 3s ease-in-out infinite;
    }
    
    .error-code {
      font-size: clamp(80px, 15vw, 150px);
      font-weight: 800;
      background: linear-gradient(90deg, var(--primary), var(--secondary));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      line-height: 1;
      margin-bottom: 20px;
    }
    
    .error-title {
      font-size: clamp(24px, 5vw, 36px);
      font-weight: 700;
      margin-bottom: 16px;
      color: var(--text);
    }
    
    .error-desc {
      font-size: 18px;
      color: var(--muted);
      max-width: 500px;
      margin-bottom: 40px;
      line-height: 1.7;
    }
    
    .error-actions {
      display: flex;
      gap: 16px;
      flex-wrap: wrap;
      justify-content: center;
    }
    
    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-15px); }
    }
  </style>
</head>
<body>
  <div class="site">
    <header class="topbar" role="banner">
      <div class="brand">
        <a href="/" class="logo" aria-label="返回首页">
          <span class="logo-text"><?= htmlspecialchars(SITE_SHORT_NAME) ?></span>
        </a>
      </div>
    </header>

    <main class="error-page">
      <div class="error-icon">🏚️</div>
      <div class="error-code">404</div>
      <h1 class="error-title">哎呀，这个世界还没生成！</h1>
      <p class="error-desc">
        看起来你访问的页面不存在，可能是链接过期了，或者这个区块还没被探索。
        不如回到主世界继续你的冒险？
      </p>
      <div class="error-actions">
        <a href="/" class="btn primary large">🏠 返回首页</a>
        <a href="/#servers" class="btn secondary large">🎮 查看服务器</a>
      </div>
    </main>

    <footer class="footer" role="contentinfo">
      <div class="container">
        <div class="footer-bottom">
          <p>© <?= date('Y') ?> <?= htmlspecialchars(SITE_NAME) ?></p>
        </div>
      </div>
    </footer>
  </div>
</body>
</html>
