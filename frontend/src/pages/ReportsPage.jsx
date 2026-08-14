import React from 'react';
import { BarChart, Bar, XAxis, YAxis, Tooltip, ResponsiveContainer, PieChart, Pie, Cell } from 'recharts';

const categorySales = [
  { name: 'Plats Traditionnels', value: 485000, color: '#10b981' },
  { name: 'Grillades & Kebabs', value: 260000, color: '#f59e0b' },
  { name: 'Entrées & Soupes', value: 142000, color: '#06b6d4' },
  { name: 'Pâtisseries Algériennes', value: 118000, color: '#8b5cf6' },
  { name: 'Boissons & Thés', value: 89000, color: '#ec4899' },
];

const weeklyData = [
  { day: 'Lun', sales: 145000 },
  { day: 'Mar', sales: 168000 },
  { day: 'Mer', sales: 195000 },
  { day: 'Jeu', sales: 210000 },
  { day: 'Ven', sales: 340000 },
  { day: 'Sam', sales: 420000 },
  { day: 'Dim', sales: 380000 },
];

export const ReportsPage = () => {
  return (
    <div className="reports-page">
      {/* Header */}
      <div className="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
        <div>
          <h4 className="fw-bold mb-1 gradient-text-emerald">Statistiques & Bilan des Ventes (DA)</h4>
          <p className="text-muted mb-0" style={{ fontSize: '0.86rem' }}>Analyse des revenus du restaurant El Bahdja en Dinars Algériens</p>
        </div>

        <button className="btn btn-outline-success rounded-pill px-3 btn-sm d-flex align-items-center gap-2">
          <i className="bi bi-download"></i> Exporter Rapport Mensuel PDF
        </button>
      </div>

      {/* KPI Cards */}
      <div className="row g-3 mb-4">
        <div className="col-12 col-sm-6 col-xl-3">
          <div className="card border-0 shadow-xs rounded-4 p-3 bg-white hover-shadow-md">
            <span className="text-muted small fw-semibold">Ventes de la Semaine</span>
            <h3 className="fw-bold my-1 text-emerald">1 858 000 DA</h3>
            <span className="small text-success"><i className="bi bi-graph-up-arrow me-1"></i>+22.4% ce mois</span>
          </div>
        </div>
        <div className="col-12 col-sm-6 col-xl-3">
          <div className="card border-0 shadow-xs rounded-4 p-3 bg-white hover-shadow-md">
            <span className="text-muted small fw-semibold">Panier Moyen / Table</span>
            <h3 className="fw-bold my-1 text-dark">4 850 DA</h3>
            <span className="small text-muted"><i className="bi bi-people me-1"></i>3.8 pers / table</span>
          </div>
        </div>
        <div className="col-12 col-sm-6 col-xl-3">
          <div className="card border-0 shadow-xs rounded-4 p-3 bg-white hover-shadow-md">
            <span className="text-muted small fw-semibold">Plat Vedette</span>
            <h3 className="fw-bold my-1 text-warning" style={{ fontSize: '1.2rem' }}>Couscous Royal</h3>
            <span className="small text-muted">248 portions servies</span>
          </div>
        </div>
        <div className="col-12 col-sm-6 col-xl-3">
          <div className="card border-0 shadow-xs rounded-4 p-3 bg-white hover-shadow-md">
            <span className="text-muted small fw-semibold">Satisfaction Client</span>
            <h3 className="fw-bold my-1 text-success">4.9 / 5.0</h3>
            <span className="small text-success"><i className="bi bi-star-fill me-1"></i>Excellence culinaire</span>
          </div>
        </div>
      </div>

      {/* Charts Row */}
      <div className="row g-3">
        {/* Weekly Revenue Bar Chart */}
        <div className="col-12 col-lg-7">
          <div className="card border-0 shadow-xs rounded-4 p-3 bg-white h-100 hover-shadow-md">
            <h6 className="fw-bold mb-3">Chiffre d'Affaires Hebdomadaire (DA)</h6>
            <div style={{ width: '100%', height: 280 }}>
              <ResponsiveContainer>
                <BarChart data={weeklyData}>
                  <XAxis dataKey="day" stroke="#94a3b8" fontSize={12} tickLine={false} />
                  <YAxis stroke="#94a3b8" fontSize={12} tickLine={false} axisLine={false} />
                  <Tooltip formatter={(val) => [`${val.toLocaleString()} DA`, 'Chiffre d\'Affaires']} />
                  <Bar dataKey="sales" fill="#10b981" radius={[6, 6, 0, 0]} />
                </BarChart>
              </ResponsiveContainer>
            </div>
          </div>
        </div>

        {/* Category Pie Chart */}
        <div className="col-12 col-lg-5">
          <div className="card border-0 shadow-xs rounded-4 p-3 bg-white h-100 hover-shadow-md">
            <h6 className="fw-bold mb-3">Répartition par Type de Plat</h6>
            <div style={{ width: '100%', height: 220 }}>
              <ResponsiveContainer>
                <PieChart>
                  <Pie data={categorySales} dataKey="value" nameKey="name" cx="50%" cy="50%" outerRadius={80}>
                    {categorySales.map((entry, index) => (
                      <Cell key={`cell-${index}`} fill={entry.color} />
                    ))}
                  </Pie>
                  <Tooltip formatter={(val) => [`${val.toLocaleString()} DA`, 'Ventes']} />
                </PieChart>
              </ResponsiveContainer>
            </div>
            <div className="d-flex flex-wrap justify-content-center gap-2 mt-2">
              {categorySales.map((c) => (
                <div key={c.name} className="d-flex align-items-center gap-1 small">
                  <span className="rounded-circle d-inline-block" style={{ width: 10, height: 10, backgroundColor: c.color }}></span>
                  <span className="text-muted">{c.name}</span>
                </div>
              ))}
            </div>
          </div>
        </div>
      </div>
    </div>
  );
};
