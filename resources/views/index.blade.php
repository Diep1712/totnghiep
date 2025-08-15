<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Trang chủ - Nhà Tốt</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    :root {
      --primary-color: orange;
      --text-dark: #333;
      --text-light: #666;
      --border-color: #ddd;
      --background-light: #f9f9f9;
    }

    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background-color: var(--background-light);
      color: var(--text-dark);
    }

    .container {
      max-width: 1100px;
      margin: auto;
      padding: 0 16px;
    }

    /* ==== HEADER ==== */
    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 12px 0;
      background: #fff;
      border-bottom: 1px solid var(--border-color);
      position: sticky;
      top: 0;
      z-index: 1000;
      box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    header .logo {
      font-size: 28px;
      color: var(--primary-color);
      font-weight: bold;
    }

    nav ul {
      display: flex;
      list-style: none;
      gap: 25px;
      margin: 0;
      padding: 0;
    }

    nav a {
      text-decoration: none;
      color: var(--text-dark);
      font-weight: 500;
      transition: color 0.2s;
    }
    nav a:hover {
      color: var(--primary-color);
    }

    .search-form {
      display: flex;
    }

    .search-form input {
      padding: 8px 12px;
      width: 220px;
      border: 1px solid var(--border-color);
      border-radius: 20px 0 0 20px;
      outline: none;
    }

    .search-form button {
      padding: 8px 16px;
      background: var(--primary-color);
      border: none;
      color: white;
      font-weight: bold;
      cursor: pointer;
      border-radius: 0 20px 20px 0;
      transition: background 0.2s;
    }
    .search-form button:hover {
      background: #e69500;
    }

    /* ==== BANNER CAROUSEL ==== */
    .banner-carousel {
      overflow: hidden;
      position: relative;
      width: 100%;
      max-height: 350px; /* Thêm max-height để linh hoạt hơn */
      margin: 20px 0;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .carousel-track {
      display: flex;
      /* Animation cho 3 banner, mỗi banner hiển thị 4s, chuyển cảnh 1s */
      width: 300%;
      animation: slideBanner 15s infinite ease-in-out;
    }

    .carousel-track img {
      width: 100%;
      height: 100%;
      object-fit: cover; /* Đảm bảo ảnh không bị méo */
      display: block;
    }

    @keyframes slideBanner {
      0%, 26.66% { transform: translateX(0%); } /* Stay on 1st */
      33.33%, 60% { transform: translateX(-100%); } /* Stay on 2nd */
      66.66%, 93.33% { transform: translateX(-200%); } /* Stay on 3rd */
      100% { transform: translateX(0%); }
    }

    .section-title {
      font-size: 24px;
      font-weight: bold;
      margin: 40px 0 20px;
      padding-bottom: 10px;
      border-bottom: 3px solid var(--primary-color);
      display: inline-block;
    }

    /* ==== FILTER TABS ==== */
    .filter-group {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 15px;
      margin-bottom: 25px;
    }
    .filter-tabs {
      display: flex;
      gap: 10px;
      background-color: #f0f0f0;
      padding: 5px;
      border-radius: 30px;
    }
    .tab-item {
      padding: 8px 20px;
      border: none;
      background: none;
      font-weight: bold;
      border-radius: 25px;
      cursor: pointer;
      transition: all 0.3s ease;
    }
    .tab-item.active {
      background: var(--primary-color);
      color: white;
      box-shadow: 0 2px 5px rgba(0,0,0,0.15);
    }
    .property-types .tab-item {
        background-color: white;
        border: 1px solid #ddd;
    }
    .property-types .tab-item.active {
        background-color: #fff5e6;
        border-color: var(--primary-color);
        color: var(--primary-color);
    }


    /* ==== CARD STYLE DÙNG CHUNG ==== */
    .cards, .region-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      gap: 20px;
      margin-bottom: 40px;
    }

    .card {
      position: relative;
      background: #fff;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.07);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      display: flex;
      flex-direction: column;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
    }

    .card a {
      text-decoration: none;
      color: inherit;
    }
    
    .card-image-link img {
      width: 100%;
      height: 180px;
      object-fit: cover;
      display: block;
    }
    
    .card-content {
      padding: 12px 15px;
      text-align: left; /* Căn lề trái nội dung */
      flex-grow: 1; /* Đảm bảo content co giãn */
    }

    .card h4 {
      font-size: 16px;
      font-weight: bold;
      margin: 0 0 8px;
      color: var(--text-dark);
      /* Giới hạn 2 dòng cho tiêu đề */
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      text-overflow: ellipsis;
      min-height: 38px; /* Giữ chiều cao ổn định */
    }

    .card p {
      font-size: 14px;
      color: var(--text-light);
      margin: 4px 0;
    }

    .card .price {
      font-weight: bold;
      color: var(--primary-color);
      font-size: 15px;
    }
    
    .favorite-btn {
        position: absolute;
        top: 10px;
        right: 10px;
        background: rgba(255, 255, 255, 0.8);
        border: none;
        color: #ccc;
        cursor: pointer;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        font-size: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }
    .favorite-btn:hover {
        background: white;
        color: red;
        transform: scale(1.1);
    }
    .favorite-btn .fa-heart {
        color: red; /* Hoặc màu khác nếu đã yêu thích */
    }

    /* ==== PRICE REFERENCE ==== */
    .price-reference {
      display: flex;
      gap: 40px;
      flex-wrap: wrap;
      margin-bottom: 40px;
      background: #fff;
      padding: 30px;
      border-radius: 12px;
    }

    .price-reference .left, .price-reference .right {
      flex: 1;
      min-width: 280px;
    }

    .price-reference img {
      width: 100%;
      border-radius: 10px;
    }

    .price-box {
      position: absolute;
      bottom: 15px;
      right: 15px;
      background: white;
      padding: 12px;
      border-radius: 8px;
      font-size: 14px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    }

    .price-box strong {
      display: block;
      margin-bottom: 4px;
    }

    .price-reference .form-group {
      margin-top: 15px;
      display: flex;
      align-items: center;
      gap: 15px;
    }
    .price-reference select {
      padding: 8px 12px;
      font-size: 14px;
      border-radius: 5px;
      border: 1px solid var(--border-color);
    }
    .price-reference button {
      padding: 8px 20px;
      background: var(--primary-color);
      color: white;
      border: none;
      cursor: pointer;
      font-size: 14px;
      border-radius: 5px;
    }


    /* ==== INFO GRID ==== */
    .info-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 40px;
      margin: 40px 0;
    }

    .info-grid h4 {
      font-size: 16px;
      font-weight: bold;
      margin-bottom: 15px;
    }

    .info-grid a {
      text-decoration: none;
      color: #007bff;
      display: block;
      margin-bottom: 8px;
      font-size: 14px;
    }

    /* ==== FOOTER ==== */
    footer {
      background-color: #fff;
      padding: 40px 0 20px;
      font-size: 14px;
      color: var(--text-dark);
      border-top: 1px solid #eee;
    }

    .footer-flex {
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 32px;
    }

    .footer-flex > div {
      flex: 1;
      min-width: 220px;
    }
    
    .footer-title {
        font-size: 16px;
        font-weight: bold;
        margin-bottom: 15px;
    }

    .footer-flex ul {
      list-style: none;
      padding: 0;
    }

    .footer-flex a {
      color: var(--text-light);
      text-decoration: none;
      display: block;
      margin-bottom: 10px;
      transition: color 0.2s;
    }
    .footer-flex a:hover {
      color: var(--primary-color);
    }

    .footer-social {
      display: flex;
      gap: 16px;
      margin-top: 8px;
    }
    .footer-social a {
      font-size: 24px; /* Tăng kích thước icon */
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .footer-app {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
        margin-top: 15px;
    }
    .footer-app img {
      height: 40px;
    }

    .certification img {
      height: 45px;
      margin-top: 15px;
    }

    .company-info {
      font-size: 12px;
      color: var(--text-light);
      line-height: 1.6;
      text-align: center;
      margin-top: 40px;
      border-top: 1px solid #eee;
      padding-top: 20px;
    }
    .company-info p {
      margin: 4px 0;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .cards, .region-grid {
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        }
        header {
            flex-direction: column;
            gap: 10px;
        }
        nav ul {
            gap: 15px;
        }
        .filter-group {
            flex-direction: column;
            align-items: flex-start;
        }
    }

    @media (max-width: 480px) {
        .cards, .region-grid {
            grid-template-columns: 1fr;
        }
        .search-form input {
            width: 150px;
        }
    }
  </style>
</head>
<body>
  <header>
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div class="logo">NHÀTỐT</div>
            <nav>
              <ul>
                <li><a href="#">Danh mục</a></li>
                <li><a href="#">Mua bán</a></li>
                <li><a href="#">Cho thuê</a></li>
              </ul>
            </nav>
            <form class="search-form" method="GET" action="{{ route('search') }}">
              <input type="text" name="q" placeholder="Tìm kiếm bất động sản..." required>
              <button type="submit"><i class="fas fa-search"></i></button>
            </form>
        </div>
    </div>
  </header>

  <div class="container">
    <div class="banner-carousel">
      <div class="carousel-track" id="banner-track">
        @foreach($banners as $banner)
          <img src="{{ asset('storage/banners/' . $banner) }}" alt="Banner" class="banner-slide">
        @endforeach
      </div>
    </div>

    <h2 class="section-title">Bất động sản theo khu vực</h2>
    <div class="filter-group">
      <div class="filter-tabs">
        <button class="tab-item active">Mua bán</button>
        <button class="tab-item">Cho thuê</button>
      </div>
      <div class="filter-tabs property-types">
        <span class="tab-item active">Căn hộ/Chung cư</span>
        <span class="tab-item">Nhà ở</span>
        <span class="tab-item">Văn phòng, Mặt bằng</span>
        <span class="tab-item">Đất</span>
      </div>
    </div>
    
    <div class="region-grid">
      <div class="card">
        <a href="#" class="card-image-link">
            <img src="{{ asset('storage/location/hcm.jfif') }}" alt="Tp Hồ Chí Minh">
        </a>
        <div class="card-content">
            <a href="#"><h4>Tp Hồ Chí Minh</h4></a>
            <p>5.042 tin đăng</p>
        </div>
      </div>
      <div class="card">
        <a href="#" class="card-image-link">
            <img src="{{ asset('storage/location/hanoi.jfif') }}" alt="Hà Nội">
        </a>
        <div class="card-content">
            <a href="#"><h4>Hà Nội</h4></a>
            <p>2.026 tin đăng</p>
        </div>
      </div>
      <div class="card">
        <a href="#" class="card-image-link">
            <img src="{{ asset('storage/location/danang.jfif') }}" alt="Đà Nẵng">
        </a>
        <div class="card-content">
            <a href="#"><h4>Đà Nẵng</h4></a>
            <p>512 tin đăng</p>
        </div>
      </div>
      <div class="card">
        <a href="#" class="card-image-link">
            <img src="{{ asset('storage/location/cantho.jfif') }}" alt="Cần Thơ">
        </a>
        <div class="card-content">
            <a href="#"><h4>Cần Thơ</h4></a>
            <p>100 tin đăng</p>
        </div>
      </div>
      
    </div>

    <h2 class="section-title">Tham khảo giá bất động sản</h2>
    <div class="price-reference">
      <div class="left">
        <p>Cập nhật dữ liệu biến động giá mới nhất tháng 07/2024 tại 5 thành phố lớn.</p>
        <div>
          <label><input type="radio" name="property_type_price" checked> Căn hộ / Chung cư</label>
          <label><input type="radio" name="property_type_price"> Nhà ở</label>
          <label><input type="radio" name="property_type_price"> Đất</label>
        </div>
        <div class="form-group">
          <select>
            <option>Chọn tỉnh thành</option>
            <option>Tp Hồ Chí Minh</option>
            <option>Hà Nội</option>
          </select>
          <button>Xem giá ngay</button>
        </div>
        <ul>
          <li>Dữ liệu từ 100 triệu tin đăng BĐS</li>
          <li>Giá giao dịch thực tế</li>
          <li>Chi tiết đến quận, phường, đường</li>
          <li>Cập nhật hàng tháng</li>
        </ul>
      </div>
      <div class="right" style="position:relative">
        
        <div class="price-box">
          <strong>Thành phố Thủ Đức</strong>
          <div>Biến động giá 1 năm: <span style="color:green">↑ 4,2%</span></div>
          <div>Đơn giá phổ biến: <strong>60,8 tr/m²</strong></div>
        </div>
      </div>
    </div>

    <h2 class="section-title">Mua bán bất động sản</h2>
    <div class="cards">
      @foreach($sales as $post)
        <div class="card">
          <a href="{{ route('posts.show', $post->id) }}" class="card-image-link">
            @if ($post->images->isNotEmpty())
              <img src="{{ asset('storage/' . $post->images->first()->image_url) }}" alt="Ảnh bài viết">
            @else
              <img src="https://via.placeholder.com/220x180" alt="Không có ảnh">
            @endif
          </a>
          <div class="card-content">
            <h4>
              <a href="{{ route('posts.show', $post->id) }}">{{ $post->title }}</a>
            </h4>
            <p><strong>Địa chỉ:</strong> {{ $post->boardingHouse?->address?->full_address ?? 'Chưa có' }}</p>
            <p><strong>Diện tích:</strong> {{ $post->area }} m²</p>
            <p class="price">{{ number_format($post->prices) }}₫ </p>
          </div>
          <form method="POST" action="{{ route('favorite-posts.toggle', $post->id) }}">
            @csrf
            <button type="submit" class="favorite-btn" title="Yêu thích">
              <i class="fas fa-heart"></i>
            </button>
          </form>
        </div>
      @endforeach
    </div>

    <h2 class="section-title">Cho thuê bất động sản</h2>
    <div class="cards">
      @foreach($rents as $post)
        <div class="card">
          <a href="{{ route('posts.show', $post->id) }}" class="card-image-link">
            @if ($post->images->isNotEmpty())
              <img src="{{ asset('storage/' . $post->images->first()->image_url) }}" alt="Ảnh bài viết">
            @else
              <img src="https://via.placeholder.com/220x180" alt="Không có ảnh">
            @endif
          </a>
          <div class="card-content">
            <h4>
              <a href="{{ route('posts.show', $post->id) }}">{{ $post->title }}</a>
            </h4>
            <p><strong>Địa chỉ:</strong> {{ $post->boardingHouse?->address?->full_address ?? 'Chưa có' }}</p>
            <p><strong>Diện tích:</strong> {{ $post->area }} m²</p>
            <p class="price">{{ number_format($post->prices) }}₫ </p>
          </div>
          <form method="POST" action="{{ route('favorite-posts.toggle', $post->id) }}">
            @csrf
            <button type="submit" class="favorite-btn" title="Yêu thích">
              <i class="fas fa-heart"></i>
            </button>
          </form>
        </div>
      @endforeach
    </div>

    <div class="info-grid">
      <div>
        <h4 class="footer-title">BĐS mua bán phổ biến</h4>
        <a href="#">Mua bán BĐS TP.HCM</a>
        <a href="#">Mua bán BĐS Hà Nội</a>
        <a href="#">Mua bán BĐS Bình Dương</a>
        <a href="#">Mua bán BĐS Đà Nẵng</a>
      </div>
      <div>
        <h4 class="footer-title">Diện tích phổ biến</h4>
        <a href="#">30 - 50 m²</a>
        <a href="#">50 - 70 m²</a>
        <a href="#">70 - 100 m²</a>
        <a href="#">Dưới 100 m²</a>
      </div>
      <div>
        <h4 class="footer-title">Số phòng cho thuê</h4>
        <a href="#">1 phòng</a>
        <a href="#">2 phòng</a>
        <a href="#">3 phòng</a>
      </div>
    </div>
  </div>

  <footer>
    <div class="container">
      <div class="footer-flex">
        <div>
          <h4 class="footer-title">TẢI ỨNG DỤNG NHÀ TỐT</h4>
          <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=https://www.chotot.com" alt="QR Code" style="width: 100px; border-radius: 8px;">
          <div class="footer-app">
            <a href="#">
              <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/78/Google_Play_Store_badge_EN.svg/135px-Google_Play_Store_badge_EN.svg.png" alt="Get it on Google Play">
            </a>
          </div>
        </div>
        <div>
          <h4 class="footer-title">VỀ NHÀ TỐT</h4>
          <ul>
            <li><a href="#">Về Nhà Tốt</a></li>
            <li><a href="#">Quy chế hoạt động sàn</a></li>
            <li><a href="#">Chính sách bảo mật</a></li>
            <li><a href="#">Giải quyết tranh chấp</a></li>
            <li><a href="#">Điều khoản sử dụng</a></li>
          </ul>
        </div>
        <div>
          <h4 class="footer-title">LIÊN KẾT</h4>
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
        <p><strong>CÔNG TY TNHH CHỢ TỐT</strong> - Người đại diện theo pháp luật: Nguyễn Trọng Tấn - GPDKKD: 0312120782 do Sở KH & ĐT TP.HCM cấp ngày 11/01/2013;</p>
        <p>GPMXH: số 09/GP-BTTTT do Bộ Thông tin và Truyền thông cấp ngày 10/01/2025 - Chịu trách nhiệm nội dung: Nguyễn Quốc An.</p>
        <p>📍 <strong>Địa chỉ:</strong> Tầng 18, Toà nhà UOA, số 6 đường Tân Trào, Phường Tân Phú, Quận 7, TP.HCM, Việt Nam;</p>
        <p>📧 <strong>Email:</strong> trogiup@chotot.vn - 📞 <strong>CSKH:</strong> 19003003 (1.000đ/phút)</p>
      </div>
    </div>
  </footer>
</body>
</html>