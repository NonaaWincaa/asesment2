import React, { useState, useEffect } from 'react';
import Layout from '../components/Layout';
import api from '../utils/api';
import { 
  Plus, 
  Pencil, 
  Trash2, 
  Image as ImageIcon,
  Search,
  X,
  Upload,
  AlertCircle
} from 'lucide-react';

const Pelaporan = () => {
  const [data, setData] = useState([]);
  const [loading, setLoading] = useState(true);
  const [searchTerm, setSearchTerm] = useState('');
  const [showModal, setShowModal] = useState(false);
  const [editId, setEditId] = useState(null);
  
  const [formData, setFormData] = useState({
    lokasi: '',
    waktu: '',
    jumlah_kendaraan: '',
    tingkat_pelanggaran: '',
    deskripsi: ''
  });
  const [foto, setFoto] = useState(null);
  const [fotoPreview, setFotoPreview] = useState(null);
  const [formLoading, setFormLoading] = useState(false);

  useEffect(() => {
    fetchData();
  }, []);

  const fetchData = async () => {
    try {
      const res = await api.get('/pelaporan');
      setData(res.data);
    } catch (err) {
      console.error('Error fetching reports', err);
    } finally {
      setLoading(false);
    }
  };

  const handleOpenModal = (item = null) => {
    if (item) {
      setEditId(item.id);
      setFormData({
        lokasi: item.lokasi,
        waktu: item.waktu.replace(' ', 'T').substring(0, 16),
        jumlah_kendaraan: item.jumlah_kendaraan,
        tingkat_pelanggaran: item.tingkat_pelanggaran,
        deskripsi: item.deskripsi || ''
      });
      setFotoPreview(item.foto ? `/uploads/pelaporan/${item.foto}` : null);
    } else {
      setEditId(null);
      setFormData({
        lokasi: '',
        waktu: new Date().toISOString().substring(0, 16),
        jumlah_kendaraan: '',
        tingkat_pelanggaran: '',
        deskripsi: ''
      });
      setFotoPreview(null);
    }
    setFoto(null);
    setShowModal(true);
  };

  const handleFileChange = (e) => {
    const file = e.target.files[0];
    if (file) {
      setFoto(file);
      setFotoPreview(URL.createObjectURL(file));
    }
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    setFormLoading(true);

    const postData = new FormData();
    postData.append('lokasi', formData.lokasi);
    postData.append('waktu', formData.waktu);
    postData.append('jumlah_kendaraan', formData.jumlah_kendaraan);
    postData.append('tingkat_pelanggaran', formData.tingkat_pelanggaran);
    postData.append('deskripsi', formData.deskripsi || '');
    
    if (foto) {
      postData.append('foto', foto);
    }

    try {
      const url = editId ? `/pelaporan/${editId}` : '/pelaporan';

      await api.post(url, postData, {
        headers: { 
          'Content-Type': 'multipart/form-data'
        }
      });
      
      setShowModal(false);
      fetchData();
      alert(editId ? 'Laporan berhasil diperbarui!' : 'Laporan berhasil ditambahkan!');
    } catch (err) {
      console.error('Error saving report:', err);
      const msg = err.response?.data?.message || 'Gagal menyimpan data. Pastikan semua field terisi.';
      alert('Gagal menyimpan data: ' + msg);
    } finally {
      setFormLoading(false);
    }
  };

  const handleDelete = async (id) => {
    if (window.confirm('Yakin ingin menghapus laporan ini?')) {
      try {
        await api.delete(`/pelaporan/${id}`);
        fetchData();
      } catch (err) {
        alert('Gagal menghapus data.');
      }
    }
  };

  const filteredData = data.filter(item => 
    item.lokasi.toLowerCase().includes(searchTerm.toLowerCase()) ||
    item.tingkat_pelanggaran.toLowerCase().includes(searchTerm.toLowerCase())
  );

  return (
    <Layout title="Data Pelaporan">
      <div className="space-y-6">
        {/* Actions Bar */}
        <div className="flex flex-col md:flex-row justify-between items-center gap-4">
          <div className="relative w-full md:w-96">
            <Search className="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" size={18} />
            <input 
              type="text" 
              placeholder="Cari lokasi atau tingkat..." 
              className="w-full pl-10 pr-4 py-3 glass-card bg-white rounded-xl outline-none focus:ring-2 focus:ring-secondary/50"
              value={searchTerm}
              onChange={(e) => setSearchTerm(e.target.value)}
            />
          </div>
          
          <button 
            onClick={() => handleOpenModal()}
            className="btn-primary flex items-center space-x-2 w-full md:w-auto justify-center"
          >
            <Plus size={20} />
            <span>Tambah Laporan</span>
          </button>
        </div>

        {/* Data Table */}
        <div className="glass-card overflow-hidden">
          <div className="overflow-x-auto">
            <table className="w-full text-left">
              <thead className="bg-gray-50/50">
                <tr>
                  <th className="p-4 font-bold text-gray-600">Foto</th>
                  <th className="p-4 font-bold text-gray-600">Lokasi</th>
                  <th className="p-4 font-bold text-gray-600">Waktu</th>
                  <th className="p-4 font-bold text-gray-600">Kendaraan</th>
                  <th className="p-4 font-bold text-gray-600">Tingkat</th>
                  <th className="p-4 font-bold text-gray-600 text-center">Aksi</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-gray-100">
                {loading ? (
                  <tr>
                    <td colSpan="6" className="p-10 text-center">
                      <div className="animate-pulse flex justify-center">Loading data...</div>
                    </td>
                  </tr>
                ) : filteredData.length > 0 ? filteredData.map(item => (
                  <tr key={item.id} className="hover:bg-white/50 transition-colors">
                    <td className="p-4">
                      {item.foto ? (
                        <img 
                          src={`/uploads/pelaporan/${item.foto}`} 
                          alt="Evidence" 
                          className="w-16 h-16 rounded-lg object-fit-cover shadow-sm border border-gray-100"
                        />
                      ) : (
                        <div className="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400">
                          <ImageIcon size={20} />
                        </div>
                      )}
                    </td>
                    <td className="p-4">
                      <p className="font-bold">{item.lokasi}</p>
                      <p className="text-xs text-gray-500 line-clamp-1">{item.deskripsi}</p>
                    </td>
                    <td className="p-4 text-sm text-gray-600">
                      {new Date(item.waktu).toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' })}
                    </td>
                    <td className="p-4">
                      <span className="bg-white border px-3 py-1 rounded-lg text-sm shadow-sm">
                        {item.jumlah_kendaraan} unit
                      </span>
                    </td>
                    <td className="p-4">
                      <span className={`px-3 py-1 rounded-full text-xs font-bold ${
                        item.tingkat_pelanggaran === 'Ringan' ? 'bg-green-100 text-green-700' :
                        item.tingkat_pelanggaran === 'Sedang' ? 'bg-orange-100 text-orange-700' :
                        'bg-red-100 text-red-700'
                      }`}>
                        {item.tingkat_pelanggaran}
                      </span>
                    </td>
                    <td className="p-4">
                      <div className="flex justify-center space-x-2">
                        <button 
                          onClick={() => handleOpenModal(item)}
                          className="p-2 text-orange-500 hover:bg-orange-50 rounded-lg transition-colors"
                        >
                          <Pencil size={18} />
                        </button>
                        <button 
                          onClick={() => handleDelete(item.id)}
                          className="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors"
                        >
                          <Trash2 size={18} />
                        </button>
                      </div>
                    </td>
                  </tr>
                )) : (
                  <tr>
                    <td colSpan="6" className="p-16 text-center text-gray-400">
                      <AlertCircle className="mx-auto mb-2 opacity-20" size={48} />
                      Belum ada data pelaporan.
                    </td>
                  </tr>
                )}
              </tbody>
            </table>
          </div>
        </div>
      </div>

      {showModal && (
        <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/20 backdrop-blur-sm animate-in fade-in duration-300">
          <div className="glass-card w-full max-w-2xl max-h-[90vh] overflow-y-auto p-8 relative">
            <button 
              onClick={() => setShowModal(false)}
              className="absolute right-6 top-6 text-gray-400 hover:text-gray-600"
            >
              <X size={24} />
            </button>

            <h3 className="text-2xl font-bold mb-8 text-[#5a4a8a]">
              {editId ? 'Edit Laporan' : 'Tambah Laporan Baru'}
            </h3>

            <form onSubmit={handleSubmit} className="space-y-6">
              <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div className="md:col-span-2">
                  <label className="block text-sm font-bold mb-2 ml-1">Lokasi Kejadian</label>
                  <input 
                    type="text" 
                    className="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none focus:ring-4 focus:ring-primary/50"
                    placeholder="Contoh: Jl. Sudirman KM 5"
                    value={formData.lokasi}
                    onChange={(e) => setFormData({...formData, lokasi: e.target.value})}
                    required
                  />
                </div>

                <div>
                  <label className="block text-sm font-bold mb-2 ml-1">Waktu Kejadian</label>
                  <input 
                    type="datetime-local" 
                    className="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none focus:ring-4 focus:ring-primary/50"
                    value={formData.waktu}
                    onChange={(e) => setFormData({...formData, waktu: e.target.value})}
                    required
                  />
                </div>

                <div>
                  <label className="block text-sm font-bold mb-2 ml-1">Jumlah Kendaraan</label>
                  <input 
                    type="number" 
                    className="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none focus:ring-4 focus:ring-primary/50"
                    placeholder="Jumlah unit"
                    value={formData.jumlah_kendaraan}
                    onChange={(e) => setFormData({...formData, jumlah_kendaraan: e.target.value})}
                    required
                  />
                </div>

                <div>
                  <label className="block text-sm font-bold mb-2 ml-1">Tingkat Pelanggaran</label>
                  <select 
                    className="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none focus:ring-4 focus:ring-primary/50 bg-white"
                    value={formData.tingkat_pelanggaran}
                    onChange={(e) => setFormData({...formData, tingkat_pelanggaran: e.target.value})}
                    required
                  >
                    <option value="">-- Pilih Tingkat --</option>
                    <option value="Ringan">Ringan</option>
                    <option value="Sedang">Sedang</option>
                    <option value="Berat">Berat</option>
                  </select>
                </div>

                <div className="md:col-span-2">
                  <label className="block text-sm font-bold mb-2 ml-1">Deskripsi</label>
                  <textarea 
                    className="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none focus:ring-4 focus:ring-primary/50"
                    rows="3"
                    placeholder="Detail kejadian..."
                    value={formData.deskripsi}
                    onChange={(e) => setFormData({...formData, deskripsi: e.target.value})}
                  />
                </div>

                <div className="md:col-span-2">
                  <label className="block text-sm font-bold mb-2 ml-1">Foto Bukti</label>
                  <div className="flex items-center space-x-4">
                    <div 
                      className="w-32 h-32 rounded-xl border-2 border-dashed border-gray-200 flex items-center justify-center overflow-hidden bg-gray-50 relative group"
                    >
                      {fotoPreview ? (
                        <>
                          <img src={fotoPreview} alt="Preview" className="w-full h-full object-cover" />
                          <div className="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity">
                            <Upload className="text-white" size={24} />
                          </div>
                        </>
                      ) : (
                        <Upload className="text-gray-300" size={32} />
                      )}
                      <input 
                        type="file" 
                        className="absolute inset-0 opacity-0 cursor-pointer"
                        onChange={handleFileChange}
                        accept="image/*"
                      />
                    </div>
                    <div className="text-xs text-gray-500 space-y-1">
                      <p className="font-bold text-gray-700">Upload Foto</p>
                      <p>Format: JPG, PNG, JPEG</p>
                      <p>Maksimal: 2MB</p>
                    </div>
                  </div>
                </div>
              </div>

              <div className="pt-6 flex gap-4">
                <button 
                  type="button"
                  onClick={() => setShowModal(false)}
                  className="flex-1 py-4 px-6 rounded-xl font-bold text-gray-500 hover:bg-gray-100 transition-colors"
                >
                  Batal
                </button>
                <button 
                  type="submit"
                  disabled={formLoading}
                  className="flex-[2] btn-primary py-4 px-6 rounded-xl font-bold shadow-lg flex items-center justify-center space-x-2 disabled:opacity-50"
                >
                  {formLoading ? 'Menyimpan...' : (
                    <>
                      <span>{editId ? 'Update Laporan' : 'Simpan Laporan'}</span>
                    </>
                  )}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </Layout>
  );
};

export default Pelaporan;
