import { useEffect, useState } from "react";
import { Link } from "react-router-dom";
import axios from "axios";

export default function Navbar() {
    const [settings, setSettings] = useState({
        logo: '',
        name: 'Eshop'
    })

    useEffect(() => {
        axios.get(`${import.meta.env.VITE_API_URL}/api/settings`, {
            withCredentials: true
        })
            .then(res => {
                if (res.data.status === 'success' && res.data.data) {
                    const logoImage = res.data.data.system_images?.find(img => img.type === 'logo');
                    setSettings({
                        logo: logoImage?.image || '',
                        name: res.data.data.name || 'Clothify'
                    })
                }
            })
            .catch(err => console.error('Error fetching settings:', err))
    }, [])

    return (
        <header className="sticky top-0 z-50 bg-white/80 dark:bg-gray-900/80 backdrop-blur-sm border-b border-gray-200 dark:border-gray-800">
            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div className="flex items-center justify-between h-16">
                    {/* Logo & Brand */}
                    <div className="flex items-center gap-4 text-gray-900 dark:text-white">
                        {
                            settings.logo && (
                                <img src={settings.logo} alt="Logo" className="h-6 w-6" />
                            )
                        }
                        {!settings.logo && (
                            <div className="w-6 h-6 text-blue-600">
                                <svg fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                                    <g clipPath="url(#clip0_6_330)">
                                        <path clipRule="evenodd" d="M24 0.757355L47.2426 24L24 47.2426L0.757355 24L24 0.757355ZM21 35.7574V12.2426L9.24264 24L21 35.7574Z" fill="currentColor" fillRule="evenodd"></path>
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_6_330"><rect fill="white" height="48" width="48"></rect></clipPath>
                                    </defs>
                                </svg>
                            </div>
                        )}
                        <h2 className="text-xl font-bold leading-tight tracking-tight">{settings.name}</h2>
                    </div>

                    {/* Desktop Navigation */}
                    <div className="hidden md:flex flex-1 justify-center items-center gap-8">
                        <Link to="/" className="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 text-sm font-medium transition-colors">
                            Home
                        </Link>
                        <Link to="/products" className="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 text-sm font-medium transition-colors">
                            Products
                        </Link>
                        <Link to="/about" className="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 text-sm font-medium transition-colors">
                            About
                        </Link>
                        <Link to="/news" className="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 text-sm font-medium transition-colors">
                            News
                        </Link>
                        <Link to="/contact" className="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 text-sm font-medium transition-colors">
                            Contact
                        </Link>
                    </div>

                    {/* Auth Buttons & Cart */}
                    <div className="flex items-center gap-2">
                        <Link to="/cart" className="relative p-2 text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                            <svg className="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </Link>
                        <Link to="/login" className="hidden sm:flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-gray-100 dark:bg-gray-800 text-gray-800 dark:text-gray-200 text-sm font-bold hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors">
                            <span className="truncate">Login</span>
                        </Link>
                        <Link to="/register" className="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-blue-600 text-white text-sm font-bold hover:bg-blue-700 transition-colors">
                            <span className="truncate">Register</span>
                        </Link>
                    </div>
                </div>
            </div>
        </header>
    );
}