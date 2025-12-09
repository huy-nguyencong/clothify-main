import { useState, useEffect } from 'react';
import { useNavigate, Link } from 'react-router-dom';

export default function Cart() {
    const navigate = useNavigate();
    const [cartItems, setCartItems] = useState([]);
    const [loading, setLoading] = useState(true);
    const [isLoggedIn, setIsLoggedIn] = useState(false);

    useEffect(() => {
        checkAuth();
        if (isLoggedIn) {
            fetchCart();
        }
    }, [isLoggedIn]);

    const checkAuth = async () => {
        try {
            const response = await fetch(`${import.meta.env.VITE_API_URL}/api/auth/check`, {
                credentials: 'include'
            });
            const data = await response.json();
            const loggedIn = data.status === 'success' && data.data;
            setIsLoggedIn(loggedIn);
            if (!loggedIn) {
                navigate('/login');
            }
        } catch (error) {
            navigate('/login');
        }
    };

    const fetchCart = async () => {
        setLoading(true);
        try {
            const response = await fetch(`${import.meta.env.VITE_API_URL}/api/carts`, {
                credentials: 'include'
            });
            const data = await response.json();
            if (data.status === 'success') {
                setCartItems(data.data || []);
            }
        } catch (error) {
            console.error('Error fetching cart:', error);
        } finally {
            setLoading(false);
        }
    };

    const updateQuantity = async (cartId, newQuantity) => {
        if (newQuantity < 1) return;

        try {
            const response = await fetch(`${import.meta.env.VITE_API_URL}/api/carts/${cartId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                },
                credentials: 'include',
                body: JSON.stringify({ quantity: newQuantity })
            });

            const data = await response.json();
            if (data.status === 'success') {
                fetchCart();
            } else {
                alert('Lỗi: ' + (data.message || 'Không thể cập nhật'));
            }
        } catch (error) {
            console.error('Error updating cart:', error);
            alert('Lỗi khi cập nhật giỏ hàng');
        }
    };

    const removeItem = async (cartId) => {
        if (!confirm('Bạn có chắc muốn xóa sản phẩm này khỏi giỏ hàng?')) {
            return;
        }

        try {
            const response = await fetch(`${import.meta.env.VITE_API_URL}/api/carts/${cartId}`, {
                method: 'DELETE',
                credentials: 'include'
            });

            const data = await response.json();
            if (data.status === 'success') {
                fetchCart();
            } else {
                alert('Lỗi: ' + (data.message || 'Không thể xóa'));
            }
        } catch (error) {
            console.error('Error removing item:', error);
            alert('Lỗi khi xóa sản phẩm');
        }
    };

    const handleCheckout = async () => {
        if (cartItems.length === 0) {
            alert('Giỏ hàng trống');
            return;
        }

        try {
            const response = await fetch(`${import.meta.env.VITE_API_URL}/api/orders`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                credentials: 'include',
                body: JSON.stringify({})
            });

            const data = await response.json();
            if (data.status === 'success') {
                alert('Đặt hàng thành công! Mã đơn hàng: ' + data.data.order_code);
                navigate('/orders');
            } else {
                alert('Lỗi: ' + (data.message || 'Không thể đặt hàng'));
            }
        } catch (error) {
            console.error('Error creating order:', error);
            alert('Lỗi khi đặt hàng');
        }
    };

    const formatPrice = (price) => {
        return new Intl.NumberFormat('vi-VN', {
            style: 'currency',
            currency: 'VND'
        }).format(price);
    };

    const totalAmount = cartItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);

    if (loading) {
        return (
            <div className="min-h-screen bg-gray-50 dark:bg-gray-900 flex justify-center items-center">
                <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
            </div>
        );
    }

    return (
        <div className="min-h-screen bg-gray-50 dark:bg-gray-900">
            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <h1 className="text-3xl font-bold text-gray-900 dark:text-white mb-8">
                    Giỏ Hàng
                </h1>

                {cartItems.length === 0 ? (
                    <div className="bg-white dark:bg-gray-800 rounded-lg p-12 text-center">
                        <svg
                            className="mx-auto h-24 w-24 text-gray-400 mb-4"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                strokeLinecap="round"
                                strokeLinejoin="round"
                                strokeWidth={2}
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"
                            />
                        </svg>
                        <p className="text-gray-500 dark:text-gray-400 text-lg mb-4">
                            Giỏ hàng của bạn đang trống
                        </p>
                        <Link
                            to="/products"
                            className="inline-block px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition-colors"
                        >
                            Tiếp tục mua sắm
                        </Link>
                    </div>
                ) : (
                    <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        {/* Cart Items */}
                        <div className="lg:col-span-2 space-y-4">
                            {cartItems.map((item) => (
                                <div
                                    key={item.id}
                                    className="bg-white dark:bg-gray-800 rounded-lg p-6 flex flex-col sm:flex-row gap-4"
                                >
                                    <Link
                                        to={`/products/${item.product_id}`}
                                        className="flex-shrink-0 w-full sm:w-32 h-32 bg-gray-100 dark:bg-gray-700 rounded-lg overflow-hidden"
                                    >
                                        {item.product_image ? (
                                            <img
                                                src={item.product_image}
                                                alt={item.product_name}
                                                className="w-full h-full object-cover"
                                            />
                                        ) : (
                                            <div className="w-full h-full flex items-center justify-center text-gray-400">
                                                <svg className="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                        )}
                                    </Link>

                                    <div className="flex-1">
                                        <Link
                                            to={`/products/${item.product_id}`}
                                            className="text-lg font-semibold text-gray-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 mb-2"
                                        >
                                            {item.product_name}
                                        </Link>
                                        <p className="text-xl font-bold text-blue-600 dark:text-blue-400 mb-4">
                                            {formatPrice(item.price)}
                                        </p>

                                        <div className="flex items-center gap-4">
                                            <div className="flex items-center gap-2">
                                                <button
                                                    onClick={() => updateQuantity(item.id, item.quantity - 1)}
                                                    className="px-3 py-1 border border-gray-300 dark:border-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 dark:text-white"
                                                >
                                                    -
                                                </button>
                                                <span className="px-4 py-1 border border-gray-300 dark:border-gray-700 rounded-lg dark:text-white">
                                                    {item.quantity}
                                                </span>
                                                <button
                                                    onClick={() => updateQuantity(item.id, item.quantity + 1)}
                                                    className="px-3 py-1 border border-gray-300 dark:border-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 dark:text-white"
                                                >
                                                    +
                                                </button>
                                            </div>

                                            <button
                                                onClick={() => removeItem(item.id)}
                                                className="text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-500 ml-auto"
                                            >
                                                Xóa
                                            </button>
                                        </div>

                                        <p className="text-lg font-semibold text-gray-900 dark:text-white mt-4">
                                            Tổng: {formatPrice(item.price * item.quantity)}
                                        </p>
                                    </div>
                                </div>
                            ))}
                        </div>

                        {/* Order Summary */}
                        <div className="lg:col-span-1">
                            <div className="bg-white dark:bg-gray-800 rounded-lg p-6 sticky top-8">
                                <h2 className="text-xl font-bold text-gray-900 dark:text-white mb-4">
                                    Tóm tắt đơn hàng
                                </h2>

                                <div className="space-y-2 mb-4">
                                    <div className="flex justify-between text-gray-600 dark:text-gray-400">
                                        <span>Tạm tính:</span>
                                        <span>{formatPrice(totalAmount)}</span>
                                    </div>
                                    <div className="flex justify-between text-gray-600 dark:text-gray-400">
                                        <span>Phí vận chuyển:</span>
                                        <span>Miễn phí</span>
                                    </div>
                                    <div className="border-t border-gray-300 dark:border-gray-700 pt-2 mt-2">
                                        <div className="flex justify-between text-lg font-bold text-gray-900 dark:text-white">
                                            <span>Tổng cộng:</span>
                                            <span>{formatPrice(totalAmount)}</span>
                                        </div>
                                    </div>
                                </div>

                                <button
                                    onClick={handleCheckout}
                                    className="w-full px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition-colors mb-4"
                                >
                                    Đặt hàng
                                </button>

                                <Link
                                    to="/products"
                                    className="block text-center text-blue-600 dark:text-blue-400 hover:underline"
                                >
                                    Tiếp tục mua sắm
                                </Link>
                            </div>
                        </div>
                    </div>
                )}
            </div>
        </div>
    );
}

