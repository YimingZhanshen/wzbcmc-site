/**
 * 温州商学院Minecraft社团官网 - 服务器状态监测
 * Server Status Monitor
 */

(function() {
    'use strict';

    // 配置
    const CONFIG = {
        apiEndpoint: 'api/server-status.php',
        skinApiEndpoint: 'api/skin-stats.php',
        refreshInterval: 60000, // 60秒自动刷新
        animationDuration: 300
    };

    // DOM元素
    let statusGrid = null;
    let refreshBtn = null;
    let lastUpdateSpan = null;
    let autoRefreshTimer = null;

    /**
     * 初始化
     */
    function init() {
        statusGrid = document.getElementById('server-status-grid');
        refreshBtn = document.getElementById('refresh-status');
        lastUpdateSpan = document.getElementById('last-update');

        if (statusGrid) {
            loadServerStatus();
            
            // 绑定刷新按钮
            if (refreshBtn) {
                refreshBtn.addEventListener('click', handleRefresh);
            }

            // 自动刷新
            autoRefreshTimer = setInterval(loadServerStatus, CONFIG.refreshInterval);
        }

        // 加载皮肤站统计
        loadSkinStats();
    }

    /**
     * 加载服务器状态
     */
    async function loadServerStatus() {
        try {
            const response = await fetch(CONFIG.apiEndpoint);
            const data = await response.json();

            if (data.success && data.servers) {
                renderServerCards(data.servers);
                updateLastRefreshTime(data.cached);
            } else {
                showError('获取服务器状态失败');
            }
        } catch (error) {
            console.error('Server status fetch error:', error);
            showError('无法连接到服务器状态API');
        }
    }

    /**
     * 加载皮肤站统计
     */
    async function loadSkinStats() {
        try {
            const response = await fetch(CONFIG.skinApiEndpoint);
            const data = await response.json();

            if (data.success && data.stats) {
                updateSkinStats(data.stats);
            }
        } catch (error) {
            console.error('Skin stats fetch error:', error);
        }
    }

    /**
     * 更新皮肤站统计显示
     */
    function updateSkinStats(stats) {
        const usersEl = document.getElementById('skin-stat-users');
        const skinsEl = document.getElementById('skin-stat-skins');
        const heroUsersEl = document.getElementById('stat-skin-users');
        const playersEl = document.getElementById('skin-stat-players');
        const avatarsContainer = document.getElementById('recent-player-avatars');

        if (usersEl && stats.users) {
            animateNumber(usersEl, stats.users);
        }
        if (skinsEl && stats.skins) {
            animateNumber(skinsEl, stats.skins);
        }
        if (heroUsersEl && stats.users) {
            animateNumber(heroUsersEl, stats.users);
        }
        if (playersEl && stats.players) {
            animateNumber(playersEl, stats.players);
        }

        // 显示最近活跃玩家头像
        if (avatarsContainer && stats.recent_players && stats.recent_players.length > 0) {
            renderRecentPlayerAvatars(avatarsContainer, stats.recent_players);
        }
    }

    /**
     * 渲染最近活跃玩家头像
     */
    function renderRecentPlayerAvatars(container, players) {
        const html = players.map(player => `
            <div class="player-avatar-item" title="${escapeHtml(player.name)}">
                <img src="${escapeHtml(player.avatar_url)}" 
                     alt="${escapeHtml(player.name)}" 
                     loading="lazy"
                     onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 64 64%22><rect fill=%22%235a9cf5%22 width=%2264%22 height=%2264%22/><text x=%2232%22 y=%2240%22 text-anchor=%22middle%22 fill=%22white%22 font-size=%2224%22>?</text></svg>'">
                <span class="player-name">${escapeHtml(player.name)}</span>
            </div>
        `).join('');
        
        container.innerHTML = html;
        container.classList.add('loaded');
    }

    /**
     * 数字动画
     */
    function animateNumber(element, target) {
        const duration = 1000;
        const start = parseInt(element.textContent) || 0;
        const startTime = performance.now();

        function update(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            
            // easeOutQuart
            const eased = 1 - Math.pow(1 - progress, 4);
            const current = Math.floor(start + (target - start) * eased);
            
            element.textContent = current + '+';

            if (progress < 1) {
                requestAnimationFrame(update);
            }
        }

        requestAnimationFrame(update);
    }

    /**
     * 渲染服务器状态卡片
     */
    function renderServerCards(servers) {
        if (!statusGrid) return;

        const html = servers.map(server => createServerCard(server)).join('');
        statusGrid.innerHTML = html;

        // 添加入场动画
        const cards = statusGrid.querySelectorAll('.server-card');
        cards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
        });
    }

    /**
     * 创建单个服务器卡片HTML
     */
    function createServerCard(server) {
        const statusClass = server.online ? 'online' : 'offline';
        const statusText = server.online ? '在线' : '离线';
        const statusIcon = server.online ? '🟢' : '🔴';
        
        // 玩家进度条
        const playerPercent = server.online && server.players.max > 0 
            ? Math.round((server.players.online / server.players.max) * 100) 
            : 0;

        // 服务器图标
        const faviconHtml = server.favicon 
            ? `<img src="${escapeHtml(server.favicon)}" alt="服务器图标" class="server-favicon">`
            : `<span class="server-default-icon">${escapeHtml(server.icon)}</span>`;

        // 玩家列表
        let playerListHtml = '';
        if (server.online && server.players.list && server.players.list.length > 0) {
            const playerNames = server.players.list.map(p => escapeHtml(p.name)).join(', ');
            playerListHtml = `
                <div class="server-players-list">
                    <span class="players-label">在线玩家：</span>
                    <span class="players-names">${playerNames}</span>
                </div>
            `;
        }

        return `
            <article class="server-card card ${statusClass}" data-server="${escapeHtml(server.host)}">
                <div class="server-card-header">
                    <div class="server-icon-wrap">
                        ${faviconHtml}
                    </div>
                    <div class="server-info">
                        <h3 class="server-name">${escapeHtml(server.name)}</h3>
                        <p class="server-address">${escapeHtml(server.host)}:${server.port}</p>
                    </div>
                    <div class="server-status-badge ${statusClass}">
                        <span class="status-icon">${statusIcon}</span>
                        <span class="status-text">${statusText}</span>
                    </div>
                </div>
                
                ${server.online ? `
                    <div class="server-card-body">
                        ${server.motd ? `<p class="server-motd">${escapeHtml(server.motd)}</p>` : ''}
                        
                        <div class="server-details">
                            <div class="server-detail">
                                <span class="detail-label">版本</span>
                                <span class="detail-value">${escapeHtml(server.version) || '未知'}</span>
                            </div>
                            <div class="server-detail">
                                <span class="detail-label">延迟</span>
                                <span class="detail-value">${server.ping !== null ? server.ping + 'ms' : '-'}</span>
                            </div>
                        </div>

                        <div class="server-players">
                            <div class="players-header">
                                <span class="players-count">
                                    <span class="player-icon">👥</span>
                                    ${server.players.online} / ${server.players.max}
                                </span>
                                <span class="players-percent">${playerPercent}%</span>
                            </div>
                            <div class="players-bar">
                                <div class="players-bar-fill" style="width: ${playerPercent}%"></div>
                            </div>
                        </div>

                        ${playerListHtml}
                    </div>
                ` : `
                    <div class="server-card-body offline-body">
                        <p class="offline-message">
                            ${server.error ? escapeHtml(server.error) : '服务器当前不可用'}
                        </p>
                        <p class="offline-hint">请稍后重试或联系技术支持</p>
                    </div>
                `}

                <div class="server-card-footer">
                    <span class="server-type">${server.type === 'bedrock' ? '基岩版' : 'Java版'}</span>
                    ${server.description ? `<span class="server-desc">${escapeHtml(server.description)}</span>` : ''}
                </div>
            </article>
        `;
    }

    /**
     * 更新最后刷新时间
     */
    function updateLastRefreshTime(cached) {
        if (!lastUpdateSpan) return;
        
        const now = new Date();
        const timeStr = now.toLocaleTimeString('zh-CN', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
        
        lastUpdateSpan.textContent = `最后更新: ${timeStr}${cached ? ' (缓存)' : ''}`;
    }

    /**
     * 处理刷新按钮点击
     */
    function handleRefresh(e) {
        e.preventDefault();
        
        if (refreshBtn) {
            refreshBtn.disabled = true;
            refreshBtn.classList.add('loading');
        }

        loadServerStatus().finally(() => {
            if (refreshBtn) {
                refreshBtn.disabled = false;
                refreshBtn.classList.remove('loading');
            }
        });
    }

    /**
     * 显示错误信息
     */
    function showError(message) {
        if (!statusGrid) return;
        
        statusGrid.innerHTML = `
            <div class="server-error">
                <span class="error-icon">⚠️</span>
                <p class="error-message">${escapeHtml(message)}</p>
                <button class="btn tertiary" onclick="location.reload()">重新加载</button>
            </div>
        `;
    }

    /**
     * HTML转义
     */
    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = String(text);
        return div.innerHTML;
    }

    // 页面加载完成后初始化
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    // 页面可见性变化时处理自动刷新
    document.addEventListener('visibilitychange', function() {
        if (document.hidden) {
            // 页面隐藏时停止自动刷新
            if (autoRefreshTimer) {
                clearInterval(autoRefreshTimer);
                autoRefreshTimer = null;
            }
        } else {
            // 页面显示时重新开始自动刷新
            loadServerStatus();
            autoRefreshTimer = setInterval(loadServerStatus, CONFIG.refreshInterval);
        }
    });
})();
