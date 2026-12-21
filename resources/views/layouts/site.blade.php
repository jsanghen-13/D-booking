<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/jpeg" href="{{ asset('images/d-millennials-logo.jpeg') }}">
    <title>@yield('title', 'D_Booking — live music for your night')</title>
    <style>
        :root{color-scheme:dark;--bg:#111016;--panel:#1c1923;--line:#34303b;--muted:#aaa4b3;--ink:#f7f3fb;--pink:#ff5c92;--violet:#a98bff;--lime:#d9f279}
        *{box-sizing:border-box}html{scroll-behavior:smooth}body{margin:0;background:var(--bg);color:var(--ink);font:16px/1.6 Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif}a{color:inherit;text-decoration:none}button,input,select,textarea{font:inherit}button,.button{border:0;border-radius:999px;background:var(--lime);color:#1a1b12;padding:12px 20px;font-weight:800;cursor:pointer;display:inline-flex;justify-content:center;align-items:center;gap:8px;transition:transform .2s,filter .2s}button:hover,.button:hover{transform:translateY(-2px);filter:brightness(1.05)}.button.secondary{background:transparent;color:var(--ink);border:1px solid var(--line)}.wrap{width:min(1120px,calc(100% - 40px));margin:auto}.topbar{height:76px;border-bottom:1px solid #ffffff12;display:flex;align-items:center}.nav{display:flex;align-items:center;justify-content:space-between;width:100%;gap:20px}.brand{font-weight:950;letter-spacing:-1px;font-size:22px}.brand span{color:var(--pink)}.navlinks{display:flex;align-items:center;gap:24px;color:#c6c0cd;font-size:14px}.hero{position:relative;overflow:hidden;padding:88px 0 82px;border-bottom:1px solid #ffffff12}.hero:after{content:"";position:absolute;width:520px;height:520px;right:-80px;top:-190px;border-radius:50%;background:radial-gradient(circle,#a98bff26,transparent 68%);pointer-events:none}.eyebrow{color:var(--lime);font-size:12px;font-weight:850;letter-spacing:2px;text-transform:uppercase}.hero h1{font-size:clamp(48px,8vw,92px);line-height:.98;letter-spacing:-5px;max-width:760px;margin:18px 0}.hero h1 em{font-style:normal;color:var(--pink)}.hero p{max-width:540px;color:#c6c0cd;font-size:18px}.hero-actions{display:flex;gap:12px;margin-top:28px}.hero-note{position:absolute;right:4%;bottom:62px;border:1px solid #ffffff24;border-radius:18px;padding:15px 18px;background:#211e29b8;transform:rotate(4deg);color:#ddd6e7;font-size:13px}.section{padding:68px 0}.section-head{display:flex;align-items:end;justify-content:space-between;gap:20px;margin-bottom:26px}.section-head h2{font-size:32px;letter-spacing:-1.2px;margin:5px 0 0}.muted{color:var(--muted)}.band-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}.band-card{background:var(--panel);border:1px solid var(--line);border-radius:22px;padding:24px;display:flex;flex-direction:column;min-height:255px;position:relative;overflow:hidden}.band-card:after{content:"♫";position:absolute;right:22px;top:2px;color:#ffffff0b;font-size:100px;font-weight:900}.genre{color:var(--pink);font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:1.2px}.band-card h3{font-size:26px;margin:7px 0 8px;letter-spacing:-.6px}.band-card p{max-width:440px;color:#c4becb;margin:0 0 20px}.band-meta{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-top:auto;padding-top:15px;border-top:1px solid #ffffff12;color:var(--muted);font-size:14px}.price{color:var(--ink);font-weight:800}.booking-section{background:#19161f;border-top:1px solid #ffffff10;border-bottom:1px solid #ffffff10}.booking-layout{display:grid;grid-template-columns:.8fr 1.2fr;gap:56px;align-items:start}.booking-copy h2{font-size:42px;line-height:1.05;letter-spacing:-2px;margin:12px 0}.booking-copy p{color:var(--muted)}.form-card{padding:26px;background:var(--bg);border:1px solid var(--line);border-radius:22px}.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:15px}.field{display:flex;flex-direction:column;gap:6px}.field.full{grid-column:1/-1}.field label{font-size:13px;color:#d6d0dc;font-weight:700}.field input,.field select,.field textarea{width:100%;border:1px solid #3a3542;background:#1a1720;color:var(--ink);padding:12px 13px;border-radius:11px;outline:none}.field input:focus,.field select:focus,.field textarea:focus{border-color:var(--violet);box-shadow:0 0 0 3px #a98bff20}.field textarea{min-height:95px;resize:vertical}.errors{color:#ff9ab8;margin:0 0 14px;padding-left:20px}.flash{background:#26301b;border:1px solid #53642a;color:#e6f6ae;padding:12px 15px;border-radius:12px;margin-bottom:15px}.footer{padding:24px 0;color:var(--muted);font-size:13px}.footer-inner{display:flex;justify-content:space-between;gap:16px}.manage-list{display:grid;gap:12px}.booking-row{display:grid;grid-template-columns:1fr auto;gap:16px;background:var(--panel);border:1px solid var(--line);border-radius:16px;padding:18px}.booking-row h3{margin:0 0 4px}.booking-row p{margin:3px 0;color:var(--muted);font-size:14px}.status-form{display:flex;gap:8px;align-items:center}.status-form select{color:var(--ink);background:#17141c;border:1px solid var(--line);border-radius:9px;padding:9px}.status-form button{padding:9px 13px;font-size:13px}.empty{padding:32px;background:var(--panel);border-radius:18px;color:var(--muted)}.thanks{max-width:720px;margin:76px auto;padding:42px;background:var(--panel);border:1px solid var(--line);border-radius:24px}.thanks h1{font-size:46px;letter-spacing:-2px;line-height:1.05;margin:10px 0}.local-tag{font-size:11px;color:var(--muted);border:1px solid var(--line);border-radius:99px;padding:4px 9px}
        @media(max-width:760px){.hero{padding:66px 0}.hero h1{letter-spacing:-3px}.hero-note{display:none}.band-grid,.booking-layout{grid-template-columns:1fr}.booking-layout{gap:24px}.section{padding:50px 0}.section-head{align-items:start;flex-direction:column}.navlinks{gap:13px}.navlinks a:first-child{display:none}.booking-row{grid-template-columns:1fr}.status-form{flex-wrap:wrap}.footer-inner{flex-direction:column}.thanks{margin:42px auto;padding:26px}}@media(max-width:480px){.wrap{width:min(100% - 28px,1120px)}.band-meta{align-items:start;flex-direction:column}.form-grid{grid-template-columns:1fr}.field.full{grid-column:auto}.hero-actions{flex-wrap:wrap}}
</style>
    <style>
        .brand{display:inline-flex;align-items:center;gap:10px;font-size:17px;letter-spacing:.2px}.brand-mark{display:inline-grid;place-items:center;width:42px;height:42px;border:2px solid #d6d7da;border-radius:50%;background:radial-gradient(circle at 35% 25%,#777,#202126 66%);color:#f2f2f2;font-weight:950;letter-spacing:-2px;box-shadow:0 0 0 3px #ffffff12,inset 0 0 8px #ffffff40}.brand-logo{width:46px;height:46px;object-fit:contain;border-radius:50%}.brand-mark.large{width:76px;height:76px;font-size:24px;margin-bottom:18px}.band-grid{grid-template-columns:1fr}.band-card{max-width:820px}.rate-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-top:24px}.rate-card{background:var(--panel);border:1px solid var(--line);border-radius:18px;padding:20px}.rate-card h3{margin:0 0 7px;font-size:16px}.rate-price{color:var(--lime);font-size:23px;font-weight:850;line-height:1.2}.rate-card p{color:var(--muted);font-size:13px;margin:9px 0 0}.offer-note{margin-top:18px;padding:15px 18px;border-left:3px solid var(--pink);background:#ffffff08;border-radius:0 12px 12px 0;color:#ddd6e7}.band-logo{width:90px;height:90px;display:grid;place-items:center;margin-bottom:20px}.band-logo img{max-width:100%;max-height:100%;object-fit:contain;border-radius:50%}.photo-hero{background:linear-gradient(90deg,#111016ed 0%,#111016c9 55%,#11101670 100%),url('{{ asset('images/band-stage-full.jfif') }}') center 42%/cover}.photo-hero:after{background:radial-gradient(circle,#a98bff1c,transparent 68%)}.photo-hero .wrap{position:relative;z-index:1}.gallery-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));grid-auto-rows:190px;gap:12px}.gallery-grid figure{margin:0;overflow:hidden;border-radius:16px;border:1px solid var(--line);background:var(--panel)}.gallery-grid figure:first-child{grid-column:span 2;grid-row:span 2}.gallery-grid img{width:100%;height:100%;display:block;object-fit:cover;transition:transform .35s}.gallery-grid figure:hover img{transform:scale(1.04)}.gallery-caption{color:var(--muted);font-size:13px;margin-top:15px}
        @media(max-width:760px){.rate-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.gallery-grid{grid-template-columns:repeat(2,minmax(0,1fr));grid-auto-rows:150px}}@media(max-width:480px){.rate-grid{grid-template-columns:1fr}.gallery-grid{grid-auto-rows:125px;gap:8px}}
    </style>
    <style>
        .photo-hero{isolation:isolate}.photo-hero::before{content:"";position:absolute;inset:0;z-index:1;background:linear-gradient(90deg,#111016ed 0%,#111016c9 55%,#11101670 100%);pointer-events:none}.hero-photo{position:absolute;inset:0;z-index:0;background-position:center 42%;background-size:cover;opacity:0;transition:opacity .9s ease}.hero-photo.is-visible{opacity:1}.photo-hero:after{z-index:1}.photo-hero .wrap{position:relative;z-index:2}.rate-card{display:flex;flex-direction:column}.rate-card p{flex:1}.rate-select{width:100%;margin-top:16px;padding:10px 14px;background:transparent;color:var(--ink);border:1px solid var(--line);font-size:13px}.rate-card.is-selected{border-color:var(--lime);box-shadow:0 0 0 1px var(--lime)}.rate-card.is-selected .rate-select{background:var(--lime);color:#1a1b12}.selected-rate-panel{padding:14px 16px;margin-bottom:16px;border:1px solid var(--line);border-radius:12px;background:var(--panel)}.selected-rate-panel p{margin:4px 0 0;color:var(--lime)}.field-label{font-size:13px;color:#d6d0dc;font-weight:700}.booking-actions{display:flex;align-items:flex-start;flex-direction:column;gap:9px}.booking-actions form{margin:0}.booking-actions button{padding:9px 13px;font-size:13px}.receipt-details{display:grid;grid-template-columns:1fr 1fr;gap:0 24px;margin:28px 0}.receipt-details div{padding:12px 0;border-bottom:1px solid var(--line)}.receipt-details dt{color:var(--muted);font-size:13px}.receipt-details dd{margin:3px 0 0;white-space:pre-line}.receipt-card{max-width:760px}
    </style>
    <style>
        @media print{ :root{color-scheme:light}body{background:#fff!important;color:#17141c!important;font-size:12pt}.topbar,.footer,.receipt-actions{display:none!important}.thanks{max-width:none;margin:0;padding:0;background:#fff;border:0}.thanks h1{font-size:30pt}.muted,.receipt-details dt{color:#555!important}.receipt-details div{border-color:#ccc}.receipt-details dd{color:#17141c}}
    </style>
    <style>
        body{background:radial-gradient(ellipse at 84% 4%,#a98bff0b,transparent 34%),radial-gradient(ellipse at 4% 35%,#ff5c9208,transparent 28%),var(--bg)}
        .topbar{position:sticky;top:0;z-index:30;height:78px;background:#111016e8;backdrop-filter:blur(18px);border-bottom-color:#ffffff18}
        .nav{width:min(1260px,calc(100% - 56px))}.brand{font-size:18px}.brand-logo{width:44px;height:44px}.navlinks{gap:clamp(12px,2vw,26px)}.navlinks a{transition:color .2s}.navlinks a:hover{color:var(--lime)}.navlinks form{margin:0}.navlinks button.nav-logout{padding:7px 12px;font-size:12px}
        .hero.photo-hero{min-height:min(850px,calc(100svh - 78px));display:flex;align-items:center;padding:clamp(80px,10vw,140px) 0 clamp(78px,9vw,120px);border-bottom-color:#ffffff20}.photo-hero .wrap{width:min(1260px,calc(100% - 56px));z-index:2}.photo-hero::before{background:linear-gradient(90deg,#111016f2 0%,#111016d9 42%,#11101675 78%,#1110164d 100%)}.hero-photo{background-position:center 42%;filter:saturate(.86)}.hero h1{max-width:1050px;margin:24px 0;font-size:clamp(58px,9.2vw,132px);line-height:.88;letter-spacing:-.075em}.hero h1 em{display:inline-block;margin-top:10px;font-size:.66em;line-height:1.04;letter-spacing:-.055em}.hero p{max-width:610px;font-size:clamp(16px,1.5vw,20px);line-height:1.7;color:#e0dce4}.hero-actions{gap:14px;margin-top:32px}.hero-actions .button{min-height:52px;padding:14px 22px}.hero-note{right:6%;bottom:54px;border-color:#ffffff38;background:#17141ccf;backdrop-filter:blur(12px);transform:rotate(3deg)}.hero-signature{display:flex;flex-wrap:wrap;gap:clamp(18px,3vw,38px);margin-top:34px;color:#c6c0cd;font-size:11px;font-weight:750;letter-spacing:1.4px;text-transform:uppercase}.hero-signature span{display:flex;align-items:center;gap:8px}.hero-signature strong{color:var(--lime);font-size:20px;letter-spacing:-1px}
        .section{padding:clamp(72px,9vw,118px) 0}.section-head{align-items:end;padding-bottom:22px;margin-bottom:30px;border-bottom:1px solid #ffffff18}.section-head h2{max-width:760px;font-size:clamp(32px,5vw,58px);line-height:1.03;letter-spacing:-.055em}.section-head>.muted,.section-head>span{max-width:300px;padding-bottom:5px;text-align:right;font-size:14px}.gallery-grid{grid-template-columns:repeat(12,minmax(0,1fr));grid-auto-rows:clamp(130px,14vw,210px);gap:14px}.gallery-grid figure{border-radius:4px;border-color:#ffffff20}.gallery-grid figure:first-child{grid-column:span 6;grid-row:span 2}.gallery-grid figure:nth-child(2),.gallery-grid figure:nth-child(3){grid-column:span 3}.gallery-grid figure:nth-child(n+4){grid-column:span 3}.gallery-grid img{filter:saturate(.88);transition:transform .55s cubic-bezier(.2,.7,.2,1),filter .35s}.gallery-grid figure:hover img{transform:scale(1.035);filter:saturate(1.05)}.gallery-caption{margin-top:20px;font-size:14px}
        .band-card{position:relative;max-width:none;min-height:300px;display:grid;grid-template-columns:150px minmax(0,1fr);column-gap:26px;align-content:center;padding:clamp(24px,4vw,48px);border-radius:4px;background:linear-gradient(118deg,#1c1923 0%,#211d29 100%)}.band-logo{grid-row:1 / span 4;width:126px;height:126px;align-self:center;margin:0}.band-card .genre,.band-card h3,.band-card>p,.band-card .band-meta{grid-column:2}.band-card h3{font-size:clamp(28px,4vw,42px);letter-spacing:-.05em}.band-card p{max-width:650px;line-height:1.75}.band-meta{justify-content:flex-start;flex-wrap:wrap;gap:12px 20px;margin-top:14px}.band-meta .button{margin-left:auto}
        .rate-grid{grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;margin-top:34px;counter-reset:rate-card}.rate-card{position:relative;min-height:250px;padding:24px 21px 22px;border-radius:4px;counter-increment:rate-card;transition:transform .25s,border-color .25s,background .25s}.rate-card::before{content:"0" counter(rate-card);display:block;margin-bottom:38px;color:var(--pink);font-size:11px;font-weight:850;letter-spacing:2px}.rate-card:hover{transform:translateY(-5px);border-color:#ffffff44;background:#211d29}.rate-card h3{font-size:16px}.rate-price{font-size:clamp(19px,2.2vw,27px);letter-spacing:-.045em}.rate-card p{line-height:1.65}.rate-card.is-selected{border-color:var(--lime);background:#211f21;box-shadow:inset 0 3px 0 var(--lime)}.rate-select{min-height:44px;border-radius:3px;font-weight:750;letter-spacing:.01em}.offer-note{border-radius:0 3px 3px 0;margin-top:14px;padding:18px 20px;background:#ffffff06;line-height:1.7}
        .booking-section{position:relative;background:linear-gradient(135deg,#19161f 0%,#15131a 100%)}.booking-layout{grid-template-columns:.85fr 1.15fr;gap:clamp(32px,7vw,96px);align-items:start}.booking-copy{position:sticky;top:122px}.booking-copy h2{max-width:460px;font-size:clamp(38px,5.5vw,66px);line-height:.98;letter-spacing:-.065em}.booking-copy p{max-width:470px;line-height:1.8}.form-card{padding:clamp(22px,3vw,38px);border-radius:4px;box-shadow:0 28px 80px #00000020}.selected-rate-panel{border-radius:3px;padding:17px 18px}.field input,.field select,.field textarea{min-height:48px;border-radius:3px}.field textarea{min-height:110px}.field button{min-height:52px;border-radius:3px}.field input:focus,.field select:focus,.field textarea:focus{outline:2px solid #a98bff;outline-offset:2px}.button:focus-visible,button:focus-visible,a:focus-visible{outline:2px solid var(--lime);outline-offset:4px}
        .booking-row{border-radius:4px;padding:22px;background:linear-gradient(130deg,#1c1923,#1e1b26)}.booking-row h3{font-size:20px;letter-spacing:-.03em}.booking-row p{line-height:1.65}.booking-actions button{border-radius:3px}.thanks{border-radius:4px}.footer{border-top:1px solid #ffffff12;padding:30px 0}
        @media(max-width:900px){.rate-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.hero-note{right:4%;bottom:28px}.booking-layout{grid-template-columns:1fr}.booking-copy{position:static}.booking-copy h2{max-width:650px}}
        @media(max-width:760px){.topbar{height:auto;min-height:72px}.nav{width:calc(100% - 32px);padding:10px 0;gap:8px}.navlinks{width:100%;gap:17px;overflow-x:auto;white-space:nowrap;padding:4px 0 8px}.navlinks a:first-child{display:block}.navlinks .local-tag{display:none}.hero.photo-hero{min-height:720px;min-height:calc(88svh - 72px);padding:82px 0 115px}.photo-hero .wrap{width:calc(100% - 36px)}.photo-hero::before{background:linear-gradient(90deg,#111016f2 0%,#111016d9 65%,#111016a6 100%)}.hero h1{font-size:clamp(54px,12vw,86px);letter-spacing:-.07em}.hero h1 em{font-size:.7em}.hero-signature{gap:12px 22px;margin-top:27px}.hero-note{display:none}.section{padding:66px 0}.section-head{align-items:flex-start;flex-direction:column;gap:12px}.section-head>.muted,.section-head>span{text-align:left}.gallery-grid{grid-template-columns:repeat(6,minmax(0,1fr));grid-auto-rows:clamp(120px,24vw,170px);gap:9px}.gallery-grid figure:first-child{grid-column:span 6;grid-row:span 2}.gallery-grid figure:nth-child(2),.gallery-grid figure:nth-child(3),.gallery-grid figure:nth-child(n+4){grid-column:span 3}.band-card{grid-template-columns:86px minmax(0,1fr);gap:10px 18px;padding:24px}.band-logo{width:78px;height:78px}.band-logo img{max-width:78px}.band-meta .button{margin-left:0}.booking-layout{gap:28px}}
        @media(max-width:480px){.navlinks{font-size:12px}.hero.photo-hero{min-height:690px;min-height:calc(90svh - 72px)}.hero h1{font-size:clamp(46px,12vw,60px);line-height:.94}.hero h1 em{font-size:.68em}.hero p{font-size:16px}.hero-actions{align-items:stretch;flex-direction:column;max-width:340px}.hero-actions .button{width:100%}.hero-signature{font-size:9px;letter-spacing:1px}.hero-signature strong{font-size:17px}.rate-grid{grid-template-columns:1fr}.rate-card{min-height:210px}.rate-card::before{margin-bottom:24px}.band-card{grid-template-columns:1fr;gap:8px}.band-card .band-logo,.band-card .genre,.band-card h3,.band-card>p,.band-card .band-meta{grid-column:1}.band-logo{grid-row:auto;margin-bottom:12px}.band-meta{align-items:flex-start;flex-direction:column}.gallery-grid{grid-auto-rows:115px}.thanks{margin:30px auto;padding:24px}.thanks h1{font-size:38px}.receipt-details{grid-template-columns:1fr}}
        @media(prefers-reduced-motion:reduce){*,*::before,*::after{scroll-behavior:auto!important;transition-duration:.01ms!important;animation-duration:.01ms!important;animation-iteration-count:1!important}}
    </style>
    <style>
        .booking-status-card{max-width:820px;padding:clamp(26px,5vw,54px)}.booking-status-card h1{font-size:clamp(42px,7vw,68px);letter-spacing:-.065em}.booking-progress{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;list-style:none;margin:32px 0 0;padding:0}.booking-progress li{display:flex;align-items:flex-start;gap:14px;min-height:100px;padding:18px;border:1px solid var(--line);background:#ffffff04}.booking-progress li>span{display:grid;place-items:center;flex:0 0 34px;height:34px;border:1px solid var(--line);color:var(--muted);font-size:11px;font-weight:850}.booking-progress li div{display:grid;gap:5px}.booking-progress li strong{font-size:14px}.booking-progress li small{color:var(--muted);font-size:12px;line-height:1.5}.booking-progress li.is-done{border-color:#d9f27966}.booking-progress li.is-done>span{border-color:var(--lime);color:var(--bg);background:var(--lime)}.booking-progress li.is-current{border-color:#a98bff75}.booking-progress li.is-current>span{border-color:var(--violet);color:var(--violet)}.booking-progress li.is-declined{border-color:#ff5c9275}.booking-progress li.is-declined>span{border-color:var(--pink);color:var(--pink)}.booking-summary{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0;margin-top:22px;border:1px solid var(--line);background:#ffffff04}.booking-summary>div{display:grid;gap:7px;padding:18px;border-bottom:1px solid var(--line)}.booking-summary>div:nth-child(odd){border-right:1px solid var(--line)}.booking-summary>div:nth-last-child(-n+2){border-bottom:0}.booking-summary span{color:var(--muted);font-size:11px;font-weight:750;letter-spacing:.08em;text-transform:uppercase}.booking-summary strong{font-size:15px;overflow-wrap:anywhere}.status-actions{flex-wrap:wrap}.status-actions .button{border-radius:3px}@media(max-width:600px){.booking-progress{grid-template-columns:1fr}.booking-progress li{min-height:0}.booking-summary{grid-template-columns:1fr}.booking-summary>div,.booking-summary>div:nth-child(odd){border-right:0;border-bottom:1px solid var(--line)}.booking-summary>div:last-child{border-bottom:0}.status-actions{align-items:stretch;flex-direction:column}.status-actions .button{width:100%}}
    </style>
    <style>
        .status-lookup-form{margin-top:26px}.status-lookup-form button{width:100%}
    </style>
    <style>
        .photo-carousel{width:100%;max-width:1040px;margin:10px auto 0}.carousel-stage{position:relative;height:clamp(300px,38vw,480px);perspective:1400px;overflow:hidden;isolation:isolate}.carousel-slide{position:absolute;top:50%;left:50%;width:min(66%,700px);height:88%;margin:0;overflow:hidden;border:1px solid #ffffff38;border-radius:14px;background:var(--panel);box-shadow:0 22px 65px #00000055;transition:transform .55s cubic-bezier(.2,.7,.2,1),opacity .4s ease;opacity:0}.carousel-slide img{display:block;width:100%;height:100%;object-fit:cover}.carousel-slide::after{content:"";position:absolute;inset:0;background:#1110165c;transition:opacity .4s}.carousel-slide.is-active{z-index:4;opacity:1;transform:translate(-50%,-50%) scale(1)}.carousel-slide.is-active::after{opacity:0}.carousel-slide.is-prev{z-index:2;opacity:.88;transform:translate(-118%,-50%) scale(.78) rotateY(12deg);cursor:pointer}.carousel-slide.is-next{z-index:2;opacity:.88;transform:translate(18%,-50%) scale(.78) rotateY(-12deg);cursor:pointer}.carousel-slide.is-away{z-index:0;opacity:0;pointer-events:none;transform:translate(-50%,-50%) scale(.65)}.carousel-controls{position:relative;z-index:5;display:flex;align-items:center;justify-content:center;gap:22px;margin-top:16px}.carousel-arrow{display:grid;place-items:center;width:42px;height:42px;padding:0;border:1px solid #ffffff2c;border-radius:50%;background:var(--panel);color:var(--ink);font-size:18px;transition:background .2s,color .2s,transform .2s}.carousel-arrow:hover{background:var(--lime);color:#1a1b12}.carousel-dots{display:flex;align-items:center;justify-content:center;gap:8px}.carousel-dot{width:7px;height:7px;min-width:7px;padding:0;border-radius:99px;background:#aaa4b380;transition:width .25s,background .25s}.carousel-dot.is-active{width:24px;background:var(--lime)}.carousel-dot:hover{filter:brightness(1.2)}.carousel-stage:focus-visible{outline:2px solid var(--lime);outline-offset:5px}.gallery-caption{text-align:center}
        @media(max-width:760px){.carousel-stage{height:clamp(270px,55vw,380px)}.carousel-slide{width:74%;height:86%;border-radius:10px}.carousel-slide.is-prev{transform:translate(-116%,-50%) scale(.76) rotateY(8deg)}.carousel-slide.is-next{transform:translate(16%,-50%) scale(.76) rotateY(-8deg)}.carousel-controls{gap:16px}}
        @media(max-width:480px){.carousel-stage{height:250px}.carousel-slide{width:80%;height:84%}.carousel-slide.is-prev{transform:translate(-112%,-50%) scale(.72)}.carousel-slide.is-next{transform:translate(12%,-50%) scale(.72)}.carousel-controls{margin-top:12px}}
        @media(prefers-reduced-motion:reduce){.carousel-slide,.carousel-dot{transition:none}}
    </style>
    <style>
        html{scroll-padding-top:96px}section[id]{scroll-margin-top:96px}.button,button{transition:transform .28s cubic-bezier(.2,.7,.2,1),box-shadow .28s,background-color .25s,color .25s,border-color .25s}.button:hover,button:hover{box-shadow:0 10px 28px #00000030}.navlinks a{position:relative}.navlinks a::after{content:"";position:absolute;right:0;bottom:-5px;left:0;height:1px;background:var(--lime);transform:scaleX(0);transform-origin:left;transition:transform .25s}.navlinks a:hover::after{transform:scaleX(1)}
        .hero-photo{transform:scale(1.06);transition:opacity .9s ease,transform 5s cubic-bezier(.2,.7,.2,1)}.hero-photo.is-visible{transform:scale(1)}.carousel-slide{will-change:transform,opacity;transition:transform .72s cubic-bezier(.18,.72,.2,1),opacity .5s ease,box-shadow .4s}.carousel-slide.is-prev:hover,.carousel-slide.is-next:hover{box-shadow:0 26px 75px #00000075}.carousel-count{min-width:56px;color:var(--muted);font-size:10px;font-weight:800;letter-spacing:1.5px;text-align:center}.carousel-count::first-letter{color:var(--lime)}.rate-card{transition:transform .35s cubic-bezier(.2,.7,.2,1),border-color .3s,background .3s,box-shadow .3s}.rate-select{transition:transform .25s,background .25s,color .25s,border-color .25s}.form-card{transition:box-shadow .35s,border-color .3s}.form-card:focus-within{border-color:#a98bff8c;box-shadow:0 28px 80px #0000002b,0 0 0 1px #a98bff28}.booking-progress li{transition:transform .25s,border-color .3s,background .3s}.booking-progress li:hover{transform:translateY(-2px);background:#ffffff08}
        @media(prefers-reduced-motion:no-preference){.photo-hero .wrap>.eyebrow,.photo-hero h1,.photo-hero .wrap>p,.photo-hero .hero-signature,.photo-hero .hero-actions{animation:hero-enter .75s cubic-bezier(.2,.7,.2,1) both}.photo-hero h1{animation-delay:.08s}.photo-hero .wrap>p{animation-delay:.16s}.photo-hero .hero-signature{animation-delay:.22s}.photo-hero .hero-actions{animation-delay:.28s}.has-reveal .reveal-item{opacity:0;transform:translateY(22px);transition:opacity .65s ease,transform .65s cubic-bezier(.2,.7,.2,1)}.has-reveal .reveal-item.is-inview{opacity:1;transform:translateY(0)}#rates .rate-card:nth-child(2){transition-delay:.07s}#rates .rate-card:nth-child(3){transition-delay:.14s}#rates .rate-card:nth-child(4){transition-delay:.21s}}
        @keyframes hero-enter{from{opacity:0;transform:translateY(18px)}to{opacity:1;transform:translateY(0)}}
    </style>
    <style>
        .rate-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;margin-top:30px}.rate-card{min-height:240px;padding:24px}.rate-card::before{margin-bottom:28px;font-size:12px}.rate-card h3{font-size:clamp(18px,1.8vw,20px)}.rate-price{font-size:clamp(26px,2.7vw,34px);line-height:1.12}.rate-card p{font-size:14px;line-height:1.6}.rate-select{min-height:46px;margin-top:18px;font-size:13px}.rate-select:hover,.rate-select:focus-visible{transform:translateY(-3px);background:var(--lime);border-color:var(--lime);color:#1a1b12;box-shadow:0 10px 26px #d9f27930;filter:none}.rate-select:focus-visible{outline:2px solid var(--lime);outline-offset:3px}.rate-card.is-selected .rate-select:hover{background:#e7ff8d}.offer-note{font-size:14px}
        @media(max-width:480px){.rate-grid{grid-template-columns:1fr;gap:12px;margin-top:24px}.rate-card{min-height:210px;padding:22px}.rate-card::before{margin-bottom:22px}}
        .booking-review-dialog{width:min(760px,calc(100% - 30px));max-height:min(86vh,900px);padding:clamp(22px,4vw,38px);border:1px solid #a98bff75;border-radius:18px;background:var(--panel);color:var(--ink);box-shadow:0 32px 100px #00000080}.booking-review-dialog::backdrop{background:#08070bc9;backdrop-filter:blur(5px)}.booking-review-dialog h2{margin:8px 0;font-size:clamp(28px,4vw,40px);letter-spacing:-1.5px}.booking-review-details{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 18px;margin:22px 0}.booking-review-details div{min-width:0;padding:12px 0;border-top:1px solid var(--line)}.booking-review-details dt{color:var(--muted);font-size:11px;font-weight:800;letter-spacing:.08em;text-transform:uppercase}.booking-review-details dd{margin:4px 0 0;white-space:pre-wrap;overflow-wrap:anywhere}.booking-number-reminder{padding:13px 16px;border-left:3px solid var(--lime);background:#ffffff08;color:#e4e0e9;font-size:13px}.booking-review-actions{display:flex;justify-content:flex-end;flex-wrap:wrap;gap:10px;margin-top:22px}.booking-review-actions .button{border-radius:8px}@media(max-width:600px){.booking-review-details{grid-template-columns:1fr}.booking-review-actions{flex-direction:column-reverse}.booking-review-actions .button{width:100%}}
        .status-results{display:grid;gap:12px;margin-top:28px}.status-results h2{margin:0 0 4px;font-size:22px}.status-results .booking-row{align-items:center}.status-results .booking-row h3{font-size:17px}.status-results .booking-row p{margin:5px 0}.status-results .booking-status-label{font-size:12px}.status-results .status-pending{color:var(--lime)}.status-results .status-confirmed{color:var(--lime)}.status-results .status-declined{color:var(--pink)}
    </style>
</head>
<body>
    <header class="topbar"><div class="wrap nav">
        <a class="brand" href="{{ route('bands.index') }}">
            @if (file_exists(public_path('images/d-millennials-logo.jpeg')))<img class="brand-logo" src="{{ asset('images/d-millennials-logo.jpeg') }}" alt="">@else<span class="brand-mark">DM</span>@endif
            <span>D_Booking</span>
        </a>
        <nav class="navlinks"><a href="{{ route('bands.index') }}#gallery">Photos</a><a href="{{ route('bands.index') }}#rates">Rates</a><a href="{{ route('bands.index') }}#booking">Booking inquiry</a><a href="{{ route('bookings.status.lookup') }}">Booking status</a>
            @auth
                @role('admin')<a href="{{ route('bookings.manage') }}">Booking desk</a><form method="post" action="{{ route('logout') }}">@csrf<button class="nav-logout" type="submit">Log out</button></form>@endrole
            @else
                <a href="{{ route('login') }}">Admin login</a>
            @endauth
            <span class="local-tag">LOCAL APP</span>
        </nav>
    </div></header>
    @yield('content')
    <footer class="footer"><div class="wrap"><div class="footer-inner"><span>D_Booking &mdash; bookings for D-MILLENNIALS.</span><span>Runs on this computer · Booking requests stay local</span></div><p class="muted" style="max-width:760px;margin:18px 0 0">D-MLNLS: all the vowels stripped out, none of the volume. A local alternative rock band turning the clash of consonants into a full-throttle sound of rebellion. Born from “D-MILLENNIALS.” Built to make noise.</p></div></footer>
    <script>
        const rateOptions = [
            { value: 'full_band', label: 'Full band (₱15,000–₱35,000)' },
            { value: 'local_full_band', label: 'Local full band (₱15,000)' },
            { value: 'bar_set', label: 'Bar set (₱500 per member, ₱4,000 total)' },
            { value: 'acoustic_set', label: 'Acoustic set (₱5,000–₱7,000)' },
        ];

        document.querySelectorAll('.rate-card').forEach((card, index) => {
            const option = rateOptions[index];

            if (!option) {
                return;
            }

            const button = document.createElement('button');
            button.className = 'rate-select';
            button.type = 'button';
            button.textContent = 'Choose rate & book';
            button.setAttribute('aria-pressed', 'false');
            card.append(button);

            button.addEventListener('click', () => {
                document.querySelectorAll('.rate-card').forEach((rateCard) => {
                    rateCard.classList.remove('is-selected');
                    rateCard.querySelector('.rate-select')?.setAttribute('aria-pressed', 'false');
                });

                card.classList.add('is-selected');
                button.setAttribute('aria-pressed', 'true');
                document.getElementById('rate').value = option.value;
                document.getElementById('selected-rate-summary').textContent = option.label;
                document.getElementById('booking').scrollIntoView({ behavior: 'smooth' });
            });

            if (document.getElementById('rate')?.value === option.value) {
                card.classList.add('is-selected');
                button.setAttribute('aria-pressed', 'true');
                document.getElementById('selected-rate-summary').textContent = option.label;
            }
        });

        document.querySelectorAll('[data-booking-review]').forEach((dialog) => {
            const form = dialog.closest('form');
            const details = dialog.querySelector('[data-review-details]');
            const rateInput = form?.querySelector('[name="rate"]');
            const selectedRate = document.getElementById('selected-rate-summary');
            let confirmed = false;
            let submitter = null;

            if (!form || !details || !rateInput || !selectedRate) {
                return;
            }

            const reviewFields = [
                ['Selected rate', () => selectedRate.textContent.trim()],
                ['Name', () => form.elements.customer_name.value.trim()],
                ['Email', () => form.elements.email.value.trim()],
                ['Phone', () => form.elements.phone.value.trim()],
                ['Event type', () => form.elements.event_type.value.trim()],
                ['Event date', () => form.elements.event_date.value],
                ['Venue / city', () => form.elements.venue.value.trim()],
                ['Expected guests', () => form.elements.guest_count.value.trim()],
                ['Additional details', () => form.elements.message.value.trim()],
                ['Offer / budget', () => form.elements.offer.value.trim()],
            ];

            form.addEventListener('submit', (event) => {
                if (confirmed) {
                    return;
                }

                event.preventDefault();
                submitter = event.submitter;

                if (!rateInput.value) {
                    selectedRate.textContent = 'Please choose a rate above before continuing.';
                    document.getElementById('rates')?.scrollIntoView({ behavior: 'smooth' });
                    return;
                }

                details.replaceChildren();
                reviewFields.forEach(([label, getValue]) => {
                    const item = document.createElement('div');
                    const term = document.createElement('dt');
                    const description = document.createElement('dd');
                    term.textContent = label;
                    description.textContent = getValue() || 'Not provided';
                    item.append(term, description);
                    details.append(item);
                });

                dialog.showModal();
            });

            dialog.querySelector('[data-review-edit]')?.addEventListener('click', () => {
                dialog.close();
                form.elements.customer_name.focus();
            });

            dialog.querySelector('[data-review-confirm]')?.addEventListener('click', () => {
                confirmed = true;
                dialog.close();

                if (submitter) {
                    form.requestSubmit(submitter);
                    return;
                }

                form.requestSubmit();
            });
        });

        document.querySelectorAll('.photo-hero[data-hero-slides]').forEach((hero) => {
            const slides = hero.dataset.heroSlides.split('|');
            const layers = hero.querySelectorAll('.hero-photo');

            if (slides.length < 2 || layers.length < 2) {
                return;
            }

            let currentSlide = 0;
            let visibleLayer = 0;

            window.setInterval(() => {
                const nextSlide = (currentSlide + 1) % slides.length;
                const hiddenLayer = 1 - visibleLayer;
                const image = new Image();

                image.onload = () => {
                    layers[hiddenLayer].style.backgroundImage = `url("${slides[nextSlide]}")`;
                    layers[hiddenLayer].classList.add('is-visible');
                    layers[visibleLayer].classList.remove('is-visible');
                    currentSlide = nextSlide;
                    visibleLayer = hiddenLayer;
                };

                image.src = slides[nextSlide];
            }, 5000);
        });

        document.querySelectorAll('[data-photo-carousel]').forEach((carousel) => {
            const slides = Array.from(carousel.querySelectorAll('[data-carousel-slide]'));
            const dots = Array.from(carousel.querySelectorAll('[data-carousel-go]'));
            const stage = carousel.querySelector('.carousel-stage');
            let activeIndex = 0;

            const showSlide = (index) => {
                activeIndex = (index + slides.length) % slides.length;

                slides.forEach((slide, slideIndex) => {
                    const position = (slideIndex - activeIndex + slides.length) % slides.length;

                    slide.classList.toggle('is-active', position === 0);
                    slide.classList.toggle('is-next', position === 1);
                    slide.classList.toggle('is-prev', position === slides.length - 1);
                    slide.classList.toggle('is-away', position !== 0 && position !== 1 && position !== slides.length - 1);
                    slide.setAttribute('aria-hidden', position === 0 ? 'false' : 'true');
                });

                dots.forEach((dot, dotIndex) => {
                    dot.classList.toggle('is-active', dotIndex === activeIndex);
                    dot.setAttribute('aria-current', dotIndex === activeIndex ? 'true' : 'false');
                });

                const count = carousel.querySelector('[data-carousel-count]');

                if (count) {
                    count.textContent = `${String(activeIndex + 1).padStart(2, '0')} / ${String(slides.length).padStart(2, '0')}`;
                }
            };

            carousel.querySelector('[data-carousel-prev]')?.addEventListener('click', () => showSlide(activeIndex - 1));
            carousel.querySelector('[data-carousel-next]')?.addEventListener('click', () => showSlide(activeIndex + 1));

            dots.forEach((dot) => {
                dot.addEventListener('click', () => showSlide(Number(dot.dataset.carouselGo)));
            });

            slides.forEach((slide) => {
                slide.addEventListener('click', () => showSlide(Number(slide.dataset.index)));
            });

            stage?.addEventListener('keydown', (event) => {
                if (event.key === 'ArrowLeft') {
                    showSlide(activeIndex - 1);
                }

                if (event.key === 'ArrowRight') {
                    showSlide(activeIndex + 1);
                }
            });

            let autoAdvanceTimer = null;
            const startAutoAdvance = () => {
                if (autoAdvanceTimer !== null || window.matchMedia('(prefers-reduced-motion: reduce)').matches || document.hidden) {
                    return;
                }

                autoAdvanceTimer = window.setInterval(() => showSlide(activeIndex + 1), 2000);
            };
            const stopAutoAdvance = () => {
                window.clearInterval(autoAdvanceTimer);
                autoAdvanceTimer = null;
            };

            carousel.addEventListener('mouseenter', stopAutoAdvance);
            carousel.addEventListener('mouseleave', startAutoAdvance);
            carousel.addEventListener('focusin', stopAutoAdvance);
            carousel.addEventListener('focusout', (event) => {
                if (!carousel.contains(event.relatedTarget)) {
                    startAutoAdvance();
                }
            });
            document.addEventListener('visibilitychange', () => {
                if (document.hidden) {
                    stopAutoAdvance();
                } else {
                    startAutoAdvance();
                }
            });
            startAutoAdvance();
        });

        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            const revealItems = Array.from(document.querySelectorAll('.section-head, .rate-card, .offer-note, .gallery-caption, .form-card, .booking-status-card'));

            if ('IntersectionObserver' in window) {
                document.documentElement.classList.add('has-reveal');

                const revealObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-inview');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12, rootMargin: '0px 0px -35px 0px' });

                revealItems.forEach((item) => {
                    item.classList.add('reveal-item');
                    revealObserver.observe(item);
                });
            } else {
                revealItems.forEach((item) => item.classList.add('is-inview'));
            }
        }
    </script>
</body>
</html>
