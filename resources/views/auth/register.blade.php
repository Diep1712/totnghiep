<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Đăng ký tài khoản</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; font-family: 'Roboto', sans-serif; }
    body { margin: 0; background: #f9f9f9; }
    .header {
      background: white;
      padding: 12px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 1px 4px rgba(0,0,0,0.1);
    }
    .header input {
      padding: 6px 10px;
      width: 300px;
      border-radius: 4px;
      border: 1px solid #ccc;
    }
    .contact-btn {
      background: #f60;
      color: white;
      padding: 8px 16px;
      border: none;
      border-radius: 4px;
      font-weight: bold;
    }
    .form-container {
      max-width: 500px;
      margin: 40px auto;
      padding: 30px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 1px 6px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      margin-bottom: 25px;
    }
    label {
      display: block;
      margin-bottom: 6px;
      font-weight: bold;
    }
    input, select {
      width: 100%;
      padding: 10px;
      margin-bottom: 16px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }
    button {
      width: 100%;
      padding: 12px;
      background: #3b82f6;
      color: white;
      font-weight: bold;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }
    .footer {
      background: #fff;
      padding: 40px 20px;
      margin-top: 40px;
      border-top: 1px solid #eee;
      font-size: 14px;
      color: #444;
    }
    .footer-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      max-width: 1200px;
      margin: auto;
    }
    .footer-column {
      flex: 1 1 220px;
      margin-bottom: 20px;
    }
    .footer-column h4 { margin-bottom: 10px; font-size: 16px; }
    .footer-column p { margin: 6px 0; font-size: 13px; }
    .footer-bottom {
      text-align: center;
      margin-top: 20px;
      font-size: 13px;
      color: #888;
    }
  </style>
</head>
<body>

  <!-- Header -->
 <div class="header">
  <img src="https://static.nhatot.com/images/logo/nt_logo_doweb.png" height="30" />
</div>
  <!-- Register Form -->
  <div class="form-container">
    <h2>Đăng ký tài khoản</h2>
    <form method="POST" action="{{ route('register') }}">
  @csrf

  <label for="username">Tên đăng nhập</label>
  <input type="text" name="username" required>

  <label for="email">Email</label>
  <input type="email" name="email" required>

  <label for="phone">Số điện thoại</label>
  <input type="text" name="phone" required>

  <label for="password">Mật khẩu</label>
  <input type="password" name="password" required>

  <label for="password_confirmation">Xác nhận mật khẩu</label>
  <input type="password" name="password_confirmation" required>

  <label for="role">Vai trò</label>
  <select name="role" required>
    <option value="user">Người dùng</option>
    <option value="admin">Quản trị viên</option>
  </select>

  <button type="submit">Đăng ký</button>
</form>
@if ($errors->any())
  <div style="color: red; margin-bottom: 10px;">
    <ul>
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

  </div>

  <!-- Footer -->
  <footer class="footer">
    <div class="footer-container">
      <div class="footer-column">
        <h4>TẢI ỨNG DỤNG NHÀ TỐT</h4>
        <img src="https://via.placeholder.com/80x80" alt="QR code"><br>
        <img src="https://upload.wikimedia.org/wikipedia/commons/5/5f/Download_on_the_App_Store_Badge.svg" height="30"><br><br>
        <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" height="30">
      </div>
      <div class="footer-column">
        <h4>HỖ TRỢ KHÁCH HÀNG</h4>
        <p>Trung tâm trợ giúp</p>
        <p>An toàn giao dịch</p>
        <p>Liên hệ hỗ trợ</p>
      </div>
      <div class="footer-column">
        <h4>VỀ NHÀ TỐT</h4>
        <p>Giới thiệu</p>
        <p>Chính sách bảo mật</p>
        <p>Quy chế hoạt động</p>
        <p>Giải quyết khiếu nại</p>
      </div>
      <div class="footer-column">
        <h4>LIÊN KẾT</h4>
        <p>📘 Facebook</p>
        <p>📺 YouTube</p>
        <p>🔗 LinkedIn</p>
        <img src="https://via.placeholder.com/100x30?text=Đã+đăng+ký+BCT" alt="Chứng nhận">
      </div>
    </div>
    <div class="footer-bottom">
      © 2025 Nhà Tốt. Một sản phẩm của Chợ Tốt
    </div>
  </footer>

</body>
</html>
