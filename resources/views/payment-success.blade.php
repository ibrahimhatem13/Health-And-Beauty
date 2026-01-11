<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نجاح الدفع</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
        .success-icon {
            font-size: 80px;
            color: #4CAF50;
        }
        h1 {
            color: #333;
            margin: 20px 0;
        }
        p {
            color: #666;
            font-size: 18px;
        }
        .btn {
            background: #4CAF50;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 20px;
            text-decoration: none;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="success-icon">✓</div>
        <h1>تم الدفع بنجاح!</h1>
        <p>{{ $message ?? 'تم تأكيد حجزك بنجاح' }}</p>
        @if(isset($payment_id))
            <p>رقم الدفع: #{{ $payment_id }}</p>
        @endif
        <a href="/" class="btn">العودة للرئيسية</a>
    </div>
</body>
</html>