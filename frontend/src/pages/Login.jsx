import React, { useState } from 'react';
import { useAuth } from '../context/AuthContext';
import { useNavigate } from 'react-router-dom';

export const Login = () => {
  const { demoLogin, login } = useAuth();
  const navigate = useNavigate();
  const [username, setUsername] = useState('admin');
  const [password, setPassword] = useState('password');

  const handleSubmit = (e) => {
    e.preventDefault();
    demoLogin('Admin');
    navigate('/');
  };

  const handleQuickRole = (role) => {
    demoLogin(role);
    navigate('/');
  };

  return (
    <div className="d-flex align-items-center justify-content-center min-vh-100 bg-dark text-white position-relative overflow-hidden" style={{ background: 'linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%)' }}>
      {/* Glow Effects */}
      <div className="position-absolute top-0 start-0 translate-middle rounded-circle bg-primary opacity-20 filter-blur" style={{ width: 450, height: 450, filter: 'blur(100px)' }}></div>
      <div className="position-absolute bottom-0 end-0 translate-middle-x rounded-circle bg-purple opacity-20 filter-blur" style={{ width: 500, height: 500, filter: 'blur(120px)' }}></div>

      <div className="card border-0 bg-white bg-opacity-10 backdrop-blur rounded-4 p-4 p-md-5 shadow-2xl z-2" style={{ maxWidth: 460, width: '100%', backdropFilter: 'blur(16px)', border: '1px solid rgba(255,255,255,0.15)' }}>
        <div className="text-center mb-4">
          <div className="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-4 mb-3 shadow-lg" style={{ width: 64, height: 64 }}>
            <i className="bi bi-cup-hot-fill fs-2"></i>
          </div>
          <h3 className="fw-bold text-white mb-1">Gourmet Master</h3>
          <p className="text-slate-300" style={{ fontSize: '0.88rem' }}>Système de Gestion de Restaurant & POS</p>
        </div>

        <form onSubmit={handleSubmit} className="mb-4">
          <div className="mb-3">
            <label className="form-label text-slate-300 small fw-medium">Nom d'utilisateur</label>
            <div className="input-group">
              <span className="input-group-text bg-white bg-opacity-10 border-0 text-white"><i className="bi bi-person"></i></span>
              <input
                type="text"
                className="form-control bg-white bg-opacity-10 border-0 text-white placeholder-slate ps-3"
                value={username}
                onChange={(e) => setUsername(e.target.value)}
                placeholder="Entrez votre identifiant"
                required
              />
            </div>
          </div>

          <div className="mb-4">
            <label className="form-label text-slate-300 small fw-medium">Mot de passe</label>
            <div className="input-group">
              <span className="input-group-text bg-white bg-opacity-10 border-0 text-white"><i className="bi bi-lock"></i></span>
              <input
                type="password"
                className="form-control bg-white bg-opacity-10 border-0 text-white placeholder-slate ps-3"
                value={password}
                onChange={(e) => setPassword(e.target.value)}
                placeholder="••••••••"
                required
              />
            </div>
          </div>

          <button type="submit" className="btn btn-primary w-100 py-2.5 rounded-3 fw-semibold shadow-lg text-white">
            Connexion au Système
          </button>
        </form>

        <div className="border-top border-white border-opacity-10 pt-3">
          <p className="text-center text-slate-400 small mb-2">Accès rapide par Rôle (Démo) :</p>
          <div className="d-grid grid-2 gap-2">
            <button className="btn btn-sm btn-outline-light rounded-3 d-flex align-items-center justify-content-center gap-2" onClick={() => handleQuickRole('Admin')}>
              <i className="bi bi-shield-check text-warning"></i> Admin
            </button>
            <button className="btn btn-sm btn-outline-light rounded-3 d-flex align-items-center justify-content-center gap-2" onClick={() => handleQuickRole('Waiter')}>
              <i className="bi bi-person-walking text-cyan"></i> Serveur
            </button>
            <button className="btn btn-sm btn-outline-light rounded-3 d-flex align-items-center justify-content-center gap-2" onClick={() => handleQuickRole('Cashier')}>
              <i className="bi bi-cash-coin text-success"></i> Caisse
            </button>
            <button className="btn btn-sm btn-outline-light rounded-3 d-flex align-items-center justify-content-center gap-2" onClick={() => handleQuickRole('Chef')}>
              <i className="bi bi-fire text-danger"></i> Cuisinier
            </button>
          </div>
        </div>
      </div>
    </div>
  );
};
