<!DOCTYPE html>
<html>

<head>
  <!-- Basic -->
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <!-- Mobile Metas -->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <!-- Site Metas -->
  <meta name="keywords" content="" />
  <meta name="description" content="" />
  <meta name="author" content="" />
  <link rel="shortcut icon" href="feane-1.0.0/images/favicon.png" type="">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <title> Feane </title>

  <!-- bootstrap core css -->
  <link rel="stylesheet" type="text/css" href="feane-1.0.0/css/bootstrap.css" />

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
    .fa-box{
      color: white;
    }
    .fa-box:hover{
      color: #ffbe33;
    }
    .food_section {
  margin-bottom: 100px; /* tạo khoảng cách với footer */
}

/* Đặt cho body và html */
html, body {
  height: 100%;
  margin: 0;
  display: flex;
  flex-direction: column;
}

/* Nội dung chính chiếm hết chiều cao còn lại */
.main-content {
  flex: 1;
}

/* Footer */
.footer_section {
  background: #222;
  color: #fff;
  padding: 40px 0;
  margin-top: auto; /* Quan trọng để footer dính xuống */
}
.footer_section a {
  color: #fff;
  text-decoration: none;
}
.footer_section a:hover {
  text-decoration: underline;
}

  </style>

</head>

<body class="sub_page">
  <div class="hero_area">
    <div class="bg-box">
      <img src="feane-1.0.0/images/hero-bg.jpg" alt="">
    </div>
    <!-- header section strats -->
    <header class="header_section">
      <div class="container">
        <nav class="navbar navbar-expand-lg custom_nav-container ">
          <a class="navbar-brand" href="/">
            <span>
              Feane
            </span>
          </a>

          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class=""> </span>
          </button>

          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav  mx-auto ">
              <li class="nav-item active">
                <p class="nav-link" >Menu</p>
              </li>
            </ul>
            <div class="user_option">
              
              <a class="cart_link" href="./cart">
                <i class="fa-solid fa-cart-shopping" aria-hidden="true"></i>
              </a>
              <a class="cart_link" href="./order">
                <i class="fa-solid fa-box"  aria-hidden="true"></i>
              </a>
              <a href="login" class="user_link">
                <i class="fa fa-user" aria-hidden="true"></i>
              </a>
            </div>
          </div>
        </nav>
      </div>
    </header>
    <!-- end header section -->
  </div>
<div class="main-content">
  <div class="food_section layout_padding">
    <div class="container">
      <div class="heading_container heading_center">
        <h2>
          Our Menu
        </h2>
      </div>

      <form class="d-flex" role="search">
        <input id="search_product-box" class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
        <button id='search_product-submit' class="btn btn-outline-success">Search</button>
      </form> 

      <main class="flex-fill">
      <div class="filters-content">
        <div class="row grid" id="product-list">
          <!-- sản phẩm -->
        </div>
      </div> 
      </main>

    </div>
  </div>
</div>
</body> 

  <script src="feane-1.0.0/js/jquery-3.4.1.min.js"></script>
  <!-- popper js -->
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous">
  </script>
  <!-- bootstrap js -->
  <script src="feane-1.0.0/js/bootstrap.js"></script>
  <!-- owl slider -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js">
  </script>
  <!-- isotope js -->
  <script src="https://unpkg.com/isotope-layout@3.0.4/dist/isotope.pkgd.min.js"></script>
  <!-- nice select -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/js/jquery.nice-select.min.js"></script>
  <!-- custom js -->
  <script src="feane-1.0.0/js/custom.js"></script>
  <!-- Google Map -->
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCh39n5U-4IoWpsVGUHWdqB6puEkhRLdmI&callback=myMap">
  </script>
  <!-- axios -->
  <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

  <script>
    const api = axios.create({
      baseURL: 'http://localhost:8000' 
    });
    const container = document.getElementById("product-list");
    container.addEventListener('click', function(e) {
      e.preventDefault();
      const btn = e.target.closest('.add-to-cart'); 
      const user_id = localStorage.getItem('user_id')
      if (btn && user_id) {
        const product = {
          product_id: btn.dataset.id,
          quantity:1,
          user_id: user_id
        };

        axios.post("{{ route('cart.add') }}", product)
          .then(res => {
            alert('thêm giỏ hàng thành công')
            console.log("Thêm vào giỏ thành công:");
          })
          .catch(err => {
            alert('thêm giỏ hàng thất bại')
            console.error("Lỗi khi thêm vào giỏ:", err);
          });
      }
      else{
        window.location.href = "/login";
      }
    });
    let products = []
    function getAllProduct(){
      axios.get("{{ route('menu.getAll') }}")
        .then( response => {
          products = response.data
          container.innerHTML = '';
          products.forEach(p => {
            container.innerHTML += `
              <div class="col-sm-6 col-lg-4 all pizza">
                <div class="box">
                  <div>
                    <div class="img-box">
                      <img src="${p.product_avatar}" alt="">
                    </div>
                    <div class="detail-box">
                      <h5>${p.product_name}</h5>
                      <p>${p.product_describe}</p>
                      <div class="options">
                        <h6>$${p.product_price}</h6>
                        <a href="" class="add-to-cart" data-id="${p.product_id}">
                          <i class="fa-solid fa-cart-shopping"></i>
                        </a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            `;
          });
        })
        .catch(error => {
          console.error("Lỗi khi get dữ liệu:", error);
        });
    }
    window.addEventListener("DOMContentLoaded", () => {
      getAllProduct()
  });

  const searchSubmit = document.getElementById("search_product-submit")
  const contentSearch = document.getElementById("search_product-box")
  function getByName(keyword){
    axios.get("{{route('menu.getByName')}}", {
      params: { search: keyword }
    })
    .then(response => {
      const products = response.data;
      container.innerHTML = '';
      products.forEach(p => {
        container.innerHTML += `
          <div class="col-sm-6 col-lg-4 all pizza">
            <div class="box">
              <div>
                <div class="img-box">
                  <img src="${p.product_avatar}" alt="">
                </div>
                <div class="detail-box">
                  <h5>${p.product_name}</h5>
                  <p>${p.product_describe}</p>
                  <div class="options">
                    <h6>$${p.product_price}</h6>
                    <a href="" class="add-to-cart" data-id="${p.product_id}">
                      <i class="fa-solid fa-cart-shopping"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        `;
      });
    })
    .catch(error => {
      console.error("Lỗi khi tìm sản phẩm:", error);
    });
  }
  searchSubmit.addEventListener("click", function (e) {
    e.preventDefault();
    const keyword = contentSearch.value.trim();
    if (keyword === '') {
      getAllProduct();
    } else {
      getByName(keyword); 
    }
  });

  function debounce(func, delay) {
    let timeout;
    return function(...args) {
      clearTimeout(timeout);
      timeout = setTimeout(() => func.apply(this, args), delay);
    };
  }

  contentSearch.addEventListener('input', debounce(() => {
  const keyword = contentSearch.value.trim();
    if (keyword === '') {
      getAllProduct();
    } else {
      getByName(keyword); 
    }
  }, 400)); 
  </script>

  

</body>
</html>