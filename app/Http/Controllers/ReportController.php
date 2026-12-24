<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Peta tab -> nama kategori di tabel category_menu.
     * Mau tambah tab baru? Cukup tambah satu baris di sini.
     */
    private const CATEGORY_MAP = [
        'food'    => ['Makanan', 'Minuman'],
        'carwash' => ['Carwash'],
        'storage' => ['Penitipan'],
    ];

    // Tarif PPN yang dipakai di POS (OrderController: subtotal * 0.11)
    private const PPN_RATE = 0.11;

    public function index(Request $request)
    {
        // Jika type tidak dikenal, kembali ke 'food'
        $type = array_key_exists($request->type, self::CATEGORY_MAP)
            ? $request->type
            : 'food';

        $categories      = self::CATEGORY_MAP[$type];
        $categoriesLower = array_map('strtolower', $categories);
        $isStorage       = $type === 'storage';

        $from = $request->from;
        $to   = $request->to;

        // Apakah user secara eksplisit memberi filter tanggal?
        $hasFilter = $request->filled('from') || $request->filled('to');

        $query = Order::with(['items.menu', 'items.category']);

        // ════════════════════════════════════════
        // FILTER TANGGAL UNTUK TABEL
        // Default: semua data (total keseluruhan) jika belum ada filter
        // ════════════════════════════════════════
        if ($from) {
            $query->where('created_at', '>=', Carbon::parse($from)->startOfDay());
        }

        if ($to) {
            $query->where('created_at', '<=', Carbon::parse($to)->endOfDay());
        }

        // Hanya order yang berisi item kategori tab aktif
        $query->whereHas('items.category', function ($q) use ($categories) {
            $q->whereIn('name_category', $categories);
        });

        $orders = $query->latest()->get();

        // ════════════════════════════════════════
        // DATA TABEL & STRUK
        //  - total        : total order (dipakai struk, sudah termasuk PPN)
        //  - total_sales  : penjualan item kategori tab ini (termasuk PPN 11%)
        //                   -> dasar yang sama dengan chart
        //  - total_item   : jumlah qty item kategori tab ini
        //  - in_tab       : penanda item milik kategori tab aktif
        // ════════════════════════════════════════
        $ordersJs = $orders->map(function ($order) use ($type, $categoriesLower) {
            $items = $order->items->map(function ($item) use ($categoriesLower) {
                $subtotal = (float) ($item->subtotal ?? ($item->price * $item->qty));

                return [
                    'name'         => $item->menu->name ?? '-',
                    'qty'          => (int) $item->qty,
                    'price'        => (float) $item->price,
                    'subtotal'     => $subtotal,
                    'subtotal_ppn' => round($subtotal * (1 + self::PPN_RATE)),
                    'in_tab'       => in_array(
                        strtolower($item->category->name_category ?? ''),
                        $categoriesLower,
                        true
                    ),
                ];
            });

            $tabItems = $items->where('in_tab', true);

            return [
                'id'            => $order->id,
                'order_code'    => $order->no_order,
                'customer'      => $order->name_customer,
                'table'         => $order->no_table,
                'payment'       => $order->payment_method,
                'date'          => $order->created_at->format('Y-m-d'),
                'time'          => $order->created_at->format('H:i'),
                'total'         => (float) $order->total,
                'total_sales'   => (float) $tabItems->sum('subtotal_ppn'),
                'total_item'    => (int) $tabItems->sum('qty'),
                'category_type' => $type,
                'items'         => $items->values(),
            ];
        })->values();

        // SUMMARY (dasar hitungan sama dengan kolom tabel & chart)
        $totalTransaction = $orders->count();
        $totalSales = $isStorage
            ? $ordersJs->sum('total_item')   // Penitipan: jumlah item
            : $ordersJs->sum('total_sales'); // Cafe & Carwash: nominal termasuk PPN

        // Keterangan periode agar mudah dibandingkan
        if ($hasFilter) {
            $periodLabel = 'Periode '
                . ($from ? Carbon::parse($from)->translatedFormat('d M Y') : 'awal')
                . ' – '
                . ($to ? Carbon::parse($to)->translatedFormat('d M Y') : 'sekarang');
            $chartPeriodLabel = 'sesuai filter tanggal';
        } else {
            $periodLabel = 'Semua data (total keseluruhan)';
            $chartPeriodLabel = 'tahun ' . now()->year;
        }

        // ════════════════════════════════════════
        // CHART PER BULAN
        // Default: semua bulan tahun ini
        // Jika ada filter from/to, chart ikut filter
        // ════════════════════════════════════════
        $chartFrom = $hasFilter ? $from : null;
        $chartTo   = $hasFilter ? $to : null;

        $chartFood    = $this->getMonthlyChartData(self::CATEGORY_MAP['food'], $chartFrom, $chartTo);
        $chartCarwash = $this->getMonthlyChartData(self::CATEGORY_MAP['carwash'], $chartFrom, $chartTo);
        // Penitipan: jumlah item (qty), bukan nominal
        $chartStorage = $this->getMonthlyChartData(self::CATEGORY_MAP['storage'], $chartFrom, $chartTo, 'qty');

        return view('report.index', [
            'orders'           => $orders,
            'ordersJs'         => $ordersJs,
            'chartFood'        => $chartFood,
            'chartCarwash'     => $chartCarwash,
            'chartStorage'     => $chartStorage,
            'totalTransaction' => $totalTransaction,
            'totalSales'       => $totalSales,
            'periodLabel'      => $periodLabel,
            'chartPeriodLabel' => $chartPeriodLabel,
            'type'             => $type,
            'from'             => $from,
            'to'               => $to,
            'hasFilter'        => $hasFilter,
        ]);
    }

    /**
     * @param string $metric 'subtotal' (nominal termasuk PPN) atau 'qty' (jumlah item)
     */
    private function getMonthlyChartData(array $categories, $from = null, $to = null, string $metric = 'subtotal')
    {
        $sumExpr = $metric === 'qty'
            ? 'SUM(order_items.qty)'
            : 'SUM(ROUND(order_items.subtotal * ' . (1 + self::PPN_RATE) . '))';

        $query = OrderItem::query()
            ->join('category_menu', 'category_menu.id', '=', 'order_items.category_menu_id')
            ->whereIn('category_menu.name_category', $categories);

        if ($from || $to) {
            if ($from) {
                $query->where('order_items.created_at', '>=', Carbon::parse($from)->startOfDay());
            }

            if ($to) {
                $query->where('order_items.created_at', '<=', Carbon::parse($to)->endOfDay());
            }
        } else {
            $query->whereYear('order_items.created_at', now()->year);
        }

        $monthly = $query
            ->selectRaw("MONTH(order_items.created_at) as month, {$sumExpr} as total")
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $chartData = [];

        for ($i = 1; $i <= 12; $i++) {
            $found = $monthly->firstWhere('month', $i);

            $chartData[] = [
                'month' => Carbon::create()->month($i)->translatedFormat('M'),
                'total' => $found ? (int) $found->total : 0,
            ];
        }

        return $chartData;
    }
}