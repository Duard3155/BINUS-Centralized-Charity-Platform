
import './bootstrap';

document.addEventListener('DOMContentLoaded', function () {

    const themeToggle = document.getElementById('theme-toggle');
    const themeIcon = document.getElementById('theme-icon');

    if (!themeToggle || !themeIcon) return;

    const lightIcon = themeToggle.dataset.lightIcon;
    const darkIcon = themeToggle.dataset.darkIcon;

    // Retrieve saved theme
    let currentTheme = localStorage.getItem('theme') || 'light';

    function applyTheme(theme) {

        document.documentElement.setAttribute('data-theme', theme);

        if (theme === 'dark') {
            themeIcon.src = lightIcon;
            themeIcon.alt = 'Switch to light mode';
        } else {
            themeIcon.src = darkIcon;
            themeIcon.alt = 'Switch to dark mode';
        }

        localStorage.setItem('theme', theme);
    }

    // Apply theme on page load
    applyTheme(currentTheme);

    // Switch theme when clicked
    themeToggle.addEventListener('click', function () {

        currentTheme = currentTheme === 'light' ? 'dark' : 'light';

        applyTheme(currentTheme);
    });

});
