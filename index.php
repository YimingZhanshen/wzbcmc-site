<?php
/**
 * 温州商学院Minecraft社团官网 - 首页
 * WZBC Minecraft Club Official Website - Home Page
 * 
 * PHP 8.1+
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<!--
  温州商学院Minecraft社团官网
  Wenzhou Business College Minecraft Club Official Website
  
  项目特点：
  1. 响应式设计 - Responsive Layout (媒体查询适配多设备)
  2. 现代CSS技术 - Glassmorphism, CSS Grid, Flexbox
  3. CSS动画效果 - Transitions, Keyframe Animations
  4. 语义化HTML5 - Semantic HTML Structure
  5. 无障碍设计 - ARIA Labels, Accessibility Features
  6. SEO优化 - Schema.org, Open Graph, Meta Tags
  7. 服务器状态监测 - Real-time Server Status
-->
<html lang="zh-CN">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  
  <!-- SEO优化 - 标题与描述 -->
  <title><?= htmlspecialchars(SITE_NAME) ?> | WZBC MC | 无限创造 · 联机共筑</title>
  <meta name="description" content="温州商学院Minecraft社团官方站点，提供稳定服务器、皮肤站服务与技术支持。加入350+成员的活跃社区，一起创造、联机、分享Minecraft乐趣。" />
  <meta name="keywords" content="温州商学院,Minecraft,温商,我的世界,社团,游戏社团,服务器,皮肤站,MC,WZBC,MUA,官网,高校联盟" />
  <meta name="author" content="<?= htmlspecialchars(SITE_NAME) ?>" />
  
  <!-- Schema.org 结构化数据 -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Organization",
    "name": "<?= htmlspecialchars(SITE_NAME) ?>",
    "alternateName": "WZBC MC",
    "url": "<?= htmlspecialchars(SITE_URL) ?>",
    "logo": "<?= htmlspecialchars(SITE_URL) ?>/assets/images/logo.png",
    "description": "温州商学院Minecraft社团官方站点",
    "contactPoint": {
      "@type": "ContactPoint",
      "email": "<?= htmlspecialchars(SITE_EMAIL) ?>",
      "contactType": "技术支持"
    },
    "sameAs": [
      "https://space.bilibili.com/3546555372013692"
    ]
  }
  </script>
  
  <!-- Open Graph Protocol 社交媒体分享优化 -->
  <meta property="og:title" content="<?= htmlspecialchars(SITE_NAME) ?> | 无限创造 · 联机共筑" />
  <meta property="og:description" content="加入温州商学院Minecraft社团，体验专业服务器、自建皮肤站与活跃社区。" />
  <meta property="og:type" content="website" />
  <meta property="og:url" content="<?= htmlspecialchars(SITE_URL) ?>" />
  <meta property="og:image" content="<?= htmlspecialchars(SITE_URL) ?>/assets/images/logo.png" />
  <meta property="og:locale" content="zh_CN" />
  
  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= htmlspecialchars(SITE_NAME) ?>">
  <meta name="twitter:description" content="加入350+成员的活跃社区，体验专业Minecraft服务器与自建皮肤站服务。">
  
  <!-- Canonical URL -->
  <link rel="canonical" href="<?= htmlspecialchars(SITE_URL) ?>" />
  
  <!-- Favicon -->
  <link rel="icon" href="assets/images/logo.png" type="image/png">
  <link rel="apple-touch-icon" href="assets/images/logo.png" />
  
  <!-- 性能优化：预加载关键资源 -->
  <link rel="preload" href="assets/css/styles.css" as="style">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- 主样式表 -->
  <link rel="stylesheet" href="assets/css/styles.css">
  
  <!-- 内联关键CSS (提升首屏加载) -->
  <style>
    /* 关键渲染路径CSS */
    .loader {
      position: fixed;
      inset: 0;
      background: #0a0f1a;
      z-index: 1000;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }
    .loader.hidden {
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.4s ease, visibility 0.4s;
    }
  </style>
</head>
<body>
  <!-- 加载动画 Loading Animation -->
  <div id="loader" class="loader" role="status" aria-label="页面加载中">
    <div class="loader-spinner">
      <div class="cube">
        <div class="face front"></div>
        <div class="face back"></div>
        <div class="face right"></div>
        <div class="face left"></div>
        <div class="face top"></div>
        <div class="face bottom"></div>
      </div>
    </div>
    <p class="loader-text">加载世界中...</p>
  </div>

  <!-- Three.js 3D背景容器 -->
  <div id="three-wrap" aria-hidden="true"></div>

  <!-- 主站点容器 -->
  <div class="site">
    <!-- 头部导航栏 Header Navigation -->
    <header class="topbar" role="banner">
      <div class="brand">
        <a href="/" class="logo" aria-label="返回首页">
          <div class="logo-3d" aria-hidden="true"></div>
          <span class="logo-text"><?= htmlspecialchars(SITE_SHORT_NAME) ?></span>
        </a>
      </div>

      <!-- 主导航 Main Navigation -->
      <nav id="nav" class="nav" role="navigation" aria-label="主导航">
        <a href="#hero" class="nav-link">首页</a>
        <a href="#servers" class="nav-link">服务器</a>
        <a href="#about" class="nav-link">关于我们</a>
        <a href="#features" class="nav-link">特色</a>
        <a href="#contact" class="nav-link">支持</a>
        <a href="<?= htmlspecialchars(SKIN_SITE_URL) ?>" class="nav-link highlight" target="_blank" rel="noopener noreferrer">皮肤站</a>
      </nav>

      <div class="top-actions">
        <!-- 主题切换按钮 Theme Toggle -->
        <button id="theme-btn" class="btn icon-btn" aria-label="切换日/夜模式" title="切换日/夜模式">
          <span class="theme-icon">🌙</span>
        </button>
        <!-- 移动端菜单按钮 Mobile Menu Toggle -->
        <button id="menu-btn" class="btn icon-btn mobile-only" aria-expanded="false" aria-controls="nav" aria-label="打开导航菜单">
          <span class="menu-icon">☰</span>
        </button>
      </div>
    </header>

    <!-- 主内容区 Main Content -->
    <main id="main-content">
      <!-- 英雄区域 Hero Section -->
      <section id="hero" class="hero section" aria-labelledby="hero-title">
        <div class="hero-content">
          <div class="hero-badge animate-fade-in">
            <span class="badge-text">WELCOME TO THE WORLD OF CREATIVITY</span>
          </div>
          <h1 id="hero-title" class="hero-title">
            <span class="hero-main">无限创造 · 联机共筑</span>
            <span class="hero-sub"><?= htmlspecialchars(SITE_NAME) ?></span>
          </h1>
          <p class="hero-desc">我们期待与每一位成员一起，携手探索无限可能，享受创造与联机的乐趣 — 现在就加入我们吧！</p>
          <div class="hero-ctas">
            <a class="btn primary large" href="#servers">查看服务器状态</a>
            <a class="btn secondary large" href="<?= htmlspecialchars(SKIN_SITE_URL) ?>" target="_blank" rel="noopener noreferrer">访问皮肤站</a>
          </div>
        </div>
        
        <!-- 统计数据展示 Statistics Display -->
        <div class="hero-stats" aria-label="社团数据统计">
          <div class="stat-item">
            <div class="stat-number" id="stat-servers" data-count="<?= count(MC_SERVERS) ?>"><?= count(MC_SERVERS) ?>+</div>
            <div class="stat-label">活跃服务器</div>
          </div>
          <div class="stat-item">
            <div class="stat-number" data-count="350">350+</div>
            <div class="stat-label">社团成员</div>
          </div>
          <div class="stat-item">
            <div class="stat-number" id="stat-skin-users" data-count="100">100+</div>
            <div class="stat-label">皮肤站用户</div>
          </div>
        </div>
      </section>

      <!-- 服务器状态区域 Server Status Section -->
      <section id="servers" class="section servers-section" aria-labelledby="servers-title">
        <div class="container">
          <header class="section-header">
            <h2 id="servers-title" class="section-title">🎮 服务器状态</h2>
            <p class="section-subtitle">实时监测社团服务器运行状态</p>
          </header>
          
          <div id="server-status-grid" class="server-status-grid">
            <!-- 服务器状态卡片将通过JavaScript动态加载 -->
            <div class="server-loading">
              <div class="loading-spinner"></div>
              <p>正在获取服务器状态...</p>
            </div>
          </div>
          
          <div class="server-status-footer">
            <p class="status-update-time">
              <span id="last-update">数据加载中...</span>
              <button id="refresh-status" class="btn tertiary" title="刷新状态">
                🔄 刷新
              </button>
            </p>
          </div>
        </div>
      </section>

      <!-- 关于我们 About Section -->
      <section id="about" class="section about-section" aria-labelledby="about-title">
        <div class="container">
          <header class="section-header">
            <h2 id="about-title" class="section-title">社团介绍</h2>
            <p class="section-subtitle">了解我们的使命与团队</p>
          </header>
          
          <div class="about-grid">
            <article class="about-content">
              <div class="about-icon" aria-hidden="true">⛏️</div>
              <h3 class="about-title">我们的使命</h3>
              <p class="about-text">为校园内热爱Minecraft的同学提供一个稳定、友好、创新的创作与联机平台。我们致力于打造一个包容、互助的社区，让每位成员都能发挥创意，实现自己的建筑梦想。</p>
              
              <ul class="mission-points">
                <li class="point">
                  <span class="point-icon" aria-hidden="true">✅</span>
                  <span class="point-text">提供稳定高性能的服务器环境</span>
                </li>
                <li class="point">
                  <span class="point-icon" aria-hidden="true">✅</span>
                  <span class="point-text">维护与开发社团皮肤站系统</span>
                </li>
                <li class="point">
                  <span class="point-icon" aria-hidden="true">✅</span>
                  <span class="point-text">定期举办线下交流活动</span>
                </li>
              </ul>
              
              <a href="#contact" class="btn tertiary">加入我们</a>
            </article>
            
            <div class="about-visual">
              <div class="cube-visual" aria-hidden="true"></div>
            </div>
          </div>
        </div>
      </section>

      <!-- 活动展示 Activities Section -->
      <section id="activities" class="section activities-section" aria-labelledby="activities-title">
        <div class="container">
          <header class="section-header">
            <h2 id="activities-title" class="section-title">社团活动</h2>
            <p class="section-subtitle">每周精彩不断，与你一起探索</p>
          </header>
          
          <div class="activities-grid">
            <article class="activity-card card">
              <div class="activity-icon" aria-hidden="true">🏆</div>
              <h3 class="activity-title">多人协作大型工程</h3>
              <p class="activity-desc">集体协作，共建校园标志性建筑，留下永久回忆</p>
              <span class="activity-tag">持续项目</span>
            </article>
            
            <article class="activity-card card">
              <div class="activity-icon" aria-hidden="true">🎮</div>
              <h3 class="activity-title">社区联机活动</h3>
              <p class="activity-desc">迷你游戏、PVP比赛、生存挑战，增进成员友谊</p>
              <span class="activity-tag">不定时举办</span>
            </article>
          </div>
        </div>
      </section>

      <!-- 特色服务 Features Section -->
      <section id="features" class="section features-section" aria-labelledby="features-title">
        <div class="container">
          <header class="section-header">
            <h2 id="features-title" class="section-title">我们提供</h2>
            <p class="section-subtitle">专业服务，助力你的游戏体验</p>
          </header>
          
          <div class="features-grid">
            <article class="feature-card card">
              <div class="feature-icon" aria-hidden="true">🔧</div>
              <h3 class="feature-title">技术支持</h3>
              <p class="feature-desc">服务器运维、账号管理、皮肤站指引，技术组24小时响应及时。</p>
            </article>
            
            <article class="feature-card card">
              <div class="feature-icon" aria-hidden="true">🌐</div>
              <h3 class="feature-title">全球联机</h3>
              <p class="feature-desc">跨校联机，支持多人共同创作大型地图，连接全国各地Minecraft爱好者。</p>
            </article>
            
            <article class="feature-card card">
              <div class="feature-icon" aria-hidden="true">🎨</div>
              <h3 class="feature-title">创意工坊</h3>
              <p class="feature-desc">定期主题创作比赛，鼓励学生发挥想象力与美术设计，展示才华。</p>
            </article>
            
            <article class="feature-card card">
              <div class="feature-icon" aria-hidden="true">📊</div>
              <h3 class="feature-title">技能成长</h3>
              <p class="feature-desc">通过Minecraft学习计算机基础、电路原理、团队协作与项目管理技能。</p>
            </article>
          </div>
          
          <!-- 展示图片 Showcase Gallery -->
          <div class="features-showcase">
            <figure class="showcase-item">
              <div class="showcase-img" role="img" aria-label="服务器架构示意图">
                <span>服务器架构</span>
              </div>
              <figcaption class="showcase-caption">专业服务器架构，保障稳定运行</figcaption>
            </figure>
            <figure class="showcase-item">
              <div class="showcase-img" role="img" aria-label="皮肤站界面示意图">
                <span>皮肤站系统</span>
              </div>
              <figcaption class="showcase-caption">社团自研皮肤站，支持多角色设置</figcaption>
            </figure>
            <figure class="showcase-item">
              <div class="showcase-img" role="img" aria-label="社区建筑项目">
                <span>建筑作品</span>
              </div>
              <figcaption class="showcase-caption">成员共同创作的校园标志性建筑</figcaption>
            </figure>
          </div>
        </div>
      </section>

      <!-- 联系方式 Contact Section -->
      <section id="contact" class="section contact-section" aria-labelledby="contact-title">
        <div class="container">
          <header class="section-header">
            <h2 id="contact-title" class="section-title">技术支持与咨询</h2>
            <p class="section-subtitle">有任何问题，我们随时为您解答</p>
          </header>
          
          <div class="contact-grid">
            <article class="contact-card card">
              <div class="contact-icon" aria-hidden="true">📧</div>
              <h3 class="contact-title">电子邮箱</h3>
              <p class="contact-value mono">
                <a href="mailto:<?= htmlspecialchars(SITE_EMAIL) ?>"><?= htmlspecialchars(SITE_EMAIL) ?></a>
              </p>
              <p class="contact-desc">工作日24小时内回复</p>
            </article>
            
            <article class="contact-card card">
              <div class="contact-icon" aria-hidden="true">📺</div>
              <h3 class="contact-title">B站官号</h3>
              <p class="contact-value mono">
                <a href="https://space.bilibili.com/3546555372013692" target="_blank" rel="noopener noreferrer">温州商学院Minecraft社</a>
              </p>
              <p class="contact-desc">关注我们获取最新动态</p>
            </article>
            
            <article class="contact-card card">
              <div class="contact-icon" aria-hidden="true">📱</div>
              <h3 class="contact-title">多平台</h3>
              <p class="contact-value mono">抖音 / 小红书 / 微信公众号 / B站</p>
              <p class="contact-desc">温商院Minecraft社</p>
            </article>
          </div>
          
          <!-- 皮肤站推广卡片 Skin Station Promotion -->
          <article class="skin-server-card card">
            <div class="skin-server-content">
              <div class="skin-server-icon" aria-hidden="true">👤</div>
              <div class="skin-server-text">
                <h3>社团皮肤站</h3>
                <p>提供 Minecraft 角色皮肤的上传、托管与分享服务。配合 CustomSkinLoader 等换肤 Mod，你可以为游戏角色设置独特皮肤与披风。</p>
                <a href="<?= htmlspecialchars(SKIN_SITE_URL) ?>" class="btn tertiary" target="_blank" rel="noopener noreferrer">访问皮肤站</a>
              </div>
              <div class="skin-server-stats" aria-label="皮肤站统计">
                <div class="stat">
                  <div class="stat-number" id="skin-stat-users">100+</div>
                  <div class="stat-label">用户</div>
                </div>
                <div class="stat">
                  <div class="stat-number" id="skin-stat-players">--</div>
                  <div class="stat-label">角色</div>
                </div>
                <div class="stat">
                  <div class="stat-number" id="skin-stat-skins">15+</div>
                  <div class="stat-label">皮肤</div>
                </div>
                <div class="stat">
                  <div class="stat-number">100%</div>
                  <div class="stat-label">免费</div>
                </div>
              </div>
            </div>
            
            <!-- 最近活跃玩家头像 -->
            <div class="recent-players-section">
              <h4 class="recent-players-title">🎮 最近活跃玩家</h4>
              <div id="recent-player-avatars" class="player-avatars-grid">
                <div class="avatars-loading">加载中...</div>
              </div>
            </div>
          </article>
          
          <!-- 社区承诺 Community Promise -->
          <aside class="community-promise">
            <blockquote>
              <p>我们承诺永不收取任何费用。温州商学院皮肤站提供 Minecraft 角色皮肤的上传以及托管服务，配合 CustomSkinLoader 等换肤 Mod，你可以为你的游戏角色设置皮肤与披风，并让其他玩家在游戏中看到。</p>
            </blockquote>
          </aside>
        </div>
      </section>
    </main>

    <!-- 页脚 Footer -->
    <footer class="footer" role="contentinfo">
      <div class="container">
        <div class="footer-grid">
          <div class="footer-col">
            <div class="footer-logo"><?= htmlspecialchars(SITE_SHORT_NAME) ?></div>
            <p class="footer-desc">无限创造 · 联机共筑</p>
            <p class="footer-copyright">© <?= date('Y') ?> <?= htmlspecialchars(SITE_NAME) ?></p>
          </div>
          
          <nav class="footer-col" aria-label="快速链接">
            <h4 class="footer-title">快速链接</h4>
            <ul class="footer-links">
              <li><a href="#servers">服务器状态</a></li>
              <li><a href="#about">关于我们</a></li>
              <li><a href="#features">特色服务</a></li>
              <li><a href="#contact">支持</a></li>
              <li><a href="<?= htmlspecialchars(SKIN_SITE_URL) ?>" target="_blank" rel="noopener noreferrer">皮肤站</a></li>
            </ul>
          </nav>
          
          <div class="footer-col">
            <h4 class="footer-title">联系方式</h4>
            <address class="footer-contacts">
              <p>📧 <a href="mailto:<?= htmlspecialchars(SITE_EMAIL) ?>"><?= htmlspecialchars(SITE_EMAIL) ?></a></p>
              <p>📺 <a href="https://space.bilibili.com/3546555372013692" target="_blank" rel="noopener noreferrer">B站：温州商学院Minecraft社</a></p>
            </address>
          </div>
          
          <div class="footer-col">
            <h4 class="footer-title">关注我们</h4>
            <div class="social-links">
              <a href="https://space.bilibili.com/3546555372013692" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="Bilibili">🅱️</a>
              <a href="#" class="social-link" aria-label="微信公众号">💬</a>
              <a href="#" class="social-link" aria-label="抖音">📱</a>
              <a href="#" class="social-link" aria-label="小红书">📕</a>
            </div>
          </div>
        </div>
        
        <div class="footer-bottom">
          <p>我们期待与每一位成员一起，共建活跃、创新、团结的 Minecraft 社区。</p>
          <p>Copyright © <?= date('Y') ?> <?= htmlspecialchars(SITE_NAME) ?>. All rights reserved. <a href="https://beian.miit.gov.cn/" target="_blank" rel="noopener noreferrer">浙ICP备2024074800号-1</a></p>
        </div>
      </div>
    </footer>
  </div>

  <!-- JavaScript文件 -->
  <script src="assets/js/three.min.js" defer></script>
  <script src="assets/js/gsap.min.js" defer></script>
  <script src="assets/js/ScrollTrigger.min.js" defer></script>
  <script src="assets/js/OrbitControls.min.js" defer></script>
  <script src="assets/js/scripts.js" defer></script>
  <script src="assets/js/server-status.js" defer></script>
</body>
</html>
