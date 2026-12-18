(function () {
    function startThemeSystem() {
        const existingStyle = document.getElementById("careconnectThemeStyle");

        if (!existingStyle) {
            const style = document.createElement("style");

            style.id = "careconnectThemeStyle";

            style.innerHTML = `
                .theme-toggle {
                    position: fixed;
                    right: 22px;
                    bottom: 22px;
                    z-index: 99999;
                    padding: 12px 16px;
                    color: #ffffff;
                    background: linear-gradient(135deg, #315fd1, #183a83);
                    border: none;
                    border-radius: 30px;
                    box-shadow: 0 10px 25px rgba(20, 50, 110, 0.3);
                    font-family: Arial, sans-serif;
                    font-size: 0.84rem;
                    font-weight: 700;
                    cursor: pointer;
                }

                .theme-toggle:hover {
                    transform: translateY(-2px);
                }

                html[data-theme="dark"] body {
                    color: #edf4ff !important;
                    background: #091426 !important;
                }

                html[data-theme="dark"] .navbar {
                    background: #0d1c33 !important;
                    border-color: #263b5c !important;
                }

                html[data-theme="dark"] .navbar-brand,
                html[data-theme="dark"] .nav-link {
                    color: #ffffff !important;
                }

                html[data-theme="dark"] .card {
                    color: #edf4ff !important;
                    background: #11223d !important;
                    border-color: #2b4265 !important;
                }

                html[data-theme="dark"] .card h1,
                html[data-theme="dark"] .card h2,
                html[data-theme="dark"] .card h3,
                html[data-theme="dark"] .card .h3,
                html[data-theme="dark"] .card .h4,
                html[data-theme="dark"] .card .h5 {
                    color: #ffffff !important;
                }

                html[data-theme="dark"] .text-secondary,
                html[data-theme="dark"] small {
                    color: #afbed3 !important;
                }

                html[data-theme="dark"] .form-label {
                    color: #dae5f5 !important;
                }

                html[data-theme="dark"] .form-control,
                html[data-theme="dark"] .form-select {
                    color: #ffffff !important;
                    background: #0a1830 !important;
                    border-color: #324968 !important;
                }

                html[data-theme="dark"] .form-control:focus,
                html[data-theme="dark"] .form-select:focus {
                    color: #ffffff !important;
                    background: #0a1830 !important;
                }

                html[data-theme="dark"] .btn-outline-secondary {
                    color: #d6e2f3 !important;
                    border-color: #526986 !important;
                }

                html[data-theme="dark"] .theme-toggle {
                    color: #10203b;
                    background: linear-gradient(135deg, #ffffff, #dbe7ff);
                }

                @media (max-width: 576px) {
                    .theme-toggle {
                        right: 15px;
                        bottom: 15px;
                    }
                }
            `;

            document.head.appendChild(style);
        }

        const savedTheme = localStorage.getItem("careconnectTheme");

        if (savedTheme === "dark") {
            document.documentElement.setAttribute("data-theme", "dark");
        }

        let themeButton = document.getElementById("themeToggle");

        if (!themeButton) {
            themeButton = document.createElement("button");
            themeButton.id = "themeToggle";
            themeButton.type = "button";
            themeButton.className = "theme-toggle";

            document.body.appendChild(themeButton);
        }

        function updateButton() {
            const isDark =
                document.documentElement.getAttribute("data-theme") === "dark";

            themeButton.innerHTML = isDark
                ? "☀ Light Mode"
                : "☾ Dark Mode";
        }

        updateButton();

        themeButton.onclick = function () {
            const isDark =
                document.documentElement.getAttribute("data-theme") === "dark";

            if (isDark) {
                document.documentElement.removeAttribute("data-theme");
                localStorage.setItem("careconnectTheme", "light");
            } else {
                document.documentElement.setAttribute("data-theme", "dark");
                localStorage.setItem("careconnectTheme", "dark");
            }

            updateButton();
        };
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", startThemeSystem);
    } else {
        startThemeSystem();
    }
})();