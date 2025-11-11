// Load categories cho filter
async function loadCategoriesFilter() {
    try {
        const response = await apiCall(API_CONFIG.endpoints.categories);
        
        if (response.success && response.data) {
            const categoryFilter = document.getElementById('categoryFilter');
            if (categoryFilter) {
                response.data.forEach(category => {
                    const option = document.createElement('option');
                    option.value = category.category_id;
                    option.textContent = category.category_name;
                    categoryFilter.appendChild(option);
                });
            }
        }
    } catch (error) {
        console.error('Error loading categories:', error);
    }
}

// Khởi tạo trang products
document.addEventListener('DOMContentLoaded', function() {
    // Load categories cho filter
    loadCategoriesFilter();
    
    // Kiểm tra URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    const categoryId = urlParams.get('category_id');
    const searchQuery = urlParams.get('search');
    
    // Load products dựa trên parameters
    if (searchQuery) {
        document.getElementById('searchInput').value = searchQuery;
        loadProducts(null, searchQuery);
    } else if (categoryId) {
        document.getElementById('categoryFilter').value = categoryId;
        loadProducts(categoryId);
    } else {
        loadProducts();
    }
    
    // Category filter change event
    const categoryFilter = document.getElementById('categoryFilter');
    if (categoryFilter) {
        categoryFilter.addEventListener('change', function() {
            const selectedCategory = this.value;
            if (selectedCategory) {
                loadProducts(parseInt(selectedCategory));
            } else {
                loadProducts();
            }
        });
    }
});