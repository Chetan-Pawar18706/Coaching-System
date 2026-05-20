document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('table.searchable-table').forEach(function (table, index) {
        const tbody = table.tBodies[0];
        const thead = table.tHead;
        if (!tbody) return;

        const rows = Array.from(tbody.rows);
        const wrapper = table.closest('.table-responsive') || table;
        const searchId = table.id || `searchable-table-${index}`;
        table.id = searchId;
        const headers = thead ? Array.from(thead.rows[thead.rows.length - 1].cells) : [];
        const searchableHeaders = headers
            .map(function (header, columnIndex) {
                const label = header.innerText.replace(/\s+/g, ' ').trim();
                return { label, columnIndex };
            })
            .filter(function (item) {
                return item.label && !/^actions?$/i.test(item.label);
            });

        const toolbar = document.createElement('div');
        toolbar.className = 'table-search-bar';
        toolbar.innerHTML = `<div class="table-column-searches"></div>
            <span class="table-search-count"></span>
            <button type="button" class="btn btn-outline-secondary btn-sm table-search-reset">
                <i class="ri-refresh-line"></i> Reset
            </button>
        `;

        wrapper.parentNode.insertBefore(toolbar, wrapper);

        const searchGrid = toolbar.querySelector('.table-column-searches');
        const count = toolbar.querySelector('.table-search-count');
        const resetButton = toolbar.querySelector('.table-search-reset');
        const inputs = [];

        searchableHeaders.forEach(function (item) {
            const field = document.createElement('div');
            field.className = 'table-column-search';
            const inputType = /date/i.test(item.label) ? 'date' : 'search';
            field.innerHTML = `
                <div class="table-search-input">
                    <i class="ri-search-line"></i>
                    <input type="${inputType}" class="form-control" placeholder="${item.label}" data-column="${item.columnIndex}" data-label="${item.label}" aria-label="Search ${item.label}">
                </div>
            `;
            searchGrid.appendChild(field);
            inputs.push(field.querySelector('input'));
        });

        function updateCount(visibleRows) {
            count.textContent = `${visibleRows} / ${rows.length} records`;
        }

        function filterRows() {
            const filters = inputs
                .map(function (input) {
                    return {
                        columnIndex: parseInt(input.dataset.column, 10),
                        type: input.type,
                        value: input.value.trim().toLowerCase()
                    };
                })
                .filter(function (filter) {
                    return filter.value !== '';
                });
            let visibleRows = 0;

            rows.forEach(function (row) {
                const isMatch = filters.every(function (filter) {
                    const cell = row.cells[filter.columnIndex];
                    if (!cell) return false;
                    const cellText = cell.innerText.toLowerCase();
                    if (filter.type === 'date') {
                        const parsedDate = new Date(cell.innerText.trim());
                        if (!Number.isNaN(parsedDate.getTime())) {
                            const year = parsedDate.getFullYear();
                            const month = String(parsedDate.getMonth() + 1).padStart(2, '0');
                            const day = String(parsedDate.getDate()).padStart(2, '0');
                            return `${year}-${month}-${day}` === filter.value;
                        }
                    }
                    return cellText.includes(filter.value);
                });
                row.style.display = isMatch ? '' : 'none';
                if (isMatch) visibleRows++;
            });

            updateCount(visibleRows);
        }

        inputs.forEach(function (input) {
            input.addEventListener('input', filterRows);
        });
        resetButton.addEventListener('click', function () {
            inputs.forEach(function (input) {
                input.value = '';
            });
            filterRows();
        });
        updateCount(rows.length);
    });
});
