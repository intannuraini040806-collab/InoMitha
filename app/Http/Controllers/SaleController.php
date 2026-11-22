<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    /**
     * Menampilkan daftar transaksi penjualan.
     */
    public function index(Request $request)
    {
        $search = $request->input('search', '');
        $status = $request->input('status', '');
        $dateFrom = $request->input('date_from', '');
        $dateTo = $request->input('date_to', '');

        $query = Sale::query()
            ->with([
                'customer',
                'user',
            ])
            ->withCount('items');

        /*
        |--------------------------------------------------------------------------
        | Pencarian
        |--------------------------------------------------------------------------
        */
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where(
                    'invoice_number',
                    'like',
                    "%{$search}%"
                )
                ->orWhereHas(
                    'customer',
                    function ($customerQuery) use ($search) {
                        $customerQuery
                            ->where(
                                'name',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'customer_code',
                                'like',
                                "%{$search}%"
                            );
                    }
                )
                ->orWhereHas(
                    'user',
                    function ($userQuery) use ($search) {
                        $userQuery->where(
                            'name',
                            'like',
                            "%{$search}%"
                        );
                    }
                );
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Filter Status
        |--------------------------------------------------------------------------
        */
        if ($status !== '') {
            $query->where('status', $status);
        }

        /*
        |--------------------------------------------------------------------------
        | Filter Tanggal
        |--------------------------------------------------------------------------
        */
        if ($dateFrom !== '') {
            $query->whereDate(
                'sale_date',
                '>=',
                $dateFrom
            );
        }

        if ($dateTo !== '') {
            $query->whereDate(
                'sale_date',
                '<=',
                $dateTo
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Daftar Transaksi
        |--------------------------------------------------------------------------
        */
        $sales = $query
            ->latest('sale_date')
            ->paginate(10)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Statistik Penjualan
        |--------------------------------------------------------------------------
        */
        $statisticsQuery = Sale::query();

        $totalTransactions = (clone $statisticsQuery)
            ->where('status', 'completed')
            ->count();

        $totalSales = (clone $statisticsQuery)
            ->where('status', 'completed')
            ->sum('total_amount');

        $todayTransactions = (clone $statisticsQuery)
            ->where('status', 'completed')
            ->whereDate('sale_date', today())
            ->count();

        $todaySales = (clone $statisticsQuery)
            ->where('status', 'completed')
            ->whereDate('sale_date', today())
            ->sum('total_amount');

        return view(
            'sales.index',
            compact(
                'sales',
                'totalTransactions',
                'totalSales',
                'todayTransactions',
                'todaySales',
                'search',
                'status',
                'dateFrom',
                'dateTo'
            )
        );
    }


    /**
     * Menampilkan form transaksi baru.
     */
    public function create()
    {
        $customers = Customer::query()
            ->orderBy('name')
            ->get();

        $products = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        $invoicePreview = $this->generateInvoiceNumber();

        return view(
            'sales.create',
            compact(
                'customers',
                'products',
                'invoicePreview'
            )
        );
    }


    /**
     * Menyimpan transaksi penjualan.
     */
    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Validasi Data Transaksi dan Pembayaran
        |--------------------------------------------------------------------------
        */
        $validated = $request->validate(
            [
                'customer_id' => [
                    'nullable',
                    'exists:customers,id',
                ],

                'sale_date' => [
                    'required',
                    'date',
                ],

                'products' => [
                    'required',
                    'array',
                    'min:1',
                ],

                'products.*.product_id' => [
                    'required',
                    'exists:products,id',
                ],

                'products.*.quantity' => [
                    'required',
                    'integer',
                    'min:1',
                ],

                'payment_method' => [
                    'required',
                    'in:cash,qris',
                ],

                'paid_amount' => [
                    'required_if:payment_method,cash',
                    'nullable',
                    'numeric',
                    'min:0',
                ],

                'qris_confirmed' => [
                    'accepted_if:payment_method,qris',
                ],
            ],
            [
                'sale_date.required' =>
                    'Tanggal transaksi wajib diisi.',

                'sale_date.date' =>
                    'Tanggal transaksi tidak valid.',

                'products.required' =>
                    'Minimal satu produk harus dipilih.',

                'products.array' =>
                    'Data produk tidak valid.',

                'products.min' =>
                    'Minimal satu produk harus dipilih.',

                'products.*.product_id.required' =>
                    'Produk wajib dipilih.',

                'products.*.product_id.exists' =>
                    'Produk yang dipilih tidak ditemukan.',

                'products.*.quantity.required' =>
                    'Jumlah produk wajib diisi.',

                'products.*.quantity.integer' =>
                    'Jumlah produk harus berupa angka bulat.',

                'products.*.quantity.min' =>
                    'Jumlah produk minimal 1.',

                'payment_method.required' =>
                    'Metode pembayaran wajib dipilih.',

                'payment_method.in' =>
                    'Metode pembayaran tidak valid.',

                'paid_amount.required_if' =>
                    'Uang yang diterima wajib diisi untuk pembayaran tunai.',

                'paid_amount.numeric' =>
                    'Uang yang diterima harus berupa angka.',

                'paid_amount.min' =>
                    'Uang yang diterima tidak boleh kurang dari nol.',

                'qris_confirmed.accepted_if' =>
                    'Pembayaran QRIS harus dikonfirmasi berhasil terlebih dahulu.',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Gabungkan Produk yang Sama
        |--------------------------------------------------------------------------
        */
        $items = collect($validated['products'])
            ->groupBy('product_id')
            ->map(function ($group, $productId) {
                return [
                    'product_id' => (int) $productId,
                    'quantity' => (int) $group->sum('quantity'),
                ];
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Proses Transaksi dalam Database Transaction
        |--------------------------------------------------------------------------
        */
        $sale = DB::transaction(
            function () use ($validated, $items, $request) {

                $userId = $request->user()->id;

                /*
                |--------------------------------------------------------------------------
                | Ambil dan Kunci Data Pelanggan
                |--------------------------------------------------------------------------
                */
                $customer = null;

                if (!empty($validated['customer_id'])) {
                    $customer = Customer::query()
                        ->lockForUpdate()
                        ->findOrFail($validated['customer_id']);
                }

                // Tentukan apakah pelanggan merupakan Member.
                $isMember = $customer
                    && $customer->membership_status === 'member';

                /*
                |--------------------------------------------------------------------------
                | Periksa Produk dan Hitung Subtotal
                |--------------------------------------------------------------------------
                |
                | Pada tahap ini stok belum dikurangi dan transaksi belum dibuat.
                | Semua produk dikunci agar stok tidak berubah saat diproses.
                |
                */
                $processedItems = [];
                $grandTotalCents = 0;

                foreach ($items as $item) {
                    $product = Product::query()
                        ->lockForUpdate()
                        ->findOrFail($item['product_id']);

                    // Pastikan produk masih aktif.
                    if (!$product->is_active) {
                        throw ValidationException::withMessages([
                            'products' =>
                                "Produk {$product->name} sedang tidak aktif.",
                        ]);
                    }

                    // Pastikan stok mencukupi.
                    if ($item['quantity'] > $product->stock) {
                        throw ValidationException::withMessages([
                            'products' =>
                                "Stok produk {$product->name} tidak mencukupi. "
                                . "Stok tersedia: {$product->stock}.",
                        ]);
                    }

                    // Harga selalu diambil dari database.
                    $unitPrice = round(
                        (float) $product->price,
                        2
                    );

                    $subtotal = round(
                        $unitPrice * $item['quantity'],
                        2
                    );

                    $subtotalCents = (int) round(
                        $subtotal * 100
                    );

                    $grandTotalCents += $subtotalCents;

                    $processedItems[] = [
                        'product' => $product,
                        'quantity' => $item['quantity'],
                        'unit_price' => $unitPrice,
                        'subtotal' => $subtotal,
                    ];
                }

                /*
                |--------------------------------------------------------------------------
                | Hitung Subtotal, Diskon Member, dan Total Pembayaran
                |--------------------------------------------------------------------------
                */
                $subtotalAmount = $grandTotalCents / 100;

                // Member mendapatkan diskon sebesar 5%.
                $discountCents = 0;

                if ($isMember) {
                    $discountCents = (int) round(
                        $grandTotalCents * 5 / 100
                    );
                }

                // Total setelah diskon.
                $totalCents = $grandTotalCents - $discountCents;

                $discountAmount = $discountCents / 100;
                $grandTotal = $totalCents / 100;

                /*
                |--------------------------------------------------------------------------
                | Hitung Poin Member
                |--------------------------------------------------------------------------
                |
                | Setiap Rp10.000 setelah diskon mendapatkan 1 poin.
                | Non-Member tidak mendapatkan poin.
                |
                */
                $pointsEarned = 0;

                if ($isMember) {
                    $pointsEarned = (int) floor(
                        $totalCents / 1000000
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | Validasi Pembayaran
                |--------------------------------------------------------------------------
                */
                $paymentMethod = $validated['payment_method'];

                $paidAmount = 0;
                $changeAmount = 0;

                if ($paymentMethod === 'cash') {

                    // Uang yang diterima dari pelanggan.
                    $paidAmount = round(
                        (float) $validated['paid_amount'],
                        2
                    );

                    $paidAmountCents = (int) round(
                        $paidAmount * 100
                    );

                    // Tolak pembayaran apabila uang kurang.
                    if ($paidAmountCents < $totalCents) {
                        throw ValidationException::withMessages([
                            'paid_amount' =>
                                'Uang yang diterima masih kurang dari total pembayaran. '
                                . 'Total belanja: Rp'
                                . number_format($grandTotal, 0, ',', '.'),
                        ]);
                    }

                    // Hitung kembalian berdasarkan total setelah diskon.
                    $changeAmount = (
                        $paidAmountCents - $totalCents
                    ) / 100;
                }

                if ($paymentMethod === 'qris') {

                    // Konfirmasi QRIS sudah divalidasi sebelumnya.
                    // Nilai pembayaran dicatat sebesar total setelah diskon.
                    $paidAmount = $grandTotal;

                    // QRIS tidak memiliki kembalian.
                    $changeAmount = 0;
                }

                /*
                |--------------------------------------------------------------------------
                | Buat Transaksi Setelah Pembayaran Valid
                |--------------------------------------------------------------------------
                */
                $sale = Sale::create([
                    'invoice_number' =>
                        $this->generateInvoiceNumber(),

                    'customer_id' =>
                        $validated['customer_id'] ?? null,

                    'user_id' =>
                        $userId,

                    'sale_date' =>
                        $validated['sale_date'],

                    'subtotal_amount' =>
                        $subtotalAmount,

                    'discount_amount' =>
                        $discountAmount,

                    'total_amount' =>
                        $grandTotal,

                    'points_earned' =>
                        $pointsEarned,

                    'payment_method' =>
                        $paymentMethod,

                    'paid_amount' =>
                        $paidAmount,

                    'change_amount' =>
                        $changeAmount,

                    'status' =>
                        'completed',
                ]);

                /*
                |--------------------------------------------------------------------------
                | Simpan Detail Transaksi dan Kurangi Stok
                |--------------------------------------------------------------------------
                */
                foreach ($processedItems as $processedItem) {
                    $product = $processedItem['product'];

                    $quantity = $processedItem['quantity'];

                    // Simpan detail produk yang dijual.
                    SaleItem::create([
                        'sale_id' =>
                            $sale->id,

                        'product_id' =>
                            $product->id,

                        'quantity' =>
                            $quantity,

                        'unit_price' =>
                            $processedItem['unit_price'],

                        'subtotal' =>
                            $processedItem['subtotal'],
                    ]);

                    // Kurangi stok setelah pembayaran valid.
                    $product->decrement(
                        'stock',
                        $quantity
                    );

                    // Catat pergerakan stok keluar.
                    StockMovement::create([
                        'product_id' =>
                            $product->id,

                        'user_id' =>
                            $userId,

                        'sale_id' =>
                            $sale->id,

                        'movement_type' =>
                            'out',

                        'quantity' =>
                            $quantity,

                        'notes' =>
                            'Penjualan ' . $sale->invoice_number,
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | Tambahkan Poin ke Saldo Pelanggan
                |--------------------------------------------------------------------------
                |
                | Poin hanya ditambahkan untuk Member.
                | Proses ini berada dalam database transaction yang sama.
                |
                */
                if ($isMember && $pointsEarned > 0) {
                    $customer->increment(
                        'points_balance',
                        $pointsEarned
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | Catat Aktivitas Transaksi Penjualan
                |--------------------------------------------------------------------------
                */
                ActivityLog::create([
                    'user_id' => $userId,
                    'action' => 'create_sale',
                    'description' =>
                        $request->user()->name
                        . ' berhasil membuat transaksi '
                        . $sale->invoice_number
                        . ' dengan total pembayaran Rp'
                        . number_format($grandTotal, 0, ',', '.')
                        . ' melalui '
                        . strtoupper($paymentMethod)
                        . '.',
                ]);

                return $sale;
            }
        );

        /*
        |--------------------------------------------------------------------------
        | Redirect Setelah Transaksi Berhasil
        |--------------------------------------------------------------------------
        */
        return redirect()
            ->route('sales.show', $sale)
            ->with(
                'success',
                'Transaksi berhasil disimpan.'
            );
    }


    /**
     * Menampilkan detail transaksi.
     */
    public function show(Sale $sale)
    {
        // Admin dan Petugas dapat melihat seluruh transaksi.
        $sale->load([
            'customer',
            'user',
            'items.product.category',
        ]);

        return view(
            'sales.show',
            compact('sale')
        );
    }


    /**
     * Membatalkan transaksi penjualan.
     *
     * Transaksi tidak dihapus. Status diubah menjadi cancelled,
     * seluruh stok produk dikembalikan, dan poin transaksi dibatalkan.
     *
     * Mendukung request biasa dan Fetch/AJAX.
     */
    public function cancel(
        Request $request,
        Sale $sale
    ) {
        // Pembatalan transaksi hanya boleh dilakukan Admin.
        abort_unless(
            $request->user()->isAdmin(),
            403
        );

        /*
        |--------------------------------------------------------------------------
        | Cegah Pembatalan Berulang
        |--------------------------------------------------------------------------
        */
        if ($sale->status === 'cancelled') {
            if ($request->expectsJson()) {
                return response()->json(
                    [
                        'success' => false,
                        'message' =>
                            'Transaksi ini sudah dibatalkan sebelumnya.',
                    ],
                    422
                );
            }

            return redirect()
                ->route('sales.show', $sale)
                ->with(
                    'error',
                    'Transaksi ini sudah dibatalkan sebelumnya.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Hanya Transaksi Completed yang Dapat Dibatalkan
        |--------------------------------------------------------------------------
        */
        if ($sale->status !== 'completed') {
            if ($request->expectsJson()) {
                return response()->json(
                    [
                        'success' => false,
                        'message' =>
                            'Status transaksi tidak dapat dibatalkan.',
                    ],
                    422
                );
            }

            return redirect()
                ->route('sales.show', $sale)
                ->with(
                    'error',
                    'Status transaksi tidak dapat dibatalkan.'
                );
        }

        DB::transaction(
            function () use ($sale, $request) {

                /*
                |--------------------------------------------------------------------------
                | Kunci Transaksi
                |--------------------------------------------------------------------------
                */
                $lockedSale = Sale::query()
                    ->lockForUpdate()
                    ->findOrFail($sale->id);

                /*
                |--------------------------------------------------------------------------
                | Cek Status Setelah Row Dikunci
                |--------------------------------------------------------------------------
                */
                if ($lockedSale->status !== 'completed') {
                    throw ValidationException::withMessages([
                        'sale' =>
                            'Transaksi sudah dibatalkan atau tidak dapat dibatalkan.',
                    ]);
                }

                $lockedSale->load('items');

                $userId = $request->user()->id;

                /*
                |--------------------------------------------------------------------------
                | Kembalikan Stok
                |--------------------------------------------------------------------------
                */
                foreach ($lockedSale->items as $item) {
                    $product = Product::query()
                        ->lockForUpdate()
                        ->findOrFail($item->product_id);

                    $product->increment(
                        'stock',
                        $item->quantity
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | Catat Stok Masuk Akibat Pembatalan
                    |--------------------------------------------------------------------------
                    */
                    StockMovement::create([
                        'product_id' =>
                            $product->id,

                        'user_id' =>
                            $userId,

                        'sale_id' =>
                            $lockedSale->id,

                        'movement_type' =>
                            'in',

                        'quantity' =>
                            $item->quantity,

                        'notes' =>
                            'Pengembalian stok karena pembatalan transaksi '
                            . $lockedSale->invoice_number,
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | Kurangi Poin Pelanggan Jika Transaksi Member
                |--------------------------------------------------------------------------
                |
                | Poin yang dikurangi mengikuti jumlah poin yang tersimpan
                | pada transaksi, bukan status Member pelanggan saat ini.
                |
                */
                if (
                    $lockedSale->customer_id
                    && $lockedSale->points_earned > 0
                ) {
                    $customer = Customer::query()
                        ->lockForUpdate()
                        ->find($lockedSale->customer_id);

                    if ($customer) {
                        $currentPoints = (int) $customer->points_balance;

                        $pointsToSubtract = (int) $lockedSale->points_earned;

                        // Pastikan saldo poin tidak menjadi negatif.
                        $customer->points_balance = max(
                            0,
                            $currentPoints - $pointsToSubtract
                        );

                        $customer->save();
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | Ubah Status Transaksi
                |--------------------------------------------------------------------------
                */
                $lockedSale->update([
                    'status' => 'cancelled',
                ]);

                /*
                |--------------------------------------------------------------------------
                | Catat Aktivitas Pembatalan Transaksi
                |--------------------------------------------------------------------------
                */
                ActivityLog::create([
                    'user_id' => $userId,
                    'action' => 'cancel_sale',
                    'description' =>
                        $request->user()->name
                        . ' membatalkan transaksi '
                        . $lockedSale->invoice_number
                        . ' dengan total Rp'
                        . number_format(
                            (float) $lockedSale->total_amount,
                            0,
                            ',',
                            '.'
                        )
                        . '. Stok produk telah dikembalikan dan poin disesuaikan.',
                ]);
            }
        );

        /*
        |--------------------------------------------------------------------------
        | Respons untuk Fetch/AJAX
        |--------------------------------------------------------------------------
        */
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,

                'message' =>
                    'Transaksi berhasil dibatalkan, stok produk dikembalikan, dan poin transaksi telah disesuaikan.',

                'status' =>
                    'cancelled',

                'status_label' =>
                    'Dibatalkan',

                'invoice_number' =>
                    $sale->invoice_number,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Redirect Biasa
        |--------------------------------------------------------------------------
        */
        return redirect()
            ->route('sales.show', $sale)
            ->with(
                'success',
                'Transaksi berhasil dibatalkan, stok produk dikembalikan, dan poin transaksi telah disesuaikan.'
            );
    }


    /**
     * Membuat Nomor Invoice Otomatis.
     *
     * Format:
     * INV-YYYYMMDD-001
     */
    private function generateInvoiceNumber()
    {
        $date = now()->format('Ymd');

        $prefix = 'INV-' . $date . '-';

        $latestSale = Sale::query()
            ->where(
                'invoice_number',
                'like',
                $prefix . '%'
            )
            ->orderByDesc('id')
            ->first();

        $nextNumber = 1;

        if ($latestSale) {
            $lastNumber = (int) substr(
                $latestSale->invoice_number,
                -3
            );

            $nextNumber = $lastNumber + 1;
        }

        do {
            $invoiceNumber = $prefix
                . str_pad(
                    $nextNumber,
                    3,
                    '0',
                    STR_PAD_LEFT
                );

            $exists = Sale::where(
                'invoice_number',
                $invoiceNumber
            )->exists();

            $nextNumber++;
        } while ($exists);

        return $invoiceNumber;
    }
}
