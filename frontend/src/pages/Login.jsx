import React, { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';
import { LogIn, ShieldCheck } from 'lucide-react';

const Login = () => {
  const [username, setUsername] = useState('');
  const [password, setPassword] = useState('');
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(false);
  
  const { login } = useAuth();
  const navigate = useNavigate();

  const handleSubmit = async (e) => {
    e.preventDefault();
    setError('');
    setLoading(true);
    
    try {
      await login(username, password);
      navigate('/');
    } catch (err) {
      setError(err.response?.data?.message || 'Login gagal, periksa kembali akun Anda.');
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="min-h-screen flex items-center justify-center p-4 bg-primary relative overflow-hidden">
      {/* Decorative Accents for 60:30:10 feel */}
      <div className="absolute -top-20 -left-20 w-64 h-64 bg-secondary/30 rounded-full blur-3xl"></div>
      <div className="absolute -bottom-20 -right-20 w-64 h-64 bg-accent/30 rounded-full blur-3xl"></div>

      <div className="glass-card w-full max-w-md p-8 sm:p-12 relative z-10 border-t-4 border-accent">
        <div className="text-center mb-10">
          <div className="w-16 h-16 bg-accent rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-sm">
            <ShieldCheck size={32} className="text-[#8a7a5a]" />
          </div>
          <h2 className="text-3xl font-bold text-[#5a4a8a] mb-2">Welcome Back</h2>
          <p className="text-gray-500">Silakan login ke akun Anda</p>
        </div>

        {error && (
          <div className="bg-red-50 text-red-600 p-4 rounded-xl mb-6 text-sm border border-red-100 animate-in fade-in duration-300">
            {error}
          </div>
        )}

        <form onSubmit={handleSubmit} className="space-y-6">
          <div>
            <label className="block text-sm font-semibold mb-2 ml-1 text-gray-700">Username</label>
            <input
              type="text"
              className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-4 focus:ring-primary/50 focus:border-secondary outline-none transition-all bg-white/50"
              placeholder="Masukkan username"
              value={username}
              onChange={(e) => setUsername(e.target.value)}
              required
            />
          </div>

          <div>
            <label className="block text-sm font-semibold mb-2 ml-1 text-gray-700">Password</label>
            <input
              type="password"
              className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-4 focus:ring-primary/50 focus:border-secondary outline-none transition-all bg-white/50"
              placeholder="Masukkan password"
              value={password}
              onChange={(e) => setPassword(e.target.value)}
              required
            />
          </div>

          <button
            type="submit"
            disabled={loading}
            className="w-full bg-secondary text-[#5a4a8a] font-bold py-4 rounded-xl shadow-lg hover:bg-[#cbb2f5] hover:-translate-y-1 active:translate-y-0 transition-all flex items-center justify-center space-x-2 disabled:opacity-50"
          >
            {loading ? (
              <span className="animate-pulse">Loading...</span>
            ) : (
              <>
                <LogIn size={20} />
                <span>Login Sekarang</span>
              </>
            )}
          </button>
        </form>

        <div className="text-center mt-8">
          <p className="text-sm text-gray-600">
            Belum punya akun?{' '}
            <Link to="/register" className="text-[#8a7a5a] bg-accent/50 px-3 py-1 rounded-lg font-bold hover:bg-accent transition-colors ml-1">
              Daftar Disini
            </Link>
          </p>
        </div>
      </div>
    </div>
  );
};

export default Login;
