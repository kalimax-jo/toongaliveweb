import { createRouter, createWebHistory } from 'vue-router';

const routes = [
  // Auth Routes
  { path: '/account', name: 'Account', component: () => import('../pages/Account.vue') },
  { path: '/account/payment-methods', name: 'Account.PaymentMethods', component: () => import('../pages/PaymentMethods.vue') },
  { path: '/login', name: 'Login', component: () => import('../pages/Auth/Login.vue') },
  { path: '/register', name: 'Register', component: () => import('../pages/Auth/Register.vue') },
  { path: '/profile', name: 'Profile', component: () => import('../pages/Auth/Profile.vue') },
  // Handle previously generated /build/login links by redirecting
  { path: '/build/login', redirect: '/login' },
  {
    path: '/categories',
    name: 'Categories',
  // Optional layout; if you don't have it, router will still work because children specify components
  component: () => import('../pages/Categories/CategoryRoot.vue'),
    redirect: '/categories/travel/flights',
    children: [
      // Travel
  { path: 'travel/flights', name: 'Travel.Flights', component: () => import('../pages/Categories/Travel/FlightsPage.vue') },
  { path: 'travel/flights/:id', name: 'Travel.FlightDetails', component: () => import('../pages/Categories/Travel/FlightDetails.vue'), props: true },
  { path: 'travel/hotels', name: 'Travel.Hotels', component: () => import('../pages/Categories/Travel/HotelsPage.vue') },
  { path: 'travel/hotels/:id', name: 'Travel.HotelDetails', component: () => import('../pages/Categories/Travel/HotelDetails.vue'), props: true },

      // Cars
  { path: 'cars', name: 'Cars.Main', component: () => import('../pages/Categories/Cars/CarMain.vue') },
  { path: 'cars/rent', name: 'Cars.Rent', component: () => import('../pages/Categories/Cars/RentPage.vue') },
  { path: 'cars/rent/:id', name: 'Cars.RentDetails', component: () => import('../pages/Categories/Cars/CarDetails.vue'), props: true },
  { path: 'cars/buy', name: 'Cars.Buy', component: () => import('../pages/Categories/Cars/BuyPage.vue') },

      // Houses
  { path: 'houses', name: 'Houses.Main', component: () => import('../pages/Categories/Houses/HouseMain.vue') },
  { path: 'houses/rent', name: 'Houses.Rent', component: () => import('../pages/Categories/Houses/RentPage.vue') },
  // Houses sale page removed; route omitted
  // Furniture page removed; route intentionally omitted

      // Electronics
  { path: 'electronics', name: 'Electronics.Main', component: () => import('../pages/Categories/Electronics/ElectronicsLanding.vue') },

      // Beverage
  { path: 'beverage', name: 'Beverage.Main', component: () => import('../pages/Categories/Beverage/BeverageLanding.vue') },

  // Experience
  { path: 'experience', name: 'Experience.Main', component: () => import('../pages/Categories/Experience/ExperienceLanding.vue') },

  // Nightlife (SPA removed) - routes intentionally omitted to prevent bundling the Reels SPA
    ],
  },
];

const router = createRouter({
  // Force base to root so routes are /..., not /build/...
  history: createWebHistory('/'),
  routes,
});

export default router;
