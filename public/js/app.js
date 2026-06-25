/* Portfolio JS — Yayan Mugi Sugiyarto */

// ── Navbar scroll effect ──────────────────────────────────
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 50);
});

// ── Hamburger menu ────────────────────────────────────────
const hamburger = document.getElementById('hamburger');
const navLinks  = document.getElementById('navLinks');
hamburger?.addEventListener('click', () => {
    navLinks.classList.toggle('open');
});
navLinks?.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', () => navLinks.classList.remove('open'));
});

// ── Typed text animation ─────────────────────────────────
const roles = [
    'Fullstack Developer',
    'Laravel Enthusiast',
    'UI/UX Designer',
    'Problem Solver',
];
const el = document.getElementById('typedText');
if (el) {
    let ri = 0, ci = 0, deleting = false;
    function type() {
        const current = roles[ri];
        el.textContent = deleting ? current.slice(0, ci--) : current.slice(0, ci++);
        if (!deleting && ci > current.length) {
            deleting = true;
            setTimeout(type, 1500);
        } else if (deleting && ci < 0) {
            deleting = false;
            ri = (ri + 1) % roles.length;
            setTimeout(type, 400);
        } else {
            setTimeout(type, deleting ? 50 : 80);
        }
    }
    type();
}

// ── Scroll reveal ─────────────────────────────────────────
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, { threshold: 0.1 });

document.querySelectorAll(
    '.skill-group, .timeline-card, .project-card, .contact-card, .about-avatar, .about-text'
).forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(24px)';
    el.style.transition = 'opacity .5s ease, transform .5s ease';
    observer.observe(el);
});

// ── Active nav link on scroll ─────────────────────────────
const sections = document.querySelectorAll('section[id]');
window.addEventListener('scroll', () => {
    const scrollY = window.scrollY + 120;
    sections.forEach(sec => {
        const top    = sec.offsetTop;
        const height = sec.offsetHeight;
        const id     = sec.getAttribute('id');
        const link   = document.querySelector(`.nav-link[href="#${id}"]`);
        if (link) {
            link.classList.toggle('active', scrollY >= top && scrollY < top + height);
        }
    });
});
