(function () {
    "use strict";

    try {
        if (localStorage.getItem("techhub-admin-theme") === "dark") {
            document.documentElement.classList.add("dark");
        }
    } catch (error) {
        
    }

    function onReady(callback) {
        if (document.readyState === "loading") {
            document.addEventListener("DOMContentLoaded", callback);
        } else {
            callback();
        }
    }

    onReady(function () {
        const sidebar = document.getElementById("admin-sidebar");
        const overlay = document.getElementById("admin-overlay");
        const menuButton = document.getElementById("admin-menu-btn");

        function closeMenu() {
            if (!sidebar || !overlay || !menuButton) return;
            sidebar.classList.remove("is-open");
            overlay.classList.remove("is-visible");
            menuButton.setAttribute("aria-expanded", "false");
            document.body.classList.remove("admin-menu-open");
        }

        function toggleMenu() {
            if (!sidebar || !overlay || !menuButton) return;
            const open = sidebar.classList.toggle("is-open");
            overlay.classList.toggle("is-visible", open);
            menuButton.setAttribute("aria-expanded", open ? "true" : "false");
            document.body.classList.toggle("admin-menu-open", open);
        }

        if (menuButton) menuButton.addEventListener("click", toggleMenu);
        if (overlay) overlay.addEventListener("click", closeMenu);

        if (sidebar) {
            sidebar.querySelectorAll("a").forEach(function (link) {
                link.addEventListener("click", closeMenu);
            });
        }

        document.addEventListener("keydown", function (event) {
            if (event.key === "Escape") closeMenu();
        });

        
        const themeToggles = document.querySelectorAll("[data-admin-theme-toggle]");
        const themeRoot = document.documentElement;

        function tr(key, fallback) {
            if (window.techI18n && typeof window.techI18n.t === "function") {
                return window.techI18n.t(key);
            }
            return fallback;
        }

        function syncThemeToggle() {
            const dark = themeRoot.classList.contains("dark");
            const actionLabel = dark ? tr("enable_light", "Aktifkan mode terang") : tr("enable_dark", "Aktifkan mode gelap");
            const modeLabel = dark ? tr("light_mode", "Mode terang") : tr("dark_mode", "Mode gelap");

            themeToggles.forEach(function (button) {
                button.setAttribute("aria-pressed", dark ? "true" : "false");
                button.setAttribute("aria-label", actionLabel);
                button.title = modeLabel;
            });
        }

        if (themeToggles.length) {
            themeToggles.forEach(function (button) {
                button.addEventListener("click", function () {
                    const dark = themeRoot.classList.toggle("dark");
                    try {
                        localStorage.setItem("techhub-admin-theme", dark ? "dark" : "light");
                    } catch (error) {
                    }
                    syncThemeToggle();
                });
            });
            syncThemeToggle();
        }

        document.addEventListener("techhub:languagechange", syncThemeToggle);

        if (window.lucide && typeof window.lucide.createIcons === "function") {
            window.lucide.createIcons();
        }
    });
})();
