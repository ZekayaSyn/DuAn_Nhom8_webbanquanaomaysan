// Quản lý giỏ hàng với jQuery
class Cart {
    constructor() {
        this.items = this.loadCart();
        this.updateCartCount();
    }

    loadCart() {
        const cart = localStorage.getItem('cart');
        return cart ? JSON.parse(cart) : [];
    }

    saveCart() {
        localStorage.setItem('cart', JSON.stringify(this.items));
        this.updateCartCount();
    }

    addItem(product, quantity = 1) {
        const existingItem = this.items.find(item => item.product_id === product.product_id);
        
        if (existingItem) {
            existingItem.quantity += quantity;
        } else {
            this.items.push({
                ...product,
                quantity: quantity
            });
        }
        
        this.saveCart();
        this.showNotification('Đã thêm vào giỏ hàng!', 'success');
    }

    removeItem(productId) {
        this.items = this.items.filter(item => item.product_id !== productId);
        this.saveCart();
    }

    updateQuantity(productId, quantity) {
        const item = this.items.find(item => item.product_id === productId);
        if (item) {
            item.quantity = quantity;
            if (quantity <= 0) {
                this.removeItem(productId);
            } else {
                this.saveCart();
            }
        }
    }

    getTotal() {
        return this.items.reduce((total, item) => {
            return total + (parseFloat(item.retail_price) * item.quantity);
        }, 0);
    }

    updateCartCount() {
        const count = this.items.reduce((sum, item) => sum + item.quantity, 0);
        $('#cartCount').text(count);
        
        // Animate badge
        if (count > 0) {
            $('#cartCount').addClass('animate__animated animate__rubberBand');
            setTimeout(() => {
                $('#cartCount').removeClass('animate__animated animate__rubberBand');
            }, 1000);
        }
    }

    showNotification(message, type = 'success') {
        const bgColor = type === 'success' ? '#4caf50' : '#f44336';
        const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
        
        const notification = $(`
            <div class="toast-notification animate__animated animate__fadeInRight" style="
                position: fixed;
                top: 100px;
                right: 20px;
                background: ${bgColor};
                color: white;
                padding: 1rem 1.5rem;
                border-radius: 12px;
                box-shadow: 0 8px 32px rgba(0,0,0,0.2);
                z-index: 9999;
                display: flex;
                align-items: center;
                gap: 10px;
                min-width: 250px;
            ">
                <i class="fas ${icon} fa-lg"></i>
                <span>${message}</span>
            </div>
        `);
        
        $('body').append(notification);
        
        setTimeout(() => {
            notification.removeClass('animate__fadeInRight').addClass('animate__fadeOutRight');
            setTimeout(() => notification.remove(), 500);
        }, 3000);
    }

    clear() {
        this.items = [];
        this.saveCart();
    }
}

// Khởi tạo giỏ hàng
const cart = new Cart();

// Hàm format giá tiền
function formatPrice(price) {
    return new Intl.NumberFormat('vi-VN', {
        style: 'currency',
        currency: 'VND'
    }).format(price);
}

// Tải danh mục sản phẩm với jQuery
async function loadCategories() {
    try {
        const response = await apiCall(API_CONFIG.endpoints.categories);
        
        if (response.success && response.data) {
            const categoriesGrid = $('#categoriesGrid');
            if (categoriesGrid.length) {
                categoriesGrid.html(response.data.map(category => `
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="category-card animate__animated animate__fadeInUp" onclick="filterByCategory(${category.category_id})" style="cursor: pointer;">
                            <div class="category-icon">
                                <i class="fas fa-tshirt"></i>
                            </div>
                            <h4 class="fw-bold mb-2">${category.category_name}</h4>
                            <p class="text-muted small mb-0">${category.description || 'Khám phá ngay'}</p>
                        </div>
                    </div>
                `).join(''));
            }
        }
    } catch (error) {
        console.error('Error loading categories:', error);
        $('#categoriesGrid').html(`
            <div class="col-12 text-center text-danger">
                <i class="fas fa-exclamation-circle fa-3x mb-3"></i>
                <p>Có lỗi xảy ra khi tải danh mục</p>
            </div>
        `);
    }
}

// Tải sản phẩm với jQuery và animations
async function loadProducts(categoryId = null, searchQuery = null) {
    try {
        const $loading = $('#loadingProducts');
        const $productsGrid = $('#productsGrid');
        
        $loading.fadeIn(200);
        $productsGrid.fadeOut(200);

        let endpoint = API_CONFIG.endpoints.products;
        
        if (searchQuery) {
            endpoint += `?search=${encodeURIComponent(searchQuery)}`;
        } else if (categoryId) {
            endpoint += `?category_id=${categoryId}`;
        } else {
            endpoint += '?active=true';
        }

        const response = await apiCall(endpoint);
        
        $loading.fadeOut(200);
        $productsGrid.fadeIn(400);

        if (response.success && response.data) {
            displayProducts(response.data);
        }
    } catch (error) {
        console.error('Error loading products:', error);
        $('#loadingProducts').html(`
            <div class="text-center text-danger">
                <i class="fas fa-exclamation-circle fa-3x mb-3"></i>
                <p>Có lỗi xảy ra khi tải sản phẩm. Vui lòng thử lại sau.</p>
            </div>
        `);
    }
}

// Hiển thị sản phẩm với jQuery
function displayProducts(products) {
    const $productsGrid = $('#productsGrid');
    if (!$productsGrid.length) return;

    if (products.length === 0) {
        $productsGrid.html(`
            <div class="col-12 text-center py-5">
                <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">Không tìm thấy sản phẩm nào</h4>
            </div>
        `);
        return;
    }

    const productCards = products.map((product, index) => {
        const hasImage = product.image_url || (product.images && product.images.length > 0);
        let imageUrl = product.image_url || (product.images && product.images[0]?.image_url);
        
        if (imageUrl && !imageUrl.startsWith('http') && !imageUrl.startsWith('../')) {
            imageUrl = '../' + imageUrl;
        }
        
        return `
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <div class="product-card h-100 animate__animated animate__fadeInUp" style="animation-delay: ${index * 0.1}s">
                <div class="product-image-container">
                    ${hasImage ? `
                        <img src="${imageUrl}" alt="${product.product_name}" class="product-image"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div class="product-image" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: none; align-items: center; justify-content: center; color: white; font-size: 4rem;">
                            <i class="fas fa-tshirt"></i>
                        </div>
                    ` : `
                        <div class="product-image" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 4rem;">
                            <i class="fas fa-tshirt"></i>
                        </div>
                    `}
                    <span class="product-badge">New</span>
                </div>
                <div class="product-info">
                    <h5 class="product-name">${product.product_name}</h5>
                    <div class="product-price mb-2">${formatPrice(product.retail_price)}</div>
                    <div class="product-details small text-muted mb-3">
                        <div class="d-flex justify-content-between">
                            <span><i class="fas fa-ruler-combined me-1"></i>${product.size}</span>
                            <span><i class="fas fa-palette me-1"></i>${product.color}</span>
                        </div>
                        <div class="mt-1"><i class="fas fa-tag me-1"></i>${product.material}</div>
                    </div>
                    <div class="product-actions d-grid gap-2">
                        <button class="btn btn-primary btn-sm" onclick="viewProductDetail(${product.product_id})">
                            <i class="fas fa-eye me-1"></i> Chi tiết
                        </button>
                        <button class="btn btn-outline-primary btn-sm" onclick="addToCart(${product.product_id})">
                            <i class="fas fa-cart-plus me-1"></i> Thêm vào giỏ
                        </button>
                    </div>
                </div>
            </div>
        </div>
        `;
    }).join('');
    
    $productsGrid.html(productCards);
}

// Thêm vào giỏ hàng với animation
async function addToCart(productId) {
    try {
        const response = await apiCall(`${API_CONFIG.endpoints.products}?id=${productId}`);
        
        if (response.success && response.data) {
            cart.addItem(response.data);
        }
    } catch (error) {
        console.error('Error adding to cart:', error);
        cart.showNotification('Có lỗi xảy ra. Vui lòng thử lại!', 'error');
    }
}

// Xem chi tiết sản phẩm
function viewProductDetail(productId) {
    window.location.href = `product-detail.html?id=${productId}`;
}

// Lọc theo danh mục
function filterByCategory(categoryId) {
    window.location.href = `products.html?category_id=${categoryId}`;
}

// Tìm kiếm sản phẩm với jQuery
function searchProducts() {
    const searchValue = $('#searchInput').val().trim();
    if (searchValue) {
        loadProducts(null, searchValue);
    }
}

// Back to Top button với jQuery
function initBackToTop() {
    const $backToTop = $('#backToTop');
    
    $(window).scroll(function() {
        if ($(this).scrollTop() > 300) {
            $backToTop.fadeIn(400);
        } else {
            $backToTop.fadeOut(400);
        }
    });
    
    $backToTop.click(function(e) {
        e.preventDefault();
        $('html, body').animate({scrollTop: 0}, 600);
    });
}

// Khởi tạo khi trang được load với jQuery
$(document).ready(function() {
    // Initialize back to top button
    initBackToTop();
    
    // Add smooth scroll for anchor links
    $('a[href^="#"]').on('click', function(e) {
        const target = $(this.getAttribute('href'));
        if (target.length) {
            e.preventDefault();
            $('html, body').stop().animate({
                scrollTop: target.offset().top - 80
            }, 800);
        }
    });
    
    // Load categories và products cho trang chủ
    if (window.location.pathname.includes('index.html') || 
        window.location.pathname === '/' || 
        window.location.pathname.endsWith('/frontend/')) {
        loadCategories();
        loadProducts();
    }

    // Setup search với jQuery
    $('#searchInput').on('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            searchProducts();
        }
    });

    $('#searchBtn').on('click', function(e) {
        e.preventDefault();
        searchProducts();
    });
    
    // Animate elements on scroll
    const animateOnScroll = function() {
        $('.animate-on-scroll').each(function() {
            const elementTop = $(this).offset().top;
            const elementBottom = elementTop + $(this).outerHeight();
            const viewportTop = $(window).scrollTop();
            const viewportBottom = viewportTop + $(window).height();
            
            if (elementBottom > viewportTop && elementTop < viewportBottom) {
                $(this).addClass('animate__animated animate__fadeInUp');
            }
        });
    };
    
    $(window).on('scroll', animateOnScroll);
    animateOnScroll();
});

// Export để sử dụng trong các trang khác
window.cart = cart;
window.loadProducts = loadProducts;
window.displayProducts = displayProducts;
window.addToCart = addToCart;
window.viewProductDetail = viewProductDetail;
window.filterByCategory = filterByCategory;
window.searchProducts = searchProducts;
window.formatPrice = formatPrice;