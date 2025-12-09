<?php
$pageTitle = 'Quản lý Giỏ hàng';
require_once __DIR__ . '/partials/header.php';
?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Danh sách Giỏ hàng</h3>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <input type="text" id="search-input" class="form-control" placeholder="Tìm kiếm giỏ hàng..." onkeyup="handleSearch()">
                </div>
                <div id="carts-table-container">
                    <div class="text-center py-4">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const apiUrl = '<?php echo (defined('API_URL') ? API_URL : ($_ENV['API_URL'] ?? 'http://localhost')); ?>';
let currentPage = 1;
let searchQuery = '';

async function loadCarts(page = 1) {
    currentPage = page;
    const params = new URLSearchParams({
        page: page.toString(),
        limit: '20'
    });
    if (searchQuery) {
        params.append('search', searchQuery);
    }

    try {
        const response = await fetch(`${apiUrl}/api/carts/admin?${params}`, {
            credentials: 'include'
        });
        const data = await response.json();
        
        if (data.status === 'success' && data.data) {
            renderCartsTable(data.data);
        } else {
            document.getElementById('carts-table-container').innerHTML = '<div class="alert alert-danger">Lỗi khi tải dữ liệu</div>';
        }
    } catch (error) {
        console.error('Error loading carts:', error);
        document.getElementById('carts-table-container').innerHTML = '<div class="alert alert-danger">Lỗi khi tải dữ liệu</div>';
    }
}

function renderCartsTable(data) {
    const { carts, total, page, total_pages } = data;
    
    let html = '<div class="table-responsive"><table class="table table-vcenter card-table">';
    html += '<thead><tr><th>Khách hàng</th><th>Sản phẩm</th><th>Số lượng</th><th>Giá</th><th>Tổng tiền</th><th>Ngày tạo</th></tr></thead>';
    html += '<tbody>';
    
    if (carts.length === 0) {
        html += '<tr><td colspan="6" class="text-center">Không có giỏ hàng nào</td></tr>';
    } else {
        carts.forEach(cart => {
            html += `<tr>
                <td>
                    <strong>${escapeHtml(cart.customer_name || '-')}</strong><br>
                    <small class="text-muted">${escapeHtml(cart.customer_email || '')}</small>
                </td>
                <td>
                    <div class="d-flex align-items-center">
                        ${cart.product_image ? `<img src="${cart.product_image}" alt="${cart.product_name}" style="width: 40px; height: 40px; object-fit: cover; margin-right: 10px;" onerror="this.src='/placeholder.png'">` : ''}
                        <span>${escapeHtml(cart.product_name || '-')}</span>
                    </div>
                </td>
                <td>${cart.quantity}</td>
                <td>${formatPrice(cart.price)}</td>
                <td><strong>${formatPrice(cart.price * cart.quantity)}</strong></td>
                <td>${formatDate(cart.created_at)}</td>
            </tr>`;
        });
    }
    
    html += '</tbody></table></div>';
    
    // Pagination
    if (total_pages > 1) {
        html += '<div class="d-flex justify-content-center mt-3"><nav><ul class="pagination">';
        for (let i = 1; i <= total_pages; i++) {
            if (i === 1 || i === total_pages || (i >= page - 2 && i <= page + 2)) {
                html += `<li class="page-item ${i === page ? 'active' : ''}"><a class="page-link" href="#" onclick="loadCarts(${i}); return false;">${i}</a></li>`;
            } else if (i === page - 3 || i === page + 3) {
                html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
        }
        html += '</ul></nav></div>';
    }
    
    document.getElementById('carts-table-container').innerHTML = html;
}

function handleSearch() {
    searchQuery = document.getElementById('search-input').value.trim();
    loadCarts(1);
}

function formatPrice(price) {
    return new Intl.NumberFormat('vi-VN', {
        style: 'currency',
        currency: 'VND'
    }).format(price);
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('vi-VN') + ' ' + date.toLocaleTimeString('vi-VN');
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Initialize
loadCarts();
</script>

<?php require_once __DIR__ . '/partials/footer.php'; ?>

