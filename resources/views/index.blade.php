<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Trang chủ - Nhà Tốt</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
  body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f9f9f9;
  }

  .container {
    max-width: 1100px;
    margin: auto;
    padding: 0 16px;
  }

  header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
    background: #fff;
    border-bottom: 1px solid #ddd;
  }

  header .logo {
    font-size: 24px;
    color: orange;
    font-weight: bold;
  }

  nav ul {
    display: flex;
    list-style: none;
    gap: 20px;
    margin: 0;
    padding: 0;
  }

  nav a {
    text-decoration: none;
    color: #333;
  }

  .search-form input {
    padding: 6px;
    width: 200px;
  }

  .search-form button {
    padding: 6px 12px;
    background: orange;
    border: none;
    color: white;
    font-weight: bold;
    cursor: pointer;
  }

  .banner img {
    width: 100%;
    border-radius: 8px;
    margin: 20px 0;
  }

  .section-title {
    font-size: 20px;
    margin: 30px 0 15px;
  }

  /* ==== CARD STYLE DÙNG CHUNG ==== */
  .cards,
  .region-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
    gap: 16px;
    margin-bottom: 40px;
  }

  .card {
    position: relative;
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    cursor: pointer;
    text-align: center;
  }

  .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  }

  .card img {
    width: 100%;
    height: 160px;
    object-fit: cover;
    display: block;
    border-radius: 12px 12px 0 0;
  }

  .card h4 {
    font-size: 16px;
    font-weight: bold;
    margin: 10px 12px 4px;
    color: #333;
  }

  .card p {
    font-size: 13px;
    color: #666;
    margin: 0 12px 12px;
  }

  /* Responsive grid: 3 cột -> 2 cột -> 1 cột */
  @media (max-width: 1024px) {
    .cards,
    .region-grid {
      grid-template-columns: repeat(3, 1fr);
    }
  }

  @media (max-width: 768px) {
    .cards,
    .region-grid {
      grid-template-columns: repeat(2, 1fr);
    }
  }

  @media (max-width: 480px) {
    .cards,
    .region-grid {
      grid-template-columns: 1fr;
    }
  }

  /* ==== INFO GRID ==== */
  .info-grid {
    display: flex;
    gap: 40px;
    margin: 40px 0;
    flex-wrap: wrap;
  }

  .info-grid > div {
    flex: 1;
    min-width: 250px;
  }

  .info-grid h4 {
    font-size: 16px;
    font-weight: bold;
    margin-bottom: 10px;
  }

  .info-grid a {
    text-decoration: none;
    color: #007bff;
    display: block;
    margin-bottom: 6px;
    font-size: 14px;
  }

  /* ==== FOOTER ==== */
  footer {
    background-color: #f8f8f8;
    padding: 40px 0;
    font-size: 14px;
    color: #333;
  }

  .footer-flex {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 32px;
  }

  .footer-flex > div {
    flex: 1;
    min-width: 240px;
  }

  .footer-flex ul {
    list-style: none;
    padding: 0;
  }

  .footer-flex a {
    color: #333;
    text-decoration: none;
    display: block;
    margin-bottom: 8px;
  }

  .footer-social {
    display: flex;
    gap: 12px;
    margin-top: 8px;
  }

  .footer-social img,
  .footer-app img,
  .certification img {
    height: 36px;
  }

  .certification {
    margin-top: 12px;
  }

  .company-info {
    font-size: 12px;
    color: #666;
    line-height: 1.6;
    text-align: center;
    margin-top: 40px;
  }

  /* ==== PRICE REFERENCE ==== */
  .price-reference {
    display: flex;
    gap: 40px;
    flex-wrap: wrap;
    margin-bottom: 40px;
  }

  .price-reference .left,
  .price-reference .right {
    flex: 1;
    min-width: 280px;
  }

  .price-reference img {
    width: 100%;
    border-radius: 10px;
  }

  .price-box {
    position: absolute;
    bottom: 10px;
    right: 10px;
    background: white;
    padding: 10px;
    border-radius: 8px;
    font-size: 14px;
    box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
  }

  .price-box strong {
    display: block;
    margin-bottom: 4px;
  }

  .price-reference ul {
    padding-left: 20px;
  }

  .price-reference label {
    margin-right: 12px;
    font-weight: bold;
  }

  .price-reference select,
  .price-reference button {
    padding: 6px 10px;
    margin-top: 10px;
    font-size: 14px;
  }

  .price-reference button {
    background: orange;
    color: white;
    border: none;
    cursor: pointer;
  }

  /* ==== BANNER CAROUSEL ==== */
  .banner-carousel {
    overflow: hidden;
    position: relative;
    width: 100%;
    height: 300px;
    margin: 20px 0;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
  }

  .carousel-track {
    display: flex;
    width: 300%;
    animation: slideBanner 12s infinite;
  }

  .carousel-track img {
    width: 100%;
    height: auto;
    display: block;
  }

  @keyframes slideBanner {
    0%, 25% {
      transform: translateX(0%);
    }
    33.33%, 58.33% {
      transform: translateX(-100%);
    }
    66.66%, 91.66% {
      transform: translateX(-200%);
    }
    100% {
      transform: translateX(0%);
    }
  }
</style>

</head>
<body>
  <div class="container">
    <header>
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
        <button type="submit">Tìm kiếm</button>
      </form>
    </header>

<div class="banner-carousel">
  <div class="carousel-track" id="banner-track">
    @foreach($banners as $banner)
      <img src="{{ asset('storage/banners/' . $banner) }}" alt="Banner" class="banner-slide">
    @endforeach
  </div>
</div>

     <div class="container">
   

    <h2 class="section-title">Bất động sản theo khu vực</h2>
    <div class="region-selector">
      <button style="border:none;background:none;font-weight:bold;color:orange;">Mua bán</button>
      <button style="border:none;background:none;">Cho thuê</button>
    </div>
    <div class="property-types">
      <span style="background:#fce5cd;padding:5px 10px;border-radius:20px;font-weight:bold;">Căn hộ/Chung cư</span>
      <span style="padding:5px 10px;border-radius:20px;border:1px solid #ccc;">Nhà ở</span>
      <span style="padding:5px 10px;border-radius:20px;border:1px solid #ccc;">Văn phòng, Mặt bằng kinh doanh</span>
      <span style="padding:5px 10px;border-radius:20px;border:1px solid #ccc;">Đất</span>
    </div>
   <div class="region-grid">
  <div class="card">
    <img src="{{ asset('storage/location/hcm.jfif') }}" alt="Tp Hồ Chí Minh">
    <h4>Tp Hồ Chí Minh</h4>
    <p>5.042 tin đăng</p>
  </div>
  <div class="card">
    <img src="{{ asset('storage/location/hanoi.jfif') }}" alt="Hà Nội">
    <h4>Hà Nội</h4>
    <p>2.026 tin đăng</p>
  </div>
  <div class="card">
    <img src="{{ asset('storage/location/danang.jfif') }}" alt="Đà Nẵng">
    <h4>Đà Nẵng</h4>
    <p>512 tin đăng</p>
  </div>
  <div class="card">
    <img src="{{ asset('storage/location/cantho.jfif') }}" alt="Cần Thơ">
    <h4>Cần Thơ</h4>
    <p>100 tin đăng</p>
  </div>
  <div class="card">
    <img src="{{ asset('storage/location/binhduong.jfif') }}" alt="Bình Dương">
    <h4>Bình Dương</h4>
    <p>1.031 tin đăng</p>
  </div>
</div>


    <h2 class="section-title">Tham khảo giá bất động sản</h2>
    <div class="price-reference">
      <div class="left">
        <p>Cập nhật dữ liệu biến động giá mới nhất tháng 07/2024 tại 5 thành phố lớn</p>
        <label><input type="radio" checked> Căn hộ / Chung cư</label>
        <label><input type="radio"> Nhà ở</label>
        <label><input type="radio"> Đất</label><br>
        <select>
          <option>Chọn tỉnh thành</option>
          <option>Tp Hồ Chí Minh</option>
          <option>Hà Nội</option>
        </select>
        <button>Xem giá ngay</button>
        <ul>
          <li>Dữ liệu từ 100 triệu tin đăng BĐS</li>
          <li>Giá giao dịch thực tế</li>
          <li>Chi tiết đến quận, phường, đường</li>
          <li>Cập nhật hàng tháng</li>
        </ul>
      </div>
      <div class="right" style="position:relative">
        <img src="/images/map-thuduc.png" alt="Bản đồ">
        <div class="price-box">
          <strong>Thành phố Thủ Đức</strong>
          <div>Biến động giá 1 năm: <span style="color:green">↑ 4,2%</span></div>
          <div>Đơn giá phổ biến: <strong>60,8 tr/m²</strong></div>
        </div>
      </div>
    </div>
  </div>
   <!-- Mua bán bất động sản -->
<h2 class="section-title">Mua bán bất động sản</h2>
<div class="cards">
  @foreach($sales as $post)
    <div class="card">
      <a href="{{ route('posts.show', $post->id) }}">
        <img src="{{ asset($post->image_url) }}" alt="{{ $post->title }}">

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
  @foreach($rents as $post)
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



    <div class="info-grid">
      <div>
        <h4>Bất động sản mua bán phổ biến</h4>
        <a href="#">Mua bán BĐS TP.HCM</a>
        <a href="#">Mua bán BĐS Hà Nội</a>
        <a href="#">Mua bán BĐS Bình Dương</a>
        <a href="#">Mua bán BĐS Đà Nẵng</a>
      </div>
      <div>
        <h4>Diện tích mua bán phổ biến</h4>
        <a href="#">30 - 50 m²</a>
        <a href="#">50 - 70 m²</a>
        <a href="#">70 - 100 m²</a>
        <a href="#">Dưới 100 m²</a>
      </div>
      <div>
        <h4>Số phòng cho thuê phổ biến</h4>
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
          <h4>TÌM BẤT ĐỘNG SẢN TRÊN ỨNG DỤNG CHỢ TỐT</h4>
          <img src="/images/qr.png" alt="QR Code" style="width: 100px;">
          <div class="footer-app">
            <a href="#"><img src="/images/appstore.png" alt="App Store"></a>
            <a href="#"><img src="/images/googleplay.png" alt="Google Play"></a>
          </div>
        </div>
        <div>
          <h4>VỀ NHÀ TỐT</h4>
          <ul>
            <li><a href="#">Về Nhà Tốt</a></li>
            <li><a href="#">Quy chế hoạt động sàn</a></li>
            <li><a href="#">Chính sách bảo mật</a></li>
            <li><a href="#">Giải quyết tranh chấp</a></li>
            <li><a href="#">Điều khoản sử dụng</a></li>
          </ul>
        </div>
        <div>
          <h4>LIÊN KẾT</h4>
          <div class="footer-social">
            <a href="#"><img src="/images/facebook-icon.png" alt="Facebook"></a>
            <a href="#"><img src="/images/youtube-icon.png" alt="YouTube"></a>
            <a href="#"><img src="/images/instagram-icon.png" alt="Instagram"></a>
          </div>
          <div class="certification">
            <img src="/images/dadangky.png" alt="Đã đăng ký BCT">
          </div>
        </div>
      </div>

      <div class="company-info">
        <p><strong>CÔNG TY TNHH CHỢ TỐT</strong> - Người đại diện theo pháp luật: Nguyễn Trọng Tấn - GPDKKD: 0312120782 do Sở KH & ĐT TP.HCM cấp ngày 11/01/2013;</p>
        <p>GPMXH: số 09/GP-BTTTT do Bộ Thông tin và Truyền thông cấp ngày 10/01/2025 - Chịu trách nhiệm nội dung: Nguyễn Quốc An.</p>
        <p>Địa chỉ: Tầng 18, Toà nhà UOA, số 6 đường Tân Trào, Phường Tân Phú, Quận 7, TP.HCM, Việt Nam;</p>
        <p>Email: trogiup@chotot.vn - CSKH: 19003003 (1.000đ/phút)</p>
      </div>
    </div>
  </footer>
</body>
</html>
