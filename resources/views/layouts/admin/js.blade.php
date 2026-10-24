{{-- LOAD LIBRARY (Cukup 1x di awal) --}}
<script src="{{ asset('assets-admin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets-admin/libs/apexcharts/apexcharts.min.js') }}"></script>
<script src="{{ asset('assets-admin/libs/flatpickr/flatpickr.min.js') }}"></script>
<script src="{{ asset('assets-admin/js/dashboard.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // ==========================================
    // 1. HELPER: AMBIL BARIS TABEL VALID
    // ==========================================
    function getValidRows(table) {
        return Array.from(table.querySelectorAll('tbody tr')).filter(function (row) {
            return !row.querySelector('.empty-state') && 
                   row.id !== 'empty-row' && 
                   row.cells.length > 1;
        });
    }

    // ==========================================
    // 2. FUNGSI UTAMA: PENCARIAN TABEL
    // ==========================================
    function setupSearch(config) {
        const input = document.getElementById(config.input);
        const table = document.getElementById(config.table);
        const info = config.info ? document.getElementById(config.info) : null;

        if (!input || !table) return;

        const rows = getValidRows(table);
        // Cache teks baris tabel untuk performa pencarian yang lebih cepat
        const rowCache = rows.map(function (row) {
            return {
                element: row,
                text: row.textContent.toLowerCase()
            };
        });

        input.addEventListener('input', function () {
            const keyword = input.value.toLowerCase().trim();
            let visibleCount = 0;

            rowCache.forEach(function (item) {
                const matches = item.text.includes(keyword);
                item.element.style.display = matches ? '' : 'none';
                if (matches) visibleCount++;
            });

            if (info) {
                if (config.type === 'donat') {
                    info.textContent = 'Menampilkan ' + visibleCount + ' dari ' + rows.length + ' data donat';
                } else {
                    info.textContent = keyword 
                        ? 'Menampilkan ' + visibleCount + ' ' + config.type
                        : 'Total ' + rows.length + ' ' + config.type;
                }
            }
        });
    }

    // ==========================================
    // 3. FUNGSI UTAMA: EKSPOR CSV
    // ==========================================
    function setupExportCSV(config) {
        const button = document.getElementById(config.button);
        const table = document.getElementById(config.table);

        if (!button || !table) return;

        button.addEventListener('click', function () {
            const csvRows = [];

            // Ambil Header Tabel dari <thead>
            const headerCells = Array.from(table.querySelectorAll('thead th')).slice(0, config.columns);
            if (headerCells.length) {
                csvRows.push(headerCells.map(function (th) {
                    return th.innerText.trim();
                }));
            }

            // Ambil Baris Data yang Terlihat (Tidak tersembunyi karena pencarian)
            const visibleRows = getValidRows(table).filter(function (row) {
                return row.style.display !== 'none';
            });

            visibleRows.forEach(function (row) {
                const cells = Array.from(row.querySelectorAll('td')).slice(0, config.columns);
                const rowData = cells.map(function (cell, index) {
                    // Jika kolom merupakan gambar (misal foto donat)
                    if (config.imageColumn === index) {
                        const img = cell.querySelector('img');
                        return img ? img.alt : 'Tidak ada foto';
                    }
                    return cell.innerText.replace(/\s+/g, ' ').trim();
                });
                csvRows.push(rowData);
            });

            // Format menjadi Konten CSV
            const csvContent = '\uFEFF' + csvRows.map(function (row) {
                return row.map(function (val) {
                    return '"' + String(val).replace(/"/g, '""') + '"';
                }).join(',');
            }).join('\r\n');

            // Proses Unduh File
            const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');

            link.href = url;
            link.download = config.filename;
            document.body.appendChild(link);
            link.click();
            link.remove();

            setTimeout(function () {
                URL.revokeObjectURL(url);
            }, 1000);
        });
    }

    // ==========================================
    // 4. EVENT DELEGATION: KONFIRMASI HAPUS
    // ==========================================
    document.addEventListener('submit', function (event) {
        const form = event.target;
        const confirmMessages = {
            'form-hapus-pelanggan': 'Yakin ingin menghapus data pelanggan ini?',
            'form-hapus-kategori': 'Apakah kamu yakin ingin menghapus kategori ini?'
        };

        for (const className in confirmMessages) {
            if (form.classList.contains(className)) {
                if (!confirm(confirmMessages[className])) {
                    event.preventDefault();
                }
                break;
            }
        }
    });

    // ==========================================
    // 5. INISIALISASI SEMUA TABEL
    // ==========================================
    const tableConfigurations = [
        {
            type: 'pelanggan',
            input: 'search-pelanggan',
            table: 'table-pelanggan',
            info: 'customer-table-info',
            button: 'export-pelanggan',
            filename: 'data-pelanggan.csv',
            columns: 6
        },
        {
            type: 'donat',
            input: 'searchDonat',
            table: 'table-donat',
            info: 'donatCount',
            button: 'exportDonat',
            filename: 'data-donat.csv',
            columns: 5,
            imageColumn: 1
        },
        {
            type: 'kategori',
            input: 'search-kategori',
            table: 'table-kategori',
            info: 'category-table-info',
            button: 'export-kategori',
            filename: 'data-kategori.csv',
            columns: 3
        }
    ];

    // Jalankan fungsi pencarian dan ekspor untuk tiap tabel
    tableConfigurations.forEach(function (config) {
        setupSearch(config);
        setupExportCSV(config);
    });

});
</script>