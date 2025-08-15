<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $post->title ?? 'Chi tiết nhà' }} | Nhà Tốt</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
        --primary-color: #f60;
        --success-color: #00a651;
        --text-dark: #222;
        --text-light: #666;
        --border-color: #e5e5e5;
        --bg-light: #f9f9fb;
        --bg-white: #fff;
        --danger-color: #d00000;
    }

    * { box-sizing: border-box; font-family: 'Inter', sans-serif; margin: 0; padding: 0; }
    body { background: var(--bg-light); color: var(--text-dark); }
    a { text-decoration: none; color: inherit; }

    /* ─────────────────── HEADER ─────────────────── */
    .header {
        background: var(--bg-white);
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 40px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        position: sticky;
        top: 0;
        z-index: 1000;
    }
    .header .logo { display: flex; align-items: center; gap: 20px; }
    .header .search-bar {
        padding: 9px 16px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        width: 350px;
        font-size: 14px;
    }
    .header .post-btn {
        background: var(--primary-color);
        color: var(--bg-white);
        padding: 10px 22px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.2s;
    }
    .header .post-btn:hover { background-color: #e05600; }
    
    /* ─────────────────── BREADCRUMB ─────────────────── */
    .breadcrumb-wrapper {
        padding: 18px 40px;
        font-size: 14px;
        color: var(--text-light);
        background: var(--bg-white);
        border-bottom: 1px solid var(--border-color);
    }
    .breadcrumb-wrapper strong { color: var(--text-dark); }
    
    /* ─────────────────── MAIN LAYOUT ─────────────────── */
    .page-container {
        max-width: 1200px;
        margin: 24px auto 0;
        padding: 0 20px;
    }
    .main-layout { display: flex; gap: 30px; align-items: flex-start; }

    /* ───── Left column (gallery, price, table) ───── */
    .left-panel { flex: 2.5; min-width: 0; }
    
    .gallery .main-image img {
        width: 100%;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        background: #eee;
        min-height: 400px;
        object-fit: cover;
    }
    .gallery .thumbnails { display: flex; gap: 12px; margin-top: 16px; flex-wrap: wrap; }
    .gallery .thumbnail-item {
        width: 90px;
        height: 70px;
        border-radius: 8px;
        object-fit: cover;
        cursor: pointer;
        border: 2px solid transparent;
        transition: border-color 0.2s, transform 0.2s;
    }
    .gallery .thumbnail-item:hover { transform: scale(1.05); }
    .gallery .thumbnail-item.active { border-color: var(--primary-color); }
    
    /* Price box */
    .price-section {
        background: var(--bg-white);
        padding: 24px;
        margin-top: 24px;
        border-radius: 12px;
        border: 1px solid var(--border-color);
    }
    .price-section .price-line { font-size: 32px; font-weight: 700; color: var(--danger-color); }
    .price-section .meta-line { font-size: 15px; color: var(--text-light); margin-top: 6px; }
    
    /* Price Indicator */
    .price-indicator { margin-top: 20px; }
    .price-indicator small { display: block; margin-bottom: 8px; font-size: 13px; color: var(--text-light); }
    .price-indicator .progress-track { background: #f0f0f0; border-radius: 5px; height: 8px; position: relative; }
    .price-indicator .progress-fill { background: var(--success-color); border-radius: 5px; height: 100%; }
    .price-indicator .progress-label {
        position: absolute;
        top: -28px;
        transform: translateX(-50%);
        background: var(--text-dark);
        color: var(--bg-white);
        padding: 4px 8px;
        font-size: 12px;
        border-radius: 5px;
        white-space: nowrap;
    }
    .price-indicator .progress-label::after { /* Tooltip arrow */
        content: '';
        position: absolute;
        top: 100%;
        left: 50%;
        margin-left: -5px;
        border-width: 5px;
        border-style: solid;
        border-color: var(--text-dark) transparent transparent transparent;
    }
    
    /* Property details */
    .section-block {
        margin-top: 24px;
        background: var(--bg-white);
        padding: 24px;
        border-radius: 12px;
        border: 1px solid var(--border-color);
    }
    .section-block h3 { font-size: 20px; margin-bottom: 16px; padding-bottom: 10px; border-bottom: 1px solid var(--border-color); }
    .property-details table { width: 100%; border-collapse: collapse; font-size: 15px; }
    .property-details td { padding: 12px 8px; color: var(--text-light); border-bottom: 1px solid #f5f5f5; }
    .property-details tr:last-child td { border-bottom: none; }
    .property-details td:first-child { width: 35%; font-weight: 600; color: var(--text-dark); }
    .property-details tr:nth-child(even) { background-color: #fafafa; } /* Zebra striping */
    
    /* ───── Right column (user box) ───── */
    .right-panel {
        flex: 1;
        background: var(--bg-white);
        padding: 24px;
        border-radius: 12px;
        border: 1px solid var(--border-color);
        height: fit-content;
        position: sticky; /* The magic! */
        top: 90px; /* Header height + some margin */
    }
    .user-info { display: flex; align-items: center; gap: 14px; margin-bottom: 24px; }
    .avatar img { width: 52px; height: 52px; border-radius: 50%; object-fit: cover; }
    .user-details p { margin: 0; line-height: 1.4; }
    .user-details p strong { font-size: 16px; }
    .user-details .meta { font-size: 13px; color: #888; }
    
    .contact-btn {
        width: 100%; padding: 12px; border: none; border-radius: 8px;
        font-size: 16px; font-weight: 600; cursor: pointer;
        margin-bottom: 12px; display: flex; align-items: center;
        justify-content: center; gap: 8px; transition: opacity 0.2s;
    }
    .contact-btn:hover { opacity: 0.9; }
    .call-button { background: var(--success-color); color: var(--bg-white); }
    .chat-button { background: #f0f0f0; color: var(--text-dark); }
    
    .quick-questions { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 16px; }
    .quick-questions button {
        background: #f0f0f0;
        border: 1px solid #e0e0e0;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 13px;
        cursor: pointer;
        transition: background-color 0.2s, border-color 0.2s;
    }
    .quick-questions button:hover { background-color: #e5e5e5; }
    
    /* ─────────────────── DESCRIPTION ─────────────────── */
    .description p { line-height: 1.7; color: #444; }

    /* ─────────────────── RELATED LISTINGS ─────────────────── */
    .related-listings { margin-top: 40px; }
    .related-listings .section-title { font-size: 22px; font-weight: 600; margin-bottom: 20px; }
    .cards { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 20px; }
    
    .card {
        background: var(--bg-white);
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid var(--border-color);
        transition: transform 0.2s, box-shadow 0.2s;
        position: relative;
    }
    .card:hover { transform: translateY(-5px); box-shadow: 0 6px 15px rgba(0,0,0,0.08); }
    .card img { width: 100%; height: 180px; object-fit: cover; display: block; }
    .card-content { padding: 12px 15px; }
    .card h4 {
        font-size: 16px;
        margin-bottom: 8px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 40px;
    }
    .card p { font-size: 14px; color: var(--text-light); margin: 4px 0; }
    .card .price { font-weight: bold; color: var(--danger-color); font-size: 15px; margin-top: 8px; }
    .favorite-btn {
        position: absolute; top: 10px; right: 10px; background: rgba(255,255,255,0.8);
        border: none; color: #ccc; cursor: pointer; width: 36px; height: 36px;
        border-radius: 50%; font-size: 18px; display: flex; align-items: center;
        justify-content: center; transition: all 0.2s ease;
    }
    .favorite-btn:hover { background: white; transform: scale(1.1); }
    .favorite-btn .fa-heart { color: red; }
    
    /* ─────────────────── FOOTER ─────────────────── */
    .footer-wrapper {
        background-color: var(--bg-white);
        padding: 50px 0 20px;
        font-size: 14px;
        color: var(--text-dark);
        margin-top: 60px;
        border-top: 1px solid var(--border-color);
    }
    .footer-container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
    .footer-flex { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 32px; }
    .footer-col { flex: 1; min-width: 240px; }
    .footer-col h4 { font-size: 16px; margin-bottom: 15px; }
    .footer-col ul { list-style: none; padding: 0; }
    .footer-col a { color: var(--text-light); margin-bottom: 10px; display: inline-block; }
    .footer-col a:hover { color: var(--primary-color); }
    .footer-social { display: flex; gap: 16px; margin-top: 8px; }
    .footer-social a { font-size: 24px; }
    .footer-app img { height: 40px; }
    .certification img { height: 45px; margin-top: 15px; }
    .company-info {
        font-size: 12px; color: var(--text-light); line-height: 1.6;
        text-align: center; margin-top: 40px; border-top: 1px solid #eee; padding-top: 20px;
    }

    /* Responsive */
    @media(max-width: 1024px) {
        .right-panel { position: static; } /* Disable sticky on smaller screens */
        .main-layout { flex-direction: column; }
    }
    @media(max-width: 768px) {
        .header { flex-direction: column; gap: 12px; padding: 12px 20px; }
        .header .search-bar { width: 100%; }
        .breadcrumb-wrapper { padding: 16px 20px; }
    }
  </style>
</head>
<body>
  <header class="header">
    <div class="logo">
      <img src="https://static.nhatot.com/images/logo/nt_logo_doweb.png" alt="Nhà Tốt" height="32">
      <input class="search-bar" type="text" placeholder="Tìm kiếm trên Nhà Tốt...">
    </div>
    <button class="post-btn">ĐĂNG TIN</button>
  </header>

  <nav class="breadcrumb-wrapper">
    <div class="page-container">
        Nhà Tốt » Bán Nhà » <strong>{{ $post->title }}</strong>
    </div>
  </nav>

  <div class="page-container">
    <div class="main-layout">
      <div class="left-panel">
        <section class="gallery">
          <div class="main-image">
            <img id="mainDisplay" src="{{ asset('storage/' . ($post->images->first()->image_url ?? 'images/placeholder-lg.jpg')) }}" alt="Main image">
          </div>
          <div class="thumbnails">
            @foreach($post->images as $index => $image)
              <img class="thumbnail-item {{ $index == 0 ? 'active' : '' }}" src="{{ asset('storage/' . $image->image_url) }}" alt="Thumbnail" onclick="document.getElementById('mainDisplay').src=this.src; document.querySelectorAll('.thumbnail-item').forEach(el=>el.classList.remove('active')); this.classList.add('active');">
            @endforeach
            @if($post->images->isEmpty())
              @for($i = 0; $i < 4; $i++)
                <img class="thumbnail-item" src="{{ asset('images/placeholder-sm.jpg') }}" alt="Placeholder">
              @endfor
            @endif
          </div>
        </section>

        <section class="price-section">
          <div class="price-line">
            <span>{{ number_format($post->prices ?? 0) }} VNĐ</span>
          </div>
          <div class="meta-line">
            <span>Diện tích: {{ $post->area }} m²</span>
          </div>
          @if($post->price_per_m2)
            <div class="price-indicator">
              <small>Đơn giá tại {{ $post->ward ?? 'khu vực này' }}</small>
              <div class="progress-track">
                <div class="progress-fill" style="width: 68%;">
                  <span class="progress-label" style="left: 68%;">
                    {{ number_format($post->price_per_m2, 0, ',', '.') }} VNĐ/m²
                  </span>
                </div>
              </div>
            </div>
          @endif
        </section>

        <section class="section-block property-details">
            <h3>Thông tin chi tiết</h3>
            <table>
                <tr>
                    <td>Loại hình</td>
                    <td>{{ [1 => 'Nhà bán', 2 => 'Nhà cho thuê'][$post->type] ?? 'Nhà ngõ, hẻm' }}</td>
                </tr>
                @if($post->boardingHouse)
                    <tr>
                        <td>Địa chỉ</td>
                        <td>{{ $post->boardingHouse->address->full_address ?? 'Chưa có' }}</td>
                    </tr>
                    <tr>
                        <td>Giá điện</td>
                        <td>{{ number_format($post->boardingHouse->electricity_price) }} VNĐ/kWh</td>
                    </tr>
                    <tr>
                        <td>Giá nước</td>
                        <td>{{ number_format($post->boardingHouse->water_price) }} VNĐ/m³</td>
                    </tr>
                    <tr>
                        <td>Chi phí khác</td>
                        <td>{{ number_format($post->boardingHouse->other_price) }} VNĐ</td>
                    </tr>
                @endif
            </table>
        </section>

        <section class="section-block description">
            <h3>Mô tả chi tiết</h3>
            <p>{{ $post->description ?? 'Không có mô tả chi tiết.' }}</p>
        </section>
      </div>

      <aside class="right-panel">
        <div class="user-info">
          <div class="avatar">
            @php $avatarPath = 'storage/users/' . $post->user->id . '.jpg'; @endphp
            @if(file_exists(public_path($avatarPath)))
              <img src="{{ asset($avatarPath) }}" alt="{{ $post->user->name }}">
            @else
              <img src="https://via.placeholder.com/52" alt="Avatar">
            @endif
          </div>
          <div class="user-details">
            <p><strong>{{ $post->user->name ?? 'Người đăng' }}</strong></p>
            <p class="meta">{{ $post->user->role ?? 'Cá nhân' }} • Hoạt động 20 giờ trước</p>
          </div>
        </div>

        <button class="contact-btn call-button">
          <i class="fas fa-phone"></i>
          <span>{{ $post->phone ?? '053222 ***' }}</span>
        </button>
        <button class="contact-btn chat-button">
          <i class="fas fa-comment-dots"></i>
          <span>Chat với người bán</span>
        </button>
        
        <div class="quick-questions">
          <button onclick="alert('Đang xử lý...')">Nhà này còn không ạ?</button>
          <button onclick="alert('Đang xử lý...')">Thời hạn thuê?</button>
          <button onclick="alert('Đang xử lý...')">Chi phí cọc?</button>
        </div>
      </aside>
    </div>

    <section class="related-listings">
        <h2 class="section-title">Tin đăng tương tự</h2>
        <div class="cards">
            @foreach($sales as $relatedPost)
                <div class="card">
                    <a href="{{ route('posts.show', $relatedPost->id) }}">
                        @if ($relatedPost->images->isNotEmpty())
                            <img src="{{ asset('storage/' . $relatedPost->images->first()->image_url) }}" alt="Ảnh bài viết">
                        @else
                            <img src="https://via.placeholder.com/260x180" alt="Không có ảnh">
                        @endif
                    </a>
                    <div class="card-content">
                        <h4><a href="{{ route('posts.show', $relatedPost->id) }}">{{ $relatedPost->title }}</a></h4>
                        <p><strong>Diện tích:</strong> {{ $relatedPost->area }} m²</p>
                        <p class="price">{{ number_format($relatedPost->prices) }} ₫</p>
                    </div>
                    <form method="POST" action="{{ route('favorite-posts.toggle', $relatedPost->id) }}">
                        @csrf
                        <button type="submit" class="favorite-btn" title="Yêu thích">
                            <i class="fas fa-heart"></i>
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    </section>
  </div>

  <footer class="footer-wrapper">
    <div class="footer-container">
      <div class="footer-flex">
        <div class="footer-col">
          <h4>TẢI ỨNG DỤNG NHÀ TỐT</h4>
          <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=https://www.chotot.com" alt="QR Code" style="width: 100px; border-radius: 8px;">
          <div class="footer-app" style="margin-top: 15px;">
            <a href="#"><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/78/Google_Play_Store_badge_EN.svg/135px-Google_Play_Store_badge_EN.svg.png" alt="Get it on Google Play"></a>
          </div>
        </div>
        <div class="footer-col">
          <h4>VỀ NHÀ TỐT</h4>
          <ul>
            <li><a href="#">Về Nhà Tốt</a></li>
            <li><a href="#">Quy chế hoạt động sàn</a></li>
            <li><a href="#">Chính sách bảo mật</a></li>
            <li><a href="#">Giải quyết tranh chấp</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4>LIÊN KẾT</h4>
          <div class="footer-social">
            <a href="#" title="Facebook"><i class="fab fa-facebook-square"></i></a>
            <a href="#" title="YouTube"><i class="fab fa-youtube"></i></a>
            <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
          </div>
          <div class="certification">
            <a href="http://online.gov.vn/Home/WebDetails/10940" target="_blank" rel="noopener noreferrer">
              <img src="http://online.gov.vn/PublicImages/2015/08/27/11/20150827110756-dathongbao.png" alt="Đã đăng ký Bộ Công Thương">
            </a>
          </div>
        </div>
      </div>
      <div class="company-info">
        <p><strong>CÔNG TY TNHH CHỢ TỐT</strong> - GPDKKD: 0312120782</p>
        <p>📍 Tầng 18, Toà nhà UOA, số 6 Tân Trào, P. Tân Phú, Quận 7, TP.HCM</p>
        <p>📧 trogiup@chotot.vn - 📞 19003003</p>
      </div>
    </div>
  </footer>
</body>
</html>