<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tin đăng đã lưu | Chợ Tốt</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
        --primary-brand-color: #ffc400;
        --secondary-brand-color: #ff6600;
        --success-color: #05a142;
        --danger-color: #d70018;
        --text-dark: #222;
        --text-light: #666;
        --border-color: #e5e5e5;
        --bg-light: #f5f5f5;
        --bg-white: #fff;
    }

    * { box-sizing: border-box; font-family: 'Roboto', sans-serif; }
    body { margin: 0; background: var(--bg-light); display: flex; flex-direction: column; min-height: 100vh; color: var(--text-dark); }
    a { text-decoration: none; color: inherit; }

    /* ---------------- HEADER ---------------- */
    .header {
        background: var(--primary-brand-color);
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 30px;
        position: sticky;
        top: 0;
        z-index: 1000;
    }
    .header .search-bar {
        padding: 8px 14px;
        border: 1px solid #e0a900;
        border-radius: 4px;
        width: 400px;
        font-size: 14px;
    }
    .header .header-right { display: flex; align-items: center; gap: 20px; }
    .header .post-btn {
        background: var(--secondary-brand-color);
        color: var(--bg-white);
        font-weight: bold;
        padding: 9px 16px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        transition: background-color 0.2s;
    }
    .header .post-btn:hover { background-color: #e65c00; }
    
    /* ---------------- BREADCRUMB ---------------- */
    .breadcrumb { background: var(--bg-white); padding: 14px 30px; font-size: 14px; color: var(--text-light); border-bottom: 1px solid var(--border-color); }

    /* ---------------- LAYOUT ---------------- */
    .page-container {
        flex: 1;
        max-width: 1200px;
        width: 100%;
        margin: 24px auto;
        padding: 0 30px;
    }
    .main-layout { display: flex; gap: 24px; align-items: flex-start; }

    /* ---------------- FAVORITE LIST ---------------- */
    .fav-list { flex: 1; min-width: 0; }
    .fav-list h2 { font-size: 20px; font-weight: 700; margin: 0 0 20px; }
    
    .post-card {
        display: flex;
        align-items: flex-start;
        padding: 16px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        margin-bottom: 16px;
        background: var(--bg-white);
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        transition: box-shadow 0.2s;
    }
    .post-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
    
    .post-card .post-image {
        width: 140px;
        height: 100px;
        object-fit: cover;
        border-radius: 6px;
        margin-right: 16px;
    }
    .post-info { flex: 1; }
    .post-info .post-title {
        font-size: 16px;
        font-weight: 500;
        margin: 0;
        line-height: 1.4;
    }
    .post-info .post-title a:hover { color: var(--secondary-brand-color); }
    .post-info .price { color: var(--danger-color); font-weight: 700; margin: 8px 0; font-size: 16px; }
    .post-info .post-meta { font-size: 13px; color: var(--text-light); display: flex; flex-direction: column; gap: 6px; }
    .post-info .post-meta span { display: flex; align-items: center; gap: 6px; }
    .post-info .post-meta i { color: #999; width: 14px; text-align: center; }

    .post-actions { display: flex; flex-direction: column; align-items: flex-end; gap: 8px; }
    .view-btn {
        border: 1px solid var(--success-color);
        color: var(--success-color);
        background: var(--bg-white);
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 500;
        transition: all 0.2s;
    }
    .view-btn:hover { background: #f0fff6; }
    .remove-favorite-btn {
        background: none; border: none; font-size: 18px; color: #aaa;
        cursor: pointer; width: 32px; height: 32px;
        border-radius: 50%; display: flex; align-items: center;
        justify-content: center; transition: background-color 0.2s, color 0.2s;
    }
    .remove-favorite-btn:hover { background: #fee; color: var(--danger-color); }

    .empty-message { padding: 40px; text-align: center; background: var(--bg-white); border-radius: 8px; color: var(--text-light); }

    /* ---------------- SELLER CARD ---------------- */
    .seller-card {
        width: 280px;
        background: var(--bg-white);
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        border: 1px solid var(--border-color);
        padding: 20px;
        height: max-content;
        position: sticky;
        top: 100px; /* Header height + margin */
    }
    .seller-info { display: flex; gap: 12px; align-items: center; }
    .seller-avatar img { width: 52px; height: 52px; border-radius: 50%; object-fit: cover; }
    .seller-details { line-height: 1.4; }
    .seller-details .name { font-weight: 600; font-size: 15px; }
    .seller-details .meta { font-size: 12px; color: var(--text-light); }

    .contact-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        text-align: center;
        font-weight: 700;
        padding: 10px 0;
        border-radius: 6px;
        margin-top: 20px;
        transition: opacity 0.2s;
    }
    .contact-btn:hover { opacity: 0.9; }
    .phone-btn { background: var(--success-color); color: var(--bg-white); }
    .chat-btn-grey { background: #f0f0f0; color: var(--text-dark); margin-top: 10px; padding: 9px 0; }
    
    .question-chips-wrapper { margin-top: 16px; }
    .question-chip {
        display: inline-block;
        background: #f1f3f4;
        color: #444;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 13px;
        margin: 4px 4px 0 0;
        cursor: pointer;
        transition: background-color 0.2s;
    }
    .question-chip:hover { background: #e8eaed; }

    /* ---------------- FOOTER ---------------- */
    .footer-wrapper { background-color: var(--bg-white); padding: 40px 0 20px; font-size: 14px; border-top: 1px solid var(--border-color); }
    .footer-container { max-width: 1200px; margin: 0 auto; padding: 0 30px; }
    .footer-flex { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 32px; }
    .footer-col { flex: 1; min-width: 240px; }
    .footer-col h4 { font-size: 16px; margin-bottom: 15px; }
    .footer-col ul { list-style: none; padding: 0; }
    .footer-col a { color: var(--text-light); margin-bottom: 10px; display: inline-block; }
    .footer-col a:hover { color: var(--secondary-brand-color); }
    .footer-social { display: flex; gap: 16px; margin-top: 8px; font-size: 24px; }
    .company-info {
        font-size: 12px; color: var(--text-light); line-height: 1.6;
        text-align: center; margin-top: 40px; border-top: 1px solid #eee; padding-top: 20px;
    }

    /* ---------------- RESPONSIVE ---------------- */
    @media (max-width: 1024px) {
        .main-layout { flex-direction: column; }
        .seller-card { position: static; width: 100%; margin-top: 20px; }
    }
    @media (max-width: 768px) {
        .header { flex-direction: column; gap: 10px; padding: 10px 15px; }
        .header .search-bar { width: 100%; }
        .page-container, .breadcrumb { padding: 15px; }
        .post-card { flex-direction: column; align-items: flex-start; }
        .post-actions { flex-direction: row; align-items: center; width: 100%; margin-top: 12px; justify-content: space-between; }
    }
  </style>
</head>
<body>
<header class="header">
    <a href="/" style="font-size: 24px; font-weight: 700; color: white; text-decoration: none; letter-spacing: 0.5px;">NHÀ TỐT</a>
    
    <input type="text" class="search-bar" placeholder="Tìm kiếm trên Nhà Tốt" />
    
    <div class="header-right"><button class="post-btn">ĐĂNG TIN</button></div>
</header>

  <div class="breadcrumb">Chợ Tốt » Tin đăng đã lưu</div>

  <div class="page-container">
    <div class="main-layout">
      <main class="fav-list">
        <h2>Tin đăng đã lưu ({{ count($favorites) }} tin)</h2>
        @forelse($favorites as $favorite)
          @if($post = $favorite->post)
            <div class="post-card">
              <img class="post-image" src="{{ asset('storage/' . ($post->images->first()->image_url ?? 'images/placeholder.jpg')) }}" alt="{{ $post->title }}" />
              <div class="post-info">
                <h4 class="post-title"><a href="{{ route('posts.show', $post->id) }}">{{ $post->title }}</a></h4>
                <div class="price">
                  {{ ($post->boardingHouse->min_rent && $post->boardingHouse->max_rent) ? number_format($post->boardingHouse->min_rent, 0, ',', '.') . ' - ' . number_format($post->boardingHouse->max_rent, 0, ',', '.') . ' VNĐ' : 'Thương lượng' }}
                </div>
                <div class="post-meta">
                  <span><i class="fas fa-user"></i> {{ optional($post->user)->name ?? 'Người đăng' }}</span>
                  <span><i class="fas fa-map-marker-alt"></i> {{ optional($post->boardingHouse->address)->full_address ?? $post->address ?? 'Chưa rõ địa chỉ' }}</span>
                </div>
              </div>
              <div class="post-actions">
                <a href="{{ route('posts.show', $post->id) }}" class="view-btn">Xem chi tiết</a>
                <form method="POST" action="{{ route('favorites.remove', $post->id) }}" onsubmit="return confirm('Bạn chắc chắn muốn bỏ yêu thích tin này?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="remove-favorite-btn" title="Bỏ yêu thích">
                    <i class="fas fa-trash-alt"></i>
                  </button>
                </form>
              </div>
            </div>
          @endif
        @empty
          <p class="empty-message">Bạn chưa có tin đăng nào được yêu thích.</p>
        @endforelse
      </main>

      @if(isset($post) && $post->user)
      <aside class="seller-card">
        <div class="seller-info">
          <div class="seller-avatar">
            @php $avatarPath = 'storage/users/' . $post->user->id . '.jpg'; @endphp
            @if(file_exists(public_path($avatarPath)))
              <img src="{{ asset($avatarPath) }}" alt="{{ $post->user->name }}">
            @else
              <img src="https://via.placeholder.com/52" alt="Avatar">
            @endif
          </div>
          <div class="seller-details">
            <div class="name">{{ $post->user->name }}</div>
            <div class="meta">{{ $post->user->role ?? 'Cá nhân' }} • Hoạt động 20 giờ trước</div>
          </div>
        </div>
        <a href="tel:{{ $post->phone ?? '053222xxxx' }}" class="contact-btn phone-btn"><i class="fas fa-phone"></i><span>{{ $post->phone ?? '053222 ***' }}</span></a>
        <a href="#" class="contact-btn chat-btn-grey"><i class="fas fa-comment-dots"></i><span>Chat trực tiếp</span></a>
        <div class="question-chips-wrapper">
          <span class="question-chip" onclick="alert('Đang xử lý...')">Nhà này còn không ạ?</span>
          <span class="question-chip" onclick="alert('Đang xử lý...')">Thời hạn thuê?</span>
          <span class="question-chip" onclick="alert('Đang xử lý...')">Chi phí cọc?</span>
        </div>
      </aside>
      @endif
    </div>
  </div>

  <footer class="footer-wrapper">
    <div class="footer-container">
      <div class="footer-flex">
        <div class="footer-col">
          <h4>TẢI ỨNG DỤNG CHỢ TỐT</h4>
          <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=https://www.chotot.com" alt="QR Code" style="width: 100px; border-radius: 8px;">
        </div>
        <div class="footer-col">
          <h4>VỀ CHỢ TỐT</h4>
          <ul>
            <li><a href="#">Về Chợ Tốt</a></li>
            <li><a href="#">Quy chế hoạt động</a></li>
            <li><a href="#">Chính sách bảo mật</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4>LIÊN KẾT</h4>
          <div class="footer-social">
            <a href="#" title="Facebook"><i class="fab fa-facebook-square"></i></a>
            <a href="#" title="YouTube"><i class="fab fa-youtube"></i></a>
            <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
          </div>
        </div>
      </div>
      <div class="company-info">
        <p><strong>CÔNG TY TNHH CHỢ TỐT</strong> - GPDKKD: 0312120782</p>
        <p>📍 Tầng 18, Toà nhà UOA, số 6 Tân Trào, P. Tân Phú, Quận 7, TP.HCM</p>
      </div>
    </div>
  </footer>
</body>
</html>