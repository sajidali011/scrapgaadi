<?php include "header.php" ?>
<!--
  ==========================================================
  ABOUT US — BECHOGAADI
  Same design system as how_we_work.php / contact.php:
  warm concrete background, safety-orange accent, charcoal
  used sparingly. Barlow Condensed for headings, Inter for body.
  ==========================================================
-->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
  :root{
    --bg:        #FAF6F0;
    --bg-alt:    #F0E8DC;
    --ink:       #1B1815;
    --ink-soft:  #5B554C;
    --orange:    #FF5A1F;
    --orange-deep:#C2410C;
    --orange-tint:#FFE7D6;
    --white:     #FFFFFF;
    --line:      #E4D9C8;
    --radius:    14px;
    --maxw:      1140px;
  }

  .ab-scope{
    background:var(--bg);
    color:var(--ink);
    font-family:'Inter',sans-serif;
    line-height:1.6;
    overflow-x:hidden;
  }
  .ab-scope *{ box-sizing:border-box; }
  .ab-scope h1,.ab-scope h2,.ab-scope h3,.ab-scope .ab-eyebrow{
    font-family:'Barlow Condensed',sans-serif;
    text-transform:uppercase;
    letter-spacing:.02em;
  }
  .ab-wrap{ max-width:var(--maxw); margin:0 auto; padding:0 24px; }
  .ab-scope a{ color:inherit; }
  .ab-scope img{ max-width:100%; display:block; }

  /* ---------- HERO ---------- */
  .ab-hero{
    position:relative;
    background:var(--ink);
    padding:88px 24px 76px;
    overflow:hidden;
    text-align:center;
  }
  .ab-hero::before{
    content:"";
    position:absolute; top:-120px; left:50%; transform:translateX(-50%);
    width:520px; height:520px; border-radius:50%;
    background:radial-gradient(circle, rgba(255,90,31,.28) 0%, rgba(255,90,31,0) 70%);
    pointer-events:none;
  }
  .ab-hero-inner{ position:relative; z-index:1; }
  .ab-eyebrow{
    display:inline-flex; align-items:center; gap:10px;
    color:var(--orange);
    font-size:16px; font-weight:700; letter-spacing:.14em;
    margin-bottom:12px;
  }
  .ab-eyebrow::before{ content:""; width:30px; height:3px; background:var(--orange); display:inline-block; }
  .ab-hero h1{
    color:var(--white);
    font-size:clamp(38px,6vw,62px);
    font-weight:800; line-height:1; margin:0 0 14px;
  }
  .ab-hero h1 span{ color:var(--orange); }
  .ab-hero p{
    color:#D8D2C7; max-width:560px; margin:0 auto; font-size:16px;
  }

  /* ---------- STORY ---------- */
  .ab-story{ padding:76px 24px; }
  .ab-story-grid{
    display:grid; grid-template-columns:1fr 1.05fr; gap:48px; align-items:center;
  }
  .ab-story-img{ position:relative; }
  .ab-story-img img{
    border-radius:var(--radius); border:1px solid var(--line);
    width:100%; height:400px; object-fit:cover;
  }
  .ab-story-badge{
    position:absolute; bottom:-22px; left:-22px;
    background:var(--orange); color:var(--white);
    border:3px solid var(--ink);
    border-radius:10px 10px 26px 10px;
    padding:16px 20px;
    box-shadow:4px 5px 0 var(--ink);
  }
  .ab-story-badge b{
    display:block; font-family:'Barlow Condensed',sans-serif;
    font-size:30px; font-weight:800; line-height:1;
  }
  .ab-story-badge span{ font-size:11px; letter-spacing:.06em; text-transform:uppercase; }

  .ab-story-text h2{
    font-size:clamp(28px,3.6vw,40px); font-weight:800; margin:0 0 6px;
  }
  .ab-rule{ width:64px; height:4px; background:var(--orange); margin:0 0 22px; border-radius:4px; }
  .ab-story-text p{ color:var(--ink-soft); margin:0 0 16px; font-size:15.5px; }
  .ab-story-text p:last-child{ margin-bottom:0; }
  .ab-story-text strong{ color:var(--ink); }

  /* ---------- VALUES ---------- */
  .ab-values{ background:var(--bg-alt); padding:76px 24px; }
  .ab-section-head{ text-align:center; margin-bottom:48px; }
  .ab-section-head h2{ font-size:clamp(28px,3.6vw,40px); font-weight:800; margin:0 0 6px; }
  .ab-section-head p{ color:var(--ink-soft); max-width:600px; margin:16px auto 0; }
  .ab-section-head .ab-rule{ margin-left:auto; margin-right:auto; }

  .ab-values-grid{
    display:grid; grid-template-columns:repeat(3,1fr); gap:22px;
  }
  .ab-value-card{
    background:var(--white); border:1px solid var(--line); border-radius:var(--radius);
    padding:28px 26px;
    transition:transform .18s ease, box-shadow .18s ease, border-color .18s ease;
  }
  .ab-value-card:hover{
    transform:translateY(-4px);
    box-shadow:0 12px 26px rgba(27,24,21,.08);
    border-color:var(--orange);
  }
  .ab-value-icon{
    width:50px; height:50px; border-radius:10px;
    background:var(--orange-tint); color:var(--orange-deep);
    display:flex; align-items:center; justify-content:center;
    margin-bottom:18px;
  }
  .ab-value-icon svg{ width:24px; height:24px; }
  .ab-value-card h3{
    font-size:19px; font-weight:700; text-transform:none; letter-spacing:0;
    color:var(--ink); margin:0 0 8px;
  }
  .ab-value-card p{ margin:0; color:var(--ink-soft); font-size:14.5px; }

  /* ---------- STATS ---------- */
  .ab-stats{ background:var(--ink); padding:44px 24px; }
  .ab-stats-row{
    max-width:var(--maxw); margin:0 auto;
    display:grid; grid-template-columns:repeat(4,1fr); gap:18px; text-align:center;
  }
  .ab-stats-row div b{
    display:block; font-family:'Barlow Condensed',sans-serif;
    color:var(--orange); font-size:38px; font-weight:800;
  }
  .ab-stats-row div span{ color:#C9C2B7; font-size:13px; letter-spacing:.03em; }

  /* ---------- TRUST BREAK ---------- */
  .ab-break{
    max-width:var(--maxw); margin:76px auto; padding:0 24px;
    display:grid; grid-template-columns:1fr 1.1fr; gap:36px; align-items:center;
  }
  .ab-break img{ border-radius:var(--radius); border:1px solid var(--line); }
  .ab-break-text .ab-eyebrow{ color:var(--orange-deep); }
  .ab-break-text .ab-eyebrow::before{ background:var(--orange-deep); }
  .ab-break-text h3{
    font-size:clamp(26px,3vw,34px); font-weight:800; color:var(--ink); margin:0 0 12px;
    text-transform:none; letter-spacing:0;
  }
  .ab-break-text p{ color:var(--ink-soft); margin:0 0 12px; }
  .ab-break-list{ list-style:none; margin:18px 0 0; padding:0; display:grid; gap:10px; }
  .ab-break-list li{
    display:flex; align-items:flex-start; gap:10px; font-size:14.5px; color:var(--ink);
  }
  .ab-break-list li::before{
    content:"✓"; flex:0 0 22px; height:22px; border-radius:50%;
    background:var(--orange-tint); color:var(--orange-deep); font-weight:800;
    display:flex; align-items:center; justify-content:center; font-size:12px;
  }

  /* ---------- CTA ---------- */
  .ab-cta{ background:var(--orange); padding:56px 24px; text-align:center; }
  .ab-cta h2{ color:var(--ink); font-size:clamp(28px,4vw,40px); font-weight:800; margin:0 0 10px; }
  .ab-cta p{ color:#3A1B0C; margin:0 0 26px; font-size:16px; }
  .ab-cta-btn{
    display:inline-block; background:var(--ink); color:var(--white);
    font-weight:700; text-decoration:none;
    padding:15px 34px; border-radius:8px; border:2px solid var(--ink);
    transition:background .15s ease, color .15s ease;
  }
  .ab-cta-btn:hover{ background:transparent; color:var(--ink); }

  /* ---------- RESPONSIVE ---------- */
  @media (max-width:900px){
    .ab-story-grid{ grid-template-columns:1fr; }
    .ab-story-img{ order:-1; }
    .ab-values-grid{ grid-template-columns:1fr 1fr; }
    .ab-break{ grid-template-columns:1fr; }
    .ab-break img{ order:-1; }
    .ab-stats-row{ grid-template-columns:repeat(2,1fr); row-gap:24px; }
  }
  @media (max-width:560px){
    .ab-hero{ padding:70px 20px 56px; }
    .ab-story, .ab-values{ padding:56px 20px; }
    .ab-story-badge{ left:-10px; bottom:-18px; padding:12px 16px; }
    .ab-story-badge b{ font-size:24px; }
    .ab-values-grid{ grid-template-columns:1fr; }
    .ab-cta{ padding:44px 20px; }
  }
</style>

<div class="ab-scope">

  <!-- ================= HERO ================= -->
  <section class="ab-hero">
    <div class="ab-hero-inner">
      <span class="ab-eyebrow">Who we are</span>
      <h1>About <span>Us</span></h1>
      <p>BECHOGAADI helps everyday car owners sell and scrap their vehicles the right way — fair prices, zero paperwork stress, fully legal.</p>
    </div>
  </section>

  <!-- ================= STORY ================= -->
  <section class="ab-story">
    <div class="ab-wrap ab-story-grid">
      <div class="ab-story-text">
        <span class="ab-eyebrow" style="color:var(--orange-deep)">Our Story</span>
        <h2>Built to make selling a car simple</h2>
        <div class="ab-rule"></div>
        <p>BECHOGAADI started with a simple frustration: selling or scrapping an old car in India meant running between agents, RTOs, and buyers who lowballed every offer. We built a platform that removes that entire runaround.</p>
        <p>Today, we connect car owners directly to <strong>government-registered buyers and scrapping facilities</strong>, using an algorithm-driven valuation system that gets you the best price the market will actually pay — backed by a team that handles every document on your behalf.</p>
        <p>Whether your car still runs or has reached the end of its road, our job is the same: get you a fair deal, fast, with the paperwork closed out properly.</p>
      </div>
      <div class="ab-story-img">
        <img src="https://images.pexels.com/photos/7163354/pexels-photo-7163354.jpeg?auto=compress&cs=tinysrgb&w=1200" alt="BECHOGAADI team collaborating in the office">
        <div class="ab-story-badge">
          <b>7+ yrs</b>
          <span>In the vehicle trade</span>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= VALUES ================= -->
  <section class="ab-values">
    <div class="ab-wrap">
      <div class="ab-section-head">
        <span class="ab-eyebrow" style="color:var(--orange-deep)">What drives us</span>
        <h2>Our Mission &amp; Values</h2>
        <div class="ab-rule"></div>
        <p>Three principles guide every deal we close — for buyers, sellers, and the vehicles caught in between.</p>
      </div>

      <div class="ab-values-grid">

        <div class="ab-value-card">
          <div class="ab-value-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          </div>
          <h3>Transparency</h3>
          <p>Every quote is calculated in the open, with real market data — no hidden deductions once we pick up your car.</p>
        </div>

        <div class="ab-value-card">
          <div class="ab-value-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          </div>
          <h3>Legal Compliance</h3>
          <p>We only work with registered buyers and RVSFs, and file every deal through the right government channels.</p>
        </div>

        <div class="ab-value-card">
          <div class="ab-value-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
          </div>
          <h3>Speed &amp; Convenience</h3>
          <p>From quote to pickup to payment, most deals close within days — not the weeks a private sale usually takes.</p>
        </div>

      </div>
    </div>
  </section>

  <!-- ================= STATS ================= -->
  <section class="ab-stats">
    <div class="ab-stats-row">
      <div><b>12,000+</b><span>Vehicles handled</span></div>
      <div><b>50+</b><span>Cities served</span></div>
      <div><b>100%</b><span>Registered partners only</span></div>
      <div><b>4.7/5</b><span>Average customer rating</span></div>
    </div>
  </section>

  <!-- ================= TRUST BREAK ================= -->
  <div class="ab-break">
    <img src="https://images.pexels.com/photos/7144207/pexels-photo-7144207.jpeg?auto=compress&cs=tinysrgb&w=1200" alt="Handing over car keys after a successful deal">
    <div class="ab-break-text">
      <span class="ab-eyebrow">Why owners trust us</span>
      <h3>A deal that ends cleanly — for you and the car</h3>
      <p>We don't just find you a price. We make sure the transfer, deregistration, and every certificate along the way is handled correctly, so nothing comes back to you later.</p>
      <ul class="ab-break-list">
        <li>Verified buyers and government-registered scrapping facilities only</li>
        <li>All ownership transfer and RC paperwork managed for you</li>
        <li>Payment confirmed before your vehicle ever leaves your hands</li>
      </ul>
    </div>
  </div>

  <!-- ================= CTA ================= -->
  <section class="ab-cta">
    <h2>Let's get your car sold or scrapped, properly</h2>
    <p>Get an instant online quote — no agents, no runaround, no surprises.</p>
    <a href="#" class="ab-cta-btn text-white">Get My Free Quote</a>
  </section>

</div>

<?php include "footer.php" ?>