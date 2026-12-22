const elementsMembres = document.querySelectorAll('.vie-syndicale-item > *');
if (elementsMembres.length && window.matchMedia('(prefers-reduced-motion: no-preference)').matches) {
    const observateur = new IntersectionObserver(entrees => {
        for (const entree of entrees) {
            if (!entree.isIntersecting) continue;
            entree.target.classList.add('apparition-membre');
            observateur.unobserve(entree.target);
        }
    });
    elementsMembres.forEach(element => observateur.observe(element));
}
