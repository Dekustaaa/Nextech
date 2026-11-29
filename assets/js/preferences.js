
(function () {
    "use strict";

    var root = document.documentElement;

    var language = "id";
    try {
        var savedLanguage = localStorage.getItem("techhub-lang");
        if (savedLanguage === "en" || savedLanguage === "id") {
            language = savedLanguage;
        }
    } catch (error) {
    }
    root.lang = language;
    root.setAttribute("data-lang", language);

    try {
        if (localStorage.getItem("techhub-theme") === "dark") {
            root.classList.add("dark");
        }
    } catch (error) {
    }
})();
