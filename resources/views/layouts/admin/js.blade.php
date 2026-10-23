{{-- JAVASCRIPT: FOLDER ASSETS-ADMIN --}}
    <script src="{{ asset('assets-admin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets-admin/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets-admin/libs/flatpickr/flatpickr.min.js') }}"></script>
    <script src="{{ asset('assets-admin/js/dashboard.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('search-pelanggan');
            const table = document.getElementById('table-pelanggan');
            const info = document.getElementById('customer-table-info');
            const exportButton = document.getElementById('export-pelanggan');

            function filterTable() {
                const keyword = searchInput.value.toLowerCase().trim();
                const rows = table.querySelectorAll('tbody tr:not(#empty-row)');
                let visible = 0;

                rows.forEach(function (row) {
                    const matches = row.innerText.toLowerCase().includes(keyword);
                    row.style.display = matches ? '' : 'none';

                    if (matches) visible++;
                });

                if (info) {
                    info.textContent = keyword
                        ? 'Menampilkan ' + visible + ' pelanggan'
                        : 'Total ' + rows.length + ' pelanggan';
                }
            }

            searchInput.addEventListener('input', filterTable);

            document.querySelectorAll('.form-hapus-pelanggan').forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (!confirm('Yakin ingin menghapus data pelanggan ini?')) {
                        event.preventDefault();
                    }
                });
            });

            exportButton.addEventListener('click', function () {
                const rows = Array.from(table.querySelectorAll('tr'))
                    .filter(function (row) {
                        return row.style.display !== 'none';
                    });

                const csv = rows.map(function (row) {
                    return Array.from(row.querySelectorAll('th, td'))
                        .slice(0, 6)
                        .map(function (cell) {
                            const value = cell.innerText
                                .replace(/\s+/g, ' ')
                                .trim()
                                .replace(/"/g, '""');

                            return '"' + value + '"';
                        })
                        .join(',');
                }).join('\r\n');

                const blob = new Blob(
                    ['\uFEFF' + csv],
                    { type: 'text/csv;charset=utf-8;' }
                );

                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');

                link.href = url;
                link.download = 'data-pelanggan.csv';
                document.body.appendChild(link);
                link.click();
                link.remove();

                URL.revokeObjectURL(url);
            });
        });
    </script>

        <script src="{{ asset('assets-admin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets-admin/js/dashboard.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('searchDonat');
            const table = document.getElementById('table-donat');
            const exportButton = document.getElementById('exportDonat');
            const countLabel = document.getElementById('donatCount');

            if (!searchInput || !table) return;

            const rows = Array.from(table.querySelectorAll('tbody tr'));
            const originalRows = rows.filter(row => row.cells.length > 1);
            const totalRows = originalRows.filter(row => !row.querySelector('.empty-state')).length;

            searchInput.addEventListener('input', function () {
                const keyword = this.value.toLowerCase().trim();
                let visibleCount = 0;

                originalRows.forEach(function (row) {
                    const isMatch = row.innerText.toLowerCase().includes(keyword);
                    row.style.display = isMatch ? '' : 'none';

                    if (isMatch) visibleCount++;
                });

                if (countLabel) {
                    countLabel.textContent = 'Menampilkan ' + visibleCount + ' dari ' + totalRows + ' data donat';
                }
            });

            if (exportButton) {
                exportButton.addEventListener('click', function () {
                    const visibleRows = Array.from(table.querySelectorAll('tbody tr'))
                        .filter(row => row.style.display !== 'none' && !row.querySelector('.empty-state'));

                    const headers = Array.from(table.querySelectorAll('thead th'))
                        .slice(0, 5)
                        .map(cell => cell.innerText.trim());

                    const csvRows = [headers];

                    visibleRows.forEach(function (row) {
                        const cells = Array.from(row.querySelectorAll('td')).slice(0, 5);

                        csvRows.push(cells.map(function (cell, index) {
                            let value = cell.innerText.trim().replace(/\s+/g, ' ');

                            if (index === 1) {
                                const img = cell.querySelector('img');
                                value = img ? img.alt : 'Tidak ada foto';
                            }

                            return '"' + value.replace(/"/g, '""') + '"';
                        }));
                    });

                    const csvContent = '\uFEFF' + csvRows
                        .map(row => row.map(value => {
                            const text = String(value);
                            return text.startsWith('"') ? text : '"' + text.replace(/"/g, '""') + '"';
                        }).join(','))
                        .join('\r\n');

                    const blob = new Blob([csvContent], {
                        type: 'text/csv;charset=utf-8;'
                    });

                    const url = URL.createObjectURL(blob);
                    const link = document.createElement('a');

                    link.href = url;
                    link.download = 'data-donat.csv';
                    document.body.appendChild(link);
                    link.click();
                    link.remove();

                    URL.revokeObjectURL(url);
                });
            }
        });
    </script>

     <script src="{{ asset('assets-admin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets-admin/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets-admin/libs/flatpickr/flatpickr.min.js') }}"></script>
    <script src="{{ asset('assets-admin/js/dashboard.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const searchInput = document.getElementById('search-kategori');
            const table = document.getElementById('table-kategori');
            const info = document.getElementById('category-table-info');
            const exportButton = document.getElementById('export-kategori');

            // PENCARIAN KATEGORI
            function filterTable() {
                const keyword = searchInput.value.toLowerCase().trim();
                const rows = table.querySelectorAll('tbody tr:not(#empty-row)');
                let visible = 0;

                rows.forEach(function (row) {
                    const matches = row.innerText.toLowerCase().includes(keyword);

                    row.style.display = matches ? '' : 'none';

                    if (matches) {
                        visible++;
                    }
                });

                if (info) {
                    info.textContent = keyword
                        ? 'Menampilkan ' + visible + ' kategori'
                        : 'Total ' + rows.length + ' kategori';
                }
            }

            searchInput.addEventListener('input', filterTable);

            // KONFIRMASI HAPUS
            document.querySelectorAll('.form-hapus-kategori').forEach(function (form) {
                form.addEventListener('submit', function (event) {

                    const confirmed = confirm(
                        'Apakah kamu yakin ingin menghapus kategori ini?'
                    );

                    if (!confirmed) {
                        event.preventDefault();
                    }
                });
            });

            // EXPORT CSV
            exportButton.addEventListener('click', function () {

                const rows = Array.from(table.querySelectorAll('tr'))
                    .filter(function (row) {
                        return row.style.display !== 'none';
                    });

                const csv = rows.map(function (row) {

                    return Array.from(row.querySelectorAll('th, td'))
                        .slice(0, 3)
                        .map(function (cell) {

                            const value = cell.innerText
                                .replace(/\s+/g, ' ')
                                .trim()
                                .replace(/"/g, '""');

                            return '"' + value + '"';
                        })
                        .join(',');

                }).join('\r\n');

                const blob = new Blob(
                    ['\uFEFF' + csv],
                    { type: 'text/csv;charset=utf-8;' }
                );

                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');

                link.href = url;
                link.download = 'data-kategori.csv';

                document.body.appendChild(link);
                link.click();
                link.remove();

                URL.revokeObjectURL(url);
            });

        });
    </script>

    <script src="{{ asset('assets-admin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- ApexCharts -->
    <script src="{{ asset('assets-admin/libs/apexcharts/apexcharts.min.js') }}"></script>

    <!-- Flatpickr -->
    <script src="{{ asset('assets-admin/libs/flatpickr/flatpickr.min.js') }}"></script>

    <!-- Dashboard JS -->
    <script src="{{ asset('assets-admin/js/dashboard.js') }}"></script>

        <script src="{{ asset('assets-admin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- ApexCharts -->
    <script src="{{ asset('assets-admin/libs/apexcharts/apexcharts.min.js') }}"></script>

    <!-- Flatpickr -->
    <script src="{{ asset('assets-admin/libs/flatpickr/flatpickr.min.js') }}"></script>

    <!-- Dashboard JS -->
    <script src="{{ asset('assets-admin/js/dashboard.js') }}"></script>