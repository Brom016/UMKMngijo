import './bootstrap';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

// Satu konteks per halaman; dibersihkan otomatis (tanpa memory leak).
const ctx = gsap.context(() => {
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // ---------- Hero entrance (beranda) ----------
    const heroBits = document.querySelectorAll('[data-hero]')
        ? [...document.querySelectorAll('[data-hero]')]
        : [];

    if (!reduce && heroBits.length) {
        gsap.from(heroBits, {
            y: 24,
            opacity: 0,
            duration: 0.7,
            stagger: 0.08,
            ease: 'power3.out',
            clearProps: 'transform',
        });
    }

    // ---------- Scroll reveal (section & cards) ----------
    const reveals = document.querySelectorAll('.reveal');
    if (!reduce && reveals.length) {
        reveals.forEach((el) => {
            gsap.fromTo(el, { y: 20, opacity: 0 }, {
                y: 0,
                opacity: 1,
                duration: 0.6,
                ease: 'power3.out',
                scrollTrigger: { trigger: el, start: 'top 85%', once: true },
            });
        });
    } else {
        reveals.forEach((el) => (el.style.opacity = 1));
    }

    // ---------- Stagger kartu ----------
    const groups = [
        document.querySelector('[data-stagger-grid]')?.children,
        document.querySelector('[data-stagger-list]')?.children,
    ];
    if (!reduce) {
        groups.forEach((items) => {
            if (!items || !items.length) return;
            gsap.fromTo([...items].slice(0, 8), { y: 18, opacity: 0 }, {
                y: 0,
                opacity: 1,
                duration: 0.5,
                stagger: { amount: 0.25, ease: 'power2.out' },
                scrollTrigger: { trigger: items[0].parentElement, start: 'top 80%', once: true },
            });
        });
    }

    // ---------- Image parallax ringan di hero (desktop-only) ----------
    gsap.matchMedia().add('(min-width: 1024px) and (prefers-reduced-motion: no-preference)', () => {
        const img = document.querySelector('[data-parallax]');
        if (!img) return;
        gsap.to(img, {
            yPercent: 8,
            ease: 'none',
            scrollTrigger: { trigger: img, start: 'top top', end: 'bottom top', scrub: true },
        });
    });
}, document.body);
