import React, { useState } from 'react';
import { useApp } from '../context/AppContext';
import { MOCK_DATA } from '../services/api';
import { useLocation, useNavigate } from 'react-router-dom';

export const POSPage = () => {
  const location = useLocation();
  const navigate = useNavigate();
  const { menuItems, addOrder, tables } = useApp();

  const [selectedTable, setSelectedTable] = useState(location.state?.table || 'T-01 Casbah');
  const [orderType, setOrderType] = useState('dine_in');
  const [customerName, setCustomerName] = useState('');
  const [activeCategory, setActiveCategory] = useState('All');
  const [searchQuery, setSearchQuery] = useState('');
  const [cartItems, setCartItems] = useState([]);

  const addToCart = (item) => {
    const existing = cartItems.find((ci) => ci.id === item.id);
    if (existing) {
      setCartItems(cartItems.map((ci) => ci.id === item.id ? { ...ci, quantity: ci.quantity + 1 } : ci));
    } else {
      setCartItems([...cartItems, { ...item, quantity: 1 }]);
    }
  };

  const updateQuantity = (id, delta) => {
    setCartItems(cartItems.map((ci) => {
      if (ci.id === id) {
        const newQty = ci.quantity + delta;
        return newQty > 0 ? { ...ci, quantity: newQty } : null;
      }
      return ci;
    }).filter(Boolean));
  };

  const subtotal = cartItems.reduce((acc, item) => acc + item.price * item.quantity, 0);
  const tax = subtotal * 0.05; // 5% TVA
  const total = subtotal + tax;

  const handlePlaceOrder = () => {
    if (cartItems.length === 0) return;

    addOrder({
      table_number: selectedTable,
      customer_name: customerName || 'Client Passage',
      type: orderType,
      total_amount: total,
      items: cartItems.map(item => ({
        name: item.name,
        quantity: item.quantity,
        price: item.price
      }))
    });

    alert(`Commande enregistrée avec succès pour la table ${selectedTable} !\nTotal: ${total.toLocaleString('fr-DZ')} DA`);
    setCartItems([]);
    setCustomerName('');
    navigate('/orders');
  };

  const filteredMenuItems = menuItems.filter((item) => {
    const matchesCat = activeCategory === 'All' || item.category_id === parseInt(activeCategory);
    const matchesSearch = item.name.toLowerCase().includes(searchQuery.toLowerCase());
    return matchesCat && matchesSearch;
  });

  return (
    <div className="pos-page" style={{ height: 'calc(100vh - 110px)' }}>
      <div className="row h-100 g-3">
        {/* Left Side: Algerian Dishes Grid */}
        <div className="col-12 col-lg-7 col-xl-8 d-flex flex-column h-100">
          <div className="card border-0 shadow-xs rounded-4 p-3 bg-white flex-grow-1 d-flex flex-column">
            {/* Top Toolbar */}
            <div className="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between mb-3 gap-2">
              <div className="d-flex align-items-center gap-2">
                <div className="bg-success text-white rounded-3 p-2 d-flex align-items-center justify-content-center">
                  <i className="bi bi-calculator-fill fs-5"></i>
                </div>
                <div>
                  <h5 className="fw-bold mb-0 gradient-text-emerald">Prise de Commande POS</h5>
                  <small className="text-muted">Cuisine & Spécialités Algériennes</small>
                </div>
              </div>

              <div className="input-group" style={{ maxWidth: 260 }}>
                <span className="input-group-text bg-light border-end-0"><i className="bi bi-search text-muted"></i></span>
                <input
                  type="text"
                  className="form-control form-control-sm bg-light border-start-0 ps-0"
                  placeholder="Chercher Couscous, Rechta..."
                  value={searchQuery}
                  onChange={(e) => setSearchQuery(e.target.value)}
                />
              </div>
            </div>

            {/* Category Pills */}
            <div className="d-flex gap-2 mb-3 overflow-auto pb-2 border-bottom">
              <button
                className={`btn btn-sm rounded-pill px-3 text-nowrap ${activeCategory === 'All' ? 'btn-success' : 'btn-outline-secondary'}`}
                onClick={() => setActiveCategory('All')}
              >
                Toute la Carte
              </button>
              {MOCK_DATA.categories.map((c) => (
                <button
                  key={c.id}
                  className={`btn btn-sm rounded-pill px-3 text-nowrap ${activeCategory === c.id.toString() ? 'btn-success' : 'btn-outline-secondary'}`}
                  onClick={() => setActiveCategory(c.id.toString())}
                >
                  <i className={`bi ${c.icon} me-1`}></i> {c.name}
                </button>
              ))}
            </div>

            {/* Item Grid */}
            <div className="flex-grow-1 overflow-auto pe-1">
              <div className="row g-2">
                {filteredMenuItems.map((item) => (
                  <div key={item.id} className="col-6 col-sm-4 col-md-3">
                    <div
                      className="card border border-light rounded-3 p-2 bg-light hover-shadow-md transition-all cursor-pointer text-center h-100 d-flex flex-column align-items-center"
                      onClick={() => addToCart(item)}
                    >
                      <div className="overflow-hidden rounded-3 mb-2 w-100 position-relative" style={{ height: 85 }}>
                        <img src={item.image} alt={item.name} className="w-100 h-100 object-fit-cover transition-all hover-scale" />
                      </div>
                      <div className="fw-semibold small text-truncate w-100" title={item.name}>{item.name}</div>
                      <div className="fw-bold text-success mt-auto pt-1">{item.price.toLocaleString('fr-DZ')} DA</div>
                    </div>
                  </div>
                ))}
              </div>
            </div>
          </div>
        </div>

        {/* Right Side: Ticket Cart */}
        <div className="col-12 col-lg-5 col-xl-4 h-100">
          <div className="card border-0 shadow-xs rounded-4 p-3 bg-white h-100 d-flex flex-column hover-shadow-md">
            {/* Header Info */}
            <div className="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
              <h6 className="fw-bold mb-0">Ticket de Commande (DA)</h6>
              <div className="btn-group btn-group-sm">
                <button className={`btn ${orderType === 'dine_in' ? 'btn-success' : 'btn-outline-success'}`} onClick={() => setOrderType('dine_in')}>Sur Place</button>
                <button className={`btn ${orderType === 'takeaway' ? 'btn-success' : 'btn-outline-success'}`} onClick={() => setOrderType('takeaway')}>A Emporter</button>
              </div>
            </div>

            {/* Table & Customer inputs */}
            <div className="row g-2 mb-3">
              <div className="col-6">
                <label className="form-label small text-muted mb-1">Table</label>
                <select className="form-select form-select-sm" value={selectedTable} onChange={(e) => setSelectedTable(e.target.value)}>
                  {tables.map((t) => (
                    <option key={t.id} value={t.table_number}>{t.table_number}</option>
                  ))}
                </select>
              </div>
              <div className="col-6">
                <label className="form-label small text-muted mb-1">Client (Optionnel)</label>
                <input
                  type="text"
                  className="form-control form-control-sm"
                  placeholder="Ex: Famille Benali"
                  value={customerName}
                  onChange={(e) => setCustomerName(e.target.value)}
                />
              </div>
            </div>

            {/* Cart Items List */}
            <div className="flex-grow-1 overflow-auto border-top border-bottom py-2">
              {cartItems.length === 0 ? (
                <div className="text-center py-5 text-muted">
                  <i className="bi bi-basket3 fs-1 d-block mb-2 text-slate-300"></i>
                  <span>Aucun plat sélectionné</span>
                </div>
              ) : (
                <ul className="list-group list-group-flush">
                  {cartItems.map((ci) => (
                    <li key={ci.id} className="list-group-item px-0 border-0 d-flex align-items-center justify-content-between py-2">
                      <div className="me-2 text-truncate" style={{ maxWidth: 160 }}>
                        <div className="fw-semibold small text-truncate">{ci.name}</div>
                        <small className="text-muted">{ci.price.toLocaleString('fr-DZ')} DA /u</small>
                      </div>

                      <div className="d-flex align-items-center gap-2">
                        <div className="btn-group btn-group-sm">
                          <button className="btn btn-light border p-1" style={{ width: 26, height: 26, lineHeight: 1 }} onClick={() => updateQuantity(ci.id, -1)}>-</button>
                          <span className="btn btn-light border disabled px-2 py-0 fw-bold small">{ci.quantity}</span>
                          <button className="btn btn-light border p-1" style={{ width: 26, height: 26, lineHeight: 1 }} onClick={() => updateQuantity(ci.id, 1)}>+</button>
                        </div>
                        <span className="fw-bold small text-success" style={{ width: 75, textAlign: 'right' }}>
                          {(ci.price * ci.quantity).toLocaleString('fr-DZ')} DA
                        </span>
                      </div>
                    </li>
                  ))}
                </ul>
              )}
            </div>

            {/* Total Summary Footer */}
            <div className="pt-3">
              <div className="d-flex justify-content-between small text-muted mb-1">
                <span>Sous-total HT</span>
                <span>{subtotal.toLocaleString('fr-DZ')} DA</span>
              </div>
              <div className="d-flex justify-content-between small text-muted mb-2">
                <span>TVA (5%)</span>
                <span>{tax.toLocaleString('fr-DZ')} DA</span>
              </div>
              <div className="d-flex justify-content-between fw-bold fs-5 text-dark border-top pt-2 mb-3">
                <span>TOTAL TTC</span>
                <span className="text-success">{total.toLocaleString('fr-DZ')} DA</span>
              </div>

              <button
                className="btn btn-success w-100 py-2.5 rounded-3 fw-bold shadow-sm d-flex align-items-center justify-content-center gap-2"
                disabled={cartItems.length === 0}
                onClick={handlePlaceOrder}
              >
                <i className="bi bi-send-check-fill"></i> Valider & Envoyer en Cuisine
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
};
