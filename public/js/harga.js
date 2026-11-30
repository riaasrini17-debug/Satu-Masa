// Navigasi kategori harga: kedua section tetap terlihat.
(() => {
    const page = document.querySelector('.sm-pr-page');
    if (!page) return;
    const links = [...page.querySelectorAll('[data-price-target]')];
    function activate(id) {
        links.forEach(link => {
            const active = link.dataset.priceTarget === id;
            link.classList.toggle('is-active', active);
            if (active) link.setAttribute('aria-current', 'location');
            else link.removeAttribute('aria-current');
        });
    }
    links.forEach(link => link.addEventListener('click', () => activate(link.dataset.priceTarget)));
    function sync() {
        const photo = document.getElementById('paket-photobooth');
        if (photo) activate(photo.getBoundingClientRect().top <= 150 ? 'paket-photobooth' : 'paket-undangan');
    }
    window.addEventListener('scroll', sync, { passive: true });
    window.addEventListener('resize', sync);
    sync();
})();