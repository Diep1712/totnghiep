<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>{{ $post->title ?? 'Chi tiết nhà' }} | Nhà Tốt</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
 <style>
    * { box-sizing:border-box; font-family:'Inter',sans-serif; margin:0; padding:0; }
    body { background:#f9f9fb; color:#333; }

    /* ─────────────────── HEADER ─────────────────── */
    .header { background:#fff; display:flex; justify-content:space-between; align-items:center; padding:16px 40px; box-shadow:0 2px 10px rgba(0,0,0,0.05); }
    .logo { display:flex; align-items:center; gap:16px; }
    .search-bar { padding:8px 14px; border:1px solid #ddd; border-radius:8px; width:320px; }
    .post-btn { background:#f60; color:#fff; padding:10px 20px; border:none; border-radius:8px; font-weight:600; cursor:pointer; }

    /* ─────────────────── BREADCRUMB ─────────────────── */
    .breadcrumb { padding:16px 40px; font-size:14px; color:#777; }

    /* ─────────────────── MAIN LAYOUT ─────────────────── */
    .container { display:flex; gap:40px; padding:0 40px 60px; width:60%; margin:0 auto; }

    /* ───── Left column (gallery, price, table) ───── */
    .left-panel { flex:2; }
    .main-image { position:relative; }
    .main-image img { width:100%; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.08); }
    /* CTA overlay */
    .cta-group { position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); display:flex; flex-direction:column; gap:8px; z-index:5; }
    .cta-group button { min-width:140px; padding:10px 20px; border:none; border-radius:24px; font-weight:600; font-size:14px; cursor:pointer; box-shadow:0 2px 8px rgba(0,0,0,0.1); display:flex; align-items:center; justify-content:center; gap:6px; }
    .cta-call{background:#00a651;color:#fff;} .cta-sms{background:#fff;color:#00a651;border:1px solid #00a651;} .cta-chat{background:#fff;color:#333;border:1px solid #ccc;}
    .floating-post{position:absolute;bottom:16px;left:50%;transform:translateX(-50%);background:#ff7020;color:#fff;padding:10px 28px;border-radius:24px;font-weight:600;box-shadow:0 2px 10px rgba(0,0,0,0.15);cursor:pointer;}
    .thumbnails{display:flex;gap:10px;margin-top:16px;} .thumbnails img{width:80px;height:80px;border-radius:8px;object-fit:cover;cursor:pointer;border:2px solid transparent;} .thumbnails img.active{border-color:#f60;}

    /* Price box */
    .price-section{background:#fff;padding:24px;margin-top:24px;border-radius:16px;box-shadow:0 4px 12px rgba(0,0,0,0.05);} .price-line{font-size:28px;font-weight:700;color:#d00000;} .meta-line{font-size:14px;color:#666;margin-top:6px;}
    .price-indicator{margin-top:18px;} .progress-track{background:#eee;border-radius:4px;height:6px;position:relative;} .progress-fill{background:#00a651;border-radius:4px 0 0 4px;height:100%;width:68%;} .progress-label{position:absolute;top:-22px;left:calc(68% - 40px);background:#000;color:#fff;padding:2px 6px;font-size:10px;border-radius:4px;}

    /* Property details */
    .property-details{margin-top:32px;background:#fff;padding:24px;border-radius:16px;box-shadow:0 4px 12px rgba(0,0,0,0.05);} .property-details table{width:100%;border-collapse:collapse;font-size:14px;} .property-details td{padding:8px 0;color:#555;} .property-details td:first-child{width:40%;font-weight:600;color:#333;}

    /* ───── Right column (user box) ───── */
    .right-panel{flex:1;background:#fff;padding:24px;border-radius:16px;box-shadow:0 4px 12px rgba(0,0,0,0.05);height:fit-content;} .user-info{display:flex;align-items:center;gap:12px;margin-bottom:24px;} .avatar{width:48px;height:48px;background:#ccc;border-radius:50%;} .user-details p{margin:0;line-height:1.3;}
    .call-button,.chat-button{width:100%;padding:12px;border:none;border-radius:8px;font-size:16px;font-weight:600;cursor:pointer;margin-bottom:12px;} .call-button{background:#00a651;color:#fff;} .chat-button{background:#f3f3f3;}
    .quick-questions{display:flex;flex-wrap:wrap;gap:8px;} .quick-questions button{background:#eee;border:none;padding:6px 14px;border-radius:20px;font-size:13px;cursor:pointer;}

    /* ─────────────────── DESCRIPTION ─────────────────── */
    .description{margin:40px auto 0;padding:24px 40px;background:#fff;border-radius:16px;box-shadow:0 2px 10px rgba(0,0,0,0.05);line-height:1.6;width:60%;}

    /* ─────────────────── LISTINGS (sale & rent) ─────────────────── */
    .section-title{font-size:20px;font-weight:600;margin:40px auto 16px;width:60%;}
    .cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:20px;padding:0 0 60px;width:60%;margin:0 auto 60px;}
    .card{background:#fff;padding:16px;border-radius:12px;box-shadow:0 2px 10px rgba(0,0,0,0.05);} .card img{width:100%;height:150px;object-fit:cover;border-radius:8px;margin-bottom:10px;} .card h4{font-size:16px;margin-bottom:4px;} .card p{font-size:14px;color:#666;margin:2px 0;}

    /* ─────────────────── FOOTER ─────────────────── */
    footer{background:#fff;padding:60px 40px;margin-top:60px;border-top:1px solid #eee;font-size:14px;} .footer-container{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:40px;max-width:1200px;margin:auto;} .footer-column h4{font-size:16px;margin-bottom:12px;} .footer-column p{margin:6px 0;font-size:13px;} .footer-bottom{text-align:center;margin-top:30px;color:#aaa;}

    /* Responsive for mobile */
    @media(max-width:768px){
      .container{flex-direction:column;width:90%!important;padding:0 20px 40px;}
      .description,.section-title,.cards{width:90%!important;}
    }
  </style>
</head>
<body>
  <!-- ─────────────────── HEADER ─────────────────── -->
  <header class="header">
    <div class="logo">
      <img src="https://static.nhatot.com/images/logo/nt_logo_doweb.png" alt="Nhà Tốt" height="32">
      <input class="search-bar" type="text" placeholder="Tìm kiếm bất động sản...">
    </div>
    <button class="post-btn">ĐĂNG TIN</button>
  </header>

  <!-- ─────────────────── BREADCRUMB ─────────────────── -->
  <nav class="breadcrumb">
    Nhà Tốt » Bán Nhà » <strong>{{ $post->title }}</strong>
  </nav>

  <!-- ─────────────────── CONTENT ─────────────────── -->
  <section class="container">
    <!-- Left -->
    <div class="left-panel">
      <!-- Image gallery -->
      <div class="main-image">
        <img src="{{ $post->image_url ?? 'https://via.placeholder.com/800x533' }}" alt="Main image">

        <!-- CTA overlay -->
     

        <!-- Floating orange button -->
        <button class="floating-post">Đăng nhanh · Bán gọn</button>
      </div>
      <!-- Thumbnails -->
      <div class="thumbnails">
        <img src="{{ $post->image_url ?? 'https://via.placeholder.com/100' }}" class="active">
        <img src="https://via.placeholder.com/100">
        <img src="https://via.placeholder.com/100">
        <img src="https://via.placeholder.com/100">
      </div>

      <!-- Price overview -->
      <div class="price-section">
        <div class="price-line">{{ $post->price ?? '1,75 tỷ' }}</div>
        <div class="meta-line">{{ $post->price_per_m2 ?? '54,69 triệu/m²' }} · {{ $post->area ?? '32 m²' }}</div>
        <div class="meta-line" style="margin-top:4px;">{{ $post->bedrooms ?? '2 PN' }} · {{ $post->direction ?? 'Hướng Tây' }} · {{ $post->way ?? 'Nhà ngõ, hẻm' }}</div>

        <!-- price indicator bar -->
        <div class="price-indicator">
          <small>Đơn giá đang thấp hơn khoảng giá phổ biến tại {{ $post->ward ?? 'Phường Bình Hưng Hòa B' }}</small>
          <div class="progress-track">
            <div class="progress-fill"></div>
            <span class="progress-label">{{ $post->price_per_m2 ?? '54,69 triệu/m²' }}</span>
          </div>
        </div>
      </div>

      <!-- Property details table -->
      <div class="property-details">
        <table>
          <tr>
            <td>Loại hình nhà ở</td><td>{{ $post->type ?? 'Nhà ngõ, hẻm' }}</td>
          </tr>
          <tr>
            <td>Diện tích đất</td><td>{{ $post->area ?? '32 m²' }}</td>
          </tr>
          <tr>
            <td>Diện tích sử dụng</td><td>{{ $post->use_area ?? '32 m²' }}</td>
          </tr>
          <tr>
            <td>Giá/m²</td><td>{{ $post->price_per_m2 ?? '54,69 triệu/m²' }}</td>
          </tr>
          <tr>
            <td>Giấy tờ pháp lý</td><td>{{ $post->legal ?? 'Sổ chung / công chứng vi bằng' }}</td>
          </tr>
          <tr>
            <td>Số phòng ngủ</td><td>{{ $post->bedrooms ?? '2 phòng' }}</td>
          </tr>
        </table>
      </div>
    </div>

    <!-- Right -->
    <aside class="right-panel">
      <div class="user-info">
        <div class="avatar"></div>
        <div class="user-details">
          <p><strong>{{ $post->user->name ?? 'Người đăng' }}</strong></p>
          <p style="font-size: 13px; color: #888;">Cá nhân • Hoạt động 20 giờ trước</p>
        </div>
      </div>

      <button class="call-button">📞 {{ $post->phone ?? '053222 ***' }}</button>
      <button class="chat-button">💬 Chat trực tiếp</button>

      <div class="quick-questions">
        <button>Nhà này còn không ạ?</button>
        <button>Thời hạn thuê?</button>
        <button>Chi phí cọc?</button>
      </div>
    </aside>
  </section>

  <!-- Description -->
  <section class="description">
    <h3 style="margin-bottom: 16px;">Mô tả chi tiết</h3>
    <p>{{ $post->description ?? 'Không có mô tả chi tiết.' }}</p>
  </section>

  <h2 class="section-title">Mua bán bất động sản</h2>
  <div class="cards">
    @foreach($sales as $post)
      <div class="card">
        <a href="{{ route('posts.show', $post->id) }}">
          <img src="{{ $post->image_url ?? 'https://via.placeholder.com/200x150' }}" alt="{{ $post->title }}">
        </a>
        <h4>
          <a href="{{ route('posts.show', $post->id) }}" style="text-decoration: none; color: inherit;">
            {{ $post->title }}
          </a>
        </h4>
        <p>{{ $post->min_area }} m² - {{ number_format($post->min_rent) }} VNĐ</p>
        <p>{{ $post->address }}</p>
        <form method="POST" action="{{ route('favorite-posts.toggle', $post->id) }}">
          @csrf
          <button type="submit" style="background: none; border: none; color: red; cursor: pointer; margin-top: 6px;">
            <i class="fas fa-heart"></i> Yêu thích
          </button>
        </form>
      </div>
    @endforeach
  </div>

  <!-- Cho thuê bất động sản -->
  <h2 class="section-title">Cho thuê bất động sản</h2>
  <div class="cards">
    @foreach($sales as $post)
      <div class="card">
        <a href="{{ route('posts.show', $post->id) }}">
          <img src="{{ $post->image_url ?? 'https://via.placeholder.com/200x150' }}" alt="{{ $post->title }}">
        </a>
        <h4>
          <a href="{{ route('posts.show', $post->id) }}" style="text-decoration: none; color: inherit;">
            {{ $post->title }}
          </a>
        </h4>
        <p>{{ $post->min_area }} m² - {{ number_format($post->min_rent) }} VNĐ/tháng</p>
        <p>{{ $post->address }}</p>
        <form method="POST" action="{{ route('favorite-posts.toggle', $post->id) }}">
          @csrf
          <button type="submit" style="background: none; border: none; color: red; cursor: pointer; margin-top: 6px;">
            <i class="fas fa-heart"></i> Yêu thích
          </button>
        </form>
      </div>
    @endforeach
  </div>


  <!-- ─────────────────── FOOTER ─────────────────── -->
  <footer>
    <div class="footer-container">
      <div class="footer-column">
        <h4>TẢI ỨNG DỤNG NHÀ TỐT</h4>
        <img src="https://via.placeholder.com/80x80" alt="QR">
      </div>
      <div class="footer-column">
        <h4>HỖ TRỢ KHÁCH HÀNG</h4>
        <p>Trung tâm trợ giúp</p>
        <p>An toàn giao dịch</p>
      </div>
      <div class="footer-column">
        <h4>VỀ NHÀ TỐT</h4>
        <p>Giới thiệu</p>
        <p>Chính sách bảo mật</p>
      </div>
      <div class="footer-column">
        <h4>LIÊN KẾT</h4>
        <p>📘 Facebook</p>
        <p>📺 YouTube</p>
      </div>
    </div>
    <div class="footer-bottom">© 2025 Nhà Tốt. Một sản phẩm của Chợ Tốt</div>
  </footer>
</body>
</html>
