// Load product detail
async function loadProductDetail() {
  try {
    const urlParams = new URLSearchParams(window.location.search);
    const productId = urlParams.get("id");

    if (!productId) {
      window.location.href = "products.html";
      return;
    }

    const loadingElement = document.getElementById("loadingProduct");
    const detailContainer = document.getElementById("productDetailContainer");

    loadingElement.style.display = "block";

    const response = await apiCall(
      `${API_CONFIG.endpoints.products}?id=${productId}`
    );

    loadingElement.style.display = "none";

    if (response.success && response.data) {
      displayProductDetail(response.data);
      detailContainer.style.display = "flex"; // Use flex for row
    } else {
      detailContainer.innerHTML =
        '<div class="col-12"><p class="text-center">Không tìm thấy sản phẩm.</p></div>';
      detailContainer.style.display = "flex";
    }
  } catch (error) {
    console.error("Error loading product detail:", error);
    document.getElementById("loadingProduct").innerHTML =
      "<p>Có lỗi xảy ra. Vui lòng thử lại sau.</p>";
  }
}

// Display product detail
function displayProductDetail(product) {
  const container = document.getElementById("productDetailContainer");

  // FIXED: Correctly handle image URL from array
  let imageUrl =
    product.image_url || (product.images && product.images[0]?.image_url);
  if (imageUrl && !imageUrl.startsWith("http") && !imageUrl.startsWith("../")) {
    imageUrl = "../" + imageUrl;
  }
  container.innerHTML = `
        <!-- Product Image Column -->
        <div class="col-lg-6 mb-4 mb-lg-0">
            <div class="border rounded-lg overflow-hidden shadow-sm d-flex align-items-center justify-content-center" style="min-height: 600px; ${
              imageUrl ? "" : "background: #f8f9fa;"
            }">
                ${
                  imageUrl
                    ? `
                    <img src="${imageUrl}"
                         alt="${product.product_name}"
                         class="img-fluid w-100"
                         style="height: 600px; object-fit: cover;">
                `
                    : `
                    <div class="text-center">
                        <i class="fas fa-tshirt fa-5x text-muted"></i>
                        <p class="mt-3 text-muted">Chưa có hình ảnh</p>
                    </div>
                `
                }
            </div>
        </div>

        <!-- Product Info Column -->
        <div class="col-lg-6 ps-lg-5">
            <h1 class="display-5 fw-bold mb-3">${product.product_name}</h1>
            <p class="h2 fw-bold text-primary mb-4">${formatPrice(
              product.retail_price
            )}</p>
            
            ${
              product.description
                ? `
                <div class="mb-4">
                    <h5 class="fw-bold">Mô tả sản phẩm</h5>
                    <p class="text-muted">${product.description}</p>
                </div>
            `
                : ""
            }

            <div class="p-3 bg-light rounded-lg mb-4">
                <h5 class="fw-bold mb-3">Thông tin chi tiết</h5>
                <ul class="list-unstyled mb-0">
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span class="fw-bold">Mã sản phẩm:</span>
                        <span>${product.product_id}</span>
                    </li>
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span class="fw-bold">Size:</span>
                        <span>${product.size || "N/A"}</span>
                    </li>
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span class="fw-bold">Màu sắc:</span>
                        <span>${product.color || "N/A"}</span>
                    </li>
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span class="fw-bold">Chất liệu:</span>
                        <span>${product.material || "N/A"}</span>
                    </li>
                    <li class="d-flex justify-content-between py-2">
                        <span class="fw-bold">Tình trạng:</span>
                        <span class="badge bg-success">${
                          product.status || "Đang bán"
                        }</span>
                    </li>
                </ul>
            </div>

            <div class="mb-4">
                <label for="quantityInput" class="fw-bold mb-2 d-block">Số lượng:</label>
                <div class="input-group" style="max-width: 180px;">
                    <button class="btn btn-outline-secondary" type="button" onclick="decreaseQuantity()" style="min-width: 45px;">-</button>
                    <input type="text" id="quantityInput" class="form-control text-center" value="1" readonly style="max-width: 90px; background-color: white; cursor: default;">
                    <button class="btn btn-outline-secondary" type="button" onclick="increaseQuantity()" style="min-width: 45px;">+</button>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button class="btn btn-primary btn-lg" onclick="addToCartWithQuantity(${
                  product.product_id
                })">
                    <i class="fas fa-cart-plus me-2"></i> Thêm vào giỏ hàng
                </button>
                <a href="products.html" class="btn btn-light btn-lg">
                    <i class="fas fa-arrow-left me-2"></i> Quay lại
                </a>
            </div>
        </div>
    `;
}

// Decrease quantity
function decreaseQuantity() {
  const input = document.getElementById("quantityInput");
  const currentValue = parseInt(input.value);
  if (currentValue > 1) {
    input.value = currentValue - 1;
  }
}

// Increase quantity
function increaseQuantity() {
  const input = document.getElementById("quantityInput");
  const currentValue = parseInt(input.value);
  if (currentValue < 99) {
    input.value = currentValue + 1;
  }
}

// Add to cart with quantity
async function addToCartWithQuantity(productId) {
  const quantity = parseInt(document.getElementById("quantityInput").value);

  try {
    const response = await apiCall(
      `${API_CONFIG.endpoints.products}?id=${productId}`
    );

    if (response.success && response.data) {
      cart.addItem(response.data, quantity);
    }
  } catch (error) {
    console.error("Error adding to cart:", error);
    alert("Có lỗi xảy ra. Vui lòng thử lại!");
  }
}

// Initialize
document.addEventListener("DOMContentLoaded", function () {
  loadProductDetail();
});
