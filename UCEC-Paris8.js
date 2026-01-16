// Research Tabs
const activiteTabs = document.querySelectorAll('.tabactivites');
const activiteContents = document.querySelectorAll('.contentactivites');

activiteTabs.forEach(tab => {
    tab.addEventListener('click', () => {
        // 移除所有 active
        activiteTabs.forEach(t => t.classList.remove('active'));
        activiteContents.forEach(c => c.classList.remove('active'));

        // 给当前点击的加 active
        tab.classList.add('active');
        const tabId = tab.getAttribute('data-tab');
        const targetContent = document.getElementById(tabId);
        if (targetContent) targetContent.classList.add('active');
    });
});


// Mobile menu toggle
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


// Newsletter form submission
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


// Language button
let currentLang = "fr";
let translations = {};

fetch("lang.json")
    .then(res => res.json())
    .then(data => { translations = data; });

const toggle = document.getElementById("language");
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



