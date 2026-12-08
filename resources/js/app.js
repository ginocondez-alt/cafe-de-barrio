const closeMobileMenus = () => {
    document.querySelectorAll('details[data-menu]').forEach((menu) => {
        menu.open = false;
    });
};

// Cierra el menú móvil al tocar fuera de él.
document.addEventListener('click', (event) => {
    document.querySelectorAll('details[data-menu]').forEach((menu) => {
        if (!menu.contains(event.target)) {
            menu.open = false;
        }
    });
});

// Cierra el menú móvil con la tecla Escape.
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        closeMobileMenus();
    }
});
