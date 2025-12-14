<?php

namespace App\Services;

use App\Models\User;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class TransactionService
{
    const float COMMISSION_RATE = 0.015; // 1.5%

    /**
     * The method is used to perform transfer from one account to another
     * @param User $sender
     * @param int $receiverId
     * @param int $amount
     * @return Transaction
     * @throws \Throwable
     */
    public function transfer(User $sender, int $receiverId, int $amount): Transaction
    {
        return DB::transaction(function () use ($sender, $receiverId, $amount) {

            // Lock sender row
            $sender = User::where('id', $sender->id)->lockForUpdate()->first();

            // Lock receiver row
            $receiver = User::where('id', $receiverId)->lockForUpdate()->first();

            if (!$receiver) {
                throw new RuntimeException("Receiver not found");
            }

            $commission = intval(round($amount * self::COMMISSION_RATE));
            $totalDebit = $amount + $commission;

            if ($sender->balance < $totalDebit) {
                throw new RuntimeException("Insufficient balance");
            }

            // Deduct from sender
            $sender->balance -= $totalDebit;
            $sender->save();

            // Credit receiver
            $receiver->balance += $amount;
            $receiver->save();

            // Create transaction log
            return Transaction::create([
                'sender_id'      => $sender->id,
                'receiver_id'    => $receiver->id,
                'amount'         => $amount,
                'commission_fee' => $commission,
            ]);
        });
    }
}

