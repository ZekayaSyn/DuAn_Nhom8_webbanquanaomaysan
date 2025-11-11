// Admin Dashboard Manager
class AdminDashboard {
  constructor() {
    this.products = [];
    this.categories = [];
    this.currentProduct = null;
    this.init();
  }

  // Khởi tạo dashboard
  async init() {
    // Kiểm tra quyền admin
    this.checkAdminAccess();

    // Load dữ liệu
    await this.loadCategories();
    await this.loadProducts();

    // Hiển thị thông tin user
    this.displayUserInfo();

    // Khởi tạo event listeners
    this.initEventListeners();
  }

  // Kiểm tra quyền truy cập admin
  checkAdminAccess() {
    const user = authManager.getCurrentUser();

    if (!user) {
      alert("Vui lòng đăng nhập để tiếp tục!");
      window.location.href = "login.html";
      return;
    }

    // Kiểm tra role_id (1 = Admin, 2 = Nhân viên)
    if (user.role_id !== 1 && user.role_id !== 2) {
      alert("Bạn không có quyền truy cập trang này!");
      window.location.href = "index.html";
      return;
    }
  }

  // Hiển thị thông tin user
  displayUserInfo() {
    const user = authManager.getCurrentUser();
    if (user) {
      const userName = document.getElementById("userName");
      const userAvatar = document.getElementById("userAvatar");

      if (userName) {
        userName.textContent = user.full_name;
      }

      if (userAvatar) {
        userAvatar.textContent = user.full_name.charAt(0).toUpperCase();
      }
    }
  }

  // Load danh mục
  async loadCategories() {
    try {
      const response = await apiCall(API_CONFIG.endpoints.categories, "GET");

      if (response.success && response.data) {
        this.categories = response.data;
        this.populateCategoryFilters();
      }
    } catch (error) {
      console.error("Lỗi khi tải danh mục:", error);
    }
  }

  // Điền danh mục vào các select
  populateCategoryFilters() {
    const categoryFilter = document.getElementById("categoryFilter");
    const categorySelect = document.getElementById("categoryId");

    if (categoryFilter) {
      categoryFilter.innerHTML = '<option value="">Tất cả danh mục</option>';
      this.categories.forEach((cat) => {
        categoryFilter.innerHTML += `<option value="${cat.category_id}">${cat.category_name}</option>`;
      });
    }

    if (categorySelect) {
      categorySelect.innerHTML = '<option value="">Chọn danh mục</option>';
      this.categories.forEach((cat) => {
        categorySelect.innerHTML += `<option value="${cat.category_id}">${cat.category_name}</option>`;
      });
    }
  }

  // Load sản phẩm
  async loadProducts() {
    try {
      const response = await apiCall(API_CONFIG.endpoints.products, "GET");

      if (response.success && response.data) {
        this.products = response.data;
        this.displayProducts();
        this.updateStats();
      }
    } catch (error) {
      console.error("Lỗi khi tải sản phẩm:", error);
      this.showError("Không thể tải danh sách sản phẩm");
    }
  }

  // Hiển thị danh sách sản phẩm
  displayProducts(filteredProducts = null) {
    const tbody = document.getElementById("productsTableBody");
    const productsToDisplay = filteredProducts || this.products;

    if (productsToDisplay.length === 0) {
      tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="no-data">
                        <i class="fas fa-box-open" style="font-size: 3rem; color: #ccc; margin-bottom: 1rem;"></i>
                        <p>Không có sản phẩm nào</p>
                    </td>
                </tr>
            `;
      return;
    }

    tbody.innerHTML = productsToDisplay
      .map((product) => {
        const imageUrl = product.image_url || "img/products/no-image.jpg";
        const statusClass =
          product.status === "Đang bán" ? "status-active" : "status-inactive";

        return `
                <tr>
                    <td>
                        <img src="${imageUrl}" alt="${
          product.product_name
        }" class="product-img">
                    </td>
                    <td>${product.product_name}</td>
                    <td>${product.category_name || "N/A"}</td>
                    <td>${this.formatPrice(product.import_price)}</td>
                    <td>${this.formatPrice(product.retail_price)}</td>
                    <td>
                        <span class="status-badge ${statusClass}">${
          product.status
        }</span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn-action btn-edit" onclick="adminDashboard.editProduct(${
                              product.product_id
                            })">
                                <i class="fas fa-edit"></i> Sửa
                            </button>
                            <button class="btn-action btn-delete" onclick="adminDashboard.deleteProduct(${
                              product.product_id
                            })">
                                <i class="fas fa-trash"></i> Xóa
                            </button>
                        </div>
                    </td>
                </tr>
            `;
      })
      .join("");
  }

  // Cập nhật thống kê
  updateStats() {
    const totalProducts = this.products.length;
    const activeProducts = this.products.filter(
      (p) => p.status === "Đang bán"
    ).length;
    const inactiveProducts = this.products.filter(
      (p) => p.status === "Ngừng bán"
    ).length;
    const totalValue = this.products.reduce(
      (sum, p) => sum + (parseFloat(p.retail_price) || 0),
      0
    );

    document.getElementById("totalProducts").textContent = totalProducts;
    document.getElementById("activeProducts").textContent = activeProducts;
    document.getElementById("inactiveProducts").textContent = inactiveProducts;
    document.getElementById("totalValue").textContent =
      this.formatPrice(totalValue);
  }

  // Format giá tiền
  formatPrice(price) {
    return new Intl.NumberFormat("vi-VN", {
      style: "currency",
      currency: "VND",
    }).format(price || 0);
  }

  // Khởi tạo event listeners
  initEventListeners() {
    // Search
    const searchInput = document.getElementById("searchInput");
    if (searchInput) {
      searchInput.addEventListener("input", (e) => {
        this.filterProducts();
      });
    }

    // Category filter
    const categoryFilter = document.getElementById("categoryFilter");
    if (categoryFilter) {
      categoryFilter.addEventListener("change", () => {
        this.filterProducts();
      });
    }

    // Status filter
    const statusFilter = document.getElementById("statusFilter");
    if (statusFilter) {
      statusFilter.addEventListener("change", () => {
        this.filterProducts();
      });
    }

    // Form submit
    const productForm = document.getElementById("productForm");
    if (productForm) {
      productForm.addEventListener("submit", (e) => {
        e.preventDefault();
        this.saveProduct();
      });
    }
  }

  // Lọc sản phẩm
  filterProducts() {
    const searchTerm = document
      .getElementById("searchInput")
      .value.toLowerCase();
    const categoryId = document.getElementById("categoryFilter").value;
    const status = document.getElementById("statusFilter").value;

    let filtered = this.products;

    // Filter by search term
    if (searchTerm) {
      filtered = filtered.filter(
        (p) =>
          p.product_name.toLowerCase().includes(searchTerm) ||
          (p.description && p.description.toLowerCase().includes(searchTerm))
      );
    }

    // Filter by category
    if (categoryId) {
      filtered = filtered.filter((p) => p.category_id == categoryId);
    }

    // Filter by status
    if (status) {
      filtered = filtered.filter((p) => p.status === status);
    }

    this.displayProducts(filtered);
  }

  // Mở modal thêm sản phẩm
  openAddModal() {
    this.currentProduct = null;
    document.getElementById("modalTitle").textContent = "Thêm sản phẩm mới";
    document.getElementById("productForm").reset();
    document.getElementById("productId").value = "";
    document.getElementById("productModal").classList.add("active");
  }

  // Sửa sản phẩm
  async editProduct(productId) {
    try {
      const response = await apiCall(
        `${API_CONFIG.endpoints.products}?id=${productId}`,
        "GET"
      );

      if (response.success && response.data) {
        this.currentProduct = response.data;

        document.getElementById("modalTitle").textContent = "Sửa sản phẩm";
        document.getElementById("productId").value = response.data.product_id;
        document.getElementById("productName").value =
          response.data.product_name;
        document.getElementById("categoryId").value = response.data.category_id;
        document.getElementById("size").value = response.data.size || "";
        document.getElementById("color").value = response.data.color || "";
        document.getElementById("material").value =
          response.data.material || "";
        document.getElementById("unit").value = response.data.unit || "";
        document.getElementById("importPrice").value =
          response.data.import_price;
        document.getElementById("retailPrice").value =
          response.data.retail_price;
        document.getElementById("status").value = response.data.status;
        document.getElementById("description").value =
          response.data.description || "";

        // Load ảnh hiện tại nếu có
        if (response.data.images && response.data.images.length > 0) {
          document.getElementById("imageUrl").value =
            response.data.images[0].image_url || "";
        } else if (response.data.image_url) {
          document.getElementById("imageUrl").value = response.data.image_url;
        } else {
          document.getElementById("imageUrl").value = "";
        }

        document.getElementById("productModal").classList.add("active");
      }
    } catch (error) {
      console.error("Lỗi khi tải thông tin sản phẩm:", error);
      this.showError("Không thể tải thông tin sản phẩm");
    }
  }

  // Lưu sản phẩm
  async saveProduct() {
    const productId = document.getElementById("productId").value;
    const imageUrl = document.getElementById("imageUrl").value;

    const data = {
      category_id: parseInt(document.getElementById("categoryId").value),
      product_name: document.getElementById("productName").value,
      size: document.getElementById("size").value || null,
      color: document.getElementById("color").value || null,
      material: document.getElementById("material").value || null,
      unit: document.getElementById("unit").value || null,
      import_price: parseFloat(document.getElementById("importPrice").value),
      retail_price: parseFloat(document.getElementById("retailPrice").value),
      status: document.getElementById("status").value,
      description: document.getElementById("description").value || null,
    };

    try {
      let response;
      let newProductId = productId;

      if (productId) {
        // Cập nhật sản phẩm
        data.product_id = parseInt(productId);
        response = await apiCall(API_CONFIG.endpoints.products, "PUT", data);
      } else {
        // Thêm sản phẩm mới
        response = await apiCall(API_CONFIG.endpoints.products, "POST", data);
        if (response.success && response.product_id) {
          newProductId = response.product_id;
        }
      }

      if (response.success) {
        // Lưu ảnh sản phẩm nếu có
        if (imageUrl && newProductId) {
          await this.saveProductImage(newProductId, imageUrl);
        }

        alert(
          response.message ||
            (productId
              ? "Cập nhật sản phẩm thành công!"
              : "Thêm sản phẩm thành công!")
        );
        this.closeModal();
        await this.loadProducts();
      } else {
        this.showError(response.message || "Có lỗi xảy ra!");
      }
    } catch (error) {
      console.error("Lỗi khi lưu sản phẩm:", error);
      this.showError("Không thể lưu sản phẩm");
    }
  }

  // Lưu ảnh sản phẩm
  async saveProductImage(productId, imageUrl) {
    try {
      const imageData = {
        product_id: parseInt(productId),
        image_url: imageUrl,
      };

      // Gọi API để lưu ảnh
      const response = await apiCall(
        API_CONFIG.endpoints.productImages,
        "POST",
        imageData
      );

      if (response.success) {
        console.log("Lưu ảnh sản phẩm thành công");
      } else {
        console.error("Lỗi khi lưu ảnh:", response.message);
      }
    } catch (error) {
      console.error("Lỗi khi lưu ảnh sản phẩm:", error);
    }
  }

  // Xóa sản phẩm
  async deleteProduct(productId) {
    if (!confirm("Bạn có chắc muốn xóa sản phẩm này?")) {
      return;
    }

    try {
      const response = await apiCall(API_CONFIG.endpoints.products, "DELETE", {
        product_id: productId,
      });

      if (response.success) {
        alert("Xóa sản phẩm thành công!");
        await this.loadProducts();
      } else {
        this.showError(response.message || "Không thể xóa sản phẩm");
      }
    } catch (error) {
      console.error("Lỗi khi xóa sản phẩm:", error);
      this.showError("Không thể xóa sản phẩm");
    }
  }

  // Đóng modal
  closeModal() {
    document.getElementById("productModal").classList.remove("active");
    document.getElementById("productForm").reset();
    this.currentProduct = null;
  }

  // Hiển thị lỗi
  showError(message) {
    alert(message);
  }
}

// Khởi tạo dashboard
let adminDashboard;

document.addEventListener("DOMContentLoaded", function () {
  adminDashboard = new AdminDashboard();
});

// Các hàm global
function openAddModal() {
  adminDashboard.openAddModal();
}

function closeModal() {
  adminDashboard.closeModal();
}

function handleLogout() {
  if (confirm("Bạn có chắc muốn đăng xuất?")) {
    authManager.logout();
  }
}
