import React, { createContext, useContext, useState, useEffect } from 'react';
import { MOCK_DATA } from '../services/api';

const AppContext = createContext();

export const AppProvider = ({ children }) => {
  // Persistent Orders State
  const [orders, setOrders] = useState(() => {
    const saved = localStorage.getItem('elbahdja_orders');
    return saved ? JSON.parse(saved) : MOCK_DATA.orders;
  });

  // Persistent Tables State
  const [tables, setTables] = useState(() => {
    const saved = localStorage.getItem('elbahdja_tables');
    return saved ? JSON.parse(saved) : MOCK_DATA.tables;
  });

  // Persistent Menu State
  const [menuItems, setMenuItems] = useState(() => {
    const saved = localStorage.getItem('elbahdja_menu');
    return saved ? JSON.parse(saved) : MOCK_DATA.menuItems;
  });

  // Save to localStorage on change
  useEffect(() => {
    localStorage.setItem('elbahdja_orders', JSON.stringify(orders));
  }, [orders]);

  useEffect(() => {
    localStorage.setItem('elbahdja_tables', JSON.stringify(tables));
  }, [tables]);

  useEffect(() => {
    localStorage.setItem('elbahdja_menu', JSON.stringify(menuItems));
  }, [menuItems]);

  // Order Management Functions
  const advanceOrderStatus = (orderId) => {
    const statusFlow = {
      pending: 'preparing',
      preparing: 'ready',
      ready: 'served',
      served: 'completed',
    };

    setOrders((prevOrders) =>
      prevOrders.map((o) => {
        if (o.id === orderId) {
          const nextStatus = statusFlow[o.status] || 'completed';
          return { ...o, status: nextStatus };
        }
        return o;
      })
    );
  };

  const cancelOrder = (orderId) => {
    setOrders((prevOrders) =>
      prevOrders.map((o) => (o.id === orderId ? { ...o, status: 'cancelled' } : o))
    );
  };

  const addOrder = (newOrderData) => {
    const newOrder = {
      id: Date.now(),
      order_number: `ORD-DZ-2026-${String(orders.length + 1).padStart(3, '0')}`,
      status: 'pending',
      created_at: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
      ...newOrderData,
    };
    setOrders((prevOrders) => [newOrder, ...prevOrders]);
    return newOrder;
  };

  // Table Management Functions
  const updateTableStatus = (tableId, newStatus) => {
    setTables((prevTables) =>
      prevTables.map((t) => (t.id === tableId ? { ...t, status: newStatus } : t))
    );
  };

  // Menu Management Functions
  const toggleMenuItemAvailability = (itemId) => {
    setMenuItems((prevItems) =>
      prevItems.map((i) => (i.id === itemId ? { ...i, is_available: !i.is_available } : i))
    );
  };

  const addMenuItem = (itemData) => {
    const created = {
      id: Date.now(),
      ...itemData,
    };
    setMenuItems((prevItems) => [created, ...prevItems]);
  };

  return (
    <AppContext.Provider
      value={{
        orders,
        tables,
        menuItems,
        advanceOrderStatus,
        cancelOrder,
        addOrder,
        updateTableStatus,
        toggleMenuItemAvailability,
        addMenuItem,
      }}
    >
      {children}
    </AppContext.Provider>
  );
};

export const useApp = () => {
  const context = useContext(AppContext);
  if (!context) {
    throw new Error('useApp must be used within an AppProvider');
  }
  return context;
};
