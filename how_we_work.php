<?php include "header.php" ?>
<!--
  ==========================================================
  HOW WE WORK — ScrapMyCar
  Theme: Warm concrete background + safety-orange accent,
  charcoal/black used sparingly for weight & contrast.
  Signature element: numbered "scrap-tag" markers strung
  along a steel cable — a nod to the physical tow tag every
  end-of-life vehicle actually gets.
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

  .hw-scope{
    background:var(--bg);
    color:var(--ink);
    font-family:'Inter',sans-serif;
    line-height:1.6;
    overflow-x:hidden;
  }
  .hw-scope *{ box-sizing:border-box; }
  .hw-scope h1,.hw-scope h2,.hw-scope h3,.hw-scope .hw-eyebrow{
    font-family:'Barlow Condensed',sans-serif;
    text-transform:uppercase;
    letter-spacing:0.02em;
  }
  .hw-wrap{ max-width:var(--maxw); margin:0 auto; padding:0 24px; }
  .hw-scope a{ color:inherit; }
  .hw-scope img{ max-width:100%; display:block; }

  /* ---------- HERO ---------- */
  .hw-hero{
    position:relative;
    min-height:64vh;
    display:flex;
    align-items:flex-end;
    background:
      linear-gradient(100deg, rgba(15,13,11,.88) 10%, rgba(15,13,11,.55) 55%, rgba(15,13,11,.25) 100%),
      url('https://images.pexels.com/photos/2530310/pexels-photo-2530310.jpeg?auto=compress&cs=tinysrgb&w=1800') center/cover no-repeat;
  }
  .hw-hero-inner{ padding:110px 24px 60px; width:100%; }
  .hw-eyebrow{
    display:inline-flex; align-items:center; gap:10px;
    color:var(--orange);
    font-size:18px; font-weight:700; letter-spacing:.14em;
    margin-bottom:14px;
  }
  .hw-eyebrow::before{
    content:""; width:34px; height:3px; background:var(--orange); display:inline-block;
  }
  .hw-hero h1{
    color:var(--white);
    font-size:clamp(40px,6.5vw,74px);
    font-weight:800;
    line-height:0.98;
    margin:0 0 20px;
  }
  .hw-hero h1 span{ color:var(--orange); }
  .hw-hero p{
    color:#EFE9E1;
    max-width:560px;
    font-size:17px;
    margin:0;
  }
  .hw-hero-tags{
    display:flex; flex-wrap:wrap; gap:10px; margin-top:28px;
  }
  .hw-hero-tags span{
    background:rgba(255,255,255,.08);
    border:1px solid rgba(255,255,255,.25);
    color:#fff;
    font-size:13px;
    font-weight:600;
    padding:8px 14px;
    border-radius:999px;
    backdrop-filter:blur(2px);
  }
  .hw-hero-tags span::before{ content:"✓ "; color:var(--orange); font-weight:800; }

  /* ---------- INTRO BAND ---------- */
  .hw-intro{ background:var(--bg-alt); padding:64px 24px; text-align:center; }
  .hw-intro h2{ font-size:clamp(30px,4vw,44px); font-weight:800; margin:0 0 6px; }
  .hw-rule{
    width:64px; height:4px; background:var(--orange); margin:0 auto 26px;
    border-radius:4px;
  }
  .hw-intro p{
    max-width:760px; margin:0 auto; color:var(--ink-soft); font-size:17px;
  }
  .hw-intro strong{ color:var(--ink); }

  /* ---------- STATS STRIP ---------- */
  .hw-stats{
    background:var(--ink);
    padding:34px 24px;
  }
  .hw-stats-row{
    max-width:var(--maxw); margin:0 auto;
    display:grid; grid-template-columns:repeat(4,1fr); gap:18px; text-align:center;
  }
  .hw-stats-row div b{
    display:block; font-family:'Barlow Condensed',sans-serif;
    color:var(--orange); font-size:34px; font-weight:800;
  }
  .hw-stats-row div span{ color:#C9C2B7; font-size:13px; letter-spacing:.03em; }

  /* ---------- PROCESS ---------- */
  .hw-process{ padding:80px 24px 40px; }
  .hw-process-head{ text-align:center; margin-bottom:56px; }
  .hw-process-head h2{ font-size:clamp(30px,4vw,44px); font-weight:800; margin:0 0 6px; }
  .hw-process-head p{ color:var(--ink-soft); max-width:600px; margin:18px auto 0; }

  .hw-timeline{ position:relative; max-width:900px; margin:0 auto; }
  .hw-timeline::before{
    content:"";
    position:absolute; left:39px; top:6px; bottom:6px; width:3px;
    background:repeating-linear-gradient(180deg,var(--ink) 0 10px, transparent 10px 16px);
    border-radius:3px;
  }
  .hw-step{
    position:relative;
    display:grid;
    grid-template-columns:80px 1fr;
    gap:22px;
    margin-bottom:14px;
  }
  .hw-tag{
    position:relative;
    width:80px; height:80px;
    background:var(--orange);
    border:3px solid var(--ink);
    border-radius:10px 10px 26px 10px;
    display:flex; align-items:center; justify-content:center;
    z-index:2;
    box-shadow:3px 4px 0 var(--ink);
  }
  .hw-tag::after{
    content:""; position:absolute; top:9px; right:9px;
    width:8px; height:8px; border-radius:50%;
    background:var(--bg); border:2px solid var(--ink);
  }
  .hw-tag b{
    font-family:'Barlow Condensed',sans-serif;
    color:var(--ink); font-size:32px; font-weight:800;
  }
  .hw-card{
    background:var(--white);
    border:1px solid var(--line);
    border-radius:var(--radius);
    padding:22px 26px;
    align-self:center;
    transition:transform .18s ease, box-shadow .18s ease, border-color .18s ease;
  }
  .hw-step:hover .hw-card{
    transform:translateX(4px);
    box-shadow:0 10px 24px rgba(27,24,21,.08);
    border-color:var(--orange);
  }
  .hw-card h3{
    font-size:22px; font-weight:700; margin:0 0 6px;
    text-transform:none; letter-spacing:0; color:var(--ink);
  }
  .hw-card p{ margin:0; color:var(--ink-soft); font-size:15.5px; }
  .hw-card a{ color:var(--orange-deep); font-weight:600; text-decoration:underline; }

  /* ---------- MID IMAGE BREAK ---------- */
  .hw-break{
    max-width:var(--maxw); margin:64px auto; padding:0 24px;
    display:grid; grid-template-columns:1.1fr 1fr; gap:36px; align-items:center;
  }
  .hw-break img{ border-radius:var(--radius); border:1px solid var(--line); }
  .hw-break-text .hw-eyebrow{ color:var(--orange-deep); }
  .hw-break-text .hw-eyebrow::before{ background:var(--orange-deep); }
  .hw-break-text h3{
    font-size:clamp(26px,3vw,34px); font-weight:800; color:var(--ink); margin:0 0 12px;
    text-transform:none; letter-spacing:0;
  }
  .hw-break-text p{ color:var(--ink-soft); margin:0; }

  /* ---------- CTA BAND ---------- */
  .hw-cta{
    background:var(--orange);
    margin:20px 0 0;
    padding:56px 24px;
    text-align:center;
  }
  .hw-cta h2{
    color:var(--ink); font-size:clamp(28px,4vw,40px); font-weight:800; margin:0 0 10px;
  }
  .hw-cta p{ color:#3A1B0C; margin:0 0 26px; font-size:16px; }
  .hw-cta-btn{
    display:inline-block;
    background:var(--ink); color:var(--white);
    font-weight:700; text-decoration:none;
    padding:15px 34px; border-radius:8px;
    border:2px solid var(--ink);
    transition:background .15s ease, color .15s ease;
  }
  .hw-cta-btn:hover{ background:transparent; color:var(--ink); }

  /* ---------- FAQ ---------- */
  .hw-faq{ padding:80px 24px 96px; background:var(--bg); }
  .hw-faq-head{ text-align:center; margin-bottom:40px; }
  .hw-faq-head h2{ font-size:clamp(30px,4vw,44px); font-weight:800; margin:0 0 6px; }
  .hw-faq-list{ max-width:800px; margin:0 auto; }
  .hw-faq-item{
    border-bottom:1px solid var(--line);
  }
  .hw-faq-q{
    width:100%; text-align:left; background:none; border:0; cursor:pointer;
    display:flex; align-items:center; justify-content:space-between; gap:16px;
    padding:20px 4px; font-family:'Inter',sans-serif;
    font-size:16.5px; font-weight:600; color:var(--ink);
  }
  .hw-faq-q .hw-plus{
    flex:0 0 30px; height:30px; border-radius:50%;
    background:var(--orange-tint); color:var(--orange-deep);
    display:flex; align-items:center; justify-content:center;
    font-size:18px; font-weight:800; transition:transform .2s ease, background .2s ease;
  }
  .hw-faq-item.open .hw-faq-q .hw-plus{
    background:var(--orange); color:var(--white); transform:rotate(45deg);
  }
  .hw-faq-a{
    max-height:0; overflow:hidden; transition:max-height .25s ease;
  }
  .hw-faq-a p{ margin:0 0 20px; padding-right:44px; color:var(--ink-soft); font-size:15px; }
  .hw-faq-item.open .hw-faq-a{ max-height:260px; }

  /* ---------- RESPONSIVE ---------- */
  @media (max-width:860px){
    .hw-break{ grid-template-columns:1fr; }
    .hw-break img{ order:-1; }
    .hw-stats-row{ grid-template-columns:repeat(2,1fr); row-gap:24px; }
  }
  @media (max-width:640px){
    .hw-hero{ min-height:56vh; }
    .hw-hero-inner{ padding:90px 20px 44px; }
    .hw-hero p{ font-size:15.5px; }
    .hw-intro, .hw-process, .hw-faq{ padding-left:18px; padding-right:18px; }
    .hw-timeline::before{ left:31px; }
    .hw-step{ grid-template-columns:64px 1fr; gap:14px; }
    .hw-tag{ width:64px; height:64px; border-radius:8px 8px 20px 8px; }
    .hw-tag b{ font-size:26px; }
    .hw-card{ padding:16px 18px; }
    .hw-card h3{ font-size:19px; }
    .hw-cta{ padding:44px 20px; }
  }
</style>

<div class="hw-scope">

  <!-- ================= HERO ================= -->
  <section class="hw-hero">
    <div class="hw-wrap hw-hero-inner">
      <span class="hw-eyebrow">The ScrapMyCar Process</span>
      <h1>How We <span>Work</span></h1>
      <p>From the first photo you upload to the final piece of paperwork, here's exactly what happens when you scrap your end-of-life vehicle with us — transparent, legal, and handled for you at every step.</p>
      <div class="hw-hero-tags">
        <span>Government-registered RVSFs</span>
        <span>Best-price auction</span>
        <span>Free pickup</span>
        <span>Instant payment</span>
      </div>
    </div>
  </section>

  <!-- ================= INTRO ================= -->
  <section class="hw-intro">
    <div class="hw-wrap">
      <h2>Our Way of Recycling</h2>
      <div class="hw-rule"></div>
      <p>ScrapMyCar is India's first online platform built for scrapping and deregistering End-of-Life Vehicles (ELVs). Our vehicle-specific, algorithm-driven quotation engine finds the <strong>best possible price</strong> for your car, while our team handles every bit of the legal paperwork so you don't have to visit a single government office.</p>
    </div>
  </section>

  <!-- ================= STATS ================= -->
  <section class="hw-stats">
    <div class="hw-stats-row">
      <div><b>100%</b><span>Government-registered facilities</span></div>
      <div><b>0</b><span>Office visits required</span></div>
      <div><b>24 hrs</b><span>Typical pickup window</span></div>
      <div><b>9 steps</b><span>Fully tracked, start to finish</span></div>
    </div>
  </section>

  <!-- ================= PROCESS ================= -->
  <section class="hw-process">
    <div class="hw-wrap">
      <div class="hw-process-head">
        <span class="hw-eyebrow" style="color:var(--orange-deep)">Step by step</span>
        <h2>Nine Steps, Zero Hassle</h2>
        <p>Every ELV moves through the same tightly tracked pipeline — here's what happens at each stage.</p>
      </div>

      <div class="hw-timeline">

        <div class="hw-step">
          <div class="hw-tag"><b>1</b></div>
          <div class="hw-card">
            <h3>Vehicle Assessment</h3>
            <p>Share a few photos and basic details — make, model, and condition — and our system uses them to work out an accurate scrap value for your car.</p>
          </div>
        </div>

        <div class="hw-step">
          <div class="hw-tag"><b>2</b></div>
          <div class="hw-card">
            <h3>Auction Among RVSFs</h3>
            <p>We put your car up for bidding among government-registered scrappers. That competition is what pushes your payout to the highest current market rate.</p>
          </div>
        </div>

        <div class="hw-step">
          <div class="hw-tag"><b>3</b></div>
          <div class="hw-card">
            <h3>Document Verification</h3>
            <p>Once bidding closes, our team collects and verifies ownership proof, ID (Aadhaar, PAN, etc.), and any other paperwork the process needs.</p>
          </div>
        </div>

        <div class="hw-step">
          <div class="hw-tag"><b>4</b></div>
          <div class="hw-card">
            <h3>Government Portal Filing</h3>
            <p>Your vehicle's details are filed on the MoRTH portal, keeping the entire scrapping process compliant with India's vehicle-scrapping regulations.</p>
          </div>
        </div>

        <div class="hw-step">
          <div class="hw-tag"><b>5</b></div>
          <div class="hw-card">
            <h3>Scheduled Pickup</h3>
            <p>We arrange towing at a time that works for you, handling logistics end-to-end so scrapping your car takes zero effort on your part.</p>
          </div>
        </div>

        <div class="hw-step">
          <div class="hw-tag"><b>6</b></div>
          <div class="hw-card">
            <h3>Instant Payment &amp; Deposit Certificate</h3>
            <p>Payment lands the moment your car is picked up, along with the official Certificate of Deposit from the Ministry of Road Transport &amp; Highways.</p>
          </div>
        </div>

        <div class="hw-step">
          <div class="hw-tag"><b>7</b></div>
          <div class="hw-card">
            <h3>Transport to the RVSF</h3>
            <p>Your car is safely moved to a Registered Vehicle Scrapping Facility — a government-approved site built for eco-friendly disposal.</p>
          </div>
        </div>

        <div class="hw-step">
          <div class="hw-tag"><b>8</b></div>
          <div class="hw-card">
            <h3>Eco-Friendly Scrapping</h3>
            <p>The facility dismantles your vehicle responsibly: usable parts are salvaged for reuse, and hazardous materials are disposed of safely.</p>
          </div>
        </div>

        <div class="hw-step">
          <div class="hw-tag"><b>9</b></div>
          <div class="hw-card">
            <h3>Certificate &amp; RC Cancellation</h3>
            <p>You receive a Certificate of Vehicle Scrapping (CVS), and we handle RC cancellation for you — full legal closure, no loose ends.</p>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ================= IMAGE BREAK ================= -->
  <div class="hw-break">
    <img src="https://images.pexels.com/photos/17429097/pexels-photo-17429097.jpeg?auto=compress&cs=tinysrgb&w=1200" alt="Tow truck picking up a vehicle for scrapping">
    <div class="hw-break-text">
      <span class="hw-eyebrow">Pickup &amp; transport</span>
      <h3>We come to you — you don't come to us</h3>
      <p>No dropping the car off, no waiting in line. Our pickup team arrives at the scheduled slot, handles the towing, and takes your vehicle straight into the certified chain of custody — all the way to the scrapping facility.</p>
    </div>
  </div>

  <!-- ================= CTA ================= -->
  <section class="hw-cta">
    <h2>Ready to scrap your car the right way?</h2>
    <p>Get an instant online quote in minutes — no paperwork headaches, no running around.</p>
    <a href="#" class="hw-cta-btn text-white">Get My Free Quote</a>
  </section>

  <!-- ================= FAQ ================= -->
  <section class="hw-faq">
    <div class="hw-wrap">
      <div class="hw-faq-head">
        <span class="hw-eyebrow" style="color:var(--orange-deep)">Still curious?</span>
        <h2>Frequently Asked Questions</h2>
        <div class="hw-rule"></div>
      </div>

      <div class="hw-faq-list" id="hwFaqList">

        <div class="hw-faq-item">
          <button class="hw-faq-q">What's the legal procedure to scrap a car in India?<span class="hw-plus">+</span></button>
          <div class="hw-faq-a"><p>Your vehicle must be handed to a government-registered RVSF, deposited on the MoRTH portal, and issued a Certificate of Deposit followed by a Certificate of Vehicle Scrapping. ScrapMyCar manages every one of these steps for you.</p></div>
        </div>

        <div class="hw-faq-item">
          <button class="hw-faq-q">Why should I scrap my car?<span class="hw-plus">+</span></button>
          <div class="hw-faq-a"><p>Older vehicles cost more to run, pollute more, and eventually stop passing fitness checks. Scrapping closes that chapter cleanly — and legally — while putting cash back in your pocket.</p></div>
        </div>

        <div class="hw-faq-item">
          <button class="hw-faq-q">What are my options if I have an end-of-life vehicle?<span class="hw-plus">+</span></button>
          <div class="hw-faq-a"><p>You can sell it informally, try to repair and keep driving it, or scrap it through a registered facility. Only the last option gives you legal deregistration and a fair, auction-driven price.</p></div>
        </div>

        <div class="hw-faq-item">
          <button class="hw-faq-q">How is car scrapping currently regulated in India?<span class="hw-plus">+</span></button>
          <div class="hw-faq-a"><p>The Vehicle Scrappage Policy requires ELVs to be processed only through government-registered scrapping facilities, with every step logged on the MoRTH portal for full traceability.</p></div>
        </div>

        <div class="hw-faq-item">
          <button class="hw-faq-q">How does the recycling process work with ScrapMyCar?<span class="hw-plus">+</span></button>
          <div class="hw-faq-a"><p>It follows the nine steps outlined above — from photo-based assessment through auction, documentation, pickup, and finally certified scrapping with RC cancellation.</p></div>
        </div>

        <div class="hw-faq-item">
          <button class="hw-faq-q">Can I do the RC cancellation myself?<span class="hw-plus">+</span></button>
          <div class="hw-faq-a"><p>Yes, but it means visiting the RTO in person with a stack of documents. We file it on your behalf as part of the standard process, at no extra effort to you.</p></div>
        </div>

        <div class="hw-faq-item">
          <button class="hw-faq-q">How can I be sure ScrapMyCar won't resell my car?<span class="hw-plus">+</span></button>
          <div class="hw-faq-a"><p>Vehicles only go to registered RVSFs bound by government rules to dismantle, not resell, end-of-life vehicles — and the Certificate of Deposit confirms that handover on record.</p></div>
        </div>

        <div class="hw-faq-item">
          <button class="hw-faq-q">Why not sell my ELV outside the NCR?<span class="hw-plus">+</span></button>
          <div class="hw-faq-a"><p>Selling outside your registered zone can leave the RC unclosed and the vehicle legally still linked to you, which risks fines or liability tied to whatever happens to it next.</p></div>
        </div>

        <div class="hw-faq-item">
          <button class="hw-faq-q">What does ScrapMyCar actually do with my ELV?<span class="hw-plus">+</span></button>
          <div class="hw-faq-a"><p>It's dismantled at a registered facility: reusable parts are salvaged, metal is recycled, and hazardous fluids and materials are disposed of following environmental guidelines.</p></div>
        </div>

      </div>
    </div>
  </section>

</div>

<script>
  (function(){
    var items = document.querySelectorAll('#hwFaqList .hw-faq-item');
    items.forEach(function(item){
      var q = item.querySelector('.hw-faq-q');
      q.addEventListener('click', function(){
        var isOpen = item.classList.contains('open');
        items.forEach(function(i){ i.classList.remove('open'); });
        if(!isOpen){ item.classList.add('open'); }
      });
    });
  })();
</script>

<?php include "footer.php" ?>