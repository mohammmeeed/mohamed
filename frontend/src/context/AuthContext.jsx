import React, { createContext, useContext, useState, useEffect } from 'react';
import { MOCK_DATA } from '../services/api';

const AuthContext = createContext();

export const AuthProvider = ({ children }) => {
  const [user, setUser] = useState(() => {
    const savedUser = localStorage.getItem('user');
    return savedUser ? JSON.parse(savedUser) : MOCK_DATA.user;
  });

  const [token, setToken] = useState(() => {
    return localStorage.getItem('token') || 'demo-mock-token-2026';
  });

  const login = (userData, authToken) => {
    setUser(userData);
    setToken(authToken);
    localStorage.setItem('user', JSON.stringify(userData));
    localStorage.setItem('token', authToken);
  };

  const logout = () => {
    setUser(null);
    setToken(null);
    localStorage.removeItem('user');
    localStorage.removeItem('token');
  };

  const demoLogin = (role = 'Admin') => {
    const demoUsers = {
      Admin: { id: 1, username: 'admin', full_name: 'Chef Michel (Admin)', role: 'Admin', avatar: 'https://images.unsplash.com/photo-1577219491135-ce391730fb2c?auto=format&fit=crop&q=80&w=200' },
      Waiter: { id: 2, username: 'waiter', full_name: 'Alex G. (Serveur)', role: 'Waiter', avatar: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=200' },
      Cashier: { id: 3, username: 'cashier', full_name: 'Sarah L. (Caissière)', role: 'Cashier', avatar: 'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&q=80&w=200' },
      Chef: { id: 4, username: 'chef', full_name: 'Marco B. (Chef Cuisinier)', role: 'Chef', avatar: 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&q=80&w=200' },
    };

    const selectedUser = demoUsers[role] || demoUsers.Admin;
    login(selectedUser, `demo-token-${role.toLowerCase()}`);
  };

  return (
    <AuthContext.Provider
      value={{
        user,
        token,
        isAuthenticated: !!token && !!user,
        role: user?.role || 'Admin',
        login,
        logout,
        demoLogin,
      }}
    >
      {children}
    </AuthContext.Provider>
  );
};

export const useAuth = () => {
  const context = useContext(AuthContext);
  if (!context) {
    throw new Error('useAuth must be used within an AuthProvider');
  }
  return context;
};
