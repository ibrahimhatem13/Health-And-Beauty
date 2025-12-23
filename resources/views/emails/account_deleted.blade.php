<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>حذف الحساب</title>
</head>
<body>
    <h2>مرحبا {{ $user->username }}</h2>
    <p>تم حذف حسابك بنجاح من {{ config('app.name') }}.</p>
    <p>إذا لم تقم بهذا الإجراء، يرجى التواصل مع الدعم فورًا.</p>
</body>
</html>
