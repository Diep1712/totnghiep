<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Trang Môi Giới - Nhất Tốt</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; font-family: 'Roboto', sans-serif; }
    body { margin: 0; background: #f3f3f3; }

    .header {
      background: white;
      padding: 12px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 1px 4px rgba(0,0,0,0.1);
    }

    .breadcrumb {
      padding: 12px 20px;
      font-size: 14px;
      color: #555;
    }

    .container {
      display: flex;
      padding: 0 20px;
      gap: 20px;
    }

    .left {
      width: 280px;
      background: white;
      padding: 16px;
      border-radius: 8px;
      box-shadow: 0 1px 4px rgba(0,0,0,0.1);
    }

    .profile-header {
      text-align: center;
    }

    .cover-photo {
      width: 100%;
      height: 80px;
      background-color: #ccc;
      border-radius: 6px;
      margin-bottom: 10px;
    }

    .avatar {
      width: 64px;
      height: 64px;
      border-radius: 50%;
      background-color: #999;
      margin: -32px auto 10px;
      border: 3px solid white;
    }

    .name {
      font-weight: bold;
      font-size: 16px;
      margin: 6px 0;
    }

    .rating {
      font-size: 12px;
      color: #888;
    }

    .contact-btn {
      background: #00a651;
      color: white;
      padding: 10px;
      border: none;
      width: 100%;
      margin: 14px 0;
      border-radius: 6px;
      font-weight: bold;
      font-size: 15px;
    }

    .section {
      margin-top: 14px;
    }

    .section h4 {
      margin: 10px 0 6px;
      font-size: 14px;
    }

    .section p {
      font-size: 13px;
      color: #444;
    }

    .section .area {
      background: #f5f5f5;
      padding: 8px;
      margin: 4px 0;
      border-radius: 4px;
    }

    .right {
      flex: 1;
    }

    .tabs {
      display: flex;
      gap: 20px;
      border-bottom: 2px solid #eee;
      margin-bottom: 12px;
    }

    .tab {
      padding: 10px 0;
      font-weight: bold;
      cursor: pointer;
      border-bottom: 3px solid transparent;
    }

    .tab.active {
      border-bottom: 3px solid #f60;
      color: #f60;
    }

    .property-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      gap: 14px;
    }

    .property-card {
      background: white;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    .property-card img {
      width: 100%;
      height: 130px;
      object-fit: cover;
    }

    .property-info {
      padding: 10px;
      font-size: 14px;
    }

    .property-info h3 {
      font-size: 14px;
      margin: 0 0 4px;
      line-height: 1.3em;
      height: 2.6em;
      overflow: hidden;
    }

    .price {
      color: red;
      font-weight: bold;
    }

    .location {
      font-size: 12px;
      color: #666;
    }

    .listing {
      margin-top: 20px;
    }

    .listing-item {
      background: white;
      display: flex;
      padding: 12px;
      border-radius: 8px;
      box-shadow: 0 1px 3px rgba(0,0,0,0.1);
      margin-bottom: 10px;
    }

    .listing-item img {
      width: 120px;
      height: 80px;
      object-fit: cover;
      border-radius: 6px;
      margin-right: 10px;
    }

    .listing-details h4 {
      margin: 0 0 4px;
      font-size: 14px;
      line-height: 1.3em;
    }

    .listing-details .price {
      color: red;
      font-weight: bold;
      margin-right: 8px;
    }

    .listing-details .author {
      font-size: 13px;
      color: #444;
      margin-top: 4px;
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
    <input type="text" placeholder="Bất động sản" style="padding: 6px; width: 300px;" />
    <button class="contact-btn" style="width: auto; padding: 6px 16px; font-size: 14px;">\u0110ĂNG TIN</button>
  </div>

  <!-- Breadcrumb -->
  <div class="breadcrumb">
    Nhà Tốt » Chuyên trang môi giới Bất động sản » Chuyên trang môi giới {{ $author->name }}
  </div>

  <!-- Content -->
  <div class="container">
    <!-- Left sidebar -->
    <div class="left">
      <div class="cover-photo"></div>
      <div class="avatar"></div>
      <div class="profile-header">
        <div class="name">{{ $author->name }}</div>
        <div class="rating">0.0 ★★★★★ (0 đánh giá)</div>
        <div class="text-sm text-gray-500">{{ $posts->count() }} tin đăng</div>
      </div>
      <a href="tel:{{ $author->phone ?? '#'}}">
        <button class="contact-btn">📞 Liên hệ</button>
      </a>

      <div class="section">
        <h4>GIỚi THIỆU</h4>
        <p>{{ $author->bio ?? 'Chưa có thông tin giới thiệu.' }}</p>
      </div>

      <div class="section">
        <h4>KHU VỰC HOẠT ĐỘNG</h4>
        @foreach($author->areas ?? [] as $area)
          <div class="area">{{ $area }}</div>
        @endforeach
      </div>
    </div>

    <!-- Right content -->
    <div class="right">
      <div class="tabs">
        <div class="tab active">NỔI BẬT</div>
        <div class="tab">TIN ĐĂNG</div>
        <div class="tab">ĐÁNH GIÁ</div>
      </div>

      <!-- Bài viết -->
      <div class="property-grid">
        @foreach($posts as $post)
          <a href="{{ route('posts.show', $post->id) }}" style="text-decoration: none; color: inherit;">
            <div class="property-card">
              <img src="{{ $post->image_url ?? 'https://via.placeholder.com/300x150' }}" />
              <div class="property-info">
                <h3>{{ $post->title }}</h3>
                <div><span class="price">{{ number_format($post->min_rent) }} đ</span> • {{ $post->min_area }} m²</div>
                <div class="location">{{ $post->address }}</div>
              </div>
            </div>
          </a>
        @endforeach
      </div>

      <div class="listing">
        @foreach($posts->take(2) as $post)
          <a href="{{ route('posts.show', $post->id) }}" style="text-decoration: none;">
            <div class="listing-item">
              <img src="{{ $post->image_url ?? 'https://via.placeholder.com/120x80' }}" />
              <div class="listing-details">
                <h4>{{ $post->title }}</h4>
                <div><span class="price">{{ number_format($post->min_rent) }} đ</span> • {{ $post->min_area }} m²</div>
                <div class="author">👤 {{ $author->name }}</div>
              </div>
            </div>
          </a>
        @endforeach
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer>
    <div class="footer-container">
      <!-- Giữ nguyên footer như bạn gửi -->
    </div>
    <div class="footer-bottom">
      © 2025 Nhà Tốt. Một sản phẩm của Chợ Tốt
    </div>
  </footer>

</body>
</html>