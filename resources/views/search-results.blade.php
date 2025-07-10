<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Kết quả tìm kiếm: {{ $query }}</title>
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

    .header form {
      flex: 1;
      margin-left: 20px;
    }

    .header input {
      padding: 6px 10px;
      width: 100%;
      max-width: 400px;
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
      margin-left: 10px;
    }

    .main-container {
      display: flex;
      gap: 20px;
      padding: 20px;
      max-width: 1200px;
      margin: auto;
    }

    .sidebar {
      width: 240px;
      background: white;
      border-radius: 8px;
      box-shadow: 0 1px 4px rgba(0,0,0,0.1);
      padding: 16px;
    }

    .sidebar .menu-item {
      font-size: 14px;
      padding: 6px 0;
    }

    .btn {
      margin-top: 20px;
      display: block;
      width: 100%;
      padding: 10px;
      text-align: center;
      font-weight: bold;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }

    .btn-primary { background: #00a651; color: white; }
    .btn-secondary { background: #0056ff; color: white; }

    .content {
      flex: 1;
    }

    .content h2 {
      margin-bottom: 20px;
      color: #444;
    }

    .rental-card {
      display: flex;
      background: white;
      border-radius: 10px;
      padding: 16px;
      margin-bottom: 20px;
      box-shadow: 0 1px 5px rgba(0,0,0,0.1);
      align-items: flex-start;
      gap: 16px;
    }

    .rental-card img {
      width: 160px;
      height: 110px;
      object-fit: cover;
      border-radius: 6px;
    }

    .rental-info {
      flex: 1;
    }

    .rental-info h3 {
      margin: 0 0 6px;
      color: #007bff;
    }

    .rental-info p {
      margin: 4px 0;
      font-size: 14px;
      color: #333;
    }

    .rental-actions {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .rental-actions button {
      padding: 6px 12px;
      font-size: 14px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      font-weight: bold;
    }

    .btn-delete {
      background: #d9534f;
      color: white;
    }

    .btn-transfer {
      background: #5cb85c;
      color: white;
    }

    footer {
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

    .footer-column h4 {
      margin-bottom: 10px;
      font-size: 16px;
    }

    .footer-column p {
      margin: 6px 0;
      font-size: 13px;
    }

    .footer-column img {
      margin-top: 6px;
    }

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
    <form method="GET" action="{{ route('search') }}">
      <input type="text" name="q" value="{{ $query }}" placeholder="Tìm kiếm nhà trọ..." required />
    </form>
    <button class="contact-btn">Đăng Tin</button>
  </div>

  <!-- Main -->
  <div class="main-container">
    <!-- Sidebar -->
    <div class="sidebar">
      <img src="https://via.placeholder.com/80" style="border-radius: 50%; margin-bottom: 10px;">
      <strong>Nguyễn Văn C</strong>

      <div class="menu-item">Thông tin cá nhân</div>
      <div class="menu-item">Quản lý bài đăng</div>
      <div class="menu-item">Đang cho thuê</div>
      <div class="menu-item">Đang thuê</div>

      <button class="btn btn-primary">Tin nhắn</button>
      <button class="btn btn-secondary">Đăng xuất</button>
    </div>

    <!-- Content -->
    <div class="content">
      <h2>Kết quả tìm kiếm cho: "{{ $query }}"</h2>

      @forelse ($results as $room)
        <div class="rental-card">
          <img src="{{ $room->image_url ?? 'https://via.placeholder.com/160x110' }}" alt="{{ $room->title ?? 'Phòng trọ' }}" />
          <div class="rental-info">
            <h3>{{ $room->title ?? 'Không có tiêu đề' }}</h3>
            <p><strong>Tiền phòng:</strong> {{ number_format($room->rent ?? 0) }}đ</p>
            <p><strong>Diện tích phòng:</strong> {{ $room->area ?? '?' }}m²</p>
            <p><strong>Tiền điện:</strong> {{ number_format($room->electric_price ?? 0) }}đ | 
               <strong>Nước:</strong> {{ number_format($room->water_price ?? 0) }}đ</p>
            <p><strong>Chi phí khác:</strong> {{ number_format($room->other_cost ?? 0) }}đ</p>
            <p><strong>Địa chỉ:</strong> {{ $room->address ?? 'Chưa có địa chỉ' }}</p>
          </div>
          <!-- <div class="rental-actions">
            <button class="btn-delete">Xóa</button>
            <button class="btn-transfer">Chuyển nhượng</button>
          </div> -->
        </div>
      @empty
        <p>Không tìm thấy kết quả phù hợp cho "{{ $query }}".</p>
      @endforelse
    </div>
  </div>

  <!-- Footer -->
  <footer>
    <div class="footer-container">
      <div class="footer-column">
        <h4>TẢI ỨNG DỤNG NHÀ TỐT</h4>
        <img src="https://via.placeholder.com/80x80" alt="QR code"><br>
        <img src="https://upload.wikimedia.org/wikipedia/commons/5/5f/Download_on_the_App_Store_Badge.svg" height="30" alt="App Store"><br><br>
        <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" height="30" alt="Google Play">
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
        <br>
        <img src="https://via.placeholder.com/100x30?text=Đã+đăng+ký+BCT" alt="Chứng nhận">
      </div>
    </div>
    <div class="footer-bottom">
      © 2025 Nhà Tốt. Một sản phẩm của Chợ Tốt
    </div>
  </footer>

</body>
</html>
