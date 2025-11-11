// Refresh cart data from API to ensure we have latest product info including images
async function refreshCartData() {
    const cartItems = cart.items;
    if (cartItems.length === 0) return;
    
    try {
        // Fetch latest product data for all items in cart
        const promises = cartItems.map(item =>
            apiCall(`${API_CONFIG.endpoints.products}?id=${item.product_id}`)
        );
        
        const responses = await Promise.all(promises);
        
        // Update cart items with latest data (including image_url)
        responses.forEach((response, index) => {
            if (response.success && response.data) {
                // Keep quantity but update other fields
                const quantity = cartItems[index].quantity;
                cart.items[index] = {
                    ...response.data,
                    quantity: quantity
                };
            }
        });
        
        // Save updated cart
        cart.saveCart();
    } catch (error) {
        console.error('Error refreshing cart data:', error);
    }
}

// Display cart items với Bootstrap và jQuery
function displayCart() {
    const cartItems = cart.items;
    const $cartItems = $('#cartItems');
    const $emptyCart = $('#emptyCart');
    const $cartContent = $('#cartContent');
    
    if (cartItems.length === 0) {
        $emptyCart.fadeIn(300);
        $cartContent.fadeOut(300);
        return;
    }
    
    $emptyCart.fadeOut(300);
    $cartContent.fadeIn(300);
    
    const cartHTML = cartItems.map((item, index) => {
        // Xử lý image_url giống như trong app.js
        const hasImage = item.image_url || (item.images && item.images.length > 0);
        let imageUrl = item.image_url || (item.images && item.images[0]?.image_url);
        
        if (imageUrl && !imageUrl.startsWith('http') && !imageUrl.startsWith('../')) {
            imageUrl = '../' + imageUrl;
        }
        
        return `
        <div class="cart-item animate__animated animate__fadeInUp" style="animation-delay: ${index * 0.1}s">
            <div class="row align-items-center">
                <div class="col-md-2 col-3">
                    ${hasImage ? `
                        <img src="${imageUrl}" alt="${item.product_name}" class="img-fluid rounded"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div class="d-none" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); width: 100%; height: 100px; display: flex; align-items: center; justify-content: center; color: white; font-size: 2rem; border-radius: 8px;">
                            <i class="fas fa-tshirt"></i>
                        </div>
                    ` : `
                        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); width: 100%; height: 100px; display: flex; align-items: center; justify-content: center; color: white; font-size: 2rem; border-radius: 8px;">
                            <i class="fas fa-tshirt"></i>
                        </div>
                    `}
                </div>
                <div class="col-md-4 col-9">
                    <h5 class="fw-bold mb-2">${item.product_name}</h5>
                    <p class="text-muted small mb-2">
                        <i class="fas fa-ruler-combined me-1"></i>${item.size} | 
                        <i class="fas fa-palette ms-2 me-1"></i>${item.color}
                    </p>
                    <div class="text-primary fw-bold">${formatPrice(item.retail_price)}</div>
                </div>
                <div class="col-md-3 col-6 mt-3 mt-md-0">
                    <div class="d-flex align-items-center justify-content-center gap-2">
                        <button class="btn btn-sm btn-outline-primary rounded-circle" onclick="updateItemQuantity(${item.product_id}, ${item.quantity - 1})" style="width: 35px; height: 35px;">
                            <i class="fas fa-minus"></i>
                        </button>
                        <span class="fw-bold fs-5 mx-2">${item.quantity}</span>
                        <button class="btn btn-sm btn-outline-primary rounded-circle" onclick="updateItemQuantity(${item.product_id}, ${item.quantity + 1})" style="width: 35px; height: 35px;">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-2 col-3 mt-3 mt-md-0 text-end">
                    <div class="text-danger fw-bold fs-5 mb-2">
                        ${formatPrice(item.retail_price * item.quantity)}
                    </div>
                    <button class="btn btn-sm btn-outline-danger" onclick="removeFromCart(${item.product_id})">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        </div>
        `;
    }).join('');
    
    $cartItems.html(cartHTML);
    updateCartSummary();
}

// Update cart summary với animations
function updateCartSummary() {
    const subtotal = cart.getTotal();
    const shipping = subtotal > 500000 ? 0 : 30000;
    const total = subtotal + shipping;
    
    $('#subtotal').html(formatPrice(subtotal));
    $('#shipping').html(shipping === 0 ? 
        `<span class="text-success">${formatPrice(shipping)}</span>` : 
        formatPrice(shipping)
    );
    $('#total').html(formatPrice(total));
    
    // Animate total price
    $('#total').addClass('animate__animated animate__pulse');
    setTimeout(() => {
        $('#total').removeClass('animate__animated animate__pulse');
    }, 1000);
}

// Update item quantity với jQuery
function updateItemQuantity(productId, newQuantity) {
    if (newQuantity < 1) {
        // Sử dụng Bootstrap modal thay vì confirm
        if (confirm('Bạn có muốn xóa sản phẩm này khỏi giỏ hàng?')) {
            cart.removeItem(productId);
            displayCart();
        }
    } else {
        cart.updateQuantity(productId, newQuantity);
        displayCart();
    }
}

// Remove from cart với animation
function removeFromCart(productId) {
    if (confirm('Bạn có chắc muốn xóa sản phẩm này?')) {
        // Animate removal
        const $item = $(`[onclick*="removeFromCart(${productId})"]`).closest('.cart-item');
        $item.addClass('animate__animated animate__fadeOutRight');
        
        setTimeout(() => {
            cart.removeItem(productId);
            displayCart();
        }, 500);
    }
}

// Checkout với Bootstrap modal
function checkout() {
    if (cart.items.length === 0) {
        cart.showNotification('Giỏ hàng trống!', 'error');
        return;
    }
    
    const total = cart.getTotal();
    const shipping = total > 500000 ? 0 : 30000;
    const finalTotal = total + shipping;
    
    // Tạo modal checkout
    const modalHTML = `
        <div class="modal fade" id="checkoutModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-gradient text-white">
                        <h5 class="modal-title">
                            <i class="fas fa-shopping-cart me-2"></i>
                            Xác nhận đơn hàng
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="text-center mb-4">
                            <i class="fas fa-box-open fa-4x text-primary mb-3"></i>
                            <h4>Thông tin đơn hàng</h4>
                        </div>
                        <div class="border-top border-bottom py-3 mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Số sản phẩm:</span>
                                <strong>${cart.items.length}</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Tạm tính:</span>
                                <span>${formatPrice(total)}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Phí vận chuyển:</span>
                                <span class="${shipping === 0 ? 'text-success' : ''}">${formatPrice(shipping)}</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between fs-4 fw-bold text-danger">
                            <span>Tổng cộng:</span>
                            <span>${formatPrice(finalTotal)}</span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Hủy
                        </button>
                        <button type="button" class="btn btn-primary" onclick="confirmCheckout()">
                            <i class="fas fa-check me-2"></i>Xác nhận đặt hàng
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Remove old modal if exists
    $('#checkoutModal').remove();
    
    // Add new modal
    $('body').append(modalHTML);
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('checkoutModal'));
    modal.show();
}

// Confirm checkout
function confirmCheckout() {
    cart.showNotification('Cảm ơn bạn đã đặt hàng! Chúng tôi sẽ liên hệ với bạn sớm nhất.', 'success');
    
    // Close modal
    bootstrap.Modal.getInstance(document.getElementById('checkoutModal')).hide();
    
    // Clear cart after delay
    setTimeout(() => {
        cart.clear();
        displayCart();
    }, 1000);
}

// Initialize với jQuery
$(document).ready(async function() {
    // Show loading with Bootstrap spinner
    $('#cartItems').html(`
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Đang tải...</span>
            </div>
            <p class="text-muted mt-3">Đang tải giỏ hàng...</p>
        </div>
    `);
    
    // Refresh cart data from API
    await refreshCartData();
    
    // Display cart
    displayCart();
});

// Export functions
window.refreshCartData = refreshCartData;
window.displayCart = displayCart;
window.updateItemQuantity = updateItemQuantity;
window.removeFromCart = removeFromCart;
window.checkout = checkout;
window.confirmCheckout = confirmCheckout;