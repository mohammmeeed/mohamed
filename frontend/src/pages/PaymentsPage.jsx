import React, { useState } from 'react';
import { MOCK_DATA } from '../services/api';

export const PaymentsPage = () => {
  const [orders, setOrders] = useState(MOCK_DATA.orders);
  const [selectedOrder, setSelectedOrder] = useState(null);
  const [paymentMethod, setPaymentMethod] = useState('cash');
  const [cashGiven, setCashGiven] = useState('');
  const [isPaid, setIsPaid] = useState(false);

  const handleProcessPayment = () => {
    if (!selectedOrder) return;
    setIsPaid(true);
    setTimeout(() => {
      setOrders(orders.map(o => o.id === selectedOrder.id ? { ...o, status: 'completed' } : o));
      alert(`Paiement de ${selectedOrder.total_amount.toLocaleString('fr-DZ')} DA validé par ${paymentMethod.toUpperCase()} pour la commande ${selectedOrder.order_number}`);
      setSelectedOrder(null);
      setIsPaid(false);
      setCashGiven('');
    }, 600);
  };

  return (
    <div className="payments-page">
      {/* Header */}
      <div className="mb-4">
        <h4 className="fw-bold mb-1 gradient-text-emerald">Caisse & Reglement des Additions (DA)</h4>
        <p className="text-muted mb-0" style={{ fontSize: '0.86rem' }}>Encaissement des factures en Dinars Algériens, impression des tickets de caisse</p>
      </div>

      <div className="row g-3">
        {/* Unpaid Orders List */}
        <div className="col-12 col-lg-7">
          <div className="card border-0 shadow-xs rounded-4 p-3 bg-white hover-shadow-md">
            <h6 className="fw-bold mb-3">Additions en Attente de Règlement</h6>
            <div className="table-responsive">
              <table className="table align-middle mb-0">
                <thead className="table-light text-muted small">
                  <tr>
                    <th>N° Addition</th>
                    <th>Table</th>
                    <th>Client</th>
                    <th>Total TTC (DA)</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  {orders.map((o) => (
                    <tr key={o.id} className={selectedOrder?.id === o.id ? 'table-success' : ''}>
                      <td className="fw-bold">{o.order_number}</td>
                      <td><span className="badge bg-light text-dark border">{o.table_number}</span></td>
                      <td>{o.customer_name}</td>
                      <td className="fw-bold text-success">{o.total_amount.toLocaleString('fr-DZ')} DA</td>
                      <td>
                        <button
                          className={`btn btn-sm rounded-pill ${selectedOrder?.id === o.id ? 'btn-success' : 'btn-outline-success'}`}
                          onClick={() => setSelectedOrder(o)}
                        >
                          Encaisser
                        </button>
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          </div>
        </div>

        {/* Payment Terminal Widget */}
        <div className="col-12 col-lg-5">
          <div className="card border-0 shadow-xs rounded-4 p-4 bg-white hover-shadow-md">
            <h6 className="fw-bold mb-3">Terminal de Caisse</h6>

            {selectedOrder ? (
              <div>
                <div className="p-3 bg-light rounded-3 mb-3">
                  <div className="d-flex justify-content-between mb-1">
                    <span className="text-muted small">N° Commande</span>
                    <span className="fw-bold">{selectedOrder.order_number}</span>
                  </div>
                  <div className="d-flex justify-content-between mb-1">
                    <span className="text-muted small">Table</span>
                    <span className="fw-bold">{selectedOrder.table_number}</span>
                  </div>
                  <div className="d-flex justify-content-between border-top pt-2 mt-2">
                    <span className="fw-bold">Montant à régler :</span>
                    <span className="fw-bold fs-5 text-success">{selectedOrder.total_amount.toLocaleString('fr-DZ')} DA</span>
                  </div>
                </div>

                <label className="form-label small fw-semibold">Mode de Règlement :</label>
                <div className="d-grid grid-3 gap-2 mb-3">
                  <button
                    className={`btn btn-sm py-2 rounded-3 d-flex flex-column align-items-center gap-1 ${paymentMethod === 'cash' ? 'btn-success' : 'btn-outline-secondary'}`}
                    onClick={() => setPaymentMethod('cash')}
                  >
                    <i className="bi bi-cash-stack fs-5"></i> Espèces (DA)
                  </button>
                  <button
                    className={`btn btn-sm py-2 rounded-3 d-flex flex-column align-items-center gap-1 ${paymentMethod === 'card' ? 'btn-success' : 'btn-outline-secondary'}`}
                    onClick={() => setPaymentMethod('card')}
                  >
                    <i className="bi bi-credit-card fs-5"></i> Carte CIB / Edahabia
                  </button>
                  <button
                    className={`btn btn-sm py-2 rounded-3 d-flex flex-column align-items-center gap-1 ${paymentMethod === 'mobile' ? 'btn-success' : 'btn-outline-secondary'}`}
                    onClick={() => setPaymentMethod('mobile')}
                  >
                    <i className="bi bi-qr-code-scan fs-5"></i> BaridiMob
                  </button>
                </div>

                {paymentMethod === 'cash' && (
                  <div className="mb-3">
                    <label className="form-label small fw-semibold">Montant donné par le client (DA)</label>
                    <input
                      type="number"
                      step="500"
                      className="form-control"
                      placeholder="Ex: 10000"
                      value={cashGiven}
                      onChange={(e) => setCashGiven(e.target.value)}
                    />
                    {cashGiven && parseFloat(cashGiven) >= selectedOrder.total_amount && (
                      <div className="alert alert-success mt-2 py-2 small fw-bold">
                        Rendu monnaie: {(parseFloat(cashGiven) - selectedOrder.total_amount).toLocaleString('fr-DZ')} DA
                      </div>
                    )}
                  </div>
                )}

                <button
                  className="btn btn-success w-100 py-2.5 rounded-3 fw-bold text-white shadow-sm mt-2"
                  disabled={isPaid}
                  onClick={handleProcessPayment}
                >
                  {isPaid ? 'Validation...' : 'Valider & Imprimer Reçu DA'}
                </button>
              </div>
            ) : (
              <div className="text-center py-5 text-muted">
                <i className="bi bi-cash-coin fs-1 d-block mb-2 text-slate-300"></i>
                <span>Sélectionnez une addition dans la liste à gauche</span>
              </div>
            )}
          </div>
        </div>
      </div>
    </div>
  );
};
