// Global JS for Cart + Product listing interactions
document.addEventListener('DOMContentLoaded', function () {
    // =========================
    // CART
    // =========================

    // Add to cart buttons (product list)
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            const productId = this.dataset.productId;
            addToCart(productId, 1);
        });
    });

    // Add to cart form (if any)
    const addToCartForm = document.querySelector('.add-to-cart-form');
    if (addToCartForm) {
        addToCartForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const productId = this.dataset.productId;
            const quantity = this.querySelector('input[name="quantity"]')?.value || 1;
            addToCart(productId, quantity);
        });
    }

    // Product detail add button
    const addToCartDetail = document.querySelector('.add-to-cart-detail');
    if (addToCartDetail) {
        addToCartDetail.addEventListener('click', function () {
            const productId = this.dataset.productId;
            const quantity = document.getElementById('quantity')?.value || 1;
            addToCart(productId, quantity);
        });
    }

    // Buy now
    const buyNowBtn = document.querySelector('.buy-now');
    if (buyNowBtn) {
        buyNowBtn.addEventListener('click', function () {
            const productId = this.dataset.productId;
            const quantity = document.getElementById('quantity')?.value || 1;
            const baseUrl = getBaseUrl();
            buyNow(productId, quantity, baseUrl + '/orders/checkout');
        });
    }

    // Update quantity (cart page)
    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('change', function () {
            const productId = this.dataset.productId;
            const quantity = this.value;
            updateCart(productId, quantity);
        });
    });

    // Remove from cart (cart page)
    document.querySelectorAll('.remove-from-cart').forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            const productId = this.dataset.productId;
            if (confirm('Bạn có chắc muốn xóa sản phẩm này?')) {
                removeFromCart(productId);
            }
        });
    });

    // =========================
    // PRODUCT LIST: GRID/LIST TOGGLE
    // =========================
    const btnGrid = document.getElementById('btnViewGrid');
    const btnList = document.getElementById('btnViewList');
    const gridWrap = document.getElementById('productsGrid');
    const listWrap = document.getElementById('productsList');

    if (btnGrid && btnList && gridWrap && listWrap) {
        const urlParams = new URLSearchParams(window.location.search);
        const viewFromUrl = urlParams.get('view');
        const viewFromStorage = localStorage.getItem('productView');
        const initialView = (viewFromUrl || viewFromStorage || 'grid');

        setProductView(initialView, false);

        btnGrid.addEventListener('click', function () {
            setProductView('grid', true);
        });

        btnList.addEventListener('click', function () {
            setProductView('list', true);
        });
    }
});

// =========================
// Helpers
// =========================
function getBaseUrl() {
    return document.querySelector('meta[name="base-url"]')?.content || '';
}

function safeJsonResponse(response) {
    if (!response.ok) {
        throw new Error(`HTTP Error: ${response.status}`);
    }
    const contentType = response.headers.get('content-type');
    if (contentType && contentType.includes('application/json')) {
        return response.json();
    } else {
        throw new Error('Invalid response format: expected JSON but got ' + (contentType || 'unknown'));
    }
}

function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.content || '';
}

function setCartTotalDisplay(total) {
    const strongEl = document.querySelector('.total-amount strong');
    const cellEl = document.querySelector('.total-amount');
    const text = formatPrice(total) + ' VNĐ';

    if (strongEl) strongEl.textContent = text;
    else if (cellEl) cellEl.textContent = text;
}

function updateCartBadge(count) {
    const cartBadge = document.querySelector('.cart-count-badge');
    if (!cartBadge) return;

    cartBadge.textContent = count;
    cartBadge.style.display = count > 0 ? 'inline' : 'none';
}

function showToast(message, type = 'success') {
    const toastEl = document.getElementById('cartToast');
    const toastMessage = document.getElementById('toastMessage');

    if (toastEl && toastMessage && window.bootstrap?.Toast) {
        toastMessage.textContent = message;

        toastEl.classList.remove('text-bg-success', 'text-bg-danger', 'text-bg-warning');
        if (type === 'success') toastEl.classList.add('text-bg-success');
        else if (type === 'error') toastEl.classList.add('text-bg-danger');
        else toastEl.classList.add('text-bg-warning');

        const toast = new bootstrap.Toast(toastEl, { delay: 10 });
        toast.show();
    } else {
        alert(message);
    }
}

function formatPrice(price) {
    const num = Number(price) || 0;
    return new Intl.NumberFormat('vi-VN').format(num);
}

function setProductView(view, updateUrl = true) {
    const btnGrid = document.getElementById('btnViewGrid');
    const btnList = document.getElementById('btnViewList');
    const gridWrap = document.getElementById('productsGrid');
    const listWrap = document.getElementById('productsList');

    if (!btnGrid || !btnList || !gridWrap || !listWrap) return;

    const normalized = (view === 'list') ? 'list' : 'grid';

    gridWrap.classList.toggle('d-none', normalized === 'list');
    listWrap.classList.toggle('d-none', normalized === 'grid');

    btnGrid.classList.toggle('active', normalized === 'grid');
    btnList.classList.toggle('active', normalized === 'list');

    localStorage.setItem('productView', normalized);

    if (updateUrl) {
        // Quan trọng: đổi view xong *reload* để server render lại các link lọc/phân trang
        // có kèm ?view=... (nếu chỉ replaceState thì các link đã render sẵn sẽ không có view).
        const url = new URL(window.location.href);
        url.searchParams.set('view', normalized);
        url.searchParams.delete('page'); // đổi view thì quay về trang 1
        window.location.href = url.toString();
    }
}

// =========================
// Cart APIs
// =========================
function addToCart(productId, quantity, redirectUrl = null) {
    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', quantity);

    const baseUrl = getBaseUrl();

    const csrf = getCsrfToken();

    if (csrf) formData.append('_csrf', csrf);

    const headers = { 'X-Requested-With': 'XMLHttpRequest' };
    if (csrf) headers['X-CSRF-Token'] = csrf;

    fetch(baseUrl + '/cart/add', { method: 'POST', body: formData, headers })
        .then(safeJsonResponse)
        .then(data => {
            if (data.success) {
                if (redirectUrl) {
                    window.location.href = redirectUrl;
                    return;
                }

                showToast(data.message || 'Thêm vào giỏ hàng thành công!', 'success');

                if (data.cartCount !== undefined) updateCartBadge(data.cartCount);
            } else {
                showToast(data.message || 'Có lỗi xảy ra', 'error');
            }
        })
        .catch(err => {
            console.error('Error:', err);
            showToast('Có lỗi xảy ra', 'error');
        });
}

function buyNow(productId, quantity, redirectUrl) {
    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', quantity);
    formData.append('buy_now', '1');

    const baseUrl = getBaseUrl();

    const csrf = getCsrfToken();

    if (csrf) formData.append('_csrf', csrf);

    const headers = { 'X-Requested-With': 'XMLHttpRequest' };
    if (csrf) headers['X-CSRF-Token'] = csrf;

    fetch(baseUrl + '/cart/add', { method: 'POST', body: formData, headers })
        .then(safeJsonResponse)
        .then(data => {
            if (data.success) window.location.href = redirectUrl;
            else showToast(data.message || 'Có lỗi xảy ra', 'error');
        })
        .catch(err => {
            console.error('Error:', err);
            showToast('Có lỗi xảy ra', 'error');
        });
}

function updateCart(productId, quantity) {
    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', quantity);

    const baseUrl = getBaseUrl();

    const csrf = getCsrfToken();

    if (csrf) formData.append('_csrf', csrf);

    const headers = { 'X-Requested-With': 'XMLHttpRequest' };
    if (csrf) headers['X-CSRF-Token'] = csrf;

    fetch(baseUrl + '/cart/update', { method: 'POST', body: formData, headers })
        .then(safeJsonResponse)
        .then(data => {
            if (!data.success) {
                showToast(data.message || 'Có lỗi xảy ra', 'error');
                return;
            }

            // Update subtotal on UI (cart page)
            const row = document.querySelector(`tr[data-product-id="${productId}"]`);
            if (row) {
                const priceText = row.querySelector('td:nth-child(3)')?.textContent || '0';
                const unitPrice = Number(priceText.replace(/[^\d]/g, '')) || 0;
                const qty = Number(quantity) || 0;
                const subtotal = unitPrice * qty;

                const subtotalEl = row.querySelector('.subtotal');
                if (subtotalEl) subtotalEl.textContent = formatPrice(subtotal) + ' VNĐ';
            }

            // Update total & badge
            if (data.cartTotal !== undefined) setCartTotalDisplay(data.cartTotal);
            if (data.cartCount !== undefined) updateCartBadge(data.cartCount);
        })
        .catch(err => {
            console.error('Error:', err);
            showToast('Có lỗi xảy ra', 'error');
        });
}

function removeFromCart(productId) {
    const formData = new FormData();
    formData.append('product_id', productId);

    const baseUrl = getBaseUrl();

    const csrf = getCsrfToken();

    if (csrf) formData.append('_csrf', csrf);

    const headers = { 'X-Requested-With': 'XMLHttpRequest' };
    if (csrf) headers['X-CSRF-Token'] = csrf;

    fetch(baseUrl + '/cart/remove', { method: 'POST', body: formData, headers })
        .then(safeJsonResponse)
        .then(data => {
            if (!data.success) {
                showToast(data.message || 'Có lỗi xảy ra', 'error');
                return;
            }

            // Remove row
            const row = document.querySelector(`tr[data-product-id="${productId}"]`);
            if (row) row.remove();

            // Update total & badge
            if (data.cartTotal !== undefined) setCartTotalDisplay(data.cartTotal);
            if (data.cartCount !== undefined) updateCartBadge(data.cartCount);

            showToast(data.message || 'Đã xóa khỏi giỏ hàng', 'success');

            // Reload if cart is empty (to show empty state)
            if (data.cartCount === 0) location.reload();
        })
        .catch(err => {
            console.error('Error:', err);
            showToast('Có lỗi xảy ra', 'error');
        });
}

// ========================
// SCROLL TO TOP BUTTON
// ========================

document.addEventListener('DOMContentLoaded', function () {
    const scrollToTopBtn = document.getElementById('scrollToTop');

    if (!scrollToTopBtn) return;

    // Show/hide button based on scroll position
    window.addEventListener('scroll', function () {
        if (window.pageYOffset > 300) {
            scrollToTopBtn.classList.add('show');
        } else {
            scrollToTopBtn.classList.remove('show');
        }
    });

    // Scroll to top when button is clicked
    scrollToTopBtn.addEventListener('click', function (e) {
        e.preventDefault();
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
});
