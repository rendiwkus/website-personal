// Navigasi mobile, tombol salin email, garis progres baca, reveal saat scroll.
// Tanpa dependensi. Reveal dimatikan bila prefers-reduced-motion aktif.
(() => {
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const toggle = document.querySelector('[data-nav-toggle]');
    const nav = document.getElementById('site-nav');

    if (toggle && nav) {
        toggle.addEventListener('click', () => {
            const open = nav.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', String(open));
        });
    }

    document.querySelectorAll('[data-copy]').forEach((button) => {
        button.addEventListener('click', async () => {
            const value = button.getAttribute('data-copy');
            const original = button.textContent;

            try {
                await navigator.clipboard.writeText(value);
                button.textContent = 'Tersalin';
                button.dataset.copied = 'true';
            } catch {
                button.textContent = 'Gagal menyalin';
            }

            setTimeout(() => {
                button.textContent = original;
                button.dataset.copied = 'false';
            }, 2000);
        });
    });

    /* ---------- garis progres baca ---------- */
    const bar = document.querySelector('[data-progress]');

    if (bar) {
        const paint = () => {
            const max = document.documentElement.scrollHeight - window.innerHeight;
            const ratio = max > 0 ? Math.min(window.scrollY / max, 1) : 0;
            bar.style.transform = 'scaleX(' + ratio.toFixed(4) + ')';
        };

        window.addEventListener('scroll', paint, { passive: true });
        window.addEventListener('resize', paint, { passive: true });
        paint();
    }

    /* ---------- reveal saat scroll ---------- */
    if (reduced || !('IntersectionObserver' in window)) return;

    const targets = document.querySelectorAll('[data-reveal]');

    if (!targets.length) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
        });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

    targets.forEach((target) => observer.observe(target));
})();
