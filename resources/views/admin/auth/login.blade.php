<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — aruma.lk</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'DM Sans',sans-serif;background:#F7F1E3;display:flex;align-items:center;justify-content:center;min-height:100vh;}
        .login-container{background:#FFFFFF;border:1px solid rgba(26,26,14,0.10);border-radius:12px;padding:48px;width:400px;max-width:90%;}
        .login-logo{font-family:'Playfair Display',serif;font-size:32px;font-weight:700;color:#1A1A0E;text-align:center;margin-bottom:8px;}
        .login-logo b{color:#C8922A;}
        .login-sub{text-align:center;font-size:13px;color:rgba(26,26,14,.5);margin-bottom:32px;}
        .form-group{margin-bottom:20px;}
        .form-group label{display:block;font-size:13px;font-weight:600;color:#1A1A0E;margin-bottom:4px;}
        .form-control{width:100%;border:1.5px solid rgba(26,26,14,0.10);padding:12px 14px;border-radius:6px;font-family:'DM Sans',sans-serif;font-size:14px;background:#F7F1E3;color:#1A1A0E;outline:none;transition:border-color .15s;}
        .form-control:focus{border-color:#2D5016;}
        .btn-login{width:100%;background:#2D5016;color:#F7F1E3;border:none;padding:14px;border-radius:6px;font-size:14px;font-weight:600;cursor:pointer;transition:background .15s;}
        .btn-login:hover{background:#3A6B1E;}
        .alert{padding:12px 16px;border-radius:6px;margin-bottom:16px;font-size:14px;}
        .alert-error{background:#FEE2E2;color:#991B1B;}
        .alert-success{background:#D1FAE5;color:#065F46;}
        .back-link{display:block;text-align:center;margin-top:16px;font-size:13px;color:rgba(26,26,14,.4);text-decoration:none;}
        .back-link:hover{color:#2D5016;}
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-logo">aruma<b>.lk</b></div>
        <div class="login-sub">Admin Panel</div>

        @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                @error('email')
                <div style="font-size:12px;color:#991B1B;margin-top:4px;">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
                @error('password')
                <div style="font-size:12px;color:#991B1B;margin-top:4px;">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn-login">Sign In</button>
        </form>

        <a href="{{ route('home') }}" class="back-link">← Back to aruma.lk</a>
    </div>
</body>
</html>
