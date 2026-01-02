// scripts.js - 高级 3D 背景 + UI 交互
document.addEventListener('DOMContentLoaded', () => {
    // 首先隐藏所有内容，显示加载器
    document.body.style.overflow = 'hidden';

    // 模拟加载延迟，确保动画效果
    setTimeout(initPage, 800);

    function initPage() {
        // 隐藏加载器
        const loader = document.getElementById('loader');
        loader.style.opacity = '0';
        loader.style.visibility = 'hidden';

        // 恢复页面滚动
        document.body.style.overflow = 'auto';

        /* -------------------------
       日/夜主题（本地存储）
       ------------------------- */
        const themeBtn = document.getElementById('theme-btn');
        const body = document.body;
        const savedTheme = localStorage.getItem('wzbc_mc_theme') || 'night'; // 默认夜间模式
        const prefersDarkScheme = window.matchMedia('(prefers-color-scheme: dark)');

        // 如果没有保存主题，使用系统偏好
        if (!localStorage.getItem('wzbc_mc_theme')) {
            setTheme(prefersDarkScheme.matches ? 'night' : 'day');
        } else {
            setTheme(savedTheme === 'day' ? 'day' : 'night');
        }

        function setTheme(mode) {
            if (mode === 'day') {
                body.classList.add('theme-day');
                themeBtn.textContent = '☀️';
                themeBtn.setAttribute('aria-label', '切换到夜间模式');
                localStorage.setItem('wzbc_mc_theme', 'day');
            } else {
                body.classList.remove('theme-day');
                themeBtn.textContent = '🌙';
                themeBtn.setAttribute('aria-label', '切换到日间模式');
                localStorage.setItem('wzbc_mc_theme', 'night');
            }

            // 更新3D背景
            if (window.updateThreeTheme) {
                window.updateThreeTheme(mode === 'day');
            }
        }

        themeBtn.addEventListener('click', () => {
            const newMode = body.classList.contains('theme-day') ? 'night' : 'day';
            setTheme(newMode);
        });

        // 监听系统主题变化
        prefersDarkScheme.addEventListener('change', e => {
            if (!localStorage.getItem('wzbc_mc_theme')) {
                setTheme(e.matches ? 'night' : 'day');
            }
        });

        /* -------------------------
       移动菜单切换
       ------------------------- */
        const menuBtn = document.getElementById('menu-btn');
        const nav = document.getElementById('nav');

        // 确保移动端菜单初始状态为关闭
        menuBtn.setAttribute('aria-expanded', 'false');
        nav.classList.remove('active');

menuBtn.addEventListener('click', () => {
  const expanded = menuBtn.getAttribute('aria-expanded') === 'true';
  menuBtn.setAttribute('aria-expanded', String(!expanded));
  nav.classList.toggle('active', !expanded);
  
  // 首次打开时才添加外部点击监听
  if (!expanded && !document.hasListener) {
    document.addEventListener('click', handleOutsideClick);
    document.hasListener = true;
  }
});

function handleOutsideClick(e) {
  if (!nav.contains(e.target) && !menuBtn.contains(e.target) && nav.classList.contains('active')) {
    menuBtn.setAttribute('aria-expanded', 'false');
    nav.classList.remove('active');
    document.removeEventListener('click', handleOutsideClick);
    document.hasListener = false;
  }
}

        /* -------------------------
       平滑滚动导航
       ------------------------- */
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();

                const targetId = this.getAttribute('href');
                if (targetId === '#') return;

                const targetElement = document.querySelector(targetId);

                if (targetElement) {
                    // 关闭移动菜单（如果打开）
                    if (nav.classList.contains('active')) {
                        menuBtn.setAttribute('aria-expanded', 'false');
                        nav.classList.remove('active');
                    }

                    // 计算滚动位置（考虑顶栏高度）
                    const headerHeight = document.querySelector('.topbar').offsetHeight;
                    const targetPosition = targetElement.getBoundingClientRect().top + window.pageYOffset - headerHeight;

                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });

        /* -------------------------
       GSAP：入口动画 & ScrollTrigger
       ------------------------- */
        if (window.gsap && window.ScrollTrigger) {
            gsap.registerPlugin(ScrollTrigger);

            // 全局配置
            ScrollTrigger.config({
                autoRefreshEvents: "DOMContentLoaded,load,resize,orientationchange"
            });

            // hero区域动画
            gsap.from('.hero-badge', {
                opacity: 0,
                y: 20,
                duration: 0.6
            });

            gsap.from('.hero-main', {
                opacity: 0,
                y: 30,
                duration: 0.8,
                delay: 0.2
            });

            gsap.from('.hero-sub', {
                opacity: 0,
                y: 20,
                duration: 0.7,
                delay: 0.3
            });

            gsap.from('.hero-desc', {
                opacity: 0,
                y: 20,
                duration: 0.7,
                delay: 0.4
            });

            gsap.from('.hero-ctas .btn', {
                opacity: 1,
                y: 20,
                stagger: 0.1,
                duration: 0.6,
                delay: 0.5
            });

            gsap.from('.hero-stats .stat-item', {
                opacity: 0,
                y: 30,
                stagger: 0.15,
                duration: 0.7,
                delay: 0.8
            });

            // 滚动动画
            const animateOnScroll = (elements, animationProps) => {
                elements.forEach((el, index) => {
                    gsap.fromTo(el,
                        {
                            opacity: 0, y: 30
                        },
                        {
                            opacity: 1,
                            y: 0,
                            duration: 0.8,
                            delay: index * 0.1,
                            scrollTrigger: {
                                trigger: el,
                                start: 'top 90%',
                                toggleActions: 'play none none none'
                            }
                        });
                });
            };

            // 卡片动画
            const cards = document.querySelectorAll('.card:not(.hero-stats)');

            animateOnScroll(cards, {});

            // 活动卡片动画
            const activities = document.querySelectorAll('.activity-card');

            animateOnScroll(activities, {});

            // 特色卡片动画
            const features = document.querySelectorAll('.feature-card');

            animateOnScroll(features, {});

            // 联系方式卡片动画
            const contacts = document.querySelectorAll('.contact-card');

            animateOnScroll(contacts, {});

            // 添加视差效果
            const parallaxElements = document.querySelectorAll('[data-parallax]');

            parallaxElements.forEach(el => {
                const speed = parseFloat(el.getAttribute('data-parallax')) || 0.1;

                gsap.to(el, {
                    scrollTrigger: {
                        trigger: document.body,
                        start: 'top top',
                        end: 'bottom bottom',
                        scrub: true
                    },
                    yPercent: -30 * speed
                });
            });

            // 添加标题动画
            const sectionTitles = document.querySelectorAll('.section-title');

            sectionTitles.forEach(title => {
                gsap.from(title, {
                    scrollTrigger: {
                        trigger: title,
                        start: 'top 90%',
                        toggleActions: 'play none none none'
                    },
                    opacity: 0,
                    y: 20,
                    duration: 0.6
                });
            });
        }

        /* -------------------------
       Three.js：3D背景
       ------------------------- */
        initThreeBackground();
        initLogoCube();

        /* -------------------------
       窗口大小调整
       ------------------------- */
        let resizeTimer;

        window.addEventListener('resize', () => {
            clearTimeout(resizeTimer);

            resizeTimer = setTimeout(() => {
                if (window.threeRenderer) {
                    const container = document.getElementById('three-wrap');
                    window.threeRenderer.setSize(container.clientWidth, container.clientHeight);
                    window.threeCamera.aspect = container.clientWidth / container.clientHeight;
                    window.threeCamera.updateProjectionMatrix();
                }

                // 重新计算3D logo
                if (window.logoScene) {
                    const logoContainer = document.querySelector('.logo-3d');
                    window.logoRenderer.setSize(logoContainer.clientWidth, logoContainer.clientHeight);
                    window.logoCamera.aspect = logoContainer.clientWidth / logoContainer.clientHeight;
                    window.logoCamera.updateProjectionMatrix();
                }
            }, 250);
        });

        /* -------------------------
       Three.js：3D背景初始化
       ------------------------- */
        function initThreeBackground() {
            const container = document.getElementById('three-wrap');
            if (!container) return;

            // 场景
            const scene = new THREE.Scene();

            // 相机
            const camera = new THREE.PerspectiveCamera(70, container.clientWidth / container.clientHeight, 0.1, 1000);
            camera.position.z = 30;

            // 渲染器
            const renderer = new THREE.WebGLRenderer({
                antialias: true,
                alpha: true,
                logarithmicDepthBuffer: true
            });
            renderer.setSize(container.clientWidth, container.clientHeight);
            renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
            container.appendChild(renderer.domElement);

            // 光源
            const ambientLight = new THREE.AmbientLight(0xffffff, 0.6);
            scene.add(ambientLight);

            const directionalLight = new THREE.DirectionalLight(0xffffff, 0.8);
            directionalLight.position.set(10, 20, 15);
            scene.add(directionalLight);

            // 立方体群
            const cubes = [];
            const cubeGeometry = new THREE.BoxGeometry(3, 3, 3);

            function createCube() {
                const textureLoader = new THREE.TextureLoader();
                const material = new THREE.MeshPhongMaterial({
                    map: textureLoader.load('wzbc/logo.png'),
                    //color: 0x4a90e2,
                    //transparent: true,
                    //opacity: 0.8,
                    shininess: 100
                });

                const cube = new THREE.Mesh(cubeGeometry, material);

                // 随机位置
                cube.position.x = (Math.random() - 0.5) * 100;
                cube.position.y = (Math.random() - 0.5) * 100;
                cube.position.z = (Math.random() - 0.5) * 100;

                // 随机旋转
                cube.rotation.x = Math.random() * Math.PI;
                cube.rotation.y = Math.random() * Math.PI;

                // 随机缩放
                const scale = 0.5 + Math.random() * 1.5;
                cube.scale.set(scale, scale, scale);

                // 速度
                cube.userData = {
                    rotationSpeed: {
                        x: (Math.random() - 0.5) * 0.01,
                        y: (Math.random() - 0.5) * 0.01
                    },
                    floatSpeed: (Math.random() - 0.5) * 0.005,
                    floatBase: cube.position.y
                };

                scene.add(cube);
                cubes.push(cube);
            }

            // 初始创建
            for (let i = 0; i < 40; i++) {
                createCube();
            }

            // 星点
            const starsGeometry = new THREE.BufferGeometry();

            const starsMaterial = new THREE.PointsMaterial({
                color: 0xffffff,
                size: 0.7,
                transparent: true,
                opacity: 0.8
            });

            const starsVertices = [];

            for (let i = 0; i < 2000; i++) {
                const x = (Math.random() - 0.5) * 2000;
                const y = (Math.random() - 0.5) * 2000;
                const z = (Math.random() - 0.5) * 2000;
                starsVertices.push(x, y, z);
            }

            starsGeometry.setAttribute('position', new THREE.Float32BufferAttribute(starsVertices, 3));
            const stars = new THREE.Points(starsGeometry, starsMaterial);
            scene.add(stars);

            // 鼠标互动
            let mouseX = 0, mouseY = 0;
            let targetX = 0, targetY = 0;

            document.addEventListener('mousemove', (e) => {
                mouseX = (e.clientX / window.innerWidth) * 2 - 1;
                mouseY = -(e.clientY / window.innerHeight) * 2 + 1;
            });

            // 视差效果
            document.addEventListener('scroll', () => {
                const scrollY = window.scrollY || window.pageYOffset;
                camera.position.z = 30 + scrollY * 0.01;
            });

            // 主渲染循环
            function animate() {
                requestAnimationFrame(animate);

                // 平滑鼠标移动
                targetX += (mouseX - targetX) * 0.05;
                targetY += (mouseY - targetY) * 0.05;

                // 相机控制
                camera.rotation.x = targetY * 0.1;
                camera.rotation.y = targetX * 0.1;

                // 立方体动画
                cubes.forEach(cube => {
                    cube.rotation.x += cube.userData.rotationSpeed.x;
                    cube.rotation.y += cube.userData.rotationSpeed.y;

                    // 上下浮动
                    cube.position.y = cube.userData.floatBase + Math.sin(Date.now() * 0.001 + cube.userData.floatSpeed) * 5;

                    // 淡入淡出边缘效果
                    //const distance = camera.position.distanceTo(cube.position);
                    //cube.material.opacity = Math.max(0.2, Math.min(0.8, 1 - distance / 100));
                });

                renderer.render(scene, camera);
            }

            // 主题更新函数
// 更新主题函数
window.updateThreeTheme = (isDayMode) => {
    scene.background = isDayMode ? 
        new THREE.Color(0xf5f9ff) : 
        new THREE.Color(0x0a0f1a);

    cubes.forEach(cube => {
        cube.material.color = isDayMode ? 
            new THREE.Color(0x5a9cf5) : 
            new THREE.Color(0x4a90e2);
        cube.material.opacity = isDayMode ? 0.7 : 0.8;
    });

    starsMaterial.color = isDayMode ? 
        new THREE.Color(0x8a9fcf) : 
        new THREE.Color(0xffffff);
    starsMaterial.opacity = isDayMode ? 0.6 : 0.8;
};

            // 初始主题
            const isDayMode = document.body.classList.contains('theme-day');
            window.updateThreeTheme(isDayMode);

            // 调整大小
            window.addEventListener('resize', () => {
                camera.aspect = container.clientWidth / container.clientHeight;
                camera.updateProjectionMatrix();
                renderer.setSize(container.clientWidth, container.clientHeight);
            });

            // 保存全局引用
            window.threeRenderer = renderer;
            window.threeScene = scene;
            window.threeCamera = camera;

            // 开始动画
            animate();
        }

        /* -------------------------
       Three.js：Logo 立方体
       ------------------------- */
function initLogoCube() {
    const container = document.querySelector('.logo-3d');
    if (!container) return;

    // 场景
    const scene = new THREE.Scene();
    scene.background = null;

    // 相机
    const camera = new THREE.PerspectiveCamera(45, container.clientWidth / container.clientHeight, 0.1, 1000);
    camera.position.z = 5;

    // 渲染器
    const renderer = new THREE.WebGLRenderer({
        antialias: true,
        alpha: true
    });
    renderer.setSize(container.clientWidth, container.clientHeight);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    container.appendChild(renderer.domElement);

    // 创建带纹理的立方体
    const geometry = new THREE.BoxGeometry(2, 2, 2);

    // 加载纹理
    const textureLoader = new THREE.TextureLoader();
    const logoTexture = textureLoader.load('wzbc/logo.png');

    // 创建材质数组 (六面)
    const materials = [
        new THREE.MeshPhongMaterial({ map: logoTexture }), // 右
        new THREE.MeshPhongMaterial({ map: logoTexture }), // 左
        new THREE.MeshPhongMaterial({ map: logoTexture }), // 上
        new THREE.MeshPhongMaterial({ map: logoTexture }), // 下
        new THREE.MeshPhongMaterial({ map: logoTexture }), // 前
        new THREE.MeshPhongMaterial({ map: logoTexture }) // 后
    ];

    const cube = new THREE.Mesh(geometry, materials);
    scene.add(cube);

    // 光源
    const ambientLight = new THREE.AmbientLight(0xffffff, 0.6);
    scene.add(ambientLight);

    const directionalLight = new THREE.DirectionalLight(0xffffff, 0.8);
    directionalLight.position.set(5, 5, 5);
    scene.add(directionalLight);

    // 旋转动画
    function animate() {
        requestAnimationFrame(animate);

        // 平滑旋转
        cube.rotation.x += 0.005;
        cube.rotation.y += 0.01;

        renderer.render(scene, camera);
    }

    // 保存全局引用
    window.logoScene = scene;
    window.logoRenderer = renderer;
    window.logoCamera = camera;

    // 开始动画
    animate();

    // 响应鼠标悬停
    container.addEventListener('mouseenter', () => {
        gsap.to(cube.rotation, {
            duration: 1,
            x: '+=0.5',
            y: '+=1',
            ease: 'power2.out'
        });
    });
}

        /* -------------------------
       滚动特效
       ------------------------- */
        if (window.gsap && window.ScrollTrigger) {
            // 视差效果
            const hero = document.querySelector('.hero');
            const heroContent = document.querySelector('.hero-content');

            if (hero && heroContent) {
                // 英雄内容视差
                gsap.to(heroContent, {
                    y: -50,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: hero,
                        start: 'top top',
                        end: 'bottom top',
                        scrub: true
                    }
                });
            }

            // 统计数字动画
const statNumbers = document.querySelectorAll('.stat-number');

statNumbers.forEach(number => {
  const finalValueText = number.textContent;
  const hasPlus = finalValueText.includes('+');
  const finalValue = parseInt(finalValueText);
  
  ScrollTrigger.create({
    trigger: number,
    start: 'top 85%',
    onEnter: () => {
      // 清除可能的之前动画
      number.textContent = '0' + (hasPlus ? '+' : '%');
      
      gsap.to(number, {
        innerText: finalValue,
        duration: 2,
        snap: { innerText: 1 },
        onUpdate: function() {
          number.textContent = Math.floor(this.targets()[0].innerText) + (hasPlus ? '+' : '%');
        },
        ease: "power2.out"
      });
    },
    once: true
  });
});
        }

        /* -------------------------
       皮肤站悬浮卡片特效
       ------------------------- */
        const skinServerCard = document.querySelector('.skin-server-card');

        if (skinServerCard) {
            skinServerCard.addEventListener('mousemove', (e) => {
                const rect = skinServerCard.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;

                // 计算倾斜角度
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                const rotateX = (y - centerY) / 20;
                const rotateY = (centerX - x) / 20;

                gsap.to(skinServerCard, {
                    duration: 0.5,
                    rotationX: rotateX,
                    rotationY: rotateY,
                    transformOrigin: 'center center',
                    ease: 'power1.out'
                });
            });

            skinServerCard.addEventListener('mouseleave', () => {
                gsap.to(skinServerCard, {
                    duration: 0.5,
                    rotationX: 0,
                    rotationY: 0,
                    ease: 'power2.out'
                });
            });
        }

        /* -------------------------
       页面性能优化
       ------------------------- */
        // 滚动节流
        let lastScrollTime = 0;

        const scrollHandler = () => {
            const now = Date.now();
            if (now - lastScrollTime < 100) return;

            lastScrollTime = now;

            // 滚动时降低动画帧率
            if (window.threeRenderer) {
                window.threeRenderer.setAnimationLoop(null);

                requestAnimationFrame(() => {
                    window.threeRenderer.setAnimationLoop(() => {});
                });
            }
        };

        window.addEventListener('scroll', scrollHandler, {
            passive: true
        });

        // 页面可见性API
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                // 页面不可见时，暂停渲染
                if (window.threeRenderer) {
                    window.threeRenderer.setAnimationLoop(null);
                }
            } else {
                // 页面重新可见
                if (window.threeRenderer) {
                    window.threeRenderer.setAnimationLoop(() => {});
                }
            }
        });
    }
});