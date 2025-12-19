<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quản lý đơn hàng - Feane</title>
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
    .container {
      margin-top: 30px;
    }
    .table img {
      width: 60px;
      height: 60px;
      object-fit: cover;
      border-radius: 8px;
    }
    .status-select {
      min-width: 140px;
    }
    .fa-right-from-bracket{
      font-size: 25px;
      color: white;
      padding: 8px 0;
      cursor: pointer;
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
          <li>
            <i class="fa-solid fa-right-from-bracket" onclick="logOut()"></i>
          </li>
        <li class="nav-item">
            <a id="managerLink" class="nav-link " href="#">Thêm sản phẩm</a>
          </li>
          <li class="nav-item">
            <a id="managerProductLink" class="nav-link " href="#">Danh sách sản phẩm</a>
          </li>
          <li class="nav-item">
            <a id="managerOrderLink" class="nav-link active" href="#">Quản lý đơn hàng</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Danh sách đơn hàng -->
  <div class="container">
    <h2 class="mb-4">📋 Danh sách đơn hàng</h2>
    <!-- Bộ lọc trạng thái -->
  <div class="container mb-3">
    <label for="statusFilter" class="form-label fw-bold">Lọc theo trạng thái:</label>
    <select id="statusFilter" class="form-select w-auto d-inline-block">
      <option value="">Tất cả</option>
      <option value="1">Đang giao</option>
      <option value="2">Hoàn thành</option>
      <option value="0">Đã hủy</option>
    </select>
  </div>
    <table class="table table-bordered align-middle">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Ảnh</th>
          <th>Tên sản phẩm</th>
          <th>Số lượng</th>
          <th>Khách hàng</th>
          <th>Tổng tiền</th>
          <th>Trạng thái</th>
        </tr>
      </thead>
      <tbody id="orderTable">
      
      </tbody>
    </table>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const userId = localStorage.getItem("user_id");
    const productLink = document.getElementById("managerProductLink");
    const managerLink = document.getElementById("managerLink");
    productLink.href = `/managerProduct/${userId}`;
    managerLink.href = `/manager/${userId}`;
    let allOrders = [];
    const api = axios.create({
      baseURL: 'http://localhost:8000',
    });
   // Hàm render danh sách đơn hàng
   function render(data) {
    const tbody = document.getElementById("orderTable");
    tbody.innerHTML = ""; 

    data.forEach((order, index) => {
      const tr = document.createElement("tr");
      tr.innerHTML = `
        <td>${index + 1}</td>
        <td><img src="${order.product_avatar}" alt="${order.product_name}"></td>
        <td>${order.product_name}</td>
        <td>${order.quantity}</td>
        <td>${order.address}</td>
        <td>${(order.order_price * order.quantity).toLocaleString("vi-VN")} đ</td>
        <td>
          <select class="form-select status-select" data-id="${order.Order_id}">
            <option value="1" ${order.status === 1 ? "selected" : ""}>Đang giao</option>
            <option value="2" ${order.status === 2 ? "selected" : ""}>Hoàn thành</option>
            <option value="0" ${order.status === 0 ? "selected" : ""}>Đã hủy</option>
          </select>
        </td>
      `;
      tbody.appendChild(tr);
    });
  }
  document.addEventListener("change", function (e) {
  if (e.target.classList.contains("status-select")) {
    const orderId = e.target.dataset.id;
    const status = e.target.value;
    updateStatus(orderId, status);
  }
});
  // Gọi API lấy danh sách
  function getAll() {
    axios.get("/api/managerOrder/all") 
      .then(res => {
        allOrders = res.data
        render(res.data);
      })
      .catch(err => {
        console.error("Lỗi khi lấy đơn hàng:", err);
      });
  }
    // Hàm lọc theo trạng thái
  function filterByStatus() {
    const statusValue = document.getElementById("statusFilter").value;
    if (statusValue === "") {
      render(allOrders); 
    } else {
      const filtered = allOrders.filter(order => Number(order.status) === Number(statusValue));
      render(filtered);
    }
  }
  document.getElementById("statusFilter").addEventListener("change", filterByStatus);

  getAll();
  // API cập nhật trạng thái
  function updateStatus(id, status) {
    let data = {
      status: status
    }
    axios.put(`/api/managerOrder/updateById/${id}`, data)
      .then(res => {
        console.log("Cập nhật thành công:", res.data);
      })
      .catch(err => {
        console.error("Lỗi khi cập nhật:", err.response?.data || err.message);
      });
  }

  function logOut()
  {
    localStorage.clear();
    window.location.href = '/login';
  }

</script>
  </script>
</body>
</html>
