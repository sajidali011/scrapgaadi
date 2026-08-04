<?php
/**
 * header.php
 * Shared site header — included at the top of every page.
 * Usage: <?php include 'header.php'; ?>
 */

// Current file name (without extension) so the nav can highlight the active link
$current = basename($_SERVER['PHP_SELF'], '.php');
if ($current === '') { $current = 'index'; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo isset($pageTitle) ? $pageTitle . ' | ScrapGaadi' : 'ScrapGaadi — Instant Scrap Car Quote, Transparent & Hassle-Free'; ?></title>
<meta name="description" content="<?php echo isset($pageDescription) ? $pageDescription : 'Sell your scrap or junk car in India for the best price. RC cancellation, MoRTH certificate of deposit, instant full payment, doorstep pickup.'; ?>">
<link rel="icon" href="images/favicon.png" type="image/png">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
  <div class="header-inner">
    <a href="/" class="logo">
      scrap<span class="accent">gaadi</span>
    </a>

    <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation" aria-expanded="false">&#9776;</button>

    <nav class="main-nav" id="mainNav">
      <ul>
        <li><a href="/scrapgaadi/"           class="<?php echo $current === 'index' ? 'active' : ''; ?>">Home</a></li>
        <li><a href="/scrapgaadi/about-us"   class="<?php echo $current === 'about-us' ? 'active' : ''; ?>">About Us</a></li>
        <li><a href="/scrapgaadi/how_we_work" class="<?php echo $current === 'how_we_work' ? 'active' : ''; ?>">How We Work</a></li>
        <li><a href="/scrapgaadi/contact-us" class="<?php echo $current === 'contact-us' ? 'active' : ''; ?>">Contact Us</a></li>
      </ul>
    </nav>

    <div class="header-cta">
      <a href="#quote" class="btn btn-orange">Get Quote Now</a>
    </div>
  </div>
</header>