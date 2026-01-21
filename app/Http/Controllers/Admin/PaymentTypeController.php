<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentType;
use Illuminate\Http\Request;

class PaymentTypeController extends Controller
{
    /**
     * Menampilkan daftar tipe pembayaran
     */
    public function index()
    {
        $paymentTypes = PaymentType::orderBy('nama')->get();
        return view('admin.payment-types.index', compact('paymentTypes'));
    }

    /**
     * Menampilkan form tambah tipe pembayaran
     */
    public function create()
    {
        return view('admin.payment-types.create');
    }

    /**
     * Menyimpan data tipe pembayaran
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100|unique:payment_types,nama',
        ]);

        PaymentType::create([
            'nama' => $request->nama,
        ]);

        return redirect()
            ->route('admin.payment-types.index')
            ->with('success', 'Tipe pembayaran berhasil ditambahkan');
    }

    /**
     * Menampilkan form edit tipe pembayaran
     */
    public function edit(PaymentType $paymentType)
    {
        return view('admin.payment-types.edit', compact('paymentType'));
    }

    /**
     * Memperbarui data tipe pembayaran
     */
    public function update(Request $request, PaymentType $paymentType)
    {
        $request->validate([
            'nama' => 'required|string|max:100|unique:payment_types,nama,' . $paymentType->id,
        ]);

        $paymentType->update([
            'nama' => $request->nama,
        ]);

        return redirect()
            ->route('admin.payment-types.index')
            ->with('success', 'Tipe pembayaran berhasil diperbarui');
    }

    /**
     * Menghapus tipe pembayaran
     */
    public function destroy(PaymentType $paymentType)
    {
        $paymentType->delete();

        return redirect()
            ->route('admin.payment-types.index')
            ->with('success', 'Tipe pembayaran berhasil dihapus');
    }
}
