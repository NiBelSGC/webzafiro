// Animated gym-themed canvas background for the hero banner.
// Draws floating particles, connecting lines and rotating dumbbells.
document.addEventListener('DOMContentLoaded', function () {
    var canvas = document.getElementById('heroCanvas');

    if (!canvas) {
        return;
    }

    var ctx = canvas.getContext('2d');
    var particles = [];
    var dumbbells = [];
    var width = 0;
    var height = 0;
    var dpr = window.devicePixelRatio || 1;

    function resize() {
        width = canvas.clientWidth;
        height = canvas.clientHeight;
        canvas.width = width * dpr;
        canvas.height = height * dpr;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }

    function random(min, max) {
        return Math.random() * (max - min) + min;
    }

    function createParticles() {
        particles = [];
        var count = Math.min(90, Math.floor((width * height) / 16000));

        for (var i = 0; i < count; i++) {
            particles.push({
                x: random(0, width),
                y: random(0, height),
                r: random(0.6, 2.2),
                vx: random(-0.25, 0.25),
                vy: random(-0.25, 0.25),
                alpha: random(0.2, 0.7)
            });
        }
    }

    function createDumbbells() {
        dumbbells = [];
        var count = 7;

        for (var i = 0; i < count; i++) {
            dumbbells.push({
                x: random(0, width),
                y: random(0, height),
                size: random(26, 52),
                angle: random(0, Math.PI * 2),
                va: random(-0.01, 0.01),
                vx: random(-0.35, 0.35),
                vy: random(-0.35, 0.35),
                alpha: random(0.12, 0.3)
            });
        }
    }

    function drawDumbbell(dumbbell) {
        ctx.save();
        ctx.translate(dumbbell.x, dumbbell.y);
        ctx.rotate(dumbbell.angle);
        ctx.globalAlpha = dumbbell.alpha;

        var size = dumbbell.size;

        ctx.fillStyle = '#60a5fa';
        ctx.fillRect(-size * 0.45, -size * 0.06, size * 0.9, size * 0.12);

        ctx.fillStyle = '#22d3ee';
        ctx.fillRect(-size * 0.5, -size * 0.22, size * 0.12, size * 0.44);
        ctx.fillRect(size * 0.38, -size * 0.22, size * 0.12, size * 0.44);

        ctx.fillStyle = '#3b82f6';
        ctx.fillRect(-size * 0.4, -size * 0.14, size * 0.06, size * 0.28);
        ctx.fillRect(size * 0.34, -size * 0.14, size * 0.06, size * 0.28);

        ctx.restore();
    }

    function update() {
        for (var i = 0; i < particles.length; i++) {
            var particle = particles[i];
            particle.x += particle.vx;
            particle.y += particle.vy;

            if (particle.x < 0) particle.x = width;
            if (particle.x > width) particle.x = 0;
            if (particle.y < 0) particle.y = height;
            if (particle.y > height) particle.y = 0;
        }

        for (var j = 0; j < dumbbells.length; j++) {
            var dumbbell = dumbbells[j];
            dumbbell.x += dumbbell.vx;
            dumbbell.y += dumbbell.vy;
            dumbbell.angle += dumbbell.va;

            if (dumbbell.x < -60) dumbbell.x = width + 60;
            if (dumbbell.x > width + 60) dumbbell.x = -60;
            if (dumbbell.y < -60) dumbbell.y = height + 60;
            if (dumbbell.y > height + 60) dumbbell.y = -60;
        }
    }

    function draw() {
        ctx.clearRect(0, 0, width, height);

        for (var i = 0; i < particles.length; i++) {
            var particle = particles[i];
            ctx.beginPath();
            ctx.arc(particle.x, particle.y, particle.r, 0, Math.PI * 2);
            ctx.fillStyle = 'rgba(96, 165, 250, ' + particle.alpha + ')';
            ctx.fill();
        }

        for (var j = 0; j < dumbbells.length; j++) {
            drawDumbbell(dumbbells[j]);
        }

        ctx.strokeStyle = 'rgba(34, 211, 238, 0.06)';
        ctx.lineWidth = 1;

        for (var a = 0; a < particles.length; a++) {
            for (var b = a + 1; b < particles.length; b++) {
                var dx = particles[a].x - particles[b].x;
                var dy = particles[a].y - particles[b].y;
                var distance = Math.sqrt(dx * dx + dy * dy);

                if (distance < 110) {
                    ctx.globalAlpha = (1 - distance / 110) * 0.25;
                    ctx.beginPath();
                    ctx.moveTo(particles[a].x, particles[a].y);
                    ctx.lineTo(particles[b].x, particles[b].y);
                    ctx.stroke();
                }
            }
        }

        ctx.globalAlpha = 1;
    }

    function loop() {
        update();
        draw();
        requestAnimationFrame(loop);
    }

    resize();
    createParticles();
    createDumbbells();
    loop();

    window.addEventListener('resize', function () {
        resize();
        createParticles();
        createDumbbells();
    });
});