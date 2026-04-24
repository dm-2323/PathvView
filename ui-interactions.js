document.addEventListener('DOMContentLoaded', () => {

    // ================================================================
    // 1. CUSTOM CURSOR — Dot + lagging ring
    // ================================================================
    const cursorDot  = document.createElement('div');
    const cursorRing = document.createElement('div');
    cursorDot.className  = 'cursor-dot';
    cursorRing.className = 'cursor-ring';
    document.body.append(cursorDot, cursorRing);

    let ringX = 0, ringY = 0, dotX = 0, dotY = 0;

    document.addEventListener('mousemove', e => {
        dotX = e.clientX; dotY = e.clientY;
        cursorDot.style.left  = dotX + 'px';
        cursorDot.style.top   = dotY + 'px';
    });

    // Ring lags behind the dot
    function animateRing() {
        ringX += (dotX - ringX) * 0.12;
        ringY += (dotY - ringY) * 0.12;
        cursorRing.style.left = ringX + 'px';
        cursorRing.style.top  = ringY + 'px';
        requestAnimationFrame(animateRing);
    }
    animateRing();

    // ================================================================
    // 2. MOUSE GLOW — Follows cursor with a large blur blob
    // ================================================================
    const mouseGlow = document.getElementById('mouseGlow');
    if (mouseGlow) {
        document.addEventListener('mousemove', e => {
            mouseGlow.style.left = e.clientX + 'px';
            mouseGlow.style.top  = e.clientY + 'px';
        });
    }

    // ================================================================
    // 3. NAVBAR — Scroll effect
    // ================================================================
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        navbar.classList.toggle('scrolled', window.scrollY > 50);
    });

    // ================================================================
    // 4. SCROLL REVEAL — IntersectionObserver
    // ================================================================
    const io = new IntersectionObserver((entries) => {
        entries.forEach(el => {
            if (el.isIntersecting) {
                el.target.classList.add('active');
                io.unobserve(el.target);
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -60px 0px' });

    document.querySelectorAll('.reveal, .reveal-group').forEach(el => io.observe(el));

    // ================================================================
    // 5. CARD TILT — 3D perspective tilt on hover
    // ================================================================
    document.querySelectorAll('.card').forEach(card => {
        card.addEventListener('mousemove', e => {
            const r   = card.getBoundingClientRect();
            const x   = ((e.clientX - r.left) / r.width  - 0.5) * 16;
            const y   = ((e.clientY - r.top)  / r.height - 0.5) * 16;
            card.style.transform = `perspective(900px) rotateY(${x}deg) rotateX(${-y}deg) translateZ(8px)`;
        });
        card.addEventListener('mouseleave', () => {
            card.style.transform = '';
        });
    });

    // ================================================================
    // 6. QUIZ LOGIC
    // ================================================================
    const quizForm = document.getElementById('quizForm');
    if (quizForm) {
        const questions   = document.querySelectorAll('.question-card');
        const progressBar = document.querySelector('.progress-bar');
        let currentIdx    = 0;

        function updateQuizUI() {
            questions.forEach((q, i) => q.classList.toggle('active', i === currentIdx));
            const pct = ((currentIdx + 1) / questions.length) * 100;
            if (progressBar) progressBar.style.width = pct + '%';
        }

        document.querySelectorAll('.next-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const cur      = questions[currentIdx];
                const selected = cur.querySelector('input[type="radio"]:checked');
                if (!selected) {
                    cur.querySelectorAll('.option-btn').forEach(o => {
                        o.style.animation = 'shake 0.4s ease';
                        o.addEventListener('animationend', () => o.style.animation = '', { once: true });
                    });
                    return;
                }
                if (currentIdx < questions.length - 1) { currentIdx++; updateQuizUI(); }
            });
        });

        document.querySelectorAll('.prev-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                if (currentIdx > 0) { currentIdx--; updateQuizUI(); }
            });
        });

        // Option selection
        document.querySelectorAll('.option-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const radio = this.querySelector('input[type="radio"]');
                if (radio) radio.checked = true;
                const parent = this.parentElement;
                parent.querySelectorAll('.option-btn').forEach(o => o.classList.remove('selected'));
                this.classList.add('selected');
            });
        });

        updateQuizUI();
    }
});
