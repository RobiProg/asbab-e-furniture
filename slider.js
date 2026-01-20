function goToSlide(id) {
    const el = document.getElementById(id);
    if (!el) return;

    el.scrollIntoView({
        behavior: "smooth",
        block: "nearest",
        inline: "nearest"
    });
}