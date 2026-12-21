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

    // ID kategori Penitipan (dipakai untuk menghitung total item)
    private const STORAGE_CATEGORY_ID = 4;

    public function index(Request $request)
    {
        // Jika type tidak dikenal, kembali ke 'food'
        $type = array_key_exists($request->type, self::CATEGORY_MAP)
            ? $request->type
            : 'food';

        $from = $request->from;
        $to   = $request->to;

        // Apakah user secara eksplisit memberi filter tanggal?
        $hasFilter = $request->filled('from') || $request->filled('to');

        $query = Order::with(['items.menu', 'items.category']);

        // ════════════════════════════════════════
        // FILTER TANGGAL UNTUK TABEL
        // Default: hari ini jika belum ada filter
        // ════════════════════════════════════════
        if (!$hasFilter) {
            $query->whereBetween('created_at', [
                now()->startOfDay(),
                now()->endOfDay(),
            ]);
        } else {
            if ($from) {
                $query->where('created_at', '>=', Carbon::parse($from)->startOfDay());
            }

            if ($to) {
                $query->where('created_at', '<=', Carbon::parse($to)->endOfDay());
            }
        }

        // Filter kategori sesuai tab aktif
        $query->whereHas('items.category', function ($q) use ($type) {
            $q->whereIn('name_category', self::CATEGORY_MAP[$type]);
        });

        $orders = $query->latest()->get();

        // SUMMARY
        $totalTransaction = $orders->count();
        // Tab Penitipan: jumlah item (qty). Tab lain: nominal rupiah.
        $totalSales = $type === 'storage'
            ? $orders->sum(fn ($o) => $o->items
                ->where('category_menu_id', self::STORAGE_CATEGORY_ID)
                ->sum('qty'))
            : $orders->sum('total');

        // TRANSFORM ORDERS UNTUK PRINT STRUK DI FE
        $ordersJs = $orders->map(function ($order) use ($type) {
            return [
                'id'            => $order->id,
                'order_code'    => $order->no_order,
                'customer'      => $order->name_customer,
                'table'         => $order->no_table,
                'payment'       => $order->payment_method,
                'date'          => $order->created_at->format('Y-m-d'),
                'time'          => $order->created_at->format('H:i'),
                'total'         => (float) $order->total,
                'total_item'    => (int) $order->items
                    ->where('category_menu_id', self::STORAGE_CATEGORY_ID)
                    ->sum('qty'),
                'category_type' => $type,
                'items' => $order->items->map(function ($item) {
                    return [
                        'name'        => $item->menu->name ?? '-',
                        'qty'         => $item->qty,
                        'price'       => (float) $item->price,
                        'category_id' => $item->category_menu_id,
                    ];
                })->values(),
            ];
        })->values();

        // ════════════════════════════════════════
        // CHART PER BULAN
        // Default: semua bulan tahun ini
        // Jika ada filter from/to, chart ikut filter
        // ════════════════════════════════════════
        $chartFrom = $hasFilter ? $from : null;
        $chartTo   = $hasFilter ? $to : null;

        $chartFood    = $this->getMonthlyChartData(self::CATEGORY_MAP['food'], $chartFrom, $chartTo);
        $chartCarwash = $this->getMonthlyChartData(self::CATEGORY_MAP['carwash'], $chartFrom, $chartTo);
        $chartStorage = $this->getMonthlyChartData(self::CATEGORY_MAP['storage'], $chartFrom, $chartTo);

        return view('report.index', [
            'orders'           => $orders,
            'ordersJs'         => $ordersJs,
            'chartFood'        => $chartFood,
            'chartCarwash'     => $chartCarwash,
            'chartStorage'     => $chartStorage,
            'totalTransaction' => $totalTransaction,
            'totalSales'       => $totalSales,
            'type'             => $type,
            'from'             => $from,
            'to'               => $to,
            'hasFilter'        => $hasFilter,
        ]);
    }

    private function getMonthlyChartData(array $categories, $from = null, $to = null)
    {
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
            ->selectRaw('MONTH(order_items.created_at) as month, SUM(order_items.subtotal) as total')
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