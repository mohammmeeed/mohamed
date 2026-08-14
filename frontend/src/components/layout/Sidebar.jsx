import React from 'react';
import { NavLink } from 'react-router-dom';
import { useAuth } from '../../context/AuthContext';

export const Sidebar = ({ isCollapsed, toggleSidebar }) => {
  const { user } = useAuth();

  const navItems = [
    { path: '/', label: 'Tableau de bord', icon: 'bi-grid-1x2-fill' },
    { path: '/tables', label: 'Plan des Tables', icon: 'bi-layout-three-columns' },
    { path: '/pos', label: 'Prise de Commande', icon: 'bi-calculator-fill', badge: 'POS' },
    { path: '/menu', label: 'Carte & Menus', icon: 'bi-journal-richtext' },
    { path: '/orders', label: 'Suivi Commandes', icon: 'bi-bag-check-fill', badge: 'Live' },
    { path: '/reservations', label: 'Réservations', icon: 'bi-calendar-event-fill' },
    { path: '/payments', label: 'Caisse & Paiements', icon: 'bi-credit-card-fill' },
    { path: '/reports', label: 'Statistiques', icon: 'bi-graph-up-arrow' },
    { path: '/settings', label: 'Paramètres', icon: 'bi-gear-fill' },
  ];

  return (
    <aside className={`sidebar ${isCollapsed ? 'collapsed' : ''}`}>
      {/* Brand Header */}
      <div className="sidebar-header d-flex align-items-center justify-content-between px-3 py-3 border-bottom border-secondary border-opacity-25">
        <div className="d-flex align-items-center gap-2 overflow-hidden">
          <div className="brand-icon bg-primary text-white rounded-3 d-flex align-items-center justify-content-center" style={{ width: 38, height: 38, flexShrink: 0 }}>
            <i className="bi bi-cup-hot-fill fs-5"></i>
          </div>
          {!isCollapsed && (
            <div className="brand-text text-truncate">
              <h6 className="fw-bold mb-0 text-white" style={{ fontSize: '0.95rem' }}>Gourmet Master</h6>
              <small className="text-muted" style={{ fontSize: '0.72rem' }}>Resto POS & Admin</small>
            </div>
          )}
        </div>
        <button
          className="btn btn-sm text-secondary border-0 p-1"
          onClick={toggleSidebar}
          title={isCollapsed ? "Agrandir le menu" : "Réduire le menu"}
        >
          <i className={`bi ${isCollapsed ? 'bi-chevron-right' : 'bi-chevron-left'} fs-6`}></i>
        </button>
      </div>

      {/* Navigation List */}
      <div className="sidebar-body py-3">
        <div className="px-3 mb-2">
          {!isCollapsed && <span className="text-uppercase text-muted fw-bold" style={{ fontSize: '0.68rem', letterSpacing: '0.05em' }}>Menu Principal</span>}
        </div>
        <ul className="nav flex-column px-2 gap-1">
          {navItems.map((item) => (
            <li key={item.path} className="nav-item">
              <NavLink
                to={item.path}
                end={item.path === '/'}
                className={({ isActive }) =>
                  `nav-link d-flex align-items-center justify-content-between rounded-3 px-3 py-2 text-decoration-none transition-all ${
                    isActive ? 'bg-primary text-white fw-semibold shadow-sm' : 'text-slate-300 hover-bg-dark'
                  }`
                }
              >
                <div className="d-flex align-items-center gap-3">
                  <i className={`bi ${item.icon} fs-5`}></i>
                  {!isCollapsed && <span style={{ fontSize: '0.88rem' }}>{item.label}</span>}
                </div>
                {!isCollapsed && item.badge && (
                  <span className={`badge rounded-pill ${item.badge === 'Live' ? 'bg-danger' : 'bg-accent'} text-white`} style={{ fontSize: '0.65rem' }}>
                    {item.badge}
                  </span>
                )}
              </NavLink>
            </li>
          ))}
        </ul>
      </div>

      {/* User Footer Profile */}
      <div className="sidebar-footer mt-auto p-3 border-top border-secondary border-opacity-25">
        <div className="d-flex align-items-center gap-2">
          <img
            src={user?.avatar || 'https://images.unsplash.com/photo-1577219491135-ce391730fb2c?auto=format&fit=crop&q=80&w=200'}
            alt="Avatar"
            className="rounded-circle border border-primary"
            style={{ width: 36, height: 36, objectFit: 'cover' }}
          />
          {!isCollapsed && (
            <div className="overflow-hidden">
              <div className="fw-semibold text-white text-truncate" style={{ fontSize: '0.84rem' }}>
                {user?.full_name || 'Chef Michel'}
              </div>
              <div className="text-muted text-truncate" style={{ fontSize: '0.72rem' }}>
                <span className="badge bg-primary bg-opacity-25 text-primary border border-primary border-opacity-25 px-2 py-0">
                  {user?.role || 'Admin'}
                </span>
              </div>
            </div>
          )}
        </div>
      </div>
    </aside>
  );
};
