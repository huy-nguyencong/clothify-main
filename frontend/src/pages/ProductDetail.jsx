import { useState, useEffect } from 'react';
import { useParams, useNavigate, Link } from 'react-router-dom';

export default function ProductDetail() {
    const { slug } = useParams();
    const navigate = useNavigate();
    const [product, setProduct] = useState(null);
    const [loading, setLoading] = useState(true);
    const [selectedSize, setSelectedSize] = useState('');
    const [selectedColor, setSelectedColor] = useState('');
    const [quantity, setQuantity] = useState(1);
    const [mainImage, setMainImage] = useState('');
    const [isLoggedIn, setIsLoggedIn] = useState(false);

    useEffect(() => {
        checkAuth();
        fetchProduct();
    }, [slug]);

    const checkAuth = async () => {
        try {
            const response = await fetch(`${import.meta.env.VITE_API_URL}/api/auth/check`);
            const data = await response.json();
            setIsLoggedIn(data.status === 'success' && data.data);
        } catch (error) {
            setIsLoggedIn(false);
        }
    };

    const fetchProduct = async () => {
        setLoading(true);
        try {
            const response = await fetch(`${import.meta.env.VITE_API_URL}/api/products/slug/${slug}`);
            const data = await response.json();
            if (data.status === 'success' && data.data) {
                setProduct(data.data);
                if (data.data.images && data.data.images.length > 0) {
                    setMainImage(data.data.images[0]);
                }
                if (data.data.sizes && data.data.sizes.length > 0) {
                    setSelectedSize(data.data.sizes[0]);
                }
                if (data.data.colors && data.data.colors.length > 0) {
                    setSelectedColor(data.data.colors[0]);
                }
            } else {
                navigate('/products');
            }
        } catch (error) {
            console.error('Error fetching product:', error);
            navigate('/products');
        } finally {
            setLoading(false);
        }
    };

    const handleAddToCart = async () => {
        if (!isLoggedIn) {
            navigate('/login');
            return;
        }

        try {
            const response = await fetch(`${import.meta.env.VITE_API_URL}/api/carts`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                credentials: 'include',
                body: JSON.stringify({
                    product_id: product.id,
                    quantity: quantity,
                    price: product.price
                })
            });

            const data = await response.json();
            if (data.status === 'success') {
                alert('Đã thêm vào giỏ hàng!');
            } else {
                alert('Lỗi: ' + (data.message || 'Không thể thêm vào giỏ hàng'));
            }
        } catch (error) {
            console.error('Error adding to cart:', error);
            alert('Lỗi khi thêm vào giỏ hàng');
        }
    };

    const formatPrice = (price) => {
        return new Intl.NumberFormat('vi-VN', {
            style: 'currency',
            currency: 'VND'
        }).format(price);
    };

    if (loading) {
        return (
            <div className="min-h-screen bg-gray-50 dark:bg-gray-900 flex justify-center items-center">
                <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
            </div>
        );
    }

    if (!product) {
        return (
            <div className="min-h-screen bg-gray-50 dark:bg-gray-900 flex justify-center items-center">
                <div className="text-center">
                    <p className="text-gray-500 dark:text-gray-400 text-lg mb-4">
                        Không tìm thấy sản phẩm
                    </p>
                    <Link
                        to="/products"
                        className="text-blue-600 dark:text-blue-400 hover:underline"
                    >
                        Quay lại danh sách sản phẩm
                    </Link>
                </div>
            </div>
        );
    }

    return (
        <div className="min-h-screen bg-gray-50 dark:bg-gray-900">
            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                {/* Breadcrumb */}
                <nav className="mb-6 text-sm">
                    <Link to="/" className="text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400">
                        Trang chủ
                    </Link>
                    <span className="mx-2 text-gray-400">/</span>
                    <Link to="/products" className="text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400">
                        Sản phẩm
                    </Link>
                    <span className="mx-2 text-gray-400">/</span>
                    <span className="text-gray-900 dark:text-white">{product.name}</span>
                </nav>

                <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    {/* Product Images */}
                    <div>
                        <div className="aspect-square bg-white dark:bg-gray-800 rounded-lg overflow-hidden mb-4">
                            {mainImage ? (
                                <img
                                    src={mainImage}
                                    alt={product.name}
                                    className="w-full h-full object-cover"
                                />
                            ) : (
                                <div className="w-full h-full flex items-center justify-center text-gray-400">
                                    <svg className="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            )}
                        </div>
                        {product.images && product.images.length > 1 && (
                            <div className="grid grid-cols-4 gap-2">
                                {product.images.map((image, index) => (
                                    <button
                                        key={index}
                                        onClick={() => setMainImage(image)}
                                        className={`aspect-square rounded-lg overflow-hidden border-2 ${
                                            mainImage === image
                                                ? 'border-blue-600'
                                                : 'border-gray-300 dark:border-gray-700'
                                        }`}
                                    >
                                        <img
                                            src={image}
                                            alt={`${product.name} ${index + 1}`}
                                            className="w-full h-full object-cover"
                                        />
                                    </button>
                                ))}
                            </div>
                        )}
                    </div>

                    {/* Product Info */}
                    <div className="bg-white dark:bg-gray-800 rounded-lg p-6">
                        <h1 className="text-3xl font-bold text-gray-900 dark:text-white mb-4">
                            {product.name}
                        </h1>

                        {product.category_name && (
                            <p className="text-gray-500 dark:text-gray-400 mb-4">
                                Danh mục: {product.category_name}
                            </p>
                        )}

                        <div className="mb-6">
                            <p className="text-3xl font-bold text-blue-600 dark:text-blue-400 mb-2">
                                {formatPrice(product.price)}
                            </p>
                            {product.stock > 0 ? (
                                <p className="text-green-600 dark:text-green-400">
                                    Còn hàng ({product.stock} sản phẩm)
                                </p>
                            ) : (
                                <p className="text-red-600 dark:text-red-400">Hết hàng</p>
                            )}
                        </div>

                        {product.description && (
                            <div className="mb-6">
                                <h2 className="text-xl font-semibold text-gray-900 dark:text-white mb-2">
                                    Mô tả
                                </h2>
                                <p className="text-gray-600 dark:text-gray-400 whitespace-pre-line">
                                    {product.description}
                                </p>
                            </div>
                        )}

                        {/* Sizes */}
                        {product.sizes && product.sizes.length > 0 && (
                            <div className="mb-6">
                                <h3 className="text-lg font-semibold text-gray-900 dark:text-white mb-2">
                                    Kích thước
                                </h3>
                                <div className="flex flex-wrap gap-2">
                                    {product.sizes.map((size) => (
                                        <button
                                            key={size}
                                            onClick={() => setSelectedSize(size)}
                                            className={`px-4 py-2 border rounded-lg ${
                                                selectedSize === size
                                                    ? 'bg-blue-600 text-white border-blue-600'
                                                    : 'border-gray-300 dark:border-gray-700 hover:border-blue-600 dark:text-white'
                                            }`}
                                        >
                                            {size}
                                        </button>
                                    ))}
                                </div>
                            </div>
                        )}

                        {/* Colors */}
                        {product.colors && product.colors.length > 0 && (
                            <div className="mb-6">
                                <h3 className="text-lg font-semibold text-gray-900 dark:text-white mb-2">
                                    Màu sắc
                                </h3>
                                <div className="flex flex-wrap gap-2">
                                    {product.colors.map((color) => (
                                        <button
                                            key={color}
                                            onClick={() => setSelectedColor(color)}
                                            className={`px-4 py-2 border rounded-lg ${
                                                selectedColor === color
                                                    ? 'bg-blue-600 text-white border-blue-600'
                                                    : 'border-gray-300 dark:border-gray-700 hover:border-blue-600 dark:text-white'
                                            }`}
                                        >
                                            {color}
                                        </button>
                                    ))}
                                </div>
                            </div>
                        )}

                        {/* Quantity */}
                        <div className="mb-6">
                            <h3 className="text-lg font-semibold text-gray-900 dark:text-white mb-2">
                                Số lượng
                            </h3>
                            <div className="flex items-center gap-4">
                                <button
                                    onClick={() => setQuantity((prev) => Math.max(1, prev - 1))}
                                    className="px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 dark:text-white"
                                >
                                    -
                                </button>
                                <input
                                    type="number"
                                    min="1"
                                    max={product.stock}
                                    value={quantity}
                                    onChange={(e) => {
                                        const val = parseInt(e.target.value) || 1;
                                        setQuantity(Math.max(1, Math.min(product.stock, val)));
                                    }}
                                    className="w-20 px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg text-center dark:bg-gray-700 dark:text-white"
                                />
                                <button
                                    onClick={() => setQuantity((prev) => Math.min(product.stock, prev + 1))}
                                    className="px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 dark:text-white"
                                >
                                    +
                                </button>
                            </div>
                        </div>

                        {/* Add to Cart Button */}
                        <button
                            onClick={handleAddToCart}
                            disabled={product.stock === 0}
                            className="w-full px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
                        >
                            {product.stock === 0 ? 'Hết hàng' : 'Thêm vào giỏ hàng'}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    );
}

