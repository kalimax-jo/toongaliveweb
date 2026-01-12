{{-- Toonga Standard Fonts & Colors --}}
<style>
  @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
  @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

  :root {
    /* Base colors */
    --bg: #000000;
    --bg-deep: #030305;
    --card-bg: rgba(255,255,255,0.02);
    --glass: rgba(255,255,255,0.03);

    /* Accent colors */
    --accent: #f3b93a;
    --accent-strong: #fbbf24;
    --accent-glow: rgba(243,185,58,0.3);
    --muted: #8b93a0;
    --muted-2: #aeb6bd;
    --focus-color: rgba(243,185,58,0.14);

    /* Shadows */
    --shadow-soft: 0 8px 26px rgba(0,0,0,0.6);
    --shadow-strong: 0 18px 50px rgba(0,0,0,0.7);

    /* Layout */
    --header-h: 44px;
    --header-h-lg: 52px;
    --radius: 10px;
    --ease: cubic-bezier(.2,.9,.25,1);
    --container-w: 1100px;
    --bottom-nav-h: 64px;
    --trans: 160ms var(--ease);

    /* Fonts */
    --font-heading: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
    --font-body: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
  }

  * {
    font-family: var(--font-body);
  }
</style>
