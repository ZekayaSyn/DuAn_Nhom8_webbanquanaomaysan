// Cấu hình API
const API_CONFIG = {
    baseURL: 'http://localhost:6969/qlbanquanao1/api',
    endpoints: {
        users: '/users.php',
        roles: '/roles.php',
        categories: '/categories.php',
        products: '/products.php',
        productImages: '/product_images.php',
        customers: '/customers.php',
        suppliers: '/suppliers.php',
        orders: '/orders.php',
        importReceipts: '/import_receipts.php',
        inventory: '/inventory.php',
        activityLog: '/activity_log.php'
    }
};

// Helper function để gọi API
async function apiCall(endpoint, method = 'GET', data = null) {
    const url = `${API_CONFIG.baseURL}${endpoint}`;
    const options = {
        method: method,
        headers: {
            'Content-Type': 'application/json'
        }
    };

    if (data && (method === 'POST' || method === 'PUT')) {
        options.body = JSON.stringify(data);
    }

    try {
        const response = await fetch(url, options);
        const result = await response.json();
        return result;
    } catch (error) {
        console.error('API Error:', error);
        throw error;
    }
}

// Export để sử dụng trong các file khác
window.API_CONFIG = API_CONFIG;
window.apiCall = apiCall;