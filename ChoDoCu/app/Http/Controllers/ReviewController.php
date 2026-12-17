<?php

namespace App\Http\Controllers;

use App\Events\TradeChanged;
use App\Models\Review;
use App\Models\Trade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    public function store(Request $request, Trade $trade)
    {
        abort_unless(
            $trade->buyer_id == auth()->id(),
            403
        );

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use (
            $trade,
            $validated
        ) {

            $currentTrade = Trade::whereKey($trade->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $currentTrade->status === 'confirmed',
                422,
                'Bạn chưa hoàn tất giao dịch.'
            );

            abort_if(
                $currentTrade->review()->exists(),
                409,
                'Bạn đã đánh giá giao dịch này.'
            );

            Review::create([
                'trade_id' => $currentTrade->id,
                'buyer_id' => $currentTrade->buyer_id,
                'seller_id' => $currentTrade->seller_id,
                'rating' => $validated['rating'],
                'comment' => $validated['comment'] ?? null,
            ]);
        });

        try {

            event(new TradeChanged(
                $trade->conversation_id
            ));

        } catch (\Throwable $e) {

            report($e);
        }

        return response()->json([
            'success' => true,
            'message' => 'Đánh giá người bán thành công!',
        ]);
    }
}