import React, { useState } from 'react';
import { useApp } from '../context/AppContext';
import { useNavigate } from 'react-router-dom';

export const TablesPage = () => {
  const navigate = useNavigate();
  const { tables, updateTableStatus } = useApp();
  const [activeFilter, setActiveFilter] = useState('All');
  const [selectedTable, setSelectedTable] = useState(null);

  const filteredTables = tables.filter((t) => {
    if (activeFilter === 'All') return true;
    return t.location === activeFilter || t.status === activeFilter.toLowerCase();
  });

  const handleStatusChange = (tableId, newStatus) => {
    updateTableStatus(tableId, newStatus);
    setSelectedTable(null);
  };

  const getStatusBadge = (status) => {
    switch (status) {
      case 'available': return { bg: 'bg-success text-white', label: 'Disponible' };
      case 'occupied': return { bg: 'bg-danger text-white', label: 'Occupée' };
      case 'reserved': return { bg: 'bg-warning text-dark', label: 'Réservée' };
      case 'cleaning': return { bg: 'bg-purple text-white', label: 'En Nettoyage' };
      default: return { bg: 'bg-secondary text-white', label: status };
    }
  };

  return (
    <div className="tables-page">
      {/* Header */}
      <div className="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
        <div>
          <h4 className="fw-bold mb-1 gradient-text-emerald">Plan de Salle & Tables — El Bahdja</h4>
          <p className="text-muted mb-0" style={{ fontSize: '0.86rem' }}>Gestion interactive de l'occupation des tables en temps réel</p>
        </div>

        {/* Filter Badges */}
        <div className="d-flex flex-wrap gap-2">
          {['All', 'Salle Principale', 'Salon Traditionnel', 'Terrace El Bahdja', 'Salon VIP', 'available', 'occupied', 'reserved'].map((filter) => (
            <button
              key={filter}
              className={`btn btn-sm rounded-pill px-3 text-capitalize ${
                activeFilter === filter ? 'btn-success shadow-sm' : 'btn-outline-secondary'
              }`}
              onClick={() => setActiveFilter(filter)}
            >
              {filter === 'All' ? 'Toutes' : filter === 'available' ? 'Disponibles' : filter === 'occupied' ? 'Occupées' : filter === 'reserved' ? 'Réservées' : filter}
            </button>
          ))}
        </div>
      </div>

      {/* Grid of Tables */}
      <div className="row g-3 mb-4">
        {filteredTables.map((table) => {
          const badge = getStatusBadge(table.status);
          return (
            <div key={table.id} className="col-12 col-sm-6 col-md-4 col-xl-3">
              <div
                className="card border-0 shadow-xs rounded-4 p-3 bg-white h-100 cursor-pointer transition-all hover-shadow-md position-relative overflow-hidden"
                onClick={() => setSelectedTable(table)}
                style={{ borderLeft: `5px solid ${table.status === 'available' ? '#10b981' : table.status === 'occupied' ? '#f43f5e' : table.status === 'reserved' ? '#f59e0b' : '#8b5cf6'}` }}
              >
                <div className="d-flex align-items-center justify-content-between mb-3">
                  <div className="d-flex align-items-center gap-2">
                    <div className="avatar-box bg-light rounded-3 d-flex align-items-center justify-content-center fw-bold text-dark px-2" style={{ height: 42 }}>
                      {table.table_number.split(' ')[0]}
                    </div>
                    <div>
                      <h6 className="fw-bold mb-0 text-truncate" style={{ maxWidth: 120 }}>{table.table_number}</h6>
                      <small className="text-muted"><i className="bi bi-geo-alt me-1"></i>{table.location}</small>
                    </div>
                  </div>
                  <span className={`badge rounded-pill ${badge.bg}`} style={{ fontSize: '0.72rem' }}>
                    {badge.label}
                  </span>
                </div>

                <div className="d-flex align-items-center justify-content-between text-muted small border-top pt-2 mt-auto">
                  <span><i className="bi bi-people me-1"></i>Capacité: <strong>{table.capacity} p.</strong></span>
                  {table.elapsed && <span className="text-danger fw-medium"><i className="bi bi-stopwatch me-1"></i>{table.elapsed}</span>}
                  {table.reservation_name && <span className="text-warning fw-medium text-truncate" style={{ maxWidth: 110 }}>{table.reservation_name}</span>}
                </div>
              </div>
            </div>
          );
        })}
      </div>

      {/* Table Detail Modal */}
      {selectedTable && (
        <div className="modal d-block bg-dark bg-opacity-50 backdrop-blur z-3">
          <div className="modal-dialog modal-dialog-centered">
            <div className="modal-content rounded-4 border-0 shadow-2xl">
              <div className="modal-header border-0 pb-0">
                <h5 className="modal-title fw-bold">Gestion Table {selectedTable.table_number}</h5>
                <button className="btn-close" onClick={() => setSelectedTable(null)}></button>
              </div>

              <div className="modal-body py-4">
                <div className="d-flex align-items-center justify-content-between p-3 bg-light rounded-3 mb-3">
                  <div>
                    <div className="text-muted small">Zone</div>
                    <div className="fw-bold">{selectedTable.location}</div>
                  </div>
                  <div>
                    <div className="text-muted small">Capacité</div>
                    <div className="fw-bold">{selectedTable.capacity} Couverts</div>
                  </div>
                  <div>
                    <div className="text-muted small">Statut actuel</div>
                    <span className={`badge rounded-pill ${getStatusBadge(selectedTable.status).bg}`}>
                      {getStatusBadge(selectedTable.status).label}
                    </span>
                  </div>
                </div>

                <h6 className="fw-bold mb-2">Changer le Statut :</h6>
                <div className="d-grid grid-2 gap-2 mb-3">
                  <button className="btn btn-outline-success btn-sm rounded-3 py-2" onClick={() => handleStatusChange(selectedTable.id, 'available')}>
                    <i className="bi bi-check-circle me-1"></i> Marquer Disponible
                  </button>
                  <button className="btn btn-outline-danger btn-sm rounded-3 py-2" onClick={() => handleStatusChange(selectedTable.id, 'occupied')}>
                    <i className="bi bi-person-fill me-1"></i> Marquer Occupée
                  </button>
                  <button className="btn btn-outline-warning btn-sm rounded-3 py-2" onClick={() => handleStatusChange(selectedTable.id, 'reserved')}>
                    <i className="bi bi-bookmark-fill me-1"></i> Marquer Réservée
                  </button>
                  <button className="btn btn-outline-purple btn-sm rounded-3 py-2" onClick={() => handleStatusChange(selectedTable.id, 'cleaning')}>
                    <i className="bi bi-stars me-1"></i> Marquer Nettoyage
                  </button>
                </div>
              </div>

              <div className="modal-footer border-0 pt-0">
                <button className="btn btn-success rounded-pill px-4" onClick={() => {
                  navigate('/pos', { state: { table: selectedTable.table_number } });
                }}>
                  <i className="bi bi-plus-circle me-1"></i> Prendre Commande sur {selectedTable.table_number}
                </button>
              </div>
            </div>
          </div>
        </div>
      )}
    </div>
  );
};
