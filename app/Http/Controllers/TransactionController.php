<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Transaction::with('user');

        // Search by invoice
        if ($request->filled('search')) {
            $query->where('invoice', 'like', "%{$request->search}%");
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return Inertia::render('Transactions/Index', [
            'transactions' => $query
                ->latest()
                ->paginate(10)
                ->withQueryString()
                ->through(fn ($tx) => [
                    'id' => $tx->id,
                    'invoice' => $tx->invoice,
                    'user' => $tx->user->name,
                    'type' => $tx->type,
                    'category' => $tx->category,
                    'amount' => (float) $tx->amount,
                    'status' => $tx->status,
                    'description' => $tx->description,
                    'created_at' => $tx->created_at->format('M d, Y'),
                ]),
            'stats' => [
                'total_income' => Transaction::where('type', 'income')->sum('amount'),
                'total_expense' => Transaction::where('type', 'expense')->sum('amount'),
                'pending' => Transaction::where('status', 'pending')->count(),
            ],
            'filters' => $request->only(['search', 'type', 'status']),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Transactions/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:income,expense',
            'category' => 'nullable|string|max:100',
            'amount' => 'required|numeric|min:0',
            'status' => 'required|in:pending,completed,failed',
            'description' => 'nullable|string|max:500',
        ]);

        Transaction::create([
            'user_id' => auth()->id(),
            'invoice' => 'INV-' . strtoupper(uniqid()),
            'type' => $request->type,
            'category' => $request->category,
            'amount' => $request->amount,
            'status' => $request->status,
            'description' => $request->description,
        ]);

        return redirect()->route('transactions.index')->with('success', 'Transaction created.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
    {
        return Inertia::render('Transactions/Edit', [
            'transaction' => $transaction,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaction $transaction)
    {
        $request->validate([
            'type' => 'required|in:income,expense',
            'category' => 'nullable|string|max:100',
            'amount' => 'required|numeric|min:0',
            'status' => 'required|in:pending,completed,failed',
            'description' => 'nullable|string|max:500',
        ]);

        $transaction->update($request->only(['type', 'category', 'amount', 'status', 'description']));

        return redirect()->route('transactions.index')->with('success', 'Transaction updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        $transaction->delete();

        return redirect()->route('transactions.index')->with('success', 'Transaction deleted.');
    }
}
