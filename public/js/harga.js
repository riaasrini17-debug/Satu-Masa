
document.addEventListener('DOMContentLoaded', function () {
    const tabs = document.querySelectorAll('.sm-price-tab');
    const panels = document.querySelectorAll('.sm-price-panel');

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            const selected = tab.dataset.package;

            tabs.forEach(function (item) {
                const active = item === tab;

                item.classList.toggle('active', active);
                item.setAttribute('aria-selected', String(active));
            });

            panels.forEach(function (panel) {
                const active = panel.dataset.panel === selected;

                panel.classList.toggle('d-none', !active);
            });
        });
    });
});
