import axios from 'axios';

// Base API URL
const API_BASE_URL = 'http://localhost/restaurant-app/backend/api';

const api = axios.create({
  baseURL: API_BASE_URL,
  headers: {
    'Content-Type': 'application/json',
  },
  timeout: 10000,
});

api.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('token');
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
  },
  (error) => Promise.reject(error)
);

api.interceptors.response.use(
  (response) => response.data,
  (error) => {
    if (error.response && error.response.status === 401) {
      localStorage.removeItem('token');
      localStorage.removeItem('user');
    }
    return Promise.reject(error.response ? error.response.data : error);
  }
);

// Authentiques Données Algériennes (Plats traditionnels & Tarifs en DA)
export const MOCK_DATA = {
  user: {
    id: 1,
    username: 'admin',
    full_name: 'Chef Karim El Bahdja',
    email: 'contact@elbahdja-resto.dz',
    role: 'Admin',
    avatar: 'https://images.unsplash.com/photo-1577219491135-ce391730fb2c?auto=format&fit=crop&q=80&w=200',
  },

  tables: [
    { id: 1, table_number: 'T-01 Casbah', capacity: 2, location: 'Salle Principale', status: 'available', current_order_id: null },
    { id: 2, table_number: 'T-02 Djurdjura', capacity: 4, location: 'Salle Principale', status: 'occupied', current_order_id: 101, elapsed: '35m' },
    { id: 3, table_number: 'T-03 Aurès', capacity: 4, location: 'Salon Traditionnel', status: 'reserved', reservation_name: 'Famille Benali 19h30', current_order_id: null },
    { id: 4, table_number: 'T-04 Saoura', capacity: 6, location: 'Terrace El Bahdja', status: 'occupied', current_order_id: 102, elapsed: '20m' },
    { id: 5, table_number: 'T-05 Hoggar', capacity: 2, location: 'Terrace El Bahdja', status: 'available', current_order_id: null },
    { id: 6, table_number: 'T-06 VIP El-Djazair', capacity: 8, location: 'Salon VIP', status: 'cleaning', current_order_id: null },
    { id: 7, table_number: 'T-07 Tassili', capacity: 4, location: 'Salon Traditionnel', status: 'available', current_order_id: null },
    { id: 8, table_number: 'T-08 Gouraya', capacity: 4, location: 'Terrace El Bahdja', status: 'occupied', current_order_id: 103, elapsed: '45m' },
  ],

  categories: [
    { id: 1, name: 'Entrées & Soupes', icon: 'bi-cup-hot', count: 6 },
    { id: 2, name: 'Plats Traditionnels', icon: 'bi-fire', count: 8 },
    { id: 3, name: 'Grillades & Kebabs', icon: 'bi-grid-fill', count: 6 },
    { id: 4, name: 'Pâtisseries Algériennes', icon: 'bi-pie-chart', count: 6 },
    { id: 5, name: 'Boissons & Thés', icon: 'bi-cup-straw', count: 5 },
  ],

  menuItems: [
    {
      id: 1,
      category_id: 1,
      name: 'Chorba Frik au Bourek Viande',
      price: 650,
      is_available: true,
      image: 'https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&q=80&w=400',
      description: 'Soupe traditionnelle algéroise au blé concassé, viande d\'agneau, coriandre et bourek croustillant à la viande hachée.'
    },
    {
      id: 2,
      category_id: 1,
      name: 'Chorba Beïda (Blanche Algéroise)',
      price: 550,
      is_available: true,
      image: 'https://images.unsplash.com/photo-1547592166-23ac45744acd?auto=format&fit=crop&q=80&w=400',
      description: 'Soupe veloutée au poulet, vermicelles, cannelle, liée à la l\'aqda (jaune d\'œuf et jus de citron).'
    },
    {
      id: 3,
      category_id: 2,
      name: 'Couscous Royal d\'Agneau & Merguez',
      price: 2400,
      is_available: true,
      image: 'https://images.unsplash.com/photo-1585937421612-70a008356fbe?auto=format&fit=crop&q=80&w=400',
      description: 'Semoule fine roulée à la main, gigot d\'agneau fondant, légumes de saison et merguez artisanale grillée.'
    },
    {
      id: 4,
      category_id: 2,
      name: 'Rechta Algéroise au Poulet',
      price: 1800,
      is_available: true,
      image: 'https://images.unsplash.com/photo-1626777552726-4a6b54c97e46?auto=format&fit=crop&q=80&w=400',
      description: 'Nouilles artisanales vapeur servies avec sauce blanche parfumée à la cannelle, navets frais et poulet doré.'
    },
    {
      id: 5,
      category_id: 2,
      name: 'Chakhchoukha de Biskra',
      price: 1950,
      is_available: true,
      image: 'https://images.unsplash.com/photo-1541544741938-0af808871cc0?auto=format&fit=crop&q=80&w=400',
      description: 'Feuilles de pâte fines effilochées à la main, sauce rouge pimentée aux épices du Sud, agneau et pois chiches.'
    },
    {
      id: 6,
      category_id: 2,
      name: 'Tajine Zitoune Poulet & Champignons',
      price: 1700,
      is_available: true,
      image: 'https://images.unsplash.com/photo-1514944288352-fffac99f0bdf?auto=format&fit=crop&q=80&w=400',
      description: 'Cuisse de poulet dorée mijotée aux olives vertes dessalées et carottes caramélisées.'
    },
    {
      id: 7,
      category_id: 2,
      name: 'Lham Lahlou (Tajine Sucré aux Pruneaux)',
      price: 1600,
      is_available: true,
      image: 'https://images.unsplash.com/photo-1565299585323-38d6b0865b47?auto=format&fit=crop&q=80&w=400',
      description: 'Viande tendrement mijotée au sirop de fleur d\'oranger, pruneaux, abricots secs et amandes effilées.'
    },
    {
      id: 8,
      category_id: 3,
      name: 'Brochettes d\'Agneau Mariné Kebab',
      price: 2100,
      is_available: true,
      image: 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&q=80&w=400',
      description: 'Brochettes d\'agneau tendres mariné aux épices ras-el-hanout, cuites au charbon de bois avec frites maison.'
    },
    {
      id: 9,
      category_id: 4,
      name: 'Kalbelouz Artisanal au Miel & Amandes',
      price: 350,
      is_available: true,
      image: 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&q=80&w=400',
      description: 'Gâteau traditionnel de semoule aux amandes généreusement imbibé de sirop à la fleur d\'oranger.'
    },
    {
      id: 10,
      category_id: 4,
      name: 'Makroudh El Louz & Baklawa',
      price: 450,
      is_available: true,
      image: 'https://images.unsplash.com/photo-1568571780765-9276ac8b75a2?auto=format&fit=crop&q=80&w=400',
      description: 'Assortiment de douceurs aux amandes fraîches, sucre glace raffiné et miel pur.'
    },
    {
      id: 11,
      category_id: 5,
      name: 'Hamoud Boualem Selecto 33cl',
      price: 150,
      is_available: true,
      image: 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?auto=format&fit=crop&q=80&w=400',
      description: 'Boisson gazeuse légendaire algérienne au caramel et extraits de fruits.'
    },
    {
      id: 12,
      category_id: 5,
      name: 'Thé à la Menthe Fraîche & Pignons',
      price: 250,
      is_available: true,
      image: 'https://images.unsplash.com/photo-1576092768241-dec231879fc3?auto=format&fit=crop&q=80&w=400',
      description: 'Thé vert vertueux infusé aux feuilles de menthe fraîche avec pignons dorés.'
    }
  ],

  orders: [
    {
      id: 101,
      order_number: 'ORD-DZ-2026-001',
      table_number: 'T-02 Djurdjura',
      customer_name: 'Khaled Benali',
      type: 'dine_in',
      status: 'preparing',
      created_at: '13:10',
      total_amount: 5450,
      items: [
        { name: 'Couscous Royal d\'Agneau', quantity: 2, price: 2400 },
        { name: 'Chorba Frik au Bourek', quantity: 1, price: 650 }
      ]
    },
    {
      id: 102,
      order_number: 'ORD-DZ-2026-002',
      table_number: 'T-04 Saoura',
      customer_name: 'Amine Cherif',
      type: 'dine_in',
      status: 'ready',
      created_at: '13:25',
      total_amount: 3950,
      items: [
        { name: 'Rechta Algéroise au Poulet', quantity: 2, price: 1800 },
        { name: 'Thé à la Menthe Fraîche', quantity: 1, price: 350 }
      ]
    },
    {
      id: 103,
      order_number: 'ORD-DZ-2026-003',
      table_number: 'Emporter',
      customer_name: 'Yacine Brahimi',
      type: 'takeaway',
      status: 'pending',
      created_at: '13:30',
      total_amount: 2300,
      items: [
        { name: 'Tajine Zitoune Poulet', quantity: 1, price: 1700 },
        { name: 'Chorba Frik au Bourek', quantity: 1, price: 600 }
      ]
    }
  ],

  reservations: [
    { id: 1, customer_name: 'Famille Benali', phone: '05 50 12 34 56', guests: 4, date: '2026-08-14', time: '19:30', table_number: 'T-03 Aurès', status: 'confirmed' },
    { id: 2, customer_name: 'Sid-Ali Mansouri', phone: '06 61 98 76 54', guests: 2, date: '2026-08-14', time: '20:00', table_number: 'T-05 Hoggar', status: 'pending' },
    { id: 3, customer_name: 'Dr. Meriem Belkacem', phone: '07 70 55 44 33', guests: 6, date: '2026-08-14', time: '20:30', table_number: 'T-04 Saoura', status: 'confirmed' },
  ],

  dashboardStats: {
    todayRevenue: 148500,
    revenueChange: '+22.5%',
    activeOrders: 14,
    occupiedTables: 5,
    totalTables: 8,
    todayReservations: 24,
    popularItem: 'Couscous Royal d\'Agneau',
  }
};

export default api;
