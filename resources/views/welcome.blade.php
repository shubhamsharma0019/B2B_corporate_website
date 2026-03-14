<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SimSun Futronics Inc. — QSR Technology & Operational Performance</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800;900&family=Barlow:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = {
    theme: {
        extend: {
            fontFamily: {
                display: ['Barlow Condensed', 'sans-serif'],
                body: ['Barlow', 'sans-serif'],
                mono: ['DM Mono', 'monospace'],
            },
            colors: {
                brand: {
                    navy:   '#0A1628',
                    dark:   '#0D1F3C',
                    blue:   '#0F4C8A',
                    mid:    '#1A6CC4',
                    light:  '#3A8DDE',
                    accent: '#F0A500',
                    gold:   '#E8961A',
                    steel:  '#B8C8DC',
                    mist:   '#E8EFF7',
                }
            }
        }
    }
}
</script>
<style>
*{box-sizing:border-box;}
body{font-family:'Barlow',sans-serif;background:#0A1628;color:#E8EFF7;margin:0;}
.nav-link{position:relative;color:#B8C8DC;font-family:'Barlow Condensed',sans-serif;font-weight:600;font-size:.95rem;letter-spacing:.08em;text-transform:uppercase;transition:color .2s;text-decoration:none;}
.nav-link::after{content:'';position:absolute;bottom:-4px;left:0;width:0;height:2px;background:#F0A500;transition:width .3s ease;}
.nav-link:hover{color:#fff;}.nav-link:hover::after{width:100%;}
.btn-primary{display:inline-flex;align-items:center;gap:8px;background:#F0A500;color:#0A1628;font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:1rem;letter-spacing:.06em;text-transform:uppercase;padding:.75rem 1.75rem;border:none;clip-path:polygon(0 0,calc(100% - 12px) 0,100% 12px,100% 100%,0 100%);transition:background .2s,transform .15s;cursor:pointer;text-decoration:none;}
.btn-primary:hover{background:#E8961A;transform:translateY(-2px);}
.btn-outline{display:inline-flex;align-items:center;gap:8px;background:transparent;color:#F0A500;font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:1rem;letter-spacing:.06em;text-transform:uppercase;padding:.75rem 1.75rem;border:2px solid #F0A500;transition:background .2s,color .2s,transform .15s;cursor:pointer;text-decoration:none;}
.btn-outline:hover{background:#F0A500;color:#0A1628;transform:translateY(-2px);}
.section-label{font-family:'DM Mono',monospace;font-size:.75rem;letter-spacing:.15em;text-transform:uppercase;color:#F0A500;}
.heading-xl{font-family:'Barlow Condensed',sans-serif;font-weight:900;text-transform:uppercase;line-height:.92;letter-spacing:-.01em;}
.heading-lg{font-family:'Barlow Condensed',sans-serif;font-weight:800;text-transform:uppercase;line-height:1;letter-spacing:.01em;}
.grid-line{background-image:linear-gradient(rgba(26,108,196,.08) 1px,transparent 1px),linear-gradient(90deg,rgba(26,108,196,.08) 1px,transparent 1px);background-size:60px 60px;}
.service-card{background:rgba(13,31,60,.6);border:1px solid rgba(26,108,196,.25);transition:all .3s ease;position:relative;overflow:hidden;}
.service-card::before{content:'';position:absolute;top:0;left:0;width:3px;height:0;background:#F0A500;transition:height .3s ease;}
.service-card:hover{border-color:rgba(26,108,196,.6);background:rgba(13,31,60,.9);transform:translateY(-4px);}
.service-card:hover::before{height:100%;}
.stat-number{font-family:'Barlow Condensed',sans-serif;font-weight:900;font-size:3.5rem;color:#F0A500;line-height:1;}
.animate-on-scroll{opacity:0;transform:translateY(25px);transition:opacity .7s ease,transform .7s ease;}
.animate-on-scroll.visible{opacity:1;transform:translateY(0);}
#mobile-menu{display:none;}
#mobile-menu.open{display:block;}
</style>
</head>
<body class="grid-line">

<!-- NAVBAR -->
<header id="navbar" style="position:fixed;top:0;left:0;right:0;z-index:50;background:rgba(10,22,40,.85);backdrop-filter:blur(12px);border-bottom:1px solid rgba(26,108,196,.15);transition:all .3s;">
<div style="max-width:1280px;margin:0 auto;padding:1rem 1.5rem;display:flex;align-items:center;justify-content:space-between;">
    <a href="#" style="display:flex;align-items:center;gap:12px;text-decoration:none;">
        <div style="width:40px;height:40px;background:#F0A500;clip-path:polygon(0 0,calc(100% - 8px) 0,100% 8px,100% 100%,0 100%);display:flex;align-items:center;justify-content:center;">
            <span style="font-family:'Barlow Condensed',sans-serif;font-weight:900;font-size:1.1rem;color:#0A1628;">SF</span>
        </div>
        <div>
            <div style="font-family:'Barlow Condensed',sans-serif;font-weight:800;font-size:1.1rem;letter-spacing:.04em;color:#fff;text-transform:uppercase;line-height:1;">SimSun Futronics</div>
            <div style="font-family:'DM Mono',monospace;font-size:.6rem;letter-spacing:.12em;color:#F0A500;text-transform:uppercase;">QSR Technology &amp; Consulting</div>
        </div>
    </a>
    <nav style="display:flex;align-items:center;gap:2rem;">
        <a href="#" class="nav-link" style="color:#fff;">Home</a>
        <a href="#about" class="nav-link">About</a>
        <a href="#services" class="nav-link">Services</a>
        <a href="#contact" class="nav-link">Contact</a>
    </nav>
    <a href="#contact" class="btn-primary" style="font-size:.875rem;">Book Free Consultation</a>
</div>
</header>

<!-- HERO -->
<section style="position:relative;min-height:100vh;display:flex;align-items:center;padding-top:6rem;padding-bottom:4rem;overflow:hidden;">
    <div style="position:absolute;inset:0;background:linear-gradient(135deg,#060E1A 0%,#0A1628 50%,#0D1F3C 100%);"></div>
    <div style="position:absolute;inset:0;background:radial-gradient(ellipse 80% 60% at 70% 50%,rgba(26,108,196,.15) 0%,transparent 60%);"></div>
    <div style="position:absolute;top:0;right:0;width:50%;height:100%;pointer-events:none;">
        <svg width="100%" height="100%" viewBox="0 0 600 800" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice">
            <line x1="0" y1="0" x2="600" y2="400" stroke="rgba(240,165,0,.06)" stroke-width="1"/>
            <line x1="100" y1="0" x2="600" y2="350" stroke="rgba(26,108,196,.08)" stroke-width="1"/>
            <line x1="200" y1="0" x2="600" y2="800" stroke="rgba(26,108,196,.05)" stroke-width="1"/>
            <rect x="400" y="100" width="120" height="120" stroke="rgba(240,165,0,.08)" stroke-width="1" fill="none"/>
            <rect x="450" y="150" width="80" height="80" stroke="rgba(26,108,196,.1)" stroke-width="1" fill="none"/>
            <circle cx="480" cy="300" r="80" stroke="rgba(26,108,196,.06)" stroke-width="1" fill="none"/>
        </svg>
    </div>
    <div style="position:relative;max-width:1280px;margin:0 auto;padding:0 1.5rem;width:100%;">
        <div style="max-width:56rem;">
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:1.5rem;" class="animate-on-scroll">
                <div style="width:32px;height:2px;background:#F0A500;"></div>
                <span class="section-label">Canada's QSR Technology Partner</span>
            </div>
            <h1 class="heading-xl animate-on-scroll" style="font-size:clamp(2.8rem,6vw,5.2rem);color:#fff;margin-bottom:1.5rem;">
                QSR Technology<br>
                <span style="color:#F0A500;">&amp; Operational</span><br>
                Performance —<br>
                <span style="color:#3A8DDE;">Delivered in the Field</span>
            </h1>
            <p style="color:#B8C8DC;font-size:1.125rem;line-height:1.7;max-width:38rem;margin-bottom:2rem;" class="animate-on-scroll">
                We help QSR and TSR operators modernize store technology, improve speed-of-service, and reduce operational leakage through proven systems, field execution, and expert consulting.
            </p>
            <div style="display:flex;flex-wrap:wrap;gap:1rem;margin-bottom:2.5rem;" class="animate-on-scroll">
                <a href="#contact" class="btn-primary">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Book Free Consultation
                </a>
                <a href="#contact" class="btn-outline">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    Request Site Assessment
                </a>
            </div>
            <div style="display:flex;align-items:center;gap:1rem;" class="animate-on-scroll">
                <div style="display:flex;">
                    <div style="width:36px;height:36px;border-radius:50%;border:2px solid #0A1628;background:rgba(26,108,196,.3);display:flex;align-items:center;justify-content:center;margin-right:-8px;"><svg width="14" height="14" fill="#B8C8DC" viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg></div>
                    <div style="width:36px;height:36px;border-radius:50%;border:2px solid #0A1628;background:rgba(26,108,196,.3);display:flex;align-items:center;justify-content:center;margin-right:-8px;"><svg width="14" height="14" fill="#B8C8DC" viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg></div>
                    <div style="width:36px;height:36px;border-radius:50%;border:2px solid #0A1628;background:rgba(26,108,196,.3);display:flex;align-items:center;justify-content:center;"><svg width="14" height="14" fill="#B8C8DC" viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg></div>
                </div>
                <div style="width:1px;height:32px;background:rgba(26,108,196,.3);"></div>
                <p style="color:#B8C8DC;font-size:.875rem;"><span style="color:#F0A500;font-weight:700;font-family:'Barlow Condensed',sans-serif;font-size:1.1rem;">70+</span> years of combined QSR experience across multiple countries and continents</p>
            </div>
        </div>
    </div>
</section>

<!-- STATS BAR -->
<section style="background:linear-gradient(90deg,#0D1F3C,#0F4C8A,#0D1F3C);border-top:1px solid rgba(26,108,196,.3);border-bottom:1px solid rgba(26,108,196,.3);">
    <div style="max-width:1280px;margin:0 auto;padding:2.5rem 1.5rem;">
        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:2rem;">
            <div style="text-align:center;" class="animate-on-scroll"><div class="stat-number">70+</div><div style="color:#B8C8DC;font-size:.75rem;text-transform:uppercase;letter-spacing:.08em;">Years Combined Experience</div></div>
            <div style="text-align:center;" class="animate-on-scroll"><div class="stat-number">9</div><div style="color:#B8C8DC;font-size:.75rem;text-transform:uppercase;letter-spacing:.08em;">Technology Service Areas</div></div>
            <div style="text-align:center;" class="animate-on-scroll"><div class="stat-number">100%</div><div style="color:#B8C8DC;font-size:.75rem;text-transform:uppercase;letter-spacing:.08em;">Field-Tested Solutions</div></div>
            <div style="text-align:center;" class="animate-on-scroll"><div class="stat-number">Free</div><div style="color:#B8C8DC;font-size:.75rem;text-transform:uppercase;letter-spacing:.08em;">First Consultation</div></div>
        </div>
    </div>
</section>

<!-- MARKET REALITY -->
<section style="padding:5rem 0;position:relative;" id="about">
    <div style="position:absolute;inset:0;background:radial-gradient(ellipse 60% 50% at 20% 50%,rgba(15,76,138,.12) 0%,transparent 60%);pointer-events:none;"></div>
    <div style="max-width:1280px;margin:0 auto;padding:0 1.5rem;position:relative;">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:4rem;align-items:center;">
            <div>
                <span class="section-label animate-on-scroll">Market Reality</span>
                <h2 class="heading-lg animate-on-scroll" style="font-size:clamp(2rem,4vw,3rem);color:#fff;margin-top:.75rem;margin-bottom:1.5rem;">
                    QSR MARGINS ARE<br><span style="color:#F0A500;">UNDER PRESSURE</span> —<br>TECHNOLOGY AND<br>PROCESS MUST WORK TOGETHER
                </h2>
            </div>
            <div>
                <p style="color:#B8C8DC;line-height:1.7;margin-bottom:1.25rem;" class="animate-on-scroll">The Canadian QSR industry is going through one of its most challenging phases in decades. Rising food costs, increasing labour expenses, higher aggregator commissions, and stricter franchisor standards are putting unprecedented pressure on store-level profitability.</p>
                <p style="color:#B8C8DC;line-height:1.7;margin-bottom:1.25rem;" class="animate-on-scroll">Many operators are facing shrinking margins, operational inconsistency, and rising technology complexity.</p>
                <div style="border-left:3px solid #F0A500;padding-left:1.25rem;margin-bottom:1.5rem;" class="animate-on-scroll">
                    <p style="color:#fff;font-weight:600;line-height:1.6;">SimSun Futronics Inc. helps operators turn these pressures into measurable operational gains through structured technology deployment and field-tested operational consulting.</p>
                </div>
                <a href="#services" class="btn-outline animate-on-scroll">View Our Services →</a>
            </div>
        </div>
        <div style="margin-top:4rem;display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;">
            <div class="service-card animate-on-scroll" style="padding:1.25rem;">
                <div style="color:#F0A500;font-family:'Barlow Condensed',sans-serif;font-weight:900;font-size:1.8rem;">↑</div>
                <div style="color:#fff;font-family:'Barlow Condensed',sans-serif;text-transform:uppercase;letter-spacing:.08em;font-size:.875rem;margin:.25rem 0;">Food Costs</div>
                <div style="color:rgba(184,200,220,.7);font-size:.75rem;line-height:1.4;">Rising commodity and supply chain pressures</div>
            </div>
            <div class="service-card animate-on-scroll" style="padding:1.25rem;">
                <div style="color:#F0A500;font-family:'Barlow Condensed',sans-serif;font-weight:900;font-size:1.8rem;">↑</div>
                <div style="color:#fff;font-family:'Barlow Condensed',sans-serif;text-transform:uppercase;letter-spacing:.08em;font-size:.875rem;margin:.25rem 0;">Labour Costs</div>
                <div style="color:rgba(184,200,220,.7);font-size:.75rem;line-height:1.4;">Increasing minimum wages and scheduling complexity</div>
            </div>
            <div class="service-card animate-on-scroll" style="padding:1.25rem;">
                <div style="color:#F0A500;font-family:'Barlow Condensed',sans-serif;font-weight:900;font-size:1.8rem;">↑</div>
                <div style="color:#fff;font-family:'Barlow Condensed',sans-serif;text-transform:uppercase;letter-spacing:.08em;font-size:.875rem;margin:.25rem 0;">Aggregator Fees</div>
                <div style="color:rgba(184,200,220,.7);font-size:.75rem;line-height:1.4;">Higher third-party delivery commissions</div>
            </div>
            <div class="service-card animate-on-scroll" style="padding:1.25rem;">
                <div style="color:#F0A500;font-family:'Barlow Condensed',sans-serif;font-weight:900;font-size:1.8rem;">↑</div>
                <div style="color:#fff;font-family:'Barlow Condensed',sans-serif;text-transform:uppercase;letter-spacing:.08em;font-size:.875rem;margin:.25rem 0;">Franchisor Standards</div>
                <div style="color:rgba(184,200,220,.7);font-size:.75rem;line-height:1.4;">Stricter tech compliance requirements</div>
            </div>
        </div>
    </div>
</section>

<!-- SERVICES GRID -->
<section style="background:#060E1A;padding:5rem 0;" id="services">
    <div style="max-width:1280px;margin:0 auto;padding:0 1.5rem;">
        <div style="text-align:center;margin-bottom:3.5rem;">
            <span class="section-label animate-on-scroll">What We Do</span>
            <h2 class="heading-lg animate-on-scroll" style="font-size:clamp(2rem,4vw,3rem);color:#fff;margin-top:.75rem;">CORE <span style="color:#F0A500;">SERVICES</span></h2>
        </div>
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1.5rem;">

            <a href="#" class="service-card" style="display:block;padding:1.75rem;text-decoration:none;cursor:pointer;" onmouseover="this.querySelector('h3').style.color='#F0A500'" onmouseout="this.querySelector('h3').style.color='#fff'">
                <div style="display:flex;align-items:start;justify-content:space-between;margin-bottom:1rem;">
                    <div style="width:48px;height:48px;background:rgba(26,108,196,.15);border:1px solid rgba(26,108,196,.3);display:flex;align-items:center;justify-content:center;"><svg width="22" height="22" fill="none" stroke="#3A8DDE" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v18m0 0h10a2 2 0 002-2V9M9 21H5a2 2 0 01-2-2V9m0 0h18"/></svg></div>
                    <span style="font-family:'DM Mono',monospace;font-size:.65rem;letter-spacing:.1em;color:#6B8299;text-transform:uppercase;border:1px solid rgba(26,108,196,.2);padding:2px 8px;">Hardware & Software</span>
                </div>
                <h3 style="color:#fff;font-family:'Barlow Condensed',sans-serif;font-size:1.2rem;text-transform:uppercase;letter-spacing:.05em;margin-bottom:.5rem;transition:color .2s;">POS Systems</h3>
                <p style="color:#B8C8DC;font-size:.875rem;line-height:1.6;">Deployment, peripherals, upgrades, and field support for complete POS environments.</p>
            </a>

            <a href="#" class="service-card" style="display:block;padding:1.75rem;text-decoration:none;cursor:pointer;" onmouseover="this.querySelector('h3').style.color='#F0A500'" onmouseout="this.querySelector('h3').style.color='#fff'">
                <div style="display:flex;align-items:start;justify-content:space-between;margin-bottom:1rem;">
                    <div style="width:48px;height:48px;background:rgba(26,108,196,.15);border:1px solid rgba(26,108,196,.3);display:flex;align-items:center;justify-content:center;"><svg width="22" height="22" fill="none" stroke="#3A8DDE" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/></svg></div>
                    <span style="font-family:'DM Mono',monospace;font-size:.65rem;letter-spacing:.1em;color:#6B8299;text-transform:uppercase;border:1px solid rgba(26,108,196,.2);padding:2px 8px;">PAR / Panasonic / Quail</span>
                </div>
                <h3 style="color:#fff;font-family:'Barlow Condensed',sans-serif;font-size:1.2rem;text-transform:uppercase;letter-spacing:.05em;margin-bottom:.5rem;transition:color .2s;">Drive-Thru Headsets</h3>
                <p style="color:#B8C8DC;font-size:.875rem;line-height:1.6;">Supply, installation, replacement, tuning, and troubleshooting for all major systems.</p>
            </a>

            <a href="#" class="service-card" style="display:block;padding:1.75rem;text-decoration:none;cursor:pointer;" onmouseover="this.querySelector('h3').style.color='#F0A500'" onmouseout="this.querySelector('h3').style.color='#fff'">
                <div style="display:flex;align-items:start;justify-content:space-between;margin-bottom:1rem;">
                    <div style="width:48px;height:48px;background:rgba(26,108,196,.15);border:1px solid rgba(26,108,196,.3);display:flex;align-items:center;justify-content:center;"><svg width="22" height="22" fill="none" stroke="#3A8DDE" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
                    <span style="font-family:'DM Mono',monospace;font-size:.65rem;letter-spacing:.1em;color:#6B8299;text-transform:uppercase;border:1px solid rgba(26,108,196,.2);padding:2px 8px;">Summit</span>
                </div>
                <h3 style="color:#fff;font-family:'Barlow Condensed',sans-serif;font-size:1.2rem;text-transform:uppercase;letter-spacing:.05em;margin-bottom:.5rem;transition:color .2s;">Drive-Thru Timer</h3>
                <p style="color:#B8C8DC;font-size:.875rem;line-height:1.6;">Supply, installation, replacement, tuning, and troubleshooting for Summit systems.</p>
            </a>

            <a href="#" class="service-card" style="display:block;padding:1.75rem;text-decoration:none;cursor:pointer;" onmouseover="this.querySelector('h3').style.color='#F0A500'" onmouseout="this.querySelector('h3').style.color='#fff'">
                <div style="display:flex;align-items:start;justify-content:space-between;margin-bottom:1rem;">
                    <div style="width:48px;height:48px;background:rgba(26,108,196,.15);border:1px solid rgba(26,108,196,.3);display:flex;align-items:center;justify-content:center;"><svg width="22" height="22" fill="none" stroke="#3A8DDE" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg></div>
                    <span style="font-family:'DM Mono',monospace;font-size:.65rem;letter-spacing:.1em;color:#6B8299;text-transform:uppercase;border:1px solid rgba(26,108,196,.2);padding:2px 8px;">Cloud Managed</span>
                </div>
                <h3 style="color:#fff;font-family:'Barlow Condensed',sans-serif;font-size:1.2rem;text-transform:uppercase;letter-spacing:.05em;margin-bottom:.5rem;transition:color .2s;">Digital Menu Boards</h3>
                <p style="color:#B8C8DC;font-size:.875rem;line-height:1.6;">Cloud-managed indoor/outdoor boards with centralized CMS control and POS integration.</p>
            </a>

            <a href="#" class="service-card" style="display:block;padding:1.75rem;text-decoration:none;cursor:pointer;" onmouseover="this.querySelector('h3').style.color='#F0A500'" onmouseout="this.querySelector('h3').style.color='#fff'">
                <div style="display:flex;align-items:start;justify-content:space-between;margin-bottom:1rem;">
                    <div style="width:48px;height:48px;background:rgba(26,108,196,.15);border:1px solid rgba(26,108,196,.3);display:flex;align-items:center;justify-content:center;"><svg width="22" height="22" fill="none" stroke="#3A8DDE" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg></div>
                    <span style="font-family:'DM Mono',monospace;font-size:.65rem;letter-spacing:.1em;color:#6B8299;text-transform:uppercase;border:1px solid rgba(26,108,196,.2);padding:2px 8px;">AI Powered</span>
                </div>
                <h3 style="color:#fff;font-family:'Barlow Condensed',sans-serif;font-size:1.2rem;text-transform:uppercase;letter-spacing:.05em;margin-bottom:.5rem;transition:color .2s;">AI Drive-Thru Solutions</h3>
                <p style="color:#B8C8DC;font-size:.875rem;line-height:1.6;">AI-based performance management tools for drive-thru optimization and analytics.</p>
            </a>

            <a href="#" class="service-card" style="display:block;padding:1.75rem;text-decoration:none;cursor:pointer;" onmouseover="this.querySelector('h3').style.color='#F0A500'" onmouseout="this.querySelector('h3').style.color='#fff'">
                <div style="display:flex;align-items:start;justify-content:space-between;margin-bottom:1rem;">
                    <div style="width:48px;height:48px;background:rgba(26,108,196,.15);border:1px solid rgba(26,108,196,.3);display:flex;align-items:center;justify-content:center;"><svg width="22" height="22" fill="none" stroke="#3A8DDE" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.069A1 1 0 0121 8.82V15.18a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg></div>
                    <span style="font-family:'DM Mono',monospace;font-size:.65rem;letter-spacing:.1em;color:#6B8299;text-transform:uppercase;border:1px solid rgba(26,108,196,.2);padding:2px 8px;">Multi-Site Capable</span>
                </div>
                <h3 style="color:#fff;font-family:'Barlow Condensed',sans-serif;font-size:1.2rem;text-transform:uppercase;letter-spacing:.05em;margin-bottom:.5rem;transition:color .2s;">Security &amp; Loss Prevention</h3>
                <p style="color:#B8C8DC;font-size:.875rem;line-height:1.6;">Video systems, NVR, remote monitoring, and compliance support for restaurant environments.</p>
            </a>

            <a href="#" class="service-card" style="display:block;padding:1.75rem;text-decoration:none;cursor:pointer;" onmouseover="this.querySelector('h3').style.color='#F0A500'" onmouseout="this.querySelector('h3').style.color='#fff'">
                <div style="display:flex;align-items:start;justify-content:space-between;margin-bottom:1rem;">
                    <div style="width:48px;height:48px;background:rgba(26,108,196,.15);border:1px solid rgba(26,108,196,.3);display:flex;align-items:center;justify-content:center;"><svg width="22" height="22" fill="none" stroke="#3A8DDE" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"/></svg></div>
                    <span style="font-family:'DM Mono',monospace;font-size:.65rem;letter-spacing:.1em;color:#6B8299;text-transform:uppercase;border:1px solid rgba(26,108,196,.2);padding:2px 8px;">New Build &amp; Reno</span>
                </div>
                <h3 style="color:#fff;font-family:'Barlow Condensed',sans-serif;font-size:1.2rem;text-transform:uppercase;letter-spacing:.05em;margin-bottom:.5rem;transition:color .2s;">Cabling &amp; Infrastructure</h3>
                <p style="color:#B8C8DC;font-size:.875rem;line-height:1.6;">Structured cabling for renovations, new builds, device relocation, and tech readiness.</p>
            </a>

            <a href="#" class="service-card" style="display:block;padding:1.75rem;text-decoration:none;cursor:pointer;grid-column:span 2;" onmouseover="this.querySelector('h3').style.color='#F0A500'" onmouseout="this.querySelector('h3').style.color='#fff'">
                <div style="display:flex;align-items:start;justify-content:space-between;margin-bottom:1rem;">
                    <div style="width:48px;height:48px;background:rgba(26,108,196,.15);border:1px solid rgba(26,108,196,.3);display:flex;align-items:center;justify-content:center;"><svg width="22" height="22" fill="none" stroke="#3A8DDE" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg></div>
                    <span style="font-family:'DM Mono',monospace;font-size:.65rem;letter-spacing:.1em;color:#F0A500;text-transform:uppercase;border:1px solid rgba(240,165,0,.3);padding:2px 8px;background:rgba(240,165,0,.06);">First Consult Free</span>
                </div>
                <h3 style="color:#fff;font-family:'Barlow Condensed',sans-serif;font-size:1.2rem;text-transform:uppercase;letter-spacing:.05em;margin-bottom:.5rem;transition:color .2s;">Operational Consulting &amp; Audits</h3>
                <p style="color:#B8C8DC;font-size:.875rem;line-height:1.6;">Process, system, and performance reviews to identify inefficiencies and profit drains — for chains and independent operators. First consultation is absolutely free.</p>
            </a>

        </div>
    </div>
</section>

<!-- CTA SECTION -->
<section style="background:linear-gradient(135deg,#0D1F3C 0%,#0F4C8A 50%,#0D1F3C 100%);border-top:1px solid rgba(26,108,196,.3);border-bottom:1px solid rgba(26,108,196,.3);padding:5rem 0;position:relative;overflow:hidden;" id="contact">
    <div style="max-width:48rem;margin:0 auto;padding:0 1.5rem;text-align:center;position:relative;">
        <span class="section-label animate-on-scroll">Zero Risk, Zero Cost</span>
        <h2 class="heading-lg animate-on-scroll" style="font-size:clamp(2rem,5vw,3.5rem);color:#fff;margin-top:.75rem;margin-bottom:1.5rem;">
            FIRST CONSULTATION —<br><span style="color:#F0A500;">ON-SITE OR VIRTUAL —</span><br>ABSOLUTELY FREE
        </h2>
        <p style="color:#B8C8DC;font-size:1.125rem;line-height:1.7;margin-bottom:2.5rem;" class="animate-on-scroll">
            If you are facing rising costs, declining bottom lines, or operational challenges, we are ready to help. Your first consultation is free, with no obligation.
        </p>
        <div style="display:flex;flex-wrap:wrap;gap:1rem;justify-content:center;" class="animate-on-scroll">
            <a href="#" class="btn-primary" style="font-size:1rem;">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Book Consultation
            </a>
            <a href="#" class="btn-outline" style="font-size:1rem;">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                Talk to an Expert
            </a>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer style="background:#060E1A;border-top:1px solid rgba(26,108,196,.2);">
    <div style="max-width:1280px;margin:0 auto;padding:4rem 1.5rem;">
        <div style="display:grid;grid-template-columns:2fr 1fr 1fr;gap:2.5rem;margin-bottom:3rem;">
            <div>
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:1rem;">
                    <div style="width:36px;height:36px;background:#F0A500;clip-path:polygon(0 0,calc(100% - 8px) 0,100% 8px,100% 100%,0 100%);display:flex;align-items:center;justify-content:center;"><span style="font-family:'Barlow Condensed',sans-serif;font-weight:900;font-size:1rem;color:#0A1628;">SF</span></div>
                    <div><div style="font-family:'Barlow Condensed',sans-serif;font-weight:800;font-size:1rem;color:#fff;text-transform:uppercase;">SimSun Futronics Inc.</div><div style="font-family:'DM Mono',monospace;font-size:.58rem;letter-spacing:.1em;color:#F0A500;text-transform:uppercase;">QSR Technology &amp; Consulting</div></div>
                </div>
                <p style="color:#B8C8DC;font-size:.875rem;line-height:1.7;max-width:22rem;margin-bottom:1rem;">Helping QSR and TSR operators modernize store technology, improve speed-of-service, and reduce operational leakage.</p>
                <p style="color:rgba(184,200,220,.5);font-size:.75rem;font-family:'DM Mono',monospace;">70+ years combined QSR experience</p>
            </div>
            <div>
                <p class="section-label" style="margin-bottom:1rem;">Services</p>
                <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:.5rem;">
                    <li><a href="#" style="color:#B8C8DC;font-size:.875rem;text-decoration:none;">POS Systems</a></li>
                    <li><a href="#" style="color:#B8C8DC;font-size:.875rem;text-decoration:none;">Drive-Thru Headsets</a></li>
                    <li><a href="#" style="color:#B8C8DC;font-size:.875rem;text-decoration:none;">Digital Menu Boards</a></li>
                    <li><a href="#" style="color:#B8C8DC;font-size:.875rem;text-decoration:none;">Drive-Thru Solutions</a></li>
                    <li><a href="#" style="color:#B8C8DC;font-size:.875rem;text-decoration:none;">Security & Loss Prevention</a></li>
                    <li><a href="#" style="color:#B8C8DC;font-size:.875rem;text-decoration:none;">Cabling & Infrastructure</a></li>
                    <li><a href="#" style="color:#B8C8DC;font-size:.875rem;text-decoration:none;">Consulting & Audits</a></li>
                </ul>
            </div>
            <div>
                <p class="section-label" style="margin-bottom:1rem;">Company</p>
                <ul style="list-style:none;padding:0;margin:0 0 1.5rem 0;display:flex;flex-direction:column;gap:.5rem;">
                    <li><a href="#about" style="color:#B8C8DC;font-size:.875rem;text-decoration:none;">About Us</a></li>
                    <li><a href="#contact" style="color:#B8C8DC;font-size:.875rem;text-decoration:none;">Contact</a></li>
                    <li><a href="#contact" style="color:#B8C8DC;font-size:.875rem;text-decoration:none;">Free Consultation</a></li>
                </ul>
                <a href="#contact" class="btn-primary" style="font-size:.875rem;">Get Free Consult</a>
            </div>
        </div>
        <div style="border-top:1px solid rgba(26,108,196,.15);padding-top:1.5rem;display:flex;justify-content:space-between;align-items:center;">
            <p style="color:rgba(184,200,220,.4);font-size:.75rem;font-family:'DM Mono',monospace;">© 2025 SimSun Futronics Inc. All rights reserved.</p>
            <p style="color:rgba(184,200,220,.4);font-size:.75rem;">Canada — Serving QSR & TSR operators nationwide</p>
        </div>
    </div>
</footer>

<script>
const navbar=document.getElementById('navbar');
window.addEventListener('scroll',()=>{
    if(window.scrollY>60)navbar.style.boxShadow='0 4px 30px rgba(0,0,0,.5)';
    else navbar.style.boxShadow='none';
});
const observer=new IntersectionObserver((entries)=>{
    entries.forEach(entry=>{
        if(entry.isIntersecting){
            setTimeout(()=>entry.target.classList.add('visible'),entry.target.dataset.delay||0);
        }
    });
},{threshold:0.1});
document.querySelectorAll('.animate-on-scroll').forEach(el=>observer.observe(el));
</script>
</body>
</html>