<?php
$pageTitle = 'Quản lý Đơn hàng';
require_once __DIR__ . '/partials/header.php';
?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Danh sách Đơn hàng</h3>
            </div>
            <div class="card-body">
                <div class="mb-3 row">
                    <div class="col-md-6">
                        <input type="text" id="search-input" class="form-control" placeholder="Tìm kiếm đơn hàng..." onkeyup="handleSearch()">
                    </div>
                    <div class="col-md-6">
                        <select id="status-filter" class="form-select" onchange="handleSearch()">
                            <option value="">Tất cả trạng thái</option>
                            <option value="pending">Chờ xử lý</option>
                            <option value="paid">Đã thanh toán</option>
                            <option value="shipped">Đã giao hàng</option>
                            <option value="completed">Hoàn thành</option>
                            <option value="cancelled">Đã hủy</option>
                        </select>
                    </div>
                </div>
                <div id="orders-table-container">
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

<!-- Order Detail Modal -->
<div class="modal modal-blur fade" id="order-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Chi tiết đơn hàng</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="order-detail-content">
                <div class="text-center py-4">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const apiUrl = '<?php echo (defined($_ENV['VITE_API_URL']) ? $_ENV['VITE_API_URL'] : ''); ?>';
let currentPage = 1;
let searchQuery = '';
let statusFilter = '';

async function loadOrders(page = 1) {
    currentPage = page;
    const params = new URLSearchParams({
        page: page.toString(),
        limit: '20'
    });
    if (searchQuery) {
        params.append('search', searchQuery);
    }
    if (statusFilter) {
        params.append('status', statusFilter);
    }

    try {
        const response = await fetch(`${apiUrl}/api/orders/admin?${params}`, {
            credentials: 'include'
        });
        const data = await response.json();
        
        if (data.status === 'success' && data.data) {
            renderOrdersTable(data.data);
        } else {
            document.getElementById('orders-table-container').innerHTML = '<div class="alert alert-danger">Lỗi khi tải dữ liệu</div>';
        }
    } catch (error) {
        console.error('Error loading orders:', error);
        document.getElementById('orders-table-container').innerHTML = '<div class="alert alert-danger">Lỗi khi tải dữ liệu</div>';
    }
}

function renderOrdersTable(data) {
    const { orders, total, page, total_pages } = data;
    
    let html = '<div class="table-responsive"><table class="table table-vcenter card-table">';
    html += '<thead><tr><th>Mã đơn hàng</th><th>Khách hàng</th><th>Tổng tiền</th><th>Số lượng</th><th>Trạng thái</th><th>Ngày tạo</th><th>Thao tác</th></tr></thead>';
    html += '<tbody>';
    
    if (orders.length === 0) {
        html += '<tr><td colspan="7" class="text-center">Không có đơn hàng nào</td></tr>';
    } else {
        orders.forEach(order => {
            const statusClass = {
                'pending': 'warning',
                'paid': 'info',
                'shipped': 'primary',
                'completed': 'success',
                'cancelled': 'danger'
            }[order.status] || 'secondary';
            
            html += `<tr>
                <td><strong>${escapeHtml(order.order_code)}</strong></td>
                <td>${escapeHtml(order.customer_name || '-')}<br><small class="text-muted">${escapeHtml(order.customer_email || '')}</small></td>
                <td>${formatPrice(order.total_amount)}</td>
                <td>${order.total_quantity}</td>
                <td><span class="badge bg-${statusClass}">${getStatusText(order.status)}</span></td>
                <td>${formatDate(order.created_at)}</td>
                <td>
                    <button class="btn btn-sm btn-primary" onclick="viewOrder('${order.order_code}')">Xem</button>
                    <select class="form-select form-select-sm d-inline-block w-auto" onchange="updateStatus('${order.order_code}', this.value)">
                        <option value="pending" ${order.status === 'pending' ? 'selected' : ''}>Chờ xử lý</option>
                        <option value="paid" ${order.status === 'paid' ? 'selected' : ''}>Đã thanh toán</option>
                        <option value="shipped" ${order.status === 'shipped' ? 'selected' : ''}>Đã giao hàng</option>
                        <option value="completed" ${order.status === 'completed' ? 'selected' : ''}>Hoàn thành</option>
                        <option value="cancelled" ${order.status === 'cancelled' ? 'selected' : ''}>Đã hủy</option>
                    </select>
                </td>
            </tr>`;
        });
    }
    
    html += '</tbody></table></div>';
    
    // Pagination
    if (total_pages > 1) {
        html += '<div class="d-flex justify-content-center mt-3"><nav><ul class="pagination">';
        for (let i = 1; i <= total_pages; i++) {
            if (i === 1 || i === total_pages || (i >= page - 2 && i <= page + 2)) {
                html += `<li class="page-item ${i === page ? 'active' : ''}"><a class="page-link" href="#" onclick="loadOrders(${i}); return false;">${i}</a></li>`;
            } else if (i === page - 3 || i === page + 3) {
                html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
        }
        html += '</ul></nav></div>';
    }
    
    document.getElementById('orders-table-container').innerHTML = html;
}

async function viewOrder(orderCode) {
    try {
        const response = await fetch(`${apiUrl}/api/orders/${orderCode}`, {
            credentials: 'include'
        });
        const data = await response.json();
        
        if (data.status === 'success' && data.data) {
            const order = data.data;
            let html = `
                <div class="mb-3">
                    <strong>Mã đơn hàng:</strong> ${escapeHtml(order.order_code)}<br>
                    <strong>Khách hàng:</strong> ${escapeHtml(order.customer_name || '-')}<br>
                    <strong>Email:</strong> ${escapeHtml(order.customer_email || '-')}<br>
                    <strong>Trạng thái:</strong> <span class="badge bg-${getStatusClass(order.status)}">${getStatusText(order.status)}</span><br>
                    <strong>Ngày tạo:</strong> ${formatDate(order.created_at)}
                </div>
                <hr>
                <h6>Sản phẩm:</h6>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Hình ảnh</th>
                                <th>Tên sản phẩm</th>
                                <th>Giá</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            
            if (order.products && order.products.length > 0) {
                order.products.forEach(product => {
                    html += `<tr>
                        <td><img src="${product.product_image || '/placeholder.png'}" alt="${product.name}" style="width: 50px; height: 50px; object-fit: cover;" onerror="this.src='/placeholder.png'"></td>
                        <td>${escapeHtml(product.name)}</td>
                        <td>${formatPrice(product.price)}</td>
                    </tr>`;
                });
            } else {
                html += '<tr><td colspan="3" class="text-center">Không có sản phẩm</td></tr>';
            }
            
            html += `
                        </tbody>
                    </table>
                </div>
                <hr>
                <div class="text-end">
                    <strong>Tổng tiền: ${formatPrice(order.total_amount)}</strong>
                </div>
            `;
            
            document.getElementById('order-detail-content').innerHTML = html;
            new bootstrap.Modal(document.getElementById('order-modal')).show();
        }
    } catch (error) {
        console.error('Error loading order:', error);
        alert('Lỗi khi tải thông tin đơn hàng');
    }
}

async function updateStatus(orderCode, status) {
    try {
        const response = await fetch(`${apiUrl}/api/orders/${orderCode}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
            },
            credentials: 'include',
            body: JSON.stringify({ status })
        });
        
        const data = await response.json();
        
        if (data.status === 'success') {
            loadOrders(currentPage);
            alert('Cập nhật trạng thái thành công!');
        } else {
            alert('Lỗi: ' + (data.message || 'Không thể cập nhật'));
        }
    } catch (error) {
        console.error('Error updating status:', error);
        alert('Lỗi khi cập nhật trạng thái');
    }
}

function handleSearch() {
    searchQuery = document.getElementById('search-input').value.trim();
    statusFilter = document.getElementById('status-filter').value;
    loadOrders(1);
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

function getStatusText(status) {
    const statusMap = {
        'pending': 'Chờ xử lý',
        'paid': 'Đã thanh toán',
        'shipped': 'Đã giao hàng',
        'completed': 'Hoàn thành',
        'cancelled': 'Đã hủy'
    };
    return statusMap[status] || status;
}

function getStatusClass(status) {
    const statusClassMap = {
        'pending': 'warning',
        'paid': 'info',
        'shipped': 'primary',
        'completed': 'success',
        'cancelled': 'danger'
    };
    return statusClassMap[status] || 'secondary';
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Initialize
loadOrders();
</script>

<?php require_once __DIR__ . '/partials/footer.php'; ?>

