<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
  <title>Hello Reviews | Real Voices. Smarter Choices.</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <style>
    :root {
      --bg: #f6f5fb; --card: #fff; --soft: #f0edfa; --ink: #211e3b;
      --muted: #77738f; --line: #e9e6f2; --purple: #7057e8;
      --green: #16845b; --red: #c34f61; --gold: #f4b942;
      --shadow-sm: 0 4px 12px rgba(48,38,109,0.05);
      --shadow-md: 0 15px 35px rgba(48,38,109,0.08);
    }
    body.dark {
      --bg: #12111f; --card: #1d1b30; --soft: #292640; --ink: #f4f1ff;
      --muted: #aaa5c2; --line: #35314c; --green: #69d6a6;
      --red: #ff8994; --gold: #ffd071;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      background: var(--bg); color: var(--ink); font-family: "DM Sans", sans-serif;
      line-height: 1.6; transition: background 0.2s, color 0.2s;
      -webkit-tap-highlight-color: transparent;
    }
    button, input, select, textarea { font: inherit; }
    button { cursor: pointer; touch-action: manipulation; }
    .container { width: min(1160px, calc(100% - 24px)); margin: auto; padding: 0 2px; }

    nav {
      min-height: 70px; display: flex; align-items: center; justify-content: space-between;
      flex-wrap: wrap; gap: 8px; padding: 8px 0;
    }
    .logo { font: 800 1.3rem Manrope, sans-serif; letter-spacing: -0.5px; display: flex; align-items: center; }
    .logo span { color: var(--purple); }
    .logo i { color: white; background: var(--purple); padding: 8px; border-radius: 12px; margin-right: 6px; font-size: 1rem; }
    .nav-actions { display: flex; gap: 8px; align-items: center; }
    .btn {
      border: 0; background: var(--purple); color: white; padding: 10px 16px;
      border-radius: 12px; font-weight: 700; font-size: 0.9rem;
      transition: background 0.2s; display: inline-flex; align-items: center;
      gap: 6px; white-space: nowrap;
    }
    .btn:hover { background: #5138c8; }
    .btn:disabled { opacity: 0.6; cursor: not-allowed; }
    .icon-btn {
      width: 42px; height: 42px; border: 1px solid var(--line); border-radius: 12px;
      background: var(--card); color: var(--ink); display: grid; place-items: center; font-size: 1.2rem;
    }

    .hero {
      position: relative; overflow: hidden; padding: 45px 25px; border-radius: 24px;
      color: white;
      background: radial-gradient(circle at 90% 10%, #9a87ff, transparent 30%),
                  linear-gradient(120deg, #1c1a40, #5845b5);
      box-shadow: var(--shadow-md); margin-bottom: 24px;
    }
    .eyebrow {
      display: inline-block; border: 1px solid #ffffff55; padding: 5px 12px;
      border-radius: 30px; color: #eee9ff; font-size: 0.7rem;
      text-transform: uppercase; letter-spacing: 1.5px;
    }
    .hero h1 { font: 800 clamp(2.2rem, 7vw, 5rem)/1.1 Manrope; margin: 18px 0 12px; letter-spacing: -1.5px; }
    .hero h1 span { color: #c9c0ff; }
    .hero p { max-width: 550px; color: #e2def7; font-size: 0.95rem; }
    .hero-buttons { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 22px; }
    .hero .btn { background: white; color: #4935b5; }
    .hero .outline { background: #ffffff20; color: white; border: 1px solid #ffffff55; }
    .metrics { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 28px; }
    .metric {
      padding: 10px 14px; border: 1px solid #ffffff38; border-radius: 14px;
      background: #ffffff15; min-width: 130px; flex: 1 0 auto;
    }
    .metric strong { display: block; font: 800 1.1rem Manrope; }
    .metric small { color: #ddd7f5; font-size: 0.75rem; }

    .about { display: grid; grid-template-columns: 1.5fr 1fr; gap: 16px; margin: 20px 0 30px; }
    .panel {
      padding: 22px 20px; background: var(--card); border: 1px solid var(--line);
      border-radius: 20px; box-shadow: var(--shadow-sm);
    }
    .kicker { color: var(--purple); font-size: 0.7rem; font-weight: 800; letter-spacing: 1.5px; text-transform: uppercase; }
    .about h2, .section-title { font: 800 1.8rem Manrope; letter-spacing: -0.5px; margin: 6px 0; line-height: 1.2; }
    .about h2 span { color: var(--purple); }
    .about p { color: var(--muted); font-size: 0.9rem; }
    .stats { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; align-content: center; }
    .stat { display: flex; align-items: center; gap: 10px; }
    .stat i {
      background: var(--soft); color: var(--purple); padding: 10px; border-radius: 12px;
      font-size: 1rem; width: 42px; height: 42px; display: grid; place-items: center;
    }
    .stat strong { display: block; font: 800 1.1rem Manrope; line-height: 1.3; }
    .stat small { color: var(--muted); font-size: 0.7rem; }

    .section-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 10px; margin-bottom: 14px; flex-wrap: wrap; }
    .section-head p { color: var(--muted); font-size: 0.85rem; }
    .toolbar {
      padding: 16px 14px; background: var(--card); border: 1px solid var(--line);
      border-radius: 18px; margin-bottom: 16px; box-shadow: var(--shadow-sm);
    }
    .toolbar-top { display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; }
    .average { font-weight: 800; background: var(--ink); color: var(--card); padding: 3px 10px; border-radius: 7px; font-size: 0.85rem; }
    .stars { color: var(--gold); letter-spacing: 1px; }
    .controls { display: grid; grid-template-columns: 1.5fr 1fr 1fr; gap: 10px; margin-top: 14px; }
    .controls input, .controls select {
      width: 100%; height: 44px; padding: 0 12px; border: 1px solid var(--line);
      border-radius: 12px; background: var(--bg); color: var(--ink); font-size: 0.85rem;
    }
    .filters { display: flex; gap: 6px; flex-wrap: wrap; margin-top: 12px; align-items: center; }
    .pill {
      padding: 6px 12px; border: 1px solid var(--line); border-radius: 25px;
      background: var(--card); color: var(--muted); font-size: 0.75rem;
      font-weight: 600; transition: 0.1s;
    }
    .pill.active { background: var(--purple); color: white; border-color: var(--purple); }
    .results { display: flex; justify-content: space-between; color: var(--muted); font-size: 0.8rem; margin: 12px 2px; }
    .action { border: 0; background: none; color: var(--muted); font-size: 0.76rem; font-weight: 600; }
    .action:hover { color: var(--purple); }
    .action:disabled { opacity: 0.6; cursor: default; }

    .review-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
    .review {
      display: flex; flex-direction: column; padding: 16px; background: var(--card);
      border: 1px solid var(--line); border-radius: 18px; transition: 0.15s;
      box-shadow: var(--shadow-sm); position: relative;
    }
    .review:hover { transform: translateY(-3px); box-shadow: var(--shadow-md); }
    .person { display: flex; align-items: center; gap: 10px; }
    .avatar {
      width: 42px; height: 42px; display: grid; place-items: center;
      background: var(--soft); color: var(--purple); border-radius: 12px;
      font-weight: 800; font-size: 0.9rem; flex-shrink: 0;
    }
    .person-info { flex: 1; min-width: 0; }
    .person-info strong { display: block; font-size: 0.9rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .person-info small { color: var(--muted); font-size: 0.7rem; }
    .save { border: 0; background: none; color: var(--muted); font-size: 1.1rem; padding: 4px; }
    .save.saved { color: #e45e88; }
    .product {
      padding: 6px 10px; margin: 12px 0 8px; background: var(--soft);
      color: var(--purple); border-radius: 8px; font-size: 0.75rem;
      font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .rating { color: var(--gold); font-size: 0.85rem; letter-spacing: 1px; }
    .rating small { color: var(--muted); font-size: 0.7rem; margin-left: 4px; }
    .review h3 { font: 800 0.95rem Manrope; margin: 8px 0 4px; line-height: 1.3; }
    .review p { font-size: 0.82rem; color: var(--muted); line-height: 1.6; flex: 1; margin-bottom: 8px; }
    .review-footer {
      display: flex; justify-content: space-between; align-items: center;
      border-top: 1px solid var(--line); padding-top: 10px;
      font-size: 0.7rem; color: var(--muted);
    }
    .sentiment { padding: 3px 8px; border-radius: 20px; font-weight: 700; font-size: 0.7rem; }
    .positive { background: #e4f7ed; color: var(--green); }
    .critical { background: #fff0f1; color: var(--red); }
    .actions { display: flex; gap: 12px; margin-top: 10px; }
    .action i { margin-right: 3px; }

    .empty {
      text-align: center; padding: 40px 20px; background: var(--card);
      border-radius: 18px; color: var(--muted); display: none;
      border: 1px dashed var(--line);
    }
    .pagination { text-align: center; margin: 24px 0; }
    .page {
      padding: 7px 12px; border: 1px solid var(--line); border-radius: 9px;
      background: var(--card); color: var(--ink); margin: 2px;
      font-size: 0.8rem; min-width: 36px;
    }
    .page.active { background: var(--purple); color: white; border-color: var(--purple); }

    .cta {
      display: flex; justify-content: space-between; align-items: center;
      gap: 15px; padding: 22px 20px; margin: 30px 0 20px;
      background: var(--soft); border-radius: 20px; flex-wrap: wrap;
    }
    .cta h2 { font: 800 1.3rem Manrope; margin: 0; line-height: 1.3; }
    .cta p { margin: 4px 0; color: var(--muted); font-size: 0.85rem; }
    footer { text-align: center; padding: 20px 10px 30px; border-top: 1px solid var(--line); color: var(--muted); font-size: 0.75rem; }

    .modal-bg {
      display: none; position: fixed; inset: 0; background: #17142eaa;
      z-index: 100; align-items: center; justify-content: center;
      padding: 15px; backdrop-filter: blur(3px);
    }
    .modal-bg.open { display: flex; }
    .modal {
      width: min(540px, 100%); max-height: 90vh; overflow-y: auto;
      background: var(--card); border-radius: 22px; padding: 20px;
      box-shadow: 0 25px 50px #00000030;
    }
    .modal-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; }
    .modal-head h2 { font: 800 1.3rem Manrope; }
    .close { border: 0; background: var(--soft); color: var(--ink); padding: 8px 12px; border-radius: 10px; font-size: 1rem; }
    .form-group { margin: 12px 0; }
    .form-group label { display: block; font-weight: 700; font-size: 0.8rem; margin-bottom: 4px; }
    .form-control {
      width: 100%; padding: 11px; border: 1px solid var(--line);
      border-radius: 10px; background: var(--bg); color: var(--ink); font-size: 0.9rem;
    }
    textarea.form-control { min-height: 90px; resize: vertical; }
    .rating-picker button {
      border: 0; background: none; color: #c9c4d8;
      font-size: 1.8rem; padding: 0 2px; transition: 0.1s;
    }
    .rating-picker button.selected { color: var(--gold); }
    .form-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 18px; flex-wrap: wrap; }
    .form-note { font-size: 0.7rem; color: var(--muted); margin-top: 6px; }
    .email-help { color: var(--muted); font-size: 0.7rem; display: block; margin-top: 4px; }
    .email-help i { color: var(--purple); }

    .toast {
      position: fixed; bottom: 20px; left: 50%; transform: translateX(-50%);
      padding: 12px 20px; border-radius: 14px; background: #211e3b; color: white;
      font-size: 0.85rem; display: none; z-index: 200;
      box-shadow: 0 10px 30px #00000040; max-width: 90vw; text-align: center;
    }
    .toast.show { display: block; }
    .toast.success { background: #16845b; }
    .toast.error { background: #c34f61; }

    .sync-banner {
      display: flex; align-items: center; gap: 8px; padding: 8px 14px;
      background: var(--soft); border-radius: 12px; margin-bottom: 14px;
      font-size: 0.75rem; color: var(--muted); border: 1px solid var(--line);
    }
    .sync-banner i { color: var(--purple); }
    .sync-banner.error i { color: var(--red); }

    .spinner { display: inline-block; width: 14px; height: 14px; border: 2px solid rgba(255,255,255,0.4); border-top-color: white; border-radius: 50%; animation: spin 0.7s linear infinite; margin-right: 6px; vertical-align: middle; }
    @keyframes spin { to { transform: rotate(360deg); } }

    @media (max-width: 850px) {
      .review-grid { grid-template-columns: repeat(2, 1fr); }
      .about { grid-template-columns: 1fr; }
    }
    @media (max-width: 600px) {
      .container { width: calc(100% - 16px); }
      .hero { padding: 30px 18px; border-radius: 20px; }
      .hero h1 { letter-spacing: -1px; font-size: 2.2rem; }
      .controls { grid-template-columns: 1fr 1fr; }
      .controls input { grid-column: 1 / -1; }
      .review-grid { grid-template-columns: 1fr; }
      .section-head { display: block; }
      .cta { display: block; text-align: center; padding: 20px 16px; }
      .cta .btn { margin-top: 12px; width: 100%; justify-content: center; }
      .stats { grid-template-columns: 1fr 1fr; }
      .metric { min-width: 100%; }
      .toolbar-top { flex-direction: column; align-items: stretch; }
      .nav-actions .btn { padding: 8px 12px; font-size: 0.8rem; }
      .logo { font-size: 1.1rem; }
      .logo i { padding: 6px; font-size: 0.9rem; }
      .modal { padding: 18px 16px; }
      .rating-picker button { font-size: 1.6rem; }
    }
    @media (max-width: 400px) {
      .hero h1 { font-size: 1.9rem; }
      .stat i { width: 36px; height: 36px; padding: 8px; font-size: 0.8rem; }
      .stat strong { font-size: 1rem; }
      .filters .pill { padding: 5px 9px; font-size: 0.7rem; }
    }
  </style>
</head>
<body>
<div class="container">
  <nav>
    <div class="logo"><i class="fa-solid fa-comment-dots"></i>hello<span>reviews</span></div>
    <div class="nav-actions">
      <button class="icon-btn" id="refreshBtn" aria-label="Refresh reviews" title="Refresh reviews from server"><i class="fa-solid fa-rotate"></i></button>
      <button class="icon-btn" id="theme" aria-label="Toggle theme"><i class="fa-solid fa-moon"></i></button>
      <button class="btn" onclick="openForm()"><i class="fa-solid fa-pen"></i> Rate Any Product you have used Before</button>
    </div>
  </nav>

  <header class="hero">
    <span class="eyebrow">The independent review community</span>
    <h1>Real voices.<br><span>Smarter choices.</span></h1>
    <p>Before you choose, hear from people who have been there. Explore honest experiences, discover trusted favourites and share your own story.</p>
    <div class="hero-buttons">
      <a class="btn" href="#reviews"><i class="fa-solid fa-magnifying-glass"></i> Explore reviews</a>
      <button class="btn outline" onclick="openForm()">Share your experience</button>
    </div>
    <div class="metrics">
      <div class="metric"><strong id="heroAvg">—</strong><small>Community rating</small></div>
      <div class="metric"><strong id="heroCount">0</strong><small>Published reviews</small></div>
      <div class="metric"><strong>Real stories</strong><small>People-powered insights</small></div>
    </div>
  </header>

  <section class="about" id="about">
    <div class="panel">
      <span class="kicker">Why Hello Reviews</span>
      <h2>Good decisions start with <span>honest conversations.</span></h2>
      <p>Read positive experiences, learn from critical feedback and help others make informed choices. Every review is a perspective worth considering.</p>
    </div>
    <div class="panel stats">
      <div class="stat"><i class="fa-solid fa-comments"></i><div><strong id="statReviews">0</strong><small>Reviews shared</small></div></div>
      <div class="stat"><i class="fa-solid fa-box"></i><div><strong id="statProducts">0</strong><small>Products reviewed</small></div></div>
      <div class="stat"><i class="fa-solid fa-thumbs-up"></i><div><strong id="statHelpful">0</strong><small>Helpful votes</small></div></div>
      <div class="stat"><i class="fa-solid fa-star"></i><div><strong id="statAverage">—</strong><small>Average rating</small></div></div>
    </div>
  </section>

  <main id="reviews">
    <div class="section-head">
      <div><span class="kicker">From the community</span><h2 class="section-title">Find your next confident choice</h2></div>
      <p>Search, compare and learn from real experiences.</p>
    </div>

    <div class="sync-banner" id="syncBanner">
      <i class="fa-solid fa-database"></i>
      <span id="syncText">Connecting to the review database…</span>
    </div>

    <section class="toolbar">
      <div class="toolbar-top">
        <div><span class="stars">★★★★★</span> <span class="average" id="average">—</span> <small id="total" class="muted">0 reviews</small></div>
        <button class="btn" onclick="openForm()">+ Add review</button>
      </div>
      <div class="controls">
        <input type="search" id="search" placeholder="Search reviews, products or people...">
        <select id="category">
          <option value="all">All categories</option>
          <option>Technology</option><option>Home & Living</option>
          <option>Fashion & Outdoors</option><option>Food & Lifestyle</option><option>Services</option>
        </select>
        <select id="sort">
          <option value="newest">Newest first</option>
          <option value="highest">Highest rated</option>
          <option value="lowest">Lowest rated</option>
          <option value="helpful">Most helpful</option>
        </select>
      </div>
      <div class="filters">
        <b>Sentiment:</b>
        <button class="pill active" data-sentiment="all">All</button>
        <button class="pill" data-sentiment="good">Positive</button>
        <button class="pill" data-sentiment="bad">Critical</button>
        <b>Rating:</b>
        <button class="pill active" data-rating="all">Any</button>
        <button class="pill" data-rating="5">5 ★</button>
        <button class="pill" data-rating="4">4 ★</button>
        <button class="pill" data-rating="3">3 ★</button>
        <button class="pill" data-rating="2">2 ★</button>
        <button class="pill" data-rating="1">1 ★</button>
      </div>
    </section>
    <div class="results"><span id="results">Showing reviews</span><button class="action" id="clear">Clear filters</button></div>
    <div class="review-grid" id="grid"></div>
    <div class="empty" id="empty">No reviews found. Try changing your search or filters.</div>
    <div class="pagination" id="pages"></div>
  </main>

  <section class="cta">
    <div><h2>Your experience could help someone.</h2><p>Share what worked, what didn't and what others should know.</p></div>
    <button class="btn" onclick="openForm()">Write your review</button>
  </section>
  <footer>Made with <i class="fa-solid fa-heart"></i> for honest experiences · Hello Reviews <span id="year"></span></footer>
</div>

<!-- MODAL -->
<div class="modal-bg" id="modal">
  <form class="modal" id="form">
    <div class="modal-head"><h2>Share your experience</h2><button type="button" class="close" onclick="closeForm()">✕</button></div>
    <div class="form-group"><label>Your name</label><input class="form-control" id="name" required maxlength="50"></div>
    <div class="form-group">
      <label>Email address</label>
      <input class="form-control" type="email" id="email" required maxlength="120"
             placeholder="you@example.com" autocomplete="email">
      <small class="email-help">
        <i class="fa-solid fa-lock"></i> Kept private — never shown publicly. Used only so we can reach you about your review.
      </small>
    </div>
    <div class="form-group"><label>Product or service</label><input class="form-control" id="product" required maxlength="80"></div>
    <div class="form-group"><label>Category</label><select class="form-control" id="reviewCategory" required><option value="">Choose category</option><option>Technology</option><option>Home & Living</option><option>Fashion & Outdoors</option><option>Food & Lifestyle</option><option>Services</option></select></div>
    <div class="form-group"><label>Your rating</label><div class="rating-picker" id="picker">
      <button type="button" data-star="1">★</button><button type="button" data-star="2">★</button><button type="button" data-star="3">★</button><button type="button" data-star="4">★</button><button type="button" data-star="5">★</button>
    </div><small id="ratingHint">Select 1 to 5 stars.</small></div>
    <div class="form-group"><label>Review headline</label><input class="form-control" id="title" required maxlength="80"></div>
    <div class="form-group"><label>Your review</label><textarea class="form-control" id="text" required minlength="20" maxlength="700"></textarea></div>
    <p class="form-note"><i class="fa-solid fa-database"></i> Your review is saved to the shared database and instantly visible to every visitor. Your email is stored privately on the server only.</p>
    <div class="form-actions"><button type="button" class="btn" style="background:#888" onclick="closeForm()">Cancel</button><button class="btn" type="submit" id="submitBtn">Publish review</button></div>
  </form>
</div>
<div class="toast" id="toast"></div>

<script>
(function(){
  "use strict";

  /* ============================================================
     CONFIG
     ============================================================ */
  const API = "api.php";
  const TOKEN_KEY = "helloReviews_visitor_token";
  const THEME_KEY = "helloReviewsCreative_theme";
  const VOTES_KEY = "helloReviews_votes";

  /* ============================================================
     STATE
     ============================================================ */
  let reviews = [];
  let votes   = [];
  let saved   = [];
  let state   = {search:"", category:"all", sentiment:"all", rating:"all", sort:"newest", page:1, size:6, stars:0};
  let loading = false;

  const $ = id => document.getElementById(id);
  const safe = s => String(s).replace(/[&<>"']/g, c => ({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));

  /* ============================================================
     DATE NORMALIZER
     MySQL returns "2026-12-11 14:30:00" (no T, no Z).
     Safari can't parse this → sort breaks → new reviews never
     appear on page 1. Convert to ISO first.
     ============================================================ */
  function normalizeDate(d) {
    if (!d) return new Date(0).toISOString();
    if (typeof d === "string" && /T/.test(d)) {
      const t = new Date(d);
      return isNaN(t.getTime()) ? new Date(0).toISOString() : t.toISOString();
    }
    if (typeof d === "string") {
      const iso = d.replace(" ", "T") + (d.includes("Z") ? "" : "Z");
      const t = new Date(iso);
      if (!isNaN(t.getTime())) return t.toISOString();
    }
    const t = new Date(d);
    return isNaN(t.getTime()) ? new Date(0).toISOString() : t.toISOString();
  }

  function normalizeReview(r) {
    return {
      id:       String(r.id),
      name:     r.name || "Anonymous",
      product:  r.product || "",
      category: r.category || "",
      rating:   Number(r.rating) || 0,
      title:    r.title || "",
      text:     r.text || "",
      date:     normalizeDate(r.date || r.created_at),
      helpful:  Number(r.helpful) || 0,
      sample:   Boolean(r.sample || r.is_sample),
    };
  }

  /* ============================================================
     VISITOR TOKEN
     ============================================================ */
  function visitorToken() {
    let t = localStorage.getItem(TOKEN_KEY);
    if (!t) {
      t = (crypto && crypto.randomUUID)
        ? crypto.randomUUID()
        : 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, c => {
            const r = Math.random() * 16 | 0;
            return (c === 'x' ? r : (r & 0x3 | 0x8)).toString(16);
          });
      localStorage.setItem(TOKEN_KEY, t);
    }
    return t;
  }

  /* ============================================================
     API CLIENT
     ============================================================ */
  async function api(action, {method = "GET", body = null} = {}) {
    const url = `${API}?action=${encodeURIComponent(action)}&_=${Date.now()}`;
    const opts = {
      method,
      headers: {
        "Accept": "application/json",
        "X-Visitor-Token": visitorToken(),
      },
      cache: "no-store",
    };
    if (body) {
      opts.method = "POST";
      opts.headers["Content-Type"] = "application/json";
      opts.body = JSON.stringify(body);
    }

    let res;
    try {
      res = await fetch(url, opts);
    } catch (netErr) {
      throw new Error("Network error — check your connection.");
    }

    const raw = await res.text();
    let data = null;
    try { data = JSON.parse(raw); } catch (_) {
      console.error("Non-JSON response from API:", raw.slice(0, 300));
      throw new Error("Server returned an invalid response. Check api.php.");
    }

    if (!res.ok || data.ok !== true) {
      const detail = data && data.detail ? " — " + data.detail : "";
      throw new Error((data && data.error ? data.error : `Server error (${res.status})`) + detail);
    }
    return data;
  }

  /* ============================================================
     UI HELPERS
     ============================================================ */
  function notify(message, type) {
    const toast = $("toast");
    toast.textContent = message;
    toast.className = "toast show" + (type ? " " + type : "");
    clearTimeout(toast._t);
    toast._t = setTimeout(() => toast.classList.remove("show"), 3200);
  }

  function setBanner(text, isError) {
    $("syncText").textContent = text;
    $("syncBanner").classList.toggle("error", !!isError);
    $("syncBanner").querySelector("i").className = isError
      ? "fa-solid fa-triangle-exclamation"
      : "fa-solid fa-database";
  }

  /* ============================================================
     STATS
     ============================================================ */
  function averageRating() {
    return reviews.length
      ? (reviews.reduce((a, r) => a + Number(r.rating), 0) / reviews.length).toFixed(1)
      : "—";
  }

  function stats() {
    const avg = averageRating();
    const helpful = reviews.reduce((n, r) => n + Number(r.helpful || 0), 0);
    $("heroAvg").textContent = avg;
    $("heroCount").textContent = reviews.length;
    $("statReviews").textContent = reviews.length;
    $("statProducts").textContent = new Set(reviews.map(r => String(r.product).toLowerCase())).size;
    $("statHelpful").textContent = helpful;
    $("statAverage").textContent = avg;
    $("average").textContent = avg;
    $("total").textContent = reviews.length + " reviews";
  }

  /* ============================================================
     FILTER + SORT
     ============================================================ */
  function filtered() {
    let list = [...reviews];
    const q = state.search.toLowerCase();
    if (q) {
      list = list.filter(r =>
        [r.name, r.product, r.category, r.title, r.text]
          .some(x => String(x).toLowerCase().includes(q))
      );
    }
    if (state.category !== "all") list = list.filter(r => r.category === state.category);
    if (state.sentiment === "good") list = list.filter(r => r.rating >= 4);
    if (state.sentiment === "bad")  list = list.filter(r => r.rating <= 2);
    if (state.rating !== "all")     list = list.filter(r => r.rating === Number(state.rating));

    if (state.sort === "highest")      list.sort((a,b) => b.rating - a.rating);
    else if (state.sort === "lowest")  list.sort((a,b) => a.rating - b.rating);
    else if (state.sort === "helpful") list.sort((a,b) => (b.helpful||0) - (a.helpful||0));
    else                               list.sort((a,b) => new Date(b.date) - new Date(a.date));

    return list;
  }

  /* ============================================================
     RENDER
     ============================================================ */
  function render() {
    const list  = filtered();
    const count = list.length;
    const pages = Math.max(1, Math.ceil(count / state.size));
    state.page  = Math.min(state.page, pages);
    const start = (state.page - 1) * state.size;
    const visible = list.slice(start, start + state.size);
    const grid = $("grid");
    grid.innerHTML = "";

    $("empty").style.display = count ? "none" : "block";
    $("results").textContent = count
      ? `Showing ${start+1}–${Math.min(start+state.size, count)} of ${count} reviews`
      : "No reviews match your filters";

    visible.forEach(r => {
      const initials = String(r.name).split(/\s+/).slice(0,2).map(x => x[0] || "").join("").toUpperCase();
      const card = document.createElement("article");
      card.className = "review";
      const voted  = votes.includes(r.id);
      const isSaved = saved.includes(r.id);
      card.innerHTML = `
        <div class="person">
          <div class="avatar">${safe(initials)}</div>
          <div class="person-info"><strong>${safe(r.name)}</strong><small>${new Date(r.date).toLocaleDateString()}</small></div>
          <button class="save ${isSaved?"saved":""}" data-save="${safe(r.id)}" title="Save review"><i class="fa-solid fa-heart"></i></button>
        </div>
        <div class="product">${safe(r.product)} · ${safe(r.category)}</div>
        <div class="rating">${"★".repeat(r.rating)}${"☆".repeat(5-r.rating)} <small>${r.rating}/5</small></div>
        <h3>${safe(r.title)}</h3><p>${safe(r.text)}</p>
        <div class="review-footer">
          <span class="sentiment ${r.rating>=4?"positive":"critical"}">${r.rating>=4?"Positive":r.rating===3?"Mixed":"Critical"}</span>
          <span>${r.sample?"Sample review":"Community review"}</span>
        </div>
        <div class="actions">
          <button class="action" data-help="${safe(r.id)}" ${voted?"disabled":""}><i class="fa-solid fa-thumbs-up"></i> ${voted?"Marked helpful":`Helpful (${r.helpful||0})`}</button>
          <button class="action" data-share="${safe(r.id)}"><i class="fa-solid fa-share"></i> Share</button>
        </div>`;
      grid.appendChild(card);
    });

    const pagesDiv = $("pages");
    pagesDiv.innerHTML = "";
    for (let i = 1; i <= pages; i++) {
      const b = document.createElement("button");
      b.className = "page" + (i === state.page ? " active" : "");
      b.textContent = i;
      b.onclick = () => { state.page = i; render(); };
      pagesDiv.appendChild(b);
    }
    stats();
  }

  function setPills(selector, key, value) {
    document.querySelectorAll(selector).forEach(b => b.classList.toggle("active", b.dataset[key] === value));
  }

  function clearFilters() {
    state.search = ""; state.category = "all"; state.sentiment = "all";
    state.rating = "all"; state.sort = "newest"; state.page = 1;
    $("search").value = ""; $("category").value = "all"; $("sort").value = "newest";
    setPills("[data-sentiment]", "sentiment", "all");
    setPills("[data-rating]", "rating", "all");
    render();
  }

  /* ============================================================
     LOAD FROM SERVER
     ============================================================ */
  async function loadAll(showToast) {
    if (loading) return;
    loading = true;
    const icon = $("refreshBtn").querySelector("i");
    icon.className = "fa-solid fa-rotate fa-spin";
    setBanner("Loading reviews from the shared database…");

    try {
      const [{reviews: list}, favRes] = await Promise.all([
        api("list"),
        api("myFavourites").catch(() => ({saved: []})),
      ]);

      reviews = (Array.isArray(list) ? list : []).map(normalizeReview);
      saved   = Array.isArray(favRes.saved) ? favRes.saved : [];

      try {
        const stored = JSON.parse(localStorage.getItem(VOTES_KEY) || "[]");
        votes = Array.isArray(stored) ? stored.filter(id => reviews.some(r => r.id === id)) : [];
      } catch { votes = []; }

      setBanner(`Connected · ${reviews.length} review${reviews.length===1?"":"s"} in the shared database.`);
      render();
      if (showToast) notify("Reviews refreshed from server.", "success");
    } catch (err) {
      console.error("[loadAll]", err);
      setBanner("Could not reach the review database: " + err.message, true);
      if (showToast) notify("Could not refresh reviews.", "error");
    } finally {
      icon.className = "fa-solid fa-rotate";
      loading = false;
    }
  }

  /* ============================================================
     MODAL
     ============================================================ */
  window.openForm = function() {
    $("modal").classList.add("open");
    document.body.style.overflow = "hidden";
  };
  window.closeForm = function() {
    $("modal").classList.remove("open");
    document.body.style.overflow = "";
    $("form").reset();
    state.stars = 0;
    ratingPicker();
  };

  function ratingPicker() {
    document.querySelectorAll("[data-star]").forEach(b =>
      b.classList.toggle("selected", Number(b.dataset.star) <= state.stars)
    );
    $("ratingHint").textContent = state.stars
      ? state.stars + " out of 5 stars selected"
      : "Select 1 to 5 stars.";
  }

  /* ============================================================
     SUBMIT — optimistic insert, then re-fetch to confirm
     ============================================================ */
  $("form").addEventListener("submit", async (e) => {
    e.preventDefault();
    if (!state.stars) { notify("Please select a star rating.", "error"); return; }

    const btn = $("submitBtn");
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner"></span>Publishing…';

    const payload = {
      name:     $("name").value.trim(),
      email:    $("email").value.trim(),
      product:  $("product").value.trim(),
      category: $("reviewCategory").value,
      rating:   state.stars,
      title:    $("title").value.trim(),
      text:     $("text").value.trim(),
    };

    // 1) Optimistic insert — the review shows in the grid immediately.
    //    NOTE: email is intentionally NOT put into the optimistic object,
    //    so it can never leak into the rendered card even momentarily.
    const tempId = "local-" + Date.now();
    const optimistic = normalizeReview({
      id: tempId,
      name: payload.name,
      product: payload.product,
      category: payload.category,
      rating: payload.rating,
      title: payload.title,
      text: payload.text,
      date: new Date().toISOString(),
      helpful: 0,
      sample: false
    });
    reviews.unshift(optimistic);
    state.sort = "newest";
    state.page = 1;
    render();

    try {
      // 2) Persist to server
      const {review} = await api("create", {body: payload});
      const real = normalizeReview(review);

      // 3) Replace optimistic entry with the server's real record
      const idx = reviews.findIndex(r => r.id === tempId);
      if (idx >= 0) reviews[idx] = real;
      else reviews.unshift(real);

      closeForm();
      clearFilters();
      notify("✓ Review published to the shared database!", "success");

      // 4) Re-fetch the full list from the server so the count and
      //    ordering match exactly what other visitors will see.
      await loadAll(false);
    } catch (err) {
      console.error("[submit]", err);

      // Roll back the optimistic entry
      reviews = reviews.filter(r => r.id !== tempId);
      render();

      notify(err.message || "Could not save review. Please try again.", "error");
    } finally {
      btn.disabled = false;
      btn.textContent = "Publish review";
    }
  });

  /* ============================================================
     STAR PICKER
     ============================================================ */
  document.querySelectorAll("[data-star]").forEach(b => {
    b.onclick = () => { state.stars = Number(b.dataset.star); ratingPicker(); };
  });

  /* ============================================================
     FILTERS
     ============================================================ */
  $("search").oninput    = e => { state.search   = e.target.value; state.page = 1; render(); };
  $("category").onchange = e => { state.category = e.target.value; state.page = 1; render(); };
  $("sort").onchange     = e => { state.sort     = e.target.value; state.page = 1; render(); };
  document.querySelectorAll("[data-sentiment]").forEach(b => b.onclick = () => {
    state.sentiment = b.dataset.sentiment; state.page = 1;
    setPills("[data-sentiment]", "sentiment", state.sentiment); render();
  });
  document.querySelectorAll("[data-rating]").forEach(b => b.onclick = () => {
    state.rating = b.dataset.rating; state.page = 1;
    setPills("[data-rating]", "rating", state.rating); render();
  });
  $("clear").onclick = clearFilters;

  /* ============================================================
     GRID INTERACTIONS
     ============================================================ */
  $("grid").addEventListener("click", async (e) => {
    const help  = e.target.closest("[data-help]");
    const save  = e.target.closest("[data-save]");
    const share = e.target.closest("[data-share]");

    if (help) {
      const id = help.dataset.help;
      if (votes.includes(id)) return;
      help.disabled = true;
      try {
        const {helpful, voted} = await api("helpful", {body: {id}});
        const r = reviews.find(x => x.id === id);
        if (r) r.helpful = helpful;
        if (voted) {
          votes.push(id);
          try { localStorage.setItem(VOTES_KEY, JSON.stringify(votes)); } catch {}
        }
        render();
        notify(voted ? "Thanks for your feedback!" : "You've already marked this helpful.", voted ? "success" : undefined);
      } catch (err) {
        help.disabled = false;
        notify(err.message || "Could not record vote.", "error");
      }
    }

    if (save) {
      const id = save.dataset.save;
      try {
        const {saved: isSaved} = await api("toggleSave", {body: {id}});
        saved = isSaved ? [...saved, id] : saved.filter(x => x !== id);
        render();
        notify(isSaved ? "Added to favourites." : "Removed from favourites.");
      } catch (err) {
        notify(err.message || "Could not update favourites.", "error");
      }
    }

    if (share) {
      const r = reviews.find(x => x.id === share.dataset.share);
      if (!r) return;
      const text = `${r.title} — ${r.product}\n${r.rating}/5: ${r.text}`;
      try {
        if (navigator.share) await navigator.share({title: "Hello Reviews", text});
        else { await navigator.clipboard.writeText(text); notify("Review copied to clipboard.", "success"); }
      } catch (_) {
        notify("Sharing cancelled or unavailable.");
      }
    }
  });

  /* ============================================================
     THEME
     ============================================================ */
  $("theme").onclick = () => {
    document.body.classList.toggle("dark");
    const dark = document.body.classList.contains("dark");
    localStorage.setItem(THEME_KEY, dark ? "dark" : "light");
    $("theme").innerHTML = `<i class="fa-solid fa-${dark?"sun":"moon"}"></i>`;
  };

  /* ============================================================
     REFRESH BUTTON
     ============================================================ */
  $("refreshBtn").onclick = () => loadAll(true);

  /* ============================================================
     MODAL CLOSE
     ============================================================ */
  $("modal").addEventListener("click", e => { if (e.target === $("modal")) closeForm(); });
  document.addEventListener("keydown", e => { if (e.key === "Escape") closeForm(); });

  /* ============================================================
     BOOT
     ============================================================ */
  (function boot() {
    if (localStorage.getItem(THEME_KEY) === "dark") {
      document.body.classList.add("dark");
      $("theme").innerHTML = '<i class="fa-solid fa-sun"></i>';
    }
    $("year").textContent = new Date().getFullYear();
    ratingPicker();
    loadAll(false);
  })();

})();
</script>
</body>
</html>