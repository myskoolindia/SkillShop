@extends('frontend.home-four.layouts.master')

@section('meta_title', 'Skillvation Lab — Building Schools That Prepare Students for the Future')
@section('meta_description', 'Skillvation Lab helps schools create structured, practical learning environments covering Robotics, AI, STEM, Electronics, Design Thinking, and more. Complete turnkey lab solution for ICSE and State Board schools.')

@push('styles')
<style>
  /* Kit section styles */
  #skill-sectors-columns { display: flex; flex-wrap: wrap; gap: 16px; align-items: flex-start; }
  #skill-sectors-columns > div.hidden { display: none !important; }
  #skill-sectors-columns > div:not(.hidden):only-child { flex: 0 0 100% !important; }
  .skill-acc-row button:focus-visible { outline: 2px solid #3b82f6; outline-offset: -2px; }

  /* Kit Carousel styles */
  .sks-nav-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    z-index: 10;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    border: 1px solid #e2e8f0;
    background: #ffffff;
    color: #1e293b;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 14px rgba(0,0,0,0.12);
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
  }
  .sks-nav-btn:hover {
    background: #ffffff;
    color: #f4742b;
    border-color: #fdba74;
    box-shadow: 0 8px 24px rgba(244,116,43,0.22);
    transform: translateY(-50%) scale(1.08);
  }
  .sks-nav-btn:active {
    transform: translateY(-50%) scale(0.96);
  }
  .sks-nav-prev { left: -22px; }
  .sks-nav-next { right: -22px; }
  @media (max-width: 768px) {
    .sks-nav-btn,
    .sks-nav-prev,
    .sks-nav-next {
      display: none !important;
    }
  }
  .sks-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #cbd5e1;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  }
  .sks-dot.active {
    width: 26px;
    border-radius: 13px;
    background: #f4742b;
  }
  .sks-box-card {
    flex-shrink: 0;
    box-sizing: border-box;
    width: 100%;
  }
  /* ===== Custom Package Advisor styles (ported from Composite Skill Lab) ===== */
  :root {
    --vl-primary: #6366f1;
    --vl-primary-deep: #4338ca;
    --vl-heading: #0f172a;
    --vl-body: #334155;
    --vl-muted: #64748b;
    
    --vl-pink: #ec4899;
    --vl-rose: #f43f5e;
    --vl-coral: #f97316;
    --vl-amber: #f59e0b;
    --vl-violet: #8b5cf6;
    --vl-teal: #0d9488;
    --vl-cyan: #0284c7;

    --vl-bg-white: #ffffff;
    --vl-bg-soft: #fbf9fd;
    --vl-bg-peach: #fffaf5;
    --vl-bg-mint: #f4fbf9;
    --vl-bg-lavender: #f7f4fc;

    --vl-shadow-card: 0 10px 30px -5px rgba(99, 102, 241, 0.08), 0 4px 12px -2px rgba(236, 72, 153, 0.05);
    --vl-shadow-hover: 0 20px 40px -8px rgba(99, 102, 241, 0.16), 0 10px 20px -4px rgba(236, 72, 153, 0.12);
    --vl-shadow-featured: 0 25px 50px -12px rgba(99, 102, 241, 0.35);
  }

  .vidyalab-page {
    background-color: var(--vl-bg-white);
    color: var(--vl-body);
    font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
    font-size: 16px;
    line-height: 1.65;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
  }

  /* Typography Scale */
  .vidyalab-page h1,
  .vidyalab-page h2,
  .vidyalab-page h3,
  .vidyalab-page .display-heading {
    font-family: 'Outfit', 'Plus Jakarta Sans', sans-serif;
    font-weight: 800;
    color: var(--vl-heading);
    line-height: 1.14;
    letter-spacing: -0.03em;
    margin: 0;
  }

  .vidyalab-wrap {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 24px;
  }

  /* Gradient Text Fills (WOW effect) */
  .vl-grad-text {
    background: linear-gradient(135deg, #0284c7 0%, #6366f1 35%, #ec4899 75%, #f97316 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    display: inline;
  }

  .vl-grad-sunset {
    background: linear-gradient(135deg, #f43f5e 0%, #ec4899 50%, #f97316 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    display: inline;
  }

  .vl-grad-violet {
    background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #db2777 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    display: inline;
  }

  .vl-grad-gold {
    background: linear-gradient(135deg, #ffffff 0%, #fef08a 60%, #fed7aa 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    display: inline;
  }

  /* Eyebrows & Subheadings */
  .vl-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-family: 'Outfit', sans-serif;
    font-size: 0.95rem;
    font-weight: 700;
    letter-spacing: -0.01em;
    color: #e11d48;
    margin-bottom: 12px;
  }

  .vl-eyebrow.purple { color: #7c3aed; }
  .vl-eyebrow.coral  { color: #ea580c; }
  .vl-eyebrow.teal   { color: #0d9488; }
  .vl-eyebrow.hero   { color: #fef08a; }

  .vl-badge-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 16px;
    border-radius: 9999px;
    font-family: 'Outfit', sans-serif;
    font-size: 0.82rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
  }

  .vl-badge-pill.hero {
    background: rgba(255, 255, 255, 0.2);
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.4);
    backdrop-filter: blur(8px);
  }

  /* Buttons */
  .vl-btn-vibrant-cta {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    background: linear-gradient(135deg, #ffffff 0%, #ffedd5 100%);
    color: #db2777 !important;
    border: none;
    padding: 16px 20px;
    font-family: 'Outfit', sans-serif;
    font-size: 1.05rem;
    font-weight: 800;
    border-radius: 14px;
    text-decoration: none;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15), 0 4px 10px rgba(219, 39, 119, 0.2);
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
  }

  .vl-btn-vibrant-cta:hover {
    transform: translateY(-3px) scale(1.02);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2), 0 6px 16px rgba(219, 39, 119, 0.3);
    color: #be185d !important;
  }

  .vl-btn-glass-cta {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    background: rgba(255, 255, 255, 0.16);
    color: #ffffff !important;
    border: 1.5px solid rgba(255, 255, 255, 0.45);
    padding: 16px 30px;
    font-family: 'Outfit', sans-serif;
    font-size: 1.05rem;
    font-weight: 700;
    border-radius: 14px;
    text-decoration: none;
    backdrop-filter: blur(10px);
    transition: all 0.25s ease;
  }

  .vl-btn-glass-cta:hover {
    background: rgba(255, 255, 255, 0.28);
    border-color: #ffffff;
    transform: translateY(-3px);
  }

  /* ==================== HERO SECTION ==================== */
  .vl-hero-vibrant {
    position: relative;
    background: linear-gradient(135deg, #4338ca 0%, #6366f1 30%, #a855f7 65%, #ec4899 100%);
    color: #ffffff;
    padding: 76px 0 90px;
    overflow: hidden;
  }

  .vl-hero-vibrant::before {
    content: "";
    position: absolute;
    top: -100px;
    right: -60px;
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, rgba(254, 240, 138, 0.3) 0%, rgba(244, 114, 182, 0.2) 45%, transparent 70%);
    border-radius: 50%;
    pointer-events: none;
  }

  .vl-hero-vibrant::after {
    content: "";
    position: absolute;
    bottom: -120px;
    left: -80px;
    width: 500px;
    height: 500px;
    background: radial-gradient(circle, rgba(56, 189, 248, 0.25) 0%, transparent 65%);
    border-radius: 50%;
    pointer-events: none;
  }

  .vl-hero-grid {
    position: relative;
    z-index: 2;
    display: grid;
    grid-template-columns: 1.15fr 0.85fr;
    gap: 52px;
    /* align-items: center; */
  }

  @media (max-width: 980px) {
    .vl-hero-grid {
      grid-template-columns: 1fr;
      gap: 40px;
    }
  }

  .vl-hero-vibrant h1 {
    font-size: clamp(2.5rem, 4.8vw, 3.85rem);
    color: #ffffff;
    line-height: 1.1;
    margin-top: 14px;
    letter-spacing: -0.035em;
  }

  .vl-hero-vibrant p.lead {
    margin-top: 22px;
    font-size: 1.18rem;
    max-width: 50ch;
    color: #f8fafc;
    line-height: 1.7;
    font-weight: 500;
  }

  .vl-hero-ctas {
    margin-top: 36px;
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
  }

  /* Hero Stat Blocks */
  .vl-hero-stats {
    margin-top: 48px;
    display: grid;
    /* grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); */
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
    border-top: 1px solid rgba(255, 255, 255, 0.25);
    padding-top: 30px;
  }

  .vl-stat-box {
    background: rgba(255, 255, 255, 0.14);
    border: 1px solid rgba(255, 255, 255, 0.28);
    border-radius: 14px;
    padding: 14px 18px;
    backdrop-filter: blur(8px);
  }

  .vl-stat-box .num {
    font-family: 'Outfit', sans-serif;
    font-size: 2rem;
    font-weight: 900;
    color: #fef08a;
    display: block;
    line-height: 1.05;
  }

  .vl-stat-box .label {
    font-size: 0.82rem;
    color: #ffffff;
    font-weight: 600;
    margin-top: 5px;
    display: block;
  }

  /* Floor Plan Card */
  .vl-blueprint-glass {
    background: rgba(255, 255, 255, 0.96);
    border: 2px solid rgba(255, 255, 255, 0.9);
    border-radius: 22px;
    padding: 26px;
    box-shadow: 0 24px 50px -10px rgba(76, 29, 149, 0.35), 0 10px 24px rgba(0, 0, 0, 0.08);
  }

  .vl-blueprint-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 16px;
    padding-bottom: 12px;
    border-bottom: 1.5px solid #ede9fe;
  }

  .vl-blueprint-title {
    font-family: 'Outfit', sans-serif;
    font-size: 1.05rem;
    font-weight: 800;
    color: #4338ca;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .vl-blueprint-badge {
    font-family: 'Outfit', sans-serif;
    font-size: 0.76rem;
    padding: 5px 14px;
    background: #fdf2f8;
    color: #db2777;
    border: 1px solid #fbcfe8;
    border-radius: 20px;
    font-weight: 800;
  }

  .vl-blueprint-svg-wrap {
    background: #faf5ff;
    border: 1.5px solid #e9d5ff;
    border-radius: 14px;
    padding: 12px;
  }

  .vl-blueprint-svg-wrap svg {
    width: 100%;
    height: auto;
    display: block;
  }

  .vl-blueprint-cap {
    margin-top: 14px;
    font-size: 0.86rem;
    color: #6d28d9;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  /* ==================== SECTIONS & HEADINGS ==================== */
  .vl-section {
    /* padding: 92px 0; */
    position: relative;
  }

  .vl-section.bg-soft     { background-color: var(--vl-bg-soft); }
  .vl-section.bg-peach    { background-color: var(--vl-bg-peach); }
  .vl-section.bg-mint     { background-color: var(--vl-bg-mint); }
  .vl-section.bg-lavender { background-color: var(--vl-bg-lavender); }
  .vl-section.bg-white    { background-color: var(--vl-bg-white); }

  .vl-section-head {
    max-width: 720px;
    margin-bottom: 52px;
  }

  .vl-section-head.center {
    margin-left: auto;
    margin-right: auto;
    text-align: center;
  }

  .vl-section-head h2 {
    font-size: clamp(2.1rem, 3.8vw, 3rem);
    color: var(--vl-heading);
    margin-top: 8px;
  }

  .vl-section-head p {
    margin-top: 16px;
    color: var(--vl-body);
    font-size: 1.14rem;
    line-height: 1.68;
    font-weight: 500;
  }

  /* ==================== OUTCOMES ==================== */
  .vl-outcomes-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 36px;
  }

  @media (max-width: 840px) {
    .vl-outcomes-grid {
      grid-template-columns: 1fr;
      gap: 28px;
    }
  }

  .vl-outcome-card {
    background: #ffffff;
    border-radius: 22px;
    overflow: hidden;
    box-shadow: var(--vl-shadow-card);
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    display: flex;
    flex-direction: column;
  }

  .vl-outcome-card:hover {
    transform: translateY(-6px);
    box-shadow: var(--vl-shadow-hover);
  }

  .vl-outcome-card.problem {
    border: 2px solid #fed7aa;
    border-top: 6px solid #f97316;
  }

  .vl-outcome-card.solution {
    border: 2px solid #ddd6fe;
    border-top: 6px solid #8b5cf6;
    box-shadow: 0 16px 36px -4px rgba(139, 92, 246, 0.18), var(--vl-shadow-card);
  }

  .vl-outcome-img {
    width: 100%;
    aspect-ratio: 16 / 9;
    overflow: hidden;
    position: relative;
    background: #fdf2f8;
  }

  .vl-outcome-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.5s ease;
  }

  .vl-outcome-card:hover .vl-outcome-img img {
    transform: scale(1.05);
  }

  .vl-outcome-content {
    padding: 34px;
    flex: 1;
    display: flex;
    flex-direction: column;
  }

  .vl-outcome-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-family: 'Outfit', sans-serif;
    font-size: 0.85rem;
    font-weight: 800;
    padding: 6px 14px;
    border-radius: 8px;
    margin-bottom: 14px;
    width: fit-content;
    text-transform: uppercase;
    letter-spacing: 0.04em;
  }

  .vl-outcome-tag.warn {
    background: #fff7ed;
    color: #ea580c;
    border: 1px solid #ffedd5;
  }

  .vl-outcome-tag.good {
    background: #fdf2f8;
    color: #db2777;
    border: 1px solid #fbcfe8;
  }

  .vl-outcome-card h3 {
    font-size: 1.55rem;
    font-weight: 800;
    color: var(--vl-heading);
    margin-bottom: 12px;
  }

  .vl-outcome-card p {
    color: var(--vl-body);
    font-size: 1.02rem;
    line-height: 1.68;
    margin: 0 0 22px;
  }

  .vl-outcome-features {
    list-style: none;
    padding: 0;
    margin: auto 0 0 0;
    display: flex;
    flex-direction: column;
    gap: 12px;
    border-top: 1.5px solid #f1f5f9;
    padding-top: 22px;
  }

  .vl-outcome-features li {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    font-size: 0.96rem;
    font-weight: 600;
  }

  .vl-outcome-card.problem .vl-outcome-features li { color: #c2410c; }
  .vl-outcome-card.solution .vl-outcome-features li { color: #6d28d9; }

  /* ==================== WHAT'S INCLUDED ==================== */
  .vl-features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 30px;
  }

  @media (max-width: 640px) {
    .vl-features-grid {
      grid-template-columns: 1fr;
    }
  }

  .vl-feature-card {
    background: #ffffff;
    border: 2px solid #f1f5f9;
    border-radius: 22px;
    overflow: hidden;
    box-shadow: var(--vl-shadow-card);
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    display: flex;
    flex-direction: column;
  }

  .vl-feature-card:hover {
    transform: translateY(-6px);
    box-shadow: var(--vl-shadow-hover);
    border-color: #ddd6fe;
  }

  .vl-feature-card-img {
    width: 100%;
    height: 200px;
    overflow: hidden;
    background: #fdf2f8;
    position: relative;
  }

  .vl-feature-card-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.4s ease;
  }

  .vl-feature-card:hover .vl-feature-card-img img {
    transform: scale(1.06);
  }

  .vl-feature-card-body {
    padding: 28px;
    flex: 1;
    display: flex;
    flex-direction: column;
  }

  .vl-feature-pill {
    font-family: 'Outfit', sans-serif;
    font-size: 0.78rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    padding: 5px 12px;
    border-radius: 6px;
    width: fit-content;
    margin-bottom: 12px;
  }

  .vl-feature-pill.f1 { background: #ede9fe; color: #6d28d9; }
  .vl-feature-pill.f2 { background: #fdf2f8; color: #db2777; }
  .vl-feature-pill.f3 { background: #fff7ed; color: #ea580c; }
  .vl-feature-pill.f4 { background: #f0fdfa; color: #0d9488; }
  .vl-feature-pill.f5 { background: #fef3c7; color: #d97706; }

  .vl-feature-card h3 {
    font-size: 1.35rem;
    font-weight: 800;
    color: var(--vl-heading);
    margin-bottom: 10px;
  }

  .vl-feature-card p {
    color: var(--vl-body);
    font-size: 0.98rem;
    line-height: 1.65;
    margin: 0;
  }

  /* ==================== PRICING PLANS ==================== */
  .vl-plans-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
    align-items: stretch;
  }

  @media (max-width: 960px) {
    .vl-plans-grid {
      grid-template-columns: 1fr;
      max-width: 500px;
      margin: 0 auto;
    }
  }

  .vl-plan-card {
    background: #ffffff;
    border: 2px solid #ede9fe;
    border-radius: 24px;
    padding: 40px 32px;
    box-shadow: var(--vl-shadow-card);
    display: flex;
    flex-direction: column;
    position: relative;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  }

  .vl-plan-card:hover {
    transform: translateY(-7px);
    box-shadow: var(--vl-shadow-hover);
  }

  .vl-plan-card.featured {
    background: linear-gradient(160deg, #4338ca 0%, #6366f1 40%, #a855f7 78%, #ec4899 100%);
    color: #ffffff;
    border: 2px solid #ffffff;
    box-shadow: var(--vl-shadow-featured);
  }

  .vl-plan-badge-top {
    position: absolute;
    top: -16px;
    left: 50%;
    transform: translateX(-50%);
    background: linear-gradient(135deg, #fef08a 0%, #facc15 100%);
    color: #713f12;
    font-family: 'Outfit', sans-serif;
    font-size: 0.82rem;
    font-weight: 900;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    padding: 7px 22px;
    border-radius: 20px;
    box-shadow: 0 4px 14px rgba(234, 179, 8, 0.45);
    white-space: nowrap;
  }

  .vl-plan-tier {
    font-family: 'Outfit', sans-serif;
    font-size: 0.92rem;
    font-weight: 800;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: #7c3aed;
    margin-bottom: 12px;
  }

  .vl-plan-card.featured .vl-plan-tier { color: #fef08a; }

  .vl-plan-price {
    font-family: 'Outfit', sans-serif;
    font-size: 3.2rem;
    font-weight: 900;
    color: var(--vl-heading);
    line-height: 1;
    margin-bottom: 4px;
    display: flex;
    align-items: baseline;
    gap: 6px;
  }

  .vl-plan-card.featured .vl-plan-price { color: #ffffff; }

  .vl-plan-price span {
    font-size: 1.25rem;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-weight: 600;
    color: var(--vl-muted);
  }

  .vl-plan-card.featured .vl-plan-price span { color: #f1f5f9; }

  .vl-plan-desc {
    font-size: 0.92rem;
    color: var(--vl-muted);
    font-weight: 600;
    margin-bottom: 24px;
  }

  .vl-plan-card.featured .vl-plan-desc { color: #e2e8f0; }

  .vl-plan-summary {
    font-size: 1rem;
    font-weight: 700;
    color: var(--vl-heading);
    padding-bottom: 22px;
    margin-bottom: 22px;
    border-bottom: 1.5px solid #f1f5f9;
    line-height: 1.55;
  }

  .vl-plan-card.featured .vl-plan-summary {
    color: #ffffff;
    border-bottom: 1.5px solid rgba(255, 255, 255, 0.25);
  }

  .vl-plan-list {
    list-style: none;
    padding: 0;
    margin: 0 0 34px;
    display: flex;
    flex-direction: column;
    gap: 15px;
    flex: 1;
  }

  .vl-plan-list li {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    font-size: 0.98rem;
    color: var(--vl-body);
    font-weight: 600;
  }

  .vl-plan-card.featured .vl-plan-list li { color: #ffffff; }

  .vl-plan-check-icon {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: #ede9fe;
    color: #7c3aed;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.8rem;
    font-weight: 900;
    flex-shrink: 0;
    margin-top: 2px;
  }

  .vl-plan-card.featured .vl-plan-check-icon {
    background: rgba(255, 255, 255, 0.25);
    color: #fef08a;
  }

  .vl-plan-btn-outline {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    padding: 15px;
    font-family: 'Outfit', sans-serif;
    font-size: 1rem;
    font-weight: 800;
    border-radius: 12px;
    text-decoration: none;
    background: #ffffff;
    color: #6d28d9;
    border: 2px solid #ddd6fe;
    transition: all 0.25s ease;
  }

  .vl-plan-btn-outline:hover {
    background: #f5f3ff;
    border-color: #8b5cf6;
    transform: translateY(-2px);
  }

  .vl-plan-btn-featured {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    padding: 16px;
    font-family: 'Outfit', sans-serif;
    font-size: 1.05rem;
    font-weight: 900;
    border-radius: 12px;
    text-decoration: none;
    background: linear-gradient(135deg, #ffffff 0%, #ffedd5 100%);
    color: #db2777 !important;
    border: none;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
    transition: all 0.25s ease;
  }

  .vl-plan-btn-featured:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
  }

  /* ==================== CUSTOM PACKAGE ADVISOR ==================== */
  .vl-pkg-toggle-wrapper {
    display: flex;
    justify-content: center;
    margin: 32px 0 36px;
  }
  .vl-pkg-toggle-pill {
    display: inline-flex;
    background: #f1f5f9;
    padding: 6px;
    border-radius: 9999px;
    border: 1.5px solid #e2e8f0;
    gap: 6px;
    box-shadow: inset 0 2px 4px rgba(0,0,0,0.04);
  }
  .vl-pkg-tab-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 26px;
    border-radius: 9999px;
    font-family: 'Outfit', sans-serif;
    font-size: 0.95rem;
    font-weight: 700;
    color: #475569;
    background: transparent;
    border: none;
    cursor: pointer;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
  }
  .vl-pkg-tab-btn:hover {
    color: #1e1b4b;
  }
  .vl-pkg-tab-btn.active {
    background: #ffffff;
    color: #6d28d9;
    box-shadow: 0 4px 14px rgba(99, 102, 241, 0.15), 0 2px 4px rgba(0,0,0,0.04);
  }
  .vl-sparkle-pill {
    font-size: 0.72rem;
    padding: 3px 8px;
    border-radius: 9999px;
    background: linear-gradient(135deg, #f97316 0%, #ec4899 100%);
    color: #ffffff;
    font-weight: 800;
    letter-spacing: 0.04em;
    text-transform: uppercase;
  }
  .vl-custom-advisor-banner {
    margin-top: 36px;
    background: linear-gradient(135deg, #ffffff 0%, #f5f3ff 100%);
    border: 2px dashed #c4b5fd;
    border-radius: 20px;
    padding: 28px 32px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    box-shadow: 0 8px 24px rgba(99, 102, 241, 0.06);
  }
  @media (max-width: 820px) {
    .vl-custom-advisor-banner {
      flex-direction: column;
      text-align: center;
      padding: 24px 20px;
    }
  }
  .vl-cab-content h3 {
    font-size: 1.25rem;
    font-weight: 800;
    color: #1e1b4b;
    margin: 6px 0 8px;
  }
  .vl-cab-content p {
    font-size: 0.95rem;
    color: #475569;
    margin: 0;
    max-width: 65ch;
  }
  .vl-cab-badge {
    font-family: 'Outfit', sans-serif;
    font-size: 0.78rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #7c3aed;
  }
  .vl-cab-cta-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
    color: #ffffff !important;
    padding: 14px 24px;
    border-radius: 12px;
    font-family: 'Outfit', sans-serif;
    font-size: 0.98rem;
    font-weight: 800;
    border: none;
    cursor: pointer;
    white-space: nowrap;
    box-shadow: 0 6px 18px rgba(99, 102, 241, 0.35);
    transition: all 0.25s ease;
  }
  .vl-cab-cta-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 24px rgba(99, 102, 241, 0.45);
  }

  /* Custom Package Configurator Container */
  .vl-custom-pkg-builder {
    display: none;
    animation: vl-fade-in 0.35s ease;
  }
  .vl-custom-pkg-builder.active {
    display: block;
  }
  /* ==================== EDUCATOR-FIRST CAMPUS PROFILE BAR ==================== */
  .vl-edu-campus-bar {
    background: #ffffff;
    border: 2px solid #ede9fe;
    border-radius: 20px;
    padding: 20px 24px;
    margin-bottom: 24px;
    box-shadow: 0 4px 18px rgba(99, 102, 241, 0.06);
  }
  .vl-edu-bar-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 20px;
    flex-wrap: wrap;
  }
  .vl-edu-kpi-pill {
    background: linear-gradient(135deg, #f5f3ff 0%, #ede9fe 100%);
    border: 1.5px solid #c7d2fe;
    border-radius: 14px;
    padding: 8px 18px;
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    flex-shrink: 0;
  }
  .vl-edu-params-grid {
    display: grid;
    grid-template-columns: 1.15fr 1fr 1fr;
    gap: 20px;
  }
  @media (max-width: 960px) {
    .vl-edu-params-grid {
      grid-template-columns: 1fr 1fr;
      gap: 14px;
    }
  }
  @media (max-width: 600px) {
    .vl-edu-campus-bar {
      padding: 16px;
    }
    .vl-edu-bar-header {
      flex-direction: column;
      align-items: stretch;
    }
    .vl-edu-kpi-pill {
      align-items: center;
      flex-direction: row;
      justify-content: space-between;
      padding: 10px 14px;
    }
    .vl-edu-params-grid {
      grid-template-columns: 1fr;
      gap: 12px;
    }
  }
  .vl-edu-param-col {
    background: #fbf9fd;
    border: 1.5px solid #f1f5f9;
    border-radius: 14px;
    padding: 14px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }
  .vl-edu-param-label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-family: 'Outfit', sans-serif;
    font-size: 0.88rem;
    font-weight: 800;
    color: #1e293b;
    margin-bottom: 10px;
    flex-wrap: wrap;
  }
  .vl-edu-tier-btns {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-bottom: 10px;
  }
  .vl-edu-tier-btn, .vl-edu-chip {
    flex: 1;
    min-width: 60px;
    padding: 8px 6px;
    border-radius: 10px;
    border: 1.5px solid #e2e8f0;
    background: #ffffff;
    color: #475569;
    font-family: 'Outfit', sans-serif;
    font-size: 0.8rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
    text-align: center;
    white-space: nowrap;
  }
  .vl-edu-tier-btn:hover, .vl-edu-chip:hover {
    border-color: #cbd5e1;
    color: #1e1b4b;
  }
  .vl-edu-tier-btn.active, .vl-edu-chip.active {
    background: #6366f1;
    color: #ffffff;
    border-color: #6366f1;
    box-shadow: 0 2px 8px rgba(99, 102, 241, 0.25);
  }
  .vl-mini-star {
    font-size: 0.68rem;
    color: #fef08a;
    font-weight: 800;
  }
  .vl-edu-stat-duo {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
    margin-bottom: 10px;
  }
  .vl-edu-stat-item {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 8px 10px;
    text-align: center;
  }
  .vl-edu-stat-num {
    font-family: 'Outfit', sans-serif;
    font-size: 0.95rem;
    font-weight: 900;
    color: #1e1b4b;
    line-height: 1.3;
  }
  .vl-edu-stat-sub {
    font-size: 0.65rem;
    color: #64748b;
    font-weight: 600;
    margin-top: 2px;
  }
  .vl-edu-grade-row {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 6px;
    margin-top: auto;
    padding-top: 6px;
  }
  .vl-edu-mini-pill {
    padding: 4px 10px;
    border-radius: 6px;
    border: 1px solid #e2e8f0;
    background: #ffffff;
    color: #64748b;
    font-size: 0.74rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.15s;
  }
  .vl-edu-mini-pill.active {
    background: #f3e8ff;
    border-color: #c084fc;
    color: #7e22ce;
  }
  .vl-ps-grade-badge {
    font-size: 0.68rem;
    font-weight: 800;
    padding: 2px 7px;
    border-radius: 4px;
    background: #f0fdf4;
    color: #166534;
    border: 1px solid #bbf7d0;
  }
  .vl-ps-capacity-tag {
    font-size: 0.72rem;
    color: #64748b;
    font-weight: 600;
    margin-top: 4px;
    display: flex;
    align-items: center;
    gap: 4px;
  }

  /* Slider Controls */
  .vl-cp-slider-wrap {
    position: relative;
    padding: 6px 0;
  }
  .vl-cp-slider {
    -webkit-appearance: none;
    appearance: none;
    width: 100%;
    height: 8px;
    border-radius: 5px;
    background: #e2e8f0;
    outline: none;
    transition: background 0.2s;
  }
  .vl-cp-slider::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: linear-gradient(135deg, #6366f1, #a855f7);
    cursor: pointer;
    box-shadow: 0 2px 6px rgba(0,0,0,0.25);
    border: 2.5px solid #ffffff;
    transition: transform 0.15s ease;
  }
  .vl-cp-slider::-webkit-slider-thumb:hover {
    transform: scale(1.15);
  }
  .vl-cp-slider-ticks {
    display: flex;
    justify-content: space-between;
    font-size: 0.76rem;
    color: #94a3b8;
    margin-top: 6px;
    font-weight: 600;
  }

  /* Custom Proposal Modal Styles */
  .custom-pkg-modal-backdrop {
    position: fixed;
    inset: 0;
    z-index: 10000;
    background: rgba(15, 23, 42, 0.72);
    backdrop-filter: blur(6px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    animation: cbFadeIn .25s ease;
  }
  .custom-pkg-modal-box {
    position: relative;
    background: #ffffff;
    border-radius: 22px;
    width: 100%;
    max-width: 720px;
    max-height: 92vh;
    overflow-y: auto;
    padding: 38px 40px;
    box-shadow: 0 24px 64px rgba(0,0,0,.3);
    animation: cbSlideUp .3s cubic-bezier(.22,1,.36,1);
  }
  .custom-pkg-summary-pill {
    background: #faf5ff;
    border: 1.5px solid #ddd6fe;
    border-radius: 14px;
    padding: 14px 18px;
    margin-bottom: 22px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
  }
  /* ==================== PRODUCT SELECTION & INTELLIGENCE ENGINE ==================== */
  .vl-ps-section {
    margin-top: 40px;
    background: #ffffff;
    border: 2px solid #ede9fe;
    border-radius: 24px;
    padding: 34px 30px;
    box-shadow: var(--vl-shadow-card);
  }
  .vl-ps-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 20px;
    margin-bottom: 24px;
    flex-wrap: wrap;
  }
  .vl-ps-title-wrap h3 {
    font-size: 1.45rem;
    font-weight: 800;
    color: #1e1b4b;
    margin: 4px 0 6px;
  }
  .vl-ps-title-wrap p {
    font-size: 0.94rem;
    color: #64748b;
    margin: 0;
  }
  .vl-ps-header-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
  }
  .vl-ps-cat-suggest-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 18px;
    border-radius: 12px;
    background: #ffffff;
    border: 2px solid #6366f1;
    color: #4338ca !important;
    font-family: 'Outfit', sans-serif;
    font-size: 0.92rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
    white-space: nowrap;
    box-shadow: 0 2px 8px rgba(99, 102, 241, 0.12);
  }
  .vl-ps-cat-suggest-btn:hover {
    background: #ede9fe;
    transform: translateY(-2px);
    box-shadow: 0 4px 14px rgba(99, 102, 241, 0.2);
  }
  .vl-ps-auto-suggest-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 22px;
    border-radius: 12px;
    background: linear-gradient(135deg, #f97316 0%, #ec4899 50%, #8b5cf6 100%);
    color: #ffffff !important;
    font-family: 'Outfit', sans-serif;
    font-size: 0.95rem;
    font-weight: 800;
    border: none;
    cursor: pointer;
    box-shadow: 0 4px 16px rgba(236, 72, 153, 0.35);
    transition: all 0.25s ease;
    white-space: nowrap;
  }
  .vl-ps-auto-suggest-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 22px rgba(236, 72, 153, 0.45);
  }

  /* Intelligence Meter Strip */
  .vl-ps-intel-box {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border: 1.5px solid #e2e8f0;
    border-radius: 18px;
    padding: 20px 24px;
    margin-bottom: 26px;
  }
  .vl-ps-intel-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 12px;
    flex-wrap: wrap;
  }
  .vl-ps-intel-stat {
    display: flex;
    align-items: baseline;
    gap: 6px;
  }
  .vl-ps-intel-label {
    font-size: 0.82rem;
    text-transform: uppercase;
    font-weight: 800;
    letter-spacing: 0.05em;
    color: #64748b;
  }
  .vl-ps-intel-val {
    font-family: 'Outfit', sans-serif;
    font-size: 1.35rem;
    font-weight: 900;
    color: #0f172a;
  }
  .vl-ps-progress-track {
    width: 100%;
    height: 10px;
    background: #e2e8f0;
    border-radius: 9999px;
    overflow: hidden;
    position: relative;
    margin-bottom: 12px;
  }
  .vl-ps-progress-fill {
    height: 100%;
    width: 0%;
    border-radius: 9999px;
    transition: width 0.35s ease, background 0.35s ease;
    background: linear-gradient(90deg, #10b981, #059669);
  }
  .vl-ps-progress-fill.warning {
    background: linear-gradient(90deg, #f59e0b, #d97706);
  }
  .vl-ps-progress-fill.over {
    background: linear-gradient(90deg, #ef4444, #dc2626);
  }
  .vl-ps-intel-feedback {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    font-size: 0.88rem;
    flex-wrap: wrap;
  }
  .vl-ps-feedback-msg {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 700;
  }
  .vl-ps-feedback-msg.safe { color: #059669; }
  .vl-ps-feedback-msg.warning { color: #d97706; }
  .vl-ps-feedback-msg.danger { color: #dc2626; }

  .vl-ps-cbse-meter {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.82rem;
    font-weight: 700;
  }
  .vl-ps-cbse-pill {
    padding: 3px 9px;
    border-radius: 6px;
    background: #e0f2fe;
    color: #0369a1;
  }
  .vl-ps-cbse-pill.active {
    background: #dcfce7;
    color: #15803d;
  }

  /* Category Allocation Guide */
  .vl-ps-alloc-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
    margin-top: 14px;
    padding-top: 14px;
    border-top: 1px dashed #cbd5e1;
  }
  @media (max-width: 860px) {
    .vl-ps-alloc-grid {
      grid-template-columns: repeat(2, 1fr);
    }
  }
  .vl-ps-alloc-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 8px 12px;
    display: flex;
    flex-direction: column;
    gap: 3px;
    transition: all 0.2s;
  }
  .vl-ps-alloc-title {
    font-size: 0.72rem;
    font-weight: 800;
    color: #475569;
    text-transform: uppercase;
    letter-spacing: 0.03em;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .vl-ps-alloc-val {
    font-family: 'Outfit', sans-serif;
    font-size: 0.95rem;
    font-weight: 800;
    color: #1e1b4b;
  }
  .vl-ps-alloc-bar {
    height: 4px;
    background: #f1f5f9;
    border-radius: 2px;
    overflow: hidden;
    margin-top: 2px;
  }
  .vl-ps-alloc-fill {
    height: 100%;
    background: #6366f1;
    border-radius: 2px;
    transition: width 0.3s ease;
  }

  /* Intelligent Suggestion Shelf */
  .vl-ps-shelf {
    background: linear-gradient(135deg, #fbf7ff 0%, #f5f3ff 100%);
    border: 1.5px solid #d8b4fe;
    border-radius: 18px;
    padding: 20px 22px;
    margin-bottom: 22px;
    box-shadow: 0 4px 18px rgba(139, 92, 246, 0.08);
  }
  .vl-ps-shelf-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 14px;
    flex-wrap: wrap;
  }
  .vl-ps-shelf-title {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 1.05rem;
    font-weight: 800;
    color: #1e1b4b;
  }
  .vl-ps-shelf-meta {
    font-size: 0.84rem;
    color: #6d28d9;
    font-weight: 700;
    background: #ede9fe;
    padding: 4px 12px;
    border-radius: 9999px;
  }
  .vl-ps-shelf-cards {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 14px;
  }
  .vl-ps-shelf-item {
    background: #ffffff;
    border: 1.5px solid #e9d5ff;
    border-radius: 14px;
    padding: 14px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: all 0.2s ease;
    box-shadow: 0 2px 8px rgba(99, 102, 241, 0.05);
  }
  .vl-ps-shelf-item:hover {
    border-color: #a855f7;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(168, 85, 247, 0.15);
  }
  .vl-ps-shelf-item-top {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 10px;
  }
  .vl-ps-shelf-item-icon {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    background: #f3e8ff;
    color: #7e22ce;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    flex-shrink: 0;
  }
  .vl-ps-shelf-item-name {
    font-size: 0.88rem;
    font-weight: 700;
    color: #1e1b4b;
    line-height: 1.3;
    margin-bottom: 4px;
  }
  .vl-ps-shelf-item-desc {
    font-size: 0.76rem;
    color: #64748b;
    line-height: 1.35;
  }
  .vl-ps-shelf-item-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding-top: 10px;
    border-top: 1px dashed #e2e8f0;
    margin-top: 8px;
  }
  .vl-ps-shelf-add-btn {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 14px;
    border-radius: 8px;
    background: #6366f1;
    color: #ffffff;
    font-size: 0.82rem;
    font-weight: 700;
    border: none;
    cursor: pointer;
    transition: all 0.18s;
  }
  .vl-ps-shelf-add-btn:hover {
    background: #4f46e5;
    transform: translateY(-1px);
  }
  .vl-ps-ai-badge {
    background: linear-gradient(135deg, #fef08a 0%, #fde047 100%);
    color: #854d0e;
    font-size: 0.68rem;
    font-weight: 800;
    padding: 2px 7px;
    border-radius: 4px;
    border: 1px solid #facc15;
    animation: vl-pulse-subtle 2s infinite;
  }
  @keyframes vl-pulse-subtle {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.9; transform: scale(1.02); }
  }
  .vl-ps-pill-badge {
    display: inline-block;
    padding: 1px 7px;
    border-radius: 9999px;
    font-size: 0.72rem;
    font-weight: 800;
    background: rgba(0, 0, 0, 0.08);
  }
  .vl-ps-pill.active .vl-ps-pill-badge {
    background: rgba(255, 255, 255, 0.3);
    color: #ffffff;
  }
  .vl-ps-card.ai-suggested {
    border-color: #facc15;
    box-shadow: 0 0 0 1px #facc15, 0 4px 14px rgba(250, 204, 21, 0.18);
  }

  /* Filters & Search Toolbar */
  .vl-ps-toolbar {
    display: flex;
    flex-direction: column;
    gap: 14px;
    margin-bottom: 24px;
    padding-bottom: 20px;
    border-bottom: 1.5px solid #f1f5f9;
  }
  .vl-ps-search-row {
    display: flex;
    gap: 14px;
    align-items: center;
  }
  .vl-ps-search-wrap {
    flex: 1;
    position: relative;
  }
  .vl-ps-search-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    pointer-events: none;
  }
  .vl-ps-search-input {
    width: 100%;
    padding: 12px 14px 12px 42px;
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    font-size: 0.94rem;
    font-family: inherit;
    background: #fafafa;
    color: #0f172a;
    transition: all 0.2s;
    box-sizing: border-box;
  }
  .vl-ps-search-input:focus {
    outline: none;
    border-color: #6366f1;
    background: #ffffff;
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
  }
  .vl-ps-filter-tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    align-items: center;
  }
  .vl-ps-filter-label {
    font-size: 0.8rem;
    font-weight: 800;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-right: 4px;
  }
  .vl-ps-pill {
    padding: 6px 14px;
    border-radius: 9999px;
    font-family: 'Outfit', sans-serif;
    font-size: 0.84rem;
    font-weight: 700;
    border: 1.5px solid #e2e8f0;
    background: #ffffff;
    color: #475569;
    cursor: pointer;
    transition: all 0.2s ease;
  }
  .vl-ps-pill:hover {
    border-color: #cbd5e1;
    color: #1e1b4b;
  }
  .vl-ps-pill.active {
    background: #6366f1;
    color: #ffffff;
    border-color: #6366f1;
    box-shadow: 0 3px 10px rgba(99, 102, 241, 0.25);
  }
  .vl-ps-pill.active.pkg-basic {
    background: #0284c7;
    border-color: #0284c7;
  }
  .vl-ps-pill.active.pkg-advance {
    background: #7c3aed;
    border-color: #7c3aed;
  }
  .vl-ps-pill.active.pkg-premium {
    background: #db2777;
    border-color: #db2777;
  }

  /* Product Cards Grid */
  .vl-ps-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
    gap: 16px;
    max-height: 580px;
    overflow-y: auto;
    padding: 4px;
  }
  @media (max-width: 640px) {
    .vl-ps-grid {
      grid-template-columns: 1fr;
    }
  }
  .vl-ps-card {
    border: 2px solid #e2e8f0;
    border-radius: 16px;
    padding: 16px;
    background: #ffffff;
    transition: all 0.2s ease;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: relative;
    cursor: pointer;
    user-select: none;
  }
  .vl-ps-card:hover {
    border-color: #cbd5e1;
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.06);
  }
  .vl-ps-card.selected {
    border-color: #6366f1;
    background: #fbf9fd;
    box-shadow: 0 6px 20px rgba(99, 102, 241, 0.14);
  }
  .vl-ps-card-top {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 12px;
  }
  .vl-ps-check-wrap {
    flex-shrink: 0;
    margin-top: 2px;
  }
  .vl-ps-checkbox {
    width: 20px;
    height: 20px;
    border-radius: 6px;
    border: 2px solid #cbd5e1;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #ffffff;
    color: transparent;
    font-size: 12px;
    font-weight: 900;
    transition: all 0.2s;
  }
  .vl-ps-card.selected .vl-ps-checkbox {
    background: #6366f1;
    border-color: #6366f1;
    color: #ffffff;
  }
  .vl-ps-card-info {
    flex: 1;
    min-width: 0;
  }
  .vl-ps-badge-row {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-bottom: 6px;
  }
  .vl-ps-pkg-badge {
    font-size: 0.68rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding: 2px 7px;
    border-radius: 4px;
  }
  .vl-ps-pkg-badge.basic { background: #e0f2fe; color: #0284c7; }
  .vl-ps-pkg-badge.advance { background: #ede9fe; color: #6d28d9; }
  .vl-ps-pkg-badge.premium { background: #fce7f3; color: #db2777; }

  .vl-ps-cat-badge {
    font-size: 0.68rem;
    font-weight: 700;
    padding: 2px 7px;
    border-radius: 4px;
    background: #f1f5f9;
    color: #475569;
  }
  .vl-ps-grade-badge {
    font-size: 0.68rem;
    font-weight: 700;
    padding: 2px 7px;
    border-radius: 4px;
    background: #fef3c7;
    color: #92400e;
    display: inline-flex;
    align-items: center;
    border: 1px solid #fde68a;
  }
  .vl-ps-capacity-badge {
    font-size: 0.68rem;
    font-weight: 700;
    padding: 2px 7px;
    border-radius: 4px;
    background: #ecfdf5;
    color: #065f46;
    display: inline-flex;
    align-items: center;
    border: 1px solid #a7f3d0;
  }
  .vl-ps-card-title {
    font-size: 0.95rem;
    font-weight: 700;
    color: #1e293b;
    line-height: 1.35;
    margin-bottom: 4px;
  }
  .vl-ps-card-desc {
    font-size: 0.78rem;
    color: #64748b;
    line-height: 1.35;
  }
  .vl-ps-card-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: 14px;
    padding-top: 12px;
    border-top: 1px solid #f1f5f9;
  }
  .vl-ps-card-price {
    font-family: 'Outfit', sans-serif;
    font-size: 1.05rem;
    font-weight: 800;
    color: #0f172a;
  }
  .vl-ps-qty-stepper {
    display: inline-flex;
    align-items: center;
    background: #ffffff;
    border: 1.5px solid #e2e8f0;
    border-radius: 8px;
    overflow: hidden;
  }
  .vl-ps-qty-btn {
    width: 28px;
    height: 28px;
    background: #f8fafc;
    border: none;
    color: #475569;
    font-weight: 800;
    font-size: 14px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.15s;
  }
  .vl-ps-qty-btn:hover { background: #e2e8f0; color: #0f172a; }
  .vl-ps-qty-val {
    width: 32px;
    text-align: center;
    font-family: 'Outfit', sans-serif;
    font-size: 0.9rem;
    font-weight: 800;
    color: #0f172a;
  }

  /* Summary Drawer / Bar */
  .vl-ps-summary-bar {
    margin-top: 24px;
    background: #1e1b4b;
    color: #ffffff;
    border-radius: 18px;
    padding: 20px 26px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    box-shadow: 0 14px 34px rgba(30, 27, 75, 0.25);
    flex-wrap: wrap;
  }
  .vl-ps-sum-metrics {
    display: flex;
    align-items: center;
    gap: 24px;
    flex-wrap: wrap;
  }
  .vl-ps-sum-val {
    font-family: 'Outfit', sans-serif;
    font-size: 1.45rem;
    font-weight: 900;
    color: #fef08a;
  }
  .vl-ps-sum-label {
    font-size: 0.76rem;
    text-transform: uppercase;
    font-weight: 700;
    letter-spacing: 0.04em;
    color: #c7d2fe;
  }
  .vl-ps-sum-actions {
    display: flex;
    align-items: center;
    gap: 12px;
  }
  .vl-ps-reset-btn {
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.25);
    color: #ffffff;
    padding: 10px 18px;
    border-radius: 10px;
    font-family: 'Outfit', sans-serif;
    font-size: 0.88rem;
    font-weight: 700;
    cursor: pointer;
    transition: background 0.2s;
  }
  .vl-ps-reset-btn:hover {
    background: rgba(255, 255, 255, 0.2);
  }
  .vl-ps-order-btn {
    background: linear-gradient(135deg, #ffffff 0%, #ffedd5 100%);
    color: #db2777 !important;
    border: none;
    padding: 12px 24px;
    border-radius: 12px;
    font-family: 'Outfit', sans-serif;
    font-size: 0.98rem;
    font-weight: 900;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(0,0,0,0.2);
    transition: all 0.25s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
  }
  .vl-ps-order-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.28);
  }

  /* ==================== LEAD FORM ==================== */
  .vl-form-panel {
    display: grid;
    grid-template-columns: 1fr 1.15fr;
    gap: 52px;
    /* align-items: center; */
  }

  @media (max-width: 900px) {
    .vl-form-panel {
      grid-template-columns: 1fr;
      gap: 36px;
    }
  }

  .vl-checklist-items {
    margin-top: 30px;
    padding: 0;
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 18px;
  }

  .vl-checklist-items li {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    font-size: 1.06rem;
    color: var(--vl-body);
    font-weight: 600;
  }

  .vl-checklist-badge {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: #fdf2f8;
    color: #db2777;
    border: 1.5px solid #fbcfe8;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    margin-top: 2px;
    font-weight: 900;
    font-size: 0.9rem;
  }

  .vl-form-card {
    background: #ffffff;
    border: 2px solid #e0e7ff;
    border-radius: 26px;
    padding: 40px;
    box-shadow: 0 18px 40px rgba(99, 102, 241, 0.12);
  }

  .vl-form-grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
  }

  @media (max-width: 540px) {
    .vl-form-grid-2 {
      grid-template-columns: 1fr;
    }
  }

  .vl-field {
    margin-bottom: 18px;
  }

  .vl-field label {
    display: block;
    font-family: 'Outfit', sans-serif;
    font-size: 0.92rem;
    font-weight: 700;
    color: var(--vl-heading);
    margin-bottom: 6px;
  }

  .vl-field input,
  .vl-field textarea {
    width: 100%;
    padding: 14px 16px;
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    font-size: 0.98rem;
    font-family: inherit;
    background: #faf5ff;
    color: var(--vl-heading);
    transition: all 0.2s ease;
    box-sizing: border-box;
  }

  .vl-field textarea {
    resize: vertical;
    min-height: 74px;
  }

  .vl-field input:focus,
  .vl-field textarea:focus {
    outline: none;
    border-color: #8b5cf6;
    background: #ffffff;
    box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.16);
  }

  .vl-form-submit-vibrant {
    width: 100%;
    background: linear-gradient(135deg, #f97316 0%, #ec4899 50%, #8b5cf6 100%);
    color: #ffffff;
    border: none;
    padding: 17px;
    font-family: 'Outfit', sans-serif;
    font-weight: 900;
    font-size: 1.1rem;
    border-radius: 14px;
    cursor: pointer;
    box-shadow: 0 10px 25px rgba(236, 72, 153, 0.4);
    transition: all 0.25s ease;
  }

  .vl-form-submit-vibrant:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 32px rgba(236, 72, 153, 0.55);
  }

  .vl-form-note {
    font-size: 0.86rem;
    color: var(--vl-muted);
    margin-top: 14px;
    text-align: center;
    font-weight: 500;
  }

  .vl-confirm {
    display: none;
    background: #fdf2f8;
    color: #db2777;
    padding: 32px;
    border-radius: 18px;
    border: 2px solid #fbcfe8;
    text-align: center;
    box-shadow: var(--vl-shadow-card);
  }

  .vl-confirm-icon {
    font-size: 3rem;
    display: inline-block;
    margin-bottom: 12px;
  }

  /* ==================== COMPARISON TABLE ==================== */
  .vl-table-card {
    background: #ffffff;
    border: 2px solid #ede9fe;
    border-radius: 22px;
    overflow: hidden;
    box-shadow: var(--vl-shadow-card);
  }

  .vl-table-wrap {
    overflow-x: auto;
  }

  .vl-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
  }

  .vl-table th {
    padding: 22px 26px;
    font-family: 'Outfit', sans-serif;
    font-size: 1.05rem;
    font-weight: 900;
  }

  .vl-table th:first-child {
    background: #faf5ff;
    color: #6d28d9;
    width: 30%;
  }

  .vl-table th:nth-child(2) {
    background: #fff7ed;
    color: #ea580c;
    width: 35%;
  }

  .vl-table th:nth-child(3) {
    background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
    color: #ffffff;
    width: 35%;
  }

  .vl-table td {
    padding: 20px 26px;
    border-bottom: 1.5px solid #f1f5f9;
    font-size: 0.98rem;
  }

  .vl-table tr:last-child td {
    border-bottom: none;
  }

  .vl-table td:first-child {
    font-weight: 700;
    color: var(--vl-heading);
    background: #faf5ff;
  }

  .vl-table td.no {
    color: #ea580c;
    background: #fffbf7;
    font-weight: 600;
  }

  .vl-table td.yes {
    color: #6d28d9;
    font-weight: 800;
    background: #faf5ff;
  }

  /* ==================== FAQ CAROUSEL ==================== */
  .vl-faq-carousel {
    position: relative;
  }

  .vl-faq-slide {
    display: none;
    animation: vl-fade-in 0.35s ease;
  }

  .vl-faq-slide.active {
    display: block;
  }

  @keyframes vl-fade-in {
    from { opacity: 0; transform: translateY(12px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .vl-faq-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 26px;
  }

  @media (max-width: 920px) {
    .vl-faq-grid {
      grid-template-columns: repeat(2, 1fr);
    }
  }

  @media (max-width: 600px) {
    .vl-faq-grid {
      grid-template-columns: 1fr;
    }
  }

  .vl-faq-card {
    background: #ffffff;
    border: 2px solid #ede9fe;
    border-radius: 20px;
    padding: 32px 28px;
    display: flex;
    flex-direction: column;
    box-shadow: var(--vl-shadow-card);
    transition: all 0.25s ease;
  }

  .vl-faq-card:hover {
    border-color: #c084fc;
    box-shadow: var(--vl-shadow-hover);
    transform: translateY(-5px);
  }

  .vl-faq-card__q {
    font-family: 'Outfit', sans-serif;
    font-size: 1.26rem;
    font-weight: 800;
    color: var(--vl-heading);
    line-height: 1.35;
    margin-bottom: 14px;
  }

  .vl-faq-card__divider {
    width: 40px;
    height: 4px;
    background: linear-gradient(90deg, #f97316 0%, #ec4899 100%);
    border-radius: 4px;
    margin-bottom: 16px;
  }

  .vl-faq-card__a {
    font-size: 0.96rem;
    color: var(--vl-body);
    line-height: 1.68;
    flex: 1;
  }

  .vl-faq-card__a ul {
    padding-left: 18px;
    margin: 8px 0 0;
  }

  .vl-faq-card__a li {
    margin-bottom: 6px;
  }

  .vl-faq-nav {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 20px;
    margin-top: 40px;
    padding-top: 26px;
    border-top: 2px solid #ede9fe;
  }

  .vl-faq-btn {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    border: 2px solid #ddd6fe;
    background: #ffffff;
    color: #6d28d9;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    box-shadow: var(--vl-shadow-card);
  }

  .vl-faq-btn:hover:not(:disabled) {
    background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
    border-color: #6366f1;
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(99, 102, 241, 0.35);
  }

  .vl-faq-btn:disabled {
    opacity: 0.35;
    cursor: not-allowed;
  }

  .vl-faq-dots {
    display: flex;
    gap: 8px;
    align-items: center;
  }

  .vl-faq-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #ddd6fe;
    cursor: pointer;
    transition: all 0.25s ease;
    border: none;
    padding: 0;
  }

  .vl-faq-dot.active {
    background: linear-gradient(135deg, #f97316 0%, #ec4899 100%);
    width: 28px;
    border-radius: 12px;
  }

  .vl-faq-counter {
    font-family: 'Outfit', sans-serif;
    font-size: 0.95rem;
    color: #6d28d9;
    font-weight: 800;
    min-width: 50px;
    text-align: center;
  }

  /* ==================== FINAL CALL TO ACTION ==================== */
  .vl-final-cta-vibrant {
    background: linear-gradient(135deg, #4338ca 0%, #7c3aed 38%, #db2777 75%, #f97316 100%);
    color: #ffffff;
    padding: 90px 0;
    position: relative;
    overflow: hidden;
  }

  .vl-final-cta-vibrant::before {
    content: "";
    position: absolute;
    top: 50%;
    right: 8%;
    transform: translateY(-50%);
    width: 500px;
    height: 500px;
    background: radial-gradient(circle, rgba(254, 240, 138, 0.35) 0%, transparent 65%);
    border-radius: 50%;
    pointer-events: none;
  }

  .vl-final-cta-vibrant h2 {
    color: #ffffff;
    font-size: clamp(2.3rem, 4.2vw, 3.2rem);
    max-width: 24ch;
  }

  .vl-final-cta-vibrant p {
    color: #ffffff;
    margin-top: 18px;
    font-size: 1.2rem;
    max-width: 56ch;
    font-weight: 500;
  }

  /* ==================== CALLBACK MODAL ==================== */
  .cb-modal-backdrop {
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(15, 23, 42, 0.65);
    backdrop-filter: blur(4px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    animation: cbFadeIn .25s ease;
  }
  @keyframes cbFadeIn {
    from { opacity: 0; }
    to   { opacity: 1; }
  }
  .cb-modal-box {
    position: relative;
    background: #ffffff;
    border-radius: 20px;
    width: 100%;
    max-width: 680px;
    max-height: 90vh;
    overflow-y: auto;
    padding: 40px 44px;
    box-shadow: 0 24px 64px rgba(0,0,0,.25);
    animation: cbSlideUp .3s cubic-bezier(.22,1,.36,1);
  }
  @keyframes cbSlideUp {
    from { opacity: 0; transform: translateY(30px) scale(.97); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
  }
  .cb-modal-close {
    position: absolute;
    top: 16px;
    right: 16px;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: 1.5px solid #e2e8f0;
    background: #f8fafc;
    color: #64748b;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background .2s, color .2s;
  }
  .cb-modal-close:hover {
    background: #fee2e2;
    border-color: #fca5a5;
    color: #dc2626;
  }
  .cb-modal-header {
    margin-bottom: 28px;
    padding-bottom: 20px;
    border-bottom: 1px solid #f1f5f9;
  }
  @media (max-width: 600px) {
    .cb-modal-box { padding: 28px 20px; }
    .cb-modal-box .vl-form-grid-2 { grid-template-columns: 1fr !important; }
  }

  /* ==================== COMPREHENSIVE MOBILE RESPONSIVE ==================== */

  /* --- Global Mobile Adjustments --- */
  @media (max-width: 768px) {
    .vidyalab-wrap {
      padding: 0 16px;
    }
    .vl-section {
      padding: 56px 0;
    }
    .vl-section-head {
      margin-bottom: 32px;
    }
    .vl-section-head h2 {
      font-size: clamp(1.6rem, 6vw, 2.2rem);
    }
    .vl-section-head p {
      font-size: 1rem;
    }
  }

  @media (max-width: 480px) {
    .vidyalab-wrap {
      padding: 0 14px;
    }
    .vl-section {
      padding: 40px 0;
    }
    .vl-section-head {
      margin-bottom: 24px;
    }
    .vl-section-head h2 {
      font-size: clamp(1.45rem, 5.5vw, 1.85rem);
    }
    .vl-section-head p {
      font-size: 0.94rem;
      line-height: 1.6;
    }
  }

  /* --- Hero Section Mobile --- */
  @media (max-width: 768px) {
    .vl-hero-vibrant {
      padding: 48px 0 56px;
    }
    .vl-hero-vibrant h1 {
      font-size: clamp(1.75rem, 6.5vw, 2.6rem);
      margin-top: 10px;
    }
    .vl-hero-vibrant p.lead {
      font-size: 1rem;
      margin-top: 16px;
    }
    .vl-hero-ctas {
      margin-top: 24px;
      flex-direction: column;
      gap: 12px;
    }
    .vl-btn-vibrant-cta,
    .vl-btn-glass-cta {
      width: 100%;
      justify-content: center;
      padding: 14px 20px;
      font-size: 0.98rem;
    }
    .vl-hero-stats {
      margin-top: 28px;
      padding-top: 20px;
      gap: 10px;
    }
    .vl-stat-box {
      padding: 12px 14px;
      border-radius: 12px;
    }
    .vl-stat-box .num {
      font-size: 1.55rem;
    }
    .vl-stat-box .label {
      font-size: 0.75rem;
    }
  }

  @media (max-width: 480px) {
    .vl-hero-vibrant {
      padding: 36px 0 44px;
    }
    .vl-hero-vibrant h1 {
      font-size: clamp(1.5rem, 6vw, 2rem);
    }
    .vl-badge-pill {
      font-size: 0.72rem;
      padding: 5px 12px;
    }
  }

  /* --- Hero Image Responsive --- */
  .vl-hero-grid > div:last-child img {
    width: 100%;
    height: auto;
    border-radius: 16px;
    display: block;
    object-fit: cover;
    max-height: 340px;
  }
  @media (max-width: 980px) {
    .vl-hero-grid > div:last-child img {
      max-height: 280px;
      border-radius: 14px;
    }
  }
  @media (max-width: 480px) {
    .vl-hero-grid > div:last-child img {
      max-height: 200px;
      border-radius: 12px;
    }
  }

  /* --- Outcomes Section Mobile --- */
  @media (max-width: 768px) {
    .vl-outcomes-grid {
      grid-template-columns: 1fr;
      gap: 20px;
    }
    .vl-outcome-content {
      padding: 22px 20px;
    }
    .vl-outcome-card h3 {
      font-size: 1.3rem;
    }
    .vl-outcome-card p {
      font-size: 0.94rem;
    }
    .vl-outcome-img {
      aspect-ratio: 16 / 10;
    }
  }

  /* --- Features Section Mobile --- */
  @media (max-width: 768px) {
    .vl-features-grid {
      grid-template-columns: 1fr;
      gap: 20px;
    }
    .vl-feature-card-body {
      padding: 20px;
    }
    .vl-feature-card h3 {
      font-size: 1.18rem;
    }
    .vl-feature-card-img {
      height: 180px;
    }
  }

  /* --- Pricing Section Mobile --- */
  @media (max-width: 768px) {
    .vl-plans-grid {
      grid-template-columns: 1fr;
      max-width: 100%;
      gap: 24px;
    }
    .vl-plan-card {
      padding: 28px 22px;
      border-radius: 20px;
    }
    .vl-plan-price {
      font-size: 2.6rem;
    }
    .vl-plan-summary {
      font-size: 0.92rem;
    }
    .vl-plan-list li {
      font-size: 0.9rem;
      gap: 10px;
    }
    .vl-plan-check-icon {
      width: 20px;
      height: 20px;
      font-size: 0.72rem;
    }
    .vl-plan-badge-top {
      font-size: 0.74rem;
      padding: 6px 18px;
    }
  }

  /* --- Package Toggle Mobile --- */
  @media (max-width: 600px) {
    .vl-pkg-toggle-pill {
      flex-direction: column;
      border-radius: 16px;
      width: 100%;
    }
    .vl-pkg-tab-btn {
      width: 100%;
      justify-content: center;
      padding: 12px 16px;
      font-size: 0.88rem;
      border-radius: 12px;
    }
  }

  /* --- Custom Advisor Banner Mobile --- */
  @media (max-width: 768px) {
    .vl-custom-advisor-banner {
      flex-direction: column;
      text-align: center;
      padding: 20px 16px;
      gap: 16px;
    }
    .vl-cab-content h3 {
      font-size: 1.1rem;
    }
    .vl-cab-content p {
      font-size: 0.88rem;
    }
    .vl-cab-cta-btn {
      width: 100%;
    }
  }

  /* --- Custom Package Builder Mobile --- */
  @media (max-width: 768px) {
    .vl-edu-campus-bar {
      padding: 16px 14px;
      border-radius: 16px;
    }
    .vl-edu-bar-header {
      flex-direction: column;
      gap: 12px;
    }
    .vl-edu-kpi-pill {
      align-items: center;
      flex-direction: row;
      justify-content: space-between;
      padding: 10px 14px;
    }
    .vl-edu-params-grid {
      grid-template-columns: 1fr;
      gap: 14px;
    }
    .vl-edu-tier-btns {
      gap: 6px;
    }
    .vl-edu-tier-btn, .vl-edu-chip {
      min-width: 55px;
      padding: 8px 4px;
      font-size: 0.74rem;
    }
    .vl-cp-slider-ticks {
      font-size: 0.68rem;
    }
    .vl-ps-section {
      padding: 22px 16px;
      border-radius: 18px;
    }
    .vl-ps-header {
      flex-direction: column;
      gap: 14px;
    }
    .vl-ps-header-actions {
      width: 100%;
      flex-direction: column;
      gap: 10px;
    }
    .vl-ps-cat-suggest-btn,
    .vl-ps-auto-suggest-btn {
      width: 100%;
      justify-content: center;
      font-size: 0.85rem;
      padding: 12px 14px;
    }
    .vl-ps-intel-box {
      padding: 14px 16px;
      border-radius: 14px;
    }
    .vl-ps-intel-row {
      flex-direction: column;
      align-items: flex-start;
      gap: 10px;
    }
    .vl-ps-intel-val {
      font-size: 1.1rem;
    }
    .vl-ps-intel-feedback {
      flex-direction: column;
      align-items: flex-start;
      gap: 10px;
    }
    .vl-ps-cbse-meter {
      flex-wrap: wrap;
      gap: 6px;
    }
    .vl-ps-alloc-grid {
      grid-template-columns: 1fr 1fr;
      gap: 8px;
    }
    .vl-ps-shelf {
      padding: 16px;
      border-radius: 14px;
    }
    .vl-ps-shelf-head {
      flex-direction: column;
      align-items: flex-start;
      gap: 8px;
    }
    .vl-ps-shelf-title {
      font-size: 0.92rem;
      flex-wrap: wrap;
    }
    .vl-ps-shelf-cards {
      grid-template-columns: 1fr;
    }
    .vl-ps-grid {
      grid-template-columns: 1fr;
      max-height: 400px;
    }
    .vl-ps-summary-bar {
      flex-direction: column;
      align-items: stretch;
      gap: 16px;
      padding: 16px 18px;
      border-radius: 14px;
    }
    .vl-ps-sum-metrics {
      flex-direction: column;
      gap: 14px;
    }
    .vl-ps-sum-val {
      font-size: 1.2rem;
    }
    .vl-ps-sum-actions {
      flex-direction: column;
      gap: 10px;
    }
    .vl-ps-reset-btn,
    .vl-ps-order-btn {
      width: 100%;
      justify-content: center;
      text-align: center;
    }
    .vl-ps-title-wrap h3 {
      font-size: 1.15rem;
    }
  }

  /* --- Lead Form Section Mobile --- */
  @media (max-width: 768px) {
    .vl-form-panel {
      grid-template-columns: 1fr;
      gap: 28px;
    }
    .vl-form-card {
      padding: 24px 18px;
      border-radius: 20px;
    }
    .vl-form-grid-2 {
      grid-template-columns: 1fr;
      gap: 0;
    }
    .vl-field input,
    .vl-field textarea {
      padding: 12px 14px;
      font-size: 0.94rem;
      border-radius: 10px;
    }
    .vl-form-submit-vibrant {
      padding: 15px;
      font-size: 1rem;
      border-radius: 12px;
    }
    .vl-checklist-items {
      margin-top: 20px;
      gap: 14px;
    }
    .vl-checklist-items li {
      font-size: 0.94rem;
    }
  }

  /* --- Comparison Table Mobile (card-style stacking) --- */
  @media (max-width: 768px) {
    .vl-table-card {
      border-radius: 16px;
    }
    .vl-table th,
    .vl-table td {
      padding: 14px 16px;
      font-size: 0.85rem;
    }
    .vl-table th {
      font-size: 0.88rem;
    }
    .vl-table-wrap {
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
    }
    .vl-table {
      min-width: 600px;
    }
  }

  /* --- FAQ Carousel Mobile --- */
  @media (max-width: 768px) {
    .vl-faq-grid {
      grid-template-columns: 1fr;
      gap: 16px;
    }
    .vl-faq-card {
      padding: 22px 20px;
      border-radius: 16px;
    }
    .vl-faq-card__q {
      font-size: 1.08rem;
    }
    .vl-faq-card__a {
      font-size: 0.9rem;
    }
    .vl-faq-nav {
      margin-top: 28px;
      padding-top: 20px;
      gap: 14px;
    }
    .vl-faq-btn {
      width: 42px;
      height: 42px;
      border-radius: 12px;
    }
  }

  /* --- Final CTA Mobile --- */
  @media (max-width: 768px) {
    .vl-final-cta-vibrant {
      padding: 56px 0;
    }
    .vl-final-cta-vibrant h2 {
      font-size: clamp(1.6rem, 5.5vw, 2.4rem);
    }
    .vl-final-cta-vibrant p {
      font-size: 1rem;
    }
  }

  @media (max-width: 480px) {
    .vl-final-cta-vibrant {
      padding: 40px 0;
    }
    .vl-final-cta-vibrant h2 {
      font-size: clamp(1.4rem, 5vw, 1.85rem);
    }
  }

  /* --- Modals Mobile --- */
  @media (max-width: 600px) {
    .cb-modal-backdrop,
    .custom-pkg-modal-backdrop {
      padding: 12px;
      align-items: flex-end;
    }
    .cb-modal-box,
    .custom-pkg-modal-box {
      padding: 24px 18px;
      border-radius: 20px 20px 0 0;
      max-height: 95vh;
    }
    .cb-modal-header {
      margin-bottom: 18px;
      padding-bottom: 14px;
    }
    .cb-modal-header h2,
    #cbModalTitle,
    #cpModalTitle {
      font-size: 1.25rem !important;
    }
    .custom-pkg-summary-pill {
      flex-direction: column;
      gap: 10px;
      text-align: center;
    }
    .custom-pkg-summary-pill > div:last-child {
      text-align: center;
    }
  }

  /* --- Fix Overflow Globally on Mobile --- */
  @media (max-width: 768px) {
    .vidyalab-page {
      overflow-x: hidden;
    }
    .vl-hero-vibrant::before {
      width: 300px;
      height: 300px;
      top: -60px;
      right: -40px;
    }
    .vl-hero-vibrant::after {
      width: 250px;
      height: 250px;
      bottom: -60px;
      left: -40px;
    }
    .vl-final-cta-vibrant::before {
      width: 250px;
      height: 250px;
    }
  }

  /* --- Touch-Friendly Interactions for Mobile --- */
  @media (max-width: 768px) {
    .vl-outcome-card:hover,
    .vl-feature-card:hover,
    .vl-plan-card:hover,
    .vl-faq-card:hover {
      transform: none;
    }
    .vl-outcome-card:active,
    .vl-feature-card:active {
      transform: scale(0.99);
    }
  }

  /* --- Blueprint Glass Card Mobile --- */
  @media (max-width: 768px) {
    .vl-blueprint-glass {
      padding: 18px;
      border-radius: 16px;
    }
    .vl-blueprint-head {
      flex-direction: column;
      gap: 8px;
      align-items: flex-start;
    }
  }

  /* --- Smooth scroll for mobile --- */
  @media (max-width: 768px) {
    html {
      scroll-behavior: smooth;
    }
  }
</style>
@endpush
@section('contents')

<!-- =====================================================================
     HERO
     ===================================================================== -->
<section class="relative pt-12 pb-16 lg:pt-20 lg:pb-24 overflow-hidden bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">

      <div class="lg:col-span-6 space-y-6">
       

        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold uppercase tracking-wider">
          <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
          Building Schools That Prepare Students for the Future
        </div>

        <h1 class="text-4xl sm:text-5xl lg:text-[52px] font-extrabold text-brand-navy leading-[1.12] tracking-tight">
          Skillvation <span class="text-brand-orange">Lab</span>
        </h1>

        <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-xl">
          A school today is expected to do more than deliver academic knowledge. Students need opportunities to create, experiment, solve problems, use technology, communicate ideas and apply what they learn in real-life situations.
        </p>
        <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-xl">
         Skillvation Lab helps schools create structured, practical learning environments where students can move from learning concepts to applying them.
        </p>


        <div class="flex flex-wrap gap-3">
          @foreach([
            ['fa-robot',     'text-emerald-500', 'Robotics & AI'],
            ['fa-flask',     'text-blue-500',    'STEM & Science'],
            ['fa-lightbulb', 'text-purple-500',  'Design Thinking'],
          ] as [$icon, $color, $label])
          <div class="inline-flex items-center gap-2 bg-slate-50 border border-slate-200 rounded-full px-4 py-1.5 text-xs font-bold text-slate-700">
            <i class="fa-solid {{ $icon }} {{ $color }}"></i> {{ $label }}
          </div>
          @endforeach
        </div>

        <div class="flex flex-wrap items-center gap-4 pt-2">
          <a href="{{ auth()->check() ? '#demo' : route('login', ['redirect' => url()->current() . '#demo', 'tab' => 'otp']) }}" class="inline-flex items-center justify-center px-7 py-3.5 rounded-xl bg-brand-navy hover:bg-brand-darknavy text-white text-sm font-bold transition-all shadow-md hover:shadow-xl hover:-translate-y-0.5 group">
            Let's Build Your Skill Lab
            <i class="fa-solid fa-arrow-right ml-2.5 text-xs transition-transform group-hover:translate-x-1"></i>
          </a>
          
        </div>
      </div>

      <div class="lg:col-span-6">
        <div class="relative">
          <div class="absolute -inset-2 bg-gradient-to-tr from-emerald-200/40 to-brand-navy/10 rounded-3xl transform rotate-1 blur-sm"></div>
          <div class="relative bg-white p-3 rounded-3xl border-2 border-emerald-300/50 shadow-2xl overflow-hidden">
            <div class="aspect-[4/3] rounded-2xl overflow-hidden bg-slate-100">
              <img src="{{ asset('frontend/img/skillbox/Workonmaterialsandmachines.jpeg') }}"
                   alt="Students working in a Skillvation skill lab"
                   class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" />
            </div>
          </div>
        </div>
      </div>

    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mt-14 lg:mt-20">
      <div class="bg-emerald-50 border border-emerald-100 rounded-2xl p-6 text-center shadow-sm">
        <div class="text-3xl lg:text-4xl font-black text-brand-navy mb-1">16</div>
        <div class="text-xs lg:text-sm font-semibold text-slate-600">Skill Learning Domains</div>
      </div>
      <div class="bg-emerald-50 border border-emerald-100 rounded-2xl p-6 text-center shadow-sm">
        <div class="text-3xl lg:text-4xl font-black text-brand-orange mb-1">100%</div>
        <div class="text-xs lg:text-sm font-semibold text-slate-600">Turnkey — Infrastructure to Support</div>
      </div>
      <div class="bg-emerald-50 border border-emerald-100 rounded-2xl p-6 text-center shadow-sm">
        <div class="text-3xl lg:text-4xl font-black text-brand-navy mb-1">ICSE &amp; State</div>
        <div class="text-xs lg:text-sm font-semibold text-slate-600">Board</div>
      </div>
    </div>
  </div>
</section>

<!-- =====================================================================
     WHAT IS SKILLVATION LAB
     ===================================================================== -->
<section class="py-16 lg:py-24 bg-[#e4faed] border-y border-emerald-100">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">

      <div class="lg:col-span-5 space-y-6">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white text-emerald-700 text-xs font-bold uppercase tracking-wider border border-emerald-200 shadow-sm">
          About This Lab
        </div>
        <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-navy leading-tight">
          What Is Skillvation Lab?
        </h2>
        <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
          Skillvation Lab is a multi-disciplinary skill-learning environment designed to bring practical, experiential and future-focused learning into the school ecosystem.
        </p>
        <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
          A school today is expected to do more than deliver academic knowledge. Students need opportunities to create, experiment, solve problems, use technology, communicate ideas and apply what they learn in real-life situations. Skillvation Lab makes this possible.
        </p>
        <div class="flex flex-col gap-3 pt-2">
          @foreach([
            'Integrated multi-domain skill learning environment',
            'Complete solution: infrastructure, equipment & curriculum',
            'Designed for ICSE, State Board and academic enhancement',
          ] as $point)
          <div class="flex items-start gap-3 bg-white rounded-xl p-3.5 border border-emerald-100 shadow-sm">
            <i class="fa-solid fa-check-circle text-emerald-600 mt-0.5 flex-shrink-0"></i>
            <span class="text-sm font-semibold text-slate-700">{{ $point }}</span>
          </div>
          @endforeach
        </div>
      </div>

      <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="rounded-2xl overflow-hidden border-2 border-emerald-200 shadow-lg aspect-[4/3] bg-slate-100 group">
          <img src="{{ asset('frontend/img/skillbox/Workonlifeforms.jpeg') }}"
               alt="Students engaged in hands-on skill learning"
               class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
        </div>
        <div class="rounded-2xl overflow-hidden border-2 border-emerald-200 shadow-lg aspect-[4/3] bg-slate-100 group">
          <img src="{{ asset('frontend/img/skillbox/homeimg01.jpeg') }}"
               alt="Skillvation lab in a school"
               class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
        </div>
      </div>

    </div>
  </div>
</section>

<!-- =====================================================================
     MAKING SKILL LABS SMARTER WITH LATAA OS
     ===================================================================== -->
<!-- BEGIN: LATAA OS Smarter Skill Labs Section -->
<section class="py-20 lg:py-28 bg-gradient-to-br from-slate-950 via-[#0a1630] to-slate-950 text-white relative overflow-hidden border-b border-cyan-500/20">
  <!-- Ambient background glow elements -->
  <div class="absolute -top-32 -left-32 w-96 h-96 rounded-full bg-cyan-500/15 blur-3xl pointer-events-none"></div>
  <div class="absolute -bottom-32 -right-32 w-96 h-96 rounded-full bg-blue-600/15 blur-3xl pointer-events-none"></div>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
    
    <!-- Section Header -->
    <div class="text-center max-w-3xl mx-auto mb-14">
      <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-cyan-500/10 border border-cyan-400/30 text-cyan-400 text-xs font-bold uppercase tracking-widest shadow-sm mb-4">
        <i class="fa-solid fa-microchip"></i> Making Skill Labs Smarter with LATAA OS
      </div>
      <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight mb-5 leading-tight">
        Connecting Practical Learning with <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 via-sky-300 to-blue-400">Intelligent Academic Support</span>
      </h2>
      <p class="text-slate-300 text-base sm:text-lg leading-relaxed mb-3">
        Skillvation Labs are designed to create practical and experiential learning environments for State Board and ICSE schools.
      </p>
      <p class="text-cyan-300/90 text-base sm:text-lg font-medium leading-relaxed m-0">
        <strong>LATAA OS</strong> adds an intelligent academic support layer to these environments, helping teachers connect practical activities with structured teaching and learning experiences.
      </p>
    </div>

    <!-- Infographic Sub-Badge -->
    <div class="text-center mb-10">
      <div class="inline-flex items-center gap-2.5 px-5 py-2 rounded-full bg-slate-900/80 border border-cyan-500/30 text-cyan-300 text-xs font-bold uppercase tracking-wider shadow-inner">
        <i class="fa-solid fa-wand-magic-sparkles text-cyan-400"></i> How LATAA OS Powers Smart Lab Environments
      </div>
    </div>

    <!-- 5-Node Infographic Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
      
      <!-- Card 1 -->
      <div class="group relative p-7 rounded-2xl bg-slate-900/70 border border-white/10 hover:border-cyan-400/50 transition-all duration-300 shadow-xl hover:-translate-y-1.5 hover:shadow-cyan-500/10">
        <div class="flex items-center justify-between mb-5">
          <div class="w-12 h-12 rounded-xl bg-cyan-500/10 border border-cyan-500/30 text-cyan-400 flex items-center justify-center text-xl shadow-xs group-hover:scale-110 group-hover:bg-cyan-500/20 transition-all">
            <i class="fa-solid fa-book-bookmark"></i>
          </div>
          <!-- <span class="text-xs font-extrabold uppercase px-2.5 py-1 rounded-md bg-cyan-500/10 text-cyan-300 border border-cyan-500/20">Feature 01</span> -->
        </div>
        <h3 class="text-lg font-bold text-white mb-2 group-hover:text-cyan-300 transition-colors">Lesson Planning & Resources</h3>
        <p class="text-slate-400 text-sm leading-relaxed m-0">Curriculum-linked lesson planning and teaching resources.</p>
      </div>

      <!-- Card 2 -->
      <div class="group relative p-7 rounded-2xl bg-slate-900/70 border border-white/10 hover:border-indigo-400/50 transition-all duration-300 shadow-xl hover:-translate-y-1.5 hover:shadow-indigo-500/10">
        <div class="flex items-center justify-between mb-5">
          <div class="w-12 h-12 rounded-xl bg-indigo-500/10 border border-indigo-500/30 text-indigo-400 flex items-center justify-center text-xl shadow-xs group-hover:scale-110 group-hover:bg-indigo-500/20 transition-all">
            <i class="fa-solid fa-lightbulb"></i>
          </div>
          <!-- <span class="text-xs font-extrabold uppercase px-2.5 py-1 rounded-md bg-indigo-500/10 text-indigo-300 border border-indigo-500/20">Feature 02</span> -->
        </div>
        <h3 class="text-lg font-bold text-white mb-2 group-hover:text-indigo-300 transition-colors">Activity & Project Ideas</h3>
        <p class="text-slate-400 text-sm leading-relaxed m-0">AI-assisted activity and project ideas.</p>
      </div>

      <!-- Card 3 -->
      <div class="group relative p-7 rounded-2xl bg-slate-900/70 border border-white/10 hover:border-emerald-400/50 transition-all duration-300 shadow-xl hover:-translate-y-1.5 hover:shadow-emerald-500/10">
        <div class="flex items-center justify-between mb-5">
          <div class="w-12 h-12 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 flex items-center justify-center text-xl shadow-xs group-hover:scale-110 group-hover:bg-emerald-500/20 transition-all">
            <i class="fa-solid fa-chalkboard-user"></i>
          </div>
          <!-- <span class="text-xs font-extrabold uppercase px-2.5 py-1 rounded-md bg-emerald-500/10 text-emerald-300 border border-emerald-500/20">Feature 03</span> -->
        </div>
        <h3 class="text-lg font-bold text-white mb-2 group-hover:text-emerald-300 transition-colors">Teacher Preparation</h3>
        <p class="text-slate-400 text-sm leading-relaxed m-0">Teacher preparation and classroom delivery.</p>
      </div>

    </div>

    <!-- Bottom Row (2 Centered Balanced Cards) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl mx-auto mb-14">
      
      <!-- Card 4 -->
      <div class="group relative p-7 rounded-2xl bg-slate-900/70 border border-white/10 hover:border-amber-400/50 transition-all duration-300 shadow-xl hover:-translate-y-1.5 hover:shadow-amber-500/10">
        <div class="flex items-center justify-between mb-5">
          <div class="w-12 h-12 rounded-xl bg-amber-500/10 border border-amber-500/30 text-amber-400 flex items-center justify-center text-xl shadow-xs group-hover:scale-110 group-hover:bg-amber-500/20 transition-all">
            <i class="fa-solid fa-file-circle-check"></i>
          </div>
          <!-- <span class="text-xs font-extrabold uppercase px-2.5 py-1 rounded-md bg-amber-500/10 text-amber-300 border border-amber-500/20">Feature 04</span> -->
        </div>
        <h3 class="text-lg font-bold text-white mb-2 group-hover:text-amber-300 transition-colors">Worksheets & Assessments</h3>
        <p class="text-slate-400 text-sm leading-relaxed m-0">Worksheets, assessments, and learning materials.</p>
      </div>

      <!-- Card 5 -->
      <div class="group relative p-7 rounded-2xl bg-slate-900/70 border border-white/10 hover:border-purple-400/50 transition-all duration-300 shadow-xl hover:-translate-y-1.5 hover:shadow-purple-500/10">
        <div class="flex items-center justify-between mb-5">
          <div class="w-12 h-12 rounded-xl bg-purple-500/10 border border-purple-500/30 text-purple-400 flex items-center justify-center text-xl shadow-xs group-hover:scale-110 group-hover:bg-purple-500/20 transition-all">
            <i class="fa-solid fa-network-wired"></i>
          </div>
          <!-- <span class="text-xs font-extrabold uppercase px-2.5 py-1 rounded-md bg-purple-500/10 text-purple-300 border border-purple-500/20">Feature 05</span> -->
        </div>
        <h3 class="text-lg font-bold text-white mb-2 group-hover:text-purple-300 transition-colors">Structured Academic Support</h3>
        <p class="text-slate-400 text-sm leading-relaxed m-0">Structured academic support for practical skill development.</p>
      </div>

    </div>

    <!-- Active Transformation Infographic Banner -->
    <div class="p-8 sm:p-10 rounded-3xl bg-gradient-to-r from-slate-900/90 via-[#0d1d3d] to-slate-900/90 border border-cyan-500/30 shadow-2xl relative">
      <div class="text-center mb-8">
        <span class="text-xs font-bold uppercase tracking-widest text-cyan-400">Intelligent Ecosystem Loop</span>
        <h3 class="text-xl sm:text-2xl font-bold text-white mt-1">Connecting Equipment with Practical Knowledge</h3>
      </div>

      <!-- 3 Flow Steps -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 relative">
        
        <!-- Step 1 -->
        <div class="flex items-center gap-4 p-4 rounded-2xl bg-white/5 border border-white/10 hover:border-blue-400/40 transition-colors">
          <div class="w-12 h-12 rounded-xl bg-blue-500/20 border border-blue-400/30 text-blue-400 flex items-center justify-center text-xl flex-shrink-0">
            <i class="fa-solid fa-screwdriver-wrench"></i>
          </div>
          <div>
            <!-- <div class="text-xs font-bold uppercase text-slate-400">Step 01</div> -->
            <div class="text-white font-bold text-base">Lab Setup</div>
            <p class="text-slate-300 text-xs mt-0.5 m-0 leading-normal">Infrastructure, tools & equipment</p>
          </div>
        </div>

        <!-- Step 2: Core Intelligence -->
        <div class="flex items-center gap-4 p-4 rounded-2xl bg-gradient-to-r from-blue-600/20 to-cyan-500/20 border border-cyan-400/50 shadow-lg shadow-cyan-500/10 relative overflow-hidden">
          <span class="absolute top-2 right-2 px-2 py-0.5 rounded-full bg-cyan-400 text-slate-950 text-[9px] font-black uppercase tracking-wider">AI Layer</span>
          <div class="w-12 h-12 rounded-xl bg-cyan-500/30 border border-cyan-400/40 text-cyan-300 flex items-center justify-center text-xl flex-shrink-0">
            <i class="fa-solid fa-microchip"></i>
          </div>
          <div>
            <!-- <div class="text-xs font-bold uppercase text-cyan-400">Step 02 &bull; LATAA OS</div> -->
            <div class="text-cyan-200 font-extrabold text-base">Academic Intelligence</div>
            <p class="text-slate-200 text-xs mt-0.5 m-0 leading-normal">Lesson planning & practical projects</p>
          </div>
        </div>

        <!-- Step 3 -->
        <div class="flex items-center gap-4 p-4 rounded-2xl bg-white/5 border border-white/10 hover:border-emerald-400/40 transition-colors">
          <div class="w-12 h-12 rounded-xl bg-emerald-500/20 border border-emerald-400/30 text-emerald-400 flex items-center justify-center text-xl flex-shrink-0">
            <i class="fa-solid fa-graduation-cap"></i>
          </div>
          <div>
            <!-- <div class="text-xs font-bold uppercase text-slate-400">Step 03</div> -->
            <div class="text-white font-bold text-base">Student Mastery</div>
            <p class="text-slate-300 text-xs mt-0.5 m-0 leading-normal">Experiential learning for ICSE & State Boards</p>
          </div>
        </div>

      </div>

      <!-- Narrative & Outcome Footnote -->
      <div class="mt-8 pt-6 border-t border-white/10 flex flex-col lg:flex-row items-center justify-between gap-6 text-center lg:text-left">
        <div class="space-y-1.5 max-w-3xl">
          <div class="text-sm sm:text-base font-semibold text-cyan-300">
            <span class="text-white font-bold uppercase tracking-wider text-xs mr-1.5">The Outcome:</span>
            A skill lab supported not just by infrastructure and equipment, but also by intelligent teaching resources and structured academic support.
          </div>
        </div>
        <a href="{{ route('lataa') }}" class="inline-flex items-center gap-2.5 px-7 py-3.5 rounded-full bg-gradient-to-r from-cyan-400 to-blue-500 hover:from-cyan-300 hover:to-blue-400 text-slate-950 font-extrabold text-sm transition-all duration-300 shadow-lg shadow-cyan-500/25 flex-shrink-0 hover:scale-105">
          <span>Explore LATAA OS</span>
          <i class="fa-solid fa-arrow-right text-xs"></i>
        </a>
      </div>

    </div>

  </div>
</section>
<!-- END: LATAA OS Smarter Skill Labs Section -->

<!-- =====================================================================
     11 SKILL DOMAINS
     ===================================================================== -->
<section class="py-16 lg:py-24 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <div class="text-center max-w-3xl mx-auto mb-14 space-y-3">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold uppercase tracking-wider">
        What the Lab Can Bring
      </div>
      <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-navy">16 Skill Learning Domains</h2>
      <p class="text-base text-slate-600">The lab can be configured to bring together any combination of these skill learning areas.</p>
    </div>

    @php
    $domains = [
      ['fa-robot',         'bg-emerald-100','text-emerald-600','Robotics',          'Hands-on robotics kits, coding platforms, and engineering challenges.'],
      ['fa-robot',         'bg-emerald-100','text-emerald-600','Coding',          'Hands-on robotics kits, coding platforms, and engineering challenges.'],
      ['fa-brain',         'bg-blue-100',   'text-blue-600',   'Artificial Intelligence',     'Introductory AI concepts, tools, and real-world application projects.'],
      ['fa-flask',         'bg-purple-100', 'text-purple-600', 'Appareals',  'Physics, chemistry, biology experiments and science-based project learning.'],
      ['fa-bolt',          'bg-yellow-100', 'text-yellow-600', 'Electronics & Communication',     'Breadboards, circuits, components, and electronics prototyping tools.'],
      ['fa-lightbulb',     'bg-orange-100', 'text-orange-600', 'Design Thinking',             'Structured design challenges, prototyping, and creative problem-solving.'],
      ['fa-calculator',    'bg-cyan-100',   'text-cyan-600',   'Agriculture & Gardening','Applied maths, data tools, and real-world financial literacy programmes.'],
      ['fa-leaf',          'bg-pink-100',   'text-pink-600',   'Healthcare',    'Creative art projects, traditional crafts, and design-based skill activities.'],
      ['fa-bullhorn',      'bg-red-100',    'text-red-600',    'Makers Tool',        'Storytelling, content creation, public speaking, and media literacy.'],
      ['fa-laptop-code',   'bg-indigo-100', 'text-indigo-600', 'Food Production',              'Digital literacy, productivity tools, internet safety, and basic computing.'],
      ['fa-heart',         'bg-rose-100',   'text-rose-600',   'Beauty & Wellness',                 'Communication, collaboration, emotional intelligence, and leadership.'],
      ['fa-briefcase',     'bg-teal-100',   'text-teal-600',   'Mass Media','Real-world vocational exposure and application-based skill development.'],
      ['fa-robot',         'bg-emerald-100','text-emerald-600','Retail & Marketing',          'Hands-on robotics kits, coding platforms, and engineering challenges.'],
      ['fa-robot',         'bg-emerald-100','text-emerald-600','Photography',          'Hands-on robotics kits, coding platforms, and engineering challenges.'],
      ['fa-brain',         'bg-blue-100',   'text-blue-600',   'AR/VR',     'Introductory AI concepts, tools, and real-world application projects.'],
      ['fa-flask',         'bg-purple-100', 'text-purple-600', 'Satelite & Rockets',  'Physics, chemistry, biology experiments and science-based project learning.'],
    ];
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
      @foreach($domains as [$icon, $iconBg, $iconColor, $title, $desc])
      <div class="bg-[#e4faed] rounded-2xl p-5 border border-emerald-100 flex gap-4 items-start hover:shadow-md transition-shadow">
        <div class="w-11 h-11 rounded-xl {{ $iconBg }} {{ $iconColor }} flex items-center justify-center text-lg flex-shrink-0 mt-0.5">
          <i class="fa-solid {{ $icon }}"></i>
        </div>
        <div>
          <h3 class="text-sm font-bold text-brand-navy mb-1">{{ $title }}</h3>
          <p class="text-xs text-slate-600 leading-relaxed">{{ $desc }}</p>
        </div>
      </div>
      @endforeach
    </div>

  </div>
</section>

{{-- =====================================================================
     WHAT'S INCLUDED (Turnkey Implementation) — copied from Composite Skill Basic
     ===================================================================== --}}
<section class="py-16 lg:py-24 bg-white" id="program">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-3xl mx-auto mb-12">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-brand-orange/10 text-brand-orange text-xs font-bold uppercase tracking-wider mb-3">
        <span>★</span> Turnkey Implementation
      </div>
      <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-navy leading-tight">
        What's included in the <span class="text-brand-orange">Complete Setup</span>
      </h2>
      <p class="mt-3 text-slate-500 text-sm sm:text-base">
        One dedicated partner, one transparent contract, and complete accountability for continuous learning.
      </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
      @php
      $whatsIncluded = [
        [
          'img'   => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=600&q=80',
          'pill'  => 'Hardware & Furniture',
          'pillClasses' => 'bg-violet-100 text-violet-700',
          'title' => 'Lab Hardware & Workstations',
          'desc'  => 'Robotics kits, AI/data stations, electronics benches, and coding pods ergonomically sized to your classroom footprint.',
        ],
        [
          'img'   => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=600&q=80',
          'pill'  => 'Academics & Pedagogy',
          'pillClasses' => 'bg-pink-100 text-pink-700',
          'title' => 'CBSE Curriculum Mapping',
          'desc'  => 'Every project is mapped to specific CBSE syllabus units (Grades VI–XII) so lab sessions reinforce regular classroom theory.',
        ],
        [
          'img'   => 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=600&q=80',
          'pill'  => 'Faculty Empowerment',
          'pillClasses' => 'bg-orange-100 text-orange-700',
          'title' => 'Teacher Training & Certification',
          'desc'  => 'Your existing faculty are empowered and certified to facilitate practical sessions independently with no recurring vendor reliance.',
        ],
        [
          'img'   => 'https://images.unsplash.com/photo-1621905251918-48416bd8575a?auto=format&fit=crop&w=600&q=80',
          'pill'  => 'Care & Spares',
          'pillClasses' => 'bg-teal-100 text-teal-700',
          'title' => 'Annual Maintenance & Support',
          'desc'  => 'Routine hardware servicing, continuous software updates, replacement spares, and a dedicated support helpline.',
        ],
        [
          'img'   => 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?auto=format&fit=crop&w=900&q=80',
          'pill'  => 'Future-Ready Skills',
          'pillClasses' => 'bg-orange-100 text-amber-700',
          'title' => 'Digital Lab',
          'desc'  => 'Empowers schools with digital learning solutions for coding, programming, software-based education, and LMS platforms. Our solutions enable interactive learning, build digital skills, and prepare students for a technology-driven future.',
        ],
      ];
      @endphp

      @foreach($whatsIncluded as $f)
      <div class="group bg-white rounded-2xl border-2 border-slate-100 overflow-hidden shadow-sm hover:shadow-xl hover:border-violet-200 hover:-translate-y-1.5 transition-all duration-300 flex flex-col">
        <div class="h-48 overflow-hidden bg-slate-100">
          <img src="{{ $f['img'] }}" alt="{{ $f['title'] }}" loading="lazy"
               class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
        </div>
        <div class="p-6 flex-1 flex flex-col">
          <span class="inline-block w-fit text-[0.7rem] font-extrabold uppercase tracking-wider px-3 py-1 rounded-md mb-3 {{ $f['pillClasses'] }}">
            {{ $f['pill'] }}
          </span>
          <h3 class="text-lg font-extrabold text-brand-navy mb-2">{{ $f['title'] }}</h3>
          <p class="text-sm text-slate-600 leading-relaxed m-0">{{ $f['desc'] }}</p>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

  <!-- ==================== PRICING PLANS & CUSTOM PACKAGE BUILDER ==================== -->
  <section class="vl-section bg-peach" id="plans">
    <div class="vidyalab-wrap">
      <div class="vl-section-head center">
        <!-- <div class="vl-eyebrow purple">
          <span>★</span> Skillvation Lab Packages
        </div>
        <h3>Explore Components in the Skillvation Lab Kit</h3> -->
        <!-- <h2>{{ ($setting->lab_customization_status ?? 'active') == 'active' ? 'Choose or customize the right lab package for' : 'Choose the right lab package for' }} <span class="vl-grad-violet">your campus</span></h2> -->
        <!-- <p>Every tier includes complete hardware setup, curriculum integration, and teacher certification.{{ ($setting->lab_customization_status ?? 'active') == 'active' ? ' Select a standard plan or use our intelligent advisor to tailor by your budget & student cohort.' : '' }}</p> -->
      </div>

      @if(($setting->lab_customization_status ?? 'active') == 'active')
      {{-- Mode Switcher Tabs --}}
      <!-- <div class="vl-pkg-toggle-wrapper">
        <div class="vl-pkg-toggle-pill" role="tablist">
          <button type="button" class="vl-pkg-tab-btn active" id="tabFixedPlans" onclick="switchPackageTab('fixed')" role="tab" aria-selected="true">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
            <span>Standard Packages</span>
          </button>
          <button type="button" class="vl-pkg-tab-btn" id="tabCustomAdvisor" onclick="switchPackageTab('custom')" role="tab" aria-selected="false">
            <span class="vl-sparkle-pill">✨ Smart Recommender</span>
            <span>Custom Package Advisor</span>
          </button>
        </div>
      </div> -->
      @endif

      {{-- VIEW 1: Standard Turnkey Packages --}}
      <div id="fixedPackagesView">
        {{-- Quick Jump Navigation Pills --}}
        <!-- <div style="display:flex;justify-content:center;gap:12px;margin:32px auto 20px;flex-wrap:wrap;">
          <a href="#skill-sectors-section" style="display:inline-flex;align-items:center;gap:7px;padding:9px 20px;border-radius:24px;background:#eff6ff;color:#1e40af;font-size:13px;font-weight:700;border:1px solid #bfdbfe;text-decoration:none;transition:all .2s;">
            <i class="fa-solid fa-cube text-blue-600"></i> Skillvation Lab Basic
          </a>
          <a href="#skill-sectors-section-advance" style="display:inline-flex;align-items:center;gap:7px;padding:9px 20px;border-radius:24px;background:#f0fdf4;color:#047857;font-size:13px;font-weight:700;border:1px solid #a7f3d0;text-decoration:none;transition:all .2s;">
            <i class="fa-solid fa-layer-group text-emerald-600"></i> Skillvation Lab Advance
          </a>
          <a href="#skill-sectors-section-premium" style="display:inline-flex;align-items:center;gap:7px;padding:9px 20px;border-radius:24px;background:#f5f3ff;color:#6d28d9;font-size:13px;font-weight:700;border:1px solid #ddd6fe;text-decoration:none;transition:all .2s;">
            <i class="fa-solid fa-crown text-purple-600"></i> Skillvation Lab Premium
          </a>
          <a href="javascript:void(0);" role="button" class="btn-trigger-dml" data-source="labs/stem" data-reference="skillvation-lab" style="display:inline-flex;align-items:center;gap:7px;padding:9px 20px;border-radius:24px;background:#fff7ed;color:#c2410c;font-size:13px;font-weight:700;border:1px solid #fed7aa;text-decoration:none;transition:all .2s;cursor:pointer;">
            <i class="fa-solid fa-pen-ruler text-orange-500"></i> Design My Lab
          </a>
        </div> -->

        {{-- 1. BASIC PACKAGE (Skillvation Lab - 74) --}}
        <div id="skill-sectors-section" style="margin-top:36px;">
          <div class="max-w-7xl mx-auto">
            <div class="text-center max-w-2xl mx-auto mb-12">
              <!-- <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-brand-navy/10 text-brand-navy text-xs font-bold uppercase tracking-wider mb-3">
                Basic Package
              </div> -->
              <h2 id="sks-heading" class="text-2xl sm:text-3xl font-extrabold text-brand-navy leading-tight"></h2>
              <!-- <p class="mt-3 text-slate-500 text-sm sm:text-base">
                Browse the curated equipment, activity items, and consumable resources included in the Skillvation Lab Basic Package.
              </p> -->
            </div>

            {{-- Loading Indicator --}}
            <div id="sks-loading" class="text-center py-16">
              <div class="inline-flex items-center gap-3 text-brand-navy font-medium text-sm">
                <i class="fa-solid fa-circle-notch fa-spin text-xl text-brand-orange"></i>
                <span>Loading Skillvation Lab inventory details…</span>
              </div>
            </div>

            {{-- Error State --}}
            <div id="sks-error" class="hidden max-w-md mx-auto bg-red-50 border border-red-200 text-red-700 rounded-2xl p-6 text-center">
              <i class="fa-solid fa-triangle-exclamation text-2xl mb-2 text-red-400"></i>
              <p class="text-sm font-medium">Unable to load kit details at this moment. Please refresh the page.</p>
            </div>

            {{-- Dynamic Cards Container --}}
            <div id="sks-content" class="hidden">
              <div style="position:relative;">
                <div style="overflow:visible;border-radius:12px;" id="sks-carousel-viewport">
                  <div id="sks-boxes"
                       style="display:flex;gap:16px;transition:none;align-items:flex-start;"></div>
                </div>
              </div>

              {{-- CTA Bar inside Kit Box --}}
              <div style="margin-top:40px;border-radius:16px;background:linear-gradient(135deg,#0b2545 0%,#1e3a8a 100%);padding:28px 32px;display:flex;flex-wrap:wrap;align-items:center;gap:20px;box-shadow:0 8px 30px rgba(11,37,69,.25);">
                <div style="flex:1;min-width:220px;">
                  <!-- <h4 style="font-size:17px;font-weight:800;color:#fff;margin:0 0 6px;">Need a Tailored Configuration?</h4>
                  <p style="font-size:13px;color:#bfdbfe;margin:0;line-height:1.6;">Adjust quantities, add optional modules or custom skill domains to match your school's exact requirements.</p> -->
                </div>
                <div style="display:flex;flex-wrap:wrap;gap:10px;">
                  <!-- <div style="position:relative;" class="sks-customise-wrap">
                    <button type="button" class="sks-customise-toggle-btn"
                       style="display:inline-flex;align-items:center;gap:8px;padding:11px 22px;border-radius:10px;background:#f4742b;color:#fff;font-size:13px;font-weight:700;border:none;cursor:pointer;transition:all .2s;white-space:nowrap;">
                      <i class="fa-solid fa-sliders" style="font-size:11px;"></i> Customise This Lab
                      <i class="fa-solid fa-chevron-down" style="font-size:10px;margin-left:2px;"></i>
                    </button>
                    <div class="sks-customise-menu"
                         style="display:none;position:absolute;right:0;bottom:calc(100% + 8px);min-width:230px;background:#fff;border-radius:12px;box-shadow:0 12px 32px rgba(0,0,0,.18);overflow:hidden;z-index:50;">
                      <a href="{{ auth()->check() ? url('/sso/shop') . '?target=%2Fskillvation-cart' : route('login', ['redirect' => url('/sso/shop') . '?target=%2Fskillvation-cart', 'tab' => 'otp']) }}"
                         style="display:flex;align-items:center;gap:10px;padding:13px 16px;color:#0b2545;font-size:13px;font-weight:600;text-decoration:none;border-bottom:1px solid #eef1f6;transition:background .15s;"
                         onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#fff'">
                        <i class="fa-solid fa-cart-shopping" style="color:#f4742b;width:16px;"></i>
                        <span>Buy Standard Skillvation Lab</span>
                      </a>
                      <a href="javascript:void(0);" role="button" class="btn-trigger-dml" data-source="labs/stem" data-reference="skillvation-lab"
                         style="display:flex;align-items:center;gap:10px;padding:13px 16px;color:#0b2545;font-size:13px;font-weight:600;text-decoration:none;transition:background .15s;cursor:pointer;"
                         onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#fff'">
                        <i class="fa-solid fa-pen-ruler" style="color:#2563eb;width:16px;"></i>
                        <span>Design My Lab</span>
                      </a>
                    </div>
                  </div>
                  <a href="{{ auth()->check() ? '#demo' : route('login', ['redirect' => url()->current() . '#demo?package=basic', 'tab' => 'otp']) }}"
                     data-package="basic"
                     onclick="@if(auth()->check()) if(window.setEnquiryPackage){window.setEnquiryPackage('basic');} @endif"
                     style="display:inline-flex;align-items:center;gap:8px;padding:11px 22px;border-radius:10px;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);color:#fff;font-size:13px;font-weight:700;text-decoration:none;transition:all .2s;white-space:nowrap;">
                    <i class="fa-solid fa-file-lines" style="font-size:11px;"></i> Request Proposal
                  </a> -->
                  {{-- Two direct action buttons: Buy Skillvation Lab (→ Skillvation cart, id 74) + Request for Proposal --}}
                  @if(($setting->skillvation_lab_purchase_status ?? 'active') == 'active')
                  <a href="{{ auth()->check() ? url('/sso/shop') . '?target=%2Fskillvation-cart' : route('login', ['redirect' => url('/sso/shop') . '?target=%2Fskillvation-cart', 'tab' => 'otp']) }}"
                     style="display:inline-flex;align-items:center;gap:8px;padding:11px 22px;border-radius:10px;background:#f4742b;color:#fff;font-size:13px;font-weight:700;border:none;text-decoration:none;cursor:pointer;transition:all .2s;white-space:nowrap;">
                    <i class="fa-solid fa-cart-shopping" style="font-size:11px;"></i> Buy Skillvation Lab
                  </a>
                  @endif
                  @if(($setting->skillvation_lab_proposal_status ?? 'active') == 'active')
                  <a href="{{ auth()->check() ? '#demo' : route('login', ['redirect' => url()->current() . '#demo?package=basic', 'tab' => 'otp']) }}"
                     data-package="basic"
                     onclick="@if(auth()->check()) if(window.setEnquiryPackage){window.setEnquiryPackage('basic');} @endif"
                     style="display:inline-flex;align-items:center;gap:8px;padding:11px 22px;border-radius:10px;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);color:#fff;font-size:13px;font-weight:700;text-decoration:none;transition:all .2s;white-space:nowrap;">
                    <i class="fa-solid fa-file-lines" style="font-size:11px;"></i> Request for Proposal
                  </a>
                  @endif
                </div>
              </div>

              {{-- Count Badge --}}
              <div style="text-align:center;margin-top:20px;">
                <span style="display:inline-flex;align-items:center;gap:8px;padding:6px 16px;border-radius:20px;background:rgba(11,37,69,.05);border:1px solid rgba(11,37,69,.1);color:#0b2545;font-size:11px;font-weight:700;">
                  <i class="fa-solid fa-circle-check" style="color:#22c55e;"></i>
                  <span id="sks-count">…</span> categories · <span id="sks-items">…</span> items in this lab
                </span>
              </div>
            </div>

          </div>
        </div>

        {{-- 2. ADVANCE PACKAGE (Skillvation Lab Advance - 385) --}}
        <div id="skill-sectors-section-advance" style="margin-top:48px;padding-top:48px;border-top:1px solid #e2e8f0;">
          <div class="max-w-7xl mx-auto">
            {{-- Quick Jump Navigation Pills --}}
            <!-- <div style="display:flex;justify-content:center;gap:12px;margin:0 auto 24px;flex-wrap:wrap;">
              <a href="#skill-sectors-section" style="display:inline-flex;align-items:center;gap:7px;padding:9px 20px;border-radius:24px;background:#eff6ff;color:#1e40af;font-size:13px;font-weight:700;border:1px solid #bfdbfe;text-decoration:none;transition:all .2s;">
                <i class="fa-solid fa-cube text-blue-600"></i> Skillvation Lab Basic
              </a>
              <a href="#skill-sectors-section-advance" style="display:inline-flex;align-items:center;gap:7px;padding:9px 20px;border-radius:24px;background:#f0fdf4;color:#047857;font-size:13px;font-weight:700;border:1px solid #a7f3d0;text-decoration:none;transition:all .2s;">
                <i class="fa-solid fa-layer-group text-emerald-600"></i> Skillvation Lab Advance
              </a>
              <a href="#skill-sectors-section-premium" style="display:inline-flex;align-items:center;gap:7px;padding:9px 20px;border-radius:24px;background:#f5f3ff;color:#6d28d9;font-size:13px;font-weight:700;border:1px solid #ddd6fe;text-decoration:none;transition:all .2s;">
                <i class="fa-solid fa-crown text-purple-600"></i> Skillvation Lab Premium
              </a>
              <a href="javascript:void(0);" role="button" class="btn-trigger-dml" data-source="labs/stem" data-reference="skillvation-lab-advance" style="display:inline-flex;align-items:center;gap:7px;padding:9px 20px;border-radius:24px;background:#fff7ed;color:#c2410c;font-size:13px;font-weight:700;border:1px solid #fed7aa;text-decoration:none;transition:all .2s;cursor:pointer;">
                <i class="fa-solid fa-pen-ruler text-orange-500"></i> Design My Lab
              </a>
            </div> -->
            <div class="text-center max-w-2xl mx-auto mb-12">
              <!-- <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-600/10 text-emerald-700 text-xs font-bold uppercase tracking-wider mb-3">
                Advance Package
              </div> -->
              <h2 id="sks-adv-heading" class="text-2xl sm:text-3xl font-extrabold text-brand-navy leading-tight"></h2>
              <!-- <p class="mt-3 text-slate-500 text-sm sm:text-base">
                Browse the curated equipment, activity items, and consumable resources included in the Skillvation Lab Advance Package.
              </p> -->
            </div>

            {{-- Loading Indicator --}}
            <div id="sks-adv-loading" class="text-center py-16">
              <div class="inline-flex items-center gap-3 text-brand-navy font-medium text-sm">
                <i class="fa-solid fa-circle-notch fa-spin text-xl text-brand-orange"></i>
                <span>Loading advance kit inventory details…</span>
              </div>
            </div>

            {{-- Error State --}}
            <div id="sks-adv-error" class="hidden max-w-md mx-auto bg-red-50 border border-red-200 text-red-700 rounded-2xl p-6 text-center">
              <i class="fa-solid fa-triangle-exclamation text-2xl mb-2 text-red-400"></i>
              <p class="text-sm font-medium">Unable to load advance kit details at this moment. Please refresh the page.</p>
            </div>

            {{-- Dynamic Cards Container --}}
            <div id="sks-adv-content" class="hidden">
              <div style="position:relative;">
                <div style="overflow:visible;border-radius:12px;" id="sks-adv-carousel-viewport">
                  <div id="sks-adv-boxes"
                       style="display:flex;gap:16px;transition:none;align-items:flex-start;"></div>
                </div>
              </div>

              {{-- CTA Bar inside Kit Box --}}
              <div style="margin-top:40px;border-radius:16px;background:linear-gradient(135deg,#0b2545 0%,#047857 100%);padding:28px 32px;display:flex;flex-wrap:wrap;align-items:center;gap:20px;box-shadow:0 8px 30px rgba(11,37,69,.25);">
                <div style="flex:1;min-width:220px;">
                  <!-- <h4 style="font-size:17px;font-weight:800;color:#fff;margin:0 0 6px;">Explore the Advance Configuration</h4>
                  <p style="font-size:13px;color:#bfdbfe;margin:0;line-height:1.6;">Enhanced equipment and deeper activity modules for advanced skill delivery.</p> -->
                </div>
                <div style="display:flex;flex-wrap:wrap;gap:10px;">
                  <!-- <div style="position:relative;" class="sks-customise-wrap">
                    <button type="button" class="sks-customise-toggle-btn"
                       style="display:inline-flex;align-items:center;gap:8px;padding:11px 22px;border-radius:10px;background:#f4742b;color:#fff;font-size:13px;font-weight:700;border:none;cursor:pointer;transition:all .2s;white-space:nowrap;">
                      <i class="fa-solid fa-sliders" style="font-size:11px;"></i> Customise Advance Lab
                      <i class="fa-solid fa-chevron-down" style="font-size:10px;margin-left:2px;"></i>
                    </button>
                    <div class="sks-customise-menu"
                         style="display:none;position:absolute;right:0;bottom:calc(100% + 8px);min-width:230px;background:#fff;border-radius:12px;box-shadow:0 12px 32px rgba(0,0,0,.18);overflow:hidden;z-index:50;">
                      <a href="{{ auth()->check() ? url('/sso/shop') . '?target=%2Fskillvation-advance-cart' : route('login', ['redirect' => url('/sso/shop') . '?target=%2Fskillvation-advance-cart', 'tab' => 'otp']) }}"
                         style="display:flex;align-items:center;gap:10px;padding:13px 16px;color:#0b2545;font-size:13px;font-weight:600;text-decoration:none;border-bottom:1px solid #eef1f6;transition:background .15s;"
                         onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#fff'">
                        <i class="fa-solid fa-cart-shopping" style="color:#f4742b;width:16px;"></i>
                        <span>Buy Skillvation Lab Advance</span>
                      </a>
                      <a href="javascript:void(0);" role="button" class="btn-trigger-dml" data-source="labs/stem" data-reference="skillvation-lab-advance"
                         style="display:flex;align-items:center;gap:10px;padding:13px 16px;color:#0b2545;font-size:13px;font-weight:600;text-decoration:none;transition:background .15s;cursor:pointer;"
                         onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#fff'">
                        <i class="fa-solid fa-pen-ruler" style="color:#2563eb;width:16px;"></i>
                        <span>Design My Lab</span>
                      </a>
                    </div>
                  </div>
                  <a href="{{ auth()->check() ? '#demo' : route('login', ['redirect' => url()->current() . '#demo?package=advance', 'tab' => 'otp']) }}"
                     data-package="advance"
                     onclick="@if(auth()->check()) if(window.setEnquiryPackage){window.setEnquiryPackage('advance');} @endif"
                     style="display:inline-flex;align-items:center;gap:8px;padding:11px 22px;border-radius:10px;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);color:#fff;font-size:13px;font-weight:700;text-decoration:none;transition:all .2s;white-space:nowrap;">
                    <i class="fa-solid fa-file-lines" style="font-size:11px;"></i> Request Proposal
                  </a>-->
                  {{-- Two direct action buttons: Buy Skillvation Lab (→ Skillvation advance cart, id 74) + Request for Proposal --}}
                  @if(($setting->skillvation_lab_purchase_status ?? 'active') == 'active')
                  <a href="{{ auth()->check() ? url('/sso/shop') . '?target=%2Fskillvation-advance-cart' : route('login', ['redirect' => url('/sso/shop') . '?target=%2Fskillvation-advance-cart', 'tab' => 'otp']) }}"
                     style="display:inline-flex;align-items:center;gap:8px;padding:11px 22px;border-radius:10px;background:#f4742b;color:#fff;font-size:13px;font-weight:700;border:none;text-decoration:none;cursor:pointer;transition:all .2s;white-space:nowrap;">
                    <i class="fa-solid fa-cart-shopping" style="font-size:11px;"></i> Buy Skillvation Lab
                  </a>
                  @endif
                  @if(($setting->skillvation_lab_proposal_status ?? 'active') == 'active')
                  <a href="{{ auth()->check() ? '#demo' : route('login', ['redirect' => url()->current() . '#demo?package=advance', 'tab' => 'otp']) }}"
                     data-package="advance"
                     onclick="@if(auth()->check()) if(window.setEnquiryPackage){window.setEnquiryPackage('advance');} @endif"
                     style="display:inline-flex;align-items:center;gap:8px;padding:11px 22px;border-radius:10px;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);color:#fff;font-size:13px;font-weight:700;text-decoration:none;transition:all .2s;white-space:nowrap;">
                    <i class="fa-solid fa-file-lines" style="font-size:11px;"></i> Request for Proposal
                  </a>
                  @endif
                </div>
            </div>

              {{-- Count Badge --}}
              <div style="text-align:center;margin-top:20px;">
                <span style="display:inline-flex;align-items:center;gap:8px;padding:6px 16px;border-radius:20px;background:rgba(11,37,69,.05);border:1px solid rgba(11,37,69,.1);color:#0b2545;font-size:11px;font-weight:700;">
                  <i class="fa-solid fa-circle-check" style="color:#22c55e;"></i>
                  <span id="sks-adv-count">…</span> categories · <span id="sks-adv-items">…</span> items in this lab
                </span>
              </div>
        </div>

        {{-- 3. PREMIUM PACKAGE (Skillvation Lab Premium - 386) --}}
        <div id="skill-sectors-section-premium" style="margin-top:48px;padding-top:48px;border-top:1px solid #e2e8f0;">
          <div class="max-w-7xl mx-auto">
            {{-- Quick Jump Navigation Pills --}}
            <!--<div style="display:flex;justify-content:center;gap:12px;margin:0 auto 24px;flex-wrap:wrap;">
              <a href="#skill-sectors-section" style="display:inline-flex;align-items:center;gap:7px;padding:9px 20px;border-radius:24px;background:#eff6ff;color:#1e40af;font-size:13px;font-weight:700;border:1px solid #bfdbfe;text-decoration:none;transition:all .2s;">
                <i class="fa-solid fa-cube text-blue-600"></i> Skillvation Lab Basic
              </a>
              <a href="#skill-sectors-section-advance" style="display:inline-flex;align-items:center;gap:7px;padding:9px 20px;border-radius:24px;background:#f0fdf4;color:#047857;font-size:13px;font-weight:700;border:1px solid #a7f3d0;text-decoration:none;transition:all .2s;">
                <i class="fa-solid fa-layer-group text-emerald-600"></i> Skillvation Lab Advance
              </a>
              <a href="#skill-sectors-section-premium" style="display:inline-flex;align-items:center;gap:7px;padding:9px 20px;border-radius:24px;background:#f5f3ff;color:#6d28d9;font-size:13px;font-weight:700;border:1px solid #ddd6fe;text-decoration:none;transition:all .2s;">
                <i class="fa-solid fa-crown text-purple-600"></i> Skillvation Lab Premium
              </a>
              <a href="javascript:void(0);" role="button" class="btn-trigger-dml" data-source="labs/stem" data-reference="skillvation-lab-premium" style="display:inline-flex;align-items:center;gap:7px;padding:9px 20px;border-radius:24px;background:#fff7ed;color:#c2410c;font-size:13px;font-weight:700;border:1px solid #fed7aa;text-decoration:none;transition:all .2s;cursor:pointer;">
                <i class="fa-solid fa-pen-ruler text-orange-500"></i> Design My Lab
              </a>
            </div> -->
            <div class="text-center max-w-2xl mx-auto mb-12">
              <!-- <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-purple-600/10 text-purple-700 text-xs font-bold uppercase tracking-wider mb-3">
                Premium Package
              </div> -->
              <h2 id="sks-prem-heading" class="text-2xl sm:text-3xl font-extrabold text-brand-navy leading-tight"></h2>
              <!-- <p class="mt-3 text-slate-500 text-sm sm:text-base">
                Browse the comprehensive equipment, activity items, and advanced innovation modules included in the Skillvation Lab Premium Package.
              </p> -->
            </div>

            {{-- Loading Indicator --}}
            <div id="sks-prem-loading" class="text-center py-16">
              <div class="inline-flex items-center gap-3 text-brand-navy font-medium text-sm">
                <i class="fa-solid fa-circle-notch fa-spin text-xl text-brand-orange"></i>
                <span>Loading premium kit inventory details…</span>
              </div>
            </div>

            {{-- Error State --}}
            <div id="sks-prem-error" class="hidden max-w-md mx-auto bg-red-50 border border-red-200 text-red-700 rounded-2xl p-6 text-center">
              <i class="fa-solid fa-triangle-exclamation text-2xl mb-2 text-red-400"></i>
              <p class="text-sm font-medium">Unable to load premium kit details at this moment. Please refresh the page.</p>
            </div>

            {{-- Dynamic Cards Container --}}
            <div id="sks-prem-content" class="hidden">
              <div style="position:relative;">
                <div style="overflow:visible;border-radius:12px;" id="sks-prem-carousel-viewport">
                  <div id="sks-prem-boxes"
                       style="display:flex;gap:16px;transition:none;align-items:flex-start;"></div>
                </div>
              </div>

              {{-- CTA Bar inside Kit Box --}}
              <div style="margin-top:40px;border-radius:16px;background:linear-gradient(135deg,#0b2545 0%,#581c87 100%);padding:28px 32px;display:flex;flex-wrap:wrap;align-items:center;gap:20px;box-shadow:0 8px 30px rgba(11,37,69,.25);">
                <div style="flex:1;min-width:220px;">
                  <!-- <h4 style="font-size:17px;font-weight:800;color:#fff;margin:0 0 6px;">Flagship Premium Innovation Hub</h4>
                  <p style="font-size:13px;color:#bfdbfe;margin:0;line-height:1.6;">Full turnkey setup with specialized high-tech equipment and future-ready robotics.</p> -->
                </div>
                <div style="display:flex;flex-wrap:wrap;gap:10px;">
                  <!-- <div style="position:relative;" class="sks-customise-wrap">
                    <button type="button" class="sks-customise-toggle-btn"
                       style="display:inline-flex;align-items:center;gap:8px;padding:11px 22px;border-radius:10px;background:#f4742b;color:#fff;font-size:13px;font-weight:700;border:none;cursor:pointer;transition:all .2s;white-space:nowrap;">
                      <i class="fa-solid fa-sliders" style="font-size:11px;"></i> Customise Premium Lab
                      <i class="fa-solid fa-chevron-down" style="font-size:10px;margin-left:2px;"></i>
                    </button>
                    <div class="sks-customise-menu"
                         style="display:none;position:absolute;right:0;bottom:calc(100% + 8px);min-width:230px;background:#fff;border-radius:12px;box-shadow:0 12px 32px rgba(0,0,0,.18);overflow:hidden;z-index:50;">
                      <a href="{{ auth()->check() ? url('/sso/shop') . '?target=%2Fskillvation-premium-cart' : route('login', ['redirect' => url('/sso/shop') . '?target=%2Fskillvation-premium-cart', 'tab' => 'otp']) }}"
                         style="display:flex;align-items:center;gap:10px;padding:13px 16px;color:#0b2545;font-size:13px;font-weight:600;text-decoration:none;border-bottom:1px solid #eef1f6;transition:background .15s;"
                         onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#fff'">
                        <i class="fa-solid fa-cart-shopping" style="color:#f4742b;width:16px;"></i>
                        <span>Buy Skillvation Lab Premium</span>
                      </a>
                      <a href="javascript:void(0);" role="button" class="btn-trigger-dml" data-source="labs/stem" data-reference="skillvation-lab-premium"
                         style="display:flex;align-items:center;gap:10px;padding:13px 16px;color:#0b2545;font-size:13px;font-weight:600;text-decoration:none;transition:background .15s;cursor:pointer;"
                         onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#fff'">
                        <i class="fa-solid fa-pen-ruler" style="color:#2563eb;width:16px;"></i>
                        <span>Design My Lab</span>
                      </a>
                    </div>
                  </div>
                  <a href="{{ auth()->check() ? '#demo' : route('login', ['redirect' => url()->current() . '#demo?package=premium', 'tab' => 'otp']) }}"
                     data-package="premium"
                     onclick="@if(auth()->check()) if(window.setEnquiryPackage){window.setEnquiryPackage('premium');} @endif"
                     style="display:inline-flex;align-items:center;gap:8px;padding:11px 22px;border-radius:10px;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);color:#fff;font-size:13px;font-weight:700;text-decoration:none;transition:all .2s;white-space:nowrap;">
                    <i class="fa-solid fa-file-lines" style="font-size:11px;"></i> Request Proposal
                  </a> -->
                  {{-- Two direct action buttons: Buy Skillvation Lab (→ Skillvation premium cart, id 74) + Request for Proposal --}}
                  @if(($setting->skillvation_lab_purchase_status ?? 'active') == 'active')
                  <a href="{{ auth()->check() ? url('/sso/shop') . '?target=%2Fskillvation-premium-cart' : route('login', ['redirect' => url('/sso/shop') . '?target=%2Fskillvation-premium-cart', 'tab' => 'otp']) }}"
                     style="display:inline-flex;align-items:center;gap:8px;padding:11px 22px;border-radius:10px;background:#f4742b;color:#fff;font-size:13px;font-weight:700;border:none;text-decoration:none;cursor:pointer;transition:all .2s;white-space:nowrap;">
                    <i class="fa-solid fa-cart-shopping" style="font-size:11px;"></i> Buy Skillvation Lab
                  </a>
                  @endif
                  @if(($setting->skillvation_lab_proposal_status ?? 'active') == 'active')
                  <a href="{{ auth()->check() ? '#demo' : route('login', ['redirect' => url()->current() . '#demo?package=premium', 'tab' => 'otp']) }}"
                     data-package="premium"
                     onclick="@if(auth()->check()) if(window.setEnquiryPackage){window.setEnquiryPackage('premium');} @endif"
                     style="display:inline-flex;align-items:center;gap:8px;padding:11px 22px;border-radius:10px;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);color:#fff;font-size:13px;font-weight:700;text-decoration:none;transition:all .2s;white-space:nowrap;">
                    <i class="fa-solid fa-file-lines" style="font-size:11px;"></i> Request for Proposal
                  </a>
                  @endif
                </div>
            </div>

              {{-- Count Badge --}}
              <div style="text-align:center;margin-top:20px;">
                <span style="display:inline-flex;align-items:center;gap:8px;padding:6px 16px;border-radius:20px;background:rgba(11,37,69,.05);border:1px solid rgba(11,37,69,.1);color:#0b2545;font-size:11px;font-weight:700;">
                  <i class="fa-solid fa-circle-check" style="color:#22c55e;"></i>
                  <span id="sks-prem-count">…</span> categories · <span id="sks-prem-items">…</span> items in this lab
                </span>
              </div>

            </div>

        {{-- Design My Lab modal --}}
        <div id="dml-modal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(11,37,69,.55);align-items:center;justify-content:center;padding:16px;">
          <div id="dml-box" style="background:#fff;border-radius:16px;max-width:760px;width:100%;max-height:88vh;overflow:auto;box-shadow:0 24px 60px rgba(0,0,0,.3);display:flex;flex-direction:column;">
            <div style="display:flex;align-items:center;justify-content:space-between;padding:18px 22px;border-bottom:1px solid #eef1f6;position:sticky;top:0;background:#fff;">
              <strong style="font-size:16px;color:#0b2545;"><i class="fa-solid fa-pen-ruler" style="color:#2563eb;"></i>&nbsp; Design My Lab</strong>
              <button type="button" id="dml-close" style="background:none;border:none;font-size:20px;color:#64748b;cursor:pointer;line-height:1;">&times;</button>
            </div>
            <div id="dml-ready" style="display:none;align-items:center;justify-content:space-between;gap:12px;padding:10px 22px;background:#ecfdf5;border-bottom:1px solid #a7f3d0;font-size:13px;color:#065f46;font-weight:600;">
              <span><i class="fa-solid fa-circle-check" style="color:#22c55e;"></i>&nbsp; Your lab is confirmed. Taking you to your cart…</span>
              <a id="dml-go-cart" href="#" style="padding:7px 14px;border-radius:8px;background:#065f46;color:#fff;font-size:12px;font-weight:700;text-decoration:none;">Go to cart now</a>
            </div>
            <div id="dml-frame-wrap" style="display:none;flex:1;min-height:0;">
              <iframe id="dml-frame" title="Design My Lab" style="width:100%;height:100%;border:0;display:block;" allow="microphone"></iframe>
            </div>
            <div id="dml-body" style="padding:22px;">
              {{-- content injected by JS --}}
            </div>
          </div>
        </div>
      </div>

      @if(($setting->lab_customization_status ?? 'active') == 'active')
      {{-- VIEW 2: Custom Package Advisor & Recommender --}}
      <div id="customPackagesView" class="vl-custom-pkg-builder">
        {{-- Step 1: Campus Profile & Investment Baseline (Educator-First) --}}
        <div class="vl-edu-campus-bar">
          <div class="vl-edu-bar-header">
            <div>
              <div class="vl-eyebrow purple" style="margin-bottom:4px;">
                <span>★</span> Step 1: School Profile &amp; Investment Baseline
              </div>
              <h3 style="font-size:1.35rem;font-weight:800;color:#1e1b4b;margin:0 0 4px;">Configure for Your Campus Footprint</h3>
              <p style="font-size:0.9rem;color:#64748b;margin:0;">Select your starting tier or fine-tune budget and student batch size. Workstations, weekly rotation, and CBSE compliance calculate automatically.</p>
            </div>
            <div class="vl-edu-kpi-pill">
              <span style="font-size:0.75rem;color:#64748b;font-weight:700;text-transform:uppercase;">Estimated Investment</span>
              <span id="eduPerStudentTop" style="font-size:1.25rem;font-weight:900;color:#4338ca;">₹571 <span style="font-size:0.8rem;font-weight:600;color:#64748b;">/ student / yr</span></span>
            </div>
          </div>

          <div class="vl-edu-params-grid">
            {{-- Parameter 1: Base Tier & Budget --}}
            <div class="vl-edu-param-col">
              <label class="vl-edu-param-label">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#6366f1" stroke-width="2.5"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                <span>Target Lab Budget:</span>
                <span id="budgetValueDisplay" style="color:#4338ca;font-weight:800;margin-left:auto;">₹6.00 Lakh</span>
              </label>
              
              <div class="vl-edu-tier-btns">
                <button type="button" class="vl-edu-tier-btn" data-cat="essential" onclick="selectBudgetCategory('essential')">
                  <strong>Basic</strong> · ₹3L
                </button>
                <button type="button" class="vl-edu-tier-btn active" data-cat="growth" onclick="selectBudgetCategory('growth')">
                  <strong>Advance</strong> · ₹6L <span class="vl-mini-star">★ Rec</span>
                </button>
                <button type="button" class="vl-edu-tier-btn" data-cat="premium" onclick="selectBudgetCategory('premium')">
                  <strong>Premium</strong> · ₹10L
                </button>
              </div>

              <div class="vl-cp-slider-wrap" style="margin-top:8px;">
                <input type="range" min="2.5" max="15" step="0.25" value="6.0" class="vl-cp-slider" id="budgetSlider" oninput="onBudgetSliderChange(this.value)">
                <div class="vl-cp-slider-ticks">
                  <span>₹2.5L</span>
                  <span>₹6.0L (Recommended)</span>
                  <span>₹10.0L</span>
                  <span>₹15L+</span>
                </div>
              </div>
            </div>

            {{-- Parameter 2: Student Cohort --}}
            <div class="vl-edu-param-col">
              <label class="vl-edu-param-label">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ec4899" stroke-width="2.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                <span>Student Cohort (Grades 6–12):</span>
                <span id="studentCountBadge" style="color:#db2777;font-weight:800;margin-left:auto;">350 Students</span>
              </label>

              <div class="vl-edu-tier-btns">
                <button type="button" class="vl-edu-chip" onclick="setStudentCount(150)">150</button>
                <button type="button" class="vl-edu-chip active" onclick="setStudentCount(350)">350</button>
                <button type="button" class="vl-edu-chip" onclick="setStudentCount(650)">650</button>
                <button type="button" class="vl-edu-chip" onclick="setStudentCount(1000)">1000+</button>
              </div>

              <div class="vl-cp-slider-wrap" style="margin-top:8px;">
                <input type="range" min="50" max="1500" step="25" value="350" class="vl-cp-slider" id="studentSlider" oninput="onStudentSliderChange(this.value)">
                <div class="vl-cp-slider-ticks">
                  <span>50</span>
                  <span>500</span>
                  <span>1,000</span>
                  <span>1,500+</span>
                </div>
              </div>
            </div>

            {{-- Parameter 3: Academic Capacity & Timetable Schedule --}}
            <div class="vl-edu-param-col">
              <label class="vl-edu-param-label">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2.5"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                <span>Lab Seating &amp; Rotation:</span>
              </label>

              <div class="vl-edu-stat-duo">
                <div class="vl-edu-stat-item">
                  <div class="vl-edu-stat-num" id="eduWorkstationsTop">12 Dual Units</div>
                  <div class="vl-edu-stat-sub">Seats 24 Students / Shift</div>
                </div>
                <div class="vl-edu-stat-item">
                  <div class="vl-edu-stat-num" id="eduShiftsTop">14 Weekly Shifts</div>
                  <div class="vl-edu-stat-sub">100% Practical Kit Access</div>
                </div>
              </div>

              <div class="vl-edu-grade-row" id="gradePills">
                <span style="font-size:0.75rem;font-weight:700;color:#64748b;">Grades:</span>
                <button type="button" class="vl-edu-mini-pill active" data-grade="6-8" onclick="toggleGradePill(this)">VI–VIII</button>
                <button type="button" class="vl-edu-mini-pill active" data-grade="9-10" onclick="toggleGradePill(this)">IX–X</button>
                <button type="button" class="vl-edu-mini-pill active" data-grade="11-12" onclick="toggleGradePill(this)">XI–XII</button>
              </div>
            </div>
          </div>
        </div>

        {{-- Step 2: Educational Component Selection & AI Intelligence Studio --}}
        <div class="vl-ps-section" id="productSelectionSection">
          <div class="vl-ps-header">
            <div class="vl-ps-title-wrap">
              <div class="vl-eyebrow purple" style="margin-bottom:4px;">
                <span>★</span> Step 2: Curriculum Modules &amp; Component Selector
              </div>
              <h3>Select Lab Components Across Any Package with <span class="vl-grad-violet">AI Intelligence</span></h3>
              <p>Explore and customize equipment across Basic, Advance, and Premium packages. The intelligent engine validates CBSE Circular Skill-75/2024 compliance and balances your campus budget in real time.</p>
            </div>
            <!-- <div class="vl-ps-header-actions">
              <button type="button" class="vl-ps-cat-suggest-btn" id="psCatSuggestBtn" onclick="autoSuggestForActiveCategory()">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path></svg>
                <span id="psCatSuggestBtnLabel">Suggest for Current Category</span>
              </button>
              <button type="button" class="vl-ps-auto-suggest-btn" onclick="autoSuggestProductsForBudget()">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
                <span>Auto-Suggest Best Mix for Budget</span>
              </button>
            </div> -->
          </div>

          {{-- Intelligence Meter Strip --}}
          <div class="vl-ps-intel-box">
            <div class="vl-ps-intel-row">
              <div class="vl-ps-intel-stat">
                <span class="vl-ps-intel-label">Target Budget:</span>
                <span class="vl-ps-intel-val" id="psTargetBudget">₹6.00 L</span>
              </div>
              <div class="vl-ps-intel-stat">
                <span class="vl-ps-intel-label">Selected Products Total:</span>
                <span class="vl-ps-intel-val" style="color:#6d28d9;" id="psSelectedTotal">₹0</span>
              </div>
              <div class="vl-ps-intel-stat">
                <span class="vl-ps-intel-label">Budget Balance:</span>
                <span class="vl-ps-intel-val" style="color:#059669;" id="psRemainingBudget">+₹6.00 L</span>
              </div>
              <div class="vl-ps-intel-stat">
                <span class="vl-ps-intel-label">Products Selected:</span>
                <span class="vl-ps-intel-val" style="color:#db2777;" id="psSelectedCount">0 Items</span>
              </div>
            </div>

            {{-- Progress bar --}}
            <div class="vl-ps-progress-track">
              <div class="vl-ps-progress-fill" id="psProgressFill" style="width: 0%;"></div>
            </div>

            <div class="vl-ps-intel-feedback">
              <div class="vl-ps-feedback-msg safe" id="psFeedbackMsg">
                <span>💡</span>
                <span id="psFeedbackText">Click "Auto-Suggest Best Mix" or check individual products below to build your custom package.</span>
              </div>

            </div>
          </div>

          {{-- Filter by Category — pills generated dynamically from the live product categories --}}
          <div id="psCatFilterBar" style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin-bottom:20px;padding-bottom:16px;border-bottom:1.5px solid #f1f5f9;">
            <span style="font-size:0.8rem;font-weight:800;color:#64748b;text-transform:uppercase;letter-spacing:0.04em;margin-right:4px;">Filter by:</span>
            <button type="button" class="vl-ps-pill active" data-cat-filter="all" onclick="setCategoryFilter('all', this)">All Components</button>
          </div>

          {{-- Hidden inputs to keep JS working (package filter defaults to all) --}}
          <input type="hidden" id="psSearchInput" value="">
          <span id="badgePkgAll" style="display:none;">0</span>
          <span id="badgePkgBasic" style="display:none;">0</span>
          <span id="badgePkgAdvance" style="display:none;">0</span>
          <span id="badgePkgPremium" style="display:none;">0</span>

          {{-- Product Cards Grid --}}
          <div class="vl-ps-grid" id="psProductsGrid">
            {{-- Dynamically populated by JS --}}
          </div>

          {{-- Summary & CTA Bottom Bar --}}
          <div class="vl-ps-summary-bar">
            <div class="vl-ps-sum-metrics">
              <div>
                <div class="vl-ps-sum-val" id="psBarTotal">₹0</div>
                <div class="vl-ps-sum-label">Custom Selection Total</div>
              </div>
              <div>
                <div class="vl-ps-sum-val" style="color:#a7f3d0;" id="psBarPerStudent">₹0 / student</div>
                <div class="vl-ps-sum-label">Cost per Student (<span id="psBarStudentCount">350</span> Students)</div>
              </div>
              <div>
                <div class="vl-ps-sum-val" style="color:#e0e7ff;" id="psBarItemCount">0 Items</div>
                <div class="vl-ps-sum-label">Selected Components</div>
              </div>
            </div>

            <div class="vl-ps-sum-actions">
              <button type="button" class="vl-ps-reset-btn" onclick="clearSelectedProducts()">
                Reset Selection
              </button>
              @if(($setting->skillvation_lab_proposal_status ?? 'active') == 'active')
              <button type="button" class="vl-ps-order-btn" onclick="openCustomProposalModal()">
                Request Proposal for Selected Items
                <svg width="18" height="18" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
              </button>
              @endif
            </div>
          </div>

        </div>
      </div>
      @endif

      <p style="margin-top:30px; font-size:0.92rem; color:var(--vl-muted); text-align:center; font-weight:500;">
        All package prices and suggestions are indicative turnkey estimates. Exact formal quote is finalized after free architectural &amp; electrical spatial assessment. &nbsp;·&nbsp;
        <a href="{{ auth()->check() ? '#demo' : route('login', ['redirect' => url()->current() . '#demo', 'tab' => 'otp']) }}" style="color:#db2777; font-weight:800; text-decoration:underline;">Contact our advisors</a> for trust &amp; multi-branch group concessions.
      </p>
    </div>
  </section>

<!-- =====================================================================
     WHY SKILLVATION LAB
     ===================================================================== -->
<section class="py-16 lg:py-24 bg-slate-50 border-y border-slate-100">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <div class="text-center max-w-3xl mx-auto mb-14 space-y-3">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-brand-navy/10 text-brand-navy text-xs font-bold uppercase tracking-wider">
        Why Skillvation Lab
      </div>
      <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-navy">Learning Beyond the Classroom</h2>
      <p class="text-base text-slate-600 max-w-2xl mx-auto">A well-designed skill lab gives students the opportunity to learn by doing. Instead of only reading about a concept, students can:</p>
      <div class="flex flex-wrap justify-content-center gap-2 pt-1">
        @foreach(['Explore','Experiment','Create','Solve','Present','Reflect'] as $step)
        <span class="inline-flex items-center gap-1.5 bg-white border border-brand-orange/30 text-brand-navy font-bold text-xs px-3 py-1.5 rounded-full shadow-sm">
          <span class="w-1.5 h-1.5 rounded-full bg-brand-orange inline-block"></span>{{ $step }}
        </span>
        @endforeach
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
      <div class="rounded-2xl overflow-hidden shadow-xl border border-slate-200 aspect-[4/3]">
        <img src="{{ asset('frontend/img/skillbox/teacher_upskilling.jpg') }}"
             alt="Teacher and students in Skillvation Lab"
             class="w-full h-full object-cover" />
      </div>
      <div class="space-y-4">
        <p class="text-sm text-slate-600 leading-relaxed">Schools following ICSE or State Board curricula can use Skillvation Lab as an academic enhancement initiative to strengthen practical, experiential and future-ready learning.</p>
        @php
        $whyPoints = [
          ['fa-microchip',       'text-emerald-600', 'Introduce hands-on STEM and technology learning'],
          ['fa-link',            'text-blue-600',    'Strengthen practical application of concepts'],
          ['fa-lightbulb',       'text-orange-600',  'Build innovation and maker culture'],
          ['fa-satellite-dish',  'text-purple-600',  'Provide exposure to emerging technologies'],
          ['fa-comments',        'text-rose-600',    'Develop communication and life skills'],
          ['fa-folder-open',     'text-teal-600',    'Offer project-based learning experiences'],
          ['fa-layer-group',     'text-indigo-600',  'Create differentiated learning opportunities'],
          ['fa-graduation-cap',  'text-yellow-600',  'Strengthen the school\'s overall learning environment'],
        ];
        @endphp
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          @foreach($whyPoints as [$icon, $color, $text])
          <div class="flex items-start gap-3 bg-white rounded-xl p-3 border border-slate-200 shadow-sm">
            <i class="fa-solid {{ $icon }} {{ $color }} mt-0.5 text-sm flex-shrink-0"></i>
            <span class="text-xs font-semibold text-slate-700">{{ $text }}</span>
          </div>
          @endforeach
        </div>
      </div>
    </div>

  </div>
</section>

<!-- =====================================================================
     MORE THAN A LAB — 6 COMPONENTS
     ===================================================================== -->
<section class="py-16 lg:py-24 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <div class="text-center max-w-3xl mx-auto mb-14 space-y-3">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold uppercase tracking-wider">
        A Complete Solution
      </div>
      <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-navy">More Than a Lab. A Learning Ecosystem.</h2>
      <p class="text-base text-slate-600">Skillvation Lab is designed as a complete solution rather than simply supplying equipment.</p>
    </div>

    @php
    $components = [
      ['1','fa-building',          'bg-emerald-100','text-emerald-600', 'Lab Infrastructure',
       'Space planning, furniture, workstations, storage and essential lab infrastructure designed around student activities.'],
      ['2','fa-box-open',          'bg-blue-100',   'text-blue-600',    'Equipment & Materials',
       'Age-appropriate tools, equipment, components, activity materials and consumables based on the selected lab configuration.'],
      ['3','fa-book-open',         'bg-purple-100', 'text-purple-600',  'Curriculum & Activities',
       'Structured activities and projects that enable students to use the lab meaningfully rather than simply observe demonstrations.'],
      ['4','fa-chalkboard-user',   'bg-orange-100', 'text-orange-600',  'Teacher Enablement',
       'Teacher orientation, training and implementation support to help educators confidently conduct practical learning sessions.'],
      ['5','fa-screwdriver-wrench','bg-rose-100',   'text-rose-600',    'Student Projects',
       'Hands-on projects that encourage students to design, build, test, modify and present their work.'],
      ['6','fa-headset',           'bg-teal-100',   'text-teal-600',    'Ongoing Support',
       'Implementation guidance and support to help the school keep the lab active, relevant and effectively utilised.'],
    ];
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      @foreach($components as [$num, $icon, $iconBg, $iconColor, $title, $desc])
      <div class="bg-[#e4faed] rounded-2xl p-6 border border-emerald-100 space-y-3 hover:shadow-md transition-shadow">
        <div class="flex items-center gap-3">
          <div class="w-8 h-8 rounded-lg bg-brand-navy text-white flex items-center justify-center text-xs font-black flex-shrink-0">{{ $num }}</div>
          <div class="w-10 h-10 rounded-xl {{ $iconBg }} {{ $iconColor }} flex items-center justify-center text-lg">
            <i class="fa-solid {{ $icon }}"></i>
          </div>
        </div>
        <h3 class="text-base font-bold text-brand-navy">{{ $title }}</h3>
        <p class="text-sm text-slate-600 leading-relaxed">{{ $desc }}</p>
      </div>
      @endforeach
    </div>

  </div>
</section>

<!-- =====================================================================
     BENEFITS — dark navy band
     ===================================================================== -->
<section class="py-16 lg:py-24 bg-brand-navy">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <div class="text-center max-w-3xl mx-auto mb-14 space-y-3">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 text-white text-xs font-bold uppercase tracking-wider">
        Benefits to the School
      </div>
      <h2 class="text-3xl sm:text-4xl font-extrabold text-white">What Your School Gains</h2>
    </div>

    @php
    $benefits = [
      ['fa-magnifying-glass', 'Strengthens Experiential Learning',
       'Provides students with opportunities to apply classroom concepts through practical activities and projects.'],
      ['fa-rocket',           'Builds a Future-Ready Learning Environment',
       'Introduces students to technology, innovation, problem-solving and emerging skill areas.'],
      ['fa-star',             'Enhances Student Engagement',
       'Hands-on learning encourages students to participate, explore and take ownership of their learning.'],
      ['fa-medal',            'Supports School Differentiation',
       'A dedicated skill-learning environment can become an important part of the school\'s academic and infrastructure offering.'],
      ['fa-eye',              'Creates Visible Learning Experiences',
       'Student projects, prototypes, exhibitions and demonstrations provide tangible evidence of learning.'],
      ['fa-people-group',     'Supports Parent & Community Engagement',
       'A well-utilised skill lab becomes a space for exhibitions, showcases, workshops, competitions and parent activities.'],
      ['fa-puzzle-piece',     'Develops Skills Beyond Academics',
       'Students build confidence, collaboration, creativity, communication and practical problem-solving abilities.'],
    ];
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
      @foreach($benefits as [$icon, $title, $desc])
      <div class="bg-white/10 border border-white/10 rounded-2xl p-5 space-y-3 hover:bg-white/15 transition-colors">
        <div class="w-11 h-11 rounded-xl bg-white/20 text-white flex items-center justify-center text-lg">
          <i class="fa-solid {{ $icon }}"></i>
        </div>
        <h3 class="text-sm font-bold text-white">{{ $title }}</h3>
        <p class="text-xs text-emerald-100 leading-relaxed">{{ $desc }}</p>
      </div>
      @endforeach
    </div>

  </div>
</section>

<!-- =====================================================================
     A LAB THAT GROWS WITH YOUR SCHOOL
     ===================================================================== -->
<section class="py-16 lg:py-24 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <div class="text-center max-w-3xl mx-auto mb-14 space-y-3">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold uppercase tracking-wider">
        Flexible by Design
      </div>
      <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-navy">A Lab That Grows With Your School</h2>
      <p class="text-base text-slate-600">Every school has different requirements. That is why Skillvation Lab can be planned based on:</p>
    </div>

    @php
    $configs = [
      ['fa-school',         'bg-emerald-50','border-emerald-200','text-emerald-700','School Board',
       'ICSE | State Board',
       'Aligned to your board\'s curriculum and inspection requirements.'],
      ['fa-graduation-cap', 'bg-blue-50',   'border-blue-200',   'text-blue-700',  'Grades',
       'Primary | Middle School | Secondary',
       'Lab design and content calibrated to the right age group.'],
      ['fa-users',          'bg-purple-50', 'border-purple-200', 'text-purple-700','Student Strength',
       'Lab Capacity Designed Around Your School',
       'Lab size, workstations, and kit quantities matched to your student population.'],
      ['fa-ruler-combined', 'bg-orange-50', 'border-orange-200', 'text-orange-700','Available Space',
       'Planned Around Your Infrastructure',
       'Lab layout designed to fit your existing space with minimal civil work.'],
      ['fa-bullseye',       'bg-rose-50',   'border-rose-200',   'text-rose-700',  'School Vision',
       'Compliance | Enhancement | STEM | Innovation',
       'Configuration aligned to your academic and development objectives.'],
      ['fa-tags',           'bg-teal-50',   'border-teal-200',   'text-teal-700',  'Budget',
       'Multiple Configurations Available',
       'Modular options to suit different investment levels and timelines.'],
    ];
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
      @foreach($configs as [$icon, $bg, $border, $textColor, $title, $subtitle, $desc])
      <div class="rounded-2xl p-6 {{ $bg }} border {{ $border }} space-y-3 hover:shadow-md transition-shadow">
        <div class="w-11 h-11 rounded-xl bg-white {{ $textColor }} flex items-center justify-center text-lg shadow-sm">
          <i class="fa-solid {{ $icon }}"></i>
        </div>
        <div>
          <h3 class="text-sm font-black text-brand-navy">{{ $title }}</h3>
          <p class="text-xs font-bold {{ $textColor }} mt-0.5">{{ $subtitle }}</p>
        </div>
        <p class="text-xs text-slate-600 leading-relaxed">{{ $desc }}</p>
      </div>
      @endforeach
    </div>

  </div>
</section>

<!-- =====================================================================
     FROM INSTALLATION TO IMPLEMENTATION — 6 STEPS
     ===================================================================== -->
<section class="py-16 lg:py-24 bg-slate-50 border-y border-slate-100">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <div class="text-center max-w-3xl mx-auto mb-14 space-y-3">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-brand-navy/10 text-brand-navy text-xs font-bold uppercase tracking-wider">
        Our Process
      </div>
      <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-navy">From Installation to Implementation</h2>
      <p class="text-base text-slate-600">Setting up a lab is only the beginning. Skillvation supports schools through the entire journey.</p>
    </div>

    @php
    $steps = [
      ['fa-comments',        '#f97316','Understand', 'We understand your board, curriculum, grades, student strength and objectives.'],
      ['fa-pencil-ruler',    '#8b5cf6','Plan',        'We design the lab according to your available space and requirements.'],
      ['fa-screwdriver-wrench','#0ea5e9','Set Up',    'Infrastructure, equipment, materials and resources are installed and organised.'],
      ['fa-chalkboard-user', '#16a34a','Enable',      'Teachers receive orientation and support to use the lab effectively.'],
      ['fa-flask',           '#e63946','Implement',   'Students engage in structured activities, projects and practical learning.'],
      ['fa-star',            '#ca8a04','Showcase',    'Student work is presented through exhibitions, demonstrations and school events.'],
    ];
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
      @foreach($steps as $i => [$icon, $color, $title, $desc])
      <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm hover:shadow-md transition-shadow flex gap-4 items-start">
        <div class="flex-shrink-0">
          <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white text-base font-black shadow"
               style="background:{{ $color }};">{{ $i + 1 }}</div>
        </div>
        <div>
          <div class="flex items-center gap-2 mb-1.5">
            <i class="fa-solid {{ $icon }} text-sm" style="color:{{ $color }};"></i>
            <h3 class="text-sm font-black text-brand-navy">{{ $title }}</h3>
          </div>
          <p class="text-xs text-slate-600 leading-relaxed">{{ $desc }}</p>
        </div>
      </div>
      @endforeach
    </div>

  </div>
</section>

<!-- =====================================================================
     ENQUIRY FORM
     ===================================================================== -->
<section class="py-16 lg:py-24 bg-[#fedecf] border-y border-brand-orange/20" id="demo">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">

      <!-- Left: CTA copy -->
      <div class="lg:col-span-5 space-y-6">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white text-brand-orange text-xs font-bold uppercase tracking-wider shadow-sm">
          Let's Build Your Skill Lab
        </div>
        <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-navy leading-tight">
          Build a School Where Students Learn by Doing.
        </h2>
        <p class="text-base text-slate-700 leading-relaxed">
          Whether your school is looking to strengthen experiential learning, introduce future-ready skills, or enhance its academic environment — Skillvation can help you plan and implement the right lab solution.
        </p>
        <ul class="space-y-3">
          @foreach([
            'Free lab consultation and space assessment',
            'Custom configuration based on board & grades',
            'Transparent pricing with multiple budget options',
            'End-to-end support from planning to implementation',
          ] as $item)
          <li class="flex items-center gap-3 text-sm text-slate-700 font-semibold">
            <span class="w-5 h-5 rounded-full bg-brand-orange/20 text-brand-orange flex items-center justify-center text-xs flex-shrink-0">✓</span>
            {{ $item }}
          </li>
          @endforeach
        </ul>
        <p class="text-sm text-slate-600 font-semibold pt-2">
          📞 98450 26782 &nbsp;·&nbsp; ✉️ infomyskoolonline@gmail.com
        </p>
      </div>

      <!-- Right: Form -->
      <div class="lg:col-span-7">
        <div class="bg-white/95 rounded-3xl p-6 sm:p-8 shadow-xl border border-white/80">
          <div class="flex items-center justify-between gap-2 flex-wrap mb-1">
            <h3 class="text-lg font-black text-brand-navy">Talk to Our Team</h3>
            <div id="planSelectedPackageBadge" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-orange-50 border border-orange-200 text-xs font-bold text-brand-orange">
              <i class="fa-solid fa-cube text-[11px]"></i>
              <span id="planSelectedPackageText">Skillvation STEM Basic Package</span>
            </div>
          </div>
          <p class="text-xs text-slate-500 mb-6">
            @auth
              Your verified school account details are attached below. Submit with 1 click.
            @else
              Sign in with your verified school account to request a formal lab proposal.
            @endauth
          </p>

          <div id="planFormContainer">
          @auth
            <div class="bg-slate-50/90 rounded-2xl border border-slate-200 p-5 mb-5 space-y-3">
              <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                  <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-base">
                    <i class="fa-solid fa-building-columns"></i>
                  </div>
                  <div>
                    <div class="text-[11px] uppercase font-extrabold tracking-wider text-emerald-700">Verified School Account</div>
                    <div class="text-sm font-bold text-brand-navy">{{ auth()->user()->school_name ?: auth()->user()->name }}</div>
                  </div>
                </div>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100/80 text-emerald-800">
                  <i class="fa-solid fa-check text-[10px]"></i> Verified
                </span>
              </div>
              
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs text-slate-600 pt-3 border-t border-slate-200">
                <div><span class="text-slate-400 font-medium">Contact:</span> <strong class="text-slate-700">{{ auth()->user()->name }}</strong></div>
                <div><span class="text-slate-400 font-medium">Email:</span> <strong class="text-slate-700">{{ auth()->user()->email }}</strong></div>
                @if(auth()->user()->phone)
                  <div><span class="text-slate-400 font-medium">Phone:</span> <strong class="text-slate-700">{{ auth()->user()->phone }}</strong></div>
                @endif
                @if(auth()->user()->city)
                  <div><span class="text-slate-400 font-medium">City:</span> <strong class="text-slate-700">{{ auth()->user()->city }}</strong></div>
                @endif
              </div>
            </div>

            <form class="space-y-4" id="planEnquiryForm"
                  data-source="skillvation-lab-stem"
                  data-title="Standard Skillvation Lab (Without Lab Infra)">
              <input type="hidden" name="source"       id="planSource">
              <input type="hidden" name="course_title" id="planTitle">
              <input type="hidden" name="quotation"    id="planQuotation">
              <input type="hidden" name="school"       value="{{ auth()->user()->school_name ?: auth()->user()->name }}">
              <input type="hidden" name="name"         value="{{ auth()->user()->name }}">
              <input type="hidden" name="email"        value="{{ auth()->user()->email }}">
              <input type="hidden" name="phone"        value="{{ auth()->user()->phone }}">
              <input type="hidden" name="designation"  value="{{ auth()->user()->job_title }}">
              <input type="hidden" name="city"         value="{{ auth()->user()->city }}">
              <input type="hidden" name="message"      value="Request Detailed Proposal">

              <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Optional Notes / Requirements</label>
                <textarea name="address" rows="3"
                          placeholder="Tell us about your available space, grade levels, or specific skill areas of interest (optional)..."
                          class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3 text-sm focus:border-brand-navy focus:outline-none focus:ring-2 focus:ring-brand-navy/20 transition-all"></textarea>
              </div>

              <button type="submit" id="planEnquiryBtn"
                      class="w-full py-4 rounded-xl bg-brand-orange hover:bg-brand-orangehover text-white text-sm font-bold shadow-lg shadow-brand-orange/20 transition-all duration-200 flex items-center justify-center gap-2">
                <i class="fa-solid fa-file-invoice"></i>
                <span>Submit Proposal Request</span>
              </button>

              <p class="text-xs text-center text-slate-500 mt-2">
                <i class="fa-solid fa-circle-check text-emerald-600"></i> Signed in as {{ auth()->user()->email }}. No form filling required.
              </p>
            </form>
          @else
            <div class="bg-gradient-to-br from-slate-50 to-orange-50/40 rounded-2xl border-2 border-orange-200/80 p-6 sm:p-8 text-center shadow-md">
              <div class="w-16 h-16 rounded-2xl bg-brand-navy text-white mx-auto flex items-center justify-center text-2xl shadow-lg mb-4">
                <i class="fa-solid fa-school-flag text-brand-orange"></i>
              </div>
              <h4 class="text-xl font-black text-brand-navy mb-2">School Sign In / Registration Required</h4>
              <p class="text-xs sm:text-sm text-slate-600 max-w-lg mx-auto mb-6">
                Official CBSE &amp; STEM Skill Lab proposals, quotation PDFs, and turnkey layout blueprints are issued exclusively to verified schools and teachers. Please verify your WhatsApp number to continue.
              </p>

              <div class="flex flex-col sm:flex-row items-center justify-center gap-3 max-w-md mx-auto mb-6">
                <a href="{{ route('login', ['redirect' => url()->current() . '#demo', 'tab' => 'otp']) }}"
                   class="w-full sm:w-auto px-6 py-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm shadow-md shadow-emerald-600/20 transition-all flex items-center justify-center gap-2">
                  <i class="fa-brands fa-whatsapp text-base"></i>
                  <span>Sign In with WhatsApp</span>
                </a>
                <a href="{{ route('register', ['scope' => 'labs', 'redirect' => url()->current() . '#demo']) }}"
                   class="w-full sm:w-auto px-6 py-3.5 rounded-xl bg-brand-navy hover:bg-brand-darknavy text-white font-bold text-xs sm:text-sm shadow-md transition-all flex items-center justify-center gap-2">
                  <i class="fa-solid fa-building-columns"></i>
                  <span>Register School Account</span>
                </a>
              </div>

              <div class="pt-5 border-t border-slate-200/80 grid grid-cols-1 sm:grid-cols-3 gap-3 text-left text-xs text-slate-600">
                <div class="flex items-center gap-2">
                  <i class="fa-solid fa-circle-check text-emerald-600"></i>
                  <span>WhatsApp OTP Verification</span>
                </div>
                <div class="flex items-center gap-2">
                  <i class="fa-solid fa-circle-check text-emerald-600"></i>
                  <span>Official PDF Quotation</span>
                </div>
                <div class="flex items-center gap-2">
                  <i class="fa-solid fa-circle-check text-emerald-600"></i>
                  <span>Direct Advisor Connect</span>
                </div>
              </div>
            </div>
          @endauth
          </div>

          <div id="planEnquirySuccess" style="display:none;" class="text-center py-6">
            <div class="w-14 h-14 mx-auto mb-3 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-2xl font-bold shadow-inner">
              <i class="fa-solid fa-check"></i>
            </div>
            <h3 class="text-xl font-black text-brand-navy mb-1">Proposal Sent!</h3>
            <p class="text-sm text-slate-600 mb-4">Your customized Skillvation Lab proposal has been prepared and dispatched.</p>

            {{-- Summary Card --}}
            <div class="my-4 p-4 rounded-2xl bg-slate-50 border border-slate-200 text-left max-w-md mx-auto space-y-2.5">
              <div class="flex items-start justify-between gap-2 border-b border-slate-200 pb-2">
                <div>
                  <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Requested Package</div>
                  <div id="planSuccessPackage" class="font-extrabold text-brand-navy text-sm">Skillvation STEM Basic Package</div>
                </div>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-emerald-100 text-emerald-800">
                  <i class="fa-solid fa-circle-check text-[10px] mr-1"></i> Generated
                </span>
              </div>
              <div class="flex items-center justify-between gap-2 text-xs text-slate-600">
                <span class="text-slate-400">Institution:</span>
                <span id="planSuccessSchool" class="font-bold text-slate-700">—</span>
              </div>
              <div class="flex items-center justify-between gap-2 text-xs pt-1.5 border-t border-slate-200">
                <span class="text-slate-500 font-semibold">Total Estimate:</span>
                <span id="planSuccessTotal" class="font-extrabold text-emerald-700 text-base">—</span>
              </div>
            </div>

            <div id="planWaBox" style="display:none;" class="flex items-center justify-center gap-3 flex-wrap mt-4">
              <a id="planPdfBtn" href="#" target="_blank" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-brand-navy hover:bg-brand-navy/90 text-white font-bold text-sm shadow-md transition-all">
                <i class="fa-solid fa-file-pdf text-lg text-rose-400"></i>
                <span>View Proposal</span>
              </a>
              @if(($setting->skillvation_lab_purchase_status ?? 'active') == 'active')
              <a id="planBuyBtn" href="#" target="_blank" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-sm shadow-md transition-all" style="display:none;">
                <i class="fa-solid fa-cart-shopping text-lg"></i>
                <span>Buy Now</span>
              </a>
              @endif
              <a id="planWaBtn" href="#" target="_blank" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-md transition-all" style="display:none;">
                <i class="fa-brands fa-whatsapp text-lg"></i>
                <span>Send to WhatsApp</span>
              </a>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

@endsection

@push('scripts')
<script>
(function () {
  var form    = document.getElementById('planEnquiryForm');
  var btn     = document.getElementById('planEnquiryBtn');
  var success = document.getElementById('planEnquirySuccess');
  var srcEl   = document.getElementById('planSource');
  var ttlEl   = document.getElementById('planTitle');
  if (!form) return;

  window._currentEnquiryPackage = 'basic';

  window.setEnquiryPackage = function (pkgKey) {
    window._currentEnquiryPackage = pkgKey || 'basic';

    var title = (window._sksBasicProduct && window._sksBasicProduct.title) ? window._sksBasicProduct.title : 'Standard Skillvation Lab (Without Lab Infra)';
    var source = 'skillvation-lab-stem';
    if (pkgKey === 'advance') {
      title = (window._sksAdvProduct && window._sksAdvProduct.title) ? window._sksAdvProduct.title : 'Standard Skillvation Lab (With Lab Infra)';
      source = 'skillvation-lab-advance';
    } else if (pkgKey === 'premium') {
      title = (window._sksPremProduct && window._sksPremProduct.title) ? window._sksPremProduct.title : 'Skillvation Lab Only STEM';
      source = 'skillvation-lab-premium';
    }

    if (srcEl) srcEl.value = source;
    if (ttlEl) ttlEl.value = title;

    if (form) {
      form.dataset.source = source;
      form.dataset.title = title;
    }

    var badgeText = document.getElementById('planSelectedPackageText');
    if (badgeText) badgeText.textContent = title;

    var demoSec = document.getElementById('demo');
    if (demoSec && window.location.hash !== '#demo') {
      demoSec.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  };

  if (srcEl) srcEl.value = form.dataset.source || 'skillvation-lab-stem';
  if (ttlEl) ttlEl.value = form.dataset.title  || 'Standard Skillvation Lab (Without Lab Infra)';

  try {
    var sp = new URLSearchParams(window.location.search);
    var hashQuery = window.location.hash.split('?')[1] || '';
    var hp = new URLSearchParams(hashQuery);
    var p = sp.get('package') || hp.get('package') || (window.location.hash.indexOf('package=advance') !== -1 ? 'advance' : (window.location.hash.indexOf('package=premium') !== -1 ? 'premium' : null));
    if (p && (p === 'advance' || p === 'premium' || p === 'basic')) {
      window.setEnquiryPackage(p);
    }
  } catch(e){}

  form.addEventListener('submit', function (e) {
    e.preventDefault();

    // ── Build quotation from loaded bundle product & components ──
    var quotEl = document.getElementById('planQuotation');
    var bundleProd = window._sksBasicProduct || null;
    var compSource = window._sksBasicComponents || window._sksComponents;
    if (window._currentEnquiryPackage === 'advance' && window._sksAdvComponents && window._sksAdvComponents.length) {
      compSource = window._sksAdvComponents;
      bundleProd = window._sksAdvProduct || bundleProd;
    } else if (window._currentEnquiryPackage === 'premium' && window._sksPremComponents && window._sksPremComponents.length) {
      compSource = window._sksPremComponents;
      bundleProd = window._sksPremProduct || bundleProd;
    }

    if (quotEl && !form.dataset.kalpana && compSource && compSource.length) {
      var pkgTitle = (bundleProd && bundleProd.title) ? bundleProd.title : (ttlEl ? ttlEl.value : 'Standard Skillvation Lab (Without Lab Infra)');
      var rows = compSource
        .filter(function(c){ return !c.is_optional && Number(c.required_quantity) > 0; })
        .map(function(c){
          var qty   = Number(c.required_quantity) || 0;
          var price = Number(c.unit_price)        || 0;
          return {
            package   : pkgTitle,
            category  : c.category_name || 'General',
            item      : c.title,
            qty       : qty,
            unit_price: price,
            total     : price * qty
          };
        });
      var itemsSum   = rows.reduce(function(s,r){ return s + r.total; }, 0);
      var rawTotal   = Math.round((bundleProd && Number(bundleProd.price) > 0) ? Number(bundleProd.price) : itemsSum);
      var discount   = Math.round((bundleProd && Number(bundleProd.discount_amount) > 0) ? Number(bundleProd.discount_amount) : 0);
      var subtotal   = Math.round((bundleProd && Number(bundleProd.price_discounted) > 0) ? Number(bundleProd.price_discounted) : Math.max(0, rawTotal - discount));
      var taxPercent = 0;
      var taxAmount  = 0;
      var grandTotal = subtotal;
      var packages   = bundleProd ? [{
        product_id     : Number(bundleProd.id) || 0,
        title          : pkgTitle,
        quantity       : 1,
        unit_price     : subtotal,
        total_price    : subtotal,
        original_price : rawTotal,
        discount_amount: discount
      }] : [];
      quotEl.value = JSON.stringify({
        items      : rows,
        packages   : packages,
        raw_total  : rawTotal,
        subtotal   : subtotal,
        discount   : discount,
        tax_percent: taxPercent,
        tax_amount : taxAmount,
        grand_total: grandTotal
      });
    }

    var orig = btn.textContent;
    btn.disabled = true; btn.textContent = 'Submitting…';
    fetch('{{ route("course.enquiry.store") }}', {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
        'Accept': 'application/json',
      },
      body: new FormData(form),
    })
    .then(function (r) { return r.json(); })
    .then(function (resp) {
      var container = document.getElementById('planFormContainer');
      if (container) container.style.display = 'none';
      form.style.display = 'none';
      success.style.display = 'block';

      // Populate Proposal Summary
      var pkgDisplay = (resp && resp.package) ? resp.package : (form.dataset.title || 'Skillvation STEM Lab');
      var schoolDisplay = (resp && resp.school) ? resp.school : (form.querySelector('[name="school"]') ? form.querySelector('[name="school"]').value : '');
      var totalDisplay = (resp && resp.total) ? resp.total : '';

      var successPkg = document.getElementById('planSuccessPackage');
      var successSchool = document.getElementById('planSuccessSchool');
      var successTotal = document.getElementById('planSuccessTotal');
      if (successPkg) successPkg.textContent = pkgDisplay;
      if (successSchool && schoolDisplay) successSchool.textContent = schoolDisplay;
      if (successTotal) {
        if (totalDisplay) {
          successTotal.textContent = totalDisplay;
        } else if (quotEl && quotEl.value) {
          try {
            var qObj = JSON.parse(quotEl.value);
            if (qObj.grand_total) {
              successTotal.textContent = '₹' + Number(qObj.grand_total).toLocaleString('en-IN', {minimumFractionDigits:2, maximumFractionDigits:2});
            }
          } catch(err){}
        }
      }

      if (resp && (resp.whatsapp_url || resp.pdf_url || resp.cart_url)) {
        var waBox = document.getElementById('planWaBox');
        var waBtn = document.getElementById('planWaBtn');
        var pdfBtn = document.getElementById('planPdfBtn');
        var buyBtn = document.getElementById('planBuyBtn');
        if (waBox) waBox.style.display = 'flex';
        if (pdfBtn && resp.pdf_url) { pdfBtn.href = resp.pdf_url; pdfBtn.style.display = 'inline-flex'; }
        if (buyBtn && resp.cart_url) { buyBtn.href = resp.cart_url; buyBtn.style.display = 'inline-flex'; }
        if (waBtn) {
          if (resp.whatsapp_url) {
            waBtn.href = resp.whatsapp_url;
            waBtn.style.display = 'inline-flex';
          } else {
            waBtn.style.display = 'none';
          }
        }
      }
    })
    .catch(function () {
      var container = document.getElementById('planFormContainer');
      if (container) container.style.display = 'none';
      form.style.display = 'none';
      success.style.display = 'block';
    })
    .finally(function () { btn.disabled = false; btn.textContent = orig; });
  });
}());
</script>
<script>
(function(){
'use strict';

var BASE = '{{ url("/club-shop") }}';

var THEMES = [
  { keys:['life science','life form','biology','agriculture','food','health'],
    hdrBg:'#059669', border:'#a7f3d0', bg:'#f0fdf4', dotColor:'#059669', hoverBg:'#dcfce7', shadow:false },
  { keys:['human service','healthcare service','finance','service','retail','tourism'],
    hdrBg:'#ea580c', border:'#fed7aa', bg:'#fff7ed', dotColor:'#ea580c', hoverBg:'#ffedd5', shadow:false },
  { keys:['machine','material','technology','tech','stem','electr','robot','coding','craft'],
    hdrBg:'#28246f', border:'#bfdbfe', bg:'#eff6ff', dotColor:'#28246f', hoverBg:'#dbeafe', shadow:false },
  { keys:['infra','construct','civil','storage','furniture'],
    hdrBg:'#d97706', border:'#fde68a', bg:'#fffbeb', dotColor:'#d97706', hoverBg:'#fef3c7', shadow:false },
];
var DEFAULT_THEME = { hdrBg:'#28246f', border:'#bfdbfe', bg:'#eff6ff', dotColor:'#28246f', hoverBg:'#dbeafe', shadow:false };

// Position-based palette: 1st box blue, 2nd green, 3rd orange (then repeats)
var POSITION_THEMES = [
  { hdrBg:'#28246f', border:'#bfdbfe', bg:'#eff6ff', dotColor:'#28246f', hoverBg:'#dbeafe', shadow:false }, // blue
  { hdrBg:'#059669', border:'#a7f3d0', bg:'#f0fdf4', dotColor:'#059669', hoverBg:'#dcfce7', shadow:false }, // green
  { hdrBg:'#f4742b', border:'#fed7aa', bg:'#fff7ed', dotColor:'#f4742b', hoverBg:'#ffedd5', shadow:false }, // orange
];

function getThemeByIndex(idx){
  return POSITION_THEMES[idx % POSITION_THEMES.length];
}
function getTheme(parentName){
  var n = (parentName||'').toLowerCase();
  for(var i=0;i<THEMES.length;i++)
    if(THEMES[i].keys.some(function(k){ return n.includes(k); })) return THEMES[i];
  return DEFAULT_THEME;
}

var ICONS=[
  [['food','kitchen','cup','spoon','bowl','whisk','spatula','rolling','measur','cook','bak'],'fa-utensils'],
  [['agri','farm','crop','soil'],'fa-leaf'],
  [['horti','plant','nursery'],'fa-tree'],
  [['animal','livestock','dairy'],'fa-cow'],
  [['sustain','eco','recycle'],'fa-recycle'],
  [['health','medical','first-aid','first aid','clinic','aid kit'],'fa-heart-pulse'],
  [['beauty','wellness','spa'],'fa-spa'],
  [['retail','shop','store'],'fa-shop'],
  [['bank','financ','bfsi'],'fa-landmark'],
  [['robot','ai','automat'],'fa-robot'],
  [['electron','ece','circuit'],'fa-bolt'],
  [['cod','program','it ','ites','software','data'],'fa-desktop'],
  [['carpent','wood'],'fa-hammer'],
  [['design','innovat'],'fa-pen-ruler'],
  [['apparel','fashion','stitch'],'fa-shirt'],
  [['photo','media','film','video','avgc'],'fa-camera'],
  [['avion','drone','aeronaut'],'fa-plane'],
  [['ar &','vr','3d print','virtual','augment'],'fa-vr-cardboard'],
  [['potter','craft','clay'],'fa-paint-brush'],
  [['infra','build','construct'],'fa-building'],
  [['tour','hospitality'],'fa-map-location-dot'],
  [['activity'],'fa-star'],
];
function getIcon(n){
  n=(n||'').toLowerCase();
  for(var i=0;i<ICONS.length;i++)
    if(ICONS[i][0].some(function(k){ return n.includes(k); })) return ICONS[i][1];
  return 'fa-cube';
}

function esc(s){ return String(s??'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }
function rupee(n){ return '₹\u202F'+Number(n).toLocaleString('en-IN',{minimumFractionDigits:0,maximumFractionDigits:2}); }

function openRow(row){
  var body = row.querySelector('.sks-body');
  var chev = row.querySelector('.sks-chev');
  if(!body) return;
  var wrap = row.closest('[data-sks-rows]');
  if(wrap) wrap.querySelectorAll('.sks-row[data-open="1"]').forEach(function(r){
    if(r===row) return;
    r.dataset.open='0';
    var b=r.querySelector('.sks-body'), c=r.querySelector('.sks-chev');
    if(b) b.style.maxHeight='0';
    if(c) c.style.transform='rotate(0deg)';
  });
  body.style.maxHeight = (body.scrollHeight + 300) + 'px';
  if(chev) chev.style.transform='rotate(180deg)';
  row.dataset.open='1';
}
function closeRow(row){
  var body=row.querySelector('.sks-body'), chev=row.querySelector('.sks-chev');
  if(body) body.style.maxHeight='0';
  if(chev) chev.style.transform='rotate(0deg)';
  row.dataset.open='0';
}

function cleanTitle(title, catName, parentName){
  if(!title) return '';
  var t = String(title).trim();

  // If there's an en-dash, em-dash, or hyphen separating category from item
  // e.g. "Agriculture & Gardening – Basic Kit" -> "Basic Kit"
  var dashMatch = t.match(/^(.*?)\s*[-–—]\s*(.+)$/);
  if(dashMatch){
    var prefix = dashMatch[1].trim().toLowerCase();
    var suffix = dashMatch[2].trim();

    var names = [catName, parentName].filter(Boolean);
    for(var i=0; i<names.length; i++){
      var nLower = names[i].toLowerCase().trim();
      var nClean = nLower.replace(/[^a-z0-9]/g, '');
      var pClean = prefix.replace(/[^a-z0-9]/g, '');

      if(nClean === pClean || pClean.indexOf(nClean) !== -1 || nClean.indexOf(pClean) !== -1){
        return suffix;
      }
      var nWords = nLower.split(/[^a-z0-9]+/).filter(function(w){ return w.length > 2 && w !== 'and'; });
      var pWords = prefix.split(/[^a-z0-9]+/).filter(function(w){ return w.length > 2 && w !== 'and'; });
      var hasOverlap = nWords.some(function(w){ return pWords.some(function(pw){ return pw.indexOf(w) !== -1 || w.indexOf(pw) !== -1; }); });
      if(hasOverlap){
        return suffix;
      }
    }
  }

  // Fallback direct prefix removal
  var names = [catName, parentName].filter(Boolean);
  names.forEach(function(n){
    if(n.indexOf('&') !== -1) names.push(n.replace(/&/g, 'and'));
    if(n.toLowerCase().indexOf('and') !== -1) names.push(n.replace(/\band\b/gi, '&'));
  });
  names.sort(function(a,b){ return b.length - a.length; });
  for(var j=0; j<names.length; j++){
    var n = names[j].trim();
    if(!n || n.length < 2) continue;
    var escN = n.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    var re = new RegExp('^' + escN + '\\s*([-–—:]|\\s)\\s*', 'i');
    if(re.test(t)){
      t = t.replace(re, '').trim();
      break;
    }
  }
  t = t.replace(/^[-–—:]\s*/, '').replace(/\s{2,}/g, ' ').trim();
  return t || title;
}

function buildItemRows(comps, catName, parentName, theme){
  var hoverBg = (theme && theme.hoverBg) ? theme.hoverBg : '#f8fafc';
  return comps.map(function(c){
    var opt    = c.is_optional
      ? '<span style="margin-left:5px;padding:1px 5px;border-radius:3px;background:#fef3c7;color:#92400e;border:1px solid #fde68a;font-size:9px;font-weight:700;">optional</span>'
      : '';
    var rawImg = c.image_small || c.image || '';
    var imgSrc = '';
    if(rawImg){
      if(rawImg.startsWith('http://') || rawImg.startsWith('https://') || rawImg.startsWith('/')){
        imgSrc = rawImg;
      } else {
        imgSrc = BASE + '/' + (rawImg.startsWith('uploads/') ? rawImg : 'uploads/images/' + rawImg);
      }
    }
    var img = imgSrc
      ? '<img src="'+esc(imgSrc)+'" alt="'+esc(c.title)+'" loading="lazy" '
          +'style="width:36px;height:36px;object-fit:cover;border-radius:6px;border:1px solid #e2e8f0;flex-shrink:0;" '
          +'onerror="this.style.display=\'none\';">'
      : '<span style="width:36px;height:36px;border-radius:6px;background:#f1f5f9;border:1px solid #e2e8f0;flex-shrink:0;display:inline-flex;align-items:center;justify-content:center;">'
          +'<i class="fa-solid fa-cube" style="color:#cbd5e1;font-size:12px;"></i></span>';

    var displayTitle = cleanTitle(c.title, catName, parentName);

    return '<div class="sks-item-row" onmouseenter="this.style.background=\''+hoverBg+'\'" onmouseleave="this.style.background=\'#fff\'" '
        +'style="display:flex;align-items:center;gap:12px;padding:10px 14px;border-bottom:1px solid #f1f5f9;background:#fff;transition:background .15s;">'
      +img
      +'<div style="flex:1;min-width:0;">'
        +'<div style="font-size:13px;font-weight:600;color:#1e293b;line-height:1.3;">'+esc(displayTitle)+opt+'</div>'
        +(c.sku?'<div style="font-size:10.5px;color:#94a3b8;font-family:monospace;margin-top:2px;">'+esc(c.sku)+'</div>':'')
      +'</div>'
    +'</div>';
  }).join('');
}

function buildRow(catName, comps, theme, productUrl, isOpenByDefault, parentName){
  var icon  = getIcon(catName);
  var rowId = 'sks-r-'+Math.random().toString(36).slice(2,8);
  var subtitle = comps.length + ' item' + (comps.length !== 1 ? 's' : '');
  var itemRows = buildItemRows(comps, catName, parentName, theme);

  var initialOpen = isOpenByDefault ? '1' : '0';
  var initialMaxHeight = isOpenByDefault ? 'max-height:800px;' : 'max-height:0;';
  var initialChev = isOpenByDefault ? 'transform:rotate(180deg);' : 'transform:rotate(0deg);';

  return '<div class="sks-row" id="'+rowId+'" data-open="'+initialOpen+'" '
      +'style="border-bottom:1px solid rgba(0,0,0,.06);cursor:pointer;" '
      +'data-hover="'+esc(theme.hoverBg)+'">'
    +'<button type="button" '
        +'onclick="(function(){var r=document.getElementById(\''+rowId+'\');r.dataset.open===\'1\'?sksClose(r):sksOpen(r);})()" '
        +'style="width:100%;display:flex;align-items:center;gap:12px;padding:12px 16px;background:transparent;border:none;cursor:pointer;text-align:left;transition:background .15s;">'
      +'<span style="width:34px;height:34px;border-radius:50%;background:#fff;box-shadow:0 1px 4px rgba(0,0,0,.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;">'
        +'<i class="fa-solid '+icon+'" style="font-size:13px;color:'+theme.dotColor+';"></i>'
      +'</span>'
      +'<div style="flex:1;min-width:0;">'
        +'<div style="font-size:14px;font-weight:600;color:#1e293b;">'+esc(catName)+'</div>'
        +'<div style="font-size:11px;color:#94a3b8;margin-top:2px;">'+subtitle+'</div>'
      +'</div>'
      +'<i class="fa-solid fa-chevron-down sks-chev" style="font-size:11px;color:#94a3b8;transition:transform .25s;flex-shrink:0;'+initialChev+'"></i>'
    +'</button>'
    +'<div class="sks-body" style="'+initialMaxHeight+'overflow:hidden;transition:max-height .35s ease;">'
      +itemRows
    +'</div>'
  +'</div>';
}

window.sksOpen  = openRow;
window.sksClose = closeRow;

function bootHover(root){
  root.querySelectorAll('.sks-row').forEach(function(row){
    var timer=null, btn=row.querySelector('button'), body=row.querySelector('.sks-body');
    var hoverBg=row.getAttribute('data-hover')||'#f1f5f9';
    row.addEventListener('mouseenter',function(){
      clearTimeout(timer); if(btn) btn.style.background=hoverBg;
    });
    row.addEventListener('mouseleave',function(){
      if(btn) btn.style.background='transparent';
    });
  });
}

function buildBox(parentName, parentId, subGroups, theme, productUrl, isCenter){
  var el = document.createElement('div');
  el.className = 'sks-box-card';
  el.style.cssText = 'border:2px solid '+theme.border+';background:'+theme.bg+';'
    +'overflow:hidden;border-radius:12px;box-sizing:border-box;'
    +(theme.shadow?'box-shadow:0 8px 24px rgba(0,0,0,.08);':'');

  var catNames = Object.keys(subGroups);
  var totalBoxComps = 0;
  catNames.forEach(function(cn){ totalBoxComps += subGroups[cn].length; });

  var hdr = '<div class="sks-card-header" style="background:'+theme.hdrBg+';padding:13px 18px;display:flex;align-items:center;justify-content:space-between;gap:10px;cursor:pointer;user-select:none;transition:filter .15s;">'
    +'<div style="display:flex;align-items:center;gap:10px;min-width:0;">'
      +'<i class="fa-solid '+getIcon(parentName)+'" style="color:#fff;font-size:16px;flex-shrink:0;"></i>'
      +'<span style="font-weight:700;color:#fff;font-size:15.5px;line-height:1.2;">'+esc(parentName)+'</span>'
    +'</div>'
    +'<div style="display:flex;align-items:center;gap:8px;flex-shrink:0;">'
      +'<span style="font-size:11px;font-weight:700;color:rgba(255,255,255,.9);background:rgba(255,255,255,.18);padding:3px 9px;border-radius:12px;white-space:nowrap;">'
        +totalBoxComps+' item'+(totalBoxComps!==1?'s':'')
      +'</span>'
      +'<i class="fa-solid fa-chevron-down sks-card-chev" style="color:rgba(255,255,255,.85);font-size:12px;transition:transform .3s;"></i>'
    +'</div>'
  +'</div>';

  var cleanParent = (parentName || '').toLowerCase().replace(/[^a-z0-9]/g, '');
  var isSingleDuplicateGroup = (catNames.length === 1) && (
    (catNames[0] || '').toLowerCase().replace(/[^a-z0-9]/g, '') === cleanParent ||
    (catNames[0] || '').toLowerCase().trim() === 'general'
  );

  var rows;
  if(isSingleDuplicateGroup){
    rows = '<div data-sks-rows>'
      + buildItemRows(subGroups[catNames[0]], catNames[0], parentName, theme)
    + '</div>';
  } else {
    rows = '<div data-sks-rows>'
      + catNames.map(function(cn, idx){ return buildRow(cn, subGroups[cn], theme, productUrl, idx === 0, parentName); }).join('')
    + '</div>';
  }

  var body = '<div class="sks-card-body" style="max-height:0;overflow:hidden;transition:max-height .35s ease;">'
    + rows
  + '</div>';

  el.innerHTML = hdr + body;

  var hdrEl = el.querySelector('.sks-card-header');
  if(hdrEl){
    hdrEl.addEventListener('mouseenter', function(){ this.style.filter = 'brightness(1.08)'; });
    hdrEl.addEventListener('mouseleave', function(){ this.style.filter = 'none'; });
    hdrEl.addEventListener('click', function(){
      var b = el.querySelector('.sks-card-body');
      var c = el.querySelector('.sks-card-chev');
      if(!b) return;
      var isOpen = el.dataset.open === '1';

      // Auto close any other open category card in the same container
      var container = el.parentElement;
      if (container) {
        var siblings = container.querySelectorAll('.sks-box-card');
        siblings.forEach(function(otherCard){
          if (otherCard !== el && otherCard.dataset.open === '1') {
            var ob = otherCard.querySelector('.sks-card-body');
            var oc = otherCard.querySelector('.sks-card-chev');
            if (ob) {
              ob.style.maxHeight = ob.scrollHeight + 'px';
              ob.offsetHeight; // force reflow
              ob.style.maxHeight = '0';
            }
            if (oc) oc.style.transform = 'rotate(0deg)';
            otherCard.dataset.open = '0';
            otherCard.style.boxShadow = 'none';
          }
        });
      }

      if(isOpen){
        b.style.maxHeight = b.scrollHeight + 'px';
        b.offsetHeight; // force reflow for smooth collapse
        b.style.maxHeight = '0';
        if(c) c.style.transform = 'rotate(0deg)';
        el.dataset.open = '0';
        el.style.boxShadow = theme.shadow ? '0 8px 24px rgba(0,0,0,.08)' : 'none';
      } else {
        el.dataset.open = '1';
        b.style.maxHeight = (b.scrollHeight + 40) + 'px';
        if(c) c.style.transform = 'rotate(180deg)';
        el.style.boxShadow = '0 10px 28px rgba(0,0,0,.12)';
        setTimeout(function(){
          if(el.dataset.open === '1'){
            b.style.maxHeight = 'none';
          }
        }, 360);
      }
    });
  }

  bootHover(el);
  return el;
}

var BASIC_THEMES = [
  { hdrBg:'#1e3a8a', border:'#bfdbfe', bg:'#f8fafc', rowAltBg:'#f1f5f9', pillBg:'#dbeafe', pillColor:'#1e40af', dotColor:'#2563eb', shadow:true },
  { hdrBg:'#047857', border:'#a7f3d0', bg:'#f8fafc', rowAltBg:'#f0fdf4', pillBg:'#d1fae5', pillColor:'#065f46', dotColor:'#059669', shadow:false },
  { hdrBg:'#ea580c', border:'#fed7aa', bg:'#f8fafc', rowAltBg:'#fff7ed', pillBg:'#ffedd5', pillColor:'#9a3412', dotColor:'#ea580c', shadow:false }
];
var ADVANCE_THEMES = [
  { hdrBg:'#065f46', border:'#a7f3d0', bg:'#f8fafc', rowAltBg:'#f0fdf4', pillBg:'#d1fae5', pillColor:'#065f46', dotColor:'#059669', shadow:true },
  { hdrBg:'#0f766e', border:'#99f6e4', bg:'#f8fafc', rowAltBg:'#f0fdfa', pillBg:'#ccfbf1', pillColor:'#115e59', dotColor:'#0d9488', shadow:false },
  { hdrBg:'#1e3a8a', border:'#bfdbfe', bg:'#f8fafc', rowAltBg:'#f1f5f9', pillBg:'#dbeafe', pillColor:'#1e40af', dotColor:'#2563eb', shadow:false }
];
var PREMIUM_THEMES = [
  { hdrBg:'#581c87', border:'#ddd6fe', bg:'#f8fafc', rowAltBg:'#faf5ff', pillBg:'#f3e8ff', pillColor:'#6b21a8', dotColor:'#7c3aed', shadow:true },
  { hdrBg:'#1e3a8a', border:'#bfdbfe', bg:'#f8fafc', rowAltBg:'#f1f5f9', pillBg:'#dbeafe', pillColor:'#1e40af', dotColor:'#2563eb', shadow:false },
  { hdrBg:'#b45309', border:'#fde68a', bg:'#f8fafc', rowAltBg:'#fffbeb', pillBg:'#fef3c7', pillColor:'#92400e', dotColor:'#d97706', shadow:false }
];
function getThemeByIndex(idx, palette){
  var p = palette || BASIC_THEMES;
  return p[idx % p.length];
}

function renderBundleSection(product, allCats, config){
  if(!product || !config || !config.boxesEl) return;

  // Drive the section heading from the live product title (falls back to the
  // static text already in the markup if the API has no title).
  if(config.headingEl && product.title){
    config.headingEl.textContent = product.title;
  }

  var components = product.bundle_components || [];
  // Exclude optional items — only mandatory components are listed.
  components = components.filter(function(c){ return !c.is_optional; });
  if(!components.length){
    if(config.loadEl) config.loadEl.classList.add('hidden');
    if(config.errEl) config.errEl.classList.remove('hidden');
    return;
  }

  var tree = {};
  allCats.forEach(function(c){ tree[c.id]=c; });

  var productUrl   = product.url || (BASE+'/'+product.slug);
  var groups   = {};
  var usedCats = {};
  var totalItems = 0;

  components.forEach(function(c){
    var catId  = Number(c.category_id);
    var catNode= tree[catId] || {id:catId, name:c.category_name||'General', parent_id:0, parent_name:''};
    var parentId, parentName;

    if(!catNode.parent_id || catNode.parent_id===0){
      parentId   = catId;
      parentName = catNode.name;
    } else {
      parentId   = catNode.parent_id;
      var pNode  = tree[parentId] || {};
      parentName = pNode.name || catNode.parent_name || 'General';
    }

    if(!groups[parentId]) groups[parentId]={ name:parentName, subGroups:{} };
    var subCat = c.category_name || catNode.name || 'General';
    if(!groups[parentId].subGroups[subCat]) groups[parentId].subGroups[subCat]=[];
    groups[parentId].subGroups[subCat].push(c);
    usedCats[(subCat).toLowerCase()] = true;
    totalItems++;
  });

  var parentIds = Object.keys(groups);
  var totalCats = parentIds.length;

  var maxItems  = 0, maxKey = parentIds[0];
  parentIds.forEach(function(pid){
    var count=Object.values(groups[pid].subGroups).reduce(function(s,a){return s+a.length;},0);
    if(count>maxItems){ maxItems=count; maxKey=pid; }
  });

  if(config.countEl) config.countEl.textContent = totalCats;
  if(config.itemsEl) config.itemsEl.textContent = totalItems;
  if(config.btnCart && config.customiseUrl) config.btnCart.href = config.customiseUrl;
  if(config.btnP) config.btnP.href = productUrl;

  // Unhide content container BEFORE building cards and measuring layout
  if(config.loadEl) config.loadEl.classList.add('hidden');
  if(config.contentEl) config.contentEl.classList.remove('hidden');

  config.boxesEl.innerHTML = '';
  parentIds.forEach(function(pid, idx){
    var g      = groups[pid];
    var theme  = getThemeByIndex(idx, config.themePalette || BASIC_THEMES);
    var isCenter = (pid===maxKey && parentIds.length>1);
    var box    = buildBox(g.name, pid, g.subGroups, theme, productUrl, isCenter);
    config.boxesEl.appendChild(box);
  });

  (function(){
    var boxes = Array.prototype.slice.call(config.boxesEl.children);
    var total = boxes.length;

    config.boxesEl.style.transform = 'none';
    config.boxesEl.style.transition = 'none';
    config.boxesEl.style.display = 'flex';
    config.boxesEl.style.flexWrap = 'wrap';
    config.boxesEl.style.justifyContent = 'center';
    config.boxesEl.style.gap = '16px';

    if (config.viewportEl) { config.viewportEl.style.overflow = 'visible'; }

    function applyWidths(){
      var perRow = 3;
      var w = window.innerWidth;
      if (w < 640) perRow = 1;
      else if (w < 1024) perRow = Math.min(2, total);
      else perRow = Math.min(3, total);
      var basis = 'calc((100% - ' + (16 * (perRow - 1)) + 'px) / ' + perRow + ')';
      boxes.forEach(function(b){
        b.style.flex     = '1 1 ' + basis;
        b.style.maxWidth = basis;
        b.style.minWidth = '240px';
        b.style.width    = '';
      });
    }
    applyWidths();

    var resizeTimer;
    window.addEventListener('resize', function(){
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(applyWidths, 80);
    });

    if (config.prevBtn) config.prevBtn.style.display = 'none';
    if (config.nextBtn) config.nextBtn.style.display = 'none';
    if (config.dotsContainer) config.dotsContainer.style.display = 'none';
  })();
}

Promise.all([
  fetch(BASE+'/api/products/slug/cbse-composite-skill-lab-basic-68-1793453049').then(function(r){if(!r.ok)throw r.status;return r.json();}),
  fetch(BASE+'/api/categories/tree').then(function(r){if(!r.ok)throw r.status;return r.json();}),
  fetch(BASE+'/api/products/slug/skillvation-lab').then(function(r){if(!r.ok)return null;return r.json();}).catch(function(){ return null; }),
  fetch(BASE+'/api/products/slug/cbse-composite-skill-lab-premium-73').then(function(r){if(!r.ok)return null;return r.json();}).catch(function(){ return null; })
])
.then(function(res){
  var basicProduct = res[0] ? res[0].data : null;
  var allCats      = res[1] ? (res[1].data || []) : [];
  var advProduct   = res[2] ? res[2].data : null;
  var premProduct  = res[3] ? res[3].data : null;

  if(!basicProduct) throw new Error('empty basic bundle');

  window._sksBasicProduct = basicProduct;
  window._sksBasicComponents = (basicProduct.bundle_components || []).filter(function(c){ return !c.is_optional; });
  window._sksComponents = window._sksBasicComponents;
  if (advProduct) {
    window._sksAdvProduct = advProduct;
    window._sksAdvComponents = (advProduct.bundle_components || []).filter(function(c){ return !c.is_optional; });
  }
  if (premProduct) {
    window._sksPremProduct = premProduct;
    window._sksPremComponents = (premProduct.bundle_components || []).filter(function(c){ return !c.is_optional; });
  }

  // 1. Render Basic Lab Section (Skillvation Lab)
  renderBundleSection(basicProduct, allCats, {
    headingEl: document.getElementById('sks-heading'),
    loadEl: document.getElementById('sks-loading'),
    errEl: document.getElementById('sks-error'),
    contentEl: document.getElementById('sks-content'),
    boxesEl: document.getElementById('sks-boxes'),
    countEl: document.getElementById('sks-count'),
    itemsEl: document.getElementById('sks-items'),
    customiseUrl: '{{ auth()->check() ? url("/sso/shop") . "?target=%2Fskillvation-cart" : route("login", ["redirect" => url("/sso/shop") . "?target=%2Fskillvation-cart", "tab" => "otp"]) }}',
    viewportEl: document.getElementById('sks-carousel-viewport'),
    themePalette: BASIC_THEMES
  });

  // 2. Render Advance Lab Section (Skillvation Lab Advance)
  if(advProduct){
    renderBundleSection(advProduct, allCats, {
      headingEl: document.getElementById('sks-adv-heading'),
      loadEl: document.getElementById('sks-adv-loading'),
      errEl: document.getElementById('sks-adv-error'),
      contentEl: document.getElementById('sks-adv-content'),
      boxesEl: document.getElementById('sks-adv-boxes'),
      countEl: document.getElementById('sks-adv-count'),
      itemsEl: document.getElementById('sks-adv-items'),
      customiseUrl: '{{ auth()->check() ? url("/sso/shop") . "?target=%2Fskillvation-advance-cart" : route("login", ["redirect" => url("/sso/shop") . "?target=%2Fskillvation-advance-cart", "tab" => "otp"]) }}',
      viewportEl: document.getElementById('sks-adv-carousel-viewport'),
      themePalette: ADVANCE_THEMES
    });
  } else {
    var advLoad = document.getElementById('sks-adv-loading');
    var advErr = document.getElementById('sks-adv-error');
    if(advLoad) advLoad.classList.add('hidden');
    if(advErr) advErr.classList.remove('hidden');
  }

  // 3. Render Premium Lab Section (Skillvation Lab Premium)
  if(premProduct){
    renderBundleSection(premProduct, allCats, {
      headingEl: document.getElementById('sks-prem-heading'),
      loadEl: document.getElementById('sks-prem-loading'),
      errEl: document.getElementById('sks-prem-error'),
      contentEl: document.getElementById('sks-prem-content'),
      boxesEl: document.getElementById('sks-prem-boxes'),
      countEl: document.getElementById('sks-prem-count'),
      itemsEl: document.getElementById('sks-prem-items'),
      customiseUrl: '{{ auth()->check() ? url("/sso/shop") . "?target=%2Fskillvation-premium-cart" : route("login", ["redirect" => url("/sso/shop") . "?target=%2Fskillvation-premium-cart", "tab" => "otp"]) }}',
      viewportEl: document.getElementById('sks-prem-carousel-viewport'),
      themePalette: PREMIUM_THEMES
    });
  } else {
    var premLoad = document.getElementById('sks-prem-loading');
    var premErr = document.getElementById('sks-prem-error');
    if(premLoad) premLoad.classList.add('hidden');
    if(premErr) premErr.classList.remove('hidden');
  }
})
.catch(function(e){
  console.log('sks notice (offline/static fallback):', e);
  ['sks-loading','sks-adv-loading','sks-prem-loading'].forEach(function(id){
    var el = document.getElementById(id);
    if(el) el.classList.add('hidden');
  });
  var errEl  = document.getElementById('sks-error');
  if(errEl) errEl.classList.remove('hidden');
});

})();

// ── "Customise This Lab" dropdown toggle ──────────────────────────
(function(){
  document.querySelectorAll('.sks-customise-wrap').forEach(function(wrap){
    var btn = wrap.querySelector('.sks-customise-toggle-btn');
    var menu = wrap.querySelector('.sks-customise-menu');
    if(!btn || !menu) return;
    btn.addEventListener('click', function(e){
      e.stopPropagation();
      var isVisible = menu.style.display === 'block';
      document.querySelectorAll('.sks-customise-menu').forEach(function(m){ m.style.display = 'none'; });
      menu.style.display = isVisible ? 'none' : 'block';
    });
  });
  document.addEventListener('click', function(e){
    if(!e.target.closest('.sks-customise-wrap')){
      document.querySelectorAll('.sks-customise-menu').forEach(function(m){ m.style.display = 'none'; });
    }
  });
  document.addEventListener('keydown', function(e){
    if(e.key === 'Escape'){
      document.querySelectorAll('.sks-customise-menu').forEach(function(m){ m.style.display = 'none'; });
    }
  });
})();

// ── "Design My Lab" — start session, poll result, show + save ─────
(function(){
  var START_URL = '{{ route("lab-design.start") }}';
  var RESULT_URL = '{{ url("/lab-design/result") }}'; // + /{sessionId}
  var CSRF = document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').content : '{{ csrf_token() }}';

  var modal   = document.getElementById('dml-modal');
  var body    = document.getElementById('dml-body');
  var closeBtn= document.getElementById('dml-close');
  if(!modal || !body) return;

  var dmlBtns = document.querySelectorAll('.btn-trigger-dml, #sks-opt-design');
  if(!dmlBtns.length) return;

  @guest
  dmlBtns.forEach(function(btn){
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      e.stopPropagation();
      var ref = btn.dataset.reference || 'skillvation-lab';
      var src = btn.dataset.source || 'labs/stem';
      var currentUrl = new URL(window.location.href);
      currentUrl.searchParams.set('open_dml', '1');
      currentUrl.searchParams.set('dml_ref', ref);
      currentUrl.searchParams.set('dml_src', src);
      var returnPath = currentUrl.pathname + currentUrl.search + currentUrl.hash;
      window.location.href = '{{ route("login") }}' + '?redirect=' + encodeURIComponent(returnPath);
    });
  });
  return;
  @endguest

  var box       = document.getElementById('dml-box');
  var frameWrap = document.getElementById('dml-frame-wrap');
  var frame     = document.getElementById('dml-frame');
  var readyBar  = document.getElementById('dml-ready');
  var goCart    = document.getElementById('dml-go-cart');
  var CART_URL  = '{{ url("/club-shop/lab-design-cart") }}';

  function openModal(){ modal.style.display = 'flex'; document.body.style.overflow = 'hidden'; }
  function closeModal(){ modal.style.display = 'none'; document.body.style.overflow = ''; activeSession = null; }
  // Kalpana runs inside the modal; the modal widens while it is shown.
  function showFrame(url){
    box.style.maxWidth = '1200px'; box.style.height = '88vh'; box.style.overflow = 'hidden';
    frame.src = url; frameWrap.style.display = 'block'; body.style.display = 'none';
  }
  function showBody(){
    box.style.maxWidth = '760px'; box.style.height = ''; box.style.overflow = 'auto';
    frameWrap.style.display = 'none'; readyBar.style.display = 'none'; body.style.display = 'block';
  }
  function resetModal(){ frame.src = 'about:blank'; showBody(); }

  if(closeBtn) closeBtn.addEventListener('click', closeModal);
  // A stray backdrop click must not discard a design in progress; use the × button instead.
  modal.addEventListener('click', function(e){ if(e.target === modal && frameWrap.style.display === 'none') closeModal(); });

  function setBody(html){ body.innerHTML = html; }
  function esc(s){ return String(s==null?'':s).replace(/[&<>"]/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c];}); }

  var activeSession = null;
  window.addEventListener('message', function(e){
    var d = e.data || {};
    if (!activeSession || d.sessionId !== activeSession || ['kalpana:quote', 'kalpana:cart', 'kalpana:checkout'].indexOf(d.type) < 0) return;
    try { if (e.origin !== new URL(frame.src).origin) return; } catch (err) { return; }
    var sessionId = activeSession;
    var result = fetch(RESULT_URL + '/' + encodeURIComponent(sessionId), {headers:{'Accept':'application/json'}}).then(function(r){ return r.json(); });
    if (d.type === 'kalpana:quote') {
      result.then(function(res){
        if (!res || res.result !== 1 || !res.data) throw new Error((res && res.message) || 'not ready');
        attachDesign(res.data, sessionId);
        closeModal();
        var target = document.getElementById('planEnquiryForm');
        if (target) target.scrollIntoView({behavior: 'smooth', block: 'start'});
        setTimeout(function(){ var school = document.querySelector('#planEnquiryForm [name="school"]'); if (school) school.focus({preventScroll: true}); }, 700);
      }).catch(function(){ alert('Your design could not be attached. Please try Request quotation again.'); });
      return;
    }
    var target = '/lab-design-cart?session=' + encodeURIComponent(sessionId) + (d.type === 'kalpana:checkout' ? '&next=checkout' : '');
    var url = '{{ url("/sso/shop") }}?target=' + encodeURIComponent(target);
    goCart.href = url;
    readyBar.style.display = 'flex';
    var go = function(){ window.location.href = url; };
    result.then(go, go);
  });

  var ROMAN = {6:'VI',7:'VII',8:'VIII',9:'IX',10:'X',11:'XI',12:'XII'};
  var SCOPE = {infrastructure_materials:'Complete lab (room fit-out + materials)', materials_only:'Materials only', existing_room:'Existing lab room'};
  function inr(minor){ return '₹' + (Number(minor || 0) / 100).toLocaleString('en-IN', {maximumFractionDigits: 2}); }
  function attachDesign(data, sessionId){
    var form = document.getElementById('planEnquiryForm');
    if (!form) return;
    var plan = data.plan || {}, quote = data.quotation || {}, profile = plan.profile || {}, lines = quote.lines || [];
    var gst = Math.round((quote.total || 0) * (plan.gstBasisPoints || 0) / 10000);
    var classes = (profile.classes || []).map(function(c){ return ROMAN[c] || c; });
    var areas = (plan.requiredItems || []).filter(function(item){ return / · (Basic|Advanced|Premium)$/.test(item.name); }).map(function(item){ return item.name.replace(' · ', ' (') + ')'; });
    var summary = [
      'Lab designed with Kalpana (reference ' + String(sessionId).slice(0, 8) + ')',
      [profile.board, classes.length ? 'Classes ' + classes[0] + (classes.length > 1 ? '–' + classes[classes.length - 1] : '') : '', profile.totalStudents ? profile.totalStudents + ' students' : '', (profile.rooms || []).map(function(r){ return r.areaSqFt + ' sq ft'; }).join(' + '), SCOPE[profile.setup] || ''].filter(Boolean).join(' · '),
      'Overall level: ' + (plan.tier ? plan.tier.charAt(0).toUpperCase() + plan.tier.slice(1) : '—') + (areas.length ? ' · Skill areas: ' + areas.join(', ') : ''),
      'Products: ' + lines.map(function(l){ return l.name + ' × ' + l.quantity; }).join('; '),
      'Estimated total: ' + inr(quote.total) + (gst ? ' + GST ' + inr(gst) + ' = ' + inr(quote.total + gst) : '')
    ].join('\n');
    var set = function(selector, value){ var el = form.querySelector(selector); if (el) el.value = value; };
    set('[name="address"]', summary);
    set('[name="message"]', 'Request Detailed Proposal');
    set('#planTitle', 'Kalpana custom lab – ' + (plan.title || 'designed lab'));
    set('#planQuotation', JSON.stringify({
      source: 'kalpana', session_id: sessionId, gst_estimate: gst / 100,
      selected_components: lines.map(function(l){ return { title: l.name, category: l.kind === 'course' ? 'MySkool course' : (l.name.split(' – ')[1] ? l.name.split(' – ')[0] : 'Lab essentials'), qty: l.quantity, unit_price: l.unitAmount / 100, subtotal: l.lineAmount / 100 }; })
    }));
    form.dataset.kalpana = sessionId;
    var note = document.getElementById('kalpanaAttached');
    if (!note) {
      note = document.createElement('div'); note.id = 'kalpanaAttached';
      note.style.cssText = 'margin:0 0 16px;padding:12px 14px;border-radius:12px;background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;font-size:13px;line-height:1.6;';
      form.parentNode.insertBefore(note, form);
    }
    note.innerHTML = '<strong><i class="fa-solid fa-circle-check"></i>&nbsp; Your Kalpana design is attached</strong><br>' + esc(lines.length + ' products · estimated ' + inr(quote.total + gst) + (gst ? ' incl. GST' : '')) + '. Add your details below and request the quotation. <a href="#" id="kalpanaReopen" style="color:#047857;font-weight:700;text-decoration:underline;">Change the design</a>';
    document.getElementById('kalpanaReopen').onclick = function(ev){ ev.preventDefault(); if(dmlBtns[0]) dmlBtns[0].click(); };
  }

  function startDmlSession(ref, src) {
    document.querySelectorAll('.sks-customise-menu').forEach(function(m){ m.style.display = 'none'; });
    activeSession = null;
    resetModal();
    openModal();
    setBody('<div style="text-align:center;padding:30px;color:#475569;"><i class="fa-solid fa-circle-notch fa-spin" style="font-size:22px;color:#2563eb;"></i><p style="margin-top:12px;font-size:13px;">Starting your design session…</p></div>');

    fetch(START_URL, {
      method:'POST',
      headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF,'Accept':'application/json'},
      body: JSON.stringify({ reference: ref, source: src })
    })
    .then(function(r){ return r.json(); })
    .then(function(res){
      if(!res || res.result !== 1 || !res.session_id || !res.launch_url){
        setBody('<div style="text-align:center;padding:30px;color:#b91c1c;"><i class="fa-solid fa-triangle-exclamation" style="font-size:22px;"></i><p style="margin-top:12px;font-size:13px;">'+esc((res&&res.message)||'Could not start the design session.')+'</p></div>');
        return;
      }
      activeSession = res.session_id;
      showFrame(res.launch_url);
    })
    .catch(function(){
      setBody('<div style="text-align:center;padding:30px;color:#b91c1c;">Network error while starting the session.</div>');
    });
  }

  dmlBtns.forEach(function(btn){
    btn.addEventListener('click', function(e){
      e.preventDefault();
      var ref = btn.dataset.reference || 'skillvation-lab';
      var src = btn.dataset.source || 'labs/stem';
      startDmlSession(ref, src);
    });
  });

  // Automatically launch Design My Lab if returning after login redirect
  (function(){
    var urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('open_dml') === '1') {
      var autoRef = urlParams.get('dml_ref') || 'skillvation-lab';
      var autoSrc = urlParams.get('dml_src') || 'labs/stem';
      urlParams.delete('open_dml');
      urlParams.delete('dml_ref');
      urlParams.delete('dml_src');
      var cleanQuery = urlParams.toString();
      var cleanUrl = window.location.pathname + (cleanQuery ? '?' + cleanQuery : '') + window.location.hash;
      window.history.replaceState({}, document.title, cleanUrl);
      startDmlSession(autoRef, autoSrc);
    }
  })();
})();

// ── Custom Package Advisor & Recommender Engine ────────────
    (function () {
      let state = {
        category: 'growth',
        budget: 6.0,
        students: 350,
        grades: ['6-8', '9-10', '11-12']
      };

      const baseUrls = {
        basic: '{{ url("/labs/composite-skill-basic") }}',
        advance: '{{ url("/labs/composite-skill-advance") }}',
        premium: '{{ url("/labs/composite-skill-premium") }}',
      };

      // Tab switcher
      window.switchPackageTab = function (mode) {
        const tabFixed  = document.getElementById('tabFixedPlans');
        const tabCustom = document.getElementById('tabCustomAdvisor');
        const viewFixed = document.getElementById('fixedPackagesView');
        const viewCustom= document.getElementById('customPackagesView');

        if (!viewCustom || !tabCustom) return;

        if (mode === 'custom') {
          if (tabFixed) {
            tabFixed.classList.remove('active');
            tabFixed.setAttribute('aria-selected', 'false');
          }
          tabCustom.classList.add('active');
          tabCustom.setAttribute('aria-selected', 'true');
          if (viewFixed) viewFixed.style.display  = 'none';
          viewCustom.classList.add('active');
          updateRecommendation();
        } else {
          tabCustom.classList.remove('active');
          tabCustom.setAttribute('aria-selected', 'false');
          if (tabFixed) {
            tabFixed.classList.add('active');
            tabFixed.setAttribute('aria-selected', 'true');
          }
          viewCustom.classList.remove('active');
          if (viewFixed) viewFixed.style.display  = 'block';
        }
      };

      // Budget Category Card click
      window.selectBudgetCategory = function (cat) {
        state.category = cat;
        if (cat === 'essential') state.budget = 3.0;
        else if (cat === 'growth') state.budget = 6.0;
        else if (cat === 'premium') state.budget = 10.0;

        const slider = document.getElementById('budgetSlider');
        if (slider) slider.value = state.budget;

        syncCategoryCards();
        autoSuggestProductsForBudget(false);
        updateRecommendation();
      };

      // Budget Slider Change
      window.onBudgetSliderChange = function (val) {
        state.budget = parseFloat(val);
        if (state.budget <= 4.0) state.category = 'essential';
        else if (state.budget <= 7.5) state.category = 'growth';
        else state.category = 'premium';

        syncCategoryCards();
        updateRecommendation();
      };

      function syncCategoryCards() {
        document.querySelectorAll('.vl-edu-tier-btn').forEach(card => {
          if (card.getAttribute('data-cat') === state.category) {
            card.classList.add('active');
          } else {
            card.classList.remove('active');
          }
        });
      }

      // Student count preset chips
      window.setStudentCount = function (num) {
        state.students = parseInt(num, 10);
        const slider = document.getElementById('studentSlider');
        if (slider) slider.value = state.students;

        syncStudentChips();
        autoSuggestProductsForBudget(false);
        updateRecommendation();
      };

      // Student Slider Change
      window.onStudentSliderChange = function (val) {
        state.students = parseInt(val, 10);
        syncStudentChips();
        updateRecommendation();
      };

      function syncStudentChips() {
        document.querySelectorAll('.vl-edu-chip').forEach(chip => {
          const match = chip.textContent.match(/\d+/);
          if (match && parseInt(match[0], 10) === state.students) {
            chip.classList.add('active');
          } else if (match) {
            chip.classList.remove('active');
          }
        });
      }

      // Grade Level Pills toggle
      window.toggleGradePill = function (btn) {
        btn.classList.toggle('active');
        const activeGrades = [];
        document.querySelectorAll('#gradePills .vl-edu-mini-pill.active').forEach(b => {
          activeGrades.push(b.getAttribute('data-grade'));
        });
        state.grades = activeGrades;
        updateRecommendation();
      };

      // Smart Suggestion Engine Core
      function updateRecommendation() {
        const budgetDisp = '₹' + state.budget.toFixed(2) + ' Lakh';
        const budgetValElem = document.getElementById('budgetValueDisplay');
        if (budgetValElem) budgetValElem.textContent = budgetDisp;

        const budgetCatBadge = document.getElementById('budgetCategoryBadge');
        if (budgetCatBadge) {
          if (state.category === 'essential') budgetCatBadge.textContent = 'Essential Tier';
          else if (state.category === 'growth') budgetCatBadge.textContent = 'Growth Tier';
          else budgetCatBadge.textContent = 'Premium Tier';
        }

        const studentBadge = document.getElementById('studentCountBadge');
        if (studentBadge) studentBadge.textContent = state.students + ' Students';

        // Calculated metrics
        const totalInvestmentRs = state.budget * 100000;
        const perStudentAnnual = Math.round(totalInvestmentRs / (state.students || 1));
        
        let workstations = 12;
        let kitsCount = 45;
        let recommendedTierName = 'Advance Package';
        let planUrl = baseUrls.advance;
        let planBtnText = 'View Advance Plan Details →';
        let badgeText = '★ Most Popular Campus Setup';
        let trainingText = '2 certified teachers + year-round curriculum planning & support.';
        let infraText = '';
        let kitsText = '';

        if (state.category === 'essential') {
          workstations = Math.max(8, Math.min(12, Math.round(state.students / 35)));
          kitsCount = Math.round(25 + (state.students * 0.03));
          recommendedTierName = 'Skillvation Basic Composite Skill Lab';
          planUrl = baseUrls.basic;
          planBtnText = 'View Basic Plan Details →';
          badgeText = '✓ CBSE Affiliation & Compliance Tier';
          trainingText = '1-2 teachers oriented on safety, lab inventory & CBSE activities.';
          infraText = `<strong>Lab Infrastructure:</strong> ${workstations} dual workstations (seats ${workstations * 2} students), safety busbars, tool racks & master teacher desk.`;
          kitsText = `<strong>Projects & DIY Kits:</strong> ${kitsCount}+ essential hands-on kits covering core CBSE mechanics, electronics & bio-tinkering.`;
        } else if (state.category === 'growth') {
          workstations = Math.max(12, Math.min(18, Math.round(state.students / 25)));
          kitsCount = Math.round(45 + (state.students * 0.04));
          recommendedTierName = 'Skillvation Advance Composite Skill Lab';
          planUrl = baseUrls.advance;
          planBtnText = 'View Advance Plan Details →';
          badgeText = '★ Most Popular Practical Campus Setup';
          trainingText = '2-3 certified teachers + 12-month ongoing lesson planning & mentorship.';
          infraText = `<strong>Lab Infrastructure:</strong> ${workstations} ergonomic dual workstations (seats ${workstations * 2} students), central lockable storage, safety partitions & interactive board integration.`;
          kitsText = `<strong>Projects & DIY Kits:</strong> ${kitsCount}+ expanded multi-domain kits (Robotics, IoT, Renewable energy, Prototyping & Sensor arrays).`;
        } else {
          workstations = Math.max(16, Math.min(24, Math.round(state.students / 18)));
          kitsCount = Math.round(75 + (state.students * 0.05));
          recommendedTierName = 'Skillvation Premium Innovation Hub';
          planUrl = baseUrls.premium;
          planBtnText = 'View Premium Plan Details →';
          badgeText = '🚀 Flagship Center of Excellence';
          trainingText = '4+ certified teachers + bi-monthly masterclasses, hackathon mentoring & continuous faculty upskilling.';
          infraText = `<strong>Lab Infrastructure:</strong> ${workstations} specialized modular pods (seats ${workstations * 2} students), 3D printing tinkering station, high-speed power bus & teacher command station.`;
          kitsText = `<strong>Projects & DIY Kits:</strong> ${kitsCount}+ advanced innovation kits (AI Vision camera modules, Autonomous robotics, Drone engineering, Microcontrollers & IoT).`;
        }

        const simultaneousCapacity = workstations * 2;
        const weeklyBatches = Math.max(6, Math.ceil(state.students / simultaneousCapacity));

        // Update Step 1 Campus Bar KPIs
        const eduPerStudentTop = document.getElementById('eduPerStudentTop');
        if (eduPerStudentTop) {
          eduPerStudentTop.innerHTML = `₹${perStudentAnnual.toLocaleString('en-IN')} <span style="font-size:0.8rem;font-weight:600;color:#64748b;">/ student / yr</span>`;
        }

        const eduWorkstationsTop = document.getElementById('eduWorkstationsTop');
        if (eduWorkstationsTop) {
          eduWorkstationsTop.textContent = `${workstations} Dual Units`;
        }

        const eduShiftsTop = document.getElementById('eduShiftsTop');
        if (eduShiftsTop) {
          eduShiftsTop.textContent = `${weeklyBatches} Weekly Shifts`;
        }

        // Update DOM elements
        const recBadge = document.getElementById('recBadge');
        if (recBadge) recBadge.textContent = badgeText;

        const recTitle = document.getElementById('recTitle');
        if (recTitle) recTitle.textContent = recommendedTierName;

        const recSubtitle = document.getElementById('recSubtitle');
        if (recSubtitle) {
          recSubtitle.textContent = `Optimized custom configuration based on ₹${state.budget.toFixed(2)} Lakh budget for ${state.students} students.`;
        }

        const recPrice = document.getElementById('recPrice');
        if (recPrice) recPrice.textContent = '₹' + state.budget.toFixed(2) + ' L';

        const recPerStudent = document.getElementById('recPerStudent');
        if (recPerStudent) recPerStudent.textContent = '₹' + perStudentAnnual.toLocaleString('en-IN');

        const recWorkstations = document.getElementById('recWorkstations');
        if (recWorkstations) recWorkstations.textContent = `${workstations} Units (${simultaneousCapacity} Seats)`;

        const recBatches = document.getElementById('recBatches');
        if (recBatches) recBatches.textContent = `${weeklyBatches} Weekly Shifts`;

        const recInfraText = document.getElementById('recInfraText');
        if (recInfraText) recInfraText.innerHTML = infraText;

        const recKitsText = document.getElementById('recKitsText');
        if (recKitsText) recKitsText.innerHTML = kitsText;

        const recTrainingText = document.getElementById('recTrainingText');
        if (recTrainingText) recTrainingText.innerHTML = `<strong>Faculty Onboarding:</strong> ${trainingText}`;

        const recPlanDetailsLink = document.getElementById('recPlanDetailsLink');
        if (recPlanDetailsLink) {
          recPlanDetailsLink.href = planUrl;
          recPlanDetailsLink.textContent = planBtnText;
        }

        // Advisory Note
        const advisoryText = document.getElementById('recAdvisoryText');
        if (advisoryText) {
          if (state.students >= 700 && state.category === 'essential') {
            advisoryText.textContent = `High Cohort Alert: For ${state.students} students with an Essential budget, schedule at least ${weeklyBatches} weekly batches or consider Growth tier to maximize hands-on kit access.`;
          } else if (state.students <= 200 && state.category === 'premium') {
            advisoryText.textContent = `Elite Innovation Ratio: With ${state.students} students in Premium tier, every student receives virtually dedicated hands-on equipment and advanced AI/Robotics kits.`;
          } else {
            advisoryText.textContent = `Optimal Balance: ${state.students} students scheduled over ~${weeklyBatches} weekly class shifts guarantees 100% hands-on kit access with zero idle time.`;
          }
        }

        // Update modal summary pill
        const modalSummaryTitle = document.getElementById('modalSummaryTitle');
        if (modalSummaryTitle) {
          modalSummaryTitle.textContent = `${recommendedTierName} (₹${state.budget.toFixed(2)}L · ${state.students} Students)`;
        }

        const modalSummaryCost = document.getElementById('modalSummaryCost');
        if (modalSummaryCost) {
          modalSummaryCost.textContent = `₹${perStudentAnnual.toLocaleString('en-IN')} / student`;
        }

        // Update hidden form fields for submission
        const titleVal = `Skillvation Lab — ${recommendedTierName} (₹${state.budget.toFixed(2)}L, ${state.students} Students)`;
        const cpFormTitle = document.getElementById('cpFormTitle');
        if (cpFormTitle) cpFormTitle.value = titleVal;
        const planTitle = document.getElementById('planTitle');
        if (planTitle) planTitle.value = titleVal;

        const quotationData = {
          recommended_tier: recommendedTierName,
          budget_lakhs: state.budget,
          budget_category: state.category,
          student_count: state.students,
          grade_levels: state.grades,
          cost_per_student_annual: perStudentAnnual,
          workstations: workstations,
          seating_capacity: simultaneousCapacity,
          weekly_shifts: weeklyBatches,
          kits_count: kitsCount,
        };

        const cpFormQuotation = document.getElementById('cpFormQuotation');
        if (cpFormQuotation) cpFormQuotation.value = JSON.stringify(quotationData);
        const planQuotation = document.getElementById('planQuotation');
        if (planQuotation) planQuotation.value = JSON.stringify(quotationData);

        const cpFormMessage = document.getElementById('cpFormMessage');
        if (cpFormMessage) {
          cpFormMessage.value = `Skillvation Lab Configurator Request:
      Budget: ₹${state.budget.toFixed(2)} Lakh (${state.category} Tier)
      Students: ${state.students}
      Grades: ${state.grades.join(', ') || 'All Grades'}
      Recommended Setup: ${recommendedTierName}
      Workstations: ${workstations} (Seats ${simultaneousCapacity})
      Weekly Shifts: ${weeklyBatches}
      DIY Kits: ${kitsCount}+`;
        }

        const confirmScopeText = document.getElementById('confirmScopeText');
        if (confirmScopeText) {
          confirmScopeText.textContent = `${recommendedTierName} (₹${state.budget.toFixed(2)}L for ${state.students} Students)`;
        }

        if (typeof updateProductSelectionIntelligence === 'function') {
          updateProductSelectionIntelligence();
        }
      }

      // ── Custom Proposal Modal Open / Close ───────────────────
      window.openCustomProposalModal = function () {
        @if(!auth()->check())
          window.location.href = "{{ route('login', ['redirect' => url()->current() . '#demo', 'tab' => 'otp']) }}";
          return;
        @endif
        // Build a summary of the currently selected items.
        const items = [];
        let total = 0;
        for (const id in selectedProducts) {
          const sel = selectedProducts[id];
          if (!sel || !sel.item) continue;
          const lineTotal = (sel.item.price || 0) * (sel.qty || 1);
          total += lineTotal;
          items.push({
            product_id: sel.item.real_id || null,
            title: sel.item.title,
            category: sel.item.real_category || sel.item.catLabel || '',
            qty: sel.qty || 1,
            unit_price: sel.item.price || 0,
            total_price: lineTotal
          });
        }

        // Populate the enquiry form's hidden quotation field (JSON for the backend).
        const qEl = document.getElementById('planQuotation');
        if (qEl) {
          qEl.value = JSON.stringify({
            type: 'custom_package_advisor',
            budget_lakhs: state.budget,
            students: state.students,
            total_amount: total,
            item_count: items.length,
            items: items
          });
        }

        // Pre-fill the requirements box with a human-readable summary.
        const msgBox = document.querySelector('#planEnquiryForm textarea[name="address"]');
        if (msgBox) {
          let txt = 'Custom Package Advisor request\n';
          txt += 'Target budget: ₹' + Number(state.budget).toFixed(2) + ' Lakh · Students: ' + state.students + '\n';
          txt += 'Selected items (' + items.length + ') — Total ₹' + total.toLocaleString('en-IN') + ':\n';
          items.forEach(function (it) {
            txt += '• ' + it.title + ' × ' + it.qty + ' (₹' + it.total_price.toLocaleString('en-IN') + ')\n';
          });
          // Only overwrite if the user hasn't typed something custom already.
          if (!msgBox.value || msgBox.dataset.autofilled === '1') {
            msgBox.value = txt;
            msgBox.dataset.autofilled = '1';
          }
        }

        // Scroll to the enquiry form so the user can complete the request.
        const target = document.getElementById('demo');
        if (target) {
          target.scrollIntoView({ behavior: 'smooth', block: 'start' });
          const btn = document.getElementById('planEnquiryBtn');
          if (btn) setTimeout(function () { btn.focus(); }, 500);
        }
      };

      window.closeCustomProposalModal = function () {
        const modal = document.getElementById('customProposalModal');
        if (modal) {
          modal.style.display = 'none';
          document.body.style.overflow = '';
        }
      };

      // Click backdrop to close
      const cpModal = document.getElementById('customProposalModal');
      if (cpModal) {
        cpModal.addEventListener('click', function (e) {
          if (e.target === cpModal) closeCustomProposalModal();
        });
      }

      // Esc to close
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && cpModal && cpModal.style.display === 'flex') {
          closeCustomProposalModal();
        }
      });

      // AJAX form submit
      const cpForm = document.getElementById('customProposalForm');
      if (cpForm) {
        cpForm.addEventListener('submit', function (e) {
          e.preventDefault();
          const submitBtn = document.getElementById('cpSubmitBtn');
          const confirmMsg = document.getElementById('cpConfirmMsg');
          const originalText = submitBtn.textContent;

          submitBtn.disabled = true;
          submitBtn.textContent = 'Generating & Submitting Proposal…';

          fetch('{{ route("course.enquiry.store") }}', {
            method: 'POST',
            headers: {
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
              'Accept': 'application/json',
            },
            body: new FormData(cpForm),
          })
          .then(res => res.json())
          .then(() => {
            cpForm.style.display = 'none';
            if (confirmMsg) confirmMsg.style.display = 'block';
          })
          .catch(() => {
            cpForm.style.display = 'none';
            if (confirmMsg) confirmMsg.style.display = 'block';
          })
          .finally(() => {
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
          });
        });
      }

      // ── Product Catalog — built dynamically from the live club-shop product list ──
      // Each item mirrors the shape the advisor UI expects:
      //   { id, real_id, title, desc, pkg, pkgLabel, category, catLabel, real_category,
      //     price, defaultQty, priority, icon, grades, capacity }
      let masterCatalog = [];
      let catalogCategories = []; // [{ key, label, icon }]

      // Map a category name to an emoji/icon for the filter pill
      function catIconFor(name) {
        const n = (name || '').toLowerCase();
        if (n.includes('agricult') || n.includes('garden')) return '🌱';
        if (n.includes('apparel') || n.includes('textile')) return '🧵';
        if (n.includes('beauty') || n.includes('wellness')) return '💅';
        if (n.includes('food')) return '🍳';
        if (n.includes('health')) return '🩺';
        if (n.includes('electron') || n.includes('ece') || n.includes('communication')) return '🔌';
        if (n.includes('design')) return '🎨';
        if (n.includes('robot')) return '🤖';
        if (n.includes('maker') || n.includes('tool')) return '🛠️';
        if (n.includes('cod') || n.includes('digital')) return '💻';
        if (n.includes('pottery')) return '🏺';
        if (n.includes('satellite') || n.includes('rocket')) return '🚀';
        if (n.includes('ar') || n.includes('vr') || n.includes('reality')) return '🕶️';
        if (n.includes('media')) return '🎬';
        if (n.includes('pos') || n.includes('retail')) return '🛒';
        if (n.includes('mandatory') || n.includes('equipment') || n.includes('infra')) return '🏗️';
        return '📦';
      }

      // Derive the package tier from a product title
      function pkgFromTitle(title) {
        const t = (title || '').toLowerCase();
        if (t.includes('premium')) return { pkg: 'premium', label: 'Premium Plan' };
        if (t.includes('advanc')) return { pkg: 'advance', label: 'Advance Plan' };
        if (t.includes('basic')) return { pkg: 'basic', label: 'Basic Plan' };
        return { pkg: 'basic', label: 'Standard' };
      }

      // Sensible default quantity based on item type
      function defaultQtyFor(title) {
        const t = (title || '').toLowerCase();
        if (t.includes('lab') && !t.includes('kit')) return 1;      // shared lab resource
        if (t.includes('consumable')) return 4;
        if (t.includes('mandatory') || t.includes('equipment')) return 1;
        if (t.includes('kit')) return 4;
        return 1;
      }

      // Render the category filter pills from the live categories
      function renderCategoryPills() {
        const bar = document.getElementById('psCatFilterBar');
        if (!bar) return;
        // keep the "Filter by:" label + the "All Components" pill, drop the rest
        bar.querySelectorAll('.vl-ps-pill:not([data-cat-filter="all"])').forEach(b => b.remove());
        catalogCategories.forEach(c => {
          const btn = document.createElement('button');
          btn.type = 'button';
          btn.className = 'vl-ps-pill';
          btn.setAttribute('data-cat-filter', c.key);
          btn.textContent = c.icon + ' ' + c.label;
          btn.onclick = function () { setCategoryFilter(c.key, btn); };
          bar.appendChild(btn);
        });
      }

      // Build the advisor catalog from the components of the "skillvation-lab" bundle.
      // Only the categories/products that belong to this bundle are shown — the advisor
      // grows automatically as components are added to the bundle in admin.
      function buildCatalogFromShop() {
        const BASE = '<?= rtrim(env("APP_URL"), "/") ?>/club-shop';

        return fetch(BASE + '/api/products/slug/cbse-composite-skill-lab-basic-68-1793453049')
          .then(r => r.ok ? r.json() : null)
          .then(res => {
            const comps = (res && res.data && Array.isArray(res.data.bundle_components))
              ? res.data.bundle_components : [];

            const catalog = [];
            const usedCatKeys = {}; // catKey -> {key,label,icon}
            const catOrder = [];    // preserve first-seen category order

            comps.forEach(c => {
              const price = Number(
                (c.unit_price && Number(c.unit_price) > 0) ? c.unit_price :
                (c.price_override && Number(c.price_override) > 0 ? c.price_override : 0)
              ) || 0;
              if (price <= 0) return;

              const catName = c.category_name || 'General';
              const catId   = (c.category_id != null && c.category_id !== '') ? c.category_id : ('x_' + catName);
              const catKey  = 'cat_' + catId;
              const tier    = pkgFromTitle(c.title);
              const qty     = (c.required_quantity && Number(c.required_quantity) > 0)
                ? Number(c.required_quantity) : defaultQtyFor(c.title);

              catalog.push({
                id: 'comp_' + (c.id || c.component_product_id),
                real_id: Number(c.component_product_id) || null,
                comp_id: c.id || null,
                title: c.title || ('Product #' + c.component_product_id),
                desc: 'Skillvation Lab Component · ' + catName + (c.sku ? (' · SKU: ' + c.sku) : ''),
                pkg: tier.pkg,
                pkgLabel: tier.label,
                category: catKey,
                catLabel: catName,
                real_category: catName,
                price: price,
                defaultQty: qty,
                priority: tier.pkg === 'basic' ? 1 : (tier.pkg === 'advance' ? 2 : 3),
                icon: 'fa-cube',
                grades: 'Grades VI–XII',
                capacity: (c.title || '').toLowerCase().includes('kit') ? '4–8 Students / Group' : 'Lab Shared Resource',
                image: c.image_small || c.image_default || '',
                url: ''
              });

              if (!usedCatKeys[catKey]) {
                usedCatKeys[catKey] = { key: catKey, label: catName, icon: catIconFor(catName) };
                catOrder.push(catKey);
              }
            });

            masterCatalog = catalog;
            catalogCategories = catOrder.map(k => usedCatKeys[k]);

            renderCategoryPills();
            return masterCatalog;
          })
          .catch(() => { masterCatalog = []; renderCategoryPills(); return []; });
      }


      // Selected items state: { [id]: { qty: Number, item: Object } }
      let selectedProducts = {};
      let activePkgFilter  = 'all';
      let activeCatFilter  = 'all';
      let searchQuery      = '';

      // Initialize default selection based on current growth tier
      function initDefaultProducts() {
        selectedProducts = {};
        autoSuggestProductsForBudget(false);
      }

      // Filter handling
      window.setPackageFilter = function (pkg, btn) {
        activePkgFilter = pkg;
        document.querySelectorAll('[data-pkg-filter]').forEach(b => b.classList.remove('active'));
        if (btn) btn.classList.add('active');
        renderProductCatalog();
        renderSmartSuggestions();
      };

      window.setCategoryFilter = function (cat, btn) {
        activeCatFilter = cat;
        document.querySelectorAll('[data-cat-filter]').forEach(b => b.classList.remove('active'));
        if (btn) btn.classList.add('active');

        // Update category suggest button label
        const btnLabel = document.getElementById('psCatSuggestBtnLabel');
        if (btnLabel) {
          const names = {
            'all': 'Suggest for Current Focus',
            'life': 'Suggest Form 1 (Life Forms)',
            'machines': 'Suggest Form 2 (Machines/IoT)',
            'digital': 'Suggest Form 3 (Human Services)',
            'infra': 'Suggest Infrastructure'
          };
          btnLabel.textContent = names[cat] || 'Suggest for Current Category';
        }

        renderProductCatalog();
        renderSmartSuggestions();
      };

      window.filterProductCatalog = function () {
        const input = document.getElementById('psSearchInput');
        searchQuery = input ? input.value.trim().toLowerCase() : '';
        renderProductCatalog();
      };

      // Intelligent Auto-Suggest for the CURRENT ACTIVE category from our real product list
      window.autoSuggestForActiveCategory = function () {
        const targetBudgetRs = state.budget * 100000;
        const cat = activeCatFilter === 'all' ? 'machines' : activeCatFilter;

        // Find candidate items in this category that are not yet selected
        const unselected = masterCatalog.filter(p => p.category === cat && !selectedProducts[p.id]);
        unselected.sort((a, b) => (a.priority || 2) - (b.priority || 2));

        let addedCount = 0;
        for (const item of unselected) {
          const currentTotal = calculateCurrentTotal();
          const itemCost = item.price * (item.defaultQty || 1);
          if (currentTotal + itemCost <= targetBudgetRs) {
            selectedProducts[item.id] = { qty: item.defaultQty || 1, item: item };
            addedCount++;
          }
        }

        renderProductCatalog();
        updateProductSelectionIntelligence();

        const shelf = document.getElementById('psSmartShelf');
        if (shelf) {
          shelf.style.animation = 'none';
          void shelf.offsetWidth;
          shelf.style.animation = 'cbSlideUp 0.35s ease';
        }
      };

      // Quick-add from smart suggestion shelf
      window.addSuggestedProduct = function (id) {
        const item = masterCatalog.find(p => p.id === id);
        if (item) {
          if (!selectedProducts[id]) {
            selectedProducts[id] = { qty: item.defaultQty || 1, item: item };
          } else {
            selectedProducts[id].qty += 1;
          }
          renderProductCatalog();
          updateProductSelectionIntelligence();
        }
      };

      // Dynamic AI Smart Suggestion Shelf using official products
      function renderSmartSuggestions() {
        const shelf = document.getElementById('psSmartShelf');
        const cardsGrid = document.getElementById('psShelfCardsGrid');
        const catTitle = document.getElementById('psShelfCategoryTitle');
        const budgetHint = document.getElementById('psShelfBudgetHint');
        if (!shelf || !cardsGrid) return;

        const targetBudgetRs = state.budget * 100000;
        const currentTotal = calculateCurrentTotal();
        const headroom = targetBudgetRs - currentTotal;

        const catNames = {
          'all': 'All Packages & Domains',
          'life': 'Form 1: Life Forms & Agri',
          'machines': 'Form 2: Machines, Robotics & IoT',
          'digital': 'Form 3: Human Services & Vocational',
          'infra': 'Infrastructure & Equipment'
        };

        if (catTitle) {
          catTitle.textContent = (activeCatFilter === 'all')
            ? `AI Recommendations for ${catNames['all']} (₹${state.budget.toFixed(2)}L Budget)`
            : `AI Recommendations for ${catNames[activeCatFilter] || activeCatFilter}`;
        }
        if (budgetHint) {
          budgetHint.textContent = headroom >= 0
            ? `₹${(headroom / 100000).toFixed(2)} Lakh headroom remaining`
            : `Over budget by ₹${(Math.abs(headroom) / 100000).toFixed(2)} Lakh`;
        }

        // Find candidate items that are not already selected
        let candidates = masterCatalog.filter(p => {
          if (selectedProducts[p.id]) return false;
          if (activePkgFilter !== 'all' && p.pkg !== activePkgFilter) return false;
          if (activeCatFilter !== 'all' && p.category !== activeCatFilter) return false;
          return true;
        });

        // If specific filter returned no candidates, pull from general pool
        if (candidates.length === 0) {
          candidates = masterCatalog.filter(p => !selectedProducts[p.id]);
        }

        // Prioritize items that fit cleanly within available headroom
        candidates.sort((a, b) => {
          const costA = a.price * (a.defaultQty || 1);
          const costB = b.price * (b.defaultQty || 1);
          const fitsA = costA <= headroom ? 1 : 0;
          const fitsB = costB <= headroom ? 1 : 0;
          if (fitsA !== fitsB) return fitsB - fitsA;
          return (a.priority || 2) - (b.priority || 2);
        });

        const top3 = candidates.slice(0, 3);
        if (top3.length === 0) {
          cardsGrid.innerHTML = `
            <div style="grid-column:1/-1;padding:16px;text-align:center;color:#64748b;font-size:0.88rem;">
              ✨ All products in this filter are currently included in your custom setup!
            </div>
          `;
          return;
        }

        let html = '';
        top3.forEach(item => {
          const cost = item.price * (item.defaultQty || 1);
          const fits = cost <= headroom;
          const tagBg = item.pkg === 'premium' ? '#fdf2f8' : (item.pkg === 'advance' ? '#eff6ff' : '#f0fdf4');
          const tagColor = item.pkg === 'premium' ? '#be185d' : (item.pkg === 'advance' ? '#1d4ed8' : '#15803d');

          html += `
            <div class="vl-shelf-card">
              <div class="vl-shelf-card-top">
                <span class="vl-shelf-card-pkg" style="background:${tagBg};color:${tagColor};">${item.pkgLabel}</span>
                <span class="vl-shelf-card-cat">${item.catLabel}</span>
              </div>
              <div class="vl-shelf-card-title">${item.title}</div>
              <div class="vl-shelf-card-desc">${item.desc}</div>
              <div class="vl-shelf-card-bottom">
                <div>
                  <div class="vl-shelf-card-price">₹${item.price.toLocaleString('en-IN')} <span style="font-size:0.75rem;font-weight:600;color:#64748b;">× ${item.defaultQty || 1}</span></div>
                  <div style="font-size:0.75rem;color:${fits ? '#059669' : '#dc2626'};font-weight:700;">
                    ${fits ? '✓ Fits in Budget' : '+ Adds ₹' + (cost / 100000).toFixed(2) + 'L'}
                  </div>
                </div>
                <button type="button" class="vl-shelf-card-btn" onclick="addSuggestedProduct('${item.id}')">
                  <i class="fa-solid fa-plus"></i> Add
                </button>
              </div>
            </div>
          `;
        });

        cardsGrid.innerHTML = html;
      }

      // Add all 3 suggested products
      window.addAllSmartSuggestions = function () {
        const targetBudgetRs = state.budget * 100000;
        const currentTotal = calculateCurrentTotal();
        const headroom = targetBudgetRs - currentTotal;

        const candidates = masterCatalog.filter(p => !selectedProducts[p.id]);
        candidates.sort((a, b) => {
          const costA = a.price * (a.defaultQty || 1);
          const costB = b.price * (b.defaultQty || 1);
          const fitsA = costA <= headroom ? 1 : 0;
          const fitsB = costB <= headroom ? 1 : 0;
          if (fitsA !== fitsB) return fitsB - fitsA;
          return (a.priority || 2) - (b.priority || 2);
        });

        const top3 = candidates.slice(0, 3);
        top3.forEach(item => {
          if (!selectedProducts[item.id]) {
            selectedProducts[item.id] = { qty: item.defaultQty || 1, item: item };
          }
        });

        renderProductCatalog();
        updateProductSelectionIntelligence();
      };

      // Select specific package preset as foundation
      window.selectPackagePreset = function (pkg) {
        selectedProducts = {};
        const items = masterCatalog.filter(p => p.pkg === pkg);
        for (const item of items) {
          selectedProducts[item.id] = { qty: item.defaultQty || 1, item: item };
        }
        renderProductCatalog();
        updateProductSelectionIntelligence();
      };

      // Select specific single product
      window.selectSingleProduct = function (id) {
        if (selectedProducts[id]) {
          delete selectedProducts[id];
        } else {
          const item = masterCatalog.find(p => p.id === id);
          if (item) {
            selectedProducts[id] = { qty: item.defaultQty || 1, item: item };
          }
        }
        renderProductCatalog();
        updateProductSelectionIntelligence();
      };

      // Toggle a product card's selected state (used by the product grid onclick)
      window.toggleProductSelection = function (id) {
        window.selectSingleProduct(id);
      };

      // Adjust quantity
      window.changeProductQty = function (e, id, delta) {
        e.stopPropagation();
        if (!selectedProducts[id]) {
          const item = masterCatalog.find(p => p.id === id);
          if (item) selectedProducts[id] = { qty: Math.max(1, delta), item: item };
        } else {
          const newQty = selectedProducts[id].qty + delta;
          if (newQty <= 0) {
            delete selectedProducts[id];
          } else {
            selectedProducts[id].qty = newQty;
          }
        }
        renderProductCatalog();
        updateProductSelectionIntelligence();
      };

      window.clearSelectedProducts = function () {
        selectedProducts = {};
        renderProductCatalog();
        updateProductSelectionIntelligence();
      };

      // Intelligent Auto-Suggest Algorithm across all Packages using our REAL product catalog
      window.autoSuggestProductsForBudget = function (animate = true) {
        const targetBudgetRs = state.budget * 100000;
        selectedProducts = {};

        // Determine target package tier based on budget & category
        let targetTier = 'basic';
        if (state.budget > 4.0 && state.budget <= 8.5) {
          targetTier = 'advance';
        } else if (state.budget > 8.5) {
          targetTier = 'premium';
        }

        // Determine student scaling for kit quantities
        let kitQty = 4;
        if (state.students < 150) kitQty = 2;
        else if (state.students > 500) kitQty = 6;

        // Core CBSE skill domains in our official product line
        const coreCurriculumTitles = [
          'Agriculture & Gardening',
          'ECE (Electronics & Communication)',
          'Design Thinking + 3D Printer',
          'Healthcare',
          'Makers Tools',
          'Food Production (Baking & Kitchen Skills)',
          'Beauty & Wellness',
          'Pottery',
          'Apparels'
        ];

        // 1. Mandatory Core Infrastructure Equipment
        let infraItem = null;
        if (targetTier === 'basic') {
          infraItem = masterCatalog.find(p => p.title.includes('Mandatory Basic Lab Equipment'));
        } else if (targetTier === 'advance') {
          infraItem = masterCatalog.find(p => p.title.includes('Mandotory Advanced Lab Equipments'));
        } else {
          infraItem = masterCatalog.find(p => p.title.includes('Mandotory Premium Lab Equipments'));
        }
        if (infraItem && infraItem.price <= targetBudgetRs * 0.45) {
          selectedProducts[infraItem.id] = { qty: 1, item: infraItem };
        }

        // 2. Add primary curriculum kits for each domain
        coreCurriculumTitles.forEach(domain => {
          let kit = masterCatalog.find(p => p.pkg === targetTier && p.title.includes(domain) && p.title.includes('Kit'));
          if (!kit && targetTier === 'premium') {
            kit = masterCatalog.find(p => p.pkg === 'advance' && p.title.includes(domain) && p.title.includes('Kit'));
          }
          if (!kit) {
            kit = masterCatalog.find(p => p.pkg === 'basic' && p.title.includes(domain) && p.title.includes('Kit'));
          }

          if (kit) {
            const currentTotal = calculateCurrentTotal();
            const kitCost = kit.price * kitQty;
            if (currentTotal + kitCost <= targetBudgetRs) {
              selectedProducts[kit.id] = { qty: kitQty, item: kit };
            } else if (currentTotal + (kit.price * 2) <= targetBudgetRs) {
              selectedProducts[kit.id] = { qty: 2, item: kit };
            } else if (currentTotal + kit.price <= targetBudgetRs) {
              selectedProducts[kit.id] = { qty: 1, item: kit };
            }
          }
        });

        // 3. Add corresponding consumables for selected kits
        for (const selId in { ...selectedProducts }) {
          const selItem = selectedProducts[selId].item;
          const domain = coreCurriculumTitles.find(d => selItem.title.includes(d));
          if (domain) {
            const consumable = masterCatalog.find(p => 
              p.pkg === selItem.pkg && 
              p.title.includes(domain) && 
              (p.title.includes('Consumable') || p.title.includes('consumable')) &&
              !selectedProducts[p.id]
            );
            if (consumable) {
              const currentTotal = calculateCurrentTotal();
              const cCost = consumable.price * selectedProducts[selId].qty;
              if (currentTotal + cCost <= targetBudgetRs) {
                selectedProducts[consumable.id] = { qty: selectedProducts[selId].qty, item: consumable };
              }
            }
          }
        }

        // 4. Fill remaining headroom intelligently with lab setups and curriculum modules up to ~95%
        const remainingCandidates = masterCatalog.filter(p => !selectedProducts[p.id]);
        remainingCandidates.sort((a, b) => {
          const tierRank = { 'premium': 3, 'advance': 2, 'basic': 1 };
          const targetRank = tierRank[targetTier];
          const diffA = Math.abs(tierRank[a.pkg] - targetRank);
          const diffB = Math.abs(tierRank[b.pkg] - targetRank);
          if (diffA !== diffB) return diffA - diffB;
          return (a.price * (a.defaultQty || 1)) - (b.price * (b.defaultQty || 1));
        });

        for (const cand of remainingCandidates) {
          const currentTotal = calculateCurrentTotal();
          const itemCost = cand.price * (cand.defaultQty || 1);
          if (currentTotal + itemCost <= targetBudgetRs * 0.98) {
            selectedProducts[cand.id] = { qty: cand.defaultQty || 1, item: cand };
          }
        }

        renderProductCatalog();
        updateProductSelectionIntelligence();

        if (animate) {
          const intelBox = document.querySelector('.vl-ps-intel-box');
          if (intelBox) {
            intelBox.style.animation = 'none';
            void intelBox.offsetWidth;
            intelBox.style.animation = 'cbSlideUp 0.35s ease';
          }
        }
      };

      function calculateCurrentTotal() {
        let total = 0;
        for (const id in selectedProducts) {
          total += selectedProducts[id].qty * selectedProducts[id].item.price;
        }
        return total;
      }

      // Render product cards with intelligent tags & package origins
      function renderProductCatalog() {
        const grid = document.getElementById('psProductsGrid');
        if (!grid) return;

        const targetBudgetRs = state.budget * 100000;
        const currentTotal = calculateCurrentTotal();
        const headroom = targetBudgetRs - currentTotal;

        const filtered = masterCatalog.filter(p => {
          // Package filter
          if (activePkgFilter !== 'all' && p.pkg !== activePkgFilter) return false;
          // Category filter
          if (activeCatFilter !== 'all' && p.category !== activeCatFilter) return false;
          // Search query
          if (searchQuery) {
            const haystack = (p.title + ' ' + p.desc + ' ' + p.catLabel + ' ' + p.pkgLabel).toLowerCase();
            if (!haystack.includes(searchQuery)) return false;
          }
          return true;
        });

        if (filtered.length === 0) {
          grid.innerHTML = '<div style="grid-column:1/-1;padding:40px;text-align:center;color:#94a3b8;font-size:1rem;">'
            + '<i class="fa-solid fa-box-open" style="font-size:32px;margin-bottom:10px;display:block;"></i>'
            + 'No products found matching your search and filter criteria. Try choosing "All Packages" or "All Categories".'
            + '</div>';
          return;
        }

        let html = '';
        filtered.forEach(p => {
          const isSelected = !!selectedProducts[p.id];
          const qty = isSelected ? selectedProducts[p.id].qty : p.defaultQty;
          const cost = p.price * p.defaultQty;
          const isAiSuggested = !isSelected && cost <= headroom && headroom > 0;

          html += `
            <div class="vl-ps-card ${isSelected ? 'selected' : ''} ${isAiSuggested ? 'ai-suggested' : ''}" onclick="toggleProductSelection('${p.id}')">
              <div>
                <div class="vl-ps-card-top">
                  <div class="vl-ps-check-wrap">
                    <div class="vl-ps-checkbox">✓</div>
                  </div>
                  <div class="vl-ps-card-info">
                    <div class="vl-ps-badge-row">
                      <span class="vl-ps-pkg-badge ${p.pkg}">${p.pkgLabel}</span>
                      <span class="vl-ps-cat-badge">${p.catLabel}</span>
                      <span class="vl-ps-grade-badge"><i class="fa-solid fa-graduation-cap" style="font-size:9px;margin-right:3px;"></i>${p.grades || 'All Grades'}</span>
                      <span class="vl-ps-capacity-badge"><i class="fa-solid fa-users" style="font-size:9px;margin-right:3px;"></i>${p.capacity || 'Group of 2–4'}</span>
                      ${isAiSuggested ? '<span class="vl-ps-ai-badge">★ AI Best Fit</span>' : ''}
                    </div>
                    <div class="vl-ps-card-title">${p.title}</div>
                    <div class="vl-ps-card-desc">${p.desc}</div>
                  </div>
                </div>
              </div>

              <div class="vl-ps-card-bottom" onclick="event.stopPropagation()">
                <div>
                  <div class="vl-ps-card-price">₹${p.price.toLocaleString('en-IN')}</div>
                  <div style="font-size:0.75rem;color:#94a3b8;font-weight:600;">Unit Price</div>
                </div>

                ${isSelected ? `
                  <div class="vl-ps-qty-stepper">
                    <button type="button" class="vl-ps-qty-btn" onclick="changeProductQty(event, '${p.id}', -1)" title="Decrease quantity">−</button>
                    <span class="vl-ps-qty-val">${qty}</span>
                    <button type="button" class="vl-ps-qty-btn" onclick="changeProductQty(event, '${p.id}', 1)" title="Increase quantity">+</button>
                  </div>
                ` : `
                  <button type="button" class="vl-ps-shelf-add-btn" onclick="toggleProductSelection('${p.id}')" style="padding:6px 12px;font-size:0.8rem;">
                    + Select
                  </button>
                `}
              </div>
            </div>
          `;
        });

        grid.innerHTML = html;
      }

      // Update Intelligence bar, Category allocations, & CBSE breakdown
      function updateProductSelectionIntelligence() {
        const targetBudgetRs = state.budget * 100000;
        const total = calculateCurrentTotal();
        const diff = targetBudgetRs - total;
        const count = Object.keys(selectedProducts).length;
        const perStudent = Math.round(total / (state.students || 1));

        // Format rupees
        const fmtTotal = '₹' + (total / 100000).toFixed(2) + ' L';
        const fmtTarget = '₹' + state.budget.toFixed(2) + ' L';
        
        // Update labels
        const targetEl = document.getElementById('psTargetBudget');
        if (targetEl) targetEl.textContent = fmtTarget;

        const totalEl = document.getElementById('psSelectedTotal');
        if (totalEl) totalEl.textContent = fmtTotal;

        const countEl = document.getElementById('psSelectedCount');
        if (countEl) countEl.textContent = `${count} Products`;

        const remEl = document.getElementById('psRemainingBudget');
        if (remEl) {
          if (diff >= 0) {
            remEl.textContent = '+₹' + (diff / 100000).toFixed(2) + ' L';
            remEl.style.color = '#059669';
          } else {
            remEl.textContent = '-₹' + (Math.abs(diff) / 100000).toFixed(2) + ' L';
            remEl.style.color = '#dc2626';
          }
        }

        // Progress bar
        const fillEl = document.getElementById('psProgressFill');
        if (fillEl) {
          const pct = Math.min(100, Math.round((total / targetBudgetRs) * 100));
          fillEl.style.width = pct + '%';
          fillEl.classList.remove('warning', 'over');
          if (total > targetBudgetRs) {
            fillEl.classList.add('over');
          } else if (pct >= 90) {
            fillEl.classList.add('warning');
          }
        }

        // Feedback message
        const msgEl = document.getElementById('psFeedbackMsg');
        const textEl = document.getElementById('psFeedbackText');
        if (msgEl && textEl) {
          msgEl.classList.remove('safe', 'warning', 'danger');
          if (count === 0) {
            msgEl.classList.add('safe');
            textEl.textContent = 'Click "Auto-Suggest Best Mix" or check individual products from any package to build your lab.';
          } else if (diff < 0) {
            msgEl.classList.add('danger');
            textEl.textContent = `⚠️ Over Budget by ₹${Math.abs(Math.round(diff)).toLocaleString('en-IN')}! Trim optional items or click "Auto-Suggest Best Mix" to re-balance.`;
          } else if (diff <= targetBudgetRs * 0.1) {
            msgEl.classList.add('safe');
            textEl.textContent = `🎯 Excellent Fit: ${( (total/targetBudgetRs)*100 ).toFixed(0)}% budget utilized. Balanced across mandatory CBSE categories with ₹${Math.round(diff).toLocaleString('en-IN')} buffer.`;
          } else {
            msgEl.classList.add('warning');
            textEl.textContent = `💡 Available Headroom: You have ₹${(diff / 100000).toFixed(2)} Lakh remaining. You can add more kits, workstations, or advanced AI modules.`;
          }
        }

        // CBSE Form balance counters and spend calculations
        let form1Count = 0, form2Count = 0, form3Count = 0, infraCount = 0;
        let form1Spend = 0, form2Spend = 0, form3Spend = 0, infraSpend = 0;
        let pkgBasicCount = 0, pkgAdvanceCount = 0, pkgPremiumCount = 0;

        for (const id in selectedProducts) {
          const p = selectedProducts[id];
          const lineCost = p.qty * p.item.price;

          if (p.item.category === 'life') {
            form1Count += p.qty;
            form1Spend += lineCost;
          } else if (p.item.category === 'machines') {
            form2Count += p.qty;
            form2Spend += lineCost;
          } else if (p.item.category === 'digital') {
            form3Count += p.qty;
            form3Spend += lineCost;
          } else {
            infraCount += p.qty;
            infraSpend += lineCost;
          }

          if (p.item.pkg === 'basic') pkgBasicCount += p.qty;
          else if (p.item.pkg === 'advance') pkgAdvanceCount += p.qty;
          else if (p.item.pkg === 'premium') pkgPremiumCount += p.qty;
        }

        // CBSE pill status
        const pill1 = document.getElementById('psPillForm1');
        if (pill1) {
          pill1.textContent = `Form 1: Life Forms (${form1Count})`;
          pill1.classList.toggle('active', form1Count > 0);
        }
        const pill2 = document.getElementById('psPillForm2');
        if (pill2) {
          pill2.textContent = `Form 2: Machines/IoT (${form2Count})`;
          pill2.classList.toggle('active', form2Count > 0);
        }
        const pill3 = document.getElementById('psPillForm3');
        if (pill3) {
          pill3.textContent = `Form 3: Digital/AI (${form3Count})`;
          pill3.classList.toggle('active', form3Count > 0);
        }
        const pillInfra = document.getElementById('psPillInfra');
        if (pillInfra) {
          pillInfra.textContent = `Infra & Lab (${infraCount})`;
          pillInfra.classList.toggle('active', infraCount > 0);
        }

        // Category Allocation Cards Breakdown
        const f1Pct = total > 0 ? Math.min(100, Math.round((form1Spend / total) * 100)) : 0;
        const f2Pct = total > 0 ? Math.min(100, Math.round((form2Spend / total) * 100)) : 0;
        const f3Pct = total > 0 ? Math.min(100, Math.round((form3Spend / total) * 100)) : 0;
        const infPct = total > 0 ? Math.min(100, Math.round((infraSpend / total) * 100)) : 0;

        const valF1 = document.getElementById('allocValForm1');
        const fillF1 = document.getElementById('allocFillForm1');
        const pillF1 = document.getElementById('allocPillForm1');
        if (valF1) valF1.innerHTML = `₹${(form1Spend/1000).toFixed(0)}k <span style="font-size:0.72rem;color:#94a3b8;font-weight:500;">(${f1Pct}%)</span>`;
        if (fillF1) fillF1.style.width = f1Pct + '%';
        if (pillF1) pillF1.textContent = `${form1Count} items`;

        const valF2 = document.getElementById('allocValForm2');
        const fillF2 = document.getElementById('allocFillForm2');
        const pillF2 = document.getElementById('allocPillForm2');
        if (valF2) valF2.innerHTML = `₹${(form2Spend/1000).toFixed(0)}k <span style="font-size:0.72rem;color:#94a3b8;font-weight:500;">(${f2Pct}%)</span>`;
        if (fillF2) fillF2.style.width = f2Pct + '%';
        if (pillF2) pillF2.textContent = `${form2Count} items`;

        const valF3 = document.getElementById('allocValForm3');
        const fillF3 = document.getElementById('allocFillForm3');
        const pillF3 = document.getElementById('allocPillForm3');
        if (valF3) valF3.innerHTML = `₹${(form3Spend/1000).toFixed(0)}k <span style="font-size:0.72rem;color:#94a3b8;font-weight:500;">(${f3Pct}%)</span>`;
        if (fillF3) fillF3.style.width = f3Pct + '%';
        if (pillF3) pillF3.textContent = `${form3Count} items`;

        const valInf = document.getElementById('allocValInfra');
        const fillInf = document.getElementById('allocFillInfra');
        const pillInf = document.getElementById('allocPillInfra');
        if (valInf) valInf.innerHTML = `₹${(infraSpend/1000).toFixed(0)}k <span style="font-size:0.72rem;color:#94a3b8;font-weight:500;">(${infPct}%)</span>`;
        if (fillInf) fillInf.style.width = infPct + '%';
        if (pillInf) pillInf.textContent = `${infraCount} items`;

        // Package tabs live count badges
        const bAll = document.getElementById('badgePkgAll');
        if (bAll) bAll.textContent = masterCatalog.length;
        const bBasic = document.getElementById('badgePkgBasic');
        if (bBasic) bBasic.textContent = pkgBasicCount > 0 ? `${pkgBasicCount} in pack` : '0';
        const bAdv = document.getElementById('badgePkgAdvance');
        if (bAdv) bAdv.textContent = pkgAdvanceCount > 0 ? `${pkgAdvanceCount} in pack` : '0';
        const bPrem = document.getElementById('badgePkgPremium');
        if (bPrem) bPrem.textContent = pkgPremiumCount > 0 ? `${pkgPremiumCount} in pack` : '0';

        // Bottom Summary Bar
        const barTotal = document.getElementById('psBarTotal');
        if (barTotal) barTotal.textContent = fmtTotal;

        const barPerStudent = document.getElementById('psBarPerStudent');
        if (barPerStudent) barPerStudent.textContent = `₹${perStudent.toLocaleString('en-IN')} / student`;

        const barStudentCount = document.getElementById('psBarStudentCount');
        if (barStudentCount) barStudentCount.textContent = state.students;

        const barItemCount = document.getElementById('psBarItemCount');
        if (barItemCount) barItemCount.textContent = `${count} Products Selected`;

        // Update Hidden form payload for proposal modal
        const selectedList = [];
        for (const id in selectedProducts) {
          const p = selectedProducts[id];
          selectedList.push({
            id: id,
            title: p.item.title,
            pkg: p.item.pkgLabel,
            category: p.item.catLabel,
            unit_price: p.item.price,
            qty: p.qty,
            subtotal: p.item.price * p.qty
          });
        }

        const cpFormQuotation = document.getElementById('cpFormQuotation');
        if (cpFormQuotation) {
          const qData = {
            budget_lakhs: state.budget,
            target_budget_rs: targetBudgetRs,
            selected_total_rs: total,
            budget_variance_rs: diff,
            student_count: state.students,
            cost_per_student: perStudent,
            cbse_compliance: {
              form1_life_forms_qty: form1Count,
              form2_machines_iot_qty: form2Count,
              form3_digital_ai_qty: form3Count,
              infra_qty: infraCount,
              is_100_percent_compliant: form1Count > 0 && form2Count > 0 && form3Count > 0 && infraCount > 0
            },
            selected_components: selectedList
          };
          cpFormQuotation.value = JSON.stringify(qData);
        }

        const cpFormMessage = document.getElementById('cpFormMessage');
        if (cpFormMessage) {
          let msgText = `Custom Composite Lab Quotation Request:
          Target Budget: ₹${state.budget.toFixed(2)} Lakh
          Selected Items Total: ₹${(total / 100000).toFixed(2)} Lakh (${count} Products)
          Student Cohort: ${state.students} (₹${perStudent}/student/yr)
          CBSE Coverage: Form 1 (${form1Count} items), Form 2 (${form2Count} items), Form 3 (${form3Count} items), Infra (${infraCount} items)

          Selected Bill of Materials:
          `;
          selectedList.forEach((it, idx) => {
            msgText += `${idx + 1}. [${it.pkg}] ${it.title} × ${it.qty} = ₹${it.subtotal.toLocaleString('en-IN')}\n`;
          });
          cpFormMessage.value = msgText;
        }

        const modalSummaryTitle = document.getElementById('modalSummaryTitle');
        if (modalSummaryTitle) {
          modalSummaryTitle.textContent = `Custom Package (${count} Products · ₹${(total/100000).toFixed(2)}L · ${state.students} Students)`;
        }

        const modalSummaryCost = document.getElementById('modalSummaryCost');
        if (modalSummaryCost) {
          modalSummaryCost.textContent = `₹${perStudent.toLocaleString('en-IN')} / student`;
        }

        // Dynamically update smart suggestion shelf
        renderSmartSuggestions();
      }

      // Live shop background hydration
            // Live shop background sync (verifies pricing / status without adding out-of-scope items)
      function hydrateFromLiveShop() {
        const BASE = '<?= rtrim(env("APP_URL"), "/") ?>/club-shop';
        Promise.all([
          fetch(BASE + '/api/products/slug/cbse-composite-skill-lab-basic-68-1793453049').then(r => r.ok ? r.json() : null).catch(() => null)
        ]).then(([basicRes, advRes, premRes]) => {
          let updated = 0;
          const syncPrices = (res) => {
            if (!res || !res.data || !Array.isArray(res.data.bundle_components)) return;
            res.data.bundle_components.forEach(c => {
              const matched = masterCatalog.find(m => m.title.trim().toLowerCase() === (c.title || '').trim().toLowerCase());
              if (matched && c.unit_price) {
                matched.price = Number(c.unit_price);
                if (c.required_quantity) matched.defaultQty = Number(c.required_quantity);
                updated++;
              }
            });
          };
          syncPrices(basicRes);
          syncPrices(advRes);
          syncPrices(premRes);
          if (updated > 0) {
            renderProductCatalog();
            updateProductSelectionIntelligence();
          }
        }).catch(() => {});
      }

      @if(($setting->lab_customization_status ?? 'active') == 'active')
      // Build the product catalog from the live shop, THEN initialize the advisor.
      buildCatalogFromShop().then(function () {
        initDefaultProducts();
        updateRecommendation();
      });
      @endif
    }());

</script>
@endpush
