// Authentication Manager
class AuthManager {
    constructor() {
        this.currentUser = this.loadUser();
    }

    // Load user from localStorage
    loadUser() {
        const userData = localStorage.getItem('currentUser');
        return userData ? JSON.parse(userData) : null;
    }

    // Save user to localStorage
    saveUser(user) {
        localStorage.setItem('currentUser', JSON.stringify(user));
        this.currentUser = user;
    }

    // Remove user from localStorage
    removeUser() {
        localStorage.removeItem('currentUser');
        this.currentUser = null;
    }

    // Check if user is logged in
    isLoggedIn() {
        return this.currentUser !== null;
    }

    // Get current user
    getCurrentUser() {
        return this.currentUser;
    }

    // Logout
    logout() {
        this.removeUser();
        window.location.href = 'login.html';
    }
}

// Initialize Auth Manager
const authManager = new AuthManager();

// Toggle password visibility
function togglePasswordVisibility(inputId = 'password') {
    const input = document.getElementById(inputId);
    const icon = inputId === 'password' ? 
        document.getElementById('togglePassword') : 
        document.getElementById('toggleConfirmPassword');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Show error message
function showError(message) {
    const errorDiv = document.getElementById('errorMessage');
    if (errorDiv) {
        errorDiv.textContent = message;
        errorDiv.style.display = 'block';
        setTimeout(() => {
            errorDiv.style.display = 'none';
        }, 5000);
    }
}

// Handle Login
async function handleLogin(email, password) {
    try {
        const response = await apiCall(API_CONFIG.endpoints.users, 'POST', {
            action: 'login',
            email: email,
            password: password
        });

        if (response.success && response.data) {
            // Save user info
            authManager.saveUser(response.data);
            
            // Show success message
            alert('Đăng nhập thành công!');
            
            // Redirect to home page
            window.location.href = 'index.html';
        } else {
            showError(response.message || 'Email hoặc mật khẩu không đúng!');
        }
    } catch (error) {
        console.error('Login error:', error);
        showError('Có lỗi xảy ra khi đăng nhập. Vui lòng thử lại!');
    }
}

// Handle Register
async function handleRegister(fullName, email, phone, password) {
    try {
        const response = await apiCall(API_CONFIG.endpoints.users, 'POST', {
            full_name: fullName,
            email: email,
            phone: phone,
            password: password,
            role_id: 3 // Default role: Khách hàng
        });

        if (response.success) {
            alert('Đăng ký thành công! Bạn có thể đăng nhập ngay bây giờ.');
            window.location.href = 'login.html';
        } else {
            showError(response.message || 'Đăng ký thất bại. Vui lòng thử lại!');
        }
    } catch (error) {
        console.error('Register error:', error);
        showError('Có lỗi xảy ra khi đăng ký. Vui lòng thử lại!');
    }
}

// Initialize Login Form
if (document.getElementById('loginForm')) {
    document.getElementById('loginForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        
        await handleLogin(email, password);
    });
}

// Initialize Register Form
if (document.getElementById('registerForm')) {
    document.getElementById('registerForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const fullName = document.getElementById('fullName').value;
        const email = document.getElementById('email').value;
        const phone = document.getElementById('phone').value;
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirmPassword').value;
        
        // Validate
        if (password !== confirmPassword) {
            showError('Mật khẩu xác nhận không khớp!');
            return;
        }
        
        if (password.length < 6) {
            showError('Mật khẩu phải có ít nhất 6 ký tự!');
            return;
        }
        
        if (!phone.match(/^[0-9]{10,11}$/)) {
            showError('Số điện thoại không hợp lệ!');
            return;
        }
        
        await handleRegister(fullName, email, phone, password);
    });
}

// Update UI based on login status
function updateAuthUI() {
    const user = authManager.getCurrentUser();
    const authLinks = document.querySelectorAll('.auth-link');
    
    if (authLinks.length > 0) {
        authLinks.forEach(link => {
            if (user) {
                // User is logged in
                let adminButton = '';
                // Kiểm tra nếu là admin (role_id = 1) hoặc nhân viên (role_id = 2)
                if (user.role_id === 1 || user.role_id === 2) {
                    adminButton = `
                        <a href="admin-dashboard.html" class="nav-link">
                            <i class="fas fa-tachometer-alt me-1"></i> Quản trị
                        </a>
                    `;
                }
                
                link.innerHTML = `
                    ${adminButton}
                    <span class="navbar-text me-3">
                        <i class="fas fa-user me-1"></i> ${user.full_name}
                    </span>
                    <a href="#" onclick="authManager.logout(); return false;" class="nav-link">
                        <i class="fas fa-sign-out-alt me-1"></i> Đăng xuất
                    </a>
                `;
            } else {
                // User is not logged in
                link.innerHTML = `
                    <a href="login.html" class="nav-link">Đăng nhập</a>
                    <a href="register.html" class="nav-link">Đăng ký</a>
                `;
            }
        });
    }
}

// Export for use in other files
window.authManager = authManager;
window.togglePasswordVisibility = togglePasswordVisibility;
window.updateAuthUI = updateAuthUI;

// Auto update UI on page load
document.addEventListener('DOMContentLoaded', function() {
    updateAuthUI();
});