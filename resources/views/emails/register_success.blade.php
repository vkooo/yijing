<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ config('mail.from.name') }} 注册成功通知</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f8f8f8; padding: 20px;">
<div style="max-width: 600px; margin: auto; background: #ffffff; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.05);">
    <h2 style="color: #0C0F1E;">欢迎注册 {{ config('mail.from.name') }}</h2>

    <p style="color: #333333;">您好，{{ $email }}：</p>

    <p style="color: #333333;">您已成功注册我们的平台，以下是您的账号信息：</p>

    <div style="margin: 20px 0; background-color: #f2f2f2; padding: 15px; border-radius: 6px;">
        <p style="margin: 0; color: #333333;"><strong>登录邮箱：</strong> {{ $email }}</p>
        <p style="margin: 0; color: #333333;"><strong>默认密码：</strong> {{ $password }}</p>
    </div>

    <p style="color: #333333;">为了您的账户安全，请尽快登录并修改您的密码。</p>

    <p style="color: #9b9b9b; margin-top: 20px;">如果这不是您本人操作，请立即忽略此邮件或联系平台客服。</p>

    <br>
    <p style="color: #9b9b9b;">感谢您加入我们，祝您使用愉快！</p>
</div>
</body>
</html>
