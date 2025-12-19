<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Danh sách sản phẩm - Feane</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
  <style>
    .table th, 
.table td {
  vertical-align: middle; /* căn giữa theo chiều dọc */
}

.table th:nth-child(1),
.table td:nth-child(1) {
  width: 100px; /* Ảnh */
  text-align: center;
}

.table th:nth-child(2),
.table td:nth-child(2) {
  width: 220px; /* Tên sản phẩm */
}

.table th:nth-child(3),
.table td:nth-child(3) {
  width: 120px; /* Giá */
  text-align: center;

}

.table th:nth-child(4),
.table td:nth-child(4) {
  width: 300px; /* Mô tả */
}

.table th:nth-child(5),
.table td:nth-child(5) {
  width: 160px; /* Hành động */
  text-align: center;
}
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
    .btn-edit {
      background-color: #0d6efd;
      color: #fff;
      border: none;
      padding: 5px 12px;
      border-radius: 6px;
    }
    .btn-delete {
      background-color: #dc3545;
      color: #fff;
      border: none;
      padding: 5px 12px;
      border-radius: 6px;
    }
    .btn-edit:hover {
      background-color: #0b5ed7;
    }
    .btn-delete:hover {
      background-color: #bb2d3b;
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
          <li class="nav-item">
            <i class="fa-solid fa-right-from-bracket" onclick="logOut()"></i>
          </li>
        <li class="nav-item">
            <a id="managerLink" class="nav-link" href="#">Thêm sản phẩm</a>
          </li>
          <li class="nav-item">
            <a id="managerProductLink" class="nav-link active" href="#">Danh sách sản phẩm</a>
          </li>
          <li class="nav-item">
            <a id="managerOrderLink" class="nav-link " href="#">Quản lý đơn hàng</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Danh sách sản phẩm -->
  <div class="container">
    <h2 class="mb-4">📦 Danh sách sản phẩm</h2>
    <table class="table table-bordered align-middle">
      <thead class="table-dark">
        <tr>
          <th>Ảnh</th>
          <th>Tên sản phẩm</th>
          <th>Giá</th>
          <th>Mô tả</th>
          <th>Hành động</th>
        </tr>
      </thead>
      <tbody id="productTable">
        <!-- Dữ liệu mẫu -->
      </tbody>
    </table>
    <!-- Modal sửa sản phẩm -->
    <div class="modal fade" id="editModal" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Sửa sản phẩm</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <form id="editForm">
              <input type="hidden" id="editId">

              <div class="mb-3">
                <label class="form-label">Tên sản phẩm</label>
                <input type="text" class="form-control" id="editName" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Giá</label>
                <input type="number" class="form-control" id="editPrice" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Mô tả</label>
                <textarea class="form-control" id="editDescribe" rows="3"></textarea>
              </div>

              <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
            </form>
          </div>
        </div>
      </div>
    </div>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <script>
     const api = axios.create({
      baseURL: 'http://localhost:8000' 
    });
    const productDOM = document.getElementById("productTable");
    let listProduct = []
    function render(){
      productDOM.innerHTML = ""
      listProduct.forEach((value) => {
        let product = `
        <tr data-id="${value.product_id}">
          <td><img src="${value.product_avatar}" alt="Sản phẩm"></td>
          <td>${value.product_name}</td>
          <td>$${value.product_price}</td>
          <td>${value.product_describe}</td>
          <td>
            <button class="btn-edit me-2"><i class="fa-solid fa-screwdriver-wrench"></i> Sửa</button>
            <button class="btn-delete" onclick="remove('${value.product_id}')"><i class="fa-solid fa-trash"></i> Xóa</button>
          </td>
        </tr>`
        productDOM.innerHTML += product
      })
    }
    function getAllProduct(){
      axios.get("{{ route('managerProduct.getAll') }}")
        .then( async response => {
          listProduct = await response.data;
          await render();
        })
        .catch(error => {
          console.error("Lỗi khi get dữ liệu:", error);
        });
    }
    window.getAllProduct();

    function remove(id){
      if (confirm("Bạn có chắc muốn xóa sản phẩm này?")) {
          axios.delete(`/api/managerProduct/deleteById/${id}`)
            .then(res => {
              listProduct = listProduct.filter(p => p.product_id != id);
              render();
            })
            .catch(err => console.error("Lỗi khi xóa:", err));
        }
    }

    // update
    document.addEventListener("click", function (e) {
      if (e.target.classList.contains("btn-edit")) {
        const row = e.target.closest("tr");
        const id = row.dataset.id;
        const name = row.children[1].innerText;
        const price = row.children[2].innerText.replace("$", "");
        const describe = row.children[3].innerText;

        // Gán dữ liệu vào form
        document.getElementById("editId").value = id;
        document.getElementById("editName").value = name;
        document.getElementById("editPrice").value = price;
        document.getElementById("editDescribe").value = describe;

        // Hiện modal
        new bootstrap.Modal(document.getElementById("editModal")).show();
      }
    });

    // Submit form sửa
    document.getElementById("editForm").addEventListener("submit", function (e) {
      e.preventDefault();

      const id = document.getElementById("editId").value;
      const data = {
        product_name: document.getElementById("editName").value,
        product_price: document.getElementById("editPrice").value,
        product_describe: document.getElementById("editDescribe").value,
      };

      axios.put(`/api/managerProduct/updateById/${id}`, data)
      .then(res => {
        listProduct = listProduct.map(p => {
          if (p.product_id == id) {
            return { ...p, ...data };
          }
          return p;
        });
        render();

        // Đóng modal
        bootstrap.Modal.getInstance(document.getElementById("editModal")).hide();
      })
      .catch(err => {
        console.error("Lỗi khi cập nhật:", err);
        alert("Cập nhật thất bại");
      });
    });

    const userId = localStorage.getItem("user_id");
    const orderLink = document.getElementById("managerOrderLink");
    const managerLink = document.getElementById("managerLink");
    orderLink.href = `/managerOrder/${userId}`;
    managerLink.href = `/manager/${userId}`;


    function logOut()
  {
    localStorage.clear();
    window.location.href = '/login';
  }

  
  </script>
</body>
</html>