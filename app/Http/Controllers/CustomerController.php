<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    /**
     * Menampilkan daftar pelanggan.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search'));

        $customers = Customer::query()
            ->withCount([
                'sales as completed_sales_count' => function ($query) {
                    $query->where('status', 'completed');
                },
            ])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query
                        ->where('customer_code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalCustomers = Customer::count();

        $totalMembers = Customer::where(
            'membership_status',
            'member'
        )->count();

        $totalNonMembers = Customer::where(
            'membership_status',
            'non_member'
        )->count();

        return view('customers.index', compact(
            'customers',
            'search',
            'totalCustomers',
            'totalMembers',
            'totalNonMembers'
        ));
    }

    /**
     * Form tambah pelanggan.
     */
    public function create()
    {
        return view('customers.create');
    }

    /**
     * Menyimpan pelanggan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'membership_status' => [
                'sometimes',
                Rule::in(['member', 'non_member']),
            ],
        ], [
            'name.required' => 'Nama pelanggan wajib diisi.',
            'name.max' => 'Nama pelanggan maksimal 255 karakter.',
            'phone.max' => 'Nomor telepon maksimal 30 karakter.',
            'email.email' => 'Format email pelanggan tidak valid.',
            'email.max' => 'Email pelanggan maksimal 255 karakter.',
            'address.max' => 'Alamat maksimal 1000 karakter.',
            'membership_status.in' => 'Status pelanggan tidak valid.',
        ]);

        $validated['customer_code'] = $this->generateCustomerCode();

        $validated['membership_status'] =
            $validated['membership_status'] ?? 'non_member';

        Customer::create($validated);

        return redirect()
            ->route('customers.index')
            ->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail pelanggan dan riwayat transaksi.
     */
    public function show(Customer $customer)
    {
        $customer->load([
            'sales' => function ($query) {
                $query
                    ->withCount('items')
                    ->latest('sale_date');
            },
        ]);

        $completedSales = $customer->sales->where(
            'status',
            'completed'
        );

        $totalTransactions = $completedSales->count();

        $totalPurchases = $completedSales->sum('total_amount');

        $averagePurchase = $totalTransactions > 0
            ? $totalPurchases / $totalTransactions
            : 0;

        return view('customers.show', compact(
            'customer',
            'totalTransactions',
            'totalPurchases',
            'averagePurchase'
        ));
    }

    /**
     * Form edit pelanggan.
     */
    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    /**
     * Memperbarui data pelanggan.
     */
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'customer_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('customers', 'customer_code')
                    ->ignore($customer->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'membership_status' => [
                'sometimes',
                Rule::in(['member', 'non_member']),
            ],
        ], [
            'customer_code.required' => 'Kode pelanggan wajib diisi.',
            'customer_code.unique' => 'Kode pelanggan sudah digunakan.',
            'name.required' => 'Nama pelanggan wajib diisi.',
            'phone.max' => 'Nomor telepon maksimal 30 karakter.',
            'email.email' => 'Format email pelanggan tidak valid.',
            'address.max' => 'Alamat maksimal 1000 karakter.',
            'membership_status.in' => 'Status pelanggan tidak valid.',
        ]);

        $customer->update($validated);

        return redirect()
            ->route('customers.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    /**
     * Menghapus pelanggan.
     *
     * Pelanggan yang sudah memiliki transaksi tidak boleh dihapus
     * agar riwayat transaksi tetap terhubung dengan profilnya.
     */
    public function destroy(Customer $customer)
    {
        if ($customer->sales()->exists()) {
            return redirect()
                ->route('customers.index')
                ->withErrors([
                    'customer' => 'Pelanggan tidak dapat dihapus karena sudah memiliki riwayat transaksi.',
                ]);
        }

        $customer->delete();

        return redirect()
            ->route('customers.index')
            ->with('success', 'Data pelanggan berhasil dihapus.');
    }

    /**
     * Membuat kode pelanggan otomatis.
     *
     * Contoh: CUST001, CUST002, CUST003.
     */
    private function generateCustomerCode(): string
    {
        $customerCodes = Customer::query()
            ->where('customer_code', 'like', 'CUST%')
            ->pluck('customer_code');

        $highestNumber = 0;

        foreach ($customerCodes as $code) {
            if (preg_match('/^CUST(\d+)$/', $code, $matches)) {
                $number = (int) $matches[1];

                if ($number > $highestNumber) {
                    $highestNumber = $number;
                }
            }
        }

        $nextNumber = $highestNumber + 1;

        do {
            $customerCode = 'CUST' . str_pad(
                $nextNumber,
                3,
                '0',
                STR_PAD_LEFT
            );

            $exists = Customer::query()
                ->where('customer_code', $customerCode)
                ->exists();

            $nextNumber++;
        } while ($exists);

        return $customerCode;
    }
}
