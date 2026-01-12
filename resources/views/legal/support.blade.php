<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Help & Support — Toonga Marketplace</title>
  <link rel="icon" type="image/png" href="{{ asset('image/logo.png') }}">
  <link rel="shortcut icon" type="image/png" href="{{ asset('image/logo.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('image/logo.png') }}">
  @include('partials.mobile-site-header-assets')
  @include('partials.desktop-site-header-assets')
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    :root {
      /* base */
      --bg: #000000;
      --bg-deep: #000000;
      --card-bg: rgba(255,255,255,0.02);
      --glass: rgba(255,255,255,0.03);

      /* accents */
      --accent: #f3b93a;
      --accent-strong: #fbbf24;
      --accent-glow: rgba(243,185,58,0.3);
      --muted: #8b93a0;
      --muted-2: #aeb6bd;
      --text-primary: #e8eef1;

      /* shadows */
      --shadow-soft: 0 8px 26px rgba(0,0,0,0.6);
      --shadow-strong: 0 18px 50px rgba(0,0,0,0.7);

      --radius: 10px;
      --ease: cubic-bezier(.2,.9,.25,1);
      --font-heading: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
      --font-body: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
    }

    * {
      box-sizing: border-box;
      font-family: var(--font-body);
      scrollbar-width: thin;
      scrollbar-color: #444 #0a0a0a;
    }

    html, body {
      height: 100%;
      margin: 0;
      background: radial-gradient(1200px 600px at 10% 10%, rgba(255,255,255,0.01), transparent 6%),
                  radial-gradient(1000px 500px at 90% 80%, rgba(255,255,255,0.01), transparent 6%),
                  linear-gradient(180deg, var(--bg), var(--bg-deep) 40%, #000000 100%);
      color: var(--text-primary);
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }

    body {
      padding-top: 0;
      min-height: 100vh;
    }

    .support-mobile-header { display: none !important; }

    a { color: var(--accent); text-decoration: none; }
    a:hover { text-decoration: none; }

    /* Header */
    .support-mobile-header {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 100;
      height: 68px;
      background: linear-gradient(135deg, rgba(10,10,10,0.95) 0%, rgba(20,15,10,0.98) 50%, rgba(15,10,5,0.95) 100%);
      border-bottom: 1px solid rgba(243,185,58,0.2);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      box-shadow: 0 8px 32px rgba(0,0,0,0.6);
    }

    .support-mobile-header .header-inner {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
      height: 100%;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
    }

    .support-mobile-header .logo-wrap {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 6px;
      border-radius: 12px;
      transition: transform 0.3s var(--ease);
    }

    .support-mobile-header .logo-wrap:hover {
      transform: translateY(-2px);
    }

    .support-mobile-header .logo-badge {
      position: relative;
      padding: 8px;
      border-radius: 12px;
      background: linear-gradient(135deg, rgba(243,185,58,0.1), rgba(251,191,36,0.05));
      border: 1px solid rgba(243,185,58,0.3);
      box-shadow: 0 4px 14px rgba(0,0,0,0.6), inset 0 1px 0 rgba(255,255,255,0.1);
      display: flex;
      align-items: center;
      justify-content: center;
      width: 42px;
      height: 42px;
    }

    .support-mobile-header .logo-badge img {
      display: block;
      width: 24px;
      height: 24px;
      border-radius: 6px;
      object-fit: cover;
    }

    .support-mobile-header .logo-text {
      display: block;
    }

    .support-mobile-header .logo-title {
      font-size: 18px;
      font-weight: 800;
      line-height: 1.2;
      background: linear-gradient(135deg, #fef3c7, var(--accent-strong), #fde68a);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      letter-spacing: 0.5px;
    }

    .support-mobile-header .logo-sub {
      font-size: 11px;
      opacity: 0.7;
      line-height: 1.3;
      color: var(--muted-2);
      font-weight: 500;
    }

    .support-mobile-header .back-btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 10px 18px;
      border-radius: 10px;
      background: linear-gradient(135deg, rgba(30,30,30,0.6), rgba(20,20,20,0.8));
      border: 1px solid rgba(243,185,58,0.15);
      color: var(--text-primary);
      font-weight: 500;
      font-size: 14px;
      transition: all 0.25s var(--ease);
      box-shadow: 0 4px 12px rgba(0,0,0,0.5);
    }

    .support-mobile-header .back-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(0,0,0,0.6);
      border-color: rgba(243,185,58,0.4);
      background: linear-gradient(135deg, rgba(40,35,30,0.8), rgba(30,25,20,0.9));
    }

    /* Container */
    .support-container {
      max-width: 1100px;
      margin: 0 auto;
      padding: 40px 20px 80px;
    }

    /* Page Header */
    .page-header {
      text-align: center;
      margin-bottom: 50px;
      padding: 30px 20px;
      background: linear-gradient(135deg, rgba(243,185,58,0.05), rgba(251,191,36,0.02));
      border: 1px solid rgba(243,185,58,0.1);
      border-radius: 20px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.4);
    }

    .page-title {
      font-family: var(--font-heading);
      font-size: clamp(28px, 5vw, 42px);
      font-weight: 800;
      margin: 0 0 12px;
      background: linear-gradient(135deg, #fef3c7, var(--accent-strong), #fde68a);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      letter-spacing: -0.02em;
    }

    .page-subtitle {
      font-size: 16px;
      color: var(--muted-2);
      margin: 0;
      line-height: 1.6;
    }

    /* Quick Contact Cards */
    .contact-cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 20px;
      margin-bottom: 50px;
    }

    .contact-card {
      background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
      border: 1px solid rgba(243,185,58,0.15);
      border-radius: 16px;
      padding: 28px;
      transition: all 0.3s var(--ease);
      box-shadow: 0 8px 26px rgba(0,0,0,0.4);
      text-align: center;
    }

    .contact-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 16px 48px rgba(0,0,0,0.5);
      border-color: rgba(243,185,58,0.3);
    }

    .contact-icon {
      width: 56px;
      height: 56px;
      margin: 0 auto 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 14px;
      background: linear-gradient(135deg, rgba(243,185,58,0.15), rgba(251,191,36,0.08));
      border: 1px solid rgba(243,185,58,0.25);
      color: var(--accent);
      font-size: 24px;
    }

    .contact-title {
      font-family: var(--font-heading);
      font-size: 18px;
      font-weight: 700;
      margin: 0 0 8px;
      color: #f9fafb;
    }

    .contact-text {
      font-size: 14px;
      color: var(--muted-2);
      margin: 0 0 16px;
      line-height: 1.5;
    }

    .contact-link {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 10px 20px;
      border-radius: 10px;
      background: linear-gradient(180deg, var(--accent), var(--accent-strong));
      color: #050505;
      font-weight: 700;
      font-size: 14px;
      transition: all 0.25s var(--ease);
      box-shadow: 0 6px 20px rgba(243,185,58,0.12);
    }

    .contact-link:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 30px rgba(243,185,58,0.2);
    }

    /* FAQ Section */
    .faq-section {
      margin-bottom: 50px;
    }

    .section-title {
      font-family: var(--font-heading);
      font-size: 28px;
      font-weight: 700;
      margin: 0 0 24px;
      color: #f9fafb;
      text-align: center;
    }

    .faq-grid {
      display: grid;
      gap: 16px;
    }

    .faq-item {
      background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
      border: 1px solid rgba(243,185,58,0.15);
      border-radius: 14px;
      padding: 24px;
      box-shadow: 0 8px 26px rgba(0,0,0,0.4);
      transition: all 0.3s var(--ease);
    }

    .faq-item:hover {
      border-color: rgba(243,185,58,0.25);
      box-shadow: 0 12px 36px rgba(0,0,0,0.5);
    }

    .faq-question {
      font-family: var(--font-heading);
      font-size: 18px;
      font-weight: 600;
      margin: 0 0 12px;
      color: var(--accent);
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .faq-question::before {
      content: "Q:";
      font-size: 14px;
      font-weight: 800;
      color: var(--accent-strong);
      background: rgba(243,185,58,0.1);
      padding: 4px 10px;
      border-radius: 6px;
      border: 1px solid rgba(243,185,58,0.2);
    }

    .faq-answer {
      font-size: 15px;
      color: var(--muted-2);
      margin: 0;
      line-height: 1.7;
      padding-left: 42px;
    }

    .faq-answer strong {
      color: #f9fafb;
    }

    /* Categories */
    .help-categories {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 20px;
      margin-bottom: 50px;
    }

    .help-category {
      background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
      border: 1px solid rgba(243,185,58,0.15);
      border-radius: 14px;
      padding: 24px;
      transition: all 0.3s var(--ease);
      box-shadow: 0 8px 26px rgba(0,0,0,0.4);
    }

    .help-category:hover {
      transform: translateY(-4px);
      box-shadow: 0 16px 48px rgba(0,0,0,0.5);
      border-color: rgba(243,185,58,0.3);
    }

    .category-icon {
      font-size: 32px;
      margin-bottom: 16px;
    }

    .category-title {
      font-family: var(--font-heading);
      font-size: 18px;
      font-weight: 700;
      margin: 0 0 8px;
      color: #f9fafb;
    }

    .category-desc {
      font-size: 14px;
      color: var(--muted-2);
      margin: 0 0 16px;
      line-height: 1.5;
    }

    .category-links {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .category-link {
      font-size: 13px;
      color: var(--accent);
      display: flex;
      align-items: center;
      gap: 6px;
      padding: 6px 0;
      transition: all 0.2s var(--ease);
    }

    .category-link:hover {
      color: var(--accent-strong);
      transform: translateX(4px);
    }

    /* Business Hours */
    .business-hours {
      background: linear-gradient(135deg, rgba(243,185,58,0.08), rgba(251,191,36,0.04));
      border: 1px solid rgba(243,185,58,0.2);
      border-radius: 16px;
      padding: 32px;
      margin-bottom: 50px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.4);
    }

    .hours-title {
      font-family: var(--font-heading);
      font-size: 20px;
      font-weight: 700;
      margin: 0 0 20px;
      color: #f9fafb;
      text-align: center;
    }

    .hours-grid {
      display: grid;
      gap: 12px;
      max-width: 500px;
      margin: 0 auto;
    }

    .hours-row {
      display: flex;
      justify-content: space-between;
      padding: 12px 16px;
      background: rgba(0,0,0,0.3);
      border-radius: 10px;
      border: 1px solid rgba(243,185,58,0.1);
    }

    .hours-day {
      font-weight: 600;
      color: #f9fafb;
    }

    .hours-time {
      color: var(--accent);
      font-weight: 500;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .support-container {
        padding: 30px 16px 60px;
      }

      .page-header {
        padding: 24px 16px;
        margin-bottom: 36px;
      }

      .page-title {
        font-size: 28px;
      }

      .contact-cards {
        grid-template-columns: 1fr;
      }

      .help-categories {
        grid-template-columns: 1fr;
      }

      .faq-answer {
        padding-left: 0;
        margin-top: 8px;
      }

      .faq-question {
        flex-direction: column;
        align-items: flex-start;
      }

      .logo-text {
        display: none;
      }

      .back-btn {
        padding: 8px 14px;
        font-size: 13px;
      }
    }

    /* Scrollbar */
    ::-webkit-scrollbar {
      width: 10px;
      height: 10px;
    }
    ::-webkit-scrollbar-track {
      background: #0a0a0a;
    }
    ::-webkit-scrollbar-thumb {
      background: linear-gradient(180deg, #2a2a2a, #444);
      border-radius: 8px;
      border: 2px solid #0a0a0a;
    }
    ::-webkit-scrollbar-thumb:hover {
      background: linear-gradient(180deg, #3a3a3a, #555);
    }
  </style>
</head>
<body class="toonga-dark-theme">
  @include('partials.mobile-site-header')
  @include('partials.site-header')

  <!-- Main Content -->
  <main class="support-container">
    <!-- Page Header -->
    <div class="page-header">
      <h1 class="page-title">Help & Support</h1>
      <p class="page-subtitle">We're here to help you with anything you need. Find answers to common questions or get in touch with our support team.</p>
    </div>

    <!-- Quick Contact Cards -->
    <div class="contact-cards">
      <div class="contact-card">
        <div class="contact-icon">
          <i class="fas fa-envelope"></i>
        </div>
        <h3 class="contact-title">Email Support</h3>
        <p class="contact-text">Get detailed help via email. We typically respond within 24 hours.</p>
        <a href="mailto:support@toonga.rw" class="contact-link">
          <i class="fas fa-paper-plane"></i>
          <span>support@toonga.rw</span>
        </a>
      </div>

      <div class="contact-card">
        <div class="contact-icon">
          <i class="fas fa-phone"></i>
        </div>
        <h3 class="contact-title">Phone Support</h3>
        <p class="contact-text">Speak directly with our support team for urgent matters.</p>
        <a href="tel:+250788123456" class="contact-link">
          <i class="fas fa-phone-alt"></i>
          <span>+250 788 123 456</span>
        </a>
      </div>

      <div class="contact-card">
        <div class="contact-icon">
          <i class="fab fa-whatsapp"></i>
        </div>
        <h3 class="contact-title">WhatsApp</h3>
        <p class="contact-text">Quick questions? Chat with us on WhatsApp for instant support.</p>
        <a href="https://wa.me/250788123456" class="contact-link" target="_blank" rel="noopener">
          <i class="fab fa-whatsapp"></i>
          <span>Chat on WhatsApp</span>
        </a>
      </div>
    </div>

    <!-- Help Categories -->
    <h2 class="section-title">Browse Help Topics</h2>
    <div class="help-categories">
      <div class="help-category">
        <div class="category-icon">🛒</div>
        <h3 class="category-title">Orders & Shopping</h3>
        <p class="category-desc">Learn about placing orders, tracking deliveries, and managing your purchases.</p>
        <div class="category-links">
          <a href="#how-to-order" class="category-link">
            <i class="fas fa-chevron-right"></i>
            <span>How to place an order</span>
          </a>
          <a href="#track-order" class="category-link">
            <i class="fas fa-chevron-right"></i>
            <span>Track my order</span>
          </a>
          <a href="#cancel-order" class="category-link">
            <i class="fas fa-chevron-right"></i>
            <span>Cancel or modify order</span>
          </a>
        </div>
      </div>

      <div class="help-category">
        <div class="category-icon">💳</div>
        <h3 class="category-title">Payments & Cashback</h3>
        <p class="category-desc">Information about payment methods, security, and cashback rewards.</p>
        <div class="category-links">
          <a href="#payment-methods" class="category-link">
            <i class="fas fa-chevron-right"></i>
            <span>Payment methods</span>
          </a>
          <a href="#cashback" class="category-link">
            <i class="fas fa-chevron-right"></i>
            <span>How cashback works</span>
          </a>
          <a href="#refunds" class="category-link">
            <i class="fas fa-chevron-right"></i>
            <span>Refunds & returns</span>
          </a>
        </div>
      </div>

      <div class="help-category">
        <div class="category-icon">👤</div>
        <h3 class="category-title">Account & Profile</h3>
        <p class="category-desc">Manage your account settings, security, and personal information.</p>
        <div class="category-links">
          <a href="#create-account" class="category-link">
            <i class="fas fa-chevron-right"></i>
            <span>Create an account</span>
          </a>
          <a href="#reset-password" class="category-link">
            <i class="fas fa-chevron-right"></i>
            <span>Reset password</span>
          </a>
          <a href="#update-profile" class="category-link">
            <i class="fas fa-chevron-right"></i>
            <span>Update profile info</span>
          </a>
        </div>
      </div>

      <div class="help-category">
        <div class="category-icon">🎫</div>
        <h3 class="category-title">Events & Nightlife</h3>
        <p class="category-desc">Everything about buying tickets and attending events.</p>
        <div class="category-links">
          <a href="#buy-tickets" class="category-link">
            <i class="fas fa-chevron-right"></i>
            <span>How to buy tickets</span>
          </a>
          <a href="#event-entry" class="category-link">
            <i class="fas fa-chevron-right"></i>
            <span>Event entry process</span>
          </a>
          <a href="#ticket-refund" class="category-link">
            <i class="fas fa-chevron-right"></i>
            <span>Ticket refunds</span>
          </a>
        </div>
      </div>
    </div>

    <!-- FAQ Section -->
    <div class="faq-section">
      <h2 class="section-title">Frequently Asked Questions</h2>
      <div class="faq-grid">
        <div class="faq-item" id="how-to-order">
          <h3 class="faq-question">How do I place an order on Toonga?</h3>
          <p class="faq-answer">
            Browse products, add items to your cart, proceed to checkout, enter your delivery address, choose your payment method (Mobile Money, Card, or Toonga Pay), and confirm your order. You'll receive an email confirmation immediately.
          </p>
        </div>

        <div class="faq-item" id="payment-methods">
          <h3 class="faq-question">What payment methods do you accept?</h3>
          <p class="faq-answer">
            We accept <strong>MTN Mobile Money</strong>, <strong>Airtel Money</strong>, <strong>Credit/Debit Cards</strong> (Visa, Mastercard), and <strong>Toonga Pay</strong> (our instant payment solution). All transactions are encrypted and secure.
          </p>
        </div>

        <div class="faq-item" id="track-order">
          <h3 class="faq-question">How can I track my order?</h3>
          <p class="faq-answer">
            Log into your account, go to <strong>"My Orders"</strong>, and click on the order you want to track. You'll see real-time updates on your order status, including confirmation, preparation, dispatch, and delivery.
          </p>
        </div>

        <div class="faq-item" id="cashback">
          <h3 class="faq-question">How does the cashback program work?</h3>
          <p class="faq-answer">
            Earn <strong>cashback on every purchase!</strong> The cashback percentage varies by category (typically 2-5%). Cashback is credited to your Toonga wallet within 24 hours of delivery confirmation and can be used on your next purchase.
          </p>
        </div>

        <div class="faq-item" id="cancel-order">
          <h3 class="faq-question">Can I cancel or modify my order?</h3>
          <p class="faq-answer">
            Yes, you can cancel orders <strong>within 30 minutes</strong> of placing them. Go to "My Orders," select the order, and click "Cancel Order." After 30 minutes, contact support at <strong>support@toonga.rw</strong> for assistance.
          </p>
        </div>

        <div class="faq-item" id="refunds">
          <h3 class="faq-question">What is your refund policy?</h3>
          <p class="faq-answer">
            We offer <strong>full refunds</strong> for damaged, defective, or incorrect items within 7 days of delivery. For most products, you can request a return/refund from your order history. Refunds are processed within 5-7 business days to your original payment method.
          </p>
        </div>

        <div class="faq-item" id="delivery-time">
          <h3 class="faq-question">How long does delivery take?</h3>
          <p class="faq-answer">
            <strong>Kigali:</strong> Same-day or next-day delivery<br>
            <strong>Other cities:</strong> 2-3 business days<br>
            <strong>Remote areas:</strong> 3-5 business days<br>
            Exact delivery times depend on your location and product availability.
          </p>
        </div>

        <div class="faq-item" id="buy-tickets">
          <h3 class="faq-question">How do I buy event tickets?</h3>
          <p class="faq-answer">
            Visit our <strong>Nightlife Reels</strong> section, browse events, select the event you want to attend, choose your ticket type, complete payment, and receive your digital ticket via email and in your Toonga account. Show your ticket (QR code) at the event entrance.
          </p>
        </div>

        <div class="faq-item" id="create-account">
          <h3 class="faq-question">Do I need an account to shop?</h3>
          <p class="faq-answer">
            While you can browse products without an account, <strong>creating an account</strong> gives you access to order tracking, cashback rewards, saved addresses, wishlists, and exclusive member deals. Registration is free and takes less than a minute!
          </p>
        </div>

        <div class="faq-item" id="security">
          <h3 class="faq-question">Is my personal information secure?</h3>
          <p class="faq-answer">
            Absolutely! We use <strong>bank-level encryption (SSL/TLS)</strong> to protect all transactions and personal data. We never store your full payment card details and comply with international data protection standards. Your privacy is our priority.
          </p>
        </div>
      </div>
    </div>

    <!-- Business Hours -->
    <div class="business-hours">
      <h3 class="hours-title">
        <i class="fas fa-clock"></i>
        Customer Support Hours
      </h3>
      <div class="hours-grid">
        <div class="hours-row">
          <span class="hours-day">Monday - Friday</span>
          <span class="hours-time">8:00 AM - 8:00 PM</span>
        </div>
        <div class="hours-row">
          <span class="hours-day">Saturday</span>
          <span class="hours-time">9:00 AM - 6:00 PM</span>
        </div>
        <div class="hours-row">
          <span class="hours-day">Sunday</span>
          <span class="hours-time">10:00 AM - 4:00 PM</span>
        </div>
        <div class="hours-row">
          <span class="hours-day">Public Holidays</span>
          <span class="hours-time">10:00 AM - 2:00 PM</span>
        </div>
      </div>
      <p style="text-align: center; margin-top: 20px; color: var(--muted-2); font-size: 13px;">
        <i class="fas fa-info-circle"></i> Email support is available 24/7 with response within 24 hours
      </p>
    </div>

    <!-- Still Need Help -->
    <div style="text-align: center; padding: 40px 20px; background: linear-gradient(135deg, rgba(243,185,58,0.05), rgba(251,191,36,0.02)); border: 1px solid rgba(243,185,58,0.15); border-radius: 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.4);">
      <h3 style="font-family: var(--font-heading); font-size: 24px; font-weight: 700; margin: 0 0 12px; color: #f9fafb;">
        Still need help?
      </h3>
      <p style="font-size: 15px; color: var(--muted-2); margin: 0 0 24px; line-height: 1.6;">
        Can't find what you're looking for? Our support team is ready to assist you.
      </p>
      <a href="mailto:support@toonga.rw" class="contact-link" style="display: inline-flex;">
        <i class="fas fa-envelope"></i>
        <span>Contact Support</span>
      </a>
    </div>
  </main>

  @include('legal.partials.footer')
</body>
</html>
