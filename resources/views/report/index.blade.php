@include('header.head')

<body class="bg-[#F2F2F0] h-screen overflow-hidden">
    @include('header.sidebar')
    <div id="panelOverlay" onclick="closePanel()"></div>
    <div id="appWrapper" class="flex flex-col h-screen">
        @include('header.navbar')

        <div class="main-layout flex-1 overflow-y-auto p-4" style="height:calc(100vh - 56px)">

            <!-- Header -->
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-gray-900 text-lg">Laporan Penjualan</h2>
            </div>

            <!-- Tabs -->
            <div class="flex gap-2 mb-4 flex-wrap">
                <a href="{{ url('/reports') }}?type=food&from={{ $from }}&to={{ $to }}"
                    data-tab="food"
                    class="report-tab-btn {{ $type === 'food' ? 'tab-active' : 'bg-white text-gray-500' }} px-4 py-2 rounded-xl text-sm font-semibold">
                    🍽️ Cafe
                </a>
                <a href="{{ url('/reports') }}?type=carwash&from={{ $from }}&to={{ $to }}"
                    data-tab="carwash"
                    class="report-tab-btn {{ $type === 'carwash' ? 'tab-active' : 'bg-white text-gray-500' }} px-4 py-2 rounded-xl text-sm font-semibold">
                    🚗 Carwash
                </a>
                <a href="{{ url('/reports') }}?type=storage&from={{ $from }}&to={{ $to }}"
                    data-tab="storage"
                    class="report-tab-btn {{ $type === 'storage' ? 'tab-active' : 'bg-white text-gray-500' }} px-4 py-2 rounded-xl text-sm font-semibold">
                    📦 Penitipan
                </a>
            </div>

            <!-- Filter -->
            <form method="GET" action="{{ url('/reports') }}"
                class="bg-white rounded-2xl p-4 mb-4 flex flex-wrap items-end gap-3">

                <input type="hidden" name="type" value="{{ $type }}">

                <div>
                    <label class="text-xs text-gray-400 font-medium mb-1 block">
                        Dari Tanggal
                    </label>
                    <input type="date" name="from" value="{{ $from }}"
                        class="text-sm border border-gray-200 rounded-xl px-3 py-2">
                </div>

                <div>
                    <label class="text-xs text-gray-400 font-medium mb-1 block">
                        Sampai Tanggal
                    </label>
                    <input type="date" name="to" value="{{ $to }}"
                        class="text-sm border border-gray-200 rounded-xl px-3 py-2">
                </div>

                <button type="submit" class="px-4 py-2 bg-[#D4AF37] text-white rounded-xl text-sm font-semibold">
                    Terapkan
                </button>

                <a href="{{ url('/reports') }}?type={{ $type }}"
                    class="px-4 py-2 bg-gray-100 text-gray-600 rounded-xl text-sm font-semibold">
                    Reset
                </a>

            </form>

            <!-- Summary -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-4">
                <div class="bg-white rounded-2xl p-4">
                    <div class="text-xs text-gray-400 font-medium mb-1">Total Transaksi</div>
                    <div class="text-xl font-bold text-gray-900">
                        {{ $totalTransaction }}
                    </div>
                </div>
                <div class="bg-white rounded-2xl p-4 sm:col-span-2">
                    @if ($type === 'storage')
                        <div class="text-xs text-gray-400 font-medium mb-1">Total Item</div>
                        <div class="text-xl font-bold text-[#D4AF37]">
                            {{ number_format($totalSales, 0, ',', '.') }} item
                        </div>
                    @else
                        <div class="text-xs text-gray-400 font-medium mb-1">Total Penjualan</div>
                        <div class="text-xl font-bold text-[#D4AF37]">
                            Rp {{ number_format($totalSales, 0, ',', '.') }}
                        </div>
                    @endif
                    <div class="text-[10px] text-gray-400 mt-1">
                        {{ $periodLabel }}{{ $type === 'storage' ? '' : ' · termasuk PPN 11%' }}
                    </div>
                </div>
            </div>

            <!-- Chart: Makanan & Minuman -->
            <div id="chartFoodWrapper" class="bg-white rounded-2xl p-4 mb-4 {{ $type !== 'food' ? 'hidden' : '' }}">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm font-bold text-gray-900">Penjualan Makanan &amp; Minuman per Bulan (termasuk PPN)
                        <span class="text-xs font-normal text-gray-400">· {{ $chartPeriodLabel }}</span></span>
                    <span class="flex items-center gap-1.5 text-xs text-gray-500">
                        <span class="w-2.5 h-2.5 rounded-sm bg-[#D4AF37]"></span> Total / bulan
                    </span>
                </div>
                <div style="position: relative; width: 100%; height: 260px;">
                    <canvas id="chartFood"></canvas>
                </div>
            </div>

            <!-- Chart: Carwash -->
            <div id="chartCarwashWrapper"
                class="bg-white rounded-2xl p-4 mb-4 {{ $type !== 'carwash' ? 'hidden' : '' }}">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm font-bold text-gray-900">Penjualan Carwash per Bulan (termasuk PPN)
                        <span class="text-xs font-normal text-gray-400">· {{ $chartPeriodLabel }}</span></span>
                    <span class="flex items-center gap-1.5 text-xs text-gray-500">
                        <span class="w-2.5 h-2.5 rounded-sm bg-[#D85A30]"></span> Total / bulan
                    </span>
                </div>
                <div style="position: relative; width: 100%; height: 260px;">
                    <canvas id="chartCarwash"></canvas>
                </div>
            </div>

            <!-- Chart: Penitipan -->
            <div id="chartStorageWrapper"
                class="bg-white rounded-2xl p-4 mb-4 {{ $type !== 'storage' ? 'hidden' : '' }}">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm font-bold text-gray-900">Jumlah Item Penitipan per Bulan
                        <span class="text-xs font-normal text-gray-400">· {{ $chartPeriodLabel }}</span></span>
                    <span class="flex items-center gap-1.5 text-xs text-gray-500">
                        <span class="w-2.5 h-2.5 rounded-sm bg-[#378ADD]"></span> Item / bulan
                    </span>
                </div>
                <div style="position: relative; width: 100%; height: 260px;">
                    <canvas id="chartStorage"></canvas>
                </div>
            </div>

            <!-- Search -->
            <div class="mb-3 flex justify-end">
                <div class="relative w-full max-w-xs">

                    <svg class="w-4 h-4 text-gray-300 absolute left-3 top-1/2 -translate-y-1/2" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                    </svg>

                    <input type="text" id="searchOrder" placeholder="Cari Menu..." oninput="filterTable()"
                        class="w-full text-sm border border-gray-200 rounded-xl pl-9 pr-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/30 focus:border-[#D4AF37] transition-all">

                </div>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-2xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table id="reportTable" class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50 text-gray-400 text-xs font-semibold">
                                <th class="text-left px-4 py-3 whitespace-nowrap">Tanggal</th>
                                <th class="text-left px-4 py-3 whitespace-nowrap">Order</th>
                                @if ($type === 'storage')
                                    <th class="text-left px-4 py-3 whitespace-nowrap">Menu</th>
                                @endif
                                <th class="text-center px-4 py-3 whitespace-nowrap">Meja</th>
                                <th class="text-left px-4 py-3 whitespace-nowrap">Pembayaran</th>
                                <th class="text-right px-4 py-3 whitespace-nowrap">
                                    {{ $type === 'storage' ? 'Total Item' : 'Total' }}
                                </th>
                                <th class="text-center px-4 py-3 whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="reportTableBody"></tbody>
                    </table>
                    <div class="flex items-center justify-between px-4 py-3 border-t border-gray-100 flex-wrap gap-2">
                        <div class="flex items-center gap-2">
                            <span class="text-xs text-gray-400">Tampilkan</span>
                            <select id="perPageSelect" onchange="changePerPage()"
                                class="text-xs border border-gray-200 rounded-lg px-2 py-1 bg-white text-gray-600 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/30 focus:border-[#D4AF37] transition-colors">
                                <option value="10">10</option>
                                <option value="30">30</option>
                                <option value="50">50</option>
                            </select>
                            <span class="text-xs text-gray-400" id="paginationInfo"></span>
                        </div>
                        <div class="flex items-center gap-1" id="paginationBtns"></div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <style>
        .report-tab-btn.tab-active {
            background-color: #D4AF37;
            color: #fff;
        }
    </style>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.js"></script>

    <script>
        // ════════════════════════════════════════
        // DATA UNTUK PRINT STRUK (sesuai tab/filter aktif)
        // ════════════════════════════════════════
        const ordersData = @json($ordersJs);

        // ════════════════════════════════════════
        // DATA CHART PER BULAN, MASING-MASING KATEGORI
        // format: [{ month: 'Jan', total: 0 }, ...]
        // ════════════════════════════════════════
        const monthlyFoodData = @json($chartFood);
        const monthlyCarwashData = @json($chartCarwash);
        const monthlyStorageData = @json($chartStorage);

        let chartFood, chartCarwash, chartStorage;

        let filteredOrders = [...ordersData];
        let currentPage = 1;
        let perPage = 10;

        const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

        function formatTanggal(dateStr) {
            const d = new Date(dateStr);
            return `${String(d.getDate()).padStart(2,'0')} ${monthNames[d.getMonth()]} ${d.getFullYear()}`;
        }

        function formatRp(n) {
            return 'Rp ' + Number(n).toLocaleString('id-ID');
        }

        // Kolom Layanan hanya tampil di tab Penitipan
        const showService = @json($type === 'storage');
        const colCount = showService ? 7 : 6;

        // Item yang masuk tab aktif (sudah ditandai `in_tab` dari controller)
        function menuItemsOf(o) {
            return (o.items || []).filter(i => i.in_tab);
        }

        // Isi kolom Menu = menu.name dari item
        function layananHtml(o) {
            return menuItemsOf(o)
                .map(i => `<div>${i.name} <span class="text-xs text-gray-400">×${i.qty}</span></div>`)
                .join('') || '-';
        }

        // ════════════════════════════════════════
        // SEARCH & PAGINATION
        // ════════════════════════════════════════
        function filterTable() {
            const keyword = document.getElementById('searchOrder').value.trim().toLowerCase();
            filteredOrders = ordersData.filter(o =>
                (o.order_code || '').toLowerCase().includes(keyword) ||
                menuItemsOf(o).some(i => (i.name || '').toLowerCase().includes(keyword))
            );
            currentPage = 1;
            renderTable();
        }

        function changePerPage() {
            perPage = parseInt(document.getElementById('perPageSelect').value);
            currentPage = 1;
            renderTable();
        }

        function renderTable() {
            const tbody = document.getElementById('reportTableBody');
            const total = filteredOrders.length;
            const start = (currentPage - 1) * perPage;
            const slice = filteredOrders.slice(start, start + perPage);

            tbody.innerHTML = '';

            if (slice.length === 0) {
                tbody.innerHTML = `<tr><td colspan="${colCount}" class="text-center py-10 text-gray-300">
            ${ordersData.length === 0 ? 'Tidak ada transaksi 📭' : 'Order tidak ditemukan 🔍'}
        </td></tr>`;
            } else {
                slice.forEach(o => {
                    const tr = document.createElement('tr');
                    tr.className = 'border-t border-gray-100';
                    tr.innerHTML = `
                <td class="px-4 py-3 whitespace-nowrap text-gray-600">
                    ${formatTanggal(o.date)}
                    <br>
                    <span class="text-xs text-gray-400">${o.time || ''}</span>
                </td>
                <td class="px-4 py-3 font-semibold text-gray-800">${o.order_code}</td>
                ${showService ? `<td class="px-4 py-3 text-gray-700">${layananHtml(o)}</td>` : ''}
                <td class="px-4 py-3 text-center text-gray-700">${o.table}</td>
                <td class="px-4 py-3 text-gray-700">${o.payment}</td>
                <td class="px-4 py-3 text-right font-bold text-[#D4AF37]">
                    ${showService ? (o.total_item + ' item') : formatRp(o.total_sales)}
                </td>
                <td class="px-4 py-3 text-center">
                    <button onclick="printReceipt(${o.id})"
                        class="px-3 py-1.5 bg-gray-50 hover:bg-gray-100 rounded-lg text-xs font-semibold text-gray-700">
                        🖨 Print
                    </button>
                </td>
            `;
                    tbody.appendChild(tr);
                });
            }

            document.getElementById('paginationInfo').textContent =
                total === 0 ? '' : `Menampilkan ${start + 1}–${Math.min(start + perPage, total)} dari ${total} data`;

            const container = document.getElementById('paginationBtns');
            container.innerHTML = '';
            const totalPages = Math.ceil(total / perPage);
            if (totalPages <= 1) return;

            const mkBtn = (label, page, disabled, active) => {
                const b = document.createElement('button');
                b.innerHTML = label;
                b.disabled = disabled;
                b.className =
                `px-3 py-1.5 rounded-lg text-xs font-medium border transition-colors
            ${active ? 'bg-[#D4AF37] text-white border-[#D4AF37]' : ''}
            ${disabled ? 'text-gray-300 border-gray-100 cursor-default' : ''}
            ${!active && !disabled ? 'text-gray-500 border-gray-200 hover:border-[#D4AF37] hover:text-[#D4AF37]' : ''}`;
                if (!disabled && !active) b.onclick = () => {
                    currentPage = page;
                    renderTable();
                };
                return b;
            };

            container.appendChild(mkBtn('&#8249;', currentPage - 1, currentPage === 1, false));
            for (let p = 1; p <= totalPages; p++) container.appendChild(mkBtn(p, p, false, p === currentPage));
            container.appendChild(mkBtn('&#8250;', currentPage + 1, currentPage === totalPages, false));
        }

        // ════════════════════════════════════════
        // CHARTS
        // ════════════════════════════════════════
        function renderCharts() {
            chartFood = new Chart(document.getElementById('chartFood'), {
                type: 'bar',
                data: {
                    labels: monthlyFoodData.map(d => d.month),
                    datasets: [{
                        label: 'Makanan & Minuman',
                        data: monthlyFoodData.map(d => d.total),
                        backgroundColor: '#D4AF37',
                        borderRadius: 4
                    }]
                },
                options: chartOptions()
            });

            chartCarwash = new Chart(document.getElementById('chartCarwash'), {
                type: 'bar',
                data: {
                    labels: monthlyCarwashData.map(d => d.month),
                    datasets: [{
                        label: 'Carwash',
                        data: monthlyCarwashData.map(d => d.total),
                        backgroundColor: '#D85A30',
                        borderRadius: 4
                    }]
                },
                options: chartOptions()
            });

            chartStorage = new Chart(document.getElementById('chartStorage'), {
                type: 'bar',
                data: {
                    labels: monthlyStorageData.map(d => d.month),
                    datasets: [{
                        label: 'Item Penitipan',
                        data: monthlyStorageData.map(d => d.total),
                        backgroundColor: '#378ADD',
                        borderRadius: 4
                    }]
                },
                options: chartOptions('item')
            });
        }

        // unit: 'rupiah' (default) atau 'item'
        function chartOptions(unit = 'rupiah') {
            const isItem = unit === 'item';
            return {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => isItem ?
                                ctx.dataset.label + ': ' + ctx.parsed.y.toLocaleString('id-ID') + ' item' :
                                ctx.dataset.label + ': Rp ' + ctx.parsed.y.toLocaleString('id-ID')
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: {
                            autoSkip: false
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: isItem ? {
                            precision: 0
                        } : {
                            callback: (v) => 'Rp ' + (v / 1000000).toLocaleString('id-ID') + 'jt'
                        }
                    }
                }
            };
        }

        // ════════════════════════════════════════
        // PRINT STRUK
        // ════════════════════════════════════════
        function printReceipt(orderId) {
            const o = ordersData.find(x => x.id === orderId);
            if (!o) return;

            const esc = (str) => String(str ?? '').replace(/[&<>"']/g, c => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            } [c]));

            const paymentMap = {
                cash: 'Cash',
                card: 'Card',
                qris: 'QRIS'
            };
            const paymentLabel = paymentMap[(o.payment || '').toLowerCase()] || o.payment || '-';

            const items = o.items || [];
            const subtotal = items.reduce((s, i) => s + i.price * i.qty, 0);
            const total = Number(o.total) || subtotal;
            const ppn = Math.max(0, total - subtotal); // selisih total tersimpan & subtotal = PPN
            const totalQty = items.reduce((s, i) => s + i.qty, 0);

            const dateObj = new Date(o.date + 'T' + (o.time || '00:00'));
            const dateStr = dateObj.toLocaleDateString('id-ID', {
                day: '2-digit',
                month: 'long',
                year: 'numeric'
            });
            const timeStr = dateObj.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit'
            });

            const css = `
                @page { size: 80mm auto; margin: 0; }
                html, body { width: 80mm; margin: 0; padding: 0; background: white; }
                body { font-family: Arial, Helvetica, sans-serif; color: #333; font-size: 11px; }
                .receipt { width: 80mm; padding: 8px; box-sizing: border-box; }
                .receipt.customer { page-break-after: always; break-after: page; }
                .header { text-align: center; }
                .store-name { font-size: 20px; font-weight: 700; margin-bottom: 4px; }
                .store-address, .store-phone { font-size: 11px; line-height: 1.4; }
                .store-phone { margin-top: 4px; }
                .kitchen-title { font-size: 16px; font-weight: 800; letter-spacing: 1px; margin-top: 6px; }
                .divider { border-top: 1px solid #ddd; margin: 10px 0; }
                .divider.dashed { border-top: 1px dashed #333; }
                .info-table, .summary-table { width: 100%; border-collapse: collapse; }
                .info-table td, .summary-table td { padding: 2px 0; font-size: 11px; }
                .right { text-align: right; }
                .item-row { margin-bottom: 8px; }
                .item-header { display: grid; grid-template-columns: 1fr auto auto; gap: 8px; align-items: start; }
                .item-title { font-size: 13px; font-weight: 600; }
                .item-qty { font-size: 12px; }
                .item-price { text-align: right; font-size: 12px; font-weight: 600; }
                .item-detail { margin-top: 2px; margin-left: 12px; font-size: 10px; color: #777; }
                .grand-total td { font-size: 15px; font-weight: 700; padding-top: 8px; }
                .footer { text-align: center; font-size: 11px; line-height: 1.6; margin-top: 10px; }

                /* khusus struk dapur */
                .k-item { display: flex; gap: 10px; align-items: flex-start; margin-bottom: 8px; }
                .k-qty { font-size: 18px; font-weight: 800; min-width: 34px; }
                .k-name { font-size: 15px; font-weight: 700; line-height: 1.3; }
                .k-table { font-size: 18px; font-weight: 800; }

                /* garis & jarak sobek */
                .tear {
                    margin: 22px 0 36px;
                    border-top: 2px dashed #333;
                    padding-top: 4px;
                    text-align: center;
                    font-size: 10px;
                    color: #555;
                    letter-spacing: 1px;
                }
                .receipt.kitchen { padding-bottom: 40px; }
            `;

            // ===== STRUK CUSTOMER =====
            const customerReceipt = `
                <div class="receipt customer">
                    <div class="header">
                        <div class="store-name">GG Cafe & Carwash</div>
                        <div class="store-address">Nanga Pinoh, Kalimantan Barat</div>
                        <div class="store-phone">+62 812 3456 7890</div>
                    </div>
                    <div class="divider"></div>

                    <table class="info-table">
                        <tr><td>${dateStr}</td><td class="right">${timeStr}</td></tr>
                        <tr><td>Receipt Number</td><td class="right">#${esc(o.order_code)}</td></tr>
                        <tr><td>Table</td><td class="right">${esc(o.table)}</td></tr>
                        <tr><td>Payment</td><td class="right">${esc(paymentLabel)}</td></tr>
                    </table>

                    <div class="divider"></div>

                    ${items.map(item => `
                        <div class="item-row">
                            <div class="item-header">
                                <div class="item-title">${esc(item.name)}</div>
                                <div class="item-qty">x${item.qty}</div>
                                <div class="item-price">Rp ${(item.qty * item.price).toLocaleString('id-ID')}</div>
                            </div>
                            <div class="item-detail">@ Rp ${Number(item.price).toLocaleString('id-ID')}</div>
                        </div>
                    `).join('')}

                    <div class="divider"></div>

                    <table class="summary-table">
                        <tr><td>Subtotal</td><td class="right">Rp ${subtotal.toLocaleString('id-ID')}</td></tr>
                        ${ppn > 0 ? `<tr><td>PPN (11%)</td><td class="right">Rp ${ppn.toLocaleString('id-ID')}</td></tr>` : ''}
                        <tr class="grand-total"><td>Total</td><td class="right">Rp ${total.toLocaleString('id-ID')}</td></tr>
                    </table>

                    <div class="divider"></div>

                    <div class="footer">
                        <div>Terima Kasih</div>
                        <div>Selamat Menikmati</div>
                    </div>

                    <div class="tear">✂ sobek di sini ✂</div>
                </div>`;

            // ===== STRUK DAPUR (tanpa nominal) =====
            const kitchenReceipt = `
                <div class="receipt kitchen">
                    <div class="header">
                        <div class="store-name">GG Cafe & Carwash</div>
                        <div class="kitchen-title">** STRUK DAPUR **</div>
                    </div>
                    <div class="divider"></div>

                    <table class="info-table">
                        <tr><td>${dateStr}</td><td class="right">${timeStr}</td></tr>
                        <tr><td>Receipt Number</td><td class="right">#${esc(o.order_code)}</td></tr>
                        <tr><td>Table</td><td class="right k-table">${esc(o.table)}</td></tr>
                        <tr><td>Payment</td><td class="right">${esc(paymentLabel)}</td></tr>
                    </table>

                    <div class="divider dashed"></div>

                    ${items.map(item => `
                        <div class="k-item">
                            <div class="k-qty">${item.qty}x</div>
                            <div class="k-name">${esc(item.name)}</div>
                        </div>
                    `).join('')}

                    <div class="divider dashed"></div>
                    <div class="footer">
                        <div>Total item: ${totalQty}</div>
                    </div>

                    <div class="tear">✂ sobek di sini ✂</div>
                </div>`;

            const win = window.open('', '', 'width=350,height=600');
            win.document.write(`
                <html>
                <head>
                    <title>Struk</title>
                    <style>${css}</style>
                </head>
                <body>
                    ${customerReceipt}
                    ${kitchenReceipt}
                </body>
                </html>
            `);
            win.document.close();
            win.focus();
            win.print();
        }

        // ════════════════════════════════════════
        // INIT
        // ════════════════════════════════════════
        renderCharts();
        renderTable();
    </script>


    @include('footer.footer')