import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

export function initAnimations() {
    // Respect users who prefer reduced motion — leave everything visible.
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        gsap.set('.reveal', { clearProps: 'all' });
        return;
    }

    // Hero entrance — staggered rise on load.
    gsap.from('[data-anim="hero"] > *', {
        y: 30,
        opacity: 0,
        duration: 0.9,
        ease: 'power3.out',
        stagger: 0.12,
    });

    // Generic reveal-on-scroll for anything with .reveal.
    gsap.utils.toArray('.reveal').forEach((el) => {
        gsap.to(el, {
            y: 0,
            opacity: 1,
            duration: 0.8,
            ease: 'power3.out',
            scrollTrigger: {
                trigger: el,
                start: 'top 85%',
                toggleActions: 'play none none none',
            },
        });
    });

    // Staggered reveal for grids — children rise in sequence.
    gsap.utils.toArray('[data-anim="stagger"]').forEach((group) => {
        gsap.from(group.children, {
            y: 40,
            opacity: 0,
            duration: 0.7,
            ease: 'power3.out',
            stagger: 0.1,
            scrollTrigger: {
                trigger: group,
                start: 'top 80%',
                toggleActions: 'play none none none',
            },
        });
    });
}
