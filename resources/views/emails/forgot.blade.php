<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>忘记密码验证码通知</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f8f8f8; padding: 20px;">
<div style="max-width: 600px; margin: auto; background: #ffffff; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.05);">
    <h2 style="color: #0C0F1E;">忘记密码验证码</h2>
    <p style="color: #333333;">您好，</p>
    <p style="color: #333333;">您正在进行 <strong>忘记密码</strong> 操作，本次验证码为：</p>
    <div style="font-size: 24px; font-weight: bold; color: #a8fc3a; background: #0C0F1E; padding: 12px; text-align: center; border-radius: 4px;">
        {{ $code }}
    </div>
    <p style="color: #9b9b9b; margin-top: 20px;">验证码有效期为 {{ $expire }} 分钟，请尽快完成验证。</p>
    <p style="color: #9b9b9b;">如果您并未发起此操作，请立即忽略本邮件。</p>
    <br>
    <p style="color: #9b9b9b;">— 来自 {{ config('mail.from.name') }} 团队</p>
</div>
</body>
</html>
