
document.addEventListener('DOMContentLoaded', function () {
    const search = document.getElementById('smSearchTemplate');
    const sort = document.getElementById('smSortTemplate');
    const grid = document.getElementById('smCatalogGrid');
    const cards = Array.from(
        document.querySelectorAll('.sm-catalog-item')
    );
    const buttons = document.querySelectorAll('.sm-filter-btn');
    const count = document.getElementById('smTemplateCount');
    const empty = document.getElementById('smCatalogEmpty');
    const reset = document.getElementById('smResetSearch');

    if (!search || !sort || !grid) return;

    let activeCategory = 'semua';

    function updateCatalog() {
        const keyword = search.value.toLowerCase().trim();
        const selectedSort = sort.value;
        let visibleCount = 0;

        cards.forEach((card) => {
            const matchCategory =
                activeCategory === 'semua' ||
                card.dataset.category === activeCategory;

            const matchSearch =
                card.dataset.name.includes(keyword);

            const show = matchCategory && matchSearch;

            card.classList.toggle('d-none', !show);

            if (show) visibleCount++;
        });

        const sorted = [...cards];

        sorted.sort((a, b) => {
            if (selectedSort === 'lowest') {
                return Number(a.dataset.price) -
                       Number(b.dataset.price);
            }

            if (selectedSort === 'highest') {
                return Number(b.dataset.price) -
                       Number(a.dataset.price);
            }

            if (selectedSort === 'name') {
                return a.dataset.name.localeCompare(b.dataset.name);
            }

            return 0;
        });

        sorted.forEach((card) => grid.appendChild(card));

        count.textContent = visibleCount + ' template ditemukan';
        empty.classList.toggle('d-none', visibleCount !== 0);
    }

    buttons.forEach((button) => {
        button.addEventListener('click', function () {
            buttons.forEach((item) =>
                item.classList.remove('active')
            );

            this.classList.add('active');
            activeCategory = this.dataset.category;
            updateCatalog();
        });
    });

    search.addEventListener('input', updateCatalog);
    sort.addEventListener('change', updateCatalog);

    reset.addEventListener('click', function () {
        search.value = '';
        sort.value = 'default';
        activeCategory = 'semua';

        buttons.forEach((button) => {
            button.classList.toggle(
                'active',
                button.dataset.category === 'semua'
            );
        });

        updateCatalog();
    });

    const previewModal = document.getElementById('smTemplatePreview');

    if (previewModal) {
        previewModal.addEventListener('show.bs.modal', function (event) {
            const trigger = event.relatedTarget;
            if (!trigger) return;

            const name = trigger.dataset.template;
            const label = trigger.dataset.label;
            const code = trigger.dataset.code;
            const style = trigger.dataset.style;

            document.getElementById('smPreviewTitle').textContent =
                'Preview - ' + name;

            document.getElementById('smModalLabel').textContent = label;
            document.getElementById('smModalCode').textContent = code;

            document.getElementById('smModalCover').className =
                'sm-modal-cover sm-cover-' + style;
        });
    }

    updateCatalog();
});
