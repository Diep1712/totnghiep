<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Đăng nhập - Nhà Tốt</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; font-family: 'Roboto', sans-serif; }
    body { margin: 0; background: #f0f2f5; }

    .header {
      background: white;
      padding: 12px 20px;
      display: flex;
      align-items: center;
      box-shadow: 0 1px 4px rgba(0,0,0,0.1);
    }

    .header img {
      height: 30px;
    }

    .container {
      max-width: 400px;
      margin: 50px auto;
      background: white;
      border-radius: 8px;
      padding: 30px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }

    label {
      font-weight: bold;
      display: block;
      margin: 12px 0 6px;
    }

    input {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    .btn {
      width: 100%;
      margin-top: 20px;
      background: #f60;
      color: white;
      border: none;
      padding: 10px;
      font-weight: bold;
      border-radius: 6px;
      cursor: pointer;
    }

    .link {
      text-align: center;
      margin-top: 15px;
      font-size: 14px;
    }

    .link a {
      color: #007bff;
      text-decoration: none;
    }

    .error {
      color: red;
      font-size: 13px;
      margin-top: 5px;
    }

    .alert-error {
      background: #ffe5e5;
      color: #c00;
      padding: 10px 15px;
      border-radius: 6px;
      margin-bottom: 15px;
    }
  </style>
</head>
<body>

  <div class="header">
    <img src="https://static.nhatot.com/images/logo/nt_logo_doweb.png" alt="Logo">
  </div>

  <div class="container">
    <h2>Đăng nhập</h2>

    @if(session('login_error'))
      <div class="alert-error">
        {{ session('login_error') }}
      </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
      @csrf

      <label for="email">Email</label>
      <input type="email" name="email" value="{{ old('email') }}" required>
      @error('email')
        <div class="error">{{ $message }}</div>
      @enderror

      <label for="password">Mật khẩu</label>
      <input type="password" name="password" required>
      @error('password')
        <div class="error">{{ $message }}</div>
      @enderror

      <button type="submit" class="btn">Đăng nhập</button>

      <div class="link">
        Chưa có tài khoản? <a href="{{ route('register') }}">Đăng ký ngay</a>
      </div>
    </form>
  </div>

</body>
</html>
