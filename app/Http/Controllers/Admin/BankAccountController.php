<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use Illuminate\Http\Request;

class BankAccountController extends Controller
{
    public function index()
    {
        $bankAccounts = BankAccount::orderByDesc('is_active')
            ->orderBy('bank_name')
            ->paginate(15);

        $activeCount = BankAccount::where('is_active', true)->count();
        $totalCount = BankAccount::count();

        return view('admin.bank-accounts.index', compact('bankAccounts', 'activeCount', 'totalCount'));
    }

    public function create()
    {
        return view('admin.bank-accounts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bank_name' => ['required', 'string', 'max:100'],
            'account_name' => ['required', 'string', 'max:255'],
            'account_number' => ['required', 'string', 'max:50'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'bank_name.required' => 'Nama bank wajib diisi (contoh: BCA, Mandiri, BRI).',
            'account_name.required' => 'Nama pemilik rekening wajib diisi.',
            'account_number.required' => 'Nomor rekening wajib diisi.',
        ]);

        BankAccount::create([
            'bank_name' => strtoupper(trim($validated['bank_name'])),
            'account_name' => trim($validated['account_name']),
            'account_number' => trim($validated['account_number']),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.bank-accounts.index')
            ->with('success', 'Rekening bank baru berhasil ditambahkan.');
    }

    public function edit(BankAccount $bankAccount)
    {
        return view('admin.bank-accounts.edit', compact('bankAccount'));
    }

    public function update(Request $request, BankAccount $bankAccount)
    {
        $validated = $request->validate([
            'bank_name' => ['required', 'string', 'max:100'],
            'account_name' => ['required', 'string', 'max:255'],
            'account_number' => ['required', 'string', 'max:50'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'bank_name.required' => 'Nama bank wajib diisi.',
            'account_name.required' => 'Nama pemilik rekening wajib diisi.',
            'account_number.required' => 'Nomor rekening wajib diisi.',
        ]);

        $bankAccount->update([
            'bank_name' => strtoupper(trim($validated['bank_name'])),
            'account_name' => trim($validated['account_name']),
            'account_number' => trim($validated['account_number']),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.bank-accounts.index')
            ->with('success', "Rekening {$bankAccount->bank_name} berhasil diperbarui.");
    }

    public function destroy(BankAccount $bankAccount)
    {
        $hasPayments = $bankAccount->payments()->exists();

        // Ensure deactivated and soft deleted so historical records stay intact
        $bankAccount->update(['is_active' => false]);
        $bankAccount->delete();

        if ($hasPayments) {
            return redirect()->route('admin.bank-accounts.index')
                ->with('success', "Rekening {$bankAccount->bank_name} berhasil dinonaktifkan dan diarsipkan (soft delete). Histori transaksi lama yang menggunakan rekening ini tetap terjaga.");
        }

        return redirect()->route('admin.bank-accounts.index')
            ->with('success', "Rekening {$bankAccount->bank_name} berhasil dihapus.");
    }

    public function toggleActive(BankAccount $bankAccount)
    {
        $bankAccount->update([
            'is_active' => !$bankAccount->is_active,
        ]);

        $statusText = $bankAccount->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.bank-accounts.index')
            ->with('success', "Rekening {$bankAccount->bank_name} ({$bankAccount->account_number}) berhasil {$statusText}.");
    }
}
