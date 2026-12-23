<?php

namespace App\Jobs;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class GenerateReceiptPdf implements ShouldQueue
{
    use Queueable;

    // Fail hole 10 sec, tarpor 60 sec por abar chesta
    public int $tries = 3;
    public array $backoff = [10, 60];

    public function __construct(public int $orderId)
    {
    }

    public function handle(): void
    {
        $order = Order::with(['user:id,name,email,phone', 'items'])->find($this->orderId);

        if (! $order) {
            return;
        }

        $path = "receipts/{$order->order_number}.pdf";

        $pdf = Pdf::loadView('pdf.receipt', ['order' => $order])->setPaper('a5');
        Storage::disk('local')->put($path, $pdf->output());

        // Model event chharai save (kono loop-er jhunki nei)
        $order->forceFill(['receipt_path' => $path])->saveQuietly();
    }

    public function failed(Throwable $e): void
    {
        Log::error('Receipt PDF failed', ['order_id' => $this->orderId, 'error' => $e->getMessage()]);
    }
}