<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Tin đăng đã lưu | Chợ Tốt</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
  <style>
    *{box-sizing:border-box;font-family:'Roboto',sans-serif}
    body{margin:0;background:#f5f5f5;display:flex;flex-direction:column;min-height:100vh}

    /* ---------------- HEADER ---------------- */
    .header{background:#ffc400;display:flex;align-items:center;justify-content:space-between;padding:10px 20px}
    .header input{padding:6px 12px;border:none;border-radius:4px;width:320px}
    .header-right{display:flex;align-items:center;gap:20px}
    .header-right button{background:#ff6600;color:#fff;font-weight:bold;padding:8px 14px;border:none;border-radius:4px}

    /* ---------------- BREADCRUMB ---------------- */
    .breadcrumb{background:#fff;padding:14px 20px;font-size:14px;color:#555}

    /* ---------------- LAYOUT ---------------- */
    .content-wrapper{flex:1;display:flex;justify-content:center;margin:20px 0}
    .main{width:60%;display:flex;gap:24px}

    /* ---------------- FAVORITE LIST ---------------- */
    .fav-list{flex:1}
    h2{font-size:18px;margin:0 0 16px}
    .post-card{display:flex;align-items:center;justify-content:space-between;padding:12px;border:1px solid #eee;border-radius:6px;margin-bottom:12px;background:#fff}
    .post-card img{width:120px;height:80px;object-fit:cover;border-radius:4px;margin-right:16px}
    .post-info{flex:1;display:flex;gap:16px}
    .post-details{display:flex;flex-direction:column}
    .post-details h4{margin:0;font-size:15px}
    .price{color:#d70018;font-weight:700;margin:6px 0}
    .post-meta{font-size:13px;color:#777}
    .post-actions{display:flex;flex-direction:column;align-items:flex-end}
    .view-btn{border:1px solid green;color:green;background:#fff;padding:6px 14px;border-radius:20px;text-decoration:none;margin-bottom:6px;font-size:13px}
    .heart{background:none;border:none;font-size:18px;color:#d70018;cursor:pointer}

    /* ---------------- SELLER CARD ---------------- */
    .seller-card{width:250px;background:#fff;border-radius:12px;box-shadow:0 2px 6px rgba(0,0,0,.08);padding:20px;font-size:14px;height:max-content}
    .seller-avatar{width:60px;height:60px;border-radius:50%;background:#d2d2d2}
    .phone-btn{display:block;width:100%;text-align:center;background:#05a142;color:#fff;font-weight:700;padding:10px 0;border-radius:6px;margin:16px 0;text-decoration:none}
    .chat-btn-grey{display:block;width:100%;text-align:center;background:#eee;color:#555;font-weight:600;padding:8px 0;border-radius:6px;text-decoration:none;margin-bottom:12px}
    .question-chip{display:inline-block;background:#f1f3f4;color:#444;padding:6px 12px;border-radius:20px;font-size:13px;margin:4px 4px 0 0}

    /* ---------------- FOOTER ---------------- */
    .footer{background:#fff;padding:30px 20px;display:flex;justify-content:space-around;font-size:14px;color:#444;margin-top:40px}
    .footer-column h4{margin-bottom:10px}
    .footer-column p{margin:4px 0;font-size:13px}
    .footer img{height:28px;margin-top:10px}
    .qr img{width:100px;margin:6px 0}
  </style>
</head>
<body>
  <!-- HEADER -->
  <div class="header">
    <img src="https://static.chotot.com/storage/default_images/pty/common/logos-m/ct-logo-light.png" height="30" />
    <input type="text" placeholder="Tìm kiếm sản phẩm trên Chợ Tốt" />
    <div class="header-right"><button>ĐĂNG TIN</button></div>
  </div>

  <!-- BREADCRUMB -->
  <div class="breadcrumb">Chợ Tốt » Tin đăng đã lưu</div>

  <!-- MAIN WRAPPER (center 60%) -->
  <div class="content-wrapper">
    <div class="main">
      <!-- FAVORITE LIST -->
      <div class="fav-list">
        <h2>Tin đăng đã lưu ({{ count($favorites) }} tin)</h2>
        @forelse($favorites as $favorite)
          @php $post = $favorite->post; @endphp
          <div class="post-card">
            <div class="post-info">
              <img src="{{ $post->image_url ?? 'https://via.placeholder.com/120x80' }}" alt="{{ $post->title }}" />
              <div class="post-details">
                <h4><a href="{{ route('posts.show', $post->id) }}">{{ $post->title }}</a></h4>
                <div class="price">{{ number_format($post->min_rent) }} đ</div>
                <div class="post-meta">{{ $post->author->name ?? 'Cá nhân' }} • {{ $post->address }}</div>
              </div>
            </div>
            <div class="post-actions">
              <a href="{{ route('posts.show', $post->id) }}" class="view-btn">Xem tin</a>
              <form method="POST" action="{{ route('favorites.remove', $post->id) }}">
                @csrf @method('DELETE')
                <button class="heart" title="Xoá khỏi yêu thích">❤️</button>
              </form>
            </div>
          </div>
        @empty
          <p>Hiện bạn chưa lưu tin nào.</p>
        @endforelse
      </div>

      <!-- SELLER CARD (bạn có thể lặp động theo tác giả bài viết) -->
      <aside class="seller-card">
        <div style="display:flex;gap:12px;align-items:center">
          <div class="seller-avatar"></div>
          <div>
            <div style="font-weight:600">Người đăng</div>
            <div style="font-size:12px;color:#777">Cá nhân • Hoạt động 20&nbsp;giờ trước</div>
          </div>
        </div>
        <a href="tel:053222xxxx" class="phone-btn">📞&nbsp; 053222 ***</a>
        <a href="#" class="chat-btn-grey">💬&nbsp; Chat trực tiếp</a>
        <div style="margin-top:4px">
          <span class="question-chip">Nhà này còn không ạ?</span>
          <span class="question-chip">Thời hạn thuê?</span>
          <span class="question-chip">Chi phí cọc?</span>
        </div>
      </aside>
    </div>
  </div>

  <!-- FOOTER (giữ nguyên) -->
  <div class="footer">
    <div class="footer-column qr">
      <h4>TẢI ỨNG DỤNG CHỢ TỐT</h4>
      <img src="https://via.placeholder.com/80x80" />
      <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5f/Download_on_the_App_Store_Badge.svg/512px-Download_on_the_App_Store_Badge.svg.png" height="30" />
      <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/78/Google_Play_Store_badge_EN.svg/512px-Google_Play_Store_badge_EN.svg.png" height="30" />
    </div>
    <div class="footer-column"><h4>HỖ TRỢ</h4><p>Trung tâm trợ giúp</p><p>An toàn mua bán</p><p>Liên hệ hỗ trợ</p></div>
    <div class="footer-column"><h4>VỀ CHỢ TỐT</h4><p>Giới thiệu</p><p>Quy chế</p><p>Chính sách</p><p>Tuyển dụng</p></div>
    <div class="footer-column"><h4>LIÊN KẾT</h4><p>🔵 Facebook</p><p>🔴 YouTube</p><p>🔷 LinkedIn</p><h4>CHỨNG NHẬN</h4><img src="https://via.placeholder.com/100x30" /></div>
  </div>
</body>
</html>