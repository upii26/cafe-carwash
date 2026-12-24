<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;

class DashboardController extends Controller
{
  
public function index()
{
    $today = now()->toDateString();

    // ==========================================
    // FILTER KATEGORI MAKANAN & MINUMAN
    // ==========================================
    $foodCategories = ['Makanan', 'Minuman'];

    // ==========================================
    // STAT CARDS
    // ==========================================

    // Total Revenue hari ini
    $totalRevenue = Order::whereHas('items.category', function ($q) use ($foodCategories) {
        $q->whereIn('name_category', $foodCategories);
    })
        ->whereDate('created_at', $today)
        ->sum('total');

    // Total Pesanan hari ini
    $totalOrders = Order::whereHas('items.category', function ($q) use ($foodCategories) {
        $q->whereIn('name_category', $foodCategories);
    })
        ->whereDate('created_at', $today)
        ->count();

    // Rata-rata nilai pesanan
    $avgOrder = $totalOrders > 0
        ? round($totalRevenue / $totalOrders)
        : 0;

    // Target pendapatan
    $targetPendapatan = 1500000;

    $pctPendapatan = $targetPendapatan > 0
        ? min(100, ($totalRevenue / $targetPendapatan) * 100)
        : 0;

    // ==========================================
    // CHART PENDAPATAN 7 HARI TERAKHIR
    // ==========================================

    $weeklyChart = [];

    for ($i = 6; $i >= 0; $i--) {

        $date = now()->subDays($i);

        $total = Order::whereHas('items.category', function ($q) use ($foodCategories) {
            $q->whereIn('name_category', $foodCategories);
        })
            ->whereDate('created_at', $date->toDateString())
            ->sum('total');

        $weeklyChart[] = [
            'label' => $date->translatedFormat('D'),
            'total' => (int) $total,
            'date' => $date->toDateString(),
        ];
    }

    // ==========================================
    // PESANAN TERKINI
    // ==========================================

    $recentOrders = Order::with([
        'items.menu',
        'items.category'
    ])
        ->whereHas('items.category', function ($q) use ($foodCategories) {
            $q->whereIn('name_category', $foodCategories);
        })
        ->whereDate('created_at', $today)
        ->latest()
        ->take(5)
        ->get()
        ->map(function ($order) {

            return [
                'no_order' => $order->no_order,
                'no_table' => $order->no_table,

                'item_count' => $order->items->count(),

                'total' => (int) $order->total,

                'payment_method' => $order->payment_method,

                // Dipisahkan agar sesuai dengan JavaScript Blade
                'date' => $order->created_at->format('Y-m-d'),

                'time' => $order->created_at->format('H:i'),
            ];
        });

    // ==========================================
    // TOP MENU HARI INI
    // ==========================================

    $topMenus = OrderItem::query()
        ->join('category_menu', 'category_menu.id', '=', 'order_items.category_menu_id')
        ->join('menu', 'menu.id', '=', 'order_items.menu_id')
        ->whereIn('category_menu.name_category', $foodCategories)
        ->whereDate('order_items.created_at', $today)
        ->selectRaw('
            order_items.menu_id,
            menu.name,
            SUM(order_items.qty) as total_qty
        ')
        ->groupBy('order_items.menu_id', 'menu.name')
        ->orderByDesc('total_qty')
        ->take(5)
        ->get();

    // Jumlah tertinggi untuk progress bar
    $maxQty = $topMenus->max('total_qty') ?: 1;

    // ==========================================
    // RETURN DASHBOARD
    // ==========================================

    return view('dashboard', [

        'totalRevenue'     => $totalRevenue,
        'totalOrders'      => $totalOrders,
        'avgOrder'         => $avgOrder,

        'targetPendapatan' => $targetPendapatan,
        'pctPendapatan'    => $pctPendapatan,

        'weeklyChart'      => $weeklyChart,

        'recentOrders'     => $recentOrders,

        'topMenus'         => $topMenus,
        'maxQty'           => $maxQty,

    ]);
}




public function indexcarwash()
{
    $today = Carbon::today();
    $carwashCatId = 3;

    // Order ID yang mengandung item carwash
    $orderIdsCarwash = OrderItem::where('category_menu_id', $carwashCatId)
        ->pluck('order_id')
        ->unique();

    // 1. Pendapatan hari ini
    $pendapatanHariIni = OrderItem::where('category_menu_id', $carwashCatId)
        ->whereHas('order', fn ($q) => $q->whereDate('created_at', $today))
        ->sum('subtotal');

    // 2. Total kendaraan hari ini
    $totalHariIni = Order::whereIn('id', $orderIdsCarwash)
        ->whereDate('created_at', $today)
        ->count();

    // 3. Bar chart 7 hari terakhir
    $weeklyData = [];
    for ($i = 6; $i >= 0; $i--) {
        $date = Carbon::today()->subDays($i);
        $idsHariItu = OrderItem::where('category_menu_id', $carwashCatId)
            ->whereHas('order', fn ($q) => $q->whereDate('created_at', $date))
            ->pluck('order_id')
            ->unique();

        $weeklyData[] = [
            'label' => $date->locale('id')->isoFormat('ddd'),
            'count' => Order::whereIn('id', $idsHariItu)
                ->whereDate('created_at', $date)
                ->count(),
        ];
    }

    // 4. Tipe layanan hari ini
    $tipeLayanan = OrderItem::where('category_menu_id', $carwashCatId)
        ->whereHas('order', fn ($q) => $q->whereDate('created_at', $today))
        ->with('menu:id,name')
        ->get()
        ->groupBy('menu_id')
        ->map(fn ($items) => (object) [
            'name' => optional($items->first()->menu)->name ?? 'Layanan',
            'total' => $items->sum('qty'),
        ])
        ->values();

    $totalLayanan = $tipeLayanan->sum('total') ?: 1;

    // 5. Data tabel "Transaksi Carwash Terkini" (semua transaksi, terbaru di atas)
    //    Layanan & total dihitung dari item carwash saja,
    //    jadi tidak ikut terhitung PPN atau item kategori lain.
    $riwayatCarwash = Order::whereIn('id', $orderIdsCarwash)
        ->with(['items' => fn ($q) => $q
            ->where('category_menu_id', $carwashCatId)
            ->with('menu:id,name')])
        ->orderByDesc('created_at')
        ->get()
        ->map(fn ($order) => [
            'no_order' => $order->no_order,
            'layanan'  => $order->items
                ->map(fn ($i) => ($i->menu->name ?? 'Layanan') . ' ×' . $i->qty)
                ->implode(', '),
            'total'    => (float) $order->items->sum('subtotal'),
            'payment'  => $order->payment_method,
        ])
        ->values();

    // 6. Layanan terlaris hari ini
    $layananTerlaris = OrderItem::where('category_menu_id', $carwashCatId)
        ->whereHas('order', fn ($q) => $q->whereDate('created_at', $today))
        ->with('menu:id,name')
        ->get()
        ->groupBy('menu_id')
        ->map(fn ($items) => (object) [
            'name' => optional($items->first()->menu)->name ?? 'Layanan',
            'total_terjual' => $items->sum('qty'),
        ])
        ->sortByDesc('total_terjual')
        ->values();

    $maxTerjual = $layananTerlaris->max('total_terjual') ?: 1;

    return view('dashboard_carwash', compact(
        'pendapatanHariIni',
        'totalHariIni',
        'weeklyData',
        'tipeLayanan',
        'totalLayanan',
        'riwayatCarwash',
        'layananTerlaris',
        'maxTerjual'
    ));
}

public function Indexfood()
{
    $today = Carbon::today();
    $storageCatId = 4; // category_id Penitipan

    // Semua item penitipan hari ini (dipakai untuk pendapatan & total item)
    $itemsHariIni = OrderItem::where('category_menu_id', $storageCatId)
        ->whereHas('order', fn ($q) => $q->whereDate('created_at', $today))
        ->get();

    // 1. Pendapatan hari ini (hanya item penitipan, tanpa PPN)
    $pendapatanHariIni = $itemsHariIni->sum('subtotal');

    // 2. Total item penitipan hari ini (jumlah qty)
    $totalPenitipan = $itemsHariIni->sum('qty');

    // 3. Jumlah transaksi penitipan hari ini
    $totalHariIni = $itemsHariIni->pluck('order_id')->unique()->count();

    // 4. Bar chart 7 hari terakhir (jumlah transaksi penitipan per hari)
    $weeklyData = [];
    for ($i = 6; $i >= 0; $i--) {
        $date = Carbon::today()->subDays($i);

        $weeklyData[] = [
            'label' => $date->locale('id')->isoFormat('ddd'),
            'count' => OrderItem::where('category_menu_id', $storageCatId)
                ->whereHas('order', fn ($q) => $q->whereDate('created_at', $date))
                ->distinct()
                ->count('order_id'),
        ];
    }

    // 5. Data tabel "Penitipan Terakhir" (semua transaksi, terbaru di atas)
    //    Layanan & total dihitung dari item penitipan saja,
    //    jadi tidak ikut terhitung PPN atau item kategori lain.
    $riwayatPenitipan = Order::whereHas('items', fn ($q) => $q->where('category_menu_id', $storageCatId))
        ->with(['items' => fn ($q) => $q
            ->where('category_menu_id', $storageCatId)
            ->with('menu:id,name')])
        ->latest()
        ->get()
        ->map(fn ($order) => [
            'no_order' => $order->no_order,
            'date'     => $order->created_at->format('Y-m-d'),
            'time'     => $order->created_at->format('H:i'),
            'layanan'  => $order->items
                ->map(fn ($i) => ($i->menu->name ?? 'Layanan') . ' ×' . $i->qty)
                ->implode(', '),
            'total'    => (float) $order->items->sum('subtotal'),
            'payment'  => $order->payment_method,
        ])
        ->values();

    // 6. Menu terlaris di kategori penitipan (semua waktu, top 5)
    $layananTerlaris = OrderItem::where('category_menu_id', $storageCatId)
        ->selectRaw('menu_id, SUM(qty) as total_terjual')
        ->groupBy('menu_id')
        ->orderByDesc('total_terjual')
        ->limit(5)
        ->with('menu:id,name')
        ->get()
        ->map(fn ($row) => (object) [
            'name'          => optional($row->menu)->name ?? 'Layanan',
            'total_terjual' => (int) $row->total_terjual,
        ]);

    $maxTerjual = $layananTerlaris->max('total_terjual') ?: 1;

    return view('dashboard_food', compact(
        'pendapatanHariIni',
        'totalPenitipan',
        'totalHariIni',
        'weeklyData',
        'riwayatPenitipan',
        'layananTerlaris',
        'maxTerjual'
    ));
}

    
}
