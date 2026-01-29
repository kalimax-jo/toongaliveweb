import './bootstrap';
import './bootstrap-welcome';
import { createApp, h } from 'vue';
import axios from 'axios';
import router from './router';

const toastQueue = [];
let toastContainer = null;

function ensureToastContainer() {
    if (toastContainer) return toastContainer;
    if (!document.body) return null;

    const container = document.createElement('div');
    container.setAttribute('role', 'status');
    container.setAttribute('aria-live', 'polite');
    container.style.position = 'fixed';
    container.style.top = '1rem';
    container.style.right = '1rem';
    container.style.zIndex = '9999';
    container.style.display = 'flex';
    container.style.flexDirection = 'column';
    container.style.gap = '0.5rem';
    container.style.maxWidth = 'min(90vw, 360px)';
    document.body.appendChild(container);
    toastContainer = container;
    return toastContainer;
}

function toastStyles(type) {
    const base = 'display:flex;gap:0.5rem;align-items:flex-start;padding:0.75rem 0.875rem;border-radius:0.75rem;box-shadow:0 10px 30px rgba(0,0,0,0.12);background:#0f172a;color:#f8fafc;font-size:0.875rem;';
    if (type === 'success') return base + 'border:1px solid rgba(16,185,129,0.4);';
    if (type === 'error') return base + 'border:1px solid rgba(244,63,94,0.45);';
    if (type === 'warning') return base + 'border:1px solid rgba(245,158,11,0.45);';
    return base + 'border:1px solid rgba(148,163,184,0.35);';
}

function showToast(message, type = 'info', durationMs = 2800) {
    const text = (message === undefined || message === null) ? '' : String(message);
    const container = ensureToastContainer();
    if (!container) {
        toastQueue.push({ message: text, type, durationMs });
        return;
    }

    const toast = document.createElement('div');
    toast.style.cssText = toastStyles(type);

    const content = document.createElement('div');
    content.style.flex = '1';
    content.style.whiteSpace = 'pre-line';
    content.textContent = text;

    const closeBtn = document.createElement('button');
    closeBtn.type = 'button';
    closeBtn.textContent = 'x';
    closeBtn.style.background = 'transparent';
    closeBtn.style.border = 'none';
    closeBtn.style.color = '#cbd5f5';
    closeBtn.style.fontSize = '0.875rem';
    closeBtn.style.cursor = 'pointer';

    toast.appendChild(content);
    toast.appendChild(closeBtn);
    const remove = () => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(-6px)';
        toast.style.transition = 'opacity 0.2s ease, transform 0.2s ease';
        setTimeout(() => toast.remove(), 200);
    };
    closeBtn.addEventListener('click', remove);
    container.appendChild(toast);
    setTimeout(remove, durationMs);
}

window.AppToast = showToast;
const nativeAlert = window.alert?.bind(window);
window.alert = (message) => {
    if (window.AppToast) {
        window.AppToast(message, 'info');
        return;
    }
    if (nativeAlert) nativeAlert(message);
};

document.addEventListener('DOMContentLoaded', () => {
    const container = ensureToastContainer();
    if (!container || toastQueue.length === 0) return;
    while (toastQueue.length) {
        const item = toastQueue.shift();
        showToast(item.message, item.type, item.durationMs);
    }
});

// Configure axios to include CSRF token in all requests
function getCookieValue(name) {
    const value = `; ${document.cookie}`;
    const parts = value.split(`; ${name}=`);
    if (parts.length === 2) return parts.pop().split(';').shift();
    return null;
}

// Prefer Blade-provided CSRF meta tag; fall back to Laravel's XSRF cookie.
const csrfMeta = document.querySelector('meta[name="csrf-token"]');
if (csrfMeta?.content) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfMeta.content;
} else {
    // Axios defaults are already compatible with Laravel's XSRF cookie
    // (cookie: XSRF-TOKEN, header: X-XSRF-TOKEN). Ensure they're set explicitly.
    axios.defaults.xsrfCookieName = 'XSRF-TOKEN';
    axios.defaults.xsrfHeaderName = 'X-XSRF-TOKEN';

    const xsrfCookie = getCookieValue('XSRF-TOKEN');
    if (!xsrfCookie) {
        console.warn('CSRF token not found: https://laravel.com/docs/csrf#csrf-x-csrf-token');
    }
}

// Ensure fetch() requests include CSRF token for same-origin POST/PUT/DELETE calls.
const csrfToken = csrfMeta?.content || getCookieValue('XSRF-TOKEN');
if (typeof window.fetch === 'function') {
    const originalFetch = window.fetch.bind(window);
    window.fetch = (input, init = {}) => {
        try {
            const url = typeof input === 'string' ? input : input?.url || '';
            const isSameOrigin = url.startsWith('/') || url.startsWith(window.location.origin);
            if (isSameOrigin && csrfToken) {
                const headers = new Headers(init.headers || {});
                if (!headers.has('X-CSRF-TOKEN')) {
                    headers.set('X-CSRF-TOKEN', csrfToken);
                }
                init.headers = headers;
            }
        } catch (_) { /* noop */ }
        return originalFetch(input, init);
    };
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
import AdminDeliveryDesk from './components/AdminDeliveryDesk.vue';
import AdminToongaStock from './components/AdminToongaStock.vue';
import SalesManagement from './components/SalesManagement.vue';
import AdminReelPreview from './components/AdminReelPreview.vue';
import RewardsManagement from './components/RewardsManagement.vue';
import NightlifeManagement from './components/NightlifeManagement.vue';
import TicketManagement from './components/TicketManagement.vue';
import PartnerManagement from './components/PartnerManagement.vue';
import PartnerManagementFocused from './components/PartnerManagementFocused.vue';
import OfferManagement from './components/OfferManagement.vue';
import PartnerCreate from './components/PartnerCreate.vue';
import OfferCreate from './components/OfferCreate.vue';
import OfferEdit from './components/OfferEdit.vue';
import OfferHistory from './components/OfferHistory.vue';
import PaymentManagement from './components/PaymentManagement.vue';
import PaymentTesting from './components/PaymentTesting.vue';
import AdsManagement from './components/AdsManagement.vue';
import AdsForm from './components/AdsForm.vue';
import CategoryForm from './components/CategoryForm.vue';
import CategoryCreateManagement from './components/CategoryCreateManagement.vue';
import CategoryEditManagement from './components/CategoryEditManagement.vue';
import CategoryLandingManagement from './components/CategoryLandingManagement.vue';
import ExperienceLandingManagement from './components/ExperienceLandingManagement.vue';
import ExperienceDashboard from './components/ExperienceDashboard.vue';
import ExperienceManagement from './components/ExperienceManagement.vue';
import ExperienceForm from './components/ExperienceForm.vue';
import ExperienceDetail from './components/ExperienceDetail.vue';
import ExperiencePending from './components/ExperiencePending.vue';
import ExperienceCategories from './components/ExperienceCategories.vue';
import ExperienceSlots from './components/ExperienceSlots.vue';
import ExperienceAddons from './components/ExperienceAddons.vue';
import ExperiencePolicies from './components/ExperiencePolicies.vue';
import ExperienceBookings from './components/ExperienceBookings.vue';
import ExperienceBookingDetail from './components/ExperienceBookingDetail.vue';
import ExperienceTickets from './components/ExperienceTickets.vue';
import ExperiencePreferenceQuestions from './components/ExperiencePreferenceQuestions.vue';
import ExperiencePreferenceOptions from './components/ExperiencePreferenceOptions.vue';
import ExperiencePreferenceAnswers from './components/ExperiencePreferenceAnswers.vue';
import ExperienceTableVenues from './components/ExperienceTableVenues.vue';
import ExperienceVenueTables from './components/ExperienceVenueTables.vue';
import ExperienceSlotInventory from './components/ExperienceSlotInventory.vue';
import ExperienceTableHolds from './components/ExperienceTableHolds.vue';
import ExperienceBookingTables from './components/ExperienceBookingTables.vue';
import ExperienceTypes from './components/ExperienceTypes.vue';
import ExperienceVibes from './components/ExperienceVibes.vue';
import RestaurantBookingManagement from './components/RestaurantBookingManagement.vue';
import SubcategoryManagement from './components/SubcategoryManagement.vue';
import AttributeManagement from './components/AttributeManagement.vue';
import NotificationManagement from './components/NotificationManagement.vue';
import VendorDashboard from './components/VendorDashboard.vue';
import VendorPayments from './components/VendorPayments.vue';
import VendorAnalytics from './components/VendorAnalytics.vue';
import VendorReports from './components/VendorReports.vue';
import VendorReelsInsights from './components/VendorReelsInsights.vue';
import UserDashboard from './components/UserDashboard.vue';
import VendorOrders from './components/VendorOrders.vue';
import VendorSupport from './components/VendorSupport.vue';
import VendorReviews from './components/VendorReviews.vue';
import VendorRewards from './components/VendorRewards.vue';
import VendorRestaurantLayout from './components/VendorRestaurantLayout.vue';
import VendorExperienceShell from './components/VendorExperienceShell.vue';
import VendorExperiences from './components/VendorExperiences.vue';
import VendorExperienceList from './components/VendorExperienceList.vue';
import VendorExperienceForm from './components/VendorExperienceForm.vue';
import VendorExperienceDashboard from './components/VendorExperienceDashboard.vue';
import VendorExperienceCategories from './components/VendorExperienceCategories.vue';
import VendorExperienceSlots from './components/VendorExperienceSlots.vue';
import VendorExperienceAddons from './components/VendorExperienceAddons.vue';
import VendorExperiencePolicies from './components/VendorExperiencePolicies.vue';
import VendorExperienceBookings from './components/VendorExperienceBookings.vue';
import VendorExperienceTickets from './components/VendorExperienceTickets.vue';
import VendorExperienceTypes from './components/VendorExperienceTypes.vue';
import VendorExperienceVibes from './components/VendorExperienceVibes.vue';
import VendorExperienceVenues from './components/VendorExperienceVenues.vue';
import VendorExperienceTables from './components/VendorExperienceTables.vue';
import VendorExperienceSlotInventory from './components/VendorExperienceSlotInventory.vue';
import MediaLibraryInner from './components/MediaLibraryInner.vue';
import AdminMediaLibrary from './components/AdminMediaLibrary.vue';
import VendorMediaLibrary from './components/VendorMediaLibrary.vue';
import SalesMediaLibrary from './components/sales/SalesMediaLibrary.vue';
import PartnerDashboard from './components/PartnerDashboard.vue';
import AccountantDashboard from './components/AccountantDashboard.vue';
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
import SalesDeliveryDesk from './components/sales/SalesDeliveryDesk.vue';
import SalesToongaStock from './components/sales/SalesToongaStock.vue';
import SalesPaymentsList from './components/sales/SalesPaymentsList.vue';
import SalesProfileSettings from './components/sales/SalesProfileSettings.vue';
import SalesOffersList from './components/sales/SalesOffersList.vue';
import SalesContractsView from './components/sales/SalesContractsView.vue';
import SalesUserManagement from './components/sales/SalesUserManagement.vue';

// Public Pages
import PublicLayout from './layouts/PublicLayout.vue';
import ReelsLayout from './layouts/ReelsLayout.vue';
import ReelsPage from './pages/Categories/Nightlife/ReelsPage.vue';
import ReelVideo from './pages/Categories/Nightlife/components/ReelVideo.vue';
import ProductCardLux from './components/ProductCardLux.vue';
import WelcomeNew from './components/WelcomeNew.vue';
import ExperienceLanding from './pages/Categories/Experience/ExperienceLanding.vue';

function initPaymentTestingPage() {
    const root = document.getElementById('payment-testing-root');
    if (!root) return;

    const requiredIds = [
        'token-submit',
        'collection-submit',
        'collection-status-btn',
        'disburse-submit',
        'disburse-status-btn'
    ];

    const waitForElements = () => {
        const ready = requiredIds.every(id => document.getElementById(id));
        if (!ready) {
            setTimeout(waitForElements, 150);
            return;
        }

        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const jsonToPretty = (data) => JSON.stringify(data, null, 2);

        const postJson = async (url, payload) => {
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify(payload)
            });
            const text = await res.text();
            let body = {};
            try {
                body = text ? JSON.parse(text) : {};
            } catch (e) {
                body = { status: res.status, error: text || 'Request failed' };
            }
            if (!res.ok) {
                throw body;
            }
            return body;
        };

        document.getElementById('token-submit').addEventListener('click', async () => {
            const output = document.getElementById('token-output');
            output.value = 'Loading...';
            try {
                const channel = document.getElementById('token-channel').value;
                const data = await postJson('/admin/tools/momo-test/token', { channel });
                output.value = jsonToPretty(data);
            } catch (err) {
                output.value = jsonToPretty(err);
            }
        });

        document.getElementById('collection-submit').addEventListener('click', async () => {
            const output = document.getElementById('collection-output');
            output.textContent = 'Loading...';
            try {
                const data = await postJson('/admin/tools/momo-test/request', {
                    amount: document.getElementById('collection-amount').value,
                    msisdn: document.getElementById('collection-msisdn').value,
                    external_id: document.getElementById('collection-external').value
                });
                output.textContent = jsonToPretty(data);
                document.getElementById('collection-status-ref').value = data.reference_id || '';
            } catch (err) {
                output.textContent = jsonToPretty(err);
            }
        });

        document.getElementById('collection-status-btn').addEventListener('click', async () => {
            const output = document.getElementById('collection-status-output');
            output.textContent = 'Loading...';
            try {
                const data = await postJson('/admin/tools/momo-test/status', {
                    reference_id: document.getElementById('collection-status-ref').value
                });
                output.textContent = jsonToPretty(data);
            } catch (err) {
                output.textContent = jsonToPretty(err);
            }
        });

        document.getElementById('disburse-submit').addEventListener('click', async () => {
            const output = document.getElementById('disburse-output');
            output.textContent = 'Loading...';
            try {
                const data = await postJson('/admin/tools/momo-test/disbursement', {
                    amount: document.getElementById('disburse-amount').value,
                    msisdn: document.getElementById('disburse-msisdn').value,
                    external_id: document.getElementById('disburse-external').value,
                    payer_message: document.getElementById('disburse-payer-msg').value,
                    payee_note: document.getElementById('disburse-payee-note').value
                });
                output.textContent = jsonToPretty(data);
                document.getElementById('disburse-status-ref').value = data.reference_id || '';
            } catch (err) {
                output.textContent = jsonToPretty(err);
            }
        });

        document.getElementById('disburse-status-btn').addEventListener('click', async () => {
            const output = document.getElementById('disburse-status-output');
            output.textContent = 'Loading...';
            try {
                const data = await postJson('/admin/tools/momo-test/disbursement/status', {
                    reference_id: document.getElementById('disburse-status-ref').value
                });
                output.textContent = jsonToPretty(data);
            } catch (err) {
                output.textContent = jsonToPretty(err);
            }
        });
    };

    waitForElements();
}

const app = createApp({});

// Register components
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
app.component('admin-delivery-desk', AdminDeliveryDesk);
app.component('admin-toonga-stock', AdminToongaStock);
app.component('sales-management', SalesManagement);
app.component('admin-reel-preview', AdminReelPreview);
app.component('rewards-management', RewardsManagement);
app.component('nightlife-management', NightlifeManagement);
app.component('ticket-management', TicketManagement);
app.component('partner-management', PartnerManagement);
app.component('partner-management-focused', PartnerManagementFocused);
app.component('offer-management', OfferManagement);
app.component('partner-create', PartnerCreate);
app.component('offer-create', OfferCreate);
app.component('offer-edit', OfferEdit);
app.component('offer-history', OfferHistory);
app.component('payment-management', PaymentManagement);
app.component('payment-testing', PaymentTesting);
app.component('ads-management', AdsManagement);
app.component('ads-form', AdsForm);
app.component('category-form', CategoryForm);
app.component('category-create-management', CategoryCreateManagement);
app.component('category-edit-management', CategoryEditManagement);
app.component('category-landing-management', CategoryLandingManagement);
app.component('experience-landing-management', ExperienceLandingManagement);
app.component('experience-dashboard', ExperienceDashboard);
app.component('experience-management', ExperienceManagement);
app.component('experience-form', ExperienceForm);
app.component('experience-detail', ExperienceDetail);
app.component('experience-pending', ExperiencePending);
app.component('experience-categories', ExperienceCategories);
app.component('experience-slots', ExperienceSlots);
app.component('experience-addons', ExperienceAddons);
app.component('experience-policies', ExperiencePolicies);
app.component('experience-bookings', ExperienceBookings);
app.component('experience-booking-detail', ExperienceBookingDetail);
app.component('experience-tickets', ExperienceTickets);
app.component('experience-preference-questions', ExperiencePreferenceQuestions);
app.component('experience-preference-options', ExperiencePreferenceOptions);
app.component('experience-preference-answers', ExperiencePreferenceAnswers);
app.component('experience-table-venues', ExperienceTableVenues);
app.component('experience-venue-tables', ExperienceVenueTables);
app.component('experience-slot-inventory', ExperienceSlotInventory);
app.component('experience-table-holds', ExperienceTableHolds);
app.component('experience-booking-tables', ExperienceBookingTables);
app.component('experience-types', ExperienceTypes);
app.component('experience-vibes', ExperienceVibes);
app.component('restaurant-booking-management', RestaurantBookingManagement);
app.component('login-form', LoginForm);
app.component('system-settings', SystemSettings);
app.component('subcategory-management', SubcategoryManagement);
app.component('attribute-management', AttributeManagement);
app.component('notification-management', NotificationManagement);
app.component('vendor-dashboard', VendorDashboard);
app.component('vendor-payments', VendorPayments);
app.component('vendor-analytics', VendorAnalytics);
app.component('vendor-reports', VendorReports);
app.component('vendor-reels-insights', VendorReelsInsights);
app.component('vendor-orders', VendorOrders);
app.component('vendor-support', VendorSupport);
app.component('vendor-reviews', VendorReviews);
app.component('vendor-rewards', VendorRewards);
app.component('vendor-restaurant-layout', VendorRestaurantLayout);
app.component('vendor-experience-shell', VendorExperienceShell);
app.component('vendor-experiences', VendorExperiences);
app.component('vendor-experience-list', VendorExperienceList);
app.component('vendor-experience-form', VendorExperienceForm);
app.component('vendor-experience-dashboard', VendorExperienceDashboard);
app.component('vendor-experience-categories', VendorExperienceCategories);
app.component('vendor-experience-slots', VendorExperienceSlots);
app.component('vendor-experience-addons', VendorExperienceAddons);
app.component('vendor-experience-policies', VendorExperiencePolicies);
app.component('vendor-experience-bookings', VendorExperienceBookings);
app.component('vendor-experience-tickets', VendorExperienceTickets);
app.component('vendor-experience-types', VendorExperienceTypes);
app.component('vendor-experience-vibes', VendorExperienceVibes);
app.component('vendor-experience-venues', VendorExperienceVenues);
app.component('vendor-experience-tables', VendorExperienceTables);
app.component('vendor-experience-slot-inventory', VendorExperienceSlotInventory);
app.component('media-library-inner', MediaLibraryInner);
app.component('admin-media-library', AdminMediaLibrary);
app.component('vendor-media-library', VendorMediaLibrary);
app.component('sales-media-library', SalesMediaLibrary);
app.component('user-dashboard', UserDashboard);
app.component('partner-dashboard', PartnerDashboard);
app.component('accountant-dashboard', AccountantDashboard);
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
app.component('sales-delivery-desk', SalesDeliveryDesk);
app.component('sales-toonga-stock', SalesToongaStock);
app.component('sales-payments-list', SalesPaymentsList);
app.component('sales-profile-settings', SalesProfileSettings);
app.component('sales-offers-list', SalesOffersList);
app.component('sales-contracts-view', SalesContractsView);
app.component('sales-user-management', SalesUserManagement);
app.component('vendor-profile', (await import('./components/VendorProfile.vue')).default);

// Public components
app.component('public-layout', PublicLayout);
app.component('reels-layout', ReelsLayout);
app.component('reels-page', ReelsPage);
app.component('reel-video', ReelVideo);
app.component('product-card-lux', ProductCardLux);
app.component('welcome-new', WelcomeNew);
app.component('experience-landing', ExperienceLanding);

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
