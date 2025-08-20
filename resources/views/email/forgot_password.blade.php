<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
</head>
<body>
    <h5>Hi, {{$user->name}}</h5>
    <p>Click the following link to reset your password:</p>
    <a href="{{ $resetUrl }}">Reset Password</a>
</body>
</html>
