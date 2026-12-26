import Alpine from 'alpinejs';

window.Alpine = Alpine;

/**
 * Client-side directory for the news and legal article lists.
 * The cards themselves are rendered by Blade; Alpine toggles their visibility,
 * search, category filter and pagination without any backend request.
 */
window.contentDirectory = function (items = [], perPage = 6) {
    return {
        items,
        perPage,
        page: 1,
        search: '',
        category: 'Semua Kategori',

        get normalizedSearch() {
            return this.search.trim().toLowerCase();
        },

        get filteredIndexes() {
            const query = this.normalizedSearch;

            return this.items
                .map((item, index) => ({ item, index }))
                .filter(({ item }) => {
                    const matchesCategory =
                        this.category === 'Semua Kategori' ||
                        item.category === this.category;
                    const matchesSearch =
                        query === '' ||
                        item.title.toLowerCase().includes(query);

                    return matchesCategory && matchesSearch;
                })
                .map(({ index }) => index);
        },

        get filteredCount() {
            return this.filteredIndexes.length;
        },

        get totalPages() {
            return Math.max(1, Math.ceil(this.filteredCount / this.perPage));
        },

        get visibleIndexes() {
            const start = (this.page - 1) * this.perPage;

            return this.filteredIndexes.slice(start, start + this.perPage);
        },

        get rangeStart() {
            return this.filteredCount === 0
                ? 0
                : (this.page - 1) * this.perPage + 1;
        },

        get rangeEnd() {
            return Math.min(this.page * this.perPage, this.filteredCount);
        },

        isVisible(index) {
            return this.visibleIndexes.includes(index);
        },

        setCategory(category) {
            this.category = category;
            this.page = 1;
        },

        onSearchInput() {
            this.page = 1;
        },

        goTo(page) {
            if (page < 1 || page > this.totalPages) {
                return;
            }

            this.page = page;
        },

        prev() {
            this.goTo(this.page - 1);
        },

        next() {
            this.goTo(this.page + 1);
        },
    };
};

Alpine.start();
