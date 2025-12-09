<?php
$pageTitle = 'Quản lý Sản phẩm';
require_once __DIR__ . '/partials/header.php';
?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Danh sách Sản phẩm</h3>
                <div class="card-actions">
                    <button type="button" class="btn btn-primary" onclick="openAddModal()">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                        Thêm sản phẩm
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <input type="text" id="search-input" class="form-control" placeholder="Tìm kiếm sản phẩm..." onkeyup="handleSearch()">
                </div>
                <div id="products-table-container">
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

<!-- Add/Edit Modal -->
<div class="modal modal-blur fade" id="product-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-title">Thêm sản phẩm</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="product-form" onsubmit="saveProduct(event)">
                <div class="modal-body">
                    <input type="hidden" id="product-id" name="id">
                    <div class="mb-3">
                        <label class="form-label">Tên sản phẩm *</label>
                        <input type="text" class="form-control" id="product-name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mô tả</label>
                        <textarea class="form-control" id="product-description" name="description" rows="4"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Giá *</label>
                            <input type="number" class="form-control" id="product-price" name="price" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Số lượng tồn kho</label>
                            <input type="number" class="form-control" id="product-stock" name="stock" min="0" value="0">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Danh mục</label>
                        <select class="form-select" id="product-category" name="category_id">
                            <option value="">Chọn danh mục</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kích thước (mỗi kích thước một dòng)</label>
                        <textarea class="form-control" id="product-sizes" name="sizes" rows="3" placeholder="S&#10;M&#10;L&#10;XL"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Màu sắc (mỗi màu một dòng)</label>
                        <textarea class="form-control" id="product-colors" name="colors" rows="3" placeholder="Đỏ&#10;Xanh&#10;Vàng"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Hình ảnh (URL, mỗi URL một dòng)</label>
                        <textarea class="form-control" id="product-images" name="images" rows="3" placeholder="/uploads/products/image1.jpg&#10;/uploads/products/image2.jpg"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-auto" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">Lưu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const apiUrl = '<?php echo constant('API_URL') ?? 'http://localhost'; ?>';
let currentPage = 1;
let searchQuery = '';

async function loadProducts(page = 1) {
    currentPage = page;
    const params = new URLSearchParams({
        page: page.toString(),
        limit: '20'
    });
    if (searchQuery) {
        params.append('search', searchQuery);
    }

    try {
        const response = await fetch(`${apiUrl}/api/products?${params}`);
        const data = await response.json();
        
        if (data.status === 'success' && data.data) {
            renderProductsTable(data.data);
        } else {
            document.getElementById('products-table-container').innerHTML = '<div class="alert alert-danger">Lỗi khi tải dữ liệu</div>';
        }
    } catch (error) {
        console.error('Error loading products:', error);
        document.getElementById('products-table-container').innerHTML = '<div class="alert alert-danger">Lỗi khi tải dữ liệu</div>';
    }
}

function renderProductsTable(data) {
    const { products, total, page, total_pages } = data;
    
    let html = '<div class="table-responsive"><table class="table table-vcenter card-table">';
    html += '<thead><tr><th>Hình ảnh</th><th>Tên sản phẩm</th><th>Danh mục</th><th>Giá</th><th>Tồn kho</th><th>Thao tác</th></tr></thead>';
    html += '<tbody>';
    
    if (products.length === 0) {
        html += '<tr><td colspan="6" class="text-center">Không có sản phẩm nào</td></tr>';
    } else {
        products.forEach(product => {
            html += `<tr>
                <td><img src="${product.main_image || '/placeholder.png'}" alt="${product.name}" style="width: 50px; height: 50px; object-fit: cover;" onerror="this.src='/placeholder.png'"></td>
                <td>${escapeHtml(product.name)}</td>
                <td>${escapeHtml(product.category_name || '-')}</td>
                <td>${formatPrice(product.price)}</td>
                <td>${product.stock}</td>
                <td>
                    <button class="btn btn-sm btn-primary" onclick="editProduct(${product.id})">Sửa</button>
                    <button class="btn btn-sm btn-danger" onclick="deleteProduct(${product.id})">Xóa</button>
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
                html += `<li class="page-item ${i === page ? 'active' : ''}"><a class="page-link" href="#" onclick="loadProducts(${i}); return false;">${i}</a></li>`;
            } else if (i === page - 3 || i === page + 3) {
                html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
        }
        html += '</ul></nav></div>';
    }
    
    document.getElementById('products-table-container').innerHTML = html;
}

async function loadCategories() {
    try {
        const response = await fetch(`${apiUrl}/api/categories`);
        const data = await response.json();
        if (data.status === 'success' && data.data) {
            const select = document.getElementById('product-category');
            data.data.forEach(category => {
                const option = document.createElement('option');
                option.value = category.id;
                option.textContent = category.name;
                select.appendChild(option);
            });
        }
    } catch (error) {
        console.error('Error loading categories:', error);
    }
}

function openAddModal() {
    document.getElementById('modal-title').textContent = 'Thêm sản phẩm';
    document.getElementById('product-form').reset();
    document.getElementById('product-id').value = '';
    new bootstrap.Modal(document.getElementById('product-modal')).show();
}

async function editProduct(id) {
    try {
        const response = await fetch(`${apiUrl}/api/products/${id}`);
        const data = await response.json();
        
        if (data.status === 'success' && data.data) {
            const product = data.data;
            document.getElementById('modal-title').textContent = 'Sửa sản phẩm';
            document.getElementById('product-id').value = product.id;
            document.getElementById('product-name').value = product.name || '';
            document.getElementById('product-description').value = product.description || '';
            document.getElementById('product-price').value = product.price || '';
            document.getElementById('product-stock').value = product.stock || 0;
            document.getElementById('product-category').value = product.category_id || '';
            document.getElementById('product-sizes').value = (product.sizes || []).join('\n');
            document.getElementById('product-colors').value = (product.colors || []).join('\n');
            document.getElementById('product-images').value = (product.images || []).join('\n');
            
            new bootstrap.Modal(document.getElementById('product-modal')).show();
        }
    } catch (error) {
        console.error('Error loading product:', error);
        alert('Lỗi khi tải thông tin sản phẩm');
    }
}

async function saveProduct(event) {
    event.preventDefault();
    
    const formData = {
        name: document.getElementById('product-name').value,
        description: document.getElementById('product-description').value,
        price: parseFloat(document.getElementById('product-price').value),
        stock: parseInt(document.getElementById('product-stock').value) || 0,
        category_id: document.getElementById('product-category').value || null,
        sizes: document.getElementById('product-sizes').value.split('\n').filter(s => s.trim()),
        colors: document.getElementById('product-colors').value.split('\n').filter(c => c.trim()),
        images: document.getElementById('product-images').value.split('\n').filter(i => i.trim())
    };
    
    const productId = document.getElementById('product-id').value;
    const url = productId ? `${apiUrl}/api/products/${productId}` : `${apiUrl}/api/products`;
    const method = productId ? 'PUT' : 'POST';
    
    try {
        const response = await fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
            },
            credentials: 'include',
            body: JSON.stringify(formData)
        });
        
        const data = await response.json();
        
        if (data.status === 'success') {
            bootstrap.Modal.getInstance(document.getElementById('product-modal')).hide();
            loadProducts(currentPage);
            alert('Lưu thành công!');
        } else {
            alert('Lỗi: ' + (data.message || 'Không thể lưu'));
        }
    } catch (error) {
        console.error('Error saving product:', error);
        alert('Lỗi khi lưu sản phẩm');
    }
}

async function deleteProduct(id) {
    if (!confirm('Bạn có chắc muốn xóa sản phẩm này?')) {
        return;
    }
    
    try {
        const response = await fetch(`${apiUrl}/api/products/${id}`, {
            method: 'DELETE',
            credentials: 'include'
        });
        
        const data = await response.json();
        
        if (data.status === 'success') {
            loadProducts(currentPage);
            alert('Xóa thành công!');
        } else {
            alert('Lỗi: ' + (data.message || 'Không thể xóa'));
        }
    } catch (error) {
        console.error('Error deleting product:', error);
        alert('Lỗi khi xóa sản phẩm');
    }
}

function handleSearch() {
    const input = document.getElementById('search-input');
    searchQuery = input.value.trim();
    loadProducts(1);
}

function formatPrice(price) {
    return new Intl.NumberFormat('vi-VN', {
        style: 'currency',
        currency: 'VND'
    }).format(price);
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Initialize
loadCategories();
loadProducts();
</script>

<?php require_once __DIR__ . '/partials/footer.php'; ?>

