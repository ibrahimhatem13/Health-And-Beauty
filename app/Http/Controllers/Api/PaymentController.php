<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GeneralHealthCategory\Appointment;
use App\Models\Payment;
use App\Services\PaymobService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    protected $paymobService;

    public function __construct(PaymobService $paymobService)
    {
        $this->paymobService = $paymobService;
    }

    /**
     * Paymob Callback - POST (Transaction Processed Callback)
     */
    public function paymobCallback(Request $request)
    {
        try {
            $data = $request->all();
            
            Log::info('Paymob Callback Received', $data);

            // التحقق من صحة الطلب باستخدام HMAC
            if (!$this->paymobService->verifyCallback($data)) {
                Log::error('Paymob HMAC Verification Failed');
                
                // حتى لو فشل HMAC، نرجع 200 عشان Paymob ما يعيدش المحاولة
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid HMAC'
                ], 200);
            }

            Log::info('HMAC Verified Successfully');

            // استخراج البيانات - Paymob بيبعت بطريقتين
            if (isset($data['obj'])) {
                // JSON Format
                $obj = $data['obj'];
                $orderId = $obj['order']['id'] ?? null;
                $merchantOrderId = $obj['order']['merchant_order_id'] ?? null;
            } else {
                // Query String Format
                $orderId = $data['order']['id'] ?? $data['order'] ?? null;
                $merchantOrderId = $data['merchant_order_id'] ?? null;
            }

            $transactionId = $obj['id'] ?? $data['id'] ?? null;
            $success = $obj['success'] ?? $data['success'] ?? false;
            $amountCents = $obj['amount_cents'] ?? $data['amount_cents'] ?? 0;
            
            // استخراج بيانات الكارت
            if (isset($obj['source_data']['pan'])) {
                $cardLastFour = substr($obj['source_data']['pan'], -4);
            } elseif (isset($data['source_data_pan'])) {
                $cardLastFour = $data['source_data_pan'];
            } else {
                $cardLastFour = null;
            }

            // تحويل success من string إلى boolean إذا لزم الأمر
            if (is_string($success)) {
                $success = $success === 'true' || $success === '1';
            }

            Log::info('Extracted Data', [
                'merchant_order_id' => $merchantOrderId,
                'transaction_id' => $transactionId,
                'success' => $success,
                'card_last_four' => $cardLastFour
            ]);

            if (!$merchantOrderId) {
                Log::error('Merchant Order ID not found in callback');
                return response()->json([
                    'success' => false,
                    'message' => 'Merchant Order ID not found'
                ], 200);
            }

            // البحث عن الحجز
            $appointment = Appointment::find($merchantOrderId);
            if (!$appointment) {
                Log::error('Appointment not found', ['appointment_id' => $merchantOrderId]);
                return response()->json([
                    'success' => false,
                    'message' => 'Appointment not found'
                ], 200);
            }

            $payment = $appointment->payment;
            if (!$payment) {
                Log::error('Payment record not found', ['appointment_id' => $merchantOrderId]);
                return response()->json([
                    'success' => false,
                    'message' => 'Payment record not found'
                ], 200);
            }

            // تحديث حالة الدفع
            if ($success) {
                $payment->update([
                    'status' => 'completed',
                    'transaction_id' => $transactionId,
                    'card_last_four' => $cardLastFour,
                    'payment_response' => json_encode($data),
                    'paid_at' => now(),
                ]);

                $appointment->update([
                    'status' => 'confirmed'
                ]);

                Log::info('Payment completed successfully', [
                    'appointment_id' => $merchantOrderId,
                    'transaction_id' => $transactionId
                ]);

            } else {
                $payment->update([
                    'status' => 'failed',
                    'transaction_id' => $transactionId,
                    'payment_response' => json_encode($data),
                ]);

                Log::warning('Payment failed', [
                    'appointment_id' => $merchantOrderId,
                    'transaction_id' => $transactionId
                ]);
            }

            // نرجع 200 دائماً عشان Paymob ما يعيدش المحاولة
            return response()->json([
                'success' => true,
                'message' => 'Callback processed successfully'
            ], 200);

        } catch (\Exception $e) {
            Log::error('Paymob Callback Exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            // نرجع 200 حتى في حالة الخطأ
            return response()->json([
                'success' => false,
                'message' => 'Error processing callback'
            ], 200);
        }
    }

    /**
     * صفحة النجاح - GET (Response Callback)
     * هنا المستخدم يتم توجيهه بعد الدفع
     */
    public function paymobSuccess(Request $request)
    {
        try {
            $data = $request->all();
            
            Log::info('Paymob Success Page Accessed', $data);

            // استخراج البيانات من Query Parameters أو Request Body
            $merchantOrderId = $data['merchant_order_id'] ?? $data['order'] ?? null;
            $transactionId = $data['id'] ?? null;
            $success = $data['success'] ?? 'false';

            // تحويل success إلى boolean
            $isSuccess = $success === 'true' || $success === true || $success === '1';

            if (!$merchantOrderId) {
                // إذا مفيش order id، نوجه لصفحة عامة
                return $this->renderSuccessPage(null, null, false, 'لم يتم العثور على معلومات الحجز');
            }

            // البحث عن الحجز
            $appointment = Appointment::find($merchantOrderId);
            if (!$appointment) {
                return $this->renderSuccessPage(null, null, false, 'لم يتم العثور على الحجز');
            }

            $payment = $appointment->payment;

            if ($isSuccess && $payment && $payment->status === 'completed') {
                // الدفع نجح
                return $this->renderSuccessPage(
                    $appointment,
                    $payment,
                    true,
                    'تم الدفع بنجاح'
                );
            } else {
                // الدفع فشل
                return $this->renderSuccessPage(
                    $appointment,
                    $payment,
                    false,
                    'فشل الدفع. يرجى المحاولة مرة أخرى'
                );
            }

        } catch (\Exception $e) {
            Log::error('Success Page Exception', ['error' => $e->getMessage()]);
            return $this->renderSuccessPage(null, null, false, 'حدث خطأ غير متوقع');
        }
    }

    /**
     * صفحة الفشل - GET
     */
    public function paymobError(Request $request)
    {
        Log::info('Paymob Error Page Accessed', $request->all());
        
        $merchantOrderId = $request->query('merchant_order_id') ?? $request->query('order');
        
        $appointment = null;
        $payment = null;
        
        if ($merchantOrderId) {
            $appointment = Appointment::find($merchantOrderId);
            $payment = $appointment?->payment;
        }
        
        return $this->renderSuccessPage(
            $appointment,
            $payment,
            false,
            'فشل الدفع. يرجى المحاولة مرة أخرى'
        );
    }

    /**
     * عرض صفحة HTML للنجاح أو الفشل
     */
    private function renderSuccessPage($appointment, $payment, $success, $message)
    {
        $statusIcon = $success ? '✅' : '❌';
        $statusColor = $success ? '#4CAF50' : '#f44336';
        $statusText = $success ? 'نجح' : 'فشل';
        
        $appointmentDetails = '';
        if ($appointment) {
            $appointmentDetails = "
                <div class='details'>
                    <p><strong>رقم الحجز:</strong> {$appointment->id}</p>
                    <p><strong>التاريخ:</strong> {$appointment->appointment_date}</p>
                    <p><strong>الوقت:</strong> {$appointment->appointment_time}</p>
                    <p><strong>المبلغ:</strong> {$appointment->total_amount} جنيه</p>
                </div>
            ";
        }
        
        $paymentDetails = '';
        if ($payment && $payment->transaction_id) {
            $paymentDetails = "
                <div class='payment-details'>
                    <p><strong>رقم المعاملة:</strong> {$payment->transaction_id}</p>
                    <p><strong>حالة الدفع:</strong> {$payment->status}</p>
                </div>
            ";
        }

        $html = "
        <!DOCTYPE html>
        <html lang='ar' dir='rtl'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>نتيجة الدفع</title>
            <style>
                * {
                    margin: 0;
                    padding: 0;
                    box-sizing: border-box;
                }
                body {
                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    min-height: 100vh;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    padding: 20px;
                }
                .container {
                    background: white;
                    border-radius: 20px;
                    padding: 40px;
                    max-width: 500px;
                    width: 100%;
                    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
                    text-align: center;
                }
                .icon {
                    font-size: 80px;
                    margin-bottom: 20px;
                }
                .status {
                    font-size: 32px;
                    font-weight: bold;
                    color: {$statusColor};
                    margin-bottom: 10px;
                }
                .message {
                    font-size: 18px;
                    color: #666;
                    margin-bottom: 30px;
                }
                .details, .payment-details {
                    background: #f5f5f5;
                    border-radius: 10px;
                    padding: 20px;
                    margin-bottom: 20px;
                    text-align: right;
                }
                .details p, .payment-details p {
                    margin: 10px 0;
                    color: #333;
                    font-size: 16px;
                }
                .button {
                    display: inline-block;
                    padding: 15px 40px;
                    background: {$statusColor};
                    color: white;
                    text-decoration: none;
                    border-radius: 10px;
                    font-size: 16px;
                    font-weight: bold;
                    margin-top: 20px;
                    transition: transform 0.2s;
                }
                .button:hover {
                    transform: translateY(-2px);
                    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
                }
                .footer {
                    margin-top: 30px;
                    color: #999;
                    font-size: 14px;
                }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='icon'>{$statusIcon}</div>
                <div class='status'>الدفع {$statusText}</div>
                <div class='message'>{$message}</div>
                
                {$appointmentDetails}
                {$paymentDetails}
                
                <a href='#' class='button'>العودة للتطبيق</a>
                
                <div class='footer'>
                    <p>شكراً لاستخدامكم خدماتنا</p>
                    <p>في حالة وجود أي استفسارات، يرجى التواصل معنا</p>
                </div>
            </div>
        </body>
        </html>
        ";

        return response($html, 200)->header('Content-Type', 'text/html; charset=utf-8');
    }

    /**
     * عرض تفاصيل دفعة
     */
    public function show($id)
    {
        $payment = Payment::where('user_id', auth()->id())
            ->with(['appointment.hospital', 'appointment.doctor'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $payment
        ]);
    }

    /**
     * عرض جميع دفعات المستخدم
     */
    public function index(Request $request)
    {
        $payments = Payment::where('user_id', auth()->id())
            ->with(['appointment.hospital', 'appointment.doctor'])
            ->latest()
            ->paginate($request->get('per_page', 10));

        return response()->json([
            'success' => true,
            'data' => $payments
        ]);
    }
}