// API Base URL
const API_BASE = window.location.origin + '/api';

// Authentication utilities
const Auth = {
    getToken() {
        return localStorage.getItem('access_token');
    },
    
    getRefreshToken() {
        return localStorage.getItem('refresh_token');
    },
    
    getUser() {
        const user = localStorage.getItem('user');
        return user ? JSON.parse(user) : null;
    },
    
    isAuthenticated() {
        return !!this.getToken();
    },
    
    isRole(role) {
        const user = this.getUser();
        return user && user.role === role;
    },
    
    isAdmin() {
        return this.isRole('admin');
    },
    
    isHR() {
        return this.isRole('hr_manager');
    },
    
    isEmployee() {
        return this.isRole('employee');
    },
    
    setTokens(accessToken, refreshToken, user) {
        localStorage.setItem('access_token', accessToken);
        localStorage.setItem('refresh_token', refreshToken);
        localStorage.setItem('user', JSON.stringify(user));
    },
    
    clearTokens() {
        localStorage.removeItem('access_token');
        localStorage.removeItem('refresh_token');
        localStorage.removeItem('user');
    }
};

// API helper functions
const API = {
    async request(method, endpoint, data = null) {
        const options = {
            method,
            headers: {}
        };
        
        if (data) {
            options.headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(data);
        }
        
        const token = Auth.getToken();
        if (token) {
            options.headers['Authorization'] = `Bearer ${token}`;
        }
        
        try {
            const response = await fetch(`${API_BASE}${endpoint}`, options);
            
            if (response.status === 401) {
                const refreshed = await this.refreshToken();
                if (refreshed) {
                    options.headers['Authorization'] = `Bearer ${Auth.getToken()}`;
                    const retryResponse = await fetch(`${API_BASE}${endpoint}`, options);
                    try {
                        return await retryResponse.json();
                    } catch {
                        return { error: 'Invalid response from server' };
                    }
                } else {
                    Auth.clearTokens();
                    window.location.href = '/';
                    return null;
                }
            }
            
            const text = await response.text();
            try {
                return JSON.parse(text);
            } catch {
                return { error: 'Invalid server response', status: response.status };
            }
        } catch (error) {
            console.error('API request failed:', error);
            return { error: 'Network error. Please check your connection.' };
        }
    },
    
    async get(endpoint) {
        return this.request('GET', endpoint);
    },
    
    async post(endpoint, data) {
        return this.request('POST', endpoint, data);
    },
    
    async put(endpoint, data) {
        return this.request('PUT', endpoint, data);
    },
    
    async delete(endpoint) {
        return this.request('DELETE', endpoint);
    },
    
    async refreshToken() {
        const refreshToken = Auth.getRefreshToken();
        if (!refreshToken) return false;
        
        try {
            const response = await fetch(`${API_BASE}/auth/refresh`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${refreshToken}`
                }
            });
            
            if (response.ok) {
                const data = await response.json();
                const user = Auth.getUser();
                Auth.setTokens(data.access_token, refreshToken, user);
                return true;
            }
        } catch (error) {
            console.error('Token refresh failed:', error);
        }
        return false;
    }
};

// UI helper functions
const UI = {
    showAlert(message, type = 'info', container = null) {
        const alert = document.createElement('div');
        alert.className = `alert alert-${type}`;
        alert.textContent = message;
        
        if (container) {
            container.prepend(alert);
        } else {
            document.querySelector('.page-content')?.prepend(alert);
        }
        
        setTimeout(() => alert.remove(), 5000);
    },
    
    formatDate(dateStr) {
        if (!dateStr) return '-';
        const date = new Date(dateStr);
        return date.toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' });
    },
    
    formatCurrency(amount) {
        if (amount === null || amount === undefined) return 'Rs. 0.00';
        return `Rs. ${parseFloat(amount).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    },
    
    getMonthName(month) {
        const months = ['January', 'February', 'March', 'April', 'May', 'June',
                       'July', 'August', 'September', 'October', 'November', 'December'];
        return months[month - 1] || '';
    },
    
    getStatusBadge(status) {
        const badges = {
            'active': 'badge-success',
            'inactive': 'badge-gray',
            'pending': 'badge-warning',
            'approved': 'badge-success',
            'rejected': 'badge-danger',
            'draft': 'badge-gray',
            'completed': 'badge-success',
            'locked': 'badge-info',
            'processing': 'badge-warning',
            'present': 'badge-success',
            'absent': 'badge-danger',
            'late': 'badge-warning',
            'on_leave': 'badge-info',
            'paid': 'badge-success',
            'terminated': 'badge-danger'
        };
        return `<span class="badge ${badges[status] || 'badge-gray'}">${status.replace('_', ' ').toUpperCase()}</span>`;
    },
    
    showModal(modalId) {
        document.getElementById(modalId)?.classList.add('active');
    },
    
    hideModal(modalId) {
        document.getElementById(modalId)?.classList.remove('active');
    },
    
    showLoading(button) {
        if (button) {
            button.disabled = true;
            button.dataset.originalText = button.innerHTML;
            button.innerHTML = '<span class="spinner"></span> Loading...';
        }
    },
    
    hideLoading(button) {
        if (button && button.dataset.originalText) {
            button.disabled = false;
            button.innerHTML = button.dataset.originalText;
        }
    }
};

// Sidebar navigation
document.addEventListener('DOMContentLoaded', function() {
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('.sidebar-nav a');
    
    navLinks.forEach(link => {
        if (link.getAttribute('href') === currentPath) {
            link.classList.add('active');
        }
    });
});

// Logout function
function logout() {
    Auth.clearTokens();
    window.location.href = '/';
}
