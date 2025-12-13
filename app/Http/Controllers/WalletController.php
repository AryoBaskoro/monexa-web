<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    /**
     * Menampilkan daftar dompet user.
     */
    public function index()
    {
        $wallets = Auth::user()->wallets()->orderBy('created_at', 'desc')->get();
        return view('wallets.index', compact('wallets'));
    }

    /**
     * Menampilkan form tambah dompet.
     */
    public function create()
    {
        return view('wallets.create');
    }

    /**
     * Menyimpan dompet baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:Bank,E-Wallet,Cash,Credit Card,Other',
            'balance' => 'required|numeric|min:0',
            'color' => 'nullable|string|max:7', // Hex color code
        ]);

        Wallet::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'type' => $request->type,
            'balance' => $request->balance,
            'color' => $request->color ?? '#6366f1', // Default indigo jika kosong
        ]);

        return redirect()->route('wallets.index')->with('success', 'Wallet created successfully!');
    }

    /**
     * Menampilkan form edit dompet.
     */
    public function edit(Wallet $wallet)
    {
        // Pastikan user hanya bisa edit dompet miliknya sendiri
        if ($wallet->user_id !== Auth::id()) {
            abort(403);
        }

        return view('wallets.edit', compact('wallet'));
    }

    /**
     * Update data dompet.
     */
    public function update(Request $request, Wallet $wallet)
    {
        if ($wallet->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:Bank,E-Wallet,Cash,Credit Card,Other',
            'balance' => 'required|numeric', // Boleh minus untuk update
            'color' => 'nullable|string|max:7',
        ]);

        $wallet->update($request->only(['name', 'type', 'balance', 'color']));

        return redirect()->route('wallets.index')->with('success', 'Wallet updated successfully!');
    }

    /**
     * Hapus dompet (Soft Delete).
     */
    public function destroy(Wallet $wallet)
    {
        if ($wallet->user_id !== Auth::id()) {
            abort(403);
        }

        // Opsional: Cek apakah saldo masih ada sebelum hapus?
        // Untuk sekarang kita izinkan hapus langsung.
        $wallet->delete();

        return redirect()->route('wallets.index')->with('success', 'Wallet deleted successfully!');
    }
}