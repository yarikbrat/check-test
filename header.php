<?php
/**
 * Header template — Checkmarx Baseline
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/png" href="<?php echo get_template_directory_uri(); ?>/resources/images/favicon-96x96.png" sizes="96x96">
  <link rel="icon" type="image/svg+xml" href="<?php echo get_template_directory_uri(); ?>/resources/images/favicon.svg">
  <link rel="shortcut icon" href="<?php echo get_template_directory_uri(); ?>/resources/images/favicon.ico">
  <link rel="apple-touch-icon" sizes="180x180" href="<?php echo get_template_directory_uri(); ?>/resources/images/apple-touch-icon.png">
  <meta name="theme-color" content="#140921">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="util-bar" id="utilBar">
  <a href="https://dev.checkmarx.com" class="util-link">Checkmarx for Developers</a>
  <div class="util-divider"></div>
  <a href="/blog" class="util-link">Blog</a>
  <div class="util-divider"></div>
  <a href="#" class="util-link">Research</a>
  <div class="util-divider"></div>
  <a href="/latest-innovations" class="util-link">Latest Innovations</a>
</div>

<div class="nav-backdrop" id="navBackdrop"></div>

<nav id="mainNav">
  <div class="nav-inner">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="nav-logo" aria-label="Checkmarx Home">
      <img src="<?php echo get_template_directory_uri(); ?>/resources/images/logo-white.svg" alt="Checkmarx" height="19">
    </a>
    <ul class="nav-items" role="navigation" aria-label="Main navigation">
      <li class="nav-item" id="navPlatform"><button class="nav-trigger" aria-expanded="false" aria-controls="megaPlatform">Platform<svg class="chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg></button></li>
      <li class="nav-item" id="navSolutions"><button class="nav-trigger" aria-expanded="false" aria-controls="megaSolutions">Solutions<svg class="chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg></button></li>
      <li class="nav-item" id="navWhy"><button class="nav-trigger" aria-expanded="false" aria-controls="megaWhy">Why Checkmarx<svg class="chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg></button></li>
      <li class="nav-item" id="navResources"><button class="nav-trigger" aria-expanded="false" aria-controls="megaResources">Resources<svg class="chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg></button></li>
      <li class="nav-item" id="navCompany"><button class="nav-trigger" aria-expanded="false" aria-controls="megaCompany">Company<svg class="chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg></button></li>
      <li><a href="<?php echo esc_url(home_url('/pricing')); ?>" class="nav-trigger <?php echo is_page('pricing') ? 'active-page' : ''; ?>">Pricing</a></li>
    </ul>
    <div class="nav-right">
      <a href="<?php echo esc_url(home_url('/demo')); ?>" class="btn-get-started">
        <span>Get Started</span>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
      </a>
    </div>
    <button class="mob-hamburger" id="mobHamburger" aria-label="Open menu" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>

<!-- PLATFORM MEGA -->
<div class="mega" id="megaPlatform" role="dialog" aria-label="Platform menu">
  <div class="mega-inner" style="display:block;">
    <div class="pm-wrap">
      <a href="/platform" class="pm-banner cx-one">
        <div class="pm-banner-inner">
          <div class="pm-banner-eyebrow">Platform Overview</div>
          <div class="pm-banner-title">Checkmarx One</div>
          <div class="pm-banner-desc">The unified AI-powered application security platform &mdash; every surface, one correlated risk view.</div>
        </div>
        <div class="pm-banner-right">
          <div class="pm-badge">&#127942; Gartner Magic Quadrant Leader</div>
          <div class="pm-cta">Explore the platform &rarr;</div>
        </div>
      </a>
      <a href="#" class="pm-banner section"><div class="pm-banner-inner"><div class="pm-banner-title sm">AI-Powered Security Agents &mdash; Checkmarx Assist</div></div></a>
      <div class="pm-items-row">
        <a href="/developer-assist" class="pm-chip"><div class="pm-chip-icon icon-violet">&#9889;</div><span class="pm-chip-name">Developer Assist Agent</span><span class="pm-chip-new">New</span></a>
        <a href="/triage-and-remediation" class="pm-chip"><div class="pm-chip-icon icon-magenta">&#128270;</div><span class="pm-chip-name">Triage &amp; Remediation Assist Agent</span><span class="pm-chip-new">New</span></a>
        <a href="#" class="pm-chip"><div class="pm-chip-icon icon-violet">&#128268;</div><span class="pm-chip-name">Checkmarx MCP Server</span><span class="pm-chip-soon">Coming Soon</span></a>
      </div>
      <a href="#" class="pm-banner section"><div class="pm-banner-inner"><div class="pm-banner-title sm">Unified Risk Intelligence &amp; Governance (ASPM)</div></div></a>
      <div class="pm-items-row">
        <a href="/aspm" class="pm-chip"><div class="pm-chip-icon icon-teal">&#128202;</div><span class="pm-chip-name">ASPM &amp; Risk Orchestration</span></a>
      </div>
      <a href="#" class="pm-banner section"><div class="pm-banner-inner"><div class="pm-banner-title sm">Hybrid Scanning Engines</div></div></a>
      <div class="pm-hybrid-grid">
        <div>
          <div class="pm-hybrid-cat v">Developer Security</div>
          <div class="pm-hybrid-items">
            <a href="/sast" class="pm-hybrid-item"><div class="pm-hybrid-dot" style="background:#a88dfe"></div>AI SAST <span class="pm-chip-new" style="font-size:7px;margin-left:4px;">New</span></a>
            <a href="/secrets-detection" class="pm-hybrid-item"><div class="pm-hybrid-dot" style="background:#a88dfe"></div>Secrets Detection</a>
            <a href="/iac-security" class="pm-hybrid-item"><div class="pm-hybrid-dot" style="background:#a88dfe"></div>IaC Security</a>
            <a href="/api-security" class="pm-hybrid-item"><div class="pm-hybrid-dot" style="background:#a88dfe"></div>API Security</a>
          </div>
        </div>
        <div>
          <div class="pm-hybrid-cat o">Supply Chain Security</div>
          <div class="pm-hybrid-items">
            <a href="/sca" class="pm-hybrid-item"><div class="pm-hybrid-dot" style="background:#f79070"></div>SCA</a>
            <a href="/malicious-packages" class="pm-hybrid-item"><div class="pm-hybrid-dot" style="background:#f79070"></div>Malicious Package Protection</a>
            <a href="/container-security" class="pm-hybrid-item"><div class="pm-hybrid-dot" style="background:#f79070"></div>Container Security</a>
            <a href="/repository-health" class="pm-hybrid-item"><div class="pm-hybrid-dot" style="background:#f79070"></div>Repository Health</a>
          </div>
        </div>
        <div>
          <div class="pm-hybrid-cat m">AI Supply Chain</div>
          <div class="pm-hybrid-items">
            <a href="#" class="pm-hybrid-item"><div class="pm-hybrid-dot" style="background:#d580f0"></div>AI-BOM <span class="pm-chip-soon" style="margin-left:4px;">Coming Soon</span></a>
            <a href="#" class="pm-hybrid-item"><div class="pm-hybrid-dot" style="background:#d580f0"></div>Model Scanning <span class="pm-chip-soon" style="margin-left:4px;">Coming Soon</span></a>
            <a href="#" class="pm-hybrid-item"><div class="pm-hybrid-dot" style="background:#d580f0"></div>MCP Scanning <span class="pm-chip-soon" style="margin-left:4px;">Coming Soon</span></a>
            <a href="#" class="pm-hybrid-item"><div class="pm-hybrid-dot" style="background:#d580f0"></div>Agent Scanning <span class="pm-chip-soon" style="margin-left:4px;">Coming Soon</span></a>
          </div>
        </div>
        <div>
          <div class="pm-hybrid-cat b">Runtime Protection</div>
          <div class="pm-hybrid-items">
            <a href="/dast" class="pm-hybrid-item"><div class="pm-hybrid-dot" style="background:#5baaf0"></div>DAST for AI <span class="pm-chip-new" style="font-size:7px;margin-left:4px;">New</span></a>
          </div>
        </div>
      </div>
      <div class="pm-footer">
        <span class="pm-footer-label">Also explore</span>
        <a href="/integrations" class="pm-footer-link">&#128279; Integrations</a>
        <a href="/partners" class="pm-footer-link">&#129309; Partners</a>
        <a href="#" class="pm-footer-link">&#128737; Checkmarx Zero</a>
      </div>
    </div>
  </div>
</div>

<!-- SOLUTIONS MEGA -->
<div class="mega" id="megaSolutions" role="dialog" aria-label="Solutions menu">
  <div class="mega-inner">
    <div class="mega-col-label">By Industry</div>
    <div class="mega-industry-grid">
      <a href="/financial-services" class="mega-industry-item">&#127974; Financial Services</a>
      <a href="/global-capability-centers" class="mega-industry-item">&#127758; Global Capability Centers</a>
      <a href="/healthcare" class="mega-industry-item">&#127973; Healthcare</a>
      <a href="/insurance" class="mega-industry-item">&#128737; Insurance</a>
      <a href="/life-sciences" class="mega-industry-item">&#128300; Life Sciences</a>
      <a href="/public-sector" class="mega-industry-item">&#127963; Public Sector</a>
      <a href="/technology" class="mega-industry-item">&#128187; Technology</a>
    </div>
  </div>
</div>

<!-- WHY MEGA -->
<div class="mega" id="megaWhy" role="dialog" aria-label="Why Checkmarx menu">
  <div class="mega-inner" style="grid-template-columns:repeat(2,1fr);gap:0;max-width:700px;">
    <div style="padding-right:28px;border-right:1px solid rgba(107,52,253,0.12);">
      <div class="mega-col-label">Why Checkmarx</div>
      <div class="mega-links">
        <a href="/why-checkmarx" class="mega-link"><div class="mega-link-icon icon-violet">&#127942;</div><div class="mega-link-body"><span class="mega-link-name">Why Checkmarx</span><span class="mega-link-sub">Our differentiators &amp; strengths</span></div></a>
        <a href="/customer-stories" class="mega-link"><div class="mega-link-icon icon-magenta">&#128172;</div><div class="mega-link-body"><span class="mega-link-name">Customer Stories</span><span class="mega-link-sub">Real results from real customers</span></div></a>
        <a href="/checkmarx-vs-competition" class="mega-link"><div class="mega-link-icon icon-blue">&#9876;</div><div class="mega-link-body"><span class="mega-link-name">Checkmarx vs. The Competition</span><span class="mega-link-sub">See how we compare</span></div></a>
      </div>
    </div>
    <div style="padding-left:28px;">
      <div class="mega-col-label">Recognition</div>
      <div class="mega-links">
        <a href="/awards-recognition" class="mega-link"><div class="mega-link-icon icon-orange">&#129351;</div><div class="mega-link-body"><span class="mega-link-name">Awards &amp; Industry Recognition</span><span class="mega-link-sub">Gartner, Forrester &amp; analyst reports</span></div></a>
        <a href="/trust" class="mega-link"><div class="mega-link-icon icon-teal">&#128274;</div><div class="mega-link-body"><span class="mega-link-name">Trust Center</span><span class="mega-link-sub">Security, compliance &amp; certifications</span></div></a>
      </div>
    </div>
  </div>
</div>

<!-- RESOURCES MEGA -->
<div class="mega" id="megaResources" role="dialog" aria-label="Resources menu">
  <div class="mega-inner" style="grid-template-columns:repeat(3,1fr);">
    <div class="mega-resources-col">
      <div class="mega-col-label">Resources</div>
      <div class="mega-links">
        <a href="/resources/?type=analyst-report" class="mega-link"><div class="mega-link-icon icon-violet">&#128202;</div><div class="mega-link-body"><span class="mega-link-name">Analyst Reports</span><span class="mega-link-sub">Gartner, Forrester &amp; more</span></div></a>
        <a href="/resources/?type=solution-brief" class="mega-link"><div class="mega-link-icon icon-blue">&#128196;</div><div class="mega-link-body"><span class="mega-link-name">Solution Briefs</span><span class="mega-link-sub">Product-level deep dives</span></div></a>
        <a href="/resources/?type=video" class="mega-link"><div class="mega-link-icon icon-magenta">&#127909;</div><div class="mega-link-body"><span class="mega-link-name">Videos</span><span class="mega-link-sub">Product tours &amp; explainers</span></div></a>
        <a href="/resources/?type=webinar" class="mega-link"><div class="mega-link-icon icon-orange">&#128225;</div><div class="mega-link-body"><span class="mega-link-name">Webinars</span><span class="mega-link-sub">Live and on-demand sessions</span></div></a>
      </div>
      <a href="/resources" class="mega-view-all">View All Resources &rarr;</a>
    </div>
    <div class="mega-resources-col">
      <div class="mega-col-label">Learn</div>
      <div class="mega-links">
        <a href="/blog" class="mega-link"><div class="mega-link-icon icon-violet">&#9997;</div><div class="mega-link-body"><span class="mega-link-name">Blog</span><span class="mega-link-sub">AppSec insights &amp; news</span></div></a>
        <a href="#" class="mega-link"><div class="mega-link-icon icon-blue">&#127919;</div><div class="mega-link-body"><span class="mega-link-name">Demos</span><span class="mega-link-sub">See Checkmarx in action</span></div></a>
        <a href="#" class="mega-link"><div class="mega-link-icon icon-orange">&#128218;</div><div class="mega-link-body"><span class="mega-link-name">Documentation</span><span class="mega-link-sub">Technical guides &amp; API docs</span></div></a>
        <a href="/learn" class="mega-link"><div class="mega-link-icon icon-magenta">&#128161;</div><div class="mega-link-body"><span class="mega-link-name">Knowledge Hub</span><span class="mega-link-sub">Best practices &amp; how-tos</span></div></a>
        <a href="#" class="mega-link"><div class="mega-link-icon icon-teal">&#127891;</div><div class="mega-link-body"><span class="mega-link-name">Customer Enablement</span><span class="mega-link-sub">Training &amp; certifications</span></div></a>
      </div>
    </div>
    <div class="mega-resources-col">
      <div class="mega-col-label">Research</div>
      <div class="mega-links">
        <a href="#" class="mega-link"><div class="mega-link-icon icon-orange">&#128300;</div><div class="mega-link-body"><span class="mega-link-name">Current Vulnerabilities</span><span class="mega-link-sub">Latest CVEs &amp; threat intel</span></div></a>
        <a href="#" class="mega-link"><div class="mega-link-icon icon-violet">&#128737;</div><div class="mega-link-body"><span class="mega-link-name">Zero Blog</span><span class="mega-link-sub">Checkmarx Zero research</span></div></a>
        <a href="#" class="mega-link"><div class="mega-link-icon icon-blue">&#128218;</div><div class="mega-link-body"><span class="mega-link-name">Resources</span><span class="mega-link-sub">Research papers &amp; reports</span></div></a>
      </div>
    </div>
  </div>
</div>

<!-- COMPANY MEGA -->
<div class="mega" id="megaCompany" role="dialog" aria-label="Company menu">
  <div class="mega-inner" style="grid-template-columns:repeat(3,1fr);">
    <div class="mega-company-col">
      <div class="mega-col-label">About Checkmarx</div>
      <div class="mega-links">
        <a href="/about-us" class="mega-link"><div class="mega-link-icon icon-violet">&#127970;</div><div class="mega-link-body"><span class="mega-link-name">About Us</span><span class="mega-link-sub">Our mission and story</span></div></a>
        <a href="#" class="mega-link"><div class="mega-link-icon icon-blue">&#128101;</div><div class="mega-link-body"><span class="mega-link-name">Leadership</span><span class="mega-link-sub">Meet the executive team</span></div></a>
        <a href="/press-releases" class="mega-link"><div class="mega-link-icon icon-orange">&#128240;</div><div class="mega-link-body"><span class="mega-link-name">Press Releases</span><span class="mega-link-sub">Latest company news</span></div></a>
        <a href="#" class="mega-link"><div class="mega-link-icon icon-magenta">&#128197;</div><div class="mega-link-body"><span class="mega-link-name">Events</span><span class="mega-link-sub">Conferences &amp; webinars</span></div></a>
        <a href="#" class="mega-link"><div class="mega-link-icon icon-violet">&#127912;</div><div class="mega-link-body"><span class="mega-link-name">Brand Kit</span><span class="mega-link-sub">Logos, assets &amp; guidelines</span></div></a>
        <a href="#" class="mega-link"><div class="mega-link-icon icon-teal">&#128188;</div><div class="mega-link-body"><span class="mega-link-name">Careers</span><span class="mega-link-sub">Join the team</span></div></a>
      </div>
    </div>
    <div class="mega-company-col">
      <div class="mega-col-label">Services</div>
      <div class="mega-links">
        <a href="#" class="mega-link"><div class="mega-link-icon icon-violet">&#11088;</div><div class="mega-link-body"><span class="mega-link-name">Premium Services</span><span class="mega-link-sub">Expert-led security programs</span></div></a>
        <a href="/support-premium" class="mega-link"><div class="mega-link-icon icon-blue">&#128663;</div><div class="mega-link-body"><span class="mega-link-name">Support</span><span class="mega-link-sub">Technical support plans</span></div></a>
        <a href="/appsec-maturity-methodology-assessment/" class="mega-link"><div class="mega-link-icon icon-orange">&#128203;</div><div class="mega-link-body"><span class="mega-link-name">Maturity Assessment</span><span class="mega-link-sub">Evaluate your AppSec program</span></div></a>
      </div>
    </div>
    <div class="mega-company-col">
      <div class="mega-col-label">Get in Touch</div>
      <div class="mega-links">
        <a href="#" class="mega-link"><div class="mega-link-icon icon-violet">&#127911;</div><div class="mega-link-body"><span class="mega-link-name">Support Portal</span><span class="mega-link-sub">Access your support tickets</span></div></a>
        <a href="#" class="mega-link"><div class="mega-link-icon icon-magenta">&#9993;</div><div class="mega-link-body"><span class="mega-link-name">Contact Us</span><span class="mega-link-sub">Talk to our team</span></div></a>
      </div>
    </div>
  </div>
</div>

<!-- ══════════════════════════════════════
     MOBILE DRAWER
══════════════════════════════════════ -->
<div class="mob-drawer" id="mobDrawer" role="dialog" aria-modal="true" aria-label="Mobile navigation">
  <div class="mob-drawer-header">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="mob-drawer-logo">
      <img src="<?php echo get_template_directory_uri(); ?>/resources/images/logo-white.svg" alt="Checkmarx" height="18">
    </a>
    <button class="mob-drawer-close" id="mobDrawerClose" aria-label="Close menu">
      <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5"><path d="M18 6 6 18M6 6l12 12"/></svg>
    </button>
  </div>
  <div class="mob-drawer-body">

    <!-- Platform -->
    <div class="mob-section">
      <button class="mob-section-trigger" aria-expanded="false">Platform<svg viewBox="0 0 24 24" fill="none" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg></button>
      <div class="mob-section-body">
        <a href="/platform" class="mob-link"><div class="mob-link-icon icon-violet">&#127760;</div>Checkmarx One &mdash; Platform Overview</a>
        <span class="mob-sub-label">AI-Powered Agents</span>
        <div class="mob-chip-row">
          <a href="/developer-assist" class="mob-chip"><span class="mob-chip-icon">&#9889;</span>Developer Assist<span class="mob-chip-badge">New</span></a>
          <a href="#" class="mob-chip"><span class="mob-chip-icon">&#128270;</span>Triage &amp; Remediation Assist<span class="mob-chip-badge">New</span></a>
          <a href="#" class="mob-chip"><span class="mob-chip-icon">&#128268;</span>Checkmarx MCP Server<span class="pm-chip-soon">Coming Soon</span></a>
        </div>
        <span class="mob-sub-label">ASPM</span>
        <a href="/aspm" class="mob-link"><div class="mob-link-icon icon-teal">&#128202;</div>ASPM &amp; Risk Orchestration</a>
        <span class="mob-sub-label">Developer Security</span>
        <a href="/sast" class="mob-link"><div class="mob-link-icon icon-violet">&#128269;</div>AI SAST</a>
        <a href="/secrets-detection" class="mob-link"><div class="mob-link-icon icon-violet">&#128273;</div>Secrets Detection</a>
        <a href="/iac-security" class="mob-link"><div class="mob-link-icon icon-violet">&#127959;</div>IaC Security</a>
        <a href="/api-security" class="mob-link"><div class="mob-link-icon icon-violet">&#127760;</div>API Security</a>
        <span class="mob-sub-label">Supply Chain</span>
        <a href="/sca" class="mob-link"><div class="mob-link-icon icon-orange">&#128230;</div>SCA</a>
        <a href="/malicious-package-protection" class="mob-link"><div class="mob-link-icon icon-orange">&#128680;</div>Malicious Package Protection</a>
        <a href="/container-security" class="mob-link"><div class="mob-link-icon icon-orange">&#128225;</div>Container Security</a>
        <span class="mob-sub-label">AI Supply Chain</span>
        <a href="#" class="mob-link"><div class="mob-link-icon icon-magenta">&#129302;</div>AI-BOM <span class="pm-chip-soon" style="margin-left:auto;">Coming Soon</span></a>
        <a href="#" class="mob-link"><div class="mob-link-icon icon-magenta">&#129504;</div>Model Scanning <span class="pm-chip-soon" style="margin-left:auto;">Coming Soon</span></a>
        <a href="#" class="mob-link"><div class="mob-link-icon icon-magenta">&#128268;</div>MCP Scanning <span class="pm-chip-soon" style="margin-left:auto;">Coming Soon</span></a>
        <span class="mob-sub-label">Runtime</span>
        <a href="/dast" class="mob-link"><div class="mob-link-icon icon-blue">&#127760;</div>DAST for AI</a>
        <span class="mob-sub-label">Also Explore</span>
        <a href="/integrations" class="mob-link"><div class="mob-link-icon icon-violet">&#128279;</div>Integrations</a>
        <a href="/partners" class="mob-link"><div class="mob-link-icon icon-blue">&#129309;</div>Partners</a>
        <a href="#" class="mob-link"><div class="mob-link-icon icon-orange">&#128737;</div>Checkmarx Zero</a>
      </div>
    </div>

    <!-- Solutions -->
    <div class="mob-section">
      <button class="mob-section-trigger" aria-expanded="false">Solutions<svg viewBox="0 0 24 24" fill="none" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg></button>
      <div class="mob-section-body">
        <span class="mob-sub-label">By Industry</span>
        <a href="/financial-services" class="mob-link"><div class="mob-link-icon icon-blue">&#127974;</div>Financial Services</a>
        <a href="/global-capability-centers" class="mob-link"><div class="mob-link-icon icon-violet">&#127758;</div>Global Capability Centers</a>
        <a href="/healthcare" class="mob-link"><div class="mob-link-icon icon-teal">&#127973;</div>Healthcare</a>
        <a href="/insurance" class="mob-link"><div class="mob-link-icon icon-blue">&#128737;</div>Insurance</a>
        <a href="/life-sciences" class="mob-link"><div class="mob-link-icon icon-teal">&#128300;</div>Life Sciences</a>
        <a href="/public-sector" class="mob-link"><div class="mob-link-icon icon-violet">&#127963;</div>Public Sector</a>
        <a href="/technology" class="mob-link"><div class="mob-link-icon icon-orange">&#128187;</div>Technology</a>
      </div>
    </div>

    <!-- Why -->
    <div class="mob-section">
      <button class="mob-section-trigger" aria-expanded="false">Why Checkmarx<svg viewBox="0 0 24 24" fill="none" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg></button>
      <div class="mob-section-body">
        <a href="/why-checkmarx" class="mob-link"><div class="mob-link-icon icon-violet">&#127942;</div>Why Checkmarx</a>
        <a href="/customer-stories" class="mob-link"><div class="mob-link-icon icon-magenta">&#128172;</div>Customer Stories</a>
        <a href="/checkmarx-vs-competition" class="mob-link"><div class="mob-link-icon icon-blue">&#9876;</div>Checkmarx vs. The Competition</a>
        <span class="mob-sub-label">Recognition</span>
        <a href="/awards-recognition" class="mob-link"><div class="mob-link-icon icon-orange">&#129351;</div>Awards &amp; Industry Recognition</a>
        <a href="/trust" class="mob-link"><div class="mob-link-icon icon-teal">&#128274;</div>Trust Center</a>
      </div>
    </div>

    <!-- Resources -->
    <div class="mob-section">
      <button class="mob-section-trigger" aria-expanded="false">Resources<svg viewBox="0 0 24 24" fill="none" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg></button>
      <div class="mob-section-body">
        <span class="mob-sub-label">Content</span>
        <a href="/resources/?type=analyst-report" class="mob-link"><div class="mob-link-icon icon-violet">&#128202;</div>Analyst Reports</a>
        <a href="/resources/?type=solution-brief" class="mob-link"><div class="mob-link-icon icon-blue">&#128196;</div>Solution Briefs</a>
        <a href="/resources/?type=video" class="mob-link"><div class="mob-link-icon icon-magenta">&#127909;</div>Videos</a>
        <a href="/resources/?type=webinar" class="mob-link"><div class="mob-link-icon icon-orange">&#128225;</div>Webinars</a>
        <span class="mob-sub-label">Learn</span>
        <a href="/blog" class="mob-link"><div class="mob-link-icon icon-violet">&#9997;</div>Blog</a>
        <a href="#" class="mob-link"><div class="mob-link-icon icon-blue">&#127919;</div>Demos</a>
        <a href="https://docs.checkmarx.com" class="mob-link"><div class="mob-link-icon icon-orange">&#128218;</div>Documentation</a>
        <span class="mob-sub-label">Research</span>
        <a href="#" class="mob-link"><div class="mob-link-icon icon-orange">&#128300;</div>Current Vulnerabilities</a>
        <a href="#" class="mob-link"><div class="mob-link-icon icon-violet">&#128737;</div>Zero Blog</a>
      </div>
    </div>

    <!-- Company -->
    <div class="mob-section">
      <button class="mob-section-trigger" aria-expanded="false">Company<svg viewBox="0 0 24 24" fill="none" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg></button>
      <div class="mob-section-body">
        <a href="/about-us" class="mob-link"><div class="mob-link-icon icon-violet">&#127970;</div>About Us</a>
        <a href="#" class="mob-link"><div class="mob-link-icon icon-blue">&#128101;</div>Leadership</a>
        <a href="/press-releases" class="mob-link"><div class="mob-link-icon icon-orange">&#128240;</div>Press Releases</a>
        <a href="/events" class="mob-link"><div class="mob-link-icon icon-magenta">&#128197;</div>Events</a>
        <a href="#" class="mob-link"><div class="mob-link-icon icon-teal">&#128188;</div>Careers</a>
        <span class="mob-sub-label">Services</span>
        <a href="#" class="mob-link"><div class="mob-link-icon icon-violet">&#11088;</div>Premium Services</a>
        <a href="/support-premium" class="mob-link"><div class="mob-link-icon icon-blue">&#128663;</div>Support</a>
        <a href="#" class="mob-link"><div class="mob-link-icon icon-orange">&#128203;</div>Maturity Assessment</a>
      </div>
    </div>

    <!-- Pricing flat link -->
    <div class="mob-section" style="border-bottom:none;">
      <a href="<?php echo esc_url(home_url('/pricing')); ?>" class="mob-section-trigger" style="cursor:pointer;">Pricing</a>
    </div>

  </div>
  <div class="mob-cta-area">
    <a href="<?php echo esc_url(home_url('/demo')); ?>" class="mob-btn-primary">Get Started &rarr;</a>
    <a href="<?php echo esc_url(home_url('/demo')); ?>" class="mob-btn-secondary">Schedule a Demo</a>
  </div>
</div>
