import React, { useState, useEffect } from 'react';
import Layout from '../components/Layout';
import api from '../utils/api';
import { 
  FolderOpen, 
  Info, 
  AlertTriangle, 
  XCircle,
  Clock
} from 'lucide-react';

const Dashboard = () => {
  const [stats, setStats] = useState({ total: 0, ringan: 0, sedang: 0, berat: 0 });
  const [recent, setRecent] = useState([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    fetchDashboardData();
  }, []);

  const fetchDashboardData = async () => {
    try {
      const [statsRes, reportsRes] = await Promise.all([
        api.get('/pelaporan'), 
        api.get('/pelaporan')
      ]);
      
      const data = statsRes.data;
      const calculatedStats = {
        total: data.length,
        ringan: data.filter(r => r.tingkat_pelanggaran === 'Ringan').length,
        sedang: data.filter(r => r.tingkat_pelanggaran === 'Sedang').length,
        berat: data.filter(r => r.tingkat_pelanggaran === 'Berat').length,
      };
      
      setStats(calculatedStats);
      setRecent(data.slice(0, 5));
    } catch (err) {
      console.error('Failed to fetch dashboard data', err);
    } finally {
      setLoading(false);
    }
  };

  const StatCard = ({ title, value, icon: Icon, color, bgColor }) => (
    <div className={`glass-card p-6 flex items-center space-x-4 transition-transform hover:scale-105 ${bgColor}`}>
      <div className={`p-4 rounded-2xl ${color} bg-white/50 shadow-sm`}>
        <Icon size={24} />
      </div>
      <div>
        <p className="text-sm text-gray-600 font-medium">{title}</p>
        <h3 className="text-2xl font-bold">{value}</h3>
      </div>
    </div>
  );

  return (
    <Layout title="Dashboard Overview">
      {loading ? (
        <div className="flex justify-center items-center h-64">
          <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-secondary"></div>
        </div>
      ) : (
        <div className="space-y-8">
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <StatCard 
              title="Total Laporan" 
              value={stats.total} 
              icon={FolderOpen} 
              color="text-blue-600"
              bgColor="bg-white"
            />
            <StatCard 
              title="Pelanggaran Ringan" 
              value={stats.ringan} 
              icon={Info} 
              color="text-green-600"
              bgColor="bg-green-50/50"
            />
            <StatCard 
              title="Pelanggaran Sedang" 
              value={stats.sedang} 
              icon={AlertTriangle} 
              color="text-orange-600"
              bgColor="bg-orange-50/50"
            />
            <StatCard 
              title="Pelanggaran Berat" 
              value={stats.berat} 
              icon={XCircle} 
              color="text-red-600"
              bgColor="bg-red-50/50"
            />
          </div>

          <div className="glass-card p-8">
            <h4 className="text-xl font-bold mb-6 flex items-center">
              <Clock className="mr-2 text-secondary" size={20} />
              Aktivitas Terbaru
            </h4>
            
            <div className="overflow-x-auto">
              <table className="w-full text-left">
                <thead>
                  <tr className="border-b border-gray-100">
                    <th className="pb-4 font-semibold text-gray-500">Lokasi</th>
                    <th className="pb-4 font-semibold text-gray-500">Waktu</th>
                    <th className="pb-4 font-semibold text-gray-500 text-right">Tingkat</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-gray-50">
                  {recent.length > 0 ? recent.map((item) => (
                    <tr key={item.id} className="group hover:bg-gray-50/50 transition-colors">
                      <td className="py-4 font-medium">{item.lokasi}</td>
                      <td className="py-4 text-gray-500">
                        {new Date(item.waktu).toLocaleString('id-ID', { 
                          day: '2-digit', 
                          month: 'short', 
                          year: 'numeric',
                          hour: '2-digit',
                          minute: '2-digit'
                        })}
                      </td>
                      <td className="py-4 text-right">
                        <span className={`px-3 py-1 rounded-full text-xs font-bold ${
                          item.tingkat_pelanggaran === 'Ringan' ? 'bg-green-100 text-green-700' :
                          item.tingkat_pelanggaran === 'Sedang' ? 'bg-orange-100 text-orange-700' :
                          'bg-red-100 text-red-700'
                        }`}>
                          {item.tingkat_pelanggaran}
                        </span>
                      </td>
                    </tr>
                  )) : (
                    <tr>
                      <td colSpan="3" className="py-10 text-center text-gray-400">
                        Belum ada aktivitas terbaru.
                      </td>
                    </tr>
                  )}
                </tbody>
              </table>
            </div>
          </div>
        </div>
      )}
    </Layout>
  );
};

export default Dashboard;
