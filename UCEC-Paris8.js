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


document.addEventListener("DOMContentLoaded", function () {

    //Mobile menu toggle
    //获取汉堡按钮和导航菜单
    const mobileToggle = document.getElementById('mobileswitch');
    const navMenu = document.getElementById('navigationmenu');
    if (mobileToggle && navMenu) {

        //点击汉堡按钮进行切换菜单显示/隐藏
        mobileToggle.addEventListener('click', () => {

            mobileToggle.classList.toggle('active');
            navMenu.classList.toggle('active');
        });

        //获取菜单内所有链接只针对 navigationmenu 内部的 a 标签
        const links = document.querySelectorAll('#navigationmenu a');

        links.forEach(link => {
            //点击任意菜单项就自动关闭菜单
            link.addEventListener('click', () => {
                mobileToggle.classList.remove('active');
                navMenu.classList.remove('active');
            });
        });
    }

});


//Newsletter form submission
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

// Modal formulaire inscription
const modal = document.getElementById('modal');
    document.getElementById('openModal').onclick = () => modal.style.display = 'flex';
    document.getElementById('closeModal').onclick = () => modal.style.display = 'none';
    window.onclick = (e) => { if(e.target === modal) modal.style.display = 'none'; };

    document.getElementById('inscription-form').addEventListener('submit', function(e){
        e.preventDefault();
        const formData = new FormData(this);
        
        fetch('inscription.php', { method: 'POST', body: formData })
        .then(res => res.text())
        .then(data => {
            document.getElementById('message-top').innerHTML = data;
            document.getElementById('message-modal').innerHTML = data;
            if (data.includes('réussie')) this.reset();
        })
        .catch(err => {
            document.getElementById('message-top').innerHTML = "<p class='error'>Erreur : "+err+"</p>";
        });
    });

// Accessibilite Menu
document.addEventListener('DOMContentLoaded', function() {
const buttonMenu = document.querySelector('.accessibility-main-button');
const menu = document.querySelector('.accessibility-menu');
const body = document.body;
const textElements = document.querySelectorAll('h4, h5, h6, p, li, button, a, input, select, textarea');


// 缓存初始字体大小，避免每次点击都重新计算 constantes de la taille de police initiale
const initialFontSizes = Array.from(textElements).map(el => parseFloat(getComputedStyle(el).fontSize));

// 字体缩放控制 control de l'agrandissement de la police
let fontLevel = 0;
const maxLevel = 4;
const minLevel = -2;

const buttonIncrease = document.getElementById('font-increase');
const buttonDecrease = document.getElementById('font-decrease');

function adjustFont() {
    textElements.forEach((el, i) => {
        el.style.fontSize = (initialFontSizes[i] + fontLevel * 2) + 'px';
    });
}

function updateFontButtons() {
    buttonIncrease.disabled = fontLevel >= maxLevel;
    buttonDecrease.disabled = fontLevel <= minLevel;
    buttonIncrease.classList.toggle('disabled', fontLevel >= maxLevel);
    buttonDecrease.classList.toggle('disabled', fontLevel <= minLevel);
}

buttonIncrease.addEventListener('click', () => {
    if (fontLevel < maxLevel) {
        fontLevel++;
        adjustFont();
        updateFontButtons();
    }
});

buttonDecrease.addEventListener('click', () => {
    if (fontLevel > minLevel) {
        fontLevel--;
        adjustFont();
        updateFontButtons();
    }
});

// 初始化按钮状态 initialisation de l'état des boutons
updateFontButtons();

// 小人菜单显示/隐藏逻辑 logique d'affichage/masquage du menu accessibilité
buttonMenu.addEventListener('click', e => {
    e.stopPropagation();
    const isHidden = menu.getAttribute('aria-hidden') === 'true';
    menu.setAttribute('aria-hidden', !isHidden);
    menu.style.display = isHidden ? 'block' : 'none';
});

menu.addEventListener('click', e => e.stopPropagation());

document.addEventListener('click', () => {
    menu.setAttribute('aria-hidden', 'true');
    menu.style.display = 'none';
});

// 去动画模式 toggle mode sans animation
const buttonReduceMotion = document.getElementById('reduce-motion');
buttonReduceMotion.addEventListener('click', () => {
    body.classList.toggle('reduce-motion');
});


});
