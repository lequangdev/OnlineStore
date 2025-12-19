<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cart - Feane</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="shortcut icon" href="feane-1.0.0/images/favicon.png" type="">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <title> Feane </title>

  <!-- bootstrap core css -->
  <link rel="stylesheet" type="text/css" href="feane-1.0.0/css/bootstrap.css" />
  <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
  <!--owl slider stylesheet -->
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
  <!-- nice select  -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css" integrity="sha512-CruCP+TD3yXzlvvijET8wV5WxxEh5H8P4cmz0RFbKK6FlZ2sYl3AEsKlLPHbniXKSrDdFewhbmBK5skbdsASbQ==" crossorigin="anonymous" />
  <!-- font awesome style -->
  <link href="feane-1.0.0/css/font-awesome.min.css" rel="stylesheet" />

  <!-- Custom styles for this template -->
  <link href="feane-1.0.0/css/style.css" rel="stylesheet" />
  <!-- responsive style -->
  <link href="feane-1.0.0/css/responsive.css" rel="stylesheet" />
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #fff;
    }
    .cart-title {
      text-align: center;
      font-family: 'Brush Script MT', cursive;
      font-size: 36px;
      margin: 40px 0;
    }
    .cart-card {
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .cart-card img {
      max-width: 100px;
      border-radius: 10px;
    }
    .cart-summary {
      border-top: 2px solid #eee;
      margin-top: 20px;
      padding-top: 20px;
      text-align: right;
      font-size: 18px;
      font-weight: bold;
    }
    .order-btn {
      margin-top: 15px;
      font-size: 18px;
      padding: 10px 30px;
      border-radius: 25px;
    }
    input[type="number"] {
      width: 70px;
      text-align: center;
    }
    .fa-house{
        color: white;
    }
    
    .fa-house:hover{
        color: #ffbe33;
    }
    .user_option{
        background-color: black;
        display: flex;
        height: 88px;
        justify-content: end;
        padding: 0 20px;
    }

    .address{
        margin: 20px 0;
    }
    .fa-box{
      color: white;
    }
    .fa-box:hover{
      color: #ffbe33;
    }
  </style>
</head>
<body>
        <div class="user_option d-flex justify-content-around">
          <div class="">
            <a class="navbar-brand" href="/">
                <span>
                  Feane
                </span>
            </a>
            </div>
          <div class="option-bar d-flex">
            <a href="login" class="user_link">
            <i class="fa fa-user" aria-hidden="true"></i>
            </a>
            <a class="cart_link" href="./order">
                    <i class="fa-solid fa-box"  aria-hidden="true"></i>
            </a>
            <a class="cart_link" href="./">
            <i class="fa-solid fa-house"></i>
            </a>
          </div>
      </div>

  <div class="container">
    <h2 class="cart-title">Your Cart</h2>
    <!-- Nơi hiển thị sản phẩm -->
    <div id="cart-container"></div>
    <!-- Tổng giỏ hàng -->
    <div class="cart-summary">
      Total: $<span id="cart-total">0</span>
      <br>
      <div class="box-submit"style="display:flex;">
        <form class="d-flex flex-column address" style="flex: 1;" role="search">
          <input id='address-box' class="form-control me-2 " type="text" placeholder="địa chỉ: Tỉnh - xã - thôn - số nhà - số điện thoại" aria-label="Search">
          <p class='message-address' style="color:red;"></p>
        </form>
          <button class="btn btn-primary order-btn h-25 mx-4" onclick="placeOrder()">Order Now</button>
        </div>
      </div>
  </div>
  <footer>
  <!-- footer section -->
  <div class="footer_section">
    <div class="container">
      <div class="row">
        <div class="col-md-4 footer-col">
          <div class="footer_contact">
            <h4>
              Contact Us
            </h4>
            <div class="contact_link_box">
              <a href="">
                <i class="fa fa-map-marker" aria-hidden="true"></i>
                <span>
                  Location
                </span>
              </a>
              <a href="">
                <i class="fa fa-phone" aria-hidden="true"></i>
                <span>
                  Call +01 1234567890
                </span>
              </a>
              <a href="">
                <i class="fa fa-envelope" aria-hidden="true"></i>
                <span>
                  demo@gmail.com
                </span>
              </a>
            </div>
          </div>
        </div>
        <div class="col-md-4 footer-col">
          <div class="footer_detail">
            <a href="" class="footer-logo">
              Feane
            </a>
            <p>
              Necessary, making this the first true generator on the Internet. It uses a dictionary of over 200 Latin words, combined with
            </p>
            <div class="footer_social">
              <a href="">
                <i class="fa fa-facebook" aria-hidden="true"></i>
              </a>
              <a href="">
                <i class="fa fa-twitter" aria-hidden="true"></i>
              </a>
              <a href="">
                <i class="fa fa-linkedin" aria-hidden="true"></i>
              </a>
              <a href="">
                <i class="fa fa-instagram" aria-hidden="true"></i>
              </a>
              <a href="">
                <i class="fa fa-pinterest" aria-hidden="true"></i>
              </a>
            </div>
          </div>
        </div>
        <div class="col-md-4 footer-col">
          <h4>
            Opening Hours
          </h4>
          <p>
            Everyday
          </p>
          <p>
            10.00 Am -10.00 Pm
          </p>
        </div>
      </div>
      <div class="footer-info">
        <p>
          &copy; <span id="displayYear"></span> All Rights Reserved By
          <a href="https://html.design/">Free Html Templates</a><br><br>
          &copy; <span id="displayYear"></span> Distributed By
          <a href="https://themewagon.com/" target="_blank">ThemeWagon</a>
        </p>
      </div>
    </div>
  </div> 
  </footer>
  <script>
    // Mảng sản phẩm trong giỏ
    let cartItems = [
      
    ];

    const cartContainer = document.getElementById("cart-container");
    const cartTotalEl = document.getElementById("cart-total");

    // Hàm render sản phẩm
    function renderCart() {
      cartContainer.innerHTML = "";
      cartItems.forEach(item => {
        const card = `
          <div class="card cart-card mb-3 p-3 cart-item" data-id="${item.product_id}" data-price="${item.product_price}">
            <div class="row align-items-center">
              <div class="col-md-1 text-center">
                <input type="checkbox" class="form-check-input item-check">
              </div>
              <div class="col-md-2 text-center">
                <img src="${item.product_avatar}" alt="${item.product_name}">
              </div>
              <div class="col-md-4">
                <h5>${item.product_name}</h5>
                <p>Price: $${item.product_price}</p>
              </div>
              <div class="col-md-2 text-center">
                <input type="number" class="form-control quantity-input" value="${item.quantity}" min="1">
              </div>
              <div class="col-md-2 text-center">
                <strong class="subtotal">$${item.product_price * item.quantity}</strong>
              </div>
              <div class="col-md-1 text-center">
                <button id="remove_item" class="btn btn-danger btn-sm" onclick="removeItem('${item.cart_id}')">Remove</button>
              </div>
            </div>
          </div>
        `;
        cartContainer.innerHTML += card;
      });

      // Gắn sự kiện sau khi render
      document.querySelectorAll(".item-check").forEach(cb => cb.addEventListener("change", calculateTotal));
      document.querySelectorAll(".quantity-input").forEach(input => input.addEventListener("input", updateQuantity));
    }
// Hàm tính tổng
function calculateTotal() {
  let total = 0;

  document.querySelectorAll(".cart-item").forEach(item => {
    const checkbox = item.querySelector(".item-check");
    const qtyInput = item.querySelector(".quantity-input");
    const price = parseFloat(item.dataset.price);

    if (checkbox.checked) {
      const quantity = parseInt(qtyInput.value) || 1;
      const subtotal = price * quantity;

      // Cập nhật hiển thị subtotal trong card
      item.querySelector(".subtotal").textContent = `$${subtotal.toFixed(2)}`;

      total += subtotal;
    }
  });

  // Cập nhật tổng
  cartTotalEl.textContent = total.toFixed(2);
}
// Cập nhật số lượng khi nhập
function updateQuantity(e) {
  const input = e.target;
  const itemCard = input.closest(".cart-item");
  const id = itemCard.dataset.id;
  let newQty = parseInt(input.value);

  // Nếu nhập <= 0 thì reset về 1
  if (!newQty || newQty <= 0) {
    newQty = 1;
    input.value = 1;
  }

  // Cập nhật trong mảng cartItems
  const item = cartItems.find(p => p.product_id === id);
  if (item) {
    item.quantity = newQty;
  }

  // Cập nhật lại subtotal cho sản phẩm này
  const price = parseFloat(itemCard.dataset.price);
  const subtotal = price * newQty;
  itemCard.querySelector(".subtotal").textContent = `$${subtotal.toFixed(2)}`;

    // Tính lại tổng
    calculateTotal();
  }

    function getAll(){
      axios.get("{{ route('cart.getAll') }}", {params:{user_id: localStorage.getItem('user_id')}})
          .then(async res => {
            cartItems = await res.data
            await renderCart()
          })
          .catch(err => {
            console.error("Lỗi khi lấy giỏ:", err);
          });
    }
    getAll()

      function placeOrder() {
      const orderData = [];

      document.querySelectorAll(".cart-item").forEach(itemCard => {
        const checkbox = itemCard.querySelector(".item-check");
        if (checkbox && checkbox.checked) {
          const id = itemCard.dataset.id; // UUID string
          const price = parseFloat(itemCard.dataset.price);
          const qtyInput = itemCard.querySelector(".quantity-input");
          const quantity = parseInt(qtyInput?.value) || 1;

          orderData.push({
            user_id: localStorage.getItem("user_id"),
            product_id: id,
            quantity: quantity,
            order_price: price,
            address: document.getElementById("address-box").value,
            status: '1'
          });
        }
      });
      if(document.getElementById("address-box").value === ''){
        document.querySelector('.message-address').innerText = 'Vui lòng nhập địa chỉ'
        return;
      }
      else if(orderData.length === 0){
        document.querySelector('.message-address').innerText = 'Vui lòng chọn ít nhất 1 sản phẩm'
        return;
      }
  
      axios.post("{{ route('order.addList') }}", orderData)
      .then(res => {
        document.querySelector('.message-address').innerText = 'Đặt hàng thành công hãy chú ý điện thoại để nhận hàng'
        console.error("đã thêm vào order:");
      })
      .catch(err => {
        console.error("Lỗi khi thêm vào order:", err);
      });
    }

    function removeItem(cart_id) {
    axios.delete(`/api/cart/deleteById/${cart_id}`)
      .then(res => {
        console.log("Đã xoá khỏi giỏ:", res.data);
        cartItems = cartItems.filter(item => item.cart_id !== cart_id);
        renderCart();
        calculateTotal();
      })
      .catch(err => {
        console.error("Lỗi khi xoá sản phẩm:", err);
      });
    }
  </script>
</body>
</html>
