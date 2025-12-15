document.addEventListener("DOMContentLoaded", () => {
    const navbar = document.querySelector(".main-nav-bar");
    const heroSection = document.querySelector(".scrolled-container");

    if (!navbar || !heroSection) {
        console.error("Navbar or Hero Section not found. Please check the class names.");
        return;
    }

    const heroHeight = heroSection.offsetHeight; 
    window.addEventListener("scroll", () => {
        if (window.scrollY > heroHeight) {
            navbar.style.backgroundColor = "black"; 
        } else {
            navbar.style.backgroundColor = "rgba(0, 0, 0, 0.81)"; 
        }
    });
});
