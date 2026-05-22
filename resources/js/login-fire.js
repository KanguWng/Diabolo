export function initLoginFire() {
    const canvas = document.getElementById('fire-bg-canvas');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let width = 0;
    let height = 0;
    let particles = [];
    let animationId = null;

    const isMobile = () => window.innerWidth < 768;

    const palette = [
        [255, 214, 102], // dorado
        [255, 140, 0],   // naranja
        [230, 70, 40],   // rojo fuego
        [255, 90, 0],    // naranja fuerte
    ];

    function resizeCanvas() {
        const dpr = Math.min(window.devicePixelRatio || 1, 2);

        width = window.innerWidth;
        height = window.innerHeight;

        canvas.width = Math.floor(width * dpr);
        canvas.height = Math.floor(height * dpr);
        canvas.style.width = `${width}px`;
        canvas.style.height = `${height}px`;

        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

        createParticles();
    }

    function createParticles() {
        const count = prefersReducedMotion
            ? 20
            : isMobile()
                ? 45
                : 80;

        particles = Array.from({ length: count }, () => makeParticle(true));
    }

    function makeParticle(initial = false) {
        const baseZoneHeight = Math.max(120, height * 0.22);

        return {
            x: Math.random() * width,
            y: initial
                ? height - Math.random() * baseZoneHeight
                : height + Math.random() * 40,
            size: 28 + Math.random() * 56,
            speedY: 0.9 + Math.random() * 2.2,
            driftX: (Math.random() - 0.5) * 1.1,
            wobble: 0.8 + Math.random() * 2.2,
            wobbleSpeed: 0.01 + Math.random() * 0.025,
            wobbleOffset: Math.random() * Math.PI * 2,
            opacity: 0.18 + Math.random() * 0.28,
            life: 90 + Math.random() * 130,
            maxLife: 90 + Math.random() * 130,
            color: palette[Math.floor(Math.random() * palette.length)],
            stretch: 1.6 + Math.random() * 2.1,
            rotation: (Math.random() - 0.5) * 0.7,
        };
    }

    function resetParticle(index) {
        particles[index] = makeParticle(false);
    }

    function drawParticle(p, time) {
        const progress = p.life / p.maxLife;
        const alpha = p.opacity * progress;
        const currentSize = p.size * (0.7 + progress * 0.9);

        const x = p.x + Math.sin(time * p.wobbleSpeed + p.wobbleOffset) * p.wobble;
        const y = p.y;

        ctx.save();
        ctx.translate(x, y);
        ctx.rotate(p.rotation);

        const gradient = ctx.createLinearGradient(0, currentSize, 0, -currentSize * p.stretch);
        gradient.addColorStop(0, `rgba(${p.color[0]}, ${p.color[1]}, ${p.color[2]}, 0)`);
        gradient.addColorStop(0.30, `rgba(${p.color[0]}, ${p.color[1]}, ${p.color[2]}, ${alpha})`);
        gradient.addColorStop(0.70, `rgba(${p.color[0]}, ${p.color[1]}, ${p.color[2]}, ${alpha * 0.55})`);
        gradient.addColorStop(1, `rgba(${p.color[0]}, ${p.color[1]}, ${p.color[2]}, 0)`);

        ctx.fillStyle = gradient;

        ctx.beginPath();
        ctx.moveTo(0, -currentSize * p.stretch);
        ctx.bezierCurveTo(
            currentSize * 0.95, -currentSize * 0.45,
            currentSize * 0.75, currentSize * 0.65,
            0, currentSize
        );
        ctx.bezierCurveTo(
            -currentSize * 0.75, currentSize * 0.65,
            -currentSize * 0.95, -currentSize * 0.45,
            0, -currentSize * p.stretch
        );
        ctx.fill();

        ctx.restore();
    }

    function drawBaseGlow() {
        const glow = ctx.createLinearGradient(0, height, 0, height * 0.55);
        glow.addColorStop(0, 'rgba(255, 90, 0, 0.38)');
        glow.addColorStop(0.30, 'rgba(230, 70, 40, 0.24)');
        glow.addColorStop(0.55, 'rgba(255, 140, 0, 0.16)');
        glow.addColorStop(0.75, 'rgba(255, 214, 102, 0.08)');
        glow.addColorStop(1, 'rgba(255, 214, 102, 0)');

        ctx.fillStyle = glow;
        ctx.fillRect(0, height * 0.58, width, height * 0.42);
    }

    function animate(time = 0) {
        ctx.clearRect(0, 0, width, height);

        drawBaseGlow();

        for (let i = 0; i < particles.length; i++) {
            const p = particles[i];

            p.y -= p.speedY;
            p.x += p.driftX;
            p.life -= 1;

            drawParticle(p, time * 0.05);

            if (p.life <= 0 || p.y < -100) {
                resetParticle(i);
            }
        }

        if (!prefersReducedMotion) {
            animationId = requestAnimationFrame(animate);
        }
    }

    resizeCanvas();
    window.addEventListener('resize', resizeCanvas);

    if (prefersReducedMotion) {
        animate(0);
    } else {
        animationId = requestAnimationFrame(animate);
    }

    document.addEventListener('visibilitychange', () => {
        if (document.hidden && animationId) {
            cancelAnimationFrame(animationId);
            animationId = null;
        } else if (!document.hidden && !prefersReducedMotion && !animationId) {
            animationId = requestAnimationFrame(animate);
        }
    });
}