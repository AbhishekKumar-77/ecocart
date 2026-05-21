/**
 * EcoCart 3D Effects Engine
 * Interactive tilt, floating particles, scroll animations, and glow effects
 */

(function () {
    'use strict';

    // ─── 1. MOUSE-FOLLOW TILT EFFECT ────────────────────────────────
    function initTiltCards() {
        const cards = document.querySelectorAll('.tilt-card');
        cards.forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                const rotateX = ((y - centerY) / centerY) * -10;
                const rotateY = ((x - centerX) / centerX) * 10;

                card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.03, 1.03, 1.03)`;

                // Shine effect
                const shine = card.querySelector('.tilt-shine');
                if (shine) {
                    const angle = Math.atan2(y - centerY, x - centerX) * (180 / Math.PI);
                    shine.style.background = `linear-gradient(${angle + 180}deg, rgba(255,255,255,0.15) 0%, transparent 60%)`;
                    shine.style.opacity = '1';
                }
            });

            card.addEventListener('mouseleave', () => {
                card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) scale3d(1, 1, 1)';
                card.style.transition = 'transform 0.6s cubic-bezier(0.03, 0.98, 0.52, 0.99)';
                const shine = card.querySelector('.tilt-shine');
                if (shine) {
                    shine.style.opacity = '0';
                }
            });

            card.addEventListener('mouseenter', () => {
                card.style.transition = 'transform 0.15s ease-out';
            });
        });
    }

    // ─── 2. FLOATING PARTICLE SYSTEM ────────────────────────────────
    function initParticles() {
        const canvas = document.getElementById('particle-canvas');
        if (!canvas) return;

        const ctx = canvas.getContext('2d');
        let particles = [];
        const PARTICLE_COUNT = 35;
        const colors = ['#10b981', '#34d399', '#065f46', '#6ee7b7', '#a7f3d0'];

        function resize() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }
        resize();
        window.addEventListener('resize', resize);

        class Particle {
            constructor() {
                this.reset();
                this.y = Math.random() * canvas.height;
            }
            reset() {
                this.x = Math.random() * canvas.width;
                this.y = canvas.height + 10;
                this.size = Math.random() * 4 + 1.5;
                this.speedY = Math.random() * 0.6 + 0.15;
                this.speedX = (Math.random() - 0.5) * 0.3;
                this.opacity = Math.random() * 0.3 + 0.05;
                this.color = colors[Math.floor(Math.random() * colors.length)];
                this.wobble = Math.random() * Math.PI * 2;
                this.wobbleSpeed = Math.random() * 0.02 + 0.005;
                this.isLeaf = Math.random() > 0.6;
            }
            update() {
                this.y -= this.speedY;
                this.wobble += this.wobbleSpeed;
                this.x += this.speedX + Math.sin(this.wobble) * 0.3;
                if (this.y < -20 || this.x < -20 || this.x > canvas.width + 20) {
                    this.reset();
                }
            }
            draw() {
                ctx.save();
                ctx.globalAlpha = this.opacity;
                ctx.fillStyle = this.color;
                if (this.isLeaf) {
                    ctx.translate(this.x, this.y);
                    ctx.rotate(this.wobble);
                    ctx.beginPath();
                    ctx.moveTo(0, -this.size * 2);
                    ctx.bezierCurveTo(this.size * 1.5, -this.size, this.size * 1.5, this.size, 0, this.size * 2);
                    ctx.bezierCurveTo(-this.size * 1.5, this.size, -this.size * 1.5, -this.size, 0, -this.size * 2);
                    ctx.fill();
                } else {
                    ctx.beginPath();
                    ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                    ctx.fill();
                }
                ctx.restore();
            }
        }

        for (let i = 0; i < PARTICLE_COUNT; i++) {
            particles.push(new Particle());
        }

        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            particles.forEach(p => {
                p.update();
                p.draw();
            });
            requestAnimationFrame(animate);
        }
        animate();
    }

    // ─── 3. SCROLL-TRIGGERED 3D ANIMATIONS ──────────────────────────
    function initScrollAnimations() {
        const elements = document.querySelectorAll('.scroll-3d');
        if (!elements.length) return;

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -40px 0px'
        });

        elements.forEach(el => observer.observe(el));
    }

    // ─── 4. PARALLAX DEPTH LAYERS ───────────────────────────────────
    function initParallax() {
        const layers = document.querySelectorAll('[data-depth]');
        if (!layers.length) return;

        window.addEventListener('scroll', () => {
            const scrollY = window.pageYOffset;
            layers.forEach(layer => {
                const depth = parseFloat(layer.dataset.depth) || 0.1;
                const movement = scrollY * depth;
                layer.style.transform = `translateY(${movement}px)`;
            });
        }, { passive: true });
    }

    // ─── 5. COUNTER ANIMATION ───────────────────────────────────────
    function initCounters() {
        const counters = document.querySelectorAll('.counter-animate');
        if (!counters.length) return;

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const el = entry.target;
                    const target = parseInt(el.dataset.target, 10) || 0;
                    const duration = 2000;
                    const startTime = performance.now();
                    const startValue = 0;

                    function update(currentTime) {
                        const elapsed = currentTime - startTime;
                        const progress = Math.min(elapsed / duration, 1);
                        // Ease out cubic
                        const eased = 1 - Math.pow(1 - progress, 3);
                        const current = Math.floor(startValue + (target - startValue) * eased);
                        el.textContent = current.toLocaleString();
                        if (progress < 1) {
                            requestAnimationFrame(update);
                        }
                    }
                    requestAnimationFrame(update);
                    observer.unobserve(el);
                }
            });
        }, { threshold: 0.5 });

        counters.forEach(c => observer.observe(c));
    }

    // ─── 6. MOUSE GLOW EFFECT ───────────────────────────────────────
    function initGlowTracking() {
        const elements = document.querySelectorAll('.glow-track');
        elements.forEach(el => {
            el.addEventListener('mousemove', (e) => {
                const rect = el.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                el.style.setProperty('--glow-x', `${x}px`);
                el.style.setProperty('--glow-y', `${y}px`);
            });
        });
    }

    // ─── 7. NAVBAR 3D SCROLL EFFECT ─────────────────────────────────
    function initNavbarEffect() {
        const navbar = document.querySelector('.navbar');
        if (!navbar) return;

        let lastScroll = 0;
        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset;
            if (currentScroll > 50) {
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.remove('navbar-scrolled');
            }
            lastScroll = currentScroll;
        }, { passive: true });
    }

    // ─── 8. RIPPLE EFFECT ON BUTTONS ────────────────────────────────
    function initRipple() {
        document.querySelectorAll('.btn-primary, .btn-3d').forEach(btn => {
            btn.addEventListener('click', function (e) {
                const rect = this.getBoundingClientRect();
                const ripple = document.createElement('span');
                ripple.className = 'btn-ripple';
                ripple.style.left = `${e.clientX - rect.left}px`;
                ripple.style.top = `${e.clientY - rect.top}px`;
                this.appendChild(ripple);
                setTimeout(() => ripple.remove(), 600);
            });
        });
    }

    // ─── INITIALIZE ALL ─────────────────────────────────────────────
    document.addEventListener('DOMContentLoaded', () => {
        initTiltCards();
        initParticles();
        initScrollAnimations();
        initParallax();
        initCounters();
        initGlowTracking();
        initNavbarEffect();
        initRipple();
    });

})();
