import './bootstrap';
import './bootstrap-welcome';
import { createApp, h } from 'vue';
import axios from 'axios';
import router from './router';

// Configure axios to include CSRF token in all requests
const token = document.head.querySelector('meta[name="csrf-token"]');
if (token) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
} else {
    console.error('CSRF token not found: https://laravel.com/docs/csrf#csrf-x-csrf-token');
}

// Capture auth token returned as a query parameter (e.g., from Google OAuth)
(function captureAuthTokenFromQuery() {
    try {
        const url = new URL(window.location.href);
        const t = url.searchParams.get('token');
        if (!t) return;
        // Persist and set default header for API calls
        localStorage.setItem('auth_token', t);
        axios.defaults.headers.common['Authorization'] = `Bearer ${t}`;
        // Clean URL
        url.searchParams.delete('token');
        window.history.replaceState({}, document.title, url.toString());
        // Redirect user to their account dashboard if not already there
        if (window.location.pathname === '/' || window.location.pathname === '/login') {
            window.location.href = '/account';
        }
    } catch (_) { /* noop */ }
})();

// Set auth token from localStorage if exists
const authToken = localStorage.getItem('auth_token');
if (authToken) {
    axios.defaults.headers.common['Authorization'] = `Bearer ${authToken}`;
}

// Import your Vue components here
import ExampleComponent from './components/ExampleComponent.vue';
import AdminDashboard from './components/AdminDashboard.vue';
import AdminLayout from './components/AdminLayout.vue';
import CategoryManagement from './components/CategoryManagement.vue';
import VendorManagementNew from './components/VendorManagementNew.vue';
import VendorForm from './components/VendorForm.vue';
import VendorProducts from './components/VendorProducts.vue';
import ContractManagement from './components/ContractManagement.vue';
import ContractSettings from './components/ContractSettings.vue';
import UserManagement from './components/UserManagement.vue';
import TermsManagement from './components/TermsManagement.vue';
import LoginForm from './components/LoginForm.vue';
import SystemSettings from './components/SystemSettings.vue';
import ProductManagement from './components/ProductManagement.vue';
import ProductEditManagement from './components/ProductEditManagement.vue';
import ProductCreateManagement from './components/ProductCreateManagement.vue';
import ProductApproval from './components/ProductApproval.vue';
import AdminOrders from './components/AdminOrders.vue';
import SalesManagement from './components/SalesManagement.vue';
import AdminReelPreview from './components/AdminReelPreview.vue';
import RewardsManagement from './components/RewardsManagement.vue';
import NightlifeManagement from './components/NightlifeManagement.vue';
import PartnerManagement from './components/PartnerManagement.vue';
import PartnerManagementFocused from './components/PartnerManagementFocused.vue';
import OfferManagement from './components/OfferManagement.vue';
import PartnerCreate from './components/PartnerCreate.vue';
import OfferCreate from './components/OfferCreate.vue';
import OfferEdit from './components/OfferEdit.vue';
import OfferHistory from './components/OfferHistory.vue';
import PaymentManagement from './components/PaymentManagement.vue';
import AdsManagement from './components/AdsManagement.vue';
import AdsForm from './components/AdsForm.vue';
import CategoryForm from './components/CategoryForm.vue';
import CategoryCreateManagement from './components/CategoryCreateManagement.vue';
import CategoryEditManagement from './components/CategoryEditManagement.vue';
import CategoryLandingManagement from './components/CategoryLandingManagement.vue';
import SubcategoryManagement from './components/SubcategoryManagement.vue';
import AttributeManagement from './components/AttributeManagement.vue';
import VendorDashboard from './components/VendorDashboard.vue';
import VendorPayments from './components/VendorPayments.vue';
import VendorAnalytics from './components/VendorAnalytics.vue';
import VendorReports from './components/VendorReports.vue';
import VendorReelsInsights from './components/VendorReelsInsights.vue';
import VendorRewards from './components/VendorRewards.vue';
import VendorReviews from './components/VendorReviews.vue';
import VendorSupport from './components/VendorSupport.vue';
import UserDashboard from './components/UserDashboard.vue';
import VendorOrders from './components/VendorOrders.vue';
import PartnerDashboard from './components/PartnerDashboard.vue';
import AccountantDashboard from './components/AccountantDashboard.vue';
import DriverLayout from './components/driver/DriverLayout.vue';
import DriverDashboard from './components/driver/DriverDashboard.vue';
import DriverDeliveries from './components/driver/DriverDeliveries.vue';
import DriverSupport from './components/driver/DriverSupport.vue';
import DriverProfile from './components/driver/DriverProfile.vue';
import DriverConfirmDelivery from './components/driver/DriverConfirmDelivery.vue';
// Sales Portal components
import SalesLayout from './components/sales/SalesLayout.vue';
import SalesDashboard from './components/sales/SalesDashboard.vue';
import SalesVendorsList from './components/sales/SalesVendorsList.vue';
import SalesPartnerOnboarding from './components/sales/SalesPartnerOnboarding.vue';
import SalesProductCreate from './components/sales/SalesProductCreate.vue';
import SalesProductsList from './components/sales/SalesProductsList.vue';
import SalesOrdersList from './components/sales/SalesOrdersList.vue';
import SalesPaymentsList from './components/sales/SalesPaymentsList.vue';
import SalesTicketsBoard from './components/sales/SalesTicketsBoard.vue';
import SalesProfileSettings from './components/sales/SalesProfileSettings.vue';
import SalesOffersList from './components/sales/SalesOffersList.vue';
import SalesContractsView from './components/sales/SalesContractsView.vue';
import SalesAnalyticsOverview from './components/sales/SalesAnalyticsOverview.vue';
import SalesReportsHub from './components/sales/SalesReportsHub.vue';

// Public Pages
import PublicLayout from './layouts/PublicLayout.vue';
import ReelsLayout from './layouts/ReelsLayout.vue';
import ReelsPage from './pages/Categories/Nightlife/ReelsPage.vue';
import ReelVideo from './pages/Categories/Nightlife/components/ReelVideo.vue';
import ProductCardLux from './components/ProductCardLux.vue';

const app = createApp({});

// Register components
app.component('example-component', ExampleComponent);
app.component('admin-dashboard', AdminDashboard);
app.component('admin-layout', AdminLayout);
app.component('category-management', CategoryManagement);
app.component('vendor-management-new', VendorManagementNew);
app.component('vendor-form', VendorForm);
app.component('vendor-products', VendorProducts);
app.component('contract-management', ContractManagement);
app.component('contract-settings', ContractSettings);
app.component('user-management', UserManagement);
app.component('terms-management', TermsManagement);
app.component('product-management', ProductManagement);
app.component('product-approval-page', ProductApproval);
app.component('product-edit-management', ProductEditManagement);
app.component('product-create-management', ProductCreateManagement);
app.component('admin-orders', AdminOrders);
app.component('sales-management', SalesManagement);
app.component('admin-reel-preview', AdminReelPreview);
app.component('rewards-management', RewardsManagement);
app.component('nightlife-management', NightlifeManagement);
app.component('partner-management', PartnerManagement);
app.component('partner-management-focused', PartnerManagementFocused);
app.component('offer-management', OfferManagement);
app.component('partner-create', PartnerCreate);
app.component('offer-create', OfferCreate);
app.component('offer-edit', OfferEdit);
app.component('offer-history', OfferHistory);
app.component('payment-management', PaymentManagement);
app.component('ads-management', AdsManagement);
app.component('ads-form', AdsForm);
app.component('category-form', CategoryForm);
app.component('category-create-management', CategoryCreateManagement);
app.component('category-edit-management', CategoryEditManagement);
app.component('category-landing-management', CategoryLandingManagement);
app.component('login-form', LoginForm);
app.component('system-settings', SystemSettings);
app.component('subcategory-management', SubcategoryManagement);
app.component('attribute-management', AttributeManagement);
app.component('vendor-dashboard', VendorDashboard);
app.component('vendor-orders', VendorOrders);
app.component('vendor-payments', VendorPayments);
app.component('vendor-analytics', VendorAnalytics);
app.component('vendor-reports', VendorReports);
app.component('vendor-reels-insights', VendorReelsInsights);
app.component('vendor-rewards', VendorRewards);
app.component('vendor-reviews', VendorReviews);
app.component('vendor-support', VendorSupport);
app.component('user-dashboard', UserDashboard);
app.component('partner-dashboard', PartnerDashboard);
app.component('accountant-dashboard', AccountantDashboard);
app.component('driver-layout', DriverLayout);
app.component('driver-dashboard', DriverDashboard);
app.component('driver-deliveries', DriverDeliveries);
app.component('driver-support', DriverSupport);
app.component('driver-profile', DriverProfile);
app.component('driver-confirm-delivery', DriverConfirmDelivery);

app.component('sales-vendors-list', SalesVendorsList);
app.component('sales-layout', SalesLayout);
app.component('sales-dashboard', SalesDashboard);
app.component('sales-partner-onboarding', SalesPartnerOnboarding);
app.component('sales-product-create', SalesProductCreate);
app.component('sales-products-list', SalesProductsList);
app.component('sales-orders-list', SalesOrdersList);
app.component('sales-payments-list', SalesPaymentsList);
app.component('sales-tickets-board', SalesTicketsBoard);
app.component('sales-profile-settings', SalesProfileSettings);
app.component('sales-offers-list', SalesOffersList);
app.component('sales-contracts-view', SalesContractsView);
app.component('sales-analytics-overview', SalesAnalyticsOverview);
app.component('sales-reports-hub', SalesReportsHub);
app.component('vendor-profile', (await import('./components/VendorProfile.vue')).default);

// Public components
app.component('public-layout', PublicLayout);
app.component('reels-layout', ReelsLayout);
app.component('reels-page', ReelsPage);
app.component('reel-video', ReelVideo);
app.component('product-card-lux', ProductCardLux);

// Check if #app element exists and if it's empty (auth pages)
const appElement = document.getElementById('app');

if (appElement && appElement.innerHTML.trim() === '') {
    // This is an SPA page (auth pages) - use router
    const routerApp = createApp({
        render: () => h('router-view')
    });
    routerApp.use(router);
    routerApp.mount('#app');
} else if (appElement) {
    // This is a blade template page with components
    app.mount('#app');
}

// Mount standalone category form if present on dedicated pages
document.addEventListener('DOMContentLoaded', () => {
    const root = document.getElementById('category-form-root')
    if (!root) return
    const page = root.closest('[data-page]')?.getAttribute('data-page') || ''
    const idAttr = root.closest('[data-id]')?.getAttribute('data-id') || null
    const categoryId = idAttr ? Number(idAttr) : null
    const formApp = createApp({
        render() { return h(CategoryForm, { categoryId }) }
    })
    formApp.component('category-form', CategoryForm)
    formApp.mount('#category-form-root')
})

// Mount products grid if present (progressive enhancement on Blade page)
document.addEventListener('DOMContentLoaded', () => {
    const root = document.getElementById('products-vue-root');
    if (!root) return;

    const initialProducts = (window.__PRODUCTS__ || []).map(p => ({
        id: p.id,
        name: p.name,
        price: Number(p.price ?? p.amount ?? 0),
        featured_image_url: p.featured_image_url || p.image || null,
        can_have_miles: p.can_have_miles ?? false,
        miles_reward: p.miles_reward ?? 0,
        brand: p.brand || p.vendor_name || undefined,
        status: p.status || ''
    }));

    const cartAddUrl = window.__CART_ADD_URL__ || '/cart/add';
    const cartBuyUrl = window.__CART_BUY_URL__ || '/cart/buy';
    const activeDiscount = Number(window.__ACTIVE_DISCOUNT__ || 0);

    const GridApp = createApp({
        components: { ProductCardLux },
        data() {
            return { products: initialProducts, cartAddUrl, cartBuyUrl, activeDiscount };
        },
        template: `
            <div class="grid grid-cols-5 gap-4">
                <product-card-lux
                  v-for="(p, idx) in products"
                  :key="p.id"
                  :product="p"
                  :index="idx"
                  :active-discount="activeDiscount"
                  :cart-add-url="cartAddUrl"
                  :cart-buy-url="cartBuyUrl"
                />
            </div>
        `
    });
    GridApp.mount('#products-vue-root');
});
