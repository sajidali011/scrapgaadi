<?php include "header.php" ?>
<!--
  ==========================================================
  CONTACT US — BECHOGAADI
  Same design system as how_we_work.php:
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

  .ct-scope{
    background:var(--bg);
    color:var(--ink);
    font-family:'Inter',sans-serif;
    line-height:1.6;
    overflow-x:hidden;
  }
  .ct-scope *{ box-sizing:border-box; }
  .ct-scope h1,.ct-scope h2,.ct-scope h3,.ct-scope .ct-eyebrow{
    font-family:'Barlow Condensed',sans-serif;
    text-transform:uppercase;
    letter-spacing:.02em;
  }
  .ct-wrap{ max-width:var(--maxw); margin:0 auto; padding:0 24px; }
  .ct-scope a{ color:inherit; }
  .ct-scope img{ max-width:100%; display:block; }

  /* ---------- HERO ---------- */
  .ct-hero{
    position:relative;
    background:var(--ink);
    padding:88px 24px 76px;
    overflow:hidden;
    text-align:center;
  }
  .ct-hero::before{
    content:"";
    position:absolute; top:-120px; left:50%; transform:translateX(-50%);
    width:520px; height:520px; border-radius:50%;
    background:radial-gradient(circle, rgba(255,90,31,.28) 0%, rgba(255,90,31,0) 70%);
    pointer-events:none;
  }
  .ct-hero-inner{ position:relative; z-index:1; }
  .ct-eyebrow{
    display:inline-flex; align-items:center; gap:10px;
    color:var(--orange);
    font-size:16px; font-weight:700; letter-spacing:.14em;
    margin-bottom:12px;
  }
  .ct-eyebrow::before{ content:""; width:30px; height:3px; background:var(--orange); display:inline-block; }
  .ct-hero h1{
    color:var(--white);
    font-size:clamp(38px,6vw,62px);
    font-weight:800; line-height:1; margin:0 0 14px;
  }
  .ct-hero h1 span{ color:var(--orange); }
  .ct-hero p{
    color:#D8D2C7; max-width:520px; margin:0 auto; font-size:16px;
  }

  /* ---------- SECTION ---------- */
  .ct-section{ padding:64px 24px 96px; }

  /* ---------- INFO CARDS ---------- */
  .ct-cards{
    display:grid; grid-template-columns:repeat(4,1fr); gap:20px;
    margin-bottom:48px;
  }
  .ct-card{
    background:var(--white);
    border:1px solid var(--line);
    border-radius:var(--radius);
    padding:24px 22px;
    transition:transform .18s ease, box-shadow .18s ease, border-color .18s ease;
  }
  .ct-card:hover{
    transform:translateY(-3px);
    box-shadow:0 12px 26px rgba(27,24,21,.08);
    border-color:var(--orange);
  }
  .ct-icon{
    width:48px; height:48px; border-radius:10px;
    background:var(--orange-tint); color:var(--orange-deep);
    display:flex; align-items:center; justify-content:center;
    margin-bottom:16px;
  }
  .ct-icon svg{ width:22px; height:22px; }
  .ct-card h3{
    font-size:18px; font-weight:700; text-transform:none; letter-spacing:0;
    color:var(--ink); margin:0 0 4px;
  }
  .ct-card p{ margin:0 0 8px; font-size:13px; color:var(--ink-soft); }
  .ct-card a{
    color:var(--orange-deep); font-weight:600; font-size:14px; text-decoration:none;
    border-bottom:1px solid transparent;
  }
  .ct-card a:hover{ border-color:var(--orange-deep); }

  /* ---------- FORM + MAP ---------- */
  .ct-grid{
    display:grid; grid-template-columns:1.35fr 1fr; gap:28px; align-items:stretch;
  }
  .ct-panel{
    background:var(--white);
    border:1px solid var(--line);
    border-radius:var(--radius);
    padding:32px;
  }
  .ct-panel h2{
    font-size:26px; font-weight:800; text-transform:none; letter-spacing:0;
    color:var(--ink); margin:0 0 4px;
  }
  .ct-panel > p{ color:var(--ink-soft); font-size:14px; margin:0 0 26px; }

  .ct-row{ display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:16px; }
  .ct-field label{
    display:block; font-size:12px; font-weight:700; text-transform:uppercase;
    letter-spacing:.05em; color:var(--ink); margin-bottom:6px;
  }
  .ct-field input, .ct-field textarea{
    width:100%; background:var(--bg);
    border:1.5px solid var(--line); border-radius:9px;
    padding:12px 14px; font-family:'Inter',sans-serif; font-size:14.5px; color:var(--ink);
    outline:none; transition:border-color .15s ease, background .15s ease;
  }
  .ct-field input::placeholder, .ct-field textarea::placeholder{ color:#A69E90; }
  .ct-field input:focus, .ct-field textarea:focus{
    border-color:var(--orange); background:var(--white);
  }
  .ct-field textarea{ resize:none; }
  .ct-field{ margin-bottom:16px; }

  .ct-submit{
    width:100%; background:var(--orange); color:var(--white);
    font-family:'Inter',sans-serif; font-weight:700; font-size:13px;
    letter-spacing:.08em; text-transform:uppercase;
    border:2px solid var(--orange); border-radius:9px;
    padding:15px 20px; cursor:pointer;
    transition:background .15s ease, color .15s ease;
  }
  .ct-submit:hover{ background:transparent; color:var(--orange-deep); }

  .ct-map{
    background:var(--white);
    border:1px solid var(--line);
    border-radius:var(--radius);
    padding:8px;
    min-height:360px;
    display:flex;
  }
  .ct-map iframe{
    width:100%; height:100%; min-height:344px;
    border:0; border-radius:8px;
    filter:grayscale(45%) contrast(1.02);
    transition:filter .25s ease;
  }
  .ct-map:hover iframe{ filter:grayscale(0%); }

  /* ---------- RESPONSIVE ---------- */
  @media (max-width:940px){
    .ct-cards{ grid-template-columns:repeat(2,1fr); }
    .ct-grid{ grid-template-columns:1fr; }
    .ct-map{ min-height:300px; }
    .ct-map iframe{ min-height:284px; }
  }
  @media (max-width:560px){
    .ct-hero{ padding:70px 20px 56px; }
    .ct-section{ padding:44px 18px 64px; }
    .ct-cards{ grid-template-columns:1fr; }
    .ct-row{ grid-template-columns:1fr; gap:0; }
    .ct-panel{ padding:24px 20px; }
  }
</style>

<div class="ct-scope">

  <!-- ================= HERO ================= -->
  <section class="ct-hero">
    <div class="ct-hero-inner">
      <span class="ct-eyebrow">We're here to help</span>
      <h1>Get In <span>Touch</span></h1>
      <p>Questions about selling your car, or want an instant valuation? Reach out — our team replies fast.</p>
    </div>
  </section>

  <!-- ================= CONTENT ================= -->
  <section class="ct-section">
    <div class="ct-wrap">

      <!-- ---- Info Cards ---- -->
      <div class="ct-cards">

        <div class="ct-card">
          <div class="ct-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
          </div>
          <h3>Call Us</h3>
          <p>Mon–Sat, 9am to 7pm</p>
          <a href="tel:+919667383457">+91-9667383457</a>
        </div>

        <div class="ct-card">
          <div class="ct-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
          </div>
          <h3>Email Support</h3>
          <p>Our team replies shortly</p>
          <a href="mailto:customersupport@bechogaadi.in">customersupport@bechogaadi.in</a>
        </div>

        <div class="ct-card">
          <div class="ct-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
          </div>
          <h3>Our Location</h3>
          <p>Flat S-3, Plot 194, Block-A, Shalimar Garden Extn-II, Ghaziabad</p>
        </div>

        <div class="ct-card">
          <div class="ct-icon">
            <svg fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
          </div>
          <h3>WhatsApp Chat</h3>
          <p>Instant support available</p>
          <a href="https://wa.me/919667383457" target="_blank" rel="noopener">Chat Now &rarr;</a>
        </div>

      </div>

      <!-- ---- Form + Map ---- -->
      <div class="ct-grid">

        <div class="ct-panel">
          <h2>Send Us A Message</h2>
          <p>Fill in the details below to get an instant valuation offer for your vehicle.</p>

          <form action="#" method="POST">
            <div class="ct-row">
              <div class="ct-field">
                <label>Full Name *</label>
                <input type="text" required placeholder="John Doe">
              </div>
              <div class="ct-field">
                <label>Phone Number *</label>
                <input type="tel" required placeholder="+91 98765 43210">
              </div>
            </div>

            <div class="ct-row">
              <div class="ct-field">
                <label>Email Address</label>
                <input type="email" placeholder="example@mail.com">
              </div>
              <div class="ct-field">
                <label>Car Model / Reg No.</label>
                <input type="text" placeholder="e.g. Swift 2020 / DL10AB1234">
              </div>
            </div>

            <div class="ct-field">
              <label>Your Message / Requirements *</label>
              <textarea rows="4" required placeholder="Share your car condition or question..."></textarea>
            </div>

            <button type="submit" class="ct-submit">Submit Inquiry</button>
          </form>
        </div>

        <div class="ct-map">
          <iframe
            title="BECHOGAADI Location"
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3500.28628204683!2d77.3402777!3d28.6810277!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cfb638f22030d%3A0xb3ef34a02377c7e5!2sShalimar%20Garden%20Extension%202%2C%20Ghaziabad%2C%20Uttar%20Pradesh%20201005!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
          </iframe>
        </div>

      </div>

    </div>
  </section>

</div>

<?php include "footer.php" ?>