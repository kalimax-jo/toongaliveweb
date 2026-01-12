<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Terms & Conditions — Toonga Marketplace</title>
  <link rel="icon" type="image/png" href="{{ asset('image/logo.png') }}">
  <link rel="shortcut icon" type="image/png" href="{{ asset('image/logo.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('image/logo.png') }}">
  @include('partials.mobile-site-header-assets')
  @include('partials.desktop-site-header-assets')
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    :root{
      --bg: #000000;
      --bg-deep: #000000;
      --accent: #f3b93a;
      --accent-strong: #fbbf24;
      --accent-glow: rgba(243,185,58,0.3);
      --muted: #8b93a0;
      --muted-2: #aeb6bd;
      --font-heading: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
      --font-body: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
      --header-h: 56px;
      --ease: cubic-bezier(.2,.9,.25,1);
    }

    *{
      box-sizing:border-box;
      margin:0;
      padding:0;
      font-family:var(--font-body);
    }

    html,body{
      min-height:100%;
      background:
        radial-gradient(1200px 600px at 10% 10%, rgba(255,255,255,0.01), transparent 6%),
        radial-gradient(1000px 500px at 90% 80%, rgba(255,255,255,0.01), transparent 6%),
        linear-gradient(180deg,var(--bg), var(--bg-deep) 40%, #000000 100%);
      color:#e8eef1;
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
    }

    body{ padding-top:0; }

    a{color:var(--accent);text-decoration:none}

    /* PAGE LAYOUT */
    .legal-container{
      max-width:1100px;
      margin:0 auto;
      padding:40px 20px 80px;
    }

    .legal-intro{
      text-align:center;
      margin-bottom:56px;
      padding:32px 24px;
      background: linear-gradient(135deg, rgba(243,185,58,0.06), rgba(251,191,36,0.02));
      border:1px solid rgba(243,185,58,0.12);
      border-radius:20px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.45);
    }

    .legal-eyebrow{
      display:inline-block;
      font-size:11px;
      letter-spacing:.18em;
      text-transform:uppercase;
      color:var(--accent);
      margin-bottom:10px;
    }

    .legal-title{
      font-family:var(--font-heading);
      font-size: clamp(28px, 5vw, 44px);
      font-weight: 900;
      margin:0 0 10px;
      background: linear-gradient(135deg,#fef3c7,var(--accent-strong),#fde68a);
      -webkit-background-clip:text;
      -webkit-text-fill-color:transparent;
      background-clip:text;
      letter-spacing:-0.02em;
    }

    .legal-subtitle{
      max-width: 820px;
      margin: 0 auto;
      font-size: 15px;
      line-height: 1.75;
      color: var(--muted-2);
    }

    .legal-meta{
      display:flex;
      flex-wrap:wrap;
      justify-content:center;
      align-items:center;
      gap:10px;
      margin-top:16px;
      font-size:12px;
      color: rgba(174,182,189,0.95);
    }

    .legal-meta span{
      display:inline-flex;
      align-items:center;
      gap:8px;
    }

    .legal-content{
      max-width: 980px;
      margin: 0 auto;
    }

    /* HEADER */
    .legal-header{
      position:fixed;
      top:0;
      left:0;
      right:0;
      height:var(--header-h);
      z-index:100;
      background: linear-gradient(135deg, rgba(10,10,10,0.95) 0%, rgba(20,15,10,0.98) 50%, rgba(15,10,5,0.95) 100%);
      border-bottom:1px solid rgba(243,185,58,0.2);
      backdrop-filter: blur(20px) saturate(120%);
      -webkit-backdrop-filter: blur(20px) saturate(120%);
      box-shadow: 0 4px 24px rgba(0,0,0,0.8);
    }

    .legal-header .header-inner{
      max-width:1200px;
      margin:0 auto;
      padding:0 24px;
      height:100%;
      display:flex;
      align-items:center;
      justify-content:space-between;
    }

    .legal-header .logo-section{
      display:flex;
      align-items:center;
      gap:12px;
      transition:transform .3s var(--ease);
    }

    .legal-header .logo-section:hover{
      transform:translateY(-2px);
    }

    .legal-header .logo-badge{
      position:relative;
      width:40px;
      height:40px;
      border-radius:12px;
      background: linear-gradient(135deg, rgba(243,185,58,0.15), rgba(251,191,36,0.08));
      border: 1px solid rgba(243,185,58,0.3);
      box-shadow: 0 4px 14px rgba(0,0,0,0.6), inset 0 1px 0 rgba(255,255,255,0.1);
      display:flex;
      align-items:center;
      justify-content:center;
      overflow:hidden;
    }

    .legal-header .logo-badge img{
      width:24px;
      height:24px;
      border-radius:6px;
      object-fit:cover;
      filter:brightness(1.1) drop-shadow(0 2px 4px rgba(0,0,0,0.5));
    }

    .legal-header .logo-text{
      display:flex;
      flex-direction:column;
      gap:2px;
    }

    .legal-header .logo-title{
      font-size:17px;
      font-weight:800;
      line-height:1.2;
      background: linear-gradient(135deg,#fef3c7,var(--accent-strong),#fde68a);
      -webkit-background-clip:text;
      -webkit-text-fill-color:transparent;
      background-clip:text;
      letter-spacing:.3px;
    }

    /* Mobile header uses shared partials (no per-page header here). */

    .legal-section{
      margin-bottom:48px;
    }

    .legal-section:last-child{
      margin-bottom:0;
    }

    .section-number{
      display:inline-block;
      width:32px;
      height:32px;
      border-radius:8px;
      background: linear-gradient(135deg, rgba(243,185,58,0.2), rgba(243,185,58,0.05));
      border:1px solid rgba(243,185,58,0.3);
      color:var(--accent);
      font-size:14px;
      font-weight:700;
      display:flex;
      align-items:center;
      justify-content:center;
      margin-bottom:16px;
    }

    .section-title{
      font-family:var(--font-heading);
      font-size:22px;
      font-weight:700;
      color:#f3b93a;
      margin-bottom:16px;
      line-height:1.3;
      display:flex;
      align-items:center;
      gap:12px;
    }

    .section-content{
      font-size:15px;
      line-height:1.8;
      color:#d1d5db;
    }

    .section-content p{
      margin-bottom:16px;
    }

    .section-content p:last-child{
      margin-bottom:0;
    }

    .section-content ul{
      list-style:none;
      padding-left:0;
      margin:16px 0;
    }

    .section-content ul li{
      position:relative;
      padding-left:28px;
      margin-bottom:12px;
    }

    .section-content ul li::before{
      content:'';
      position:absolute;
      left:0;
      top:10px;
      width:6px;
      height:6px;
      border-radius:50%;
      background:var(--accent);
    }

    .section-content a{
      color:var(--accent);
      font-weight:600;
      text-decoration:underline;
      text-decoration-color:rgba(243,185,58,0.3);
      transition:all .2s var(--ease);
    }

    .section-content a:hover{
      color:var(--accent-strong);
      text-decoration-color:var(--accent);
    }

    .highlight-box{
      background: linear-gradient(135deg, rgba(243,185,58,0.08), rgba(243,185,58,0.03));
      border-left:3px solid var(--accent);
      padding:16px 20px;
      border-radius:8px;
      margin:20px 0;
      font-size:14px;
      line-height:1.7;
    }

    .contact-section{
      margin-top:56px;
      text-align:center;
      padding:32px;
      background: linear-gradient(135deg, rgba(243,185,58,0.05), transparent);
      border:1px solid rgba(243,185,58,0.15);
      border-radius:16px;
    }

    .contact-title{
      font-size:20px;
      font-weight:700;
      color:#f9fafb;
      margin-bottom:12px;
    }

    .contact-text{
      font-size:14px;
      color:var(--muted-2);
      margin-bottom:20px;
    }

    .contact-email{
      display:inline-flex;
      align-items:center;
      gap:8px;
      padding:12px 24px;
      background: linear-gradient(135deg, var(--accent), var(--accent-strong));
      color:#000;
      font-weight:700;
      font-size:14px;
      border-radius:999px;
      box-shadow: 0 8px 24px rgba(243,185,58,0.3);
      transition:all .3s var(--ease);
    }

    .contact-email:hover{
      transform:translateY(-2px);
      box-shadow: 0 12px 32px rgba(243,185,58,0.4);
    }

    .back-home{
      display:inline-flex;
      align-items:center;
      gap:8px;
      margin-top:24px;
      padding:10px 20px;
      background:transparent;
      border:1px solid rgba(255,255,255,0.1);
      color:var(--muted-2);
      font-size:13px;
      border-radius:999px;
      transition:all .3s var(--ease);
    }

    .back-home:hover{
      border-color:var(--accent);
      color:var(--accent);
      transform:translateY(-2px);
    }

    @media(max-width:640px){
      .legal-container{
        padding:32px 16px 60px;
      }
      
      .legal-intro{
        margin-bottom:40px;
      }

      .section-title{
        font-size:19px;
      }

      .section-content{
        font-size:14px;
      }
    }

    ::-webkit-scrollbar {
      width: 8px;
    }
    ::-webkit-scrollbar-track {
      background: #0a0a0a;
    }
    ::-webkit-scrollbar-thumb {
      background: linear-gradient(180deg, #2a2a2a, #444);
      border-radius: 8px;
    }
  </style>
</head>

@php
    $user = auth()->user();
    $userName = $user ? $user->name : 'Guest';
    $initials = collect(explode(' ', trim($userName)))
        ->filter()
        ->map(fn($part) => strtoupper(substr($part, 0, 1)))
        ->take(2)
        ->implode('');
@endphp

<body class="toonga-dark-theme">
  @include('partials.mobile-site-header')
  @include('partials.site-header')

  <!-- CONTENT -->
  <main class="legal-container">
    <div class="legal-intro">
      <div class="legal-eyebrow">Legal Agreement</div>
      <h1 class="legal-title">Terms & Conditions</h1>
      <p class="legal-subtitle">
        Welcome to Toonga Marketplace. By accessing or using our platform, website, or mobile applications, you agree to comply with and be bound by these Terms and Conditions.
      </p>
      <div class="legal-meta">
        <span>
          <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
          </svg>
          Effective: January 1, 2024
        </span>
        <span>|</span>
        <span>
          <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
          </svg>
          Last Updated: December 21, 2025
        </span>
      </div>
    </div>

    <div class="legal-content">
      <!-- Section 1 -->
      <section class="legal-section">
        <h2 class="section-title">
          <span class="section-number">1</span>
          Acceptance of Terms
        </h2>
        <div class="section-content">
          <p>By creating an account, browsing products, or placing orders on Toonga, you acknowledge that you have read, understood, and agree to be bound by these Terms and Conditions, along with our Privacy Policy.</p>
          <div class="highlight-box">
            <strong>Important:</strong> You must be at least 18 years of age to use this platform. By registering, you confirm that you meet this age requirement and that all information provided is accurate.
          </div>
          <p>If you do not agree with any part of these terms, please discontinue use of our services immediately.</p>
        </div>
      </section>

      <!-- Section 2 -->
      <section class="legal-section">
        <h2 class="section-title">
          <span class="section-number">2</span>
          Platform Services
        </h2>
        <div class="section-content">
          <p>Toonga operates as a multi-vendor e-commerce marketplace connecting customers with:</p>
          <ul>
            <li>Independent vendors and retailers offering beverages, electronics, travel packages, and more</li>
            <li>Experience partners providing event tickets, nightlife experiences, and entertainment</li>
            <li>Service providers offering delivery, logistics, and customer support</li>
            <li>Payment processors facilitating secure transactions</li>
          </ul>
          <p><strong>Important Distinction:</strong> Toonga acts as an intermediary platform. Individual vendors are responsible for product quality, pricing, availability, descriptions, and fulfillment. Toonga facilitates transactions, provides payment processing, order tracking, and customer support infrastructure.</p>
        </div>
      </section>

      <!-- Section 3 -->
      <section class="legal-section">
        <h2 class="section-title">
          <span class="section-number">3</span>
          Account Registration & Security
        </h2>
        <div class="section-content">
          <p>When you create an account with Toonga, you agree to:</p>
          <ul>
            <li>Provide accurate, complete, and current registration information</li>
            <li>Maintain and promptly update your account information</li>
            <li>Keep your password confidential and secure</li>
            <li>Notify us immediately of any unauthorized access or security breach</li>
            <li>Accept responsibility for all activities under your account</li>
          </ul>
          <p>Toonga reserves the right to suspend or terminate accounts that violate these terms, engage in fraudulent activity, or pose security risks to our platform or users.</p>
        </div>
      </section>

      <!-- Section 4 -->
      <section class="legal-section">
        <h2 class="section-title">
          <span class="section-number">4</span>
          Orders, Pricing & Payment
        </h2>
        <div class="section-content">
          <p><strong>Order Process:</strong> All orders placed through Toonga are subject to acceptance and confirmation by the respective vendor. We reserve the right to refuse or cancel orders for reasons including product unavailability, pricing errors, or suspected fraudulent activity.</p>
          
          <p><strong>Pricing:</strong> Product prices are set by individual vendors and displayed in Rwandan Francs (RWF) or other supported currencies. Prices may change without prior notice. The price charged will be the price displayed at the time of order confirmation.</p>
          
          <p><strong>Payment:</strong></p>
          <ul>
            <li>We accept multiple payment methods including mobile money (MTN, Airtel), credit/debit cards, and Toonga Pay</li>
            <li>All payments are processed securely through our payment partners</li>
            <li>Transaction fees, delivery charges, and applicable taxes are clearly displayed at checkout</li>
            <li>Payment must be completed within the specified timeframe or your order may be automatically cancelled</li>
          </ul>

          <div class="highlight-box">
            <strong>Cashback & Miles:</strong> Eligible purchases may earn cashback rewards or Toonga Miles. Terms and conditions for our rewards program are available separately and may change at our discretion.
          </div>
        </div>
      </section>

      <!-- Section 5 -->
      <section class="legal-section">
        <h2 class="section-title">
          <span class="section-number">5</span>
          Delivery & Fulfillment
        </h2>
        <div class="section-content">
          <p>Delivery timelines and shipping costs vary by vendor, product type, and delivery location. Estimated delivery dates are provided at checkout but are not guaranteed.</p>
          <ul>
            <li>Standard delivery typically takes 1-5 business days within Kigali</li>
            <li>Express delivery options may be available for select products and locations</li>
            <li>You will receive tracking information once your order has been dispatched</li>
            <li>Failed delivery attempts may result in return to sender or storage fees</li>
          </ul>
          <p>You are responsible for providing accurate delivery information. Toonga is not liable for delays or failures resulting from incorrect addresses or unavailability to receive deliveries.</p>
        </div>
      </section>

      <!-- Section 6 -->
      <section class="legal-section">
        <h2 class="section-title">
          <span class="section-number">6</span>
          Returns, Refunds & Cancellations
        </h2>
        <div class="section-content">
          <p><strong>Cancellations:</strong> Orders can be cancelled before shipment through your account dashboard or by contacting customer support. Cancellation may not be possible once items have been dispatched.</p>
          
          <p><strong>Returns:</strong> Return eligibility depends on product category and vendor policies:</p>
          <ul>
            <li>Defective or damaged items: Full refund or replacement within 7 days of delivery</li>
            <li>Incorrect items: Exchange or refund within 7 days</li>
            <li>Change of mind: May be subject to restocking fees and vendor approval</li>
            <li>Perishable items, beverages, and event tickets are generally non-returnable</li>
          </ul>
          
          <p><strong>Refunds:</strong> Approved refunds are processed within 5-14 business days to your original payment method. Refund timelines may vary by payment provider.</p>
        </div>
      </section>

      <!-- Section 7 -->
      <section class="legal-section">
        <h2 class="section-title">
          <span class="section-number">7</span>
          Prohibited Activities
        </h2>
        <div class="section-content">
          <p>You agree NOT to:</p>
          <ul>
            <li>Violate any applicable laws, regulations, or third-party rights</li>
            <li>Impersonate any person or entity, or falsely represent affiliation</li>
            <li>Engage in fraudulent activities or use stolen payment methods</li>
            <li>Manipulate product rankings, reviews, or ratings</li>
            <li>Distribute malware, viruses, or harmful code</li>
            <li>Attempt to gain unauthorized access to our systems or user accounts</li>
            <li>Scrape, crawl, or extract data from our platform without permission</li>
            <li>Interfere with the proper functioning of the platform</li>
            <li>Use the platform for any illegal purpose including money laundering</li>
          </ul>
          <p>Violations will result in immediate account suspension or termination, and may be reported to law enforcement authorities.</p>
        </div>
      </section>

      <!-- Section 8 -->
      <section class="legal-section">
        <h2 class="section-title">
          <span class="section-number">8</span>
          Intellectual Property Rights
        </h2>
        <div class="section-content">
          <p>All content on the Toonga platform, including but not limited to text, graphics, logos, icons, images, audio clips, video clips, software, and the compilation thereof (the "Content"), is the property of Toonga or its content suppliers and is protected by international copyright, trademark, and other intellectual property laws.</p>
          <ul>
            <li>The Toonga name and logo are registered trademarks</li>
            <li>You may not reproduce, distribute, modify, or create derivative works without explicit written permission</li>
            <li>Product images and descriptions are property of respective vendors</li>
            <li>User-generated content (reviews, photos) remains your property but you grant us a license to use it</li>
          </ul>
        </div>
      </section>

      <!-- Section 9 -->
      <section class="legal-section">
        <h2 class="section-title">
          <span class="section-number">9</span>
          Privacy & Data Protection
        </h2>
        <div class="section-content">
          <p>Your privacy is important to us. Our <a href="/legal/privacy">Privacy Policy</a> explains how we collect, use, disclose, and safeguard your personal information.</p>
          <p>By using Toonga, you consent to our data practices as described in the Privacy Policy, including:</p>
          <ul>
            <li>Collection of personal and transaction data</li>
            <li>Use of cookies and tracking technologies</li>
            <li>Sharing information with vendors, payment processors, and service providers</li>
            <li>Communications for orders, promotions, and service updates</li>
          </ul>
        </div>
      </section>

      <!-- Section 10 -->
      <section class="legal-section">
        <h2 class="section-title">
          <span class="section-number">10</span>
          Limitation of Liability
        </h2>
        <div class="section-content">
          <p>To the maximum extent permitted by law:</p>
          <ul>
            <li>Toonga is not liable for any indirect, incidental, special, or consequential damages</li>
            <li>Our total liability for any claim is limited to the amount you paid for the specific product or service</li>
            <li>We do not guarantee uninterrupted or error-free service</li>
            <li>We are not responsible for vendor actions, product quality, or third-party services</li>
            <li>We are not liable for losses due to circumstances beyond our reasonable control</li>
          </ul>
          <div class="highlight-box">
            <strong>Consumer Rights:</strong> Nothing in these terms limits your statutory consumer rights under Rwandan law.
          </div>
        </div>
      </section>

      <!-- Section 11 -->
      <section class="legal-section">
        <h2 class="section-title">
          <span class="section-number">11</span>
          Dispute Resolution
        </h2>
        <div class="section-content">
          <p><strong>Customer Support:</strong> Most issues can be resolved through our customer support team. Contact us first before pursuing formal dispute resolution.</p>
          <p><strong>Claims Process:</strong></p>
          <ul>
            <li>All claims must be raised within 30 days of the incident</li>
            <li>Submit detailed information and supporting evidence</li>
            <li>We will investigate and respond within 14 business days</li>
            <li>If unresolved, the dispute may be escalated to mediation</li>
          </ul>
          <p><strong>Governing Law:</strong> These Terms are governed by the laws of Rwanda. Any legal proceedings shall be conducted in the competent courts of Kigali, Rwanda.</p>
        </div>
      </section>

      <!-- Section 12 -->
      <section class="legal-section">
        <h2 class="section-title">
          <span class="section-number">12</span>
          Changes to Terms
        </h2>
        <div class="section-content">
          <p>Toonga reserves the right to modify these Terms and Conditions at any time. Changes will be effective immediately upon posting to our website or app.</p>
          <ul>
            <li>Material changes will be communicated via email or in-app notification</li>
            <li>Continued use after changes constitutes acceptance of new terms</li>
            <li>The "Last Updated" date at the top indicates when terms were last modified</li>
          </ul>
          <p>We encourage you to review these Terms periodically to stay informed of any updates.</p>
        </div>
      </section>

      <!-- Section 13 -->
      <section class="legal-section">
        <h2 class="section-title">
          <span class="section-number">13</span>
          Miscellaneous
        </h2>
        <div class="section-content">
          <p><strong>Severability:</strong> If any provision of these Terms is found to be invalid or unenforceable, the remaining provisions shall continue in full force and effect.</p>
          
          <p><strong>Entire Agreement:</strong> These Terms, together with our Privacy Policy and any other policies referenced herein, constitute the entire agreement between you and Toonga.</p>
          
          <p><strong>No Waiver:</strong> Our failure to enforce any right or provision shall not constitute a waiver of that right or provision.</p>
          
          <p><strong>Assignment:</strong> You may not assign or transfer these Terms without our written consent. We may assign our rights and obligations without restriction.</p>
        </div>
      </section>
    </div>

    <!-- CONTACT SECTION -->
    <div class="contact-section">
      <h3 class="contact-title">Questions About Our Terms?</h3>
      <p class="contact-text">Our support team is here to help clarify any questions you may have.</p>
      <a href="mailto:support@toonga.app" class="contact-email">
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
        </svg>
        support@toonga.app
      </a>
      <div>
        <a href="/" class="back-home">
          <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
          </svg>
          Back to Home
        </a>
      </div>
    </div>
  </main>

  @include('legal.partials.footer')
</body>
</html>
