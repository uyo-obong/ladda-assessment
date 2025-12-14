<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateTransactionRequest;
use App\Models\Transaction;
use App\Services\TransactionService;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $transactions = Transaction::where('sender_id', $user->id)
            ->orWhere('receiver_id', $user->id)
            ->orderByDesc('id')
            ->paginate(20);

        return response()->json([
            'data' => $transactions
        ]);
    }

    public function store(CreateTransactionRequest $request, TransactionService $service)
    {
        $sender = $request->user();

        $transaction = $service->transfer(
            $sender,
            $request->receiver_id,
            intval($request->amount)
        );

        return response()->json([
            'message' => 'Transfer successful',
            'transaction' => $transaction
        ], 201);
    }
}
