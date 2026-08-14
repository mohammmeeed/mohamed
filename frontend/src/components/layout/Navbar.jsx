import React, { useState } from 'react';
import { useAuth } from '../../context/AuthContext';
import { useNavigate } from 'react-router-dom';

export const Navbar = ({ toggleSidebar }) => {
  const { user, logout, demoLogin } = useAuth();
  const navigate = useNavigate();
  const [showRoleDropdown, setShowRoleDropdown] = useState(false);

  const handleLogout = () => {
    logout();
    navigate('/login');
  };

  return (
    <header className="navbar-custom d-flex align-items-center justify-content-between px-4 py-2 bg-white border-bottom shadow-xs">
      {/* Left Search / Mobile Toggle */}
      <div className="d-flex align-items-center gap-3">
        <button
          className="btn btn-light d-md-none border-0 p-2"
          onClick={toggleSidebar}
        >
          <i className="bi bi-list fs-5"></i>
        </button>

        <div className="search-bar position-relative" style={{ width: 280 }}>
          <i className="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
          <input
            type="text"
            className="form-control form-control-sm ps-5 bg-light border-0 rounded-pill"
            placeholder="Rechercher une table, un plat ou une commande..."
            style={{ fontSize: '0.82rem', height: 36 }}
          />
        </div>
      </div>

      {/* Right User Controls */}
      <div className="d-flex align-items-center gap-3">
        {/* Quick Role Switcher (For Testing & Demo) */}
        <div className="position-relative">
          <button
            className="btn btn-sm btn-outline-primary rounded-pill d-flex align-items-center gap-2 px-3"
            onClick={() => setShowRoleDropdown(!showRoleDropdown)}
            style={{ fontSize: '0.8rem' }}
          >
            <i className="bi bi-person-badge"></i>
            <span>Rôle: <strong>{user?.role || 'Admin'}</strong></span>
            <i className="bi bi-chevron-down ms-1"></i>
          </button>

          {showRoleDropdown && (
            <div className="position-absolute end-0 mt-2 bg-white shadow-lg rounded-3 border p-2 z-3" style={{ width: 200 }}>
              <div className="text-muted fw-bold px-2 py-1" style={{ fontSize: '0.7rem' }}>Changer de rôle (Demo) :</div>
              {['Admin', 'Waiter', 'Cashier', 'Chef'].map((role) => (
                <button
                  key={role}
                  className={`dropdown-item btn text-start w-100 rounded-2 px-2 py-1 border-0 ${user?.role === role ? 'bg-primary text-white' : 'hover-bg-light'}`}
                  style={{ fontSize: '0.82rem' }}
                  onClick={() => {
                    demoLogin(role);
                    setShowRoleDropdown(false);
                  }}
                >
                  <i className={`bi ${role === 'Admin' ? 'bi-shield-check' : role === 'Waiter' ? 'bi-person-walking' : role === 'Cashier' ? 'bi-cash-coin' : 'bi-fire'} me-2`}></i>
                  {role}
                </button>
              ))}
            </div>
          )}
        </div>

        {/* Notifications Icon */}
        <button className="btn btn-light rounded-circle position-relative p-2" style={{ width: 38, height: 38 }}>
          <i className="bi bi-bell text-secondary fs-6"></i>
          <span className="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
            <span className="visually-hidden">New alerts</span>
          </span>
        </button>

        {/* Logout Button */}
        <button
          className="btn btn-outline-danger btn-sm rounded-pill d-flex align-items-center gap-2 px-3"
          onClick={handleLogout}
          style={{ fontSize: '0.8rem' }}
        >
          <i className="bi bi-box-arrow-right"></i>
          <span>Déconnexion</span>
        </button>
      </div>
    </header>
  );
};
