<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum')->only(['pay']);
        $this->middleware('check.access.key')->only(['pay']);
    }

    public function pay(Request $request, $id)
    {
        $user = $request->user();

        $order = Order::where('id', $id)
                      ->where('user_id', $user->id)
                      ->first();

        if (!$order) {
            return response()->json(['message' => 'Order tidak ditemukan'], 404);
        }

        if ($order->status === 'paid') {
            return response()->json(['message' => 'Order sudah dibayar'], 400);
        }

        $mallId = env('DOKU_MALL_ID');
        $sharedKey = env('DOKU_SHARED_KEY');
        $chain = 'NA';
        $amount = number_format($order->total_price, 2, '.', '');
        $invoice = 'order_' . $order->id;

        $words = md5($mallId . $amount . $sharedKey . $invoice);

        $redirectUrl = env('APP_URL') . '/payment-success';

        $requestBody = [
            'MALL_ID' => $mallId,
            'CHAIN' => $chain,
            'AMOUNT' => $amount,
            'TRANSIDMERCHANT' => $invoice,
            'WORDS' => $words,
            'PURCHASECURRENCY' => '360',
            'REQUESTDATETIME' => date('YmdHis'),
            'URL' => $redirectUrl
        ];

        $paymentUrl = 'https://payment.doku.com/Suite/Receive?' . http_build_query($requestBody);

        $order->payment_url = $paymentUrl;
        $order->save();

        return response()->json([
            'message' => 'Invoice DOKU berhasil dibuat',
            'payment_url' => $paymentUrl
        ]);
    }

   public function callback(Request $request)
    {
        Log::info('Callback DOKU diterima:', $request->all());

        $invoice = $request->input('TRANSIDMERCHANT');
        $status = $request->input('RESULTMSG');

        if(!$invoice || !$status) return response()->json(['message'=>'Data callback tidak valid'],400);

        $orderId = str_replace('order_','',$invoice);
        if(!is_numeric($orderId)) return response()->json(['message'=>'Invoice tidak valid'],400);

        $order = Order::find((int)$orderId);
        if(!$order){
            Log::error('Order callback gagal, order tidak ditemukan: '.$invoice);
            return response()->json(['message'=>'Order tidak ditemukan'],404);
        }

        if($status==='SUCCESS'){
            $order->status='paid';
            try{
                $order->save();
            }catch(\Exception $e){
                Log::error('Gagal update order',['error'=>$e->getMessage()]);
                return response()->json(['message'=>'Gagal update order'],500);
            }
        }

        return response()->json(['message'=>'Callback diterima']);
    }
}
