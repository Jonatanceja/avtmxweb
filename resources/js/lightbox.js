import { gsap } from 'gsap';

// Lightweight lightbox for image galleries. Triggers are any element with
// `[data-lightbox]` carrying `data-src` (full image) and `data-alt`.
// Items are grouped by their closest `[data-lightbox-group]` so multiple
// galleries on one page navigate independently.
export function initLightbox() {
    const triggers = Array.from(document.querySelectorAll('[data-lightbox]'));
    if (!triggers.length) return;

    const overlay = document.createElement('div');
    overlay.className = 'avtmx-lightbox';
    overlay.setAttribute('aria-hidden', 'true');
    overlay.setAttribute('role', 'dialog');
    overlay.setAttribute('aria-modal', 'true');
    overlay.setAttribute('aria-label', 'Galería de imágenes');
    overlay.innerHTML = `
        <button class="lb-close" type="button" aria-label="Cerrar">&times;</button>
        <button class="lb-prev" type="button" aria-label="Anterior">&#8249;</button>
        <figure class="lb-figure"><img class="lb-img" alt=""></figure>
        <button class="lb-next" type="button" aria-label="Siguiente">&#8250;</button>
        <div class="lb-counter"></div>
    `;
    document.body.appendChild(overlay);

    const imgEl = overlay.querySelector('.lb-img');
    const figure = overlay.querySelector('.lb-figure');
    const counter = overlay.querySelector('.lb-counter');
    const prevBtn = overlay.querySelector('.lb-prev');
    const nextBtn = overlay.querySelector('.lb-next');

    let group = [];
    let index = 0;
    let loadToken = 0;
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Feature-detect WebP once; fall back to the JPG source when unsupported.
    const supportsWebp = (() => {
        const c = document.createElement('canvas');
        return c.toDataURL && c.toDataURL('image/webp').indexOf('data:image/webp') === 0;
    })();
    const sourceFor = (t) => (!supportsWebp && t.dataset.srcJpg ? t.dataset.srcJpg : t.dataset.src);

    function show(i) {
        index = (i + group.length) % group.length;
        const t = group[index];

        // Update chrome immediately for responsiveness.
        const multi = group.length > 1;
        counter.textContent = multi ? `${index + 1} / ${group.length}` : '';
        prevBtn.style.display = nextBtn.style.display = multi ? '' : 'none';

        // Hide the figure right away so the previous image never flashes,
        // then swap + reveal only once the new image has decoded. The token
        // guards against out-of-order loads during fast navigation.
        const token = ++loadToken;
        gsap.set(figure, { opacity: 0 });

        const src = sourceFor(t);
        const reveal = () => {
            if (token !== loadToken) return;
            imgEl.src = src;
            imgEl.alt = t.dataset.alt || '';
            if (reduce) {
                gsap.set(figure, { opacity: 1, scale: 1 });
            } else {
                gsap.fromTo(figure, { opacity: 0, scale: 0.96 }, { opacity: 1, scale: 1, duration: 0.3, ease: 'power2.out' });
            }
        };

        const pre = new Image();
        pre.onload = pre.onerror = reveal;
        pre.src = src;
        if (pre.complete) {
            pre.onload = pre.onerror = null;
            reveal();
        }
    }

    function open(trigger) {
        const scope = trigger.closest('[data-lightbox-group]') || document;
        group = Array.from(scope.querySelectorAll('[data-lightbox]'));
        overlay.classList.add('is-open');
        overlay.setAttribute('aria-hidden', 'false');
        document.documentElement.style.overflow = 'hidden';
        gsap.to(overlay, { opacity: 1, duration: reduce ? 0 : 0.25, ease: 'power2.out' });
        show(group.indexOf(trigger));
    }

    function close() {
        gsap.to(overlay, {
            opacity: 0,
            duration: reduce ? 0 : 0.2,
            onComplete() {
                overlay.classList.remove('is-open');
                overlay.setAttribute('aria-hidden', 'true');
                document.documentElement.style.overflow = '';
                imgEl.src = '';
            },
        });
    }

    triggers.forEach((t) => t.addEventListener('click', () => open(t)));
    overlay.querySelector('.lb-close').addEventListener('click', close);
    nextBtn.addEventListener('click', () => show(index + 1));
    prevBtn.addEventListener('click', () => show(index - 1));
    overlay.addEventListener('click', (e) => {
        if (e.target === overlay || e.target === figure) close();
    });
    document.addEventListener('keydown', (e) => {
        if (!overlay.classList.contains('is-open')) return;
        if (e.key === 'Escape') close();
        else if (e.key === 'ArrowRight') show(index + 1);
        else if (e.key === 'ArrowLeft') show(index - 1);
    });
}
