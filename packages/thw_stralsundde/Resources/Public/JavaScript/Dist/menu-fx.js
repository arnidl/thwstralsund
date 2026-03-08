document.addEventListener('DOMContentLoaded', function() {
    const navbar = document.querySelector('.navbar');
    if (!navbar) return;

    window.addEventListener('mousemove', (e) => {
        // Berechnet die Position der Maus innerhalb der Navbar in Prozent
        const rect = navbar.getBoundingClientRect();
        const x = ((e.clientX - rect.left) / rect.width) * 100;
        
        // Setzt die CSS-Variable für den interaktiven Glanzpunkt
        navbar.style.setProperty('--mouse-x', x + '%');
    });
});
