<?php
$pageTitle = 'Dashboard';
require_once __DIR__ . '/partials/header.php';
?>

<div class="row row-cards">
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">Tổng sản phẩm</div>
                </div>
                <div class="h1 mb-3" id="total-products">-</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">Tổng đơn hàng</div>
                </div>
                <div class="h1 mb-3" id="total-orders">-</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">Đơn hàng chờ xử lý</div>
                </div>
                <div class="h1 mb-3" id="pending-orders">-</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">Tổng giỏ hàng</div>
                </div>
                <div class="h1 mb-3" id="total-carts">-</div>
            </div>
        </div>
    </div>
</div>

<script>
const apiUrl = '<?php echo constant('API_URL') ?? 'http://localhost:8000'; ?>';

async function loadStats() {
    try {
        // Load products count
        const productsRes = await fetch(`${apiUrl}/api/products?limit=1`);
        const productsData = await productsRes.json();
        if (productsData.status === 'success') {
            document.getElementById('total-products').textContent = productsData.data.total || 0;
        }

        // Load orders count
        const ordersRes = await fetch(`${apiUrl}/api/orders/admin?limit=1`);
        const ordersData = await ordersRes.json();
        if (ordersData.status === 'success') {
            document.getElementById('total-orders').textContent = ordersData.data.total || 0;
            
            // Count pending orders
            const pendingRes = await fetch(`${apiUrl}/api/orders/admin?status=pending&limit=1`);
            const pendingData = await pendingRes.json();
            if (pendingData.status === 'success') {
                document.getElementById('pending-orders').textContent = pendingData.data.total || 0;
            }
        }

        // Load carts count
        const cartsRes = await fetch(`${apiUrl}/api/carts/admin?limit=1`);
        const cartsData = await cartsRes.json();
        if (cartsData.status === 'success') {
            document.getElementById('total-carts').textContent = cartsData.data.total || 0;
        }
    } catch (error) {
        console.error('Error loading stats:', error);
    }
}

loadStats();
</script>

<?php require_once __DIR__ . '/partials/footer.php'; ?>

