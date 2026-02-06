// Dark Mode Toggle Script
(function () {
    "use strict";

    // Get theme from localStorage or default to 'light'
    const currentTheme = localStorage.getItem("theme") || "light";

    // Set initial theme
    document.documentElement.setAttribute("data-theme", currentTheme);

    // Function to toggle theme
    function toggleTheme() {
        const currentTheme =
            document.documentElement.getAttribute("data-theme");
        const newTheme = currentTheme === "dark" ? "light" : "dark";

        document.documentElement.setAttribute("data-theme", newTheme);
        localStorage.setItem("theme", newTheme);
    }

    // Wait for DOM to be ready
    document.addEventListener("DOMContentLoaded", function () {
        // Create toggle button
        const toggleButton = document.createElement("button");
        toggleButton.className = "nav-link dark-mode-toggle";
        toggleButton.setAttribute("aria-label", "Toggle dark mode");
        toggleButton.innerHTML = `
            <span class="moon-icon">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                </svg>
            </span>
            <span class="sun-icon">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                </svg>
            </span>
        `;

        toggleButton.addEventListener("click", toggleTheme);

        // Find navbar and insert button
        const navbar = document.querySelector(".navbar-nav.ml-auto");
        if (navbar) {
            const li = document.createElement("li");
            li.className = "nav-item";
            li.appendChild(toggleButton);

            // Insert before fullscreen widget or at the end
            const fullscreenWidget = navbar.querySelector(
                ".nav-item:last-child",
            );
            if (fullscreenWidget) {
                navbar.insertBefore(li, fullscreenWidget);
            } else {
                navbar.appendChild(li);
            }
        }
    });
})();
