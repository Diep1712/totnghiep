<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Kết quả tìm kiếm: {{ $query }} | Nhà Tốt</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
        --primary-color: #f60;
        --success-color: #00a651;
        --secondary-color: #007bff;
        --danger-color: #d70018;
        --text-dark: #212529;
        --text-light: #6c757d;
        --border-color: #dee2e6;
        --bg-light: #f8f9fa;
        --bg-white: #fff;
    }

    * { box-sizing: border-box; font-family: 'Roboto', sans-serif; margin: 0; padding: 0; }
    body { background: var(--bg-light); color: var(--text-dark); }
    a { text-decoration: none; color: inherit; }

    /* ---------------- HEADER ---------------- */
    .header {
        background: var(--bg-white);
        padding: 12px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 2px 4px rgba(0,0,0,0.06);
        position: sticky;
        top: 0;
        z-index: 1000;
    }
    .header .search-form {
        flex: 1;
        margin: 0 30px;
        display: flex;
        max-width: 500px;
    }
    .header .search-input {
        flex: 1;
        padding: 9px 14px;
        border-radius: 6px 0 0 6px;
        border: 1px solid var(--border-color);
        border-right: none;
        outline: none;
        font-size: 14px;
    }
    .header .search-button {
        padding: 0 15px;
        border: 1px solid var(--primary-color);
        background: var(--primary-color);
        color: white;
        border-radius: 0 6px 6px 0;
        cursor: pointer;
    }
    .header .post-btn {
        background: var(--primary-color);
        color: white;
        padding: 9px 18px;
        border: none;
        border-radius: 6px;
        font-weight: 500;
        cursor: pointer;
        transition: background-color 0.2s;
    }
    .header .post-btn:hover { background: #e05a00; }
    
    /* ---------------- MAIN LAYOUT ---------------- */
    .main-container {
        display: flex;
        gap: 24px;
        padding: 24px 30px;
        max-width: 1300px;
        margin: auto;
        align-items: flex-start;
    }

    /* ---------------- SIDEBAR (MENU TÀI KHOẢN) ---------------- */
    .sidebar {
        width: 260px;
        flex-shrink: 0;
        background: var(--bg-white);
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        padding: 20px;
        position: sticky;
        top: 90px;
        border: 1px solid var(--border-color);
    }
    .sidebar-user-profile { text-align: center; margin-bottom: 24px; }
    .sidebar-user-profile img { width: 80px; height: 80px; border-radius: 50%; object-fit: cover; margin-bottom: 12px; border: 3px solid var(--border-color); }
    .sidebar-user-profile strong { font-size: 16px; }

    .sidebar-menu a {
        font-size: 15px;
        padding: 12px 16px;
        display: flex;
        align-items: center;
        gap: 12px;
        color: var(--text-light);
        border-radius: 6px;
        transition: background-color 0.2s, color 0.2s;
        font-weight: 500;
    }
    .sidebar-menu a:hover, .sidebar-menu a.active { background-color: #eaf2ff; color: var(--secondary-color); }
    .sidebar-menu a i { width: 18px; text-align: center; }

    .sidebar-actions { margin-top: 24px; display: flex; flex-direction: column; gap: 10px; }
    .btn {
        width: 100%;
        padding: 10px;
        text-align: center;
        font-weight: 500;
        border: 1px solid transparent;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .btn-primary { background: var(--success-color); color: white; }
    .btn-primary:hover { background: #008a44; }
    .btn-secondary { background: transparent; color: var(--danger-color); border-color: var(--danger-color); }
    .btn-secondary:hover { background: var(--danger-color); color: white; }
    
    /* ---------------- CONTENT ---------------- */
    .content { flex: 1; min-width: 0; }
    .content-header { margin-bottom: 20px; }
    .content-header h2 { font-size: 22px; color: var(--text-dark); }
    .content-header p { color: var(--text-light); }

    .rental-card {
        display: flex;
        background: var(--bg-white);
        border-radius: 8px;
        padding: 16px;
        margin-bottom: 20px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        align-items: flex-start;
        gap: 20px;
        transition: box-shadow 0.2s, transform 0.2s;
        border: 1px solid var(--border-color);
    }
    .rental-card:hover { transform: translateY(-3px); box-shadow: 0 4px 12px rgba(0,0,0,0.08); }

    .rental-card .card-image {
        width: 180px;
        height: 120px;
        object-fit: cover;
        border-radius: 6px;
        flex-shrink: 0;
    }
    .rental-info { flex: 1; }
    .rental-info h3 { margin: 0 0 8px; font-size: 18px; line-height: 1.4; }
    .rental-info h3 a:hover { color: var(--secondary-color); }

    .rental-meta { display: flex; flex-direction: column; gap: 8px; font-size: 14px; color: var(--text-dark); margin-top: 12px; }
    .rental-meta p { margin: 0; display: flex; align-items: center; gap: 8px; }
    .rental-meta i { width: 16px; text-align: center; color: var(--text-light); }
    .rental-meta .price { color: var(--danger-color); font-weight: 700; font-size: 16px; }
    
    .empty-results {
        text-align: center;
        padding: 40px;
        background-color: var(--bg-white);
        border-radius: 8px;
        border: 1px solid var(--border-color);
        color: var(--text-light);
    }

    /* ---------------- FOOTER ---------------- */
    footer { background: var(--bg-white); padding: 40px 30px; margin-top: 40px; border-top: 1px solid var(--border-color); }
    .footer-container { display: flex; flex-wrap: wrap; justify-content: space-between; max-width: 1300px; margin: auto; gap: 20px; }
    .footer-column { flex: 1 1 220px; }
    .footer-column h4 { margin-bottom: 15px; font-size: 16px; }
    .footer-column a, .footer-column p { color: var(--text-light); display: block; margin-bottom: 10px; font-size: 14px; }
    .footer-column a:hover { color: var(--primary-color); }
    .footer-social { display: flex; gap: 16px; font-size: 24px; }
    .footer-bottom { text-align: center; margin-top: 30px; padding-top: 20px; font-size: 13px; color: #aaa; border-top: 1px solid #f0f0f0; }

    /* RESPONSIVE */
    @media (max-width: 1024px) {
        .main-container { flex-direction: column; }
        .sidebar { position: static; width: 100%; margin-bottom: 24px; }
    }
    @media (max-width: 768px) {
        .header { flex-wrap: wrap; gap: 10px; }
        .header .search-form { order: 3; width: 100%; margin: 0; }
        .rental-card { flex-direction: column; }
        .rental-card .card-image { width: 100%; height: 200px; }
    }
  </style>
</head>
<body>
  <header class="header">
   <a href="/" style="font-size: 24px; font-weight: 700; color: #fc9d03; text-decoration: none; letter-spacing: 0.5px;">NHÀ TỐT</a> 
    <form method="GET" action="{{ route('search') }}" class="search-form">
      <input type="text" name="q" value="{{ $query }}" placeholder="Tìm kiếm nhà trọ, căn hộ..." class="search-input" required />
      <button type="submit" class="search-button"><i class="fas fa-search"></i></button>
    </form>
    <button class="post-btn">Đăng Tin</button>
  </header>

  <main class="main-container">
    <aside class="sidebar">
      <div class="sidebar-user-profile">
        <img src="https://i.pravatar.cc/80?u=nguyenvanc" alt="User Avatar">
        <strong>Nguyễn Văn C</strong>
      </div>
      
      <div class="sidebar-actions">
        <button class="btn btn-primary"><i class="fas fa-comment-dots"></i> Tin nhắn</button>
        <button class="btn btn-secondary"><i class="fas fa-sign-out-alt"></i> Đăng xuất</button>
      </div>
    </aside>

    <div class="content">
      <div class="content-header">
        <h2>Kết quả tìm kiếm</h2>
        <p>Đã tìm thấy {{ $results->count() }} kết quả cho: "<strong>{{ $query }}</strong>"</p>
      </div>
      
      @forelse ($results as $post)
        <article class="rental-card">
          <a href="{{ route('posts.show', $post->id) }}">
            @if ($post->images->isNotEmpty())
              <img src="{{ asset('storage/' . $post->images->first()->image_url) }}" alt="Ảnh bài viết" class="card-image">
            @else
              <img src="https://via.placeholder.com/180x120/dde2e6/6c757d?text=Kh%C3%B4ng+c%C3%B3+%E1%BA%A3nh" alt="Không có ảnh" class="card-image">
            @endif
          </a>
          <div class="rental-info">
            <h3><a href="{{ route('posts.show', $post->id) }}">{{ $post->title ?? 'Không có tiêu đề' }}</a></h3>
            <div class="rental-meta">
              <p class="price"><i class="fas fa-dollar-sign"></i> <strong>{{ number_format($post->prices) }}₫ / tháng</strong></p>
              <p><i class="fas fa-vector-square"></i> Diện tích: {{ $post->area }} m²</p>
              <p><i class="fas fa-map-marker-alt"></i> {{ $post->boardingHouse?->address?->full_address ?? 'Chưa có' }}</p>
            </div>
          </div>
        </article>
      @empty
        <div class="empty-results">
            <p>Không tìm thấy kết quả phù hợp cho "{{ $query }}".</p>
        </div>
      @endforelse
    </div>
  </main>

  <footer>
    <div class="footer-container">
      <div class="footer-column">
        <h4>TẢI ỨNG DỤNG NHÀ TỐT</h4>
        <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=https://nhatot.com" alt="QR code" style="width:100px; border-radius: 8px; margin-bottom: 15px;">
        <a href="#"><img src="https://upload.wikimedia.org/wikipedia/commons/3/3c/Download_on_the_App_Store_Badge.svg" height="40" alt="App Store"></a>
        <a href="#"><img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" height="40" alt="Google Play"></a>
      </div>
      <div class="footer-column">
        <h4>HỖ TRỢ KHÁCH HÀNG</h4>
        <a href="#">Trung tâm trợ giúp</a>
        <a href="#">An toàn giao dịch</a>
        <a href="#">Liên hệ hỗ trợ</a>
      </div>
      <div class="footer-column">
        <h4>VỀ NHÀ TỐT</h4>
        <a href="#">Giới thiệu</a>
        <a href="#">Chính sách bảo mật</a>
        <a href="#">Quy chế hoạt động</a>
      </div>
      <div class="footer-column">
        <h4>LIÊN KẾT</h4>
        <div class="footer-social">
            <a href="#" title="Facebook"><i class="fab fa-facebook-square"></i></a>
            <a href="#" title="YouTube"><i class="fab fa-youtube"></i></a>
            <a href="#" title="LinkedIn"><i class="fab fa-linkedin"></i></a>
        </div>
        <img src="https://images.dmca.com/Badges/dmca_protected_sml_120n.png?ID=255b9e24-4424-49a4-8260-f4356c544b69" alt="Chứng nhận DMCA" style="height:45px; margin-top: 15px;">
      </div>
    </div>
    <div class="footer-bottom">
      © 2025 Nhà Tốt - Nền tảng tìm kiếm và cho thuê bất động sản.
    </div>
  </footer>
</body>
</html> 