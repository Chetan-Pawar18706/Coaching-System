document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('select.searchable-select').forEach(function (select) {
        const placeholder = select.dataset.searchPlaceholder || 'Search options...';
        const search = document.createElement('input');
        search.type = 'search';
        search.className = 'form-control select-search-input';
        search.placeholder = placeholder;

        select.parentNode.insertBefore(search, select);

        search.addEventListener('input', function () {
            const query = search.value.trim().toLowerCase();
            Array.from(select.options).forEach(function (option) {
                if (!option.value) {
                    option.hidden = false;
                    return;
                }
                option.hidden = !option.text.toLowerCase().includes(query);
            });
        });
    });
});
