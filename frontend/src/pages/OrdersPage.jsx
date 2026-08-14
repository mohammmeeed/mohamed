import React, { useState } from 'react';
import { useApp } from '../context/AppContext';

export const OrdersPage = () => {
  const { orders, advanceOrderStatus, cancelOrder } = useApp();
  const [filterStatus, setFilterStatus] = useState('All');

  const getStatusBadge = (status) => {
    switch (status) {
      case 'pending': return { bg: 'bg-primary text-white', label: 'Nouvelle' };
      case 'preparing': return { bg: 'bg-warning text-dark', label: 'En Préparation (Cuisine)' };
      case 'ready': return { bg: 'bg-success text-white', label: 'Prête à servir' };
      case 'served': return { bg: 'bg-info text-white', label: 'Servie à table' };
      case 'completed': return { bg: 'bg-secondary text-white', label: 'Payée & Terminée' };
      case 'cancelled': return { bg: 'bg-danger text-white', label: 'Annulée' };
      default: return { bg: 'bg-secondary text-white', label: status };
    }
  };

  const filteredOrders = orders.filter((o) => (filterStatus === 'All' ? true : o.status === filterStatus));

  return (
    <div className="orders-page">
      {/* Header */}
      <div className="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
        <div>
          <h4 className="fw-bold mb-1 gradient-text-emerald">Suivi & Écran Cuisine (KDS)</h4>
          <p className="text-muted mb-0" style={{ fontSize: '0.86rem' }}>Mise à jour en temps réel du statut des plats et préparation</p>
        </div>

        {/* Status Filters */}
        <div className="d-flex flex-wrap gap-2">
          {['All', 'pending', 'preparing', 'ready', 'served', 'completed'].map((status) => (
            <button
              key={status}
              className={`btn btn-sm rounded-pill px-3 ${filterStatus === status ? 'btn-success' : 'btn-outline-secondary'}`}
              onClick={() => setFilterStatus(status)}
            >
              {status === 'All' ? 'Toutes' : status === 'pending' ? 'Nouvelles' : status === 'preparing' ? 'En Cuisine' : status === 'ready' ? 'Prêtes' : status === 'served' ? 'Servies' : 'Terminées'}
            </button>
          ))}
        </div>
      </div>

      {/* Orders Kanban Grid */}
      <div className="row g-3">
        {filteredOrders.length === 0 ? (
          <div className="col-12 text-center py-5 text-muted">
            <i className="bi bi-inbox fs-1 d-block mb-2 text-slate-300"></i>
            <span>Aucune commande pour ce filtre</span>
          </div>
        ) : (
          filteredOrders.map((order) => {
            const badge = getStatusBadge(order.status);
            return (
              <div key={order.id} className="col-12 col-md-6 col-xl-4">
                <div className="card border-0 shadow-xs rounded-4 p-3 bg-white h-100 d-flex flex-column hover-shadow-md">
                  {/* Header */}
                  <div className="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom">
                    <div>
                      <span className="fw-bold text-dark me-2">{order.order_number}</span>
                      <span className="badge bg-light text-dark border me-2">{order.table_number}</span>
                    </div>
                    <span className={`badge rounded-pill ${badge.bg}`}>{badge.label}</span>
                  </div>

                  <div className="d-flex align-items-center justify-content-between small text-muted mb-3">
                    <span><i className="bi bi-clock me-1"></i>Heure: {order.created_at}</span>
                    <span>Client: <strong>{order.customer_name || 'Anonyme'}</strong></span>
                  </div>

                  {/* Items List */}
                  <div className="flex-grow-1 bg-light rounded-3 p-2.5 mb-3">
                    <div className="fw-semibold small text-muted mb-1">Spécialités commandées :</div>
                    <ul className="list-unstyled mb-0 small">
                      {order.items.map((item, idx) => (
                        <li key={idx} className="d-flex justify-content-between py-1 border-bottom border-secondary border-opacity-10">
                          <span><strong className="text-success me-1">{item.quantity}x</strong> {item.name}</span>
                          <span className="fw-semibold">{(item.price * item.quantity).toLocaleString('fr-DZ')} DA</span>
                        </li>
                      ))}
                    </ul>
                  </div>

                  {/* Footer Controls */}
                  <div className="d-flex align-items-center justify-content-between pt-2 border-top mt-auto">
                    <div className="fw-bold fs-6">
                      Total: <span className="text-success">{order.total_amount.toLocaleString('fr-DZ')} DA</span>
                    </div>

                    <div className="d-flex gap-2">
                      {order.status !== 'completed' && order.status !== 'cancelled' && (
                        <button className="btn btn-sm btn-outline-danger rounded-pill" onClick={() => cancelOrder(order.id)}>
                          Annuler
                        </button>
                      )}
                      {order.status !== 'completed' && order.status !== 'cancelled' && (
                        <button className="btn btn-sm btn-success rounded-pill px-3" onClick={() => advanceOrderStatus(order.id)}>
                          {order.status === 'pending'
                            ? 'Lancer Cuisine'
                            : order.status === 'preparing'
                            ? 'Marquer Prêt (Plat Fait)'
                            : order.status === 'ready'
                            ? 'Marquer Servi'
                            : 'Terminer'}
                        </button>
                      )}
                    </div>
                  </div>
                </div>
              </div>
            );
          })
        )}
      </div>
    </div>
  );
};
