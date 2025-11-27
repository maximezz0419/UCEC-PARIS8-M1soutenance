document.addEventListener('DOMContentLoaded', () => {
// =========================
// Underwater Background Animation
// =========================
const underwaterBg = document.getElementById('underwater-bg');


const MAX_BUBBLES = 6;
const MAX_PARTICLES = 7;

const bubbles = [];
const particles = [];

// 创建固定数量的泡泡
for (let i = 0; i < MAX_BUBBLES; i++) {
    const bubble = document.createElement('div');
    bubble.className = 'bubble';
    resetBubble(bubble);
    underwaterBg.appendChild(bubble);
    bubbles.push(bubble);
}

// 创建固定数量的海洋颗粒
for (let i = 0; i < MAX_PARTICLES; i++) {
    const particle = document.createElement('div');
    particle.className = 'ocean-particle';
    resetParticle(particle);
    underwaterBg.appendChild(particle);
    particles.push(particle);
}

function resetBubble(bubble) {
    const size = Math.random() * 10 + 5;
    bubble.style.width = size + 'px';
    bubble.style.height = size + 'px';
    bubble.style.left = Math.random() * 100 + '%';
    bubble.style.animationDelay = Math.random() * 10 + 's';
    bubble.style.animationDuration = Math.random() * 5 + 8 + 's';
}

function resetParticle(particle) {
    const size = Math.random() * 4 + 2;
    particle.style.width = size + 'px';
    particle.style.height = size + 'px';
    particle.style.top = Math.random() * 100 + '%';
    particle.style.animationDelay = Math.random() * 15 + 's';
    particle.style.animationDuration = Math.random() * 5 + 12 + 's';
}

// 定时复用动画元素，避免 DOM 堆积
setInterval(() => {
    bubbles.forEach(resetBubble);
    particles.forEach(resetParticle);
}, 20000);

// =========================
// Research Tabs
// =========================
const researchTabs = document.querySelectorAll('.research-tab');
const researchContents = document.querySelectorAll('.research-content');

if (researchTabs.length > 0 && researchContents.length > 0) {
    researchTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            researchTabs.forEach(t => t.classList.remove('active'));
            researchContents.forEach(c => c.classList.remove('active'));

            tab.classList.add('active');
            const tabId = tab.getAttribute('data-tab');
            const targetContent = document.getElementById(tabId);
            if (targetContent) targetContent.classList.add('active');
        });
    });
}

// =========================
// Mobile menu toggle
// =========================
const mobileToggle = document.getElementById('mobile-toggle');
const navMenu = document.getElementById('nav-menu');

if (mobileToggle && navMenu) {
    mobileToggle.addEventListener('click', () => {
        mobileToggle.classList.toggle('active');
        navMenu.classList.toggle('active');
    });

    document.querySelectorAll('.nav-menu a').forEach(link => {
        link.addEventListener('click', () => {
            mobileToggle.classList.remove('active');
            navMenu.classList.remove('active');
        });
    });
}

// =========================
// Smooth scroll
// =========================
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
});

// =========================
// Navbar scroll effect + fade-in sections
// =========================
window.addEventListener('scroll', () => {
    const navbar = document.getElementById('navbar');
    if (navbar) {
        navbar.classList.toggle('scrolled', window.scrollY > 50);
    }

    const sections = document.querySelectorAll('.fade-in');
    sections.forEach(section => {
        const rect = section.getBoundingClientRect();
        if (rect.top < window.innerHeight * 0.8) section.classList.add('visible');
    });
});

// =========================
// Newsletter form submission
// =========================
const newsletterForm = document.querySelector('.newsletter-form');
if (newsletterForm) {
    newsletterForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const emailInput = document.querySelector('.newsletter-input');
        if (emailInput && emailInput.value) {
            alert(`Thank you for subscribing! 🐠 We will keep you updated on our ocean discoveries. (This is a demo)`);
            emailInput.value = '';
        }
    });
}

// =========================
// Language toggle
// =========================
let currentLang = "fr";
let translations = {};

fetch("lang.json")
    .then(res => res.json())
    .then(data => { translations = data; });

const toggle = document.getElementById("lang-toggle");
if (toggle) {
    toggle.addEventListener("click", function(e) {
        e.preventDefault();
        currentLang = (currentLang === "fr") ? "zh" : "fr";
        this.innerHTML = (currentLang === "fr") ? "🇨🇳" : "🇫🇷";

        document.querySelectorAll("[data-key]").forEach(el => {
            const key = el.getAttribute("data-key");
            if (translations[currentLang] && translations[currentLang][key]) {
                el.textContent = translations[currentLang][key];
            }
        });
    });
}


});
