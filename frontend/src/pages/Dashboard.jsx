import React from 'react';
import { useApp } from '../context/AppContext';
import { AreaChart, Area, XAxis, YAxis, CartesianGrid, Tooltip, ResponsiveContainer, BarChart, Bar } from 'recharts';
import { useNavigate } from 'react-router-dom';

const revenueData = [
  { time: '11h', revenue: 18000 },
  { time: '12h', revenue: 45000 },
  { time: '13h', revenue: 68000 },
  { time: '14h', revenue: 32000 },
  { time: '18h', revenue: 24000 },
  { time: '19h', revenue: 58000 },
  { time: '20h', revenue: 84000 },
  { time: '21h', revenue: 52000 },
];

const topDishesData = [
  { name: 'Couscous Royal', orders: 64 },
  { name: 'Rechta Poulet', orders: 52 },
  { name: 'Chakhchoukha', orders: 45 },
  { name: 'Chorba Frik', orders: 78 },
  { name: 'Tajine Zitoune', orders: 38 },
];

export const Dashboard = () => {
  const navigate = useNavigate();
  const { orders, tables } = useApp();

  const occupiedCount = tables.filter(t => t.status === 'occupied').length;
  const activeOrdersCount = orders.filter(o => o.status === 'pending' || o.status === 'preparing' || o.status === 'ready').length;
  const todayRevenue = orders.filter(o => o.status !== 'cancelled').reduce((acc, o) => acc + o.total_amount, 0);

  return (
    <div className="dashboard-page">
      {/* Page Header */}
      <div className="d-flex align-items-center justify-content-between mb-4">
        <div>
          <h4 className="fw-bold mb-1 gradient-text-emerald">Tableau de Bord — Restaurant El Bahdja</h4>
          <p className="text-muted mb-0" style={{ fontSize: '0.86rem' }}>Supervision en temps réel des ventes, commandes et réservations en DA</p>
        </div>
        <div className="d-flex gap-2">
          <button className="btn btn-success btn-sm rounded-pill px-3 d-flex align-items-center gap-2 shadow-sm" onClick={() => navigate('/pos')}>
            <i className="bi bi-plus-circle"></i> Commande POS (DA)
          </button>
          <button className="btn btn-outline-secondary btn-sm rounded-pill px-3 d-flex align-items-center gap-2" onClick={() => navigate('/tables')}>
            <i className="bi bi-layout-three-columns"></i> Plan des Tables
          </button>
        </div>
      </div>

      {/* KPI Cards Row */}
      <div className="row g-3 mb-4">
        <div className="col-12 col-sm-6 col-xl-3">
          <div className="card border-0 shadow-xs rounded-4 p-3 bg-white h-100 hover-shadow-md">
            <div className="d-flex align-items-center justify-content-between mb-2">
              <span className="text-muted small fw-semibold">Recettes du Jour (DA)</span>
              <div className="icon-box bg-success bg-opacity-10 text-success rounded-3 p-2">
                <i className="bi bi-cash-stack fs-5"></i>
              </div>
            </div>
            <h3 className="fw-bold mb-1 text-emerald">{todayRevenue.toLocaleString('fr-DZ')} DA</h3>
            <div className="d-flex align-items-center gap-1 small text-success">
              <i className="bi bi-arrow-up-right"></i>
              <span>+22.5% vs hier</span>
            </div>
          </div>
        </div>

        <div className="col-12 col-sm-6 col-xl-3">
          <div className="card border-0 shadow-xs rounded-4 p-3 bg-white h-100 hover-shadow-md">
            <div className="d-flex align-items-center justify-content-between mb-2">
              <span className="text-muted small fw-semibold">Commandes Actives</span>
              <div className="icon-box bg-primary bg-opacity-10 text-primary rounded-3 p-2">
                <i className="bi bi-fire fs-5"></i>
              </div>
            </div>
            <h3 className="fw-bold mb-1">{activeOrdersCount}</h3>
            <div className="d-flex align-items-center gap-1 small text-primary">
              <i className="bi bi-clock-history"></i>
              <span>Suivi cuisine en direct</span>
            </div>
          </div>
        </div>

        <div className="col-12 col-sm-6 col-xl-3">
          <div className="card border-0 shadow-xs rounded-4 p-3 bg-white h-100 hover-shadow-md">
            <div className="d-flex align-items-center justify-content-between mb-2">
              <span className="text-muted small fw-semibold">Occupation des Tables</span>
              <div className="icon-box bg-warning bg-opacity-10 text-warning rounded-3 p-2">
                <i className="bi bi-layout-three-columns fs-5"></i>
              </div>
            </div>
            <h3 className="fw-bold mb-1">{occupiedCount} / {tables.length}</h3>
            <div className="d-flex align-items-center gap-1 small text-warning">
              <i className="bi bi-pie-chart"></i>
              <span>{Math.round((occupiedCount / tables.length) * 100)}% de capacité remplie</span>
            </div>
          </div>
        </div>

        <div className="col-12 col-sm-6 col-xl-3">
          <div className="card border-0 shadow-xs rounded-4 p-3 bg-white h-100 hover-shadow-md">
            <div className="d-flex align-items-center justify-content-between mb-2">
              <span className="text-muted small fw-semibold">Spécialité Vedette</span>
              <div className="icon-box bg-info bg-opacity-10 text-info rounded-3 p-2">
                <i className="bi bi-star fs-5"></i>
              </div>
            </div>
            <h3 className="fw-bold mb-1" style={{ fontSize: '1.25rem' }}>Couscous Royal</h3>
            <div className="d-flex align-items-center gap-1 small text-info">
              <i className="bi bi-hand-thumbs-up"></i>
              <span>Plat le plus demandé</span>
            </div>
          </div>
        </div>
      </div>

      {/* Analytics Graphs Row */}
      <div className="row g-3 mb-4">
        {/* Revenue Hourly Curve */}
        <div className="col-12 col-lg-8">
          <div className="card border-0 shadow-xs rounded-4 p-3 bg-white h-100 hover-shadow-md">
            <div className="d-flex align-items-center justify-content-between mb-3">
              <h6 className="fw-bold mb-0">Évolution du Chiffre d'Affaires (en DA)</h6>
              <span className="badge bg-success text-white badge-pulse-success">En direct</span>
            </div>
            <div style={{ width: '100%', height: 260 }}>
              <ResponsiveContainer>
                <AreaChart data={revenueData}>
                  <defs>
                    <linearGradient id="colorRevenue" x1="0" y1="0" x2="0" y2="1">
                      <stop offset="5%" stopColor="#10b981" stopOpacity={0.4}/>
                      <stop offset="95%" stopColor="#10b981" stopOpacity={0}/>
                    </linearGradient>
                  </defs>
                  <CartesianGrid strokeDasharray="3 3" vertical={false} stroke="#f1f5f9" />
                  <XAxis dataKey="time" stroke="#94a3b8" fontSize={12} tickLine={false} />
                  <YAxis stroke="#94a3b8" fontSize={12} tickLine={false} axisLine={false} />
                  <Tooltip formatter={(value) => [`${value.toLocaleString()} DA`, 'Recettes']} />
                  <Area type="monotone" dataKey="revenue" stroke="#10b981" strokeWidth={3} fillOpacity={1} fill="url(#colorRevenue)" />
                </AreaChart>
              </ResponsiveContainer>
            </div>
          </div>
        </div>

        {/* Top Dishes Bar Chart */}
        <div className="col-12 col-lg-4">
          <div className="card border-0 shadow-xs rounded-4 p-3 bg-white h-100 hover-shadow-md">
            <div className="d-flex align-items-center justify-content-between mb-3">
              <h6 className="fw-bold mb-0">Spécialités Populaires</h6>
              <i className="bi bi-trophy text-warning"></i>
            </div>
            <div style={{ width: '100%', height: 260 }}>
              <ResponsiveContainer>
                <BarChart data={topDishesData} layout="vertical">
                  <XAxis type="number" hide />
                  <YAxis dataKey="name" type="category" stroke="#64748b" fontSize={11} width={110} tickLine={false} axisLine={false} />
                  <Tooltip formatter={(val) => [`${val} assiettes`, 'Ventes']} />
                  <Bar dataKey="orders" fill="#f59e0b" radius={[0, 6, 6, 0]} barSize={18} />
                </BarChart>
              </ResponsiveContainer>
            </div>
          </div>
        </div>
      </div>

      {/* Live Orders Feed */}
      <div className="card border-0 shadow-xs rounded-4 p-3 bg-white hover-shadow-md">
        <div className="d-flex align-items-center justify-content-between mb-3">
          <h6 className="fw-bold mb-0">Commandes Algériennes en Cours</h6>
          <button className="btn btn-link btn-sm text-success p-0 text-decoration-none fw-semibold" onClick={() => navigate('/orders')}>Voir tout ({orders.length})</button>
        </div>
        <div className="table-responsive">
          <table className="table align-middle mb-0">
            <thead className="table-light text-muted small">
              <tr>
                <th>N° Commande</th>
                <th>Table / Client</th>
                <th>Type</th>
                <th>Plats Commandés</th>
                <th>Montant Total</th>
                <th>Statut</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              {orders.map((order) => (
                <tr key={order.id}>
                  <td className="fw-bold text-dark">{order.order_number}</td>
                  <td>
                    <div className="fw-semibold">{order.table_number}</div>
                    <small className="text-muted">{order.customer_name || 'Client'}</small>
                  </td>
                  <td>
                    <span className={`badge ${order.type === 'dine_in' ? 'bg-success bg-opacity-10 text-success' : 'bg-primary bg-opacity-10 text-primary'}`}>
                      {order.type === 'dine_in' ? 'Sur Place' : 'A Emporter'}
                    </span>
                  </td>
                  <td className="small">
                    {order.items.map(i => `${i.quantity}x ${i.name}`).join(', ')}
                  </td>
                  <td className="fw-bold text-emerald">{order.total_amount.toLocaleString('fr-DZ')} DA</td>
                  <td>
                    <span className={`badge rounded-pill ${
                      order.status === 'preparing' ? 'bg-warning text-dark' : order.status === 'ready' ? 'bg-success text-white' : order.status === 'served' ? 'bg-info text-white' : 'bg-primary text-white'
                    }`}>
                      {order.status === 'preparing' ? 'En préparation' : order.status === 'ready' ? 'Prêt à servir' : order.status === 'served' ? 'Servi' : 'En attente'}
                    </span>
                  </td>
                  <td>
                    <button className="btn btn-sm btn-outline-success rounded-pill px-3" onClick={() => navigate('/orders')}>
                      Gérer
                    </button>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );
};
