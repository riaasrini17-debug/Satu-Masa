
// =====================================================
// SATUMASA - UNDANGAN DIGITAL
// Filter, Search, Sorting, dan Lihat Semua Template
// =====================================================

(() => {
    const root = document.querySelector('.sm-catalog-page');

    if (!root) return;

    const grid = root.querySelector('#smCatalogGrid');
    const search = root.querySelector('#smSearchTemplate');
    const sort = root.querySelector('#smCatalogSort');

    if (!grid || !search || !sort) return;

    const items = Array.from(
        grid.querySelectorAll('.sm-catalog-item')
    );

    const filters = Array.from(
        root.querySelectorAll('.sm-filter-btn')
    );

    const count = root.querySelector('#smTemplateCount');
    const empty = root.querySelector('#smCatalogEmpty');
    const more = root.querySelector('#smShowAll');

    let category = 'semua';
    let expanded = false;

    // Normalisasi kategori
    function normalize(value) {
        return String(value || '')
            .toLowerCase()
            .trim()
            .replace(/\s+/g, '-')
            .replace(/^acara-sekolah$/, 'sekolah');
    }

    // Menampilkan template
    function render() {
        const query = search.value.toLowerCase().trim();
        const ordered = [...items];

        // Urutkan harga terendah
        if (sort.value === 'low') {
            ordered.sort((a, b) =>
                Number(a.dataset.price) -
                Number(b.dataset.price)
            );
        }

        // Urutkan harga tertinggi
        if (sort.value === 'high') {
            ordered.sort((a, b) =>
                Number(b.dataset.price) -
                Number(a.dataset.price)
            );
        }

        // Urutkan berdasarkan nama
        if (sort.value === 'name') {
            ordered.sort((a, b) =>
                a.dataset.name.localeCompare(
                    b.dataset.name, 'id'
                )
            );
        }

        let matches = 0;

        const limit =
            expanded || query || category !== 'semua'
                ? Infinity
                : 5;

        ordered.forEach(item => {
            grid.append(item);

            const matchCategory =
                category === 'semua' ||
                normalize(item.dataset.category) === category;

            const matchSearch =
                item.dataset.name.includes(query);

            const match = matchCategory && matchSearch;

            if (match) matches++;

            item.hidden = !match || matches > limit;
        });

        count.textContent = `${matches} template ditemukan`;

        empty.classList.toggle('d-none', matches !== 0);

        more.hidden = matches <= limit;
    }

    // Filter kategori
    function selectCategory(value) {
        category = value;
        expanded = false;

        filters.forEach(button => {
            const active =
                button.dataset.category === value;

            button.classList.toggle('active', active);

            button.setAttribute(
                'aria-pressed',
                String(active)
            );
        });

        render();
    }

    // Event filter kategori
    filters.forEach(button => {
        button.addEventListener('click', () => {
            selectCategory(button.dataset.category);
        });
    });

    // Event pencarian
    search.addEventListener('input', () => {
        expanded = false;
        render();
    });

    // Event sorting
    sort.addEventListener('change', render);

    // Tombol lihat semua template
    more.addEventListener('click', () => {
        expanded = true;
        render();
    });

    // Reset pencarian
    root.querySelector('#smResetSearch')
        .addEventListener('click', () => {
            search.value = '';
            sort.value = 'default';
            selectCategory('semua');
        });

    // Tampilan awal
    render();

})();
