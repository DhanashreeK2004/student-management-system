document.addEventListener("DOMContentLoaded", function () {
    const body = document.getElementById("pageBody");
    const toggle = document.getElementById("themeToggle");
    if (localStorage.getItem("theme") === "dark") {
        body.classList.add("dark-mode");
        if (toggle) {
            toggle.innerHTML = "Light Mode";
        }
    }
    if (toggle) {
        toggle.addEventListener("click", function () {
            body.classList.toggle("dark-mode");
            if (body.classList.contains("dark-mode")) {
                localStorage.setItem("theme", "dark");
                toggle.innerHTML = "Light Mode";
            } else {
                localStorage.setItem("theme", "light");
                toggle.innerHTML = "Dark Mode";
            }
        });
    }
});
