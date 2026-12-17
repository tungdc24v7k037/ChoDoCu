<?php

namespace App\Http\Controllers;

use App\Events\TradeChanged;
use App\Models\Conversation;
use App\Models\Listing;
use App\Models\Trade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TradeController extends Controller
{
    // Load giao diện trạng thái giao dịch
    public function panel(Conversation $conversation)
    {
        $userId = auth()->id();

        abort_unless(
            $conversation->buyer_id == $userId ||
            $conversation->seller_id == $userId,
            403
        );

        $listing = Listing::withTrashed()
            ->findOrFail($conversation->listing_id);

        $trade = Trade::with('review')
            ->where('listing_id', $listing->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->latest('id')
            ->first();

        return response()->view('components.trade-panel', compact(
            'conversation',
            'listing',
            'trade'
        ))->header('Cache-Control', 'no-store');
    }

    // Người bán yêu cầu xác nhận giao dịch
    public function store(Conversation $conversation)
    {
        abort_unless(
            $conversation->seller_id == auth()->id(),
            403
        );

        DB::transaction(function () use ($conversation) {

            $listing = Listing::whereKey(
                $conversation->listing_id
            )->lockForUpdate()->firstOrFail();

            abort_unless(
                $listing->user_id == auth()->id(),
                403
            );

            abort_if(
                $conversation->buyer_id == $conversation->seller_id,
                422,
                'Không thể giao dịch với chính mình.'
            );

            abort_unless(
                $listing->status === 'published',
                422,
                'Sản phẩm không còn được đăng bán.'
            );

            $existing = Trade::where(
                'listing_id', $listing->id
            )
                ->whereIn('status', ['pending', 'confirmed'])
                ->first();

            if ($existing) {

                abort_unless(
                    $existing->conversation_id == $conversation->id &&
                    $existing->status === 'pending',
                    409,
                    'Sản phẩm đang có giao dịch khác.'
                );

                return;
            }

            Trade::create([
                'listing_id' => $listing->id,
                'conversation_id' => $conversation->id,
                'buyer_id' => $conversation->buyer_id,
                'seller_id' => $conversation->seller_id,
                'status' => 'pending',
            ]);
        });

        $this->publishChange($conversation->id);

        return response()->json([
            'success' => true,
            'message' => 'Đã gửi yêu cầu xác nhận giao dịch.',
        ]);
    }

    // Xác nhận hoặc hủy giao dịch
    public function update(Request $request, Trade $trade)
    {
        $validated = $request->validate([
            'status' => 'required|in:confirmed,cancelled',
        ]);

        $userId = auth()->id();

        abort_unless(
            $trade->buyer_id == $userId ||
            $trade->seller_id == $userId,
            403
        );

        DB::transaction(function () use (
            $trade,
            $validated,
            $userId
        ) {

            $listing = Listing::withTrashed()
                ->whereKey($trade->listing_id)
                ->lockForUpdate()
                ->firstOrFail();

            $currentTrade = Trade::whereKey($trade->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $currentTrade->status === 'pending',
                409,
                'Giao dịch không còn chờ xác nhận.'
            );

            if ($validated['status'] === 'confirmed') {

                // Chỉ người mua được xác nhận đã mua
                abort_unless(
                    $currentTrade->buyer_id == $userId,
                    403
                );

                abort_if(
                    $listing->trashed() ||
                    $listing->status !== 'published' ||
                    $listing->user_id != $currentTrade->seller_id,
                    422,
                    'Sản phẩm không còn khả dụng.'
                );

                $currentTrade->update([
                    'status' => 'confirmed',
                    'confirmed_at' => now(),
                ]);

                // Tự động chuyển sản phẩm sang đã bán
                $listing->update([
                    'status' => 'sold',
                ]);

            } else {

                $currentTrade->update([
                    'status' => 'cancelled',
                    'cancelled_at' => now(),
                ]);
            }
        });

        $this->publishChange($trade->conversation_id);

        return response()->json([
            'success' => true,
            'message' => $validated['status'] === 'confirmed'
                ? 'Giao dịch thành công!'
                : 'Đã hủy yêu cầu giao dịch.',
        ]);
    }

    private function publishChange(int $conversationId): void
    {
        try {

            event(new TradeChanged($conversationId));

        } catch (\Throwable $e) {

            report($e);
        }
    }
}