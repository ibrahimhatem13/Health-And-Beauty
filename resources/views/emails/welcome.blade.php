<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>Welcome</title>
</head>
<body>
    <h2>أهلاً بك {{ $user->username }} ❤️</h2>
    <p>تم إنشاء حسابك بنجاح في {{ config('app.name') }}.</p>
    <p>نرحب بك بين مجتمعنا ونتمنى لك تجربة رائعة!</p>
</body>
</html>
