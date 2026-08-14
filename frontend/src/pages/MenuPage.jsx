import React, { useState } from 'react';
import { MOCK_DATA } from '../services/api';

export const MenuPage = () => {
  const [categories, setCategories] = useState(MOCK_DATA.categories);
  const [menuItems, setMenuItems] = useState(MOCK_DATA.menuItems);
  const [activeCategory, setActiveCategory] = useState('All');
  const [searchQuery, setSearchQuery] = useState('');
  const [showAddModal, setShowAddModal] = useState(false);
  const [newItem, setNewItem] = useState({ name: '', price: '', category_id: 1, description: '', is_available: true });

  const toggleAvailability = (id) => {
    setMenuItems(menuItems.map(item => item.id === id ? { ...item, is_available: !item.is_available } : item));
  };

  const handleAddItem = (e) => {
    e.preventDefault();
    const created = {
      id: Date.now(),
      name: newItem.name,
      price: parseFloat(newItem.price),
      category_id: parseInt(newItem.category_id),
      description: newItem.description,
      is_available: newItem.is_available,
      image: 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&q=80&w=400',
    };
    setMenuItems([created, ...menuItems]);
    setShowAddModal(false);
    setNewItem({ name: '', price: '', category_id: 1, description: '', is_available: true });
  };

  const filteredItems = menuItems.filter(item => {
    const matchesCategory = activeCategory === 'All' || item.category_id === parseInt(activeCategory);
    const matchesSearch = item.name.toLowerCase().includes(searchQuery.toLowerCase()) || item.description.toLowerCase().includes(searchQuery.toLowerCase());
    return matchesCategory && matchesSearch;
  });

  return (
    <div className="menu-page">
      {/* Header */}
      <div className="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
        <div>
          <h4 className="fw-bold mb-1 gradient-text-emerald">Carte & Gastronomie Algérienne</h4>
          <p className="text-muted mb-0" style={{ fontSize: '0.86rem' }}>Gérez vos plats traditionnels, desserts et boissons en Dinar Algérien (DA)</p>
        </div>
        <button className="btn btn-success rounded-pill px-4 shadow-sm" onClick={() => setShowAddModal(true)}>
          <i className="bi bi-plus-lg me-1"></i> Ajouter une Spécialité
        </button>
      </div>

      {/* Categories & Search Toolbar */}
      <div className="row g-3 align-items-center mb-4">
        <div className="col-12 col-md-8">
          <div className="d-flex flex-wrap gap-2">
            <button
              className={`btn btn-sm rounded-pill px-3 ${activeCategory === 'All' ? 'btn-success' : 'btn-outline-secondary'}`}
              onClick={() => setActiveCategory('All')}
            >
              Tous les Plats ({menuItems.length})
            </button>
            {categories.map((cat) => (
              <button
                key={cat.id}
                className={`btn btn-sm rounded-pill px-3 ${activeCategory === cat.id.toString() ? 'btn-success' : 'btn-outline-secondary'}`}
                onClick={() => setActiveCategory(cat.id.toString())}
              >
                <i className={`bi ${cat.icon} me-1`}></i> {cat.name}
              </button>
            ))}
          </div>
        </div>

        <div className="col-12 col-md-4">
          <div className="input-group">
            <span className="input-group-text bg-white border-end-0"><i className="bi bi-search text-muted"></i></span>
            <input
              type="text"
              className="form-control border-start-0 ps-0"
              placeholder="Rechercher Couscous, Tajine..."
              value={searchQuery}
              onChange={(e) => setSearchQuery(e.target.value)}
            />
          </div>
        </div>
      </div>

      {/* Grid of Menu Cards */}
      <div className="row g-3">
        {filteredItems.map((item) => (
          <div key={item.id} className="col-12 col-sm-6 col-lg-4 col-xl-3">
            <div className="card border-0 shadow-xs rounded-4 bg-white h-100 overflow-hidden hover-shadow-md transition-all">
              <div className="position-relative" style={{ height: 170 }}>
                <img src={item.image} alt={item.name} className="w-100 h-100 object-fit-cover" />
                <span className="position-absolute top-0 end-0 m-2 badge bg-success bg-opacity-90 backdrop-blur text-white px-3 py-1.5 rounded-pill fw-bold" style={{ fontSize: '0.85rem' }}>
                  {item.price.toLocaleString('fr-DZ')} DA
                </span>
              </div>

              <div className="card-body p-3 d-flex flex-column">
                <h6 className="fw-bold mb-1">{item.name}</h6>
                <p className="text-muted small mb-3 flex-grow-1" style={{ fontSize: '0.8rem', lineHeight: '1.4' }}>
                  {item.description}
                </p>

                <div className="d-flex align-items-center justify-content-between pt-2 border-top">
                  <span className={`badge ${item.is_available ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle'}`}>
                    {item.is_available ? 'Disponible' : 'Épuisé'}
                  </span>

                  <div className="form-check form-switch m-0">
                    <input
                      className="form-check-input cursor-pointer"
                      type="checkbox"
                      checked={item.is_available}
                      onChange={() => toggleAvailability(item.id)}
                    />
                  </div>
                </div>
              </div>
            </div>
          </div>
        ))}
      </div>

      {/* Add Item Modal */}
      {showAddModal && (
        <div className="modal d-block bg-dark bg-opacity-50 backdrop-blur z-3">
          <div className="modal-dialog modal-dialog-centered">
            <div className="modal-content rounded-4 border-0 shadow-2xl">
              <div className="modal-header border-0">
                <h5 className="modal-title fw-bold">Nouveau Plat Algérien</h5>
                <button className="btn-close" onClick={() => setShowAddModal(false)}></button>
              </div>

              <form onSubmit={handleAddItem}>
                <div className="modal-body py-2">
                  <div className="mb-3">
                    <label className="form-label small fw-semibold">Nom du Plat</label>
                    <input
                      type="text"
                      className="form-control"
                      placeholder="Ex: Tajine Zitoun"
                      value={newItem.name}
                      onChange={(e) => setNewItem({ ...newItem, name: e.target.value })}
                      required
                    />
                  </div>

                  <div className="row g-2 mb-3">
                    <div className="col-6">
                      <label className="form-label small fw-semibold">Prix en DA</label>
                      <input
                        type="number"
                        step="50"
                        className="form-control"
                        placeholder="1500"
                        value={newItem.price}
                        onChange={(e) => setNewItem({ ...newItem, price: e.target.value })}
                        required
                      />
                    </div>
                    <div className="col-6">
                      <label className="form-label small fw-semibold">Catégorie</label>
                      <select
                        className="form-select"
                        value={newItem.category_id}
                        onChange={(e) => setNewItem({ ...newItem, category_id: e.target.value })}
                      >
                        {categories.map((c) => (
                          <option key={c.id} value={c.id}>{c.name}</option>
                        ))}
                      </select>
                    </div>
                  </div>

                  <div className="mb-3">
                    <label className="form-label small fw-semibold">Description & Épices</label>
                    <textarea
                      className="form-control"
                      rows="3"
                      placeholder="Ingrédients et détails culinaires..."
                      value={newItem.description}
                      onChange={(e) => setNewItem({ ...newItem, description: e.target.value })}
                    ></textarea>
                  </div>
                </div>

                <div className="modal-footer border-0">
                  <button type="button" className="btn btn-light rounded-pill px-3" onClick={() => setShowAddModal(false)}>Annuler</button>
                  <button type="submit" className="btn btn-success rounded-pill px-4">Ajouter la Spécialité</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      )}
    </div>
  );
};
