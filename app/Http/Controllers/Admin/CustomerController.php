<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Menampilkan daftar pelanggan.
     */
    public function index(Request $request)
    {
        // Hanya mengambil akun dengan role customer.
        $query = User::role('customer')
            ->withCount('orders')
            ->latest();

        // Pencarian berdasarkan nama atau email.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Menampilkan 15 pelanggan per halaman.
        $customers = $query->paginate(15)->withQueryString();

        // Menghitung jumlah akun customer saja.
        $totalCustomers = User::role('customer')->count();

        return view('admin.customers.index', compact(
            'customers',
            'totalCustomers'
        ));
    }

    /**
     * Menampilkan detail pelanggan dan riwayat pesanan.
     */
    public function show(User $customer)
    {
        // Pastikan akun yang dibuka benar-benar customer.
        abort_unless($customer->hasRole('customer'), 404);

        $customer->load([
            'orders' => function ($query) {
                $query->latest();
            },
        ]);

        return view('admin.customers.show', compact('customer'));
    }
}