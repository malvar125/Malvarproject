document.addEventListener("DOMContentLoaded", () => {
    const links = document.querySelectorAll(".nav-link");
    const pages = document.querySelectorAll(".page");

    links.forEach(link => {
        link.addEventListener("click", (e) => {
            e.preventDefault();

            // Remove active class from all
            links.forEach(l => l.classList.remove("active"));
            pages.forEach(p => p.classList.remove("active"));

            // Add active class to clicked link + page
            link.classList.add("active");
            const target = document.querySelector(link.getAttribute("href"));
            target.classList.add("active");
        });
    });
});
