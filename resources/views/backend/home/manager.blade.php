<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quản lý sản phẩm - Feane</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
  <style>
    body {
      background-color: #f8f9fa;
      font-family: "Segoe UI", sans-serif;
    }
    .navbar {
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .form-container {
      background: #fff;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      margin-top: 30px;
    }
    .form-container h2 {
      color: #343a40;
      font-weight: bold;
      margin-bottom: 20px;
      text-align: center;
    }
    .btn-primary {
      background-color: #ff6f61;
      border: none;
      transition: 0.3s;
    }
    .btn-primary:hover {
      background-color: #e85c50;
    }
    .messageColor{
        color: red;
    }
    .fa-right-from-bracket{
      font-size: 25px;
      color: white;
      cursor: pointer;
      padding: 8px 0;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">Feane Shop</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
              data-bs-target="#navbarNav" aria-controls="navbarNav" 
              aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      
      <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <i class="fa-solid fa-right-from-bracket" onclick="logOut()"></i>
        </li>
          <li class="nav-item">
            <a id="managerLink" class="nav-link active" href="">Thêm sản phẩm</a>
          </li>
          <li class="nav-item">
            <a id="managerProductLink" class="nav-link " href="">Danh sách sản phẩm</a>
          </li>
          <li class="nav-item">
            <a id="managerOrderLink" class="nav-link" href="">Quản lý đơn hàng</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Form thêm sản phẩm -->
  <div class="container">
    <div class="form-container">
      <h2>Thêm sản phẩm</h2>
      <form id="addProductForm">
        <div class="mb-3">
          <label for="productName" class="form-label">Tên sản phẩm</label>
          <input type="text" class="form-control" id="productName" placeholder="Nhập tên sản phẩm" required>
        </div>

        <div class="mb-3">
          <label for="productAvatar" class="form-label">Ảnh sản phẩm (URL)</label>
          <input type="url" class="form-control" id="productAvatar" placeholder="Dán link ảnh sản phẩm" required>
        </div>

        <div class="mb-3">
          <label for="productPrice" class="form-label">Giá</label>
          <input type="number" class="form-control" id="productPrice" placeholder="Nhập giá sản phẩm" required>
        </div>

        <div class="mb-3">
          <label for="productDesc" class="form-label">Mô tả</label>
          <textarea class="form-control" id="productDesc" rows="3" placeholder="Nhập mô tả sản phẩm"></textarea>
        </div>
        <p class="messgae"></p>
        <button type="submit" class="btn btn-primary w-100"> Thêm sản phẩm</button>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

<script>
   const api = axios.create({
      baseURL: 'http://localhost:8000' 
    });
     document.getElementById("addProductForm").addEventListener("submit", function (e) {
    e.preventDefault(); 
    let product = {
      product_name: document.getElementById("productName").value,
      product_avatar: document.getElementById("productAvatar").value,
      product_price: document.getElementById("productPrice").value,
      product_describe: document.getElementById("productDesc").value
    };
    axios.post("{{ route('managerProduct.add') }}", product)
      .then(res => {
        document.querySelector(".messgae").classList.add("text-success");
        document.querySelector(".messgae").innerText = 'Thêm sản phẩm thành công'
        document.getElementById("addProductForm").reset();
      })
      .catch(err => {
        document.querySelector(".messgae").innerText = 'Thêm sản phẩm thất bại'
        document.querySelector(".messgae").classList.add("text-danger");
      });
  });

  const userId = localStorage.getItem("user_id");
  const productLink = document.getElementById("managerProductLink");
  const orderLink = document.getElementById("managerOrderLink");
  productLink.href = `/managerProduct/${userId}`;
  orderLink.href = `/managerOrder/${userId}`;

  function logOut()
  {
    localStorage.clear();
    window.location.href = '/login';
  }
</script>
</html>
