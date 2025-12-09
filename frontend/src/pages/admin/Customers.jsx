export default function AdminCustomers() {
    return (
        <div className="p-8">
            <div className="mb-8">
                <h1 className="text-3xl font-bold text-gray-900 mb-2">Customer Management</h1>
                <p className="text-gray-600">Manage and track all customers</p>
            </div>

            <div className="bg-white rounded-lg shadow-sm p-12">
                <div className="text-center">
                    <div className="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-blue-100 mb-4">
                        <svg
                            className="h-8 w-8 text-blue-600"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                strokeLinecap="round"
                                strokeLinejoin="round"
                                strokeWidth={2}
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                            />
                        </svg>
                    </div>
                    <h3 className="text-xl font-semibold text-gray-900 mb-2">Đang phát triển</h3>
                    <p className="text-gray-600">
                        Trang Customers đang được phát triển. Vui lòng quay lại sau.
                    </p>
                </div>
            </div>
        </div>
    );
}

