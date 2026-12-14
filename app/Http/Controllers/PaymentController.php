<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(private PaymentService $payment) {}

    public function show(Request $request, string $invoice): View
    {
        $orders = $this->buyerOrders($request, $invoice);

        return view('payments.show', [
            'invoice' => $invoice,
            'orders'  => $orders,
            'total'   => $orders->sum('total_harga'),
            'va'      => $orders->first()->va_number,
            'batas'   => $orders->first()->batas_bayar,
            'status'  => $orders->first()->status,   // pending_payment | paid | cancelled
        ]);
    }

    /** Tombol "Simulasi Bayar": meniru callback Payment Gateway lewat jalur kode yang sama dengan webhook. */
    public function simulate(Request $request, string $invoice): RedirectResponse
    {
        $orders = $this->buyerOrders($request, $invoice);
        $va = $orders->first()->va_number;

        $result = $this->payment->handleWebhook([
            'invoice_number' => $invoice,
            'va_number'      => $va,
            'status'         => 'success',
            'signature'      => $this->payment->sign($invoice, $va, 'success'),
        ]);

        return match ($result) {
            'paid'         => redirect()->route('orders.index')->with('success', 'Pembayaran berhasil. Penjual akan memproses pesanan Anda.'),
            'already_paid' => back()->with('success', 'Pesanan ini sudah dibayar.'),
            'expired'      => back()->with('error', 'Batas waktu pembayaran telah lewat.'),
            'cancelled'    => back()->with('error', 'Pesanan sudah dibatalkan.'),
            'stock_failed' => redirect()->route('orders.index')->with('error', 'Stok habis saat pembayaran. Pesanan dibatalkan.'),
            default        => back()->with('error', 'Pembayaran gagal diproses.'),
        };
    }

    public function cancel(Request $request, string $invoice): RedirectResponse
    {
        $this->buyerOrders($request, $invoice);   // validasi kepemilikan
        $this->payment->cancelInvoice($invoice);  // hanya yang masih pending

        return redirect()->route('orders.index')->with('success', 'Pesanan dibatalkan.');
    }

    /** Endpoint callback Payment Gateway (POST /webhook/payment). */
    public function webhook(Request $request): JsonResponse
    {
        $payload = $request->validate([
            'invoice_number' => ['required', 'string', 'max:30'],
            'va_number'      => ['required', 'string', 'max:30'],
            'status'         => ['required', 'string', 'max:20'],
            'signature'      => ['required', 'string'],
        ]);

        $result = $this->payment->handleWebhook($payload);

        return response()->json(['result' => $result], $result === 'invalid_signature' ? 403 : 200);
    }

    /** Invoice digital (SRS 5.2): buyer pemilik, seller terkait, atau admin. */
    public function invoice(Request $request, string $invoice): View
    {
        $orders = Order::with(['product.seller:id,nama', 'buyer:id,nama,email'])
            ->where('invoice_number', $invoice)->get();

        abort_if($orders->isEmpty(), 404);

        $user = $request->user();
        $boleh = $user->isAdmin()
            || $orders->first()->id_buyer === $user->id
            || $orders->contains(fn ($o) => $o->product->id_seller === $user->id);

        abort_unless($boleh, 403);

        // Seller hanya melihat item tokonya sendiri
        if ($user->isSeller()) {
            $orders = $orders->filter(fn ($o) => $o->product->id_seller === $user->id)->values();
        }

        return view('payments.invoice', [
            'invoice' => $invoice,
            'orders'  => $orders,
            'buyer'   => $orders->first()->buyer,
            'total'   => $orders->sum('total_harga'),
        ]);
    }

    /** @return Collection<int, Order> */
    private function buyerOrders(Request $request, string $invoice): Collection
    {
        $orders = Order::with('product')
            ->where('invoice_number', $invoice)
            ->where('id_buyer', $request->user()->id)
            ->get();

        abort_if($orders->isEmpty(), 404);

        return $orders;
    }
}