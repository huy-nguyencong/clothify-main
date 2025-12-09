import axios from 'axios';
import React, { useEffect, useState } from 'react'
import { Link, useNavigate } from 'react-router-dom';

const Register = () => {
    const [formData, setFormData] = useState({
        fullname: '',
        email: '',
        password: '',
        password_confirmation: ''
    })
    const [settings, setSettings] = useState({
        name: 'Clothify',
        images: {
            logo: '',
            login: ''
        },
    })
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState('');
    const [success, setSuccess] = useState('');
    const navigate = useNavigate();

    useEffect(() => {
        axios.get(`${import.meta.env.VITE_API_URL}/api/settings`, {
            withCredentials: true
        })
            .then(res => {
                if (res.data.status === 'success' && res.data.data) {
                    const logoImage = res.data.data.system_images?.find(img => img.type === 'logo');
                    const loginBanner = res.data.data.system_images?.find(img => img.type === 'login_banner');
                    setSettings({
                        name: res.data.data.name,
                        images: {
                            logo: logoImage?.image,
                            login: loginBanner?.image
                        }
                    })
                }
            }).catch(err => console.error('Error fetch settings:', err))
    }, [])

    const handleChange = (e) => {
        const { name, value } = e.target;
        setFormData(prev => ({
            ...prev,
            [name]: value
        }))
    }

    const validateForm = () => {
        if (formData.password !== formData.password_confirmation) {
            setError('Passwords do not match');
            return false;
        }
        if (formData.password.length < 6) {
            setError('Password must be at least 6 characters');
            return false;
        }
        return true;
    }

    const handleSubmit = async (e) => {
        e.preventDefault()
        setError('')
        setSuccess('')

        if (!validateForm()) {
            return;
        }

        setLoading(true)

        try {
            const response = await fetch(`${import.meta.env.VITE_API_URL}/api/register`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                credentials: 'include',
                body: JSON.stringify({
                    fullname: formData.fullname,
                    email: formData.email,
                    password: formData.password,
                    password_confirmation: formData.password_confirmation
                })
            })

            const data = await response.json();
            if (data.status === 'success') {
                setSuccess('Registration successful! Redirecting to login...');
                setTimeout(() => {
                    navigate('/login');
                }, 2000);
            }
            else {
                setError(data.message || 'Registration failed')
            }

        } catch (err) {
            setError("An error occurred. Please try again.");
            console.error('Register error:', err)
        }
        finally {
            setLoading(false)
        }
    }

    return (
        <div className='relative flex h-auto min-h-screen w-full flex-col'>
            <div className='layout-container flex h-full grow flex-col'>
                <header className='absolute top-0 left-0 w-full whitespace-nowrap px-10 py-5 z-20'>
                    <Link to="/" className='flex gap-2 p-2'>
                        {settings.images.logo && <img src={settings.images.logo} alt="Logo" className='h-6 w-6' />}
                        <h2 className='text-xl font-bold leading-tight tracking-tight'>{settings.name}</h2>
                    </Link>
                </header>
                <main className='flex-1 grid grid-cols-1 lg:grid-cols-2 mt-20 lg:mt-0'>
                    <div className='relative flex items-center justify-center py-20 px-10 sm:px-6 lg:px-8 mx-40 my-20 shadow-2xl border border-gray-200 rounded-2xl'>
                        <div className="w-full max-w-md space-y-8">
                            <div className='text-center'>
                                <p className='text-gray-900 dark:text-white text-3xl font-black leading-tight'>Create Account</p>
                                <p className='text-gray-500 dark:text-gray-400 text-base font-normal mt-2'>Join {settings.name} today</p>
                            </div>

                            {
                                error && (
                                    <div className='bg-red-100 dark:bg-red-900/30 border border-red-400 dark:border-red-700 text-red-700 dark:text-red-300 px-4 py-3 rounded-lg text-sm'>
                                        {error}
                                    </div>
                                )
                            }

                            {
                                success && (
                                    <div className='bg-green-100 dark:bg-green-900/30 border border-green-400 dark:border-green-700 text-green-700 dark:text-green-300 px-4 py-3 rounded-lg text-sm'>
                                        {success}
                                    </div>
                                )
                            }

                            <form className='space-y-6' onSubmit={handleSubmit}>
                                <div>
                                    <label className='flex flex-col'>
                                        <p className='text-gray-800 dark:text-gray-200 text-sm font-medium pb-2'>Full Name</p>
                                        <input type="text" name='fullname' value={formData.fullname} onChange={handleChange} placeholder='Enter your full name' className='w-full rounded-lg h-12 px-3 border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all' required />
                                    </label>
                                </div>
                                <div>
                                    <label className='flex flex-col'>
                                        <p className='text-gray-800 dark:text-gray-200 text-sm font-medium pb-2'>Email</p>
                                        <input type="email" name='email' value={formData.email} onChange={handleChange} placeholder='Enter your email' className='w-full rounded-lg h-12 px-3 border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all' required />
                                    </label>
                                </div>
                                <div>
                                    <label className='flex flex-col'>
                                        <p className='text-gray-800 dark:text-gray-200 text-sm font-medium pb-2'>Password</p>
                                        <input type="password" name='password' value={formData.password} onChange={handleChange} placeholder='Enter your password' className='w-full rounded-lg h-12 px-3 border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all' required />
                                    </label>
                                </div>
                                <div>
                                    <label className='flex flex-col'>
                                        <p className='text-gray-800 dark:text-gray-200 text-sm font-medium pb-2'>Confirm Password</p>
                                        <input type="password" name='password_confirmation' value={formData.password_confirmation} onChange={handleChange} placeholder='Confirm your password' className='w-full rounded-lg h-12 px-3 border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all' required />
                                    </label>
                                </div>
                                <button type='submit' disabled={loading}
                                    className='w-full h-12 bg-blue-600 hover:bg-blue-700 disabled:bg-blue-400 text-white font-bold rounded-lg transition-colors duration-300 flex items-center justify-center'
                                >
                                    {loading ? 'Creating account...' : 'Register'}
                                </button>
                                <p className="text-center text-gray-600 dark:text-gray-400 text-sm">
                                    Already have an account?{' '}
                                    <Link to="/login" className="text-blue-600 dark:text-blue-400 hover:underline font-medium">
                                        Login here
                                    </Link>
                                </p>
                            </form>
                        </div>
                    </div>
                    <div className='hidden lg:flex relative'>
                        {settings.images.login && <img src={settings.images.login} alt="register banner" className='w-full h-full object-cover' />}
                        <div className='absolute inset-0 bg-gradient-to-r from-slate-50 dark:from-gray-900 to-transparent'></div>
                    </div>
                </main>
                <footer className="text-center py-6 border-t border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 z-10 lg:bg-transparent lg:border-none">
                    <div className="text-gray-500 dark:text-gray-400 text-sm space-x-2">
                        <Link to="/terms" className="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                            Terms of Service
                        </Link>
                        <span>|</span>
                        <Link to="/privacy" className="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                            Privacy Policy
                        </Link>
                    </div>
                </footer>
            </div>
        </div>
    )
}

export default Register