const themeToggle = document.getElementById('theme-toggle');
const themeLink = document.getElementById('theme-link');
const icon = themeToggle.querySelector('i');

// 从 localStorage 获取用户之前的主题
const savedTheme = localStorage.getItem('theme');
if (savedTheme) {
  themeLink.href = `css/UCEC-Paris8-${savedTheme}.css`;
  icon.className = savedTheme === 'sombre' ? 'fa-solid fa-moon' : 'fa-solid fa-sun';
} else {
  // 如果没有保存记录，根据系统偏好自动设置
  const prefersDark = window.matchMedia("(prefers-color-scheme: dark)").matches;
  const defaultTheme = prefersDark ? 'sombre' : 'clair';
  themeLink.href = `css/UCEC-Paris8-${defaultTheme}.css`;
  icon.className = defaultTheme === 'sombre' ? 'fa-solid fa-moon' : 'fa-solid fa-sun';
}

// 点击按钮时切换主题
themeToggle.addEventListener('click', () => {
  const currentTheme = themeLink.getAttribute('href').includes('sombre') ? 'sombre' : 'clair';
  const newTheme = currentTheme === 'sombre' ? 'clair' : 'sombre';
  themeLink.href = `css/UCEC-Paris8-${newTheme}.css`;
  icon.className = newTheme === 'sombre' ? 'fa-solid fa-moon' : 'fa-solid fa-sun';
  localStorage.setItem('theme', newTheme);
});
