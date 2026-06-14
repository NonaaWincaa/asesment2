import React, { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';
import { UserPlus, ShieldPlus } from 'lucide-react';

const Register = () => {
  const [formData, setFormData] = useState({
    nama: '',
    username: '',
    password: '',
    confirm_password: ''
  });
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(false);
  
  const { register } = useAuth();
  const navigate = useNavigate();

  const handleChange = (e) => {
    setFormData({ ...formData, [e.target.name]: e.target.value });
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    setError('');
    
    if (formData.password !== formData.confirm_password) {
      return setError('Konfirmasi password tidak cocok');
    }

    setLoading(true);
    try {
      await register(formData);
      alert('Registrasi berhasil! Silakan login.');
      navigate('/login');
    } catch (err) {
      setError(err.response?.data?.message || 'Registrasi gagal, silakan coba lagi.');
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="min-h-screen flex items-center justify-center p-4 bg-primary relative overflow-hidden">
      {/* Decorative Accents */}
      <div className="absolute -top-20 -right-20 w-80 h-80 bg-secondary/30 rounded-full blur-3xl"></div>
      <div className="absolute -bottom-20 -left-20 w-80 h-80 bg-accent/30 rounded-full blur-3xl"></div>

      <div className="glass-card w-full max-w-xl p-8 sm:p-12 relative z-10 border-t-4 border-accent">
        <div className="text-center mb-10">
          <div className="w-16 h-16 bg-accent rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-sm">
            <ShieldPlus size={32} className="text-[#8a7a5a]" />
          </div>
          <h2 className="text-3xl font-bold text-[#5a4a8a] mb-2">Create Account</h2>
          <p className="text-gray-500">Daftar untuk mulai melapor pelanggaran</p>
        </div>

        {error && (
          <div className="bg-red-50 text-red-600 p-4 rounded-xl mb-6 text-sm border border-red-100 animate-in fade-in duration-300">
            {error}
          </div>
        )}

        <form onSubmit={handleSubmit} className="space-y-6">
          <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div className="md:col-span-2">
              <label className="block text-sm font-semibold mb-2 ml-1 text-gray-700">Nama Lengkap</label>
              <input
                type="text"
                name="nama"
                className="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none transition-all focus:ring-4 focus:ring-primary/50 bg-white/50"
                placeholder="Nama sesuai KTP"
                value={formData.nama}
                onChange={handleChange}
                required
              />
            </div>

            <div className="md:col-span-2">
              <label className="block text-sm font-semibold mb-2 ml-1 text-gray-700">Username</label>
              <input
                type="text"
                name="username"
                className="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none transition-all focus:ring-4 focus:ring-primary/50 bg-white/50"
                placeholder="Pilih username unik"
                value={formData.username}
                onChange={handleChange}
                required
              />
            </div>

            <div>
              <label className="block text-sm font-semibold mb-2 ml-1 text-gray-700">Password</label>
              <input
                type="password"
                name="password"
                className="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none transition-all focus:ring-4 focus:ring-primary/50 bg-white/50"
                placeholder="Min. 6 karakter"
                value={formData.password}
                onChange={handleChange}
                required
              />
            </div>

            <div>
              <label className="block text-sm font-semibold mb-2 ml-1 text-gray-700">Konfirmasi</label>
              <input
                type="password"
                name="confirm_password"
                className="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none transition-all focus:ring-4 focus:ring-primary/50 bg-white/50"
                placeholder="Ulangi password"
                value={formData.confirm_password}
                onChange={handleChange}
                required
              />
            </div>
          </div>

          <button
            type="submit"
            disabled={loading}
            className="w-full bg-secondary text-[#5a4a8a] font-bold py-4 rounded-xl shadow-lg hover:bg-[#cbb2f5] hover:-translate-y-1 active:translate-y-0 transition-all flex items-center justify-center space-x-2 disabled:opacity-50 mt-4"
          >
            {loading ? (
              <span className="animate-pulse">Loading...</span>
            ) : (
              <>
                <UserPlus size={20} />
                <span>Daftar Sekarang</span>
              </>
            )}
          </button>
        </form>

        <div className="text-center mt-8">
          <p className="text-sm text-gray-600">
            Sudah punya akun?{' '}
            <Link to="/login" className="text-[#8a7a5a] bg-accent/50 px-3 py-1 rounded-lg font-bold hover:bg-accent transition-colors ml-1">
              Login Disini
            </Link>
          </p>
        </div>
      </div>
    </div>
  );
};

export default Register;
