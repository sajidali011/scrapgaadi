<?php
/**
 * index.php — Homepage
 */
$pageTitle = 'Instant Scrap Car Quote';
$pageDescription = 'Get an instant, transparent scrap car quote. MoRTH certificate of deposit, RC cancellation assistance, and same-day full payment — no hidden charges.';
include 'header.php';
?>

<!-- ================= HERO ================= -->
<section class="hero">
  <img src="images/scrap-yard.svg" alt="" class="hero-bg-art" aria-hidden="true">
  <div class="container hero-inner">

    <div class="hero-copy">
      <span class="eyebrow">Trusted Scrap Car Buyer</span>
      <h1>Instant Scrap Car Quote — <span class="hl">Transparent</span> &amp; Hassle-Free</h1>
      <p class="lede">ScrapGaadi picks up your end-of-life vehicle from your doorstep, issues the official MoRTH Certificate of Deposit, and pays you in full before the truck leaves.</p>

      <ul class="check-list">
        <li><span class="tick">&check;</span> Certificate of Deposit (issued by MoRTH)</li>
        <li><span class="tick">&check;</span> RC Cancellation Assistance</li>
        <li><span class="tick">&check;</span> Instant Full Payment</li>
        <li><span class="tick">&check;</span> No Hidden Charges</li>
        <li><span class="tick">&check;</span> Free Doorstep Pickup</li>
        <li><span class="tick">&check;</span> Peace of Mind</li>
      </ul>
    </div>

    <div class="quote-card" id="quote">
      <h3>Get an Instant Quote</h3>
      <p class="sub">Fill in your details and our team calls you back</p>

      <form action="#" method="post">
        <div class="field">
             <div class="field">
          <label for="name">Full Name</label>
          <input type="text" id="name" name="name" placeholder="Enter your full name" required>
        </div>

         <div class="field">
          <label for="phone">Phone Number</label>
          <input type="tel" id="phone" name="phone" placeholder="10-digit mobile number" pattern="[0-9]{10}" required>
        </div>
        <div class="field">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email" placeholder="you@example.com" required>
        </div>

          <label for="brand">Car Brand</label>
          <select id="brand" name="brand" required>
            <option value="">Select car brand</option>
            <option>Ashok Leyland</option>
            <option>Audi</option>
            <option>BMW</option>
            <option>Chevrolet</option>
            <option>Datsun</option>
            <option>Fiat</option>
            <option>Force Motors</option>
            <option>Ford</option>
            <option>Hindustan Motors</option>
            <option>Honda</option>
            <option>Hyundai</option>
            <option>Isuzu</option>
            <option>Jeep</option>
            <option>Kia</option>
            <option>Land Rover</option>
            <option>Mahindra</option>
            <option>Maruti Suzuki</option>
            <option>Mercedes-Benz</option>
            <option>MG Motor</option>
            <option>Mitsubishi</option>
            <option>Nissan</option>
            <option>Opel</option>
            <option>Premier</option>
            <option>Renault</option>
            <option>Skoda</option>
            <option>Tata Motors</option>
            <option>Toyota</option>
            <option>Volkswagen</option>
            <option>Volvo</option>
            <option>Other</option>
          </select>
        </div>
       
        <div class="field">
          <label for="city">City</label>
          <input type="text" id="city" name="city" placeholder="Enter your city" required>
        </div>
        <button type="submit" class="btn btn-orange">Get Estimate Now</button>
      </form>

      <div class="fine-print">
        Use our <b>instant scrap car value calculator</b> to get your price online in seconds.
      </div>
    </div>

  </div>
</section>

<!-- =========================================================
     SECTION: Calculate Your Scrap Value
     Self-contained block — styles + markup + reveal script.
     ========================================================= -->
<style>
  /*==========================================================
 VALUE SECTION - PREMIUM SCRAPGAADI DESIGN
==========================================================*/

.value-section{
    position:relative;
    overflow:hidden;
    isolation:isolate;
    padding:100px 0 120px;

    background:
        linear-gradient(
            rgba(255,255,255,.60),
            rgba(255,255,255,.72)
        ),
        url("images/scrapimage.png");

    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;
    background-attachment:fixed;
}

/* Orange Glow */

.value-section::before{
    content:"";
    position:absolute;
    left:-180px;
    bottom:-180px;
    width:420px;
    height:420px;
    border-radius:50%;
    background:radial-gradient(circle,
        rgba(255,106,26,.18),
        transparent 70%);
    z-index:-1;
}

/* Top White Fade */

.value-section::after{
    content:"";
    position:absolute;
    inset:0;
    background:linear-gradient(
        to bottom,
        rgba(255,255,255,.10),
        rgba(255,255,255,0),
        rgba(255,255,255,.08)
    );
    pointer-events:none;
}

/*==========================
 Eyebrow
==========================*/

.value-section .eyebrow-light{

    display:inline-flex;
    align-items:center;
    justify-content:center;

    padding:10px 22px;

    border-radius:50px;

    background:rgba(255,106,26,.10);

    border:1px solid rgba(255,106,26,.25);

    color:#ff6a1a;

    font-size:13px;

    letter-spacing:.12em;

    text-transform:uppercase;

    font-weight:700;

    backdrop-filter:blur(10px);

}

/*==========================
 Heading
==========================*/

.value-section h2{

    font-family:var(--font-display);

    font-size:clamp(36px,4vw,56px);

    font-weight:800;

    line-height:1.15;

    margin-top:20px;

    margin-bottom:0;

    color:#111;

    letter-spacing:-1px;

}

/*==========================
 Description
==========================*/

.value-section .lede{

    max-width:820px;

    margin:25px auto 0;

    font-size:18px;

    line-height:1.8;

    color:#474747;

}

.value-section .lede b{

    color:#111;

}

/*==========================
 CTA Button
==========================*/

.value-section .cta-link{

    display:inline-block;

    margin-top:30px;

    padding:15px 34px;

    background:#ff6a1a;

    color:#fff;

    border-radius:50px;

    font-weight:700;

    text-decoration:none;

    box-shadow:
        0 15px 35px rgba(255,106,26,.35);

    transition:.35s;

}

.value-section .cta-link:hover{

    background:#111;

    color:#fff;

    transform:translateY(-4px);

    box-shadow:
        0 22px 45px rgba(0,0,0,.22);

}

/*==========================
 Cards Row
==========================*/

.value-section .row{

    margin-top:80px !important;

}

/*==========================
 Card
==========================*/

.value-card{

    position:relative;

    overflow:hidden;

    height:100%;

    padding:40px;

    border-radius:24px;

    background:rgba(255,255,255,.94);

    backdrop-filter:blur(18px);

    -webkit-backdrop-filter:blur(18px);

    border:1px solid rgba(255,255,255,.70);

    border-left:6px solid #ff6a1a;

    box-shadow:
        0 30px 60px rgba(0,0,0,.12);

    transition:.35s;

}

/* Glass Shine */

.value-card::before{

    content:"";

    position:absolute;

    top:0;

    left:-120%;

    width:70%;

    height:100%;

    background:linear-gradient(

        120deg,

        transparent,

        rgba(255,255,255,.60),

        transparent

    );

    transition:1s;

}

.value-card:hover::before{

    left:130%;

}

.value-card:hover{

    transform:translateY(-8px);

    box-shadow:

        0 38px 70px rgba(0,0,0,.18);

}

/*==========================
 Card Heading
==========================*/

.value-card h3{

    font-family:var(--font-display);

    font-size:28px;

    font-weight:700;

    color:#111;

    margin-bottom:28px;

}

/*==========================
 List
==========================*/

.value-card ul{

    list-style:none;

    margin:0;

    padding:0;

}

.value-card li{

    display:flex;

    align-items:flex-start;

    gap:15px;

    padding-bottom:16px;

    margin-bottom:16px;

    border-bottom:1px solid rgba(0,0,0,.08);

    color:#444;

    font-size:16px;

    line-height:1.7;

}

.value-card li:last-child{

    border:none;

    margin-bottom:0;

    padding-bottom:0;

}

/*==========================
 Check Badge
==========================*/

.check-badge{

    flex:0 0 auto;

    width:34px;

    height:34px;

    border-radius:50%;

    background:#ff6a1a;

    display:flex;

    align-items:center;

    justify-content:center;

    box-shadow:

        0 12px 24px rgba(255,106,26,.35);

    animation:badgePulse 2.5s infinite;

}

.check-badge svg{

    width:14px;

    height:14px;

}

@keyframes badgePulse{

    0%,100%{

        transform:scale(1);

    }

    50%{

        transform:scale(1.15);

    }

}

/*==========================
 Responsive
==========================*/

@media(max-width:992px){

.value-section{

background-attachment:scroll;

padding:80px 0;

}

.value-section h2{

font-size:42px;

}

.value-section .lede{

font-size:16px;

}

.value-section .row{

margin-top:55px !important;

}

.value-card{

padding:30px;

}

.value-card h3{

font-size:24px;

}

}

@media(max-width:768px){

.value-section{

padding:70px 0;

background-position:center;

}

.value-section h2{

font-size:34px;

line-height:1.2;

}

.value-section .lede{

font-size:15px;

line-height:1.7;

}

.value-card{

padding:24px;

border-radius:18px;

}

.value-card h3{

font-size:22px;

}

.value-card li{

font-size:15px;

}

.check-badge{

width:30px;

height:30px;

}

.value-section .cta-link{

padding:14px 28px;

font-size:15px;

}

}
  /* --- Welcome / feature section --- */
  .welcome-section{
    
    padding: 90px 0 100px;
    border-top:1px solid #EDEDED;
  }
  .welcome-section h2{
    font-family: var(--font-display);
    font-weight:800;
    font-size: clamp(26px, 3.2vw, 38px);
    color:white !important;
    text-align:center;
  }

 
  .welcome-section h2 .brand-hl{ color: var(--orange); }
  .welcome-section .lede{
    font-family: var(--font-body);
    color:#5C5C63;
    font-size:16px;
    line-height:1.75;
    max-width:820px;
    margin:16px auto 0;
    text-align:center;
  }
  .welcome-section .lede b{ color:#17171A; }


  /* --- Why Recycle With Us section --- */
  .why-recycle-section{
    position:relative;
    background: var(--black);
    padding: 90px 0 100px;
    overflow:hidden;
  }
  .why-recycle-section .wr-bg-svg{
    position:absolute;
    inset:0;
    width:100%;
    height:100%;
    z-index:0;
    opacity:.5;
  }
  .why-recycle-section::after{
    /* orange ambient glow, bottom-left */
    content:"";
    position:absolute;
    left:-8%; bottom:-15%;
    width:520px; height:520px;
    background: radial-gradient(circle, rgba(255,106,26,.16), transparent 70%);
    pointer-events:none;
    z-index:0;
  }
  .why-recycle-section .wr-grid{
    position:relative;
    z-index:1;
    display:grid;
    grid-template-columns: 1.1fr .9fr;
    gap:56px;
    align-items:center;
  }
  .why-recycle-section h2{
    font-family: var(--font-display);
    font-weight:800;
    font-size: clamp(28px, 3.2vw, 40px);
    color:#fff;
  }
  .why-recycle-section .wr-intro{
    font-family: var(--font-body);
    color: var(--gray-1);
    font-size:16px;
    line-height:1.7;
    margin-top:16px;
    max-width:52ch;
  }
  .wr-benefits{
    margin-top:26px;
    display:grid;
    gap:14px;
  }
  .wr-benefits li{
    display:flex;
    align-items:flex-start;
    gap:12px;
    font-family: var(--font-body);
    font-size:15px;
    color: var(--gray-1);
    line-height:1.5;
  }
  .wr-benefits .wr-dot{
    flex:0 0 auto;
    width:8px; height:8px;
    border-radius:50%;
    background: var(--orange);
    margin-top:7px;
  }

  .wr-card{
    background: var(--black-soft);
    border:1px solid var(--line-dark);
    border-radius: var(--r-lg);
    box-shadow: var(--shadow-card);
    padding:40px 34px 36px;
    text-align:center;
  }
  .wr-card .wr-car-svg{
    width:100%;
    max-width:280px;
    margin:0 auto 22px;
    display:block;
  }
  .wr-card h3{
    font-family: var(--font-display);
    font-weight:700;
    font-size:21px;
    color:#fff;
  }
  .wr-card p{
    font-family: var(--font-body);
    color: var(--gray-1);
    font-size:14.5px;
    line-height:1.6;
    margin-top:12px;
  }

  @media (max-width: 900px){
    .why-recycle-section .wr-grid{ grid-template-columns:1fr; gap:36px; }
  }
  @media (max-width: 600px){
    .why-recycle-section{ padding: 40px 0 60px; }
    .wr-card{ padding:32px 24px 30px; }
  }

  .feature-card{
    background:#fff;
    border:1px solid #EFEFEF;
    border-radius: var(--r-md);
    box-shadow: 0 14px 34px -24px rgba(20,20,20,.16);
    padding:36px 26px;
    text-align:center;
    height:100%;
    transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    animation: featureCardPulse 8s ease-in-out infinite;
  }
  .feature-card:hover{
    transform: translateY(-6px);
    box-shadow: 0 26px 50px -22px rgba(255,106,26,.28);
    border-color: rgba(255,106,26,.35);
  }
  .feature-card:hover,
  .feature-card:hover .feature-icon{
    animation-play-state: paused;
  }
  @keyframes featureCardPulse{
    0%, 100%{
      transform: translateY(0);
      box-shadow: 0 14px 34px -24px rgba(20,20,20,.16);
      border-color: #EFEFEF;
    }
    6%, 19%{
      transform: translateY(-6px);
      box-shadow: 0 26px 50px -22px rgba(255,106,26,.28);
      border-color: rgba(255,106,26,.35);
    }
    25%{
      transform: translateY(0);
      box-shadow: 0 14px 34px -24px rgba(20,20,20,.16);
      border-color: #EFEFEF;
    }
  }
  .welcome-section .row > div:nth-child(1) .feature-card{ animation-delay: 0s; }
  .welcome-section .row > div:nth-child(2) .feature-card{ animation-delay: 2s; }
  .welcome-section .row > div:nth-child(3) .feature-card{ animation-delay: 4s; }
  .welcome-section .row > div:nth-child(4) .feature-card{ animation-delay: 6s; }

  .feature-icon{
    width:74px; height:74px;
    margin:0 auto 20px;
    border-radius:50%;
    border:2px solid var(--orange);
    display:flex; align-items:center; justify-content:center;
    color: var(--orange);
    transition: background .25s ease, color .25s ease;
    animation: featureIconPulse 8s ease-in-out infinite;
  }
  .feature-card:hover .feature-icon{
    background: var(--orange);
    color:#fff;
  }
  @keyframes featureIconPulse{
    0%, 100%{ background: transparent; color: var(--orange); }
    6%, 19%{ background: var(--orange); color:#fff; }
    25%{ background: transparent; color: var(--orange); }
  }
  .welcome-section .row > div:nth-child(1) .feature-icon{ animation-delay: 0s; }
  .welcome-section .row > div:nth-child(2) .feature-icon{ animation-delay: 2s; }
  .welcome-section .row > div:nth-child(3) .feature-icon{ animation-delay: 4s; }
  .welcome-section .row > div:nth-child(4) .feature-icon{ animation-delay: 6s; }

  .feature-card h4{
    font-family: var(--font-display);
    font-weight:700;
    font-size:17px;
    color:#17171A;
    margin-bottom:10px;
  }
  .feature-card p{
    font-family: var(--font-body);
    font-size:14px;
    color:#6B6B72;
    line-height:1.6;
    margin:0;
  }

  /* --- Scroll-reveal animation --- */
  .reveal{
    opacity:0;
    transform: translateY(28px);
    transition: opacity .7s ease, transform .7s ease;
  }
  .reveal.in-view{ opacity:1; transform: translateY(0); }
  .reveal-delay-1{ transition-delay:.08s; }
  .reveal-delay-2{ transition-delay:.16s; }
  .reveal-delay-3{ transition-delay:.24s; }
  .reveal-delay-4{ transition-delay:.32s; }
  @media (prefers-reduced-motion: reduce){
    .reveal{ opacity:1 !important; transform:none !important; transition:none !important; }
    .value-card, .feature-card, .feature-icon, .check-badge{ animation:none !important; }
  }

  /* --- Mobile spacing fix (gap between value-section & welcome-section) --- */
  @media (max-width: 600px){
    .value-section{ padding: 50px 0 40px; }
    .welcome-section{ padding: 40px 0 60px; }
    .value-section .row.g-4.mt-4,
    .welcome-section .row.g-4.mt-4{ margin-top: 1rem !important; }
    .value-card{ padding: 26px 22px; }
    .feature-card{ padding: 28px 18px; }
    .value-section .lede,
    .welcome-section .lede{ margin-top: 14px; }
  }
</style>

<section class="value-section">
  <div class="container text-center">
    <span class="eyebrow-light reveal">Instant Valuation</span>
    <h2 class="reveal reveal-delay-1">Calculate Your Scrap Car's Value Instantly</h2>
    <p class="lede reveal reveal-delay-2">
      Want the fairest price for your scrap car? Our <b>weighbridge-linked valuation engine</b> gives you a guaranteed base quote in seconds. We then route your vehicle through our network of <b>RTO-authorised scrapping facilities</b>, who compete to raise your final payout — usually confirmed within <b>2–4 business hours</b>, with zero back-and-forth negotiation.
    </p>
    <a href="#quote" class="cta-link reveal reveal-delay-3">Get an instant scrap car quote here &rarr;</a>

    <div class="row g-4 mt-4 text-start">
      <div class="col-lg-6 reveal reveal-delay-2">
        <div class="value-card">
          <h3>Why Our Payouts Are Higher</h3>
          <ul>
            <li><span class="check-badge">
                <svg width="12" height="10" viewBox="0 0 12 10" fill="none"><path d="M1 5L4.5 8.5L11 1.5" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span> Our facility network competes to offer you the best market rate</li>
            <li><span class="check-badge">
                <svg width="12" height="10" viewBox="0 0 12 10" fill="none"><path d="M1 5L4.5 8.5L11 1.5" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span> Extra compensation for in-demand, reusable parts</li>
            <li><span class="check-badge">
                <svg width="12" height="10" viewBox="0 0 12 10" fill="none"><path d="M1 5L4.5 8.5L11 1.5" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span> No hidden fees or deductions for doorstep pickup</li>
            <li><span class="check-badge">
                <svg width="12" height="10" viewBox="0 0 12 10" fill="none"><path d="M1 5L4.5 8.5L11 1.5" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span> Instant payment the moment your vehicle is collected</li>
            <li><span class="check-badge">
                <svg width="12" height="10" viewBox="0 0 12 10" fill="none"><path d="M1 5L4.5 8.5L11 1.5" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span> More money in your account, less hassle for you</li>
          </ul>
        </div>
      </div>
      <div class="col-lg-6 reveal reveal-delay-3">
        <div class="value-card">
          <h3>What Decides Your Car's Scrap Value</h3>
          <ul>
            <li><span class="check-badge">
                <svg width="12" height="10" viewBox="0 0 12 10" fill="none"><path d="M1 5L4.5 8.5L11 1.5" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span> Overall vehicle weight and metal content</li>
            <li><span class="check-badge">
                <svg width="12" height="10" viewBox="0 0 12 10" fill="none"><path d="M1 5L4.5 8.5L11 1.5" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span> Current market rates for recyclable materials</li>
            <li><span class="check-badge">
                <svg width="12" height="10" viewBox="0 0 12 10" fill="none"><path d="M1 5L4.5 8.5L11 1.5" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span> Condition of high-value components</li>
            <li><span class="check-badge">
                <svg width="12" height="10" viewBox="0 0 12 10" fill="none"><path d="M1 5L4.5 8.5L11 1.5" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span> Age, brand and model of your vehicle</li>
            <li><span class="check-badge">
                <svg width="12" height="10" viewBox="0 0 12 10" fill="none"><path d="M1 5L4.5 8.5L11 1.5" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span> Demand for specific parts in the recycling market</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- =========================================================
     SECTION: Welcome / Why ScrapGaadi (feature grid)
     ========================================================= -->
<section class="welcome-section">
  <div class="container">
    <h2 class="reveal">Welcome to <span class="brand-hl">ScrapGaadi</span></h2>
   <p class="lede reveal reveal-delay-1">
    <b style="color:#ff6a1a;">ScrapGaadi</b>
    <span style="color:#ffffff;">
        is India's transparent platform for scrapping and de-registering End-of-Life Vehicles (ELVs). Our vehicle-specific, algorithm-driven quotation system guarantees you the fairest price, while our experienced team handles every bit of RTO paperwork — start to finish.
    </span>
</p>

    <div class="row g-4 mt-4">
      <div class="col-6 col-lg-3 reveal reveal-delay-1">
        <div class="feature-card">
          <div class="feature-icon">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <rect x="2" y="6" width="20" height="12" rx="2"/>
              <circle cx="12" cy="12" r="3"/>
              <path d="M6 9v.01M18 15v.01"/>
            </svg>
          </div>
          <h4>Best Price</h4>
          <p>On-time, up-front payment credited digitally the moment your vehicle is picked up.</p>
        </div>
      </div>
      <div class="col-6 col-lg-3 reveal reveal-delay-2">
        <div class="feature-card">
          <div class="feature-icon">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M6 2h9l5 5v15a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V3a1 1 0 0 1 1-1z"/>
              <path d="M14 2v5h5"/>
              <path d="M8 13h8M8 17h5"/>
            </svg>
          </div>
          <h4>Documentation</h4>
          <p>End-to-end handling of RC cancellation and MoRTH paperwork, fully transparent.</p>
        </div>
      </div>
      <div class="col-6 col-lg-3 reveal reveal-delay-3">
        <div class="feature-card">
          <div class="feature-icon">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="4" width="18" height="12" rx="1.5"/>
              <path d="M2 20h20M9 16v4M15 16v4"/>
            </svg>
          </div>
          <h4>Online Evaluation</h4>
          <p>Submit your car's details online and our team calls back with a quote right away.</p>
        </div>
      </div>
      <div class="col-6 col-lg-3 reveal reveal-delay-4">
        <div class="feature-card">
          <div class="feature-icon">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="9" cy="8" r="3.2"/>
              <path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/>
              <circle cx="17.5" cy="9" r="2.4"/>
              <path d="M15.7 14.2c2.7.4 4.8 2.7 4.8 5.8"/>
            </svg>
          </div>
          <h4>Expert Advice</h4>
          <p>Our specialists guide you through the vehicle scrapping process and government policy.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- =========================================================
     SECTION: Why Recycle With Us
     ========================================================= -->
<section class="why-recycle-section">

  <!-- Decorative background SVG (dotted road + faint car outline) -->
  <svg class="wr-bg-svg" viewBox="0 0 1280 600" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <defs>
      <pattern id="wrDots" width="34" height="34" patternUnits="userSpaceOnUse">
        <circle cx="2" cy="2" r="1.4" fill="rgba(255,106,26,.18)"/>
      </pattern>
    </defs>
    <rect width="1280" height="600" fill="url(#wrDots)"/>
    <path d="M40 470 H1240" stroke="rgba(255,255,255,.06)" stroke-width="2" stroke-dasharray="14 12"/>
    <g transform="translate(760,90)" opacity=".07" stroke="#FF6A1A" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round">
      <path d="M20 60 L45 20 H155 L185 60 H210 A15 15 0 0 1 210 90 H10 A15 15 0 0 1 10 60 Z"/>
      <circle cx="55" cy="90" r="16"/>
      <circle cx="170" cy="90" r="16"/>
      <path d="M45 60 H185"/>
    </g>
  </svg>

  <div class="container wr-grid">
    <div class="reveal">
      <h2>Why Recycle Your Car With <span style="color:var(--orange)">Us?</span></h2>
      <p class="wr-intro">
        Don't let an old vehicle sit idle. Scrap it through a Registered Vehicle Scrapping Facility and turn it into cash, paperwork relief, and a cleaner environment — all handled by our team.
      </p>
      <ul class="wr-benefits">
        <li><span class="wr-dot"></span> Automatic RC cancellation with the RTO</li>
        <li><span class="wr-dot"></span> Attractive scrap incentives on eligible vehicles</li>
        <li><span class="wr-dot"></span> Full benefit of the Vehicle Scrapping Policy</li>
        <li><span class="wr-dot"></span> Legally compliant dismantling process</li>
        <li><span class="wr-dot"></span> Digitally signed certificates for your records</li>
        <li><span class="wr-dot"></span> Possible discount on road tax for your next vehicle</li>
        <li><span class="wr-dot"></span> 100% digital, transparent process — no paperwork hassle for you</li>
      </ul>
    </div>

    <div class="reveal reveal-delay-2">
      <div class="wr-card">
        <svg class="wr-car-svg" viewBox="0 0 260 150" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
          <!-- car body -->
          <path d="M28 100 L45 55 Q52 42 68 42 H175 Q192 42 200 55 L218 100"
                fill="none" stroke="#FF6A1A" stroke-width="4" stroke-linejoin="round" stroke-linecap="round"/>
          <path d="M15 100 H232 A12 12 0 0 1 244 112 V118 H3 V112 A12 12 0 0 1 15 100 Z"
                fill="rgba(255,106,26,.10)" stroke="#FF6A1A" stroke-width="4" stroke-linejoin="round"/>
          <path d="M62 48 L74 76 H172 L182 48" fill="none" stroke="#FF6A1A" stroke-width="3" stroke-linejoin="round"/>
          <line x1="123" y1="48" x2="123" y2="76" stroke="#FF6A1A" stroke-width="3"/>
          <!-- wheels -->
          <circle cx="70" cy="118" r="18" fill="var(--black-soft)" stroke="#FF6A1A" stroke-width="4"/>
          <circle cx="70" cy="118" r="6" fill="#FF6A1A"/>
          <circle cx="188" cy="118" r="18" fill="var(--black-soft)" stroke="#FF6A1A" stroke-width="4"/>
          <circle cx="188" cy="118" r="6" fill="#FF6A1A"/>
          <!-- recycle arrows above -->
          <g transform="translate(129,14)" stroke="#FF6A1A" stroke-width="3" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path d="M-16 6 A18 18 0 0 1 4 -12"/>
            <path d="M-2 -14 L4 -12 L2 -4"/>
            <path d="M16 -6 A18 18 0 0 1 -4 12"/>
            <path d="M2 14 L-4 12 L-2 4"/>
          </g>
        </svg>
        <h3>Certificate of Deposit</h3>
        <p>Issued directly by MoRTH once your vehicle is scrapped — this certificate is also transferable, so you can pass on its benefit when buying your next vehicle.</p>
      </div>
    </div>
  </div>
</section>

<script>
  // Scroll-reveal for the two sections above (IntersectionObserver, self-contained)
  document.addEventListener('DOMContentLoaded', function () {
    var revealEls = document.querySelectorAll('.reveal');
    if (!('IntersectionObserver' in window)) {
      revealEls.forEach(function (el) { el.classList.add('in-view'); });
      return;
    }
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('in-view');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15 });
    revealEls.forEach(function (el) { observer.observe(el); });
  });
</script>


<!-- Tailwind CDN & FontAwesome -->
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- AOS (Animate On Scroll) CSS & JS -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<style>
    /* Subtle Paper Texture & Auto-Highlight CSS Classes */
    .paper-card {
        background: #ffffff;
        background-image: radial-gradient(#e5e7eb 0.75px, transparent 0.75px);
        background-size: 12px 12px;
        box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.02);
    }
    
    /* JS-triggered auto active step class */
    .step-card.active-step {
        border-color: #f59e0b !important;
        transform: translateY(-8px);
        box-shadow: 0 20px 25px -5px rgba(245, 158, 11, 0.15), 0 10px 10px -5px rgba(245, 158, 11, 0.04) !important;
    }

    .step-card.active-step .step-icon {
        background-color: #f59e0b !important;
        color: #ffffff !important;
        border-style: solid !important;
        transform: rotate(12deg) scale(1.1);
    }
</style>

<!-- SECTION START -->
<section class="py-16 md:py-24 bg-gray-50 text-gray-800 relative overflow-hidden">
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Section Header -->
        <div class="text-center max-w-2xl mx-auto mb-16" data-aos="fade-down" data-aos-duration="1000">
            <span class="inline-block px-4 py-1.5 bg-amber-100 text-amber-700 text-xs font-bold uppercase tracking-wider rounded-full mb-3 shadow-sm">
                Simple & Fast Process
            </span>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-gray-900 tracking-tight">
                How It Works
            </h2>
            <div class="w-16 h-1 bg-amber-500 mx-auto my-4 rounded-full"></div>
            <p class="text-base sm:text-lg text-gray-600">
                <strong class="text-gray-900">ScrapGaadi</strong> makes your car selling process smooth, transparent, and completely hassle-free.
            </p>
        </div>

        <!-- Main Layout: Grid with Image on Left & Cards on Right -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
            
            <!-- LEFT COLUMN: Paper Style Image Card -->
            <div class="lg:col-span-4 relative rounded-3xl overflow-hidden border border-gray-200 paper-card shadow-xl group min-h-[380px] lg:min-h-full" 
                 data-aos="fade-right" 
                 data-aos-duration="1000">
                
                <img 
                    src="images/scrapgaadi.png" 
                    alt="Car Inspection & Selling" 
                    class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700"
                />
                
                <!-- Overlay Gradient -->
                <div class="absolute inset-0 bg-gradient-to-t from-gray-900/90 via-gray-900/30 to-transparent flex flex-col justify-end p-8">
                    <span class="inline-block px-3 py-1 bg-amber-500 text-white text-xs font-bold rounded-full w-max mb-3 uppercase tracking-wider shadow-md">
                        Doorstep Service
                    </span>
                    <h3 class="text-2xl sm:text-3xl font-extrabold text-white leading-tight">
                        Sell Your Car <br/><span class="text-amber-400">In 30 Minutes</span>
                    </h3>
                    <p class="text-sm text-gray-200 mt-2">Free inspection & instant payment directly to your bank account.</p>
                </div>
            </div>

            <!-- RIGHT COLUMN: Paper Steps Grid -->
            <div class="lg:col-span-8 flex flex-col justify-between gap-6">
                
                <!-- Top 3 Steps -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    
                    <!-- Step 01 -->
                    <div class="step-card paper-card p-6 rounded-2xl border border-gray-200 hover:border-amber-500 hover:shadow-xl hover:-translate-y-2 transition-all duration-500 text-center flex flex-col items-center cursor-pointer"
                         data-aos="fade-up" 
                         data-aos-delay="100">
                        <div class="step-icon w-16 h-16 mb-4 rounded-full bg-amber-50 border-2 border-dashed border-amber-400 flex items-center justify-center text-amber-600 transition-all duration-300 shadow-sm">
                            <i class="fa-solid fa-calendar-check text-2xl"></i>
                        </div>
                        <span class="text-[11px] font-bold text-amber-600 uppercase tracking-widest">Step 01</span>
                        <h4 class="text-lg font-bold text-gray-900 mt-1 mb-2">1. Appointment</h4>
                        <p class="text-xs text-gray-500 leading-relaxed">Book an appointment by filling the accurate details of your car in just a few clicks.</p>
                    </div>

                    <!-- Step 02 -->
                    <div class="step-card paper-card p-6 rounded-2xl border border-gray-200 hover:border-amber-500 hover:shadow-xl hover:-translate-y-2 transition-all duration-500 text-center flex flex-col items-center cursor-pointer"
                         data-aos="fade-up" 
                         data-aos-delay="200">
                        <div class="step-icon w-16 h-16 mb-4 rounded-full bg-amber-50 border-2 border-dashed border-amber-400 flex items-center justify-center text-amber-600 transition-all duration-300 shadow-sm">
                            <i class="fa-solid fa-car-tunnel text-2xl"></i>
                        </div>
                        <span class="text-[11px] font-bold text-amber-600 uppercase tracking-widest">Step 02</span>
                        <h4 class="text-lg font-bold text-gray-900 mt-1 mb-2">2. Inspection</h4>
                        <p class="text-xs text-gray-500 leading-relaxed">Our engineer comes to your home and performs a quick, comprehensive car inspection.</p>
                    </div>

                    <!-- Step 03 -->
                    <div class="step-card paper-card p-6 rounded-2xl border border-gray-200 hover:border-amber-500 hover:shadow-xl hover:-translate-y-2 transition-all duration-500 text-center flex flex-col items-center cursor-pointer"
                         data-aos="fade-up" 
                         data-aos-delay="300">
                        <div class="step-icon w-16 h-16 mb-4 rounded-full bg-amber-50 border-2 border-dashed border-amber-400 flex items-center justify-center text-amber-600 transition-all duration-300 shadow-sm">
                            <i class="fa-solid fa-hand-holding-dollar text-2xl"></i>
                        </div>
                        <span class="text-[11px] font-bold text-amber-600 uppercase tracking-widest">Step 03</span>
                        <h4 class="text-lg font-bold text-gray-900 mt-1 mb-2">3. Payment</h4>
                        <p class="text-xs text-gray-500 leading-relaxed">We offer the best market price and instant settlement straight into your bank account.</p>
                    </div>

                </div>

                <!-- Bottom 2 Steps -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    
                    <!-- Step 04 -->
                    <div class="step-card paper-card p-6 rounded-2xl border border-gray-200 hover:border-amber-500 hover:shadow-xl hover:-translate-y-2 transition-all duration-500 text-center flex flex-col items-center cursor-pointer"
                         data-aos="fade-up" 
                         data-aos-delay="400">
                        <div class="step-icon w-16 h-16 mb-4 rounded-full bg-amber-50 border-2 border-dashed border-amber-400 flex items-center justify-center text-amber-600 transition-all duration-300 shadow-sm">
                            <i class="fa-solid fa-file-signature text-2xl"></i>
                        </div>
                        <span class="text-[11px] font-bold text-amber-600 uppercase tracking-widest">Step 04</span>
                        <h4 class="text-lg font-bold text-gray-900 mt-1 mb-2">4. Documentation</h4>
                        <p class="text-xs text-gray-500 leading-relaxed">We need one government ID as proof of identity along with a photocopy of your RC.</p>
                    </div>

                    <!-- Step 05 -->
                    <div class="step-card paper-card p-6 rounded-2xl border border-gray-200 hover:border-amber-500 hover:shadow-xl hover:-translate-y-2 transition-all duration-500 text-center flex flex-col items-center cursor-pointer"
                         data-aos="fade-up" 
                         data-aos-delay="500">
                        <div class="step-icon w-16 h-16 mb-4 rounded-full bg-amber-50 border-2 border-dashed border-amber-400 flex items-center justify-center text-amber-600 transition-all duration-300 shadow-sm">
                            <i class="fa-solid fa-handshake text-2xl"></i>
                        </div>
                        <span class="text-[11px] font-bold text-amber-600 uppercase tracking-widest">Step 05</span>
                        <h4 class="text-lg font-bold text-gray-900 mt-1 mb-2">5. Deal</h4>
                        <p class="text-xs text-gray-500 leading-relaxed">Congratulations! We will provide you a delivery receipt with buying and selling terms.</p>
                    </div>

                </div>

            </div>

        </div>

    </div>
</section>

<!-- Scripts -->
<script>
    // Initialize AOS
    AOS.init({
        duration: 800,
        once: false,
        mirror: true
    });

    // JavaScript Auto-Highlight Loop Script
    document.addEventListener("DOMContentLoaded", () => {
        const cards = document.querySelectorAll('.step-card');
        let currentIndex = 0;
        let intervalId = null;

        function highlightNextCard() {
            // Remove active state from all cards
            cards.forEach(card => card.classList.remove('active-step'));
            
            // Add active state to current card
            if(cards[currentIndex]) {
                cards[currentIndex].classList.add('active-step');
            }
            
            // Loop through indices
            currentIndex = (currentIndex + 1) % cards.length;
        }

        // Start Auto Loop Every 2 Seconds
        function startLoop() {
            if(!intervalId) {
                intervalId = setInterval(highlightNextCard, 2000);
            }
        }

        // Stop Auto Loop when user hovers over any card
        function stopLoop() {
            clearInterval(intervalId);
            intervalId = null;
            cards.forEach(card => card.classList.remove('active-step'));
        }

        startLoop();

        // Pause loop on mouse hover
        cards.forEach(card => {
            card.addEventListener('mouseenter', stopLoop);
            card.addEventListener('mouseleave', startLoop);
        });
    });
</script>
<!-- SECTION END -->




<!-- FontAwesome & Tailwind CDN (Include in head if not already present) -->
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- SERVICES SECTION START -->
<section class="py-16 md:py-24 bg-slate-900 text-white relative overflow-hidden">
    
    <!-- Aesthetic Background Lighting Gradients -->
    <div class="absolute top-1/4 left-0 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-10 right-0 w-96 h-96 bg-orange-600/10 rounded-full blur-3xl pointer-events-none"></div>
    
    <!-- Background Grid Pattern -->
    <div class="absolute inset-0 opacity-5 bg-[radial-gradient(#f59e0b_1px,transparent_1px)] [background-size:24px_24px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Section Header -->
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 bg-amber-500/10 border border-amber-500/30 text-amber-400 text-xs font-bold uppercase tracking-widest rounded-full mb-4 shadow-inner">
                <i class="fa-solid fa-star text-[10px]"></i> Premium Car Scrappaging
            </span>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-black text-white tracking-tight">
                Our Services & Benefits
            </h2>
            <div class="w-20 h-1.5 bg-gradient-to-r from-amber-500 to-orange-500 mx-auto my-5 rounded-full"></div>
            <p class="text-gray-400 text-sm sm:text-base leading-relaxed">
                We provide end-to-end, legally compliant, and hassle-free vehicle scrappage solutions with 100% peace of mind.
            </p>
        </div>

        <!-- Bento Style Cards Grid (8 Cards) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            
            <!-- Card 1: Scrappaging Policy -->
            <div class="group relative bg-slate-800/60 backdrop-blur-md rounded-2xl border border-slate-700/60 overflow-hidden hover:border-amber-500/50 hover:shadow-[0_10px_30px_rgba(245,158,11,0.2)] hover:-translate-y-2 transition-all duration-500 flex flex-col justify-between">
                <div class="relative h-44 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1583121274602-3e2820c69888?auto=format&fit=crop&w=600&q=80" alt="Scrappage Policy" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent"></div>
                    <span class="absolute top-3 left-3 bg-slate-900/80 backdrop-blur-md text-amber-400 p-2.5 rounded-xl border border-amber-500/30 text-sm shadow-lg">
                        <i class="fa-solid fa-shield-halved"></i>
                    </span>
                </div>
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-white mb-2 group-hover:text-amber-400 transition-colors">Scrappage Policy Compliant</h3>
                        <p class="text-gray-400 text-xs leading-relaxed">We strictly adhere to the Vehicle Scrappage Policy, ensuring a legally certified & secure process.</p>
                    </div>
                </div>
            </div>

            <!-- Card 2: Hassle Free Process -->
            <div class="group relative bg-slate-800/60 backdrop-blur-md rounded-2xl border border-slate-700/60 overflow-hidden hover:border-amber-500/50 hover:shadow-[0_10px_30px_rgba(245,158,11,0.2)] hover:-translate-y-2 transition-all duration-500 flex flex-col justify-between">
                <div class="relative h-44 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=600&q=80" alt="Hassle Free" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent"></div>
                    <span class="absolute top-3 left-3 bg-slate-900/80 backdrop-blur-md text-amber-400 p-2.5 rounded-xl border border-amber-500/30 text-sm shadow-lg">
                        <i class="fa-solid fa-couch"></i>
                    </span>
                </div>
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-white mb-2 group-hover:text-amber-400 transition-colors">Hassle Free Process</h3>
                        <p class="text-gray-400 text-xs leading-relaxed">Leave your worries with us and relax at home. We handle all ELV recycling paperwork.</p>
                    </div>
                </div>
            </div>

            <!-- Card 3: Safe & Secure ELV -->
            <div class="group relative bg-slate-800/60 backdrop-blur-md rounded-2xl border border-slate-700/60 overflow-hidden hover:border-amber-500/50 hover:shadow-[0_10px_30px_rgba(245,158,11,0.2)] hover:-translate-y-2 transition-all duration-500 flex flex-col justify-between">
                <div class="relative h-44 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1517524008697-84bbe3c3fd98?auto=format&fit=crop&w=600&q=80" alt="Safe Scrapping" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent"></div>
                    <span class="absolute top-3 left-3 bg-slate-900/80 backdrop-blur-md text-amber-400 p-2.5 rounded-xl border border-amber-500/30 text-sm shadow-lg">
                        <i class="fa-solid fa-recycle"></i>
                    </span>
                </div>
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-white mb-2 group-hover:text-amber-400 transition-colors">Safe & Secure ELV</h3>
                        <p class="text-gray-400 text-xs leading-relaxed">Our process is secure, traceable, and fully aligned with govt scrappage guidelines.</p>
                    </div>
                </div>
            </div>

            <!-- Card 4: Free Car Pickup -->
            <div class="group relative bg-slate-800/60 backdrop-blur-md rounded-2xl border border-slate-700/60 overflow-hidden hover:border-amber-500/50 hover:shadow-[0_10px_30px_rgba(245,158,11,0.2)] hover:-translate-y-2 transition-all duration-500 flex flex-col justify-between">
                <div class="relative h-44 overflow-hidden">
                    <img src="images/free-pickup.png" alt="Free Pickup" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent"></div>
                    <span class="absolute top-3 left-3 bg-slate-900/80 backdrop-blur-md text-amber-400 p-2.5 rounded-xl border border-amber-500/30 text-sm shadow-lg">
                        <i class="fa-solid fa-truck-pickup"></i>
                    </span>
                </div>
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-white mb-2 group-hover:text-amber-400 transition-colors">Free Car Pickup</h3>
                        <p class="text-gray-400 text-xs leading-relaxed">We pick up your car directly from your house. Save time and avoid transport costs.</p>
                    </div>
                </div>
            </div>

            <!-- Card 5: Instant Payment -->
            <div class="group relative bg-slate-800/60 backdrop-blur-md rounded-2xl border border-slate-700/60 overflow-hidden hover:border-amber-500/50 hover:shadow-[0_10px_30px_rgba(245,158,11,0.2)] hover:-translate-y-2 transition-all duration-500 flex flex-col justify-between">
                <div class="relative h-44 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1559526324-4b87b5e36e44?auto=format&fit=crop&w=600&q=80" alt="Instant Payment" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent"></div>
                    <span class="absolute top-3 left-3 bg-slate-900/80 backdrop-blur-md text-amber-400 p-2.5 rounded-xl border border-amber-500/30 text-sm shadow-lg">
                        <i class="fa-solid fa-money-bill-wave"></i>
                    </span>
                </div>
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-white mb-2 group-hover:text-amber-400 transition-colors">Instant Payment</h3>
                        <p class="text-gray-400 text-xs leading-relaxed">Your ELV will not leave your site until full payment is safely transferred to your account.</p>
                    </div>
                </div>
            </div>

            <!-- Card 6: Peace of Mind -->
            <div class="group relative bg-slate-800/60 backdrop-blur-md rounded-2xl border border-slate-700/60 overflow-hidden hover:border-amber-500/50 hover:shadow-[0_10px_30px_rgba(245,158,11,0.2)] hover:-translate-y-2 transition-all duration-500 flex flex-col justify-between">
                <div class="relative h-44 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=600&q=80" alt="Peace of Mind" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent"></div>
                    <span class="absolute top-3 left-3 bg-slate-900/80 backdrop-blur-md text-amber-400 p-2.5 rounded-xl border border-amber-500/30 text-sm shadow-lg">
                        <i class="fa-solid fa-heart-pulse"></i>
                    </span>
                </div>
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-white mb-2 group-hover:text-amber-400 transition-colors">Peace of Mind</h3>
                        <p class="text-gray-400 text-xs leading-relaxed">Every step we take is focused on making your car selling experience 100% worry-free.</p>
                    </div>
                </div>
            </div>

            <!-- Card 7: No Reuse No Resell -->
            <div class="group relative bg-slate-800/60 backdrop-blur-md rounded-2xl border border-slate-700/60 overflow-hidden hover:border-amber-500/50 hover:shadow-[0_10px_30px_rgba(245,158,11,0.2)] hover:-translate-y-2 transition-all duration-500 flex flex-col justify-between">
                <div class="relative h-44 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1687867455818-0701641199c8?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="No Resell" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent"></div>
                    <span class="absolute top-3 left-3 bg-slate-900/80 backdrop-blur-md text-amber-400 p-2.5 rounded-xl border border-amber-500/30 text-sm shadow-lg">
                        <i class="fa-solid fa-ban"></i>
                    </span>
                </div>
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-white mb-2 group-hover:text-amber-400 transition-colors">No Reuse No Resell</h3>
                        <p class="text-gray-400 text-xs leading-relaxed">Your vehicle is strictly dismantled and recycled—never resold or misused anywhere.</p>
                    </div>
                </div>
            </div>

            <!-- Card 8: Professional & Reliable -->
            <div class="group relative bg-slate-800/60 backdrop-blur-md rounded-2xl border border-slate-700/60 overflow-hidden hover:border-amber-500/50 hover:shadow-[0_10px_30px_rgba(245,158,11,0.2)] hover:-translate-y-2 transition-all duration-500 flex flex-col justify-between">
                <div class="relative h-44 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1603714228681-b399854b8f80?q=80&w=1160&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Professional Team" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent"></div>
                    <span class="absolute top-3 left-3 bg-slate-900/80 backdrop-blur-md text-amber-400 p-2.5 rounded-xl border border-amber-500/30 text-sm shadow-lg">
                        <i class="fa-solid fa-headset"></i>
                    </span>
                </div>
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-white mb-2 group-hover:text-amber-400 transition-colors">Professional & Reliable</h3>
                        <p class="text-gray-400 text-xs leading-relaxed">Dedicated support team to guide you through policy details and govt incentives.</p>
                    </div>
                </div>
            </div>

        </div>

        <!-- Bottom CTA Bar -->
        <div class="mt-14 bg-gradient-to-r from-amber-500 to-orange-500 p-8 rounded-3xl shadow-2xl flex flex-col sm:flex-row items-center justify-between gap-6">
            <div>
                <h4 class="text-2xl font-extrabold text-slate-950">Ready to Scrappage Your Old Vehicle?</h4>
                <p class="text-slate-900 font-medium text-sm mt-1">Get instant price valuation and free door-step pickup today.</p>
            </div>
            <a href="tel:+919999999999" class="px-8 py-4 bg-slate-950 text-white font-bold rounded-2xl hover:bg-slate-900 hover:scale-105 transition-all duration-300 shadow-xl text-sm whitespace-nowrap">
                <i class="fa-solid fa-phone mr-2 text-amber-400"></i> Get Free Quote
            </a>
        </div>

    </div>
</section>
<!-- SERVICES SECTION END -->

<!-- Include Dependencies (Tailwind, FontAwesome & AOS Animation) -->
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<style>
    /* Clean Light Paper Texture Effect */
    .paper-section {
        background-color: #faf9f5;
        background-image: 
            radial-gradient(#e2e8f0 0.8px, transparent 0.8px), 
            linear-gradient(to right, rgba(0, 0, 0, 0.01) 1px, transparent 1px);
        background-size: 16px 16px, 100% 100%;
    }

    /* Paper Card Styling */
    .paper-card {
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(226, 232, 240, 0.9);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.04), 0 4px 6px -2px rgba(0, 0, 0, 0.02);
    }

    /* Floating Image Badge Animation */
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-8px); }
    }
    .animate-float {
        animation: float 4s ease-in-out infinite;
    }

    /* Auto Active JS Loop Class - Mobile Smooth Transition */
    .feature-item.active-item {
        border-color: #f59e0b !important;
        background-color: #ffffff !important;
        transform: translateY(-2px) scale(1.01);
        box-shadow: 0 12px 24px -5px rgba(245, 158, 11, 0.18) !important;
    }

    @media (min-width: 640px) {
        .feature-item.active-item {
            transform: translateX(10px) scale(1.02);
        }
    }

    .feature-item.active-item .feature-icon {
        background-color: #f59e0b !important;
        color: #ffffff !important;
        border-color: #f59e0b !important;
        transform: rotate(10deg) scale(1.08);
    }
</style>

<!-- WHY CHOOSE US SECTION START -->
<section class="py-10 sm:py-16 md:py-24 paper-section text-gray-800 relative overflow-hidden">
    
    <!-- Background Subtle Animated Blobs -->
    <div class="absolute -top-24 -left-24 w-72 h-72 sm:w-96 sm:h-96 bg-amber-400/10 rounded-full blur-3xl pointer-events-none animate-pulse"></div>
    <div class="absolute -bottom-24 -right-24 w-72 h-72 sm:w-96 sm:h-96 bg-orange-400/10 rounded-full blur-3xl pointer-events-none animate-pulse" style="animation-delay: 2s;"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            
            <!-- LEFT COLUMN: Image with Mobile Friendly Badges -->
            <div class="lg:col-span-6 relative" data-aos="fade-right" data-aos-duration="800">
                
                <!-- Main Image Container -->
                <div class="relative rounded-2xl sm:rounded-3xl overflow-hidden p-2 sm:p-3 paper-card border border-amber-200/80 shadow-xl group">
                    <div class="relative h-[260px] xs:h-[320px] sm:h-[450px] rounded-xl sm:rounded-2xl overflow-hidden">
                        <img 
                            src="images/gaadibechoimage.png" 
                            alt="Car Scrap & Yard Inspection" 
                            class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700"
                        />
                        <div class="absolute inset-0 bg-gradient-to-t from-gray-900/50 via-transparent to-transparent"></div>
                    </div>

                    <!-- Floating Badges: Desktop Absolute Overlay -->
                    <div class="hidden sm:flex absolute top-6 right-6 bg-white/95 backdrop-blur-md px-4 py-2.5 rounded-2xl shadow-xl border border-gray-100 items-center gap-3 animate-float z-20">
                        <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center font-bold">
                            <i class="fa-solid fa-certificate text-base"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-900">Govt Certified</p>
                            <p class="text-[10px] text-gray-500">100% Legal Scrappage</p>
                        </div>
                    </div>

                    <div class="hidden sm:flex absolute bottom-6 left-6 bg-white/95 backdrop-blur-md px-4 py-2.5 rounded-2xl shadow-xl border border-gray-100 items-center gap-3 animate-float z-20" style="animation-delay: 1.5s;">
                        <div class="w-9 h-9 rounded-xl bg-green-100 text-green-600 flex items-center justify-center font-bold">
                            <i class="fa-solid fa-truck-fast text-base"></i>
                        </div>
                        <div>
                            <p class="text-xs font-extrabold text-gray-900">24 Hour Pickup</p>
                            <p class="text-[10px] text-gray-500">Doorstep Evaluation</p>
                        </div>
                    </div>
                </div>

                <!-- Mobile Badges: Integrated Grid Below Image (Fixes Overlap & Mobile UX) -->
                <div class="grid grid-cols-2 gap-3 mt-3 sm:hidden">
                    <div class="bg-white/90 backdrop-blur-md p-3 rounded-xl border border-amber-200/60 shadow-sm flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center font-bold flex-shrink-0">
                            <i class="fa-solid fa-certificate text-xs"></i>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold text-gray-900 leading-tight">Govt Certified</p>
                            <p class="text-[9px] text-gray-500 leading-tight">100% Legal</p>
                        </div>
                    </div>

                    <div class="bg-white/90 backdrop-blur-md p-3 rounded-xl border border-green-200/60 shadow-sm flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-green-100 text-green-600 flex items-center justify-center font-bold flex-shrink-0">
                            <i class="fa-solid fa-truck-fast text-xs"></i>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold text-gray-900 leading-tight">24h Pickup</p>
                            <p class="text-[9px] text-gray-500 leading-tight">Doorstep Service</p>
                        </div>
                    </div>
                </div>

            </div>

            <!-- RIGHT COLUMN: Features List -->
            <div class="lg:col-span-6 flex flex-col justify-center">
                
                <!-- Section Header -->
                <div class="mb-6 sm:mb-8 text-center sm:text-left" data-aos="fade-down" data-aos-duration="600">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1 bg-amber-100 text-amber-800 text-[11px] sm:text-xs font-bold uppercase tracking-widest rounded-full mb-2.5 shadow-sm border border-amber-200">
                        <i class="fa-solid fa-award text-amber-600"></i> Why Choose Us
                    </span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-gray-900 tracking-tight leading-snug">
                        We Provide The Best <br class="hidden sm:inline"/>Car Scrappage Experience
                    </h2>
                    <div class="w-12 sm:w-16 h-1 bg-amber-500 my-3 sm:my-4 rounded-full mx-auto sm:mx-0"></div>
                </div>

                <!-- Features Container -->
                <div class="space-y-3.5 sm:space-y-4">
                    
                    <!-- Feature Item 1 -->
                    <div class="feature-item paper-card p-4 sm:p-5 rounded-xl sm:rounded-2xl border border-gray-200/80 hover:border-amber-500 hover:bg-white transition-all duration-300 flex items-start gap-3.5 sm:gap-5 cursor-pointer shadow-sm"
                         data-aos="fade-up" 
                         data-aos-delay="100">
                        <div class="feature-icon w-11 h-11 sm:w-14 sm:h-14 rounded-xl sm:rounded-2xl bg-amber-50 border border-dashed sm:border-2 border-amber-400 flex-shrink-0 flex items-center justify-center text-amber-600 transition-all duration-300 shadow-sm mt-0.5">
                            <i class="fa-solid fa-user-gear text-lg sm:text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-base sm:text-lg font-bold text-gray-900 mb-0.5 sm:mb-1">Expert Vehicle Inspection</h3>
                            <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                                Our expert inspector will do a proper check to give unbiased and fair feedback for your used or scrap car.
                            </p>
                        </div>
                    </div>

                    <!-- Feature Item 2 -->
                    <div class="feature-item paper-card p-4 sm:p-5 rounded-xl sm:rounded-2xl border border-gray-200/80 hover:border-amber-500 hover:bg-white transition-all duration-300 flex items-start gap-3.5 sm:gap-5 cursor-pointer shadow-sm"
                         data-aos="fade-up" 
                         data-aos-delay="200">
                        <div class="feature-icon w-11 h-11 sm:w-14 sm:h-14 rounded-xl sm:rounded-2xl bg-amber-50 border border-dashed sm:border-2 border-amber-400 flex-shrink-0 flex items-center justify-center text-amber-600 transition-all duration-300 shadow-sm mt-0.5">
                            <i class="fa-solid fa-indian-rupee-sign text-lg sm:text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-base sm:text-lg font-bold text-gray-900 mb-0.5 sm:mb-1">Best in Market Price</h3>
                            <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                                Get maximum valuation and guaranteed best market price along with complete hassle-free legal documentation.
                            </p>
                        </div>
                    </div>

                    <!-- Feature Item 3 -->
                    <div class="feature-item paper-card p-4 sm:p-5 rounded-xl sm:rounded-2xl border border-gray-200/80 hover:border-amber-500 hover:bg-white transition-all duration-300 flex items-start gap-3.5 sm:gap-5 cursor-pointer shadow-sm"
                         data-aos="fade-up" 
                         data-aos-delay="300">
                        <div class="feature-icon w-11 h-11 sm:w-14 sm:h-14 rounded-xl sm:rounded-2xl bg-amber-50 border border-dashed sm:border-2 border-amber-400 flex-shrink-0 flex items-center justify-center text-amber-600 transition-all duration-300 shadow-sm mt-0.5">
                            <i class="fa-solid fa-clock text-lg sm:text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-base sm:text-lg font-bold text-gray-900 mb-0.5 sm:mb-1">Fast Doorstep Pickup</h3>
                            <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                                Zero effort from your end! We inspect, pay, and pick up your vehicle from your location within 24 hours.
                            </p>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>
</section>
<!-- WHY CHOOSE US SECTION END -->

<script>
    // Initialize AOS Animation
    AOS.init({
        duration: 500,
        once: false,
        mirror: true
    });

    // Auto-Highlight Loop for Feature Cards
    document.addEventListener("DOMContentLoaded", () => {
        const items = document.querySelectorAll('.feature-item');
        let currentIndex = 0;
        let intervalId = null;

        function highlightNextItem() {
            items.forEach(item => item.classList.remove('active-item'));
            if(items[currentIndex]) {
                items[currentIndex].classList.add('active-item');
            }
            currentIndex = (currentIndex + 1) % items.length;
        }

        function startLoop() {
            if(!intervalId) {
                intervalId = setInterval(highlightNextItem, 2600);
            }
        }

        function stopLoop() {
            clearInterval(intervalId);
            intervalId = null;
            items.forEach(item => item.classList.remove('active-item'));
        }

        startLoop();

        // Pause loop on touch/hover
        items.forEach(item => {
            item.addEventListener('mouseenter', stopLoop);
            item.addEventListener('mouseleave', startLoop);
            item.addEventListener('touchstart', stopLoop, {passive: true});
            item.addEventListener('touchend', startLoop, {passive: true});
        });
    });
</script>

<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<section class="bg-gray-50 py-16 px-4 sm:px-6 lg:px-8">
  <div class="max-w-7xl mx-auto text-center mb-12">
    <span class="text-indigo-600 font-semibold uppercase tracking-wider text-sm">Testimonials</span>
    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2">What Our Customers Say</h2>
    <p class="text-gray-600 mt-3 max-w-2xl mx-auto">Real experiences from car owners who scrapped their old and end-of-life vehicles hassle-free with us.</p>
  </div>

  <div class="max-w-7xl mx-auto">
    <!-- Swiper Container -->
    <div class="swiper myTestimonialsSwiper !py-4 !px-2">
      <div class="swiper-wrapper">

        <!-- Testimonial Card 1 -->
        <div class="swiper-slide h-auto">
          <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between h-full hover:shadow-md transition-shadow">
            <div>
              <div class="flex text-amber-400 mb-4">★★★★★</div>
              <p class="text-gray-700 text-base leading-relaxed italic">
                "My 15-year-old Swift was lying idle in my parking lot with an expired RC. Their team arrived at my doorstep, evaluated the car, offered a fair market price, and completed instant payment before towing it away for free."
              </p>
            </div>
            <div class="flex items-center mt-6 pt-6 border-t border-gray-100">
              <div class="w-12 h-12 bg-indigo-100 text-indigo-700 font-bold rounded-full flex items-center justify-center text-lg">
                RK
              </div>
              <div class="ml-4 text-left">
                <h4 class="text-base font-semibold text-gray-900">Rajesh Kumar</h4>
                <p class="text-sm text-gray-500">Maruti Swift Owner</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Testimonial Card 2 -->
        <div class="swiper-slide h-auto">
          <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between h-full hover:shadow-md transition-shadow">
            <div>
              <div class="flex text-amber-400 mb-4">★★★★★</div>
              <p class="text-gray-700 text-base leading-relaxed italic">
                "I was struggling to find a legitimate scrap buyer for my total-loss accidental car. Local scrap dealers offered peanuts, but this team provided an official RVSF certificate and handled the valuation transparently."
              </p>
            </div>
            <div class="flex items-center mt-6 pt-6 border-t border-gray-100">
              <div class="w-12 h-12 bg-emerald-100 text-emerald-700 font-bold rounded-full flex items-center justify-center text-lg">
                PS
              </div>
              <div class="ml-4 text-left">
                <h4 class="text-base font-semibold text-gray-900">Pankaj Sharma</h4>
                <p class="text-sm text-gray-500">Hyundai i10 Owner</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Testimonial Card 3 -->
        <div class="swiper-slide h-auto">
          <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between h-full hover:shadow-md transition-shadow">
            <div>
              <div class="flex text-amber-400 mb-4">★★★★★</div>
              <p class="text-gray-700 text-base leading-relaxed italic">
                "The best part of their service was complete assistance with RC cancellation paperwork. I didn't have to visit the RTO office even once, and the money was transferred directly to my bank account."
              </p>
            </div>
            <div class="flex items-center mt-6 pt-6 border-t border-gray-100">
              <div class="w-12 h-12 bg-purple-100 text-purple-700 font-bold rounded-full flex items-center justify-center text-lg">
                AV
              </div>
              <div class="ml-4 text-left">
                <h4 class="text-base font-semibold text-gray-900">Amit Verma</h4>
                <p class="text-sm text-gray-500">Honda City Owner</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Testimonial Card 4 -->
        <div class="swiper-slide h-auto">
          <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between h-full hover:shadow-md transition-shadow">
            <div>
              <div class="flex text-amber-400 mb-4">★★★★★</div>
              <p class="text-gray-700 text-base leading-relaxed italic">
                "Due to the 10-year diesel rule in Delhi NCR, my Innova was sitting unused. Their support team guided me through the entire scrapping procedure and picked up the vehicle within 24 hours."
              </p>
            </div>
            <div class="flex items-center mt-6 pt-6 border-t border-gray-100">
              <div class="w-12 h-12 bg-blue-100 text-blue-700 font-bold rounded-full flex items-center justify-center text-lg">
                SG
              </div>
              <div class="ml-4 text-left">
                <h4 class="text-base font-semibold text-gray-900">Sanjay Gupta</h4>
                <p class="text-sm text-gray-500">Toyota Innova Owner</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Testimonial Card 5 -->
        <div class="swiper-slide h-auto">
          <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between h-full hover:shadow-md transition-shadow">
            <div>
              <div class="flex text-amber-400 mb-4">★★★★★</div>
              <p class="text-gray-700 text-base leading-relaxed italic">
                "Extremely genuine and professional company! I received my Certificate of Deposit on time, which even helped me get a discount on road tax for my new car purchase."
              </p>
            </div>
            <div class="flex items-center mt-6 pt-6 border-t border-gray-100">
              <div class="w-12 h-12 bg-rose-100 text-rose-700 font-bold rounded-full flex items-center justify-center text-lg">
                NM
              </div>
              <div class="ml-4 text-left">
                <h4 class="text-base font-semibold text-gray-900">Nitin Mehta</h4>
                <p class="text-sm text-gray-500">WagonR Owner</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Testimonial Card 6 -->
        <div class="swiper-slide h-auto">
          <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between h-full hover:shadow-md transition-shadow">
            <div>
              <div class="flex text-amber-400 mb-4">★★★★★</div>
              <p class="text-gray-700 text-base leading-relaxed italic">
                "Submitted an inquiry for scrapping my old Santro. An executive called within two hours, completed the doorstep inspection, and wrapped up payment and towing on the same day."
              </p>
            </div>
            <div class="flex items-center mt-6 pt-6 border-t border-gray-100">
              <div class="w-12 h-12 bg-amber-100 text-amber-700 font-bold rounded-full flex items-center justify-center text-lg">
                VK
              </div>
              <div class="ml-4 text-left">
                <h4 class="text-base font-semibold text-gray-900">Vikram Kapoor</h4>
                <p class="text-sm text-gray-500">Hyundai Santro Owner</p>
              </div>
            </div>
          </div>
        </div>

      </div>

      <!-- Pagination -->
      <div class="swiper-pagination !-bottom-1"></div>
    </div>
  </div>
</section>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
  const swiper = new Swiper('.myTestimonialsSwiper', {
    slidesPerView: 1,
    spaceBetween: 24,
    loop: true,
    speed: 800,
    autoplay: {
      delay: 3500,
      disableOnInteraction: false,
      pauseOnMouseEnter: true,
    },
    pagination: {
      el: '.swiper-pagination',
      clickable: true,
    },
    breakpoints: {
      640: { slidesPerView: 1 },
      768: { slidesPerView: 2 },
      1024: { slidesPerView: 3 },
    },
  });
</script>

<!-- Main FAQ Section - Dark Theme (Black & Orange + Animated Background SVGs) -->
<section class="relative bg-slate-950 py-20 px-4 sm:px-6 lg:px-8 overflow-hidden text-white min-h-screen flex flex-col justify-center">

  <!-- ================= BACKGROUND ANIMATIONS & SVG ICONS ================= -->
  <!-- Ambient Orange Glows -->
  <div class="absolute top-1/4 -left-28 w-96 h-96 bg-orange-500/15 rounded-full blur-[130px] pointer-events-none"></div>
  <div class="absolute bottom-1/4 -right-28 w-96 h-96 bg-amber-500/10 rounded-full blur-[130px] pointer-events-none"></div>

  <!-- Floating Car SVG 1 (Top Left) -->
  <div class="absolute top-10 left-5 md:left-12 opacity-10 pointer-events-none animate-float-slow">
    <svg class="w-28 h-28 sm:w-40 sm:h-40 text-orange-500" fill="currentColor" viewBox="0 0 24 24">
      <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.85 7h10.29l1.04 3H5.81l1.04-3zM19 17H5v-4h14v4z"/>
      <circle cx="7.5" cy="14.5" r="1.5"/>
      <circle cx="16.5" cy="14.5" r="1.5"/>
    </svg>
  </div>

  <!-- Floating Car SVG 2 (Top Right) -->
  <div class="absolute top-20 right-5 md:right-16 opacity-10 pointer-events-none animate-float-reverse">
    <svg class="w-32 h-32 sm:w-48 sm:h-48 text-amber-500" fill="currentColor" viewBox="0 0 24 24">
      <path d="M5 11l1.5-4.5h11L19 11m-1.5 5a1.5 1.5 0 01-1.5-1.5 1.5 1.5 0 011.5-1.5 1.5 1.5 0 011.5 1.5 1.5 1.5 0 01-1.5 1.5m-11 0A1.5 1.5 0 015 14.5 1.5 1.5 0 016.5 13 1.5 1.5 0 018 14.5 1.5 1.5 0 016.5 16M18.92 6C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1L3 12v8a1 1 0 001 1h1a1 1 0 001-1v-1h12v1a1 1 0 001 1h1a1 1 0 001-1v-8l-2.08-6z"/>
    </svg>
  </div>

  <!-- Floating Crane / Tow Truck Scrap Icon SVG (Bottom Left) -->
  <div class="absolute bottom-12 left-8 md:left-20 opacity-10 pointer-events-none animate-float-slow">
    <svg class="w-24 h-24 sm:w-36 sm:h-36 text-orange-400" fill="currentColor" viewBox="0 0 24 24">
      <path d="M20 8h-3V4H3c-1.1 0-2 .9-2 2v11h2c0 1.66 1.34 3 3 3s3-1.34 3-3h6c0 1.66 1.34 3 3 3s3-1.34 3-3h2v-5l-3-4zM6 18.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm11.5 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm2.5-6.5h-2.5V9.5h1l1.5 2.5z"/>
    </svg>
  </div>

  <!-- Floating Car Parts / Wrench SVG (Bottom Right) -->
  <div class="absolute bottom-16 right-6 md:right-12 opacity-10 pointer-events-none animate-float-reverse">
    <svg class="w-28 h-28 sm:w-40 sm:h-40 text-orange-500" fill="currentColor" viewBox="0 0 24 24">
      <path d="M22.7 19l-9.1-9.1c.9-2.3.4-5-1.5-6.9-2-2-5-2.4-7.4-1.3L9 6 6 9 1.6 4.7C.4 7.1.9 10.1 2.9 12.1c1.9 1.9 4.6 2.4 6.9 1.5l9.1 9.1c.4.4 1 .4 1.4 0l2.3-2.3c.5-.4.5-1.1.1-1.4z"/>
    </svg>
  </div>
  <!-- ==================================================================== -->

  <!-- Section Header -->
  <div class="relative max-w-4xl mx-auto text-center mb-14 z-10">
    <span class="text-orange-400 font-semibold uppercase tracking-wider text-xs bg-orange-500/10 border border-orange-500/20 px-3.5 py-1.5 rounded-full inline-block mb-3 shadow-xs">
      Got Questions?
    </span>
    <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-white tracking-tight">
      Scrap Car FAQs – <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-400 via-amber-400 to-orange-500">Value, Quotes & Process</span>
    </h2>
    <div class="w-16 h-1 bg-gradient-to-r from-orange-500 to-amber-500 mx-auto mt-4 rounded-full"></div>
    <p class="text-gray-400 mt-4 max-w-2xl mx-auto text-base sm:text-lg">
      Find answers to common questions about scrap car value calculation, instant online quotes, and the official vehicle scrapping process in India.
    </p>
  </div>

  <!-- FAQ Accordion Wrapper -->
  <div class="relative max-w-4xl mx-auto space-y-4 z-10">

    <!-- FAQ Item 1 -->
    <div class="faq-item bg-slate-900/80 backdrop-blur-md rounded-2xl border border-slate-800 shadow-lg hover:border-orange-500/40 transition-all duration-300 overflow-hidden">
      <button onclick="toggleFaq(this)" class="w-full flex items-center justify-between p-6 text-left focus:outline-none group">
        <div class="flex items-center space-x-4">
          <span class="flex-shrink-0 w-8 h-8 rounded-full bg-orange-500/10 text-orange-400 flex items-center justify-center border border-orange-500/20">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
          </span>
          <span class="text-base sm:text-lg font-semibold text-gray-100 group-hover:text-orange-400 transition-colors">How much money can I get for scrapping my old car?</span>
        </div>
        <span class="icon-chevron ml-4 flex-shrink-0 text-gray-500 transition-transform duration-300">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
        </span>
      </button>
      <div class="faq-answer hidden px-6 pb-6 pt-0 text-gray-400 text-sm sm:text-base leading-relaxed pl-18">
        Scrap value depends on your vehicle's kerb weight, metal composition, and working condition. Generally, you get <b class="text-gray-200">4% to 6% of the car's original ex-showroom price</b>, plus extra value for working parts like the engine, battery, tires, and catalytic converter.
      </div>
    </div>

    <!-- FAQ Item 2 -->
    <div class="faq-item bg-slate-900/80 backdrop-blur-md rounded-2xl border border-slate-800 shadow-lg hover:border-orange-500/40 transition-all duration-300 overflow-hidden">
      <button onclick="toggleFaq(this)" class="w-full flex items-center justify-between p-6 text-left focus:outline-none group">
        <div class="flex items-center space-x-4">
          <span class="flex-shrink-0 w-8 h-8 rounded-full bg-orange-500/10 text-orange-400 flex items-center justify-center border border-orange-500/20">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
          </span>
          <span class="text-base sm:text-lg font-semibold text-gray-100 group-hover:text-orange-400 transition-colors">What documents are required to scrap a car in India?</span>
        </div>
        <span class="icon-chevron ml-4 flex-shrink-0 text-gray-500 transition-transform duration-300">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
        </span>
      </button>
      <div class="faq-answer hidden px-6 pb-6 pt-0 text-gray-400 text-sm sm:text-base leading-relaxed pl-18">
        You need to provide:
        <ul class="list-disc ml-5 mt-2 space-y-1 text-gray-300">
          <li>Original Registration Certificate (RC)</li>
          <li>Aadhaar Card / PAN Card copy of the registered owner</li>
          <li>Cancelled Cheque or Bank details for instant payment</li>
          <li>Chassis number cut-out photograph & NOC (if there was an active loan)</li>
        </ul>
      </div>
    </div>

    <!-- FAQ Item 3 -->
    <div class="faq-item bg-slate-900/80 backdrop-blur-md rounded-2xl border border-slate-800 shadow-lg hover:border-orange-500/40 transition-all duration-300 overflow-hidden">
      <button onclick="toggleFaq(this)" class="w-full flex items-center justify-between p-6 text-left focus:outline-none group">
        <div class="flex items-center space-x-4">
          <span class="flex-shrink-0 w-8 h-8 rounded-full bg-orange-500/10 text-orange-400 flex items-center justify-center border border-orange-500/20">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
          </span>
          <span class="text-base sm:text-lg font-semibold text-gray-100 group-hover:text-orange-400 transition-colors">Is RC cancellation mandatory for scrapping a vehicle?</span>
        </div>
        <span class="icon-chevron ml-4 flex-shrink-0 text-gray-500 transition-transform duration-300">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
        </span>
      </button>
      <div class="faq-answer hidden px-6 pb-6 pt-0 text-gray-400 text-sm sm:text-base leading-relaxed pl-18">
        Yes, RC cancellation is legally mandatory under Indian Motor Vehicles Policy to prevent misuse of your car's chassis/number plate. Once scrapped at an Authorized Registered Vehicle Scrapping Facility (RVSF), you will receive an official <b class="text-gray-200">Certificate of Deposit (Form 2)</b> to apply for RC cancellation at your RTO.
      </div>
    </div>

    <!-- FAQ Item 4 -->
    <div class="faq-item bg-slate-900/80 backdrop-blur-md rounded-2xl border border-slate-800 shadow-lg hover:border-orange-500/40 transition-all duration-300 overflow-hidden">
      <button onclick="toggleFaq(this)" class="w-full flex items-center justify-between p-6 text-left focus:outline-none group">
        <div class="flex items-center space-x-4">
          <span class="flex-shrink-0 w-8 h-8 rounded-full bg-orange-500/10 text-orange-400 flex items-center justify-center border border-orange-500/20">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
          </span>
          <span class="text-base sm:text-lg font-semibold text-gray-100 group-hover:text-orange-400 transition-colors">How long does the car scrapping process take?</span>
        </div>
        <span class="icon-chevron ml-4 flex-shrink-0 text-gray-500 transition-transform duration-300">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
        </span>
      </button>
      <div class="faq-answer hidden px-6 pb-6 pt-0 text-gray-400 text-sm sm:text-base leading-relaxed pl-18">
        The doorstep evaluation, payment, and free vehicle towing are usually completed within <b class="text-gray-200">24 hours</b>. The formal RVSF Certificate of Deposit and Destruction Certificate are issued within 3 to 7 working days.
      </div>
    </div>

    <!-- FAQ Item 5 -->
    <div class="faq-item bg-slate-900/80 backdrop-blur-md rounded-2xl border border-slate-800 shadow-lg hover:border-orange-500/40 transition-all duration-300 overflow-hidden">
      <button onclick="toggleFaq(this)" class="w-full flex items-center justify-between p-6 text-left focus:outline-none group">
        <div class="flex items-center space-x-4">
          <span class="flex-shrink-0 w-8 h-8 rounded-full bg-orange-500/10 text-orange-400 flex items-center justify-center border border-orange-500/20">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
          </span>
          <span class="text-base sm:text-lg font-semibold text-gray-100 group-hover:text-orange-400 transition-colors">Do I get discounts on buying a new car after scrapping my old one?</span>
        </div>
        <span class="icon-chevron ml-4 flex-shrink-0 text-gray-500 transition-transform duration-300">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
        </span>
      </button>
      <div class="faq-answer hidden px-6 pb-6 pt-0 text-gray-400 text-sm sm:text-base leading-relaxed pl-18">
        Yes! By submitting the official Certificate of Deposit received after scrapping your vehicle, car manufacturers offer up to <b class="text-gray-200">5% discount on new car purchases</b>, along with up to <b class="text-gray-200">25% road tax concession</b> from state governments.
      </div>
    </div>

    <!-- FAQ Item 6 -->
    <div class="faq-item bg-slate-900/80 backdrop-blur-md rounded-2xl border border-slate-800 shadow-lg hover:border-orange-500/40 transition-all duration-300 overflow-hidden">
      <button onclick="toggleFaq(this)" class="w-full flex items-center justify-between p-6 text-left focus:outline-none group">
        <div class="flex items-center space-x-4">
          <span class="flex-shrink-0 w-8 h-8 rounded-full bg-orange-500/10 text-orange-400 flex items-center justify-center border border-orange-500/20">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
          </span>
          <span class="text-base sm:text-lg font-semibold text-gray-100 group-hover:text-orange-400 transition-colors">What is a Scrap Car Value Calculator and how does it work?</span>
        </div>
        <span class="icon-chevron ml-4 flex-shrink-0 text-gray-500 transition-transform duration-300">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
        </span>
      </button>
      <div class="faq-answer hidden px-6 pb-6 pt-0 text-gray-400 text-sm sm:text-base leading-relaxed pl-18">
        It is an automated online tool that estimates your vehicle's scrap price based on details like Make, Model, Fuel Type (Petrol/Diesel), Registration Year, Vehicle Weight, and Current Scrap Steel Market Rates.
      </div>
    </div>

  </div>
</section>

<!-- Inline CSS for Smooth Floating Background Icons -->
<style>
  @keyframes floatSlow {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-18px) rotate(3deg); }
  }
  @keyframes floatReverse {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(18px) rotate(-3deg); }
  }
  .animate-float-slow {
    animation: floatSlow 7s ease-in-out infinite;
  }
  .animate-float-reverse {
    animation: floatReverse 8s ease-in-out infinite;
  }
</style>

<!-- Smooth Accordion Script -->
<script>
  function toggleFaq(button) {
    const parent = button.parentElement;
    const answer = parent.querySelector('.faq-answer');
    const chevron = button.querySelector('.icon-chevron');

    // Close all other open items
    document.querySelectorAll('.faq-item').forEach(item => {
      if (item !== parent) {
        item.querySelector('.faq-answer').classList.add('hidden');
        item.querySelector('.icon-chevron').classList.remove('rotate-180', 'text-orange-400');
        item.classList.remove('border-orange-500/60', 'shadow-orange-500/5');
      }
    });

    // Toggle current item
    answer.classList.toggle('hidden');
    chevron.classList.toggle('rotate-180');
    chevron.classList.toggle('text-orange-400');
    parent.classList.toggle('border-orange-500/60');
    parent.classList.toggle('shadow-orange-500/5');
  }
</script>


<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<!-- Popular Car Brands Section - Light Theme -->
<section class="py-16 bg-slate-50 text-slate-800 relative overflow-hidden font-sans">

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
    
    <!-- Section Heading -->
    <div class="text-center mb-10">
      <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
        Most Popular <span class="text-amber-500">Cartypes</span>
      </h2>
      <!-- Curved Accent Line Under Title -->
      <div class="flex justify-center mt-1">
        <svg class="w-16 h-3 text-amber-500" viewBox="0 0 100 20" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round">
          <path d="M 10 15 Q 50 0 90 15" />
        </svg>
      </div>
    </div>

    <!-- Swiper Slider Container -->
    <div class="relative px-6 sm:px-12">
      
      <div class="swiper brandSlider py-4">
        <div class="swiper-wrapper items-center">
          
          <!-- Audi -->
          <div class="swiper-slide">
            <div class="bg-white rounded-2xl p-6 flex items-center justify-center h-28 border border-slate-200/80 shadow-sm hover:shadow-md hover:border-amber-400 transition-all duration-300">
              <img src="https://upload.wikimedia.org/wikipedia/commons/9/92/Audi-Logo_2016.svg" alt="Audi" class="max-h-12 w-auto object-contain" />
            </div>
          </div>

          <!-- Mercedes-Benz -->
          <div class="swiper-slide">
            <div class="bg-white rounded-2xl p-6 flex items-center justify-center h-28 border border-slate-200/80 shadow-sm hover:shadow-md hover:border-amber-400 transition-all duration-300">
              <img src="https://upload.wikimedia.org/wikipedia/commons/9/90/Mercedes-Logo.svg" alt="Mercedes-Benz" class="max-h-12 w-auto object-contain" />
            </div>
          </div>

          <!-- Mahindra -->
          <div class="swiper-slide">
            <div class="bg-white rounded-2xl p-6 flex items-center justify-center h-28 border border-slate-200/80 shadow-sm hover:shadow-md hover:border-amber-400 transition-all duration-300">
              <img src="https://upload.wikimedia.org/wikipedia/commons/0/00/Mahindra_Rise_logo.svg" alt="Mahindra" class="max-h-10 w-auto object-contain" />
            </div>
          </div>

          <!-- Tata -->
          <div class="swiper-slide">
            <div class="bg-white rounded-2xl p-6 flex items-center justify-center h-28 border border-slate-200/80 shadow-sm hover:shadow-md hover:border-amber-400 transition-all duration-300">
              <img src="https://upload.wikimedia.org/wikipedia/commons/8/8e/Tata_logo.svg" alt="Tata" class="max-h-12 w-auto object-contain" />
            </div>
          </div>

          <!-- Suzuki -->
          <div class="swiper-slide">
            <div class="bg-white rounded-2xl p-6 flex items-center justify-center h-28 border border-slate-200/80 shadow-sm hover:shadow-md hover:border-amber-400 transition-all duration-300">
              <img src="https://upload.wikimedia.org/wikipedia/commons/1/12/Suzuki_logo_2016.svg" alt="Suzuki" class="max-h-10 w-auto object-contain" />
            </div>
          </div>

          <!-- BMW -->
          <div class="swiper-slide">
            <div class="bg-white rounded-2xl p-6 flex items-center justify-center h-28 border border-slate-200/80 shadow-sm hover:shadow-md hover:border-amber-400 transition-all duration-300">
              <img src="https://upload.wikimedia.org/wikipedia/commons/4/44/BMW.svg" alt="BMW" class="max-h-12 w-auto object-contain" />
            </div>
          </div>

          <!-- Hyundai -->
          <div class="swiper-slide">
            <div class="bg-white rounded-2xl p-6 flex items-center justify-center h-28 border border-slate-200/80 shadow-sm hover:shadow-md hover:border-amber-400 transition-all duration-300">
              <img src="https://upload.wikimedia.org/wikipedia/commons/4/44/Hyundai_Motor_Company_logo.svg" alt="Hyundai" class="max-h-10 w-auto object-contain" />
            </div>
          </div>

          <!-- Toyota -->
          <div class="swiper-slide">
            <div class="bg-white rounded-2xl p-6 flex items-center justify-center h-28 border border-slate-200/80 shadow-sm hover:shadow-md hover:border-amber-400 transition-all duration-300">
              <img src="https://upload.wikimedia.org/wikipedia/commons/e/e7/Toyota.svg" alt="Toyota" class="max-h-10 w-auto object-contain" />
            </div>
          </div>

          <!-- Honda -->
          <div class="swiper-slide">
            <div class="bg-white rounded-2xl p-6 flex items-center justify-center h-28 border border-slate-200/80 shadow-sm hover:shadow-md hover:border-amber-400 transition-all duration-300">
              <img src="https://upload.wikimedia.org/wikipedia/commons/7/7b/Honda_Logo.svg" alt="Honda" class="max-h-12 w-auto object-contain" />
            </div>
          </div>

          <!-- Kia -->
          <div class="swiper-slide">
            <div class="bg-white rounded-2xl p-6 flex items-center justify-center h-28 border border-slate-200/80 shadow-sm hover:shadow-md hover:border-amber-400 transition-all duration-300">
              <img src="https://upload.wikimedia.org/wikipedia/commons/4/47/Kia_logo_%282021%29.svg" alt="Kia" class="max-h-8 w-auto object-contain" />
            </div>
          </div>

        </div>
      </div>

      <!-- Navigation Arrows -->
      <button class="brand-prev absolute left-0 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white text-slate-700 border border-slate-200 shadow-md flex items-center justify-center z-20 hover:bg-amber-500 hover:text-white hover:border-amber-500 transition-all duration-200 focus:outline-none">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
      </button>

      <button class="brand-next absolute right-0 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white text-slate-700 border border-slate-200 shadow-md flex items-center justify-center z-20 hover:bg-amber-500 hover:text-white hover:border-amber-500 transition-all duration-200 focus:outline-none">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
      </button>

    </div>
  </div>
</section>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!-- Ultra Smooth Continuous Slider Config -->
<script>
  document.addEventListener("DOMContentLoaded", function () {
    new Swiper(".brandSlider", {
      slidesPerView: 2,
      spaceBetween: 16,
      loop: true,
      speed: 4000, // Smooth transition speed
      autoplay: {
        delay: 0, // Continuous smooth flow without pause
        disableOnInteraction: false,
      },
      navigation: {
        nextEl: ".brand-next",
        prevEl: ".brand-prev",
      },
      breakpoints: {
        640: {
          slidesPerView: 3,
          spaceBetween: 20,
        },
        768: {
          slidesPerView: 4,
          spaceBetween: 20,
        },
        1024: {
          slidesPerView: 5,
          spaceBetween: 24,
        },
      },
    });
  });
</script>

<?php include 'footer.php'; ?>