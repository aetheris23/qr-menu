<?php use Core\Auth; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#150f3d">
<meta name="description" content="MenuQR — menu digital + QR code + kasir untuk warung, kafe, dan restoran Indonesia. Pelanggan scan, pesan, bayar; Anda kelola semuanya dari satu dashboard.">
<title>MenuQR — Menu Digital, QR & Kasir untuk UMKM Indonesia</title>
<link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🍜</text></svg>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
/* ================= MenuQR landing — “pasar malam digital” ================= */
:root{
  --night-1:#150f3d; --night-2:#221465; --night-3:#3b1d9e;
  --indigo:#4f46e5; --violet:#7c3aed; --magenta:#d946ef;
  --amber:#ffb020; --amber-2:#f59e0b; --ember:#ff6a00; --chili:#ef2d2d;
  --pandan:#2fd06f; --lime:#a3e635; --sky:#38bdf8;
  --cream:#fff6ea; --cream-2:#ffedd5; --paper:#fffdf8;
  --ink:#1b1035; --ink-2:#4c3f77; --muted:#7a6f9b;
  --line:rgba(27,16,53,.12); --line-d:rgba(244,239,255,.14);
  --success:#16a34a; --warning:#f59e0b; --danger:#dc2626; --info:#0284c7;
  --nav-h:72px;
  --disp:"Bricolage Grotesque","Plus Jakarta Sans",system-ui,sans-serif;
  --body:"Plus Jakarta Sans","Segoe UI",system-ui,sans-serif;
  --sh-1:0 2px 10px rgba(27,16,53,.07);
  --sh-2:0 24px 60px rgba(27,16,53,.16);
  --sh-glow:0 14px 40px rgba(255,176,32,.35);
}
*{box-sizing:border-box}
html{scroll-behavior:smooth;scroll-padding-top:calc(var(--nav-h) + 14px);-webkit-text-size-adjust:100%}
body{margin:0;font-family:var(--body);color:var(--ink);background:var(--paper);overflow-x:hidden}
img{max-width:100%}
a{text-decoration:none;color:inherit}
button{font:inherit}
::selection{background:rgba(255,176,32,.4)}
:focus-visible{outline:3px solid rgba(255,176,32,.65);outline-offset:2px;border-radius:.5rem}
*{scrollbar-width:thin;scrollbar-color:var(--amber) rgba(27,16,53,.08)}
::-webkit-scrollbar{width:10px;height:8px}
::-webkit-scrollbar-track{background:rgba(27,16,53,.06)}
::-webkit-scrollbar-thumb{background:linear-gradient(180deg,var(--amber),var(--ember));border-radius:50rem;border:2px solid transparent;background-clip:padding-box}
::-webkit-scrollbar-thumb:hover{background:linear-gradient(180deg,var(--chili),var(--magenta));background-clip:padding-box}
.mq-wrap{max-width:1180px;margin-inline:auto;padding-inline:clamp(1rem,4vw,2rem)}
.mq-disp{font-family:var(--disp)}
.mq-grain{position:fixed;inset:0;z-index:90;pointer-events:none;opacity:.055;mix-blend-mode:overlay;
  background-image:url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='160' height='160'><filter id='n'><feTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='2'/></filter><rect width='160' height='160' filter='url(%23n)' opacity='0.6'/></svg>")}
section{scroll-margin-top:calc(var(--nav-h) + 14px)}

/* ---------- Nav ---------- */
.mq-nav{position:fixed;inset:0 0 auto 0;z-index:100;height:var(--nav-h);transition:background .3s,box-shadow .3s,border-color .3s;border-bottom:1px solid transparent}
.mq-nav.scrolled{background:rgba(21,15,61,.86);backdrop-filter:blur(14px);border-color:var(--line-d);box-shadow:0 10px 30px rgba(13,10,36,.35)}
.mq-nav-in{height:var(--nav-h);display:flex;align-items:center;gap:1rem}
.mq-brand{display:flex;align-items:center;gap:.55rem;font-family:var(--disp);font-weight:800;font-size:1.3rem;color:#fff;letter-spacing:.2px}
.mq-brand .bowl{width:38px;height:38px;display:grid;place-items:center;font-size:1.25rem;background:linear-gradient(135deg,var(--amber),var(--ember));border-radius:.8rem;box-shadow:var(--sh-glow)}
.mq-brand em{font-style:normal;color:var(--amber)}
.mq-links{display:flex;gap:.25rem;margin-inline:auto}
.mq-links a{position:relative;color:#cfc6f2;font-weight:600;font-size:.92rem;padding:.5rem .85rem;border-radius:.7rem;transition:.2s}
.mq-links a:hover{color:#fff;background:rgba(255,255,255,.08)}
.mq-links a.active{color:var(--amber)}
.mq-links a.active::after{content:"";position:absolute;left:.85rem;right:.85rem;bottom:.2rem;height:3px;border-radius:3px;background:linear-gradient(90deg,var(--amber),var(--chili))}
.mq-nav-cta{display:flex;align-items:center;gap:.5rem}
.mq-sound{width:38px;height:38px;border-radius:.7rem;border:1px solid var(--line-d);background:rgba(255,255,255,.07);color:#e9e2ff;display:grid;place-items:center;cursor:pointer;transition:.2s}
.mq-sound:hover{background:rgba(255,255,255,.16)}
.mq-sound.muted{color:#ff9d9d;border-color:rgba(239,45,45,.5);background:rgba(239,45,45,.14)}
.mq-burger{display:none;width:42px;height:42px;border-radius:.8rem;border:1px solid var(--line-d);background:rgba(255,255,255,.08);color:#fff;cursor:pointer;position:relative}
.mq-burger span{position:absolute;left:11px;right:11px;height:2px;border-radius:2px;background:#fff;transition:.25s;top:14px}
.mq-burger span:nth-child(2){top:20px}.mq-burger span:nth-child(3){top:26px}
.mq-burger[aria-expanded="true"] span:nth-child(1){top:20px;transform:rotate(45deg)}
.mq-burger[aria-expanded="true"] span:nth-child(2){opacity:0}
.mq-burger[aria-expanded="true"] span:nth-child(3){top:20px;transform:rotate(-45deg)}
.mq-progress{position:absolute;left:0;bottom:-2px;height:2px;width:0;background:linear-gradient(90deg,var(--amber),var(--chili),var(--magenta));box-shadow:0 0 12px rgba(255,176,32,.7)}
.mq-mobile{position:fixed;top:var(--nav-h);left:0;right:0;z-index:99;background:rgba(21,15,61,.97);backdrop-filter:blur(16px);border-bottom:1px solid var(--line-d);padding:1rem clamp(1rem,4vw,2rem) 1.4rem;display:none;flex-direction:column;gap:.25rem}
.mq-mobile.open{display:flex;animation:mnav .25s ease}
@keyframes mnav{from{opacity:0;transform:translateY(-8px)}to{opacity:1;transform:none}}
.mq-mobile a{color:#e9e2ff;font-weight:600;padding:.8rem .6rem;border-radius:.7rem;border-bottom:1px dashed var(--line-d)}
.mq-mobile a:hover{background:rgba(255,255,255,.07);color:var(--amber)}
.mq-mobile .row-cta{display:flex;gap:.6rem;margin-top:.9rem}
.mq-mobile .row-cta .btn{flex:1}

/* ---------- Buttons ---------- */
.btn{border-radius:.9rem;font-weight:700;transition:transform .2s,box-shadow .2s,background .2s,color .2s;border:0}
.btn:active{transform:scale(.97)}
.btn-amber{background:linear-gradient(135deg,var(--amber),var(--ember));color:#2a1200;box-shadow:var(--sh-glow)}
.btn-amber:hover{color:#2a1200;transform:translateY(-2px);box-shadow:0 18px 46px rgba(255,122,0,.45);filter:brightness(1.05)}
.btn-ghost{border:1.5px solid rgba(255,255,255,.4);color:#fff;background:transparent}
.btn-ghost:hover{background:rgba(255,255,255,.12);color:#fff;transform:translateY(-2px)}
.btn-ink{background:var(--night-1);color:#fff}
.btn-ink:hover{background:var(--night-3);color:#fff;transform:translateY(-2px);box-shadow:0 14px 30px rgba(59,29,158,.35)}
.btn-line{border:1.5px solid var(--line);color:var(--ink);background:#fff}
.btn-line:hover{border-color:var(--indigo);color:var(--indigo);transform:translateY(-2px)}
.btn-lg{padding:.9rem 1.7rem;font-size:1.02rem}
.btn-sm{padding:.5rem 1rem;font-size:.85rem}

/* ---------- Hero ---------- */
.mq-hero{position:relative;overflow:hidden;color:#fff;background:linear-gradient(160deg,var(--night-1) 0%,var(--night-2) 45%,var(--night-3) 78%,#5b21b6 100%);padding:calc(var(--nav-h) + clamp(2.5rem,7vh,5rem)) 0 clamp(3rem,8vh,5.5rem)}
.mq-aurora{position:absolute;inset:-20%;pointer-events:none;filter:blur(60px);opacity:.75}
.mq-aurora i{position:absolute;border-radius:50%;mix-blend-mode:screen;animation:drift 16s ease-in-out infinite alternate}
.mq-aurora i:nth-child(1){width:44vw;height:44vw;left:-8%;top:-6%;background:radial-gradient(circle,rgba(217,70,239,.55),transparent 65%)}
.mq-aurora i:nth-child(2){width:38vw;height:38vw;right:-6%;top:12%;background:radial-gradient(circle,rgba(255,106,0,.5),transparent 65%);animation-delay:-6s}
.mq-aurora i:nth-child(3){width:34vw;height:34vw;left:28%;bottom:-14%;background:radial-gradient(circle,rgba(56,189,248,.42),transparent 65%);animation-delay:-11s}
@keyframes drift{from{transform:translate3d(0,0,0) scale(1)}to{transform:translate3d(6%,8%,0) scale(1.15)}}
.mq-lanterns{position:absolute;inset:0;pointer-events:none;overflow:hidden}
.mq-lanterns i{position:absolute;bottom:-24px;width:7px;height:10px;border-radius:50%;background:var(--amber);box-shadow:0 0 14px 4px rgba(255,176,32,.55);opacity:0;animation:rise linear infinite}
@keyframes rise{0%{transform:translateY(0);opacity:0}12%{opacity:.85}85%{opacity:.5}100%{transform:translateY(-105vh);opacity:0}}
.mq-hero-grid{position:relative;display:grid;grid-template-columns:1.05fr .95fr;gap:clamp(2rem,5vw,4rem);align-items:center}
.mq-eyebrow{display:inline-flex;align-items:center;gap:.5rem;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.22);padding:.42rem 1rem;border-radius:50rem;font-size:.8rem;font-weight:600;color:#ffe9c2}
.mq-hero h1{font-family:var(--disp);font-weight:800;font-size:clamp(2.15rem,5.1vw,3.9rem);line-height:1.06;margin:1.1rem 0 1rem;letter-spacing:-.5px}
.mq-hero h1 .grad{background:linear-gradient(92deg,var(--amber) 5%,var(--chili) 48%,var(--magenta) 95%);-webkit-background-clip:text;background-clip:text;color:transparent}
.mq-hero .lead{color:#d9d2f5;font-size:clamp(1rem,1.6vw,1.18rem);max-width:34rem;line-height:1.65}
.mq-hero-cta{display:flex;gap:.8rem;flex-wrap:wrap;margin-top:1.6rem}
.mq-trust{display:flex;gap:1.1rem;flex-wrap:wrap;margin-top:1.2rem;color:#bdb3e6;font-size:.83rem;font-weight:600}
.mq-trust i{color:var(--pandan)}
.mq-stats{display:flex;gap:clamp(1.2rem,3vw,2.6rem);margin-top:2.2rem;flex-wrap:wrap}
.mq-stat b{display:block;font-family:var(--disp);font-weight:800;font-size:clamp(1.5rem,2.6vw,2.1rem);color:var(--amber)}
.mq-stat span{color:#bdb3e6;font-size:.8rem;font-weight:600}
.mq-hero-art{position:relative;display:flex;justify-content:center;padding:1rem 0}
.mq-phone{position:relative;width:min(310px,86vw);background:#0d0a24;border:1px solid rgba(255,255,255,.14);border-radius:40px;padding:10px;box-shadow:0 50px 100px rgba(0,0,0,.55),0 0 0 6px rgba(255,255,255,.04);will-change:transform}
.mq-screen{border-radius:30px;overflow:hidden;background:var(--cream);color:var(--ink);display:flex;flex-direction:column;height:520px}
.mq-screen-head{background:linear-gradient(135deg,var(--amber-2),var(--ember));color:#fff;padding:.9rem 1rem .8rem;text-align:center}
.mq-screen-head b{font-family:var(--disp);font-size:1.02rem;display:block}
.mq-screen-head small{display:inline-flex;align-items:center;gap:.4rem;opacity:.95;font-size:.72rem;font-weight:600}
.mq-live-dot{width:7px;height:7px;border-radius:50%;background:var(--lime);box-shadow:0 0 0 0 rgba(163,230,53,.7);animation:pulse 1.8s infinite}
@keyframes pulse{0%{box-shadow:0 0 0 0 rgba(163,230,53,.7)}70%{box-shadow:0 0 0 8px rgba(163,230,53,0)}100%{box-shadow:0 0 0 0 rgba(163,230,53,0)}}
.mq-chips{display:flex;gap:.4rem;padding:.6rem .7rem .3rem;overflow-x:auto}
.mq-chip{border:1.5px solid #fed7aa;background:#fff;color:#9a3412;border-radius:50rem;padding:.28rem .8rem;font-size:.74rem;font-weight:700;white-space:nowrap;cursor:pointer;transition:.15s}
.mq-chip.active{background:linear-gradient(135deg,var(--ember),var(--chili));border-color:var(--ember);color:#fff;box-shadow:0 4px 12px rgba(255,106,0,.35)}
.mq-menu-list{flex:1;overflow-y:auto;padding:.4rem .7rem;display:flex;flex-direction:column;gap:.45rem}
.mq-menu-item{display:grid;grid-template-columns:44px 1fr auto;gap:.6rem;align-items:center;background:#fff;border:1px solid var(--line);border-radius:.9rem;padding:.5rem .6rem;cursor:pointer;text-align:left;transition:.15s;width:100%}
.mq-menu-item:hover{border-color:var(--ember);transform:translateY(-2px);box-shadow:0 8px 18px rgba(27,16,53,.12)}
.mq-menu-item:active{transform:scale(.97)}
.mq-menu-item .th{width:44px;height:44px;border-radius:.7rem;display:grid;place-items:center;font-size:1.35rem;background:linear-gradient(135deg,#fde68a,#fdba74)}
.mq-menu-item .nm{font-size:.8rem;font-weight:700;line-height:1.2}
.mq-menu-item .pr{font-size:.74rem;color:#c2410c;font-weight:800}
.mq-menu-item .plus{width:26px;height:26px;border-radius:.6rem;background:var(--night-1);color:var(--amber);display:grid;place-items:center;font-weight:800}
.mq-cartbar{background:var(--night-1);color:#fff;padding:.65rem .8rem;display:flex;align-items:center;gap:.6rem}
.mq-cartbar .info{font-size:.74rem;font-weight:700;line-height:1.25;min-width:0}
.mq-cartbar .info b{color:var(--amber);display:block;font-size:.86rem}
.mq-cartbar .btn{margin-left:auto;padding:.45rem .95rem;font-size:.78rem;border-radius:.7rem}
.mq-cartbar.bump{animation:bump .35s ease}
@keyframes bump{0%{transform:scale(1)}40%{transform:scale(1.04)}100%{transform:scale(1)}}
.mq-done{flex:1;display:none;flex-direction:column;align-items:center;justify-content:center;text-align:center;padding:1.4rem;gap:.5rem;background:var(--cream)}
.mq-done.show{display:flex}
.mq-done .big{font-size:3rem;animation:pop .5s cubic-bezier(.2,.9,.3,1.4)}
@keyframes pop{from{transform:scale(.3);opacity:0}to{transform:scale(1);opacity:1}}
.mq-done h3{font-family:var(--disp);font-weight:800;font-size:1.15rem;margin:0}
.mq-done p{font-size:.8rem;color:var(--muted);margin:0}
.mq-done .ticket{width:100%;background:#fff;border:1px dashed var(--muted);border-radius:.8rem;padding:.7rem;font-size:.76rem;text-align:left}
.mq-done .ticket .tl{display:flex;justify-content:space-between;gap:.5rem;padding:.12rem 0}
.mq-done .ticket .tt{border-top:1px dashed var(--muted);margin-top:.35rem;padding-top:.35rem;font-weight:800}
.mq-float{position:absolute;background:#fff;color:var(--ink);border-radius:1rem;box-shadow:var(--sh-2);padding:.8rem;will-change:transform}
.mq-float-qr{top:-14px;right:max(-10px,calc(50% - 220px));transform:rotate(6deg);text-align:center;width:132px}
.mq-float-qr .qrbox{width:96px;height:96px;margin:0 auto .4rem;display:grid;place-items:center}
.mq-float-qr .qrbox img,.mq-float-qr .qrbox canvas{width:96px!important;height:96px!important;border-radius:.4rem}
.mq-float-qr small{font-size:.68rem;font-weight:800;color:var(--ink-2)}
.mq-float-hot{bottom:64px;left:max(-14px,calc(50% - 235px));transform:rotate(-5deg);display:flex;gap:.55rem;align-items:center;font-size:.78rem;font-weight:800}
.mq-float-hot .em{font-size:1.4rem}
.mq-float-hot small{display:block;color:var(--muted);font-weight:600;font-size:.68rem}
.mq-addtoast{position:absolute;top:34%;left:50%;transform:translate(-50%,0);background:var(--night-1);color:var(--amber);font-weight:800;font-size:.8rem;padding:.45rem .9rem;border-radius:50rem;box-shadow:var(--sh-2);opacity:0;pointer-events:none;white-space:nowrap}
.mq-addtoast.show{animation:addtoast 1s ease}
@keyframes addtoast{0%{opacity:0;transform:translate(-50%,10px)}18%{opacity:1;transform:translate(-50%,0)}75%{opacity:1}100%{opacity:0;transform:translate(-50%,-16px)}}
.mq-hint{position:absolute;bottom:-8px;left:50%;transform:translateX(-50%);color:#bdb3e6;font-size:.75rem;font-weight:600;white-space:nowrap}
.mq-hint i{color:var(--amber)}

/* ---------- Marquee ---------- */
.mq-marquee{background:var(--night-1);color:#cfc6f2;border-block:1px solid var(--line-d);padding:.9rem 0;overflow:hidden;position:relative}
.mq-marquee .lbl{text-align:center;font-size:.72rem;letter-spacing:.14em;text-transform:uppercase;font-weight:800;color:#8f83c4;margin-bottom:.55rem}
.mq-track{display:flex;gap:2.6rem;width:max-content;animation:mar 30s linear infinite;font-weight:700;font-size:.92rem}
.mq-marquee:hover .mq-track{animation-play-state:paused}
.mq-track span{display:inline-flex;align-items:center;gap:.55rem;white-space:nowrap}
.mq-track i{color:var(--amber)}
@keyframes mar{to{transform:translateX(-50%)}}

/* ---------- Sections base ---------- */
.mq-sec{padding:clamp(3.5rem,9vh,6rem) 0}
.mq-kicker{display:inline-flex;align-items:center;gap:.5rem;font-size:.75rem;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:var(--ember);background:var(--cream-2);border:1px solid #fed7aa;padding:.35rem .9rem;border-radius:50rem}
.mq-sec h2{font-family:var(--disp);font-weight:800;font-size:clamp(1.7rem,3.6vw,2.6rem);letter-spacing:-.4px;margin:.9rem 0 .6rem}
.mq-sec .sub{color:var(--muted);max-width:44rem;line-height:1.7}
.mq-reveal{opacity:0;transform:translateY(22px);transition:opacity .7s ease,transform .7s cubic-bezier(.2,.7,.3,1)}
.mq-reveal.in{opacity:1;transform:none}

/* ---------- Cara kerja (sticky) ---------- */
.mq-cara{background:linear-gradient(180deg,var(--cream) 0%,var(--paper) 100%)}
.mq-cara-grid{display:grid;grid-template-columns:.9fr 1.1fr;gap:clamp(2rem,5vw,4.5rem);align-items:start}
.mq-cara-left{position:sticky;top:calc(var(--nav-h) + 2rem)}
.mq-cara-left .note{margin-top:1.4rem;background:#fff;border:1px solid var(--line);border-left:4px solid var(--amber);border-radius:.9rem;padding:1rem 1.1rem;font-size:.88rem;color:var(--ink-2);box-shadow:var(--sh-1)}
.mq-steps{display:flex;flex-direction:column;gap:1.1rem;position:relative}
.mq-steps::before{content:"";position:absolute;left:27px;top:20px;bottom:20px;width:3px;border-radius:3px;background:linear-gradient(180deg,var(--amber),var(--chili),var(--magenta))}
.mq-step{position:relative;display:grid;grid-template-columns:56px 1fr;gap:1rem;background:#fff;border:1px solid var(--line);border-radius:1.2rem;padding:1.2rem;box-shadow:var(--sh-1);transition:.25s}
.mq-step:hover{transform:translateY(-4px);box-shadow:var(--sh-2)}
.mq-step .num{width:56px;height:56px;border-radius:1rem;display:grid;place-items:center;font-family:var(--disp);font-weight:800;font-size:1.3rem;color:#fff;background:linear-gradient(135deg,var(--g1),var(--g2));box-shadow:0 10px 22px rgba(27,16,53,.2);position:relative;z-index:1}
.mq-step h3{font-family:var(--disp);font-weight:800;font-size:1.12rem;margin:.1rem 0 .35rem}
.mq-step p{color:var(--muted);font-size:.9rem;margin:0 0 .8rem;line-height:1.6}
.mq-step .demo{background:var(--cream);border:1px dashed #fdba74;border-radius:.8rem;padding:.6rem .8rem;font-size:.78rem;font-weight:700;color:#9a3412;display:flex;align-items:center;gap:.5rem;flex-wrap:wrap}
.mq-step .demo code{background:#fff;border:1px solid var(--line);border-radius:.5rem;padding:.15rem .5rem;color:var(--indigo);font-weight:800}
.mq-step .demo .row{display:flex;justify-content:space-between;width:100%;gap:.5rem}
.mq-step .demo .ok{color:var(--success)}

/* ---------- Fitur bento ---------- */
.mq-bento{display:grid;grid-template-columns:repeat(6,1fr);gap:1rem;margin-top:2.2rem}
.mq-cell{background:#fff;border:1px solid var(--line);border-radius:1.2rem;padding:1.3rem;box-shadow:var(--sh-1);transition:.25s;position:relative;overflow:hidden;display:flex;flex-direction:column;gap:.8rem}
.mq-cell:hover{transform:translateY(-5px);box-shadow:var(--sh-2);border-color:rgba(79,70,229,.35)}
.mq-cell .ico{width:46px;height:46px;border-radius:.9rem;display:grid;place-items:center;font-size:1.25rem;color:#fff;background:linear-gradient(135deg,var(--g1),var(--g2));box-shadow:0 8px 18px rgba(27,16,53,.18)}
.mq-cell h3{font-family:var(--disp);font-weight:800;font-size:1.05rem;margin:0}
.mq-cell p{color:var(--muted);font-size:.86rem;margin:0;line-height:1.6}
.mq-cell.span3{grid-column:span 3}.mq-cell.span2{grid-column:span 2}.mq-cell.span6{grid-column:span 6}
.mq-switchrow{display:flex;align-items:center;gap:.7rem;background:var(--cream);border:1px solid var(--line);border-radius:.8rem;padding:.55rem .7rem;font-size:.82rem;font-weight:700}
.mq-switchrow .st{margin-left:auto;font-size:.68rem;font-weight:800;padding:.18rem .55rem;border-radius:50rem;background:#dcfce7;color:var(--success)}
.mq-switchrow.off{opacity:.6}
.mq-switchrow.off .st{background:#fee2e2;color:var(--danger)}
.mq-switch{position:relative;width:40px;height:22px;flex-shrink:0}
.mq-switch input{position:absolute;opacity:0;inset:0;cursor:pointer;z-index:1}
.mq-switch i{position:absolute;inset:0;border-radius:50rem;background:#cbd5e1;transition:.2s}
.mq-switch i::after{content:"";position:absolute;top:3px;left:3px;width:16px;height:16px;border-radius:50%;background:#fff;transition:.2s;box-shadow:0 2px 5px rgba(0,0,0,.25)}
.mq-switch input:checked + i{background:linear-gradient(135deg,var(--pandan),var(--lime))}
.mq-switch input:checked + i::after{left:21px}
.mq-qr-demo{display:flex;gap:1rem;align-items:center;flex-wrap:wrap}
.mq-qr-demo .qrbox{width:132px;height:132px;background:#fff;border:1px solid var(--line);border-radius:.9rem;display:grid;place-items:center;padding:8px;flex-shrink:0}
.mq-qr-demo .qrbox img,.mq-qr-demo .qrbox canvas{width:116px!important;height:116px!important}
.mq-qr-demo .ctl{flex:1;min-width:180px;display:flex;flex-direction:column;gap:.5rem}
.mq-qr-demo .slug{display:flex;align-items:center;border:1px solid var(--line);border-radius:.7rem;overflow:hidden;background:var(--cream)}
.mq-qr-demo .slug span{padding:.45rem .6rem;font-size:.75rem;font-weight:800;color:var(--muted);background:#fff;border-right:1px solid var(--line)}
.mq-qr-demo .slug input{border:0;background:transparent;padding:.45rem .6rem;font-size:.8rem;font-weight:700;color:var(--indigo);width:100%;outline:none}
.mq-qr-demo .acts{display:flex;gap:.5rem;flex-wrap:wrap}
.mq-receipt{background:var(--cream);border:1px dashed var(--muted);border-radius:.8rem;padding:.7rem .8rem;font-family:"Courier New",monospace;font-size:.74rem;min-height:132px}
.mq-receipt .rl{display:flex;justify-content:space-between;gap:.5rem;padding:.1rem 0;animation:rlin .3s ease}
@keyframes rlin{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:none}}
.mq-receipt .rt{border-top:1px dashed var(--muted);margin-top:.3rem;padding-top:.3rem;font-weight:800}
.mq-search-demo input{width:100%;border:1px solid var(--line);border-radius:.7rem;padding:.5rem .8rem;font-size:.82rem;font-weight:600;background:var(--cream);outline:none}
.mq-search-demo input:focus{border-color:var(--indigo);box-shadow:0 0 0 3px rgba(79,70,229,.15)}
.mq-pills{display:flex;flex-wrap:wrap;gap:.4rem;margin-top:.6rem}
.mq-pill{font-size:.72rem;font-weight:700;padding:.3rem .7rem;border-radius:50rem;background:var(--cream-2);color:#9a3412;border:1px solid #fed7aa;transition:.2s}
.mq-pill.hide{display:none}
.mq-chart-wrap{position:relative}
.mq-chart-wrap canvas{width:100%;height:190px;display:block}
.mq-photos{display:grid;grid-template-columns:repeat(3,1fr);gap:.8rem}
.mq-photo{border-radius:1rem;overflow:hidden;position:relative;height:150px;display:grid;place-items:center;font-size:3rem;background:linear-gradient(135deg,var(--p1),var(--p2));cursor:pointer}
.mq-photo span{transition:transform .4s cubic-bezier(.2,.7,.3,1);filter:drop-shadow(0 10px 18px rgba(0,0,0,.25))}
.mq-photo:hover span{transform:scale(1.25) rotate(-6deg)}
.mq-photo small{position:absolute;left:.6rem;bottom:.5rem;background:rgba(13,10,36,.75);color:#ffe9c2;font-size:.68rem;font-weight:800;padding:.2rem .6rem;border-radius:50rem}

/* ---------- POS band ---------- */
.mq-pos{background:linear-gradient(150deg,var(--night-1),var(--night-2) 55%,#4c1d95);color:#fff;position:relative;overflow:hidden}
.mq-pos .sub{color:#bdb3e6}
.mq-flow{display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-top:2.2rem;position:relative}
.mq-flow-card{background:rgba(255,255,255,.06);border:1px solid var(--line-d);border-radius:1.2rem;padding:1.3rem;transition:.3s;position:relative}
.mq-flow-card.active{background:rgba(255,176,32,.12);border-color:rgba(255,176,32,.55);box-shadow:0 0 0 4px rgba(255,176,32,.12),0 18px 40px rgba(0,0,0,.3);transform:translateY(-4px)}
.mq-flow-card .ico{width:48px;height:48px;border-radius:.9rem;display:grid;place-items:center;font-size:1.3rem;background:linear-gradient(135deg,var(--amber),var(--ember));color:#2a1200;margin-bottom:.8rem}
.mq-flow-card h3{font-family:var(--disp);font-weight:800;font-size:1.05rem}
.mq-flow-card p{color:#bdb3e6;font-size:.86rem;margin:0;line-height:1.6}
.mq-flow-card .tag{position:absolute;top:1rem;right:1rem;font-size:.66rem;font-weight:800;letter-spacing:.1em;color:var(--amber)}

/* ---------- Harga ---------- */
.mq-harga{background:linear-gradient(180deg,var(--paper),var(--cream))}
.mq-bill{display:inline-flex;align-items:center;gap:.7rem;background:#fff;border:1px solid var(--line);border-radius:50rem;padding:.4rem .5rem .4rem 1rem;font-size:.85rem;font-weight:700;box-shadow:var(--sh-1);margin-top:1.2rem}
.mq-bill .opt{padding:.4rem .95rem;border-radius:50rem;cursor:pointer;color:var(--muted);transition:.2s}
.mq-bill .opt.active{background:linear-gradient(135deg,var(--night-1),var(--night-3));color:var(--amber)}
.mq-bill .save{font-size:.68rem;font-weight:800;color:var(--success);background:#dcfce7;padding:.2rem .6rem;border-radius:50rem}
.mq-prices{display:grid;grid-template-columns:repeat(3,1fr);gap:1.2rem;margin-top:2.4rem;align-items:stretch}
.mq-price{background:#fff;border:1px solid var(--line);border-radius:1.4rem;padding:1.7rem 1.5rem;display:flex;flex-direction:column;gap:.4rem;box-shadow:var(--sh-1);transition:.25s;position:relative}
.mq-price:hover{transform:translateY(-6px);box-shadow:var(--sh-2)}
.mq-price.pop{border:2px solid var(--amber);box-shadow:0 24px 60px rgba(255,176,32,.22);transform:scale(1.03)}
.mq-price.pop:hover{transform:scale(1.03) translateY(-6px)}
.mq-price .ribbon{position:absolute;top:-14px;left:50%;transform:translateX(-50%);background:linear-gradient(135deg,var(--amber),var(--ember));color:#2a1200;font-size:.7rem;font-weight:800;letter-spacing:.08em;padding:.3rem 1rem;border-radius:50rem;box-shadow:var(--sh-glow);white-space:nowrap}
.mq-price h3{font-family:var(--disp);font-weight:800;font-size:1.15rem;margin:.2rem 0 0}
.mq-price .amt{font-family:var(--disp);font-weight:800;font-size:2.5rem;letter-spacing:-1px;line-height:1.1}
.mq-price .amt small{font-size:.9rem;font-weight:700;color:var(--muted);letter-spacing:0}
.mq-price .eq{font-size:.75rem;font-weight:700;color:var(--success);min-height:1.1em}
.mq-price ul{list-style:none;padding:0;margin:.8rem 0 1.2rem;display:flex;flex-direction:column;gap:.55rem;font-size:.87rem;color:var(--ink-2)}
.mq-price ul i{color:var(--pandan);margin-right:.45rem}
.mq-price .btn{margin-top:auto}
.mq-guarantee{text-align:center;margin-top:1.6rem;color:var(--muted);font-size:.85rem;font-weight:600}
.mq-guarantee i{color:var(--pandan)}

/* ---------- Testimoni ---------- */
.mq-testi-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1.2rem;margin-top:2.2rem}
.mq-testi{background:#fff;border:1px solid var(--line);border-radius:1.2rem;padding:1.4rem;box-shadow:var(--sh-1);transition:.25s;display:flex;flex-direction:column;gap:.9rem}
.mq-testi:hover{transform:translateY(-5px) rotate(-.4deg);box-shadow:var(--sh-2)}
.mq-testi .stars{color:var(--amber);letter-spacing:2px}
.mq-testi q{font-size:.92rem;line-height:1.7;color:var(--ink-2);quotes:"“" "”"}
.mq-testi .who{display:flex;align-items:center;gap:.7rem;margin-top:auto}
.mq-testi .av{width:44px;height:44px;border-radius:50%;display:grid;place-items:center;color:#fff;font-weight:800;background:linear-gradient(135deg,var(--g1),var(--g2))}
.mq-testi .who b{display:block;font-size:.9rem}
.mq-testi .who small{color:var(--muted);font-size:.76rem}

/* ---------- FAQ ---------- */
.mq-faq{max-width:820px;margin:2rem auto 0;display:flex;flex-direction:column;gap:.7rem}
.mq-qa{background:#fff;border:1px solid var(--line);border-radius:1rem;overflow:hidden;transition:.2s}
.mq-qa.open{border-color:rgba(255,176,32,.6);box-shadow:var(--sh-1)}
.mq-qa button{width:100%;display:flex;align-items:center;gap:.8rem;background:none;border:0;padding:1rem 1.2rem;font-weight:700;font-size:.95rem;text-align:left;cursor:pointer;color:var(--ink)}
.mq-qa button i{margin-left:auto;color:var(--ember);transition:transform .25s}
.mq-qa.open button i{transform:rotate(45deg)}
.mq-qa .ans{max-height:0;overflow:hidden;transition:max-height .3s ease}
.mq-qa .ans p{margin:0;padding:0 1.2rem 1.1rem;color:var(--muted);font-size:.9rem;line-height:1.7}

/* ---------- CTA & footer ---------- */
.mq-cta{position:relative;overflow:hidden;color:#fff;background:linear-gradient(140deg,var(--night-1),var(--night-3) 60%,var(--magenta) 130%);text-align:center}
.mq-cta h2{font-size:clamp(1.8rem,4vw,2.9rem)}
.mq-cta .sub{color:#d9d2f5;margin-inline:auto}
.mq-footer{background:#0d0a24;color:#bdb3e6;padding:3.2rem 0 1.4rem}
.mq-foot-grid{display:grid;grid-template-columns:1.4fr 1fr 1fr 1.2fr;gap:2rem}
.mq-footer h4{color:#fff;font-family:var(--disp);font-weight:800;font-size:.95rem;margin-bottom:.9rem}
.mq-footer a{display:block;padding:.28rem 0;font-size:.87rem;transition:.15s}
.mq-footer a:hover{color:var(--amber);transform:translateX(3px)}
.mq-footer .desc{font-size:.86rem;line-height:1.7;max-width:22rem}
.mq-social{display:flex;gap:.5rem;margin-top:1rem}
.mq-social a{width:38px;height:38px;border-radius:.7rem;border:1px solid var(--line-d);display:grid;place-items:center;color:#e9e2ff;padding:0}
.mq-social a:hover{background:var(--amber);color:#2a1200;border-color:var(--amber);transform:translateY(-3px)}
.mq-foot-bottom{border-top:1px solid var(--line-d);margin-top:2.4rem;padding-top:1.2rem;display:flex;justify-content:space-between;gap:1rem;flex-wrap:wrap;font-size:.8rem}
.mq-top{position:fixed;right:1.1rem;bottom:1.1rem;z-index:95;width:46px;height:46px;border-radius:50%;border:0;background:linear-gradient(135deg,var(--amber),var(--ember));color:#2a1200;font-size:1.1rem;box-shadow:var(--sh-glow);cursor:pointer;opacity:0;pointer-events:none;transform:translateY(12px);transition:.3s}
.mq-top.show{opacity:1;pointer-events:auto;transform:none}
.mq-toast{position:fixed;left:50%;bottom:1.4rem;transform:translate(-50%,16px);z-index:120;background:var(--night-1);color:#ffe9c2;border:1px solid rgba(255,176,32,.5);padding:.6rem 1.1rem;border-radius:50rem;font-size:.84rem;font-weight:700;box-shadow:var(--sh-2);opacity:0;pointer-events:none;transition:.3s;max-width:92vw;text-align:center}
.mq-toast.show{opacity:1;transform:translate(-50%,0)}

/* ---------- Entrance ---------- */
.mq-stage{opacity:0;transform:translateY(24px);animation:stage .8s cubic-bezier(.2,.7,.3,1) forwards}
@keyframes stage{to{opacity:1;transform:none}}

/* ================= Responsive ================= */
@media (max-width:991.98px){
  .mq-links,.mq-nav-cta .btn{display:none}
  .mq-burger{display:block}
  .mq-hero-grid{grid-template-columns:1fr;text-align:center}
  .mq-hero .lead{margin-inline:auto}
  .mq-hero-cta,.mq-trust,.mq-stats{justify-content:center}
  .mq-hero-art{margin-top:1.5rem}
  .mq-cara-grid{grid-template-columns:1fr}
  .mq-cara-left{position:static}
  .mq-cell.span3,.mq-cell.span2{grid-column:span 3}
  .mq-cell.span6{grid-column:span 6}
  .mq-flow{grid-template-columns:1fr}
  .mq-prices{grid-template-columns:1fr;max-width:460px;margin-inline:auto}
  .mq-price.pop{transform:none}
  .mq-price.pop:hover{transform:translateY(-6px)}
  .mq-testi-grid{grid-template-columns:1fr;max-width:560px;margin-inline:auto}
  .mq-foot-grid{grid-template-columns:1fr 1fr}
}
@media (max-width:640px){
  :root{--nav-h:64px}
  .mq-bento{grid-template-columns:1fr}
  .mq-cell.span3,.mq-cell.span2,.mq-cell.span6{grid-column:span 1}
  .mq-photos{grid-template-columns:1fr 1fr}
  .mq-photo:last-child{grid-column:span 2;height:120px}
  .mq-screen{height:480px}
  .mq-float-qr{right:-4px;top:-10px;width:112px;padding:.6rem}
  .mq-float-qr .qrbox,.mq-float-qr .qrbox img,.mq-float-qr .qrbox canvas{width:80px!important;height:80px!important}
  .mq-float-hot{left:-4px;bottom:44px;font-size:.7rem;padding:.6rem}
  .mq-hero-cta .btn{flex:1 1 100%}
  .mq-foot-grid{grid-template-columns:1fr}
  .mq-step{grid-template-columns:44px 1fr;padding:1rem}
  .mq-step .num{width:44px;height:44px;font-size:1.05rem}
  .mq-steps::before{left:21px}
}
@media (max-width:380px){
  .mq-stats{gap:1rem}
  .mq-float-hot{display:none}
  .mq-brand{font-size:1.1rem}
}
@media (prefers-reduced-motion:reduce){
  html{scroll-behavior:auto}
  *,*::before,*::after{animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important}
  .mq-reveal,.mq-stage{opacity:1;transform:none}
}
</style>
</head>
<body>
<div class="mq-grain" aria-hidden="true"></div>

<!-- ================= NAV ================= -->
<nav class="mq-nav" id="nav" aria-label="Navigasi utama">
  <div class="mq-wrap mq-nav-in">
    <a class="mq-brand" href="<?= url() ?>"><span class="bowl">🍜</span>Menu<em>QR</em></a>
    <div class="mq-links" id="navLinks">
      <a href="#cara">Cara Kerja</a>
      <a href="#fitur">Fitur</a>
      <a href="#kasir">Kasir</a>
      <a href="#harga">Harga</a>
      <a href="#faq">FAQ</a>
    </div>
    <div class="mq-nav-cta">
      <button class="mq-sound" id="soundBtn" aria-pressed="true" title="Suara efek"><i class="bi bi-volume-up-fill"></i></button>
      <?php if (Auth::check()): ?>
        <a href="<?= url('dashboard') ?>" class="btn btn-amber btn-sm">Buka Dashboard</a>
      <?php else: ?>
        <a href="<?= url('login') ?>" class="btn btn-ghost btn-sm">Masuk</a>
        <a href="<?= url('register') ?>" class="btn btn-amber btn-sm">Coba Gratis</a>
      <?php endif; ?>
      <button class="mq-burger" id="burger" aria-expanded="false" aria-controls="mobileMenu" aria-label="Buka menu"><span></span><span></span><span></span></button>
    </div>
    <div class="mq-progress" id="progress"></div>
  </div>
</nav>
<div class="mq-mobile" id="mobileMenu">
  <a href="#cara">Cara Kerja</a>
  <a href="#fitur">Fitur</a>
  <a href="#kasir">Kasir</a>
  <a href="#harga">Harga</a>
  <a href="#faq">FAQ</a>
  <div class="row-cta">
    <?php if (Auth::check()): ?>
      <a href="<?= url('dashboard') ?>" class="btn btn-amber">Buka Dashboard</a>
    <?php else: ?>
      <a href="<?= url('login') ?>" class="btn btn-ghost">Masuk</a>
      <a href="<?= url('register') ?>" class="btn btn-amber">Coba Gratis</a>
    <?php endif; ?>
  </div>
</div>

<!-- ================= HERO ================= -->
<header class="mq-hero" id="top">
  <div class="mq-aurora" aria-hidden="true"><i></i><i></i><i></i></div>
  <div class="mq-lanterns" id="lanterns" aria-hidden="true"></div>
  <div class="mq-wrap mq-hero-grid">
    <div>
      <span class="mq-eyebrow mq-stage" style="animation-delay:.05s">🚀 Solusi menu digital untuk UMKM Indonesia</span>
      <h1 class="mq-stage" style="animation-delay:.15s">Menu Digital + QR Code untuk <span class="grad">Warung, Kafe &amp; Restoran</span></h1>
      <p class="lead mq-stage" style="animation-delay:.28s">Pelanggan cukup <strong>scan QR</strong> di meja — tanpa cetak ulang setiap ganti menu. Lengkap dengan kasir, laporan, dan akun multi-kasir dalam satu dashboard.</p>
      <div class="mq-hero-cta mq-stage" style="animation-delay:.4s">
        <a href="<?= url('register') ?>" class="btn btn-amber btn-lg"><i class="bi bi-rocket-takeoff me-2"></i>Mulai Gratis 7 Hari</a>
        <a href="#cara" class="btn btn-ghost btn-lg">Lihat Cara Kerja</a>
      </div>
      <div class="mq-trust mq-stage" style="animation-delay:.5s">
        <span><i class="bi bi-check-circle-fill"></i> Tanpa kartu kredit</span>
        <span><i class="bi bi-check-circle-fill"></i> Mulai Rp15.000/bulan</span>
        <span><i class="bi bi-check-circle-fill"></i> Batal kapan saja</span>
      </div>
      <div class="mq-stats mq-stage" style="animation-delay:.62s">
        <div class="mq-stat"><b data-count="2400" data-suffix="+">0</b><span>UMKM aktif</span></div>
        <div class="mq-stat"><b data-count="1200000" data-format="jt">0</b><span>scan pelanggan</span></div>
        <div class="mq-stat"><b data-count="49" data-format="rating">0</b><span>rating pengguna</span></div>
      </div>
    </div>
    <div class="mq-hero-art mq-stage" style="animation-delay:.35s">
      <div class="mq-float mq-float-qr" data-parallax="0.06">
        <div class="qrbox" id="qrHero"></div>
        <small>SCAN • MEJA 07</small>
      </div>
      <div class="mq-phone" data-parallax="-0.04" id="phone">
        <div class="mq-screen">
          <div class="mq-screen-head">
            <b>Warung Bu Sari 🍛</b>
            <small><span class="mq-live-dot"></span> Meja 07 • menu live</small>
          </div>
          <div id="phoneShop" style="display:flex;flex-direction:column;flex:1;min-height:0">
            <div class="mq-chips" id="phoneChips">
              <button class="mq-chip active" data-k="all">Semua</button>
              <button class="mq-chip" data-k="makan">Makanan</button>
              <button class="mq-chip" data-k="minum">Minuman</button>
            </div>
            <div class="mq-menu-list" id="phoneList"></div>
            <div class="mq-cartbar" id="phoneCart">
              <i class="bi bi-cart3 fs-5" style="color:var(--amber)"></i>
              <div class="info"><span id="cartCount">0 item</span><b id="cartTotal">Rp0</b></div>
              <button class="btn btn-amber" id="phoneOrder" disabled>Pesan</button>
            </div>
          </div>
          <div class="mq-done" id="phoneDone">
            <span class="big">✅</span>
            <h3>Pesanan diteruskan ke kasir!</h3>
            <p>Begitu mudahnya pelanggan Anda memesan.</p>
            <div class="ticket" id="doneTicket"></div>
            <button class="btn btn-ink btn-sm mt-2" id="phoneReset"><i class="bi bi-arrow-repeat me-1"></i>Coba lagi</button>
          </div>
        </div>
        <div class="mq-addtoast" id="addToast">+1</div>
      </div>
      <div class="mq-float mq-float-hot" data-parallax="0.09">
        <span class="em">🔥</span>
        <span>Ayam Geprek<small>terlaris minggu ini</small></span>
      </div>
      <div class="mq-hint"><i class="bi bi-hand-index-thumb"></i> Coba sendiri — ketuk menu di layar</div>
    </div>
  </div>
</header>

<!-- ================= MARQUEE ================= -->
<div class="mq-marquee" aria-label="Dipercaya UMKM di berbagai kota">
  <div class="lbl">Dipercaya warung &amp; kafe di seluruh Indonesia</div>
  <div class="mq-track" id="marquee">
    <span><i class="bi bi-shop"></i>Warung Bu Sari — Yogyakarta</span>
    <span><i class="bi bi-cup-hot"></i>Kopi Senja — Bandung</span>
    <span><i class="bi bi-egg-fried"></i>Bakso Mas Joko — Solo</span>
    <span><i class="bi bi-shop-window"></i>Kafe Ruang Temu — Jakarta</span>
    <span><i class="bi bi-fire"></i>Sate Pak Min — Madura</span>
    <span><i class="bi bi-basket"></i>Dapur Bunda — Semarang</span>
    <span><i class="bi bi-cup-straw"></i>Es Teh Nusantara — Surabaya</span>
    <span><i class="bi bi-award"></i>Roti Bakar 88 — Malang</span>
  </div>
</div>

<!-- ================= CARA KERJA ================= -->
<section class="mq-sec mq-cara" id="cara">
  <div class="mq-wrap mq-cara-grid">
    <div class="mq-cara-left mq-reveal">
      <span class="mq-kicker"><i class="bi bi-signpost-split"></i> Cara Kerja</span>
      <h2>3 Langkah Mudah, Langsung Jualan</h2>
      <p class="sub">Jika bisa pakai WhatsApp, Anda bisa pakai MenuQR. Tidak perlu aplikasi tambahan, tidak perlu perangkat khusus — cukup HP yang Anda genggam sekarang.</p>
      <a href="<?= url('register') ?>" class="btn btn-ink mt-3"><i class="bi bi-arrow-right-circle me-2"></i>Buat Menu Saya Sekarang</a>
      <div class="note"><strong>💡 Tips:</strong> tempel QR di setiap meja dan kasir. Pelanggan scan sambil menunggu — pesanan masuk sebelum mereka memanggil pelayan.</div>
    </div>
    <div class="mq-steps">
      <div class="mq-step mq-reveal" style="--g1:var(--amber);--g2:var(--ember)">
        <div class="num">1</div>
        <div>
          <h3>Daftar &amp; dapat link unik</h3>
          <p>Nama usaha Anda langsung menjadi alamat menu digital yang siap dibagikan ke mana saja.</p>
          <div class="demo"><i class="bi bi-link-45deg"></i><code>menuqr.id/m/warung-bu-sari</code><span class="ok"><i class="bi bi-check-circle-fill"></i> aktif</span></div>
        </div>
      </div>
      <div class="mq-step mq-reveal" style="--g1:var(--chili);--g2:var(--magenta)">
        <div class="num">2</div>
        <div>
          <h3>Susun menu &amp; foto</h3>
          <p>Tambah foto, harga, dan kategori. Perubahan tersimpan seketika — pelanggan selalu melihat versi terbaru.</p>
          <div class="demo">
            <span class="row"><span>🍗 Ayam Geprek + Nasi</span><span>Rp18.000</span></span>
            <span class="row"><span>🧋 Es Teh Manis</span><span>Rp5.000</span></span>
            <span class="row ok"><span><i class="bi bi-lightning-charge-fill"></i> tersinkron real-time</span><span>0,4 dtk</span></span>
          </div>
        </div>
      </div>
      <div class="mq-step mq-reveal" style="--g1:var(--indigo);--g2:var(--sky)">
        <div class="num">3</div>
        <div>
          <h3>Cetak QR, tempel, selesai!</h3>
          <p>Unduh QR dalam berbagai ukuran, tempel di meja. Pelanggan scan, pilih, dan pesan — tanpa antre.</p>
          <div class="demo"><i class="bi bi-qr-code-scan"></i> QR siap cetak <span class="ok"><i class="bi bi-download"></i> PNG / SVG</span></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= FITUR ================= -->
<section class="mq-sec" id="fitur">
  <div class="mq-wrap">
    <div class="text-center mq-reveal">
      <span class="mq-kicker"><i class="bi bi-stars"></i> Fitur Lengkap</span>
      <h2>Semua yang Dibutuhkan untuk Mendigitalkan Menu</h2>
      <p class="sub mx-auto">Bukan sekadar daftar harga — setiap fitur di bawah ini bisa Anda coba langsung, sekarang juga.</p>
    </div>
    <div class="mq-bento">
      <div class="mq-cell span3 mq-reveal" style="--g1:var(--pandan);--g2:var(--lime)">
        <div class="ico"><i class="bi bi-toggle-on"></i></div>
        <h3>Ketersediaan real-time</h3>
        <p>Habis stok? Matikan satu ketukan. Menu langsung hilang dari layar pelanggan tanpa cetak ulang.</p>
        <div id="stockDemo"></div>
      </div>
      <div class="mq-cell span3 mq-reveal" style="--g1:var(--indigo);--g2:var(--sky)">
        <div class="ico"><i class="bi bi-qr-code"></i></div>
        <h3>QR Generator siap cetak</h3>
        <p>Ubah slug usaha Anda dan QR diperbarui seketika. Unduh PNG resolusi tinggi untuk dicetak.</p>
        <div class="mq-qr-demo">
          <div class="qrbox" id="qrFitur"></div>
          <div class="ctl">
            <div class="slug"><span>/m/</span><input id="slugInput" value="warung-bu-sari" maxlength="32" aria-label="Slug usaha"></div>
            <div class="acts">
              <button class="btn btn-ink btn-sm" id="qrDownload"><i class="bi bi-download me-1"></i>Unduh PNG</button>
              <button class="btn btn-line btn-sm" id="qrCopy"><i class="bi bi-clipboard me-1"></i>Salin link</button>
            </div>
          </div>
        </div>
      </div>
      <div class="mq-cell span2 mq-reveal" style="--g1:var(--amber);--g2:var(--ember)">
        <div class="ico"><i class="bi bi-receipt"></i></div>
        <h3>Kasir POS kilat</h3>
        <p>Transaksi masuk, struk tercetak. Simulasi berjalan di bawah.</p>
        <div class="mq-receipt" id="receiptDemo"></div>
      </div>
      <div class="mq-cell span2 mq-reveal" style="--g1:var(--chili);--g2:var(--magenta)">
        <div class="ico"><i class="bi bi-search"></i></div>
        <h3>Kategori &amp; cari</h3>
        <p>Pelanggan menemukan menu favorit dalam hitungan detik.</p>
        <div class="mq-search-demo">
          <input id="fiturSearch" placeholder="Coba ketik: teh…" aria-label="Cari menu demo">
          <div class="mq-pills" id="fiturPills"></div>
        </div>
      </div>
      <div class="mq-cell span2 mq-reveal" style="--g1:var(--violet);--g2:var(--magenta)">
        <div class="ico"><i class="bi bi-graph-up-arrow"></i></div>
        <h3>Laporan penjualan</h3>
        <p>Omzet harian terlihat jelas — warna berbeda per hari, angka langsung di batang.</p>
        <div class="mq-chart-wrap"><canvas id="omzetChart" height="190"></canvas></div>
      </div>
      <div class="mq-cell span6 mq-reveal" style="--g1:var(--ember);--g2:var(--chili)">
        <div class="ico"><i class="bi bi-camera"></i></div>
        <h3>Foto produk yang menggugah selera</h3>
        <p>Menu berfoto terbukti menaikkan pesanan. Arahkan kursor / ketuk untuk melihat detailnya.</p>
        <div class="mq-photos">
          <div class="mq-photo" style="--p1:#fde68a;--p2:#fdba74"><span>🍛</span><small>Nasi Goreng Spesial</small></div>
          <div class="mq-photo" style="--p1:#fecaca;--p2:#fda4af"><span>🍗</span><small>Ayam Geprek Sambal</small></div>
          <div class="mq-photo" style="--p1:#bae6fd;--p2:#a5f3fc"><span>🧋</span><small>Es Teh Kekinian</small></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= KASIR BAND ================= -->
<section class="mq-sec mq-pos" id="kasir">
  <div class="mq-aurora" aria-hidden="true"><i></i><i></i><i></i></div>
  <div class="mq-wrap position-relative">
    <div class="text-center mq-reveal">
      <span class="mq-kicker" style="background:rgba(255,176,32,.15);border-color:rgba(255,176,32,.4);color:var(--amber)"><i class="bi bi-cart3"></i> Kasir Terintegrasi</span>
      <h2>Dari Scan sampai Struk — Satu Alur</h2>
      <p class="sub mx-auto">Pesanan pelanggan masuk ke kasir, diproses dalam hitungan detik, dan tercatat di laporan. Tanpa aplikasi terpisah.</p>
    </div>
    <div class="mq-flow" id="flow">
      <div class="mq-flow-card mq-reveal"><span class="tag">LANGKAH 1</span><div class="ico"><i class="bi bi-qr-code-scan"></i></div><h3>Pelanggan scan</h3><p>QR di meja membuka menu live. Pilih, tambahkan, kirim pesanan — tanpa install apa pun.</p></div>
      <div class="mq-flow-card mq-reveal"><span class="tag">LANGKAH 2</span><div class="ico"><i class="bi bi-lightning-charge-fill"></i></div><h3>Kasir memproses</h3><p>Tunai, QRIS, atau debit. Kembalian dihitung otomatis, keranjang tersimpan walau halaman tertutup.</p></div>
      <div class="mq-flow-card mq-reveal"><span class="tag">LANGKAH 3</span><div class="ico"><i class="bi bi-printer-fill"></i></div><h3>Struk &amp; laporan</h3><p>Struk thermal siap cetak, riwayat 50 transaksi terakhir, omzet hari ini langsung terlihat.</p></div>
    </div>
  </div>
</section>

<!-- ================= HARGA ================= -->
<section class="mq-sec mq-harga" id="harga">
  <div class="mq-wrap text-center">
    <div class="mq-reveal">
      <span class="mq-kicker"><i class="bi bi-tag"></i> Harga Terjangkau</span>
      <h2>Pilih Sesuai Ukuran Usaha Anda</h2>
      <p class="sub mx-auto">Semua paket termasuk uji coba 7 hari penuh fitur. Naik kelas kapan saja seiring usaha bertumbuh.</p>
      <div class="mq-bill" role="group" aria-label="Periode tagihan">
        <span class="opt active" data-bill="m">Bulanan</span>
        <span class="opt" data-bill="y">Tahunan</span>
        <span class="save">hemat 2 bulan</span>
      </div>
    </div>
    <div class="mq-prices">
      <div class="mq-price mq-reveal">
        <h3>🏪 Warung</h3>
        <div class="amt"><span data-m="15" data-y="150">Rp15rb</span><small data-per>/bulan</small></div>
        <div class="eq" data-eq></div>
        <ul>
          <li><i class="bi bi-check-circle-fill"></i>20 menu • 5 kategori</li>
          <li><i class="bi bi-check-circle-fill"></i>QR &amp; foto produk</li>
          <li><i class="bi bi-check-circle-fill"></i>1 akun kasir</li>
          <li><i class="bi bi-check-circle-fill"></i>Laporan harian</li>
        </ul>
        <a href="<?= url('register') ?>" class="btn btn-line">Pilih Warung</a>
      </div>
      <div class="mq-price pop mq-reveal">
        <span class="ribbon">⭐ PALING LARIS</span>
        <h3>☕ Kafe</h3>
        <div class="amt"><span data-m="30" data-y="300">Rp30rb</span><small data-per>/bulan</small></div>
        <div class="eq" data-eq></div>
        <ul>
          <li><i class="bi bi-check-circle-fill"></i>100 menu • 15 kategori</li>
          <li><i class="bi bi-check-circle-fill"></i>Badge rekomendasi</li>
          <li><i class="bi bi-check-circle-fill"></i>3 akun kasir</li>
          <li><i class="bi bi-check-circle-fill"></i>QRIS &amp; struk thermal</li>
          <li><i class="bi bi-check-circle-fill"></i>Laporan mingguan</li>
        </ul>
        <a href="<?= url('register') ?>" class="btn btn-amber">Pilih Kafe</a>
      </div>
      <div class="mq-price mq-reveal">
        <h3>🍽️ Restoran</h3>
        <div class="amt"><span data-m="50" data-y="500">Rp50rb</span><small data-per>/bulan</small></div>
        <div class="eq" data-eq></div>
        <ul>
          <li><i class="bi bi-check-circle-fill"></i>Menu &amp; kategori tanpa batas</li>
          <li><i class="bi bi-check-circle-fill"></i>Akun kasir tanpa batas</li>
          <li><i class="bi bi-check-circle-fill"></i>Prioritas dukungan</li>
          <li><i class="bi bi-check-circle-fill"></i>Ekspor laporan CSV</li>
        </ul>
        <a href="<?= url('register') ?>" class="btn btn-line">Pilih Restoran</a>
      </div>
    </div>
    <p class="mq-guarantee mq-reveal"><i class="bi bi-shield-check"></i> Garansi 7 hari uji coba penuh — tidak cocok, berhenti tanpa biaya sepeser pun.</p>
  </div>
</section>

<!-- ================= TESTIMONI ================= -->
<section class="mq-sec" id="testimoni">
  <div class="mq-wrap">
    <div class="text-center mq-reveal">
      <span class="mq-kicker"><i class="bi bi-chat-heart"></i> Kata Mereka</span>
      <h2>UMKM yang Sudah Naik Kelas</h2>
    </div>
    <div class="mq-testi-grid">
      <div class="mq-testi mq-reveal" style="--g1:var(--amber);--g2:var(--ember)">
        <div class="stars">★★★★★</div>
        <q>Dulu ganti harga harus cetak ulang menu. Sekarang cukup edit dari HP sambil gorengan. Pelanggan malah bilang warungnya makin modern.</q>
        <div class="who"><div class="av">BS</div><div><b>Bu Sari</b><small>Warung Bu Sari • Yogyakarta</small></div></div>
      </div>
      <div class="mq-testi mq-reveal" style="--g1:var(--indigo);--g2:var(--sky)">
        <div class="stars">★★★★★</div>
        <q>Fitur kasirnya cepat banget. Jam ramai, antrean berkurang karena pelanggan sudah pesan dari meja. Omzet naik sekitar 20% bulan pertama.</q>
        <div class="who"><div class="av">RA</div><div><b>Raka Aditya</b><small>Kopi Senja • Bandung</small></div></div>
      </div>
      <div class="mq-testi mq-reveal" style="--g1:var(--chili);--g2:var(--magenta)">
        <div class="stars">★★★★★</div>
        <q>QR-nya saya tempel di 12 meja. Laporan harian bikin saya tahu menu mana yang harus ditambah porsinya. Worth every rupiah.</q>
        <div class="who"><div class="av">MJ</div><div><b>Mas Joko</b><small>Bakso Mas Joko • Solo</small></div></div>
      </div>
    </div>
  </div>
</section>

<!-- ================= FAQ ================= -->
<section class="mq-sec mq-cara" id="faq">
  <div class="mq-wrap">
    <div class="text-center mq-reveal">
      <span class="mq-kicker"><i class="bi bi-question-circle"></i> FAQ</span>
      <h2>Pertanyaan yang Sering Diajukan</h2>
    </div>
    <div class="mq-faq" id="faqList">
      <div class="mq-qa mq-reveal"><button aria-expanded="false"><i class="bi bi-phone"></i> Apakah pelanggan perlu install aplikasi?<i class="bi bi-plus-lg"></i></button><div class="ans"><p>Tidak. Pelanggan cukup scan QR dengan kamera HP atau aplikasi scan apa pun — menu terbuka langsung di browser, ringan bahkan di koneksi 3G.</p></div></div>
      <div class="mq-qa mq-reveal"><button aria-expanded="false"><i class="bi bi-pencil-square"></i> Seberapa cepat perubahan menu tampil?<i class="bi bi-plus-lg"></i></button><div class="ans"><p>Seketika. Setiap kali Anda menyimpan perubahan harga, foto, atau ketersediaan, halaman menu pelanggan yang sedang terbuka ikut terbarui saat dimuat ulang — tanpa cetak ulang QR.</p></div></div>
      <div class="mq-qa mq-reveal"><button aria-expanded="false"><i class="bi bi-cash-coin"></i> Bagaimana sistem pembayarannya?<i class="bi bi-plus-lg"></i></button><div class="ans"><p>MenuQR mencatat transaksi tunai, QRIS, dan debit di kasir Anda. Uang tetap masuk ke rekening / QRIS usaha Anda sendiri — kami tidak memotong apa pun dari penjualan.</p></div></div>
      <div class="mq-qa mq-reveal"><button aria-expanded="false"><i class="bi bi-wifi-off"></i> Kalau internet mati saat ramai?<i class="bi bi-plus-lg"></i></button><div class="ans"><p>Keranjang kasir tersimpan otomatis di perangkat, jadi pesanan tidak hilang saat halaman tertutup atau koneksi terputus sesaat. Begitu online kembali, transaksi可以继续 diproses.</p></div></div>
      <div class="mq-qa mq-reveal"><button aria-expanded="false"><i class="bi bi-shield-lock"></i> Apakah data usaha saya aman?<i class="bi bi-plus-lg"></i></button><div class="ans"><p>Data tersimpan di server dengan akses terenkripsi, dan setiap akun kasir hanya melihat transaksi miliknya. Anda dapat berhenti dan meminta penghapusan data kapan saja.</p></div></div>
    </div>
  </div>
</section>

<!-- ================= CTA ================= -->
<section class="mq-sec mq-cta">
  <div class="mq-aurora" aria-hidden="true"><i></i><i></i><i></i></div>
  <div class="mq-wrap position-relative mq-reveal">
    <h2 class="mq-disp fw-bold">Siap Mendigitalkan Menu Usaha Anda?</h2>
    <p class="sub mb-4">Pelanggan lebih suka menu digital yang cepat dan berfoto. Mulai hari ini — gratis 7 hari.</p>
    <div class="d-flex gap-3 justify-content-center flex-wrap">
      <a href="<?= url('register') ?>" class="btn btn-amber btn-lg px-5"><i class="bi bi-rocket-takeoff me-2"></i>Daftar Sekarang — Gratis 7 Hari</a>
      <a href="https://wa.me/6281234567890" target="_blank" rel="noopener" class="btn btn-ghost btn-lg"><i class="bi bi-whatsapp me-2"></i>Tanya lewat WhatsApp</a>
    </div>
  </div>
</section>

<!-- ================= FOOTER ================= -->
<footer class="mq-footer">
  <div class="mq-wrap">
    <div class="mq-foot-grid">
      <div>
        <a class="mq-brand mb-3" href="<?= url() ?>"><span class="bowl">🍜</span>Menu<em>QR</em></a>
        <p class="desc">Menu digital, QR code, dan kasir dalam satu platform untuk warung, kafe, dan restoran Indonesia. Dibuat sederhana, supaya UMKM bisa fokus memasak.</p>
        <div class="mq-social">
          <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
          <a href="#" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>
          <a href="#" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
          <a href="https://wa.me/6281234567890" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
        </div>
      </div>
      <div>
        <h4>Produk</h4>
        <a href="#fitur">Fitur</a>
        <a href="#kasir">Kasir POS</a>
        <a href="#harga">Harga</a>
        <a href="<?= url('register') ?>">Uji Coba Gratis</a>
      </div>
      <div>
        <h4>Bantuan</h4>
        <a href="#cara">Cara Kerja</a>
        <a href="#faq">FAQ</a>
        <a href="https://wa.me/6281234567890">WhatsApp Support</a>
        <a href="mailto:halo@menuqr.id">halo@menuqr.id</a>
      </div>
      <div>
        <h4>Kontak</h4>
        <a href="#"><i class="bi bi-geo-alt me-1"></i>Yogyakarta, Indonesia</a>
        <a href="#"><i class="bi bi-clock me-1"></i>Senin–Sabtu, 09.00–18.00 WIB</a>
        <a href="<?= url('login') ?>"><i class="bi bi-box-arrow-in-right me-1"></i>Masuk Dashboard</a>
      </div>
    </div>
    <div class="mq-foot-bottom">
      <span>© <?= date('Y') ?> MenuQR — QR Menu untuk UMKM</span>
      <span>Dibuat dengan 🍜 untuk Indonesia 🇮🇩</span>
    </div>
  </div>
</footer>

<button class="mq-top" id="toTop" aria-label="Kembali ke atas"><i class="bi bi-arrow-up"></i></button>
<div class="mq-toast" id="toast" role="status"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
(function(){
'use strict';
const $ = s => document.querySelector(s), $$ = s => [...document.querySelectorAll(s)];
const RM = matchMedia('(prefers-reduced-motion: reduce)').matches;
const fmt = new Intl.NumberFormat('id-ID');
const rupiah = n => 'Rp' + fmt.format(Math.round(n));

/* ---------- toast ---------- */
let toastT;
function toast(msg){ const t = $('#toast'); t.textContent = msg; t.classList.add('show'); clearTimeout(toastT); toastT = setTimeout(()=>t.classList.remove('show'), 2400); }

/* ---------- sound (default on, satu tombol bisukan di nav) ---------- */
const S = {
  on: localStorage.getItem('mq_home_sound') !== '0', ctx: null,
  ac(){ if(!this.ctx){ try{ this.ctx = new (window.AudioContext||window.webkitAudioContext)(); }catch(e){} } if(this.ctx && this.ctx.state==='suspended') this.ctx.resume(); return this.ctx; },
  tone(f,at,d,type,g){ const c=this.ac(); if(!c) return; const o=c.createOscillator(),v=c.createGain(); o.type=type||'sine'; o.frequency.value=f; const t=c.currentTime+at; v.gain.setValueAtTime(.0001,t); v.gain.exponentialRampToValueAtTime(g||.07,t+.012); v.gain.exponentialRampToValueAtTime(.0001,t+d); o.connect(v).connect(c.destination); o.start(t); o.stop(t+d+.03); },
  play(n){ if(!this.on) return;
    if(n==='add'){ this.tone(740,0,.09,'triangle',.07); this.tone(988,.055,.1,'triangle',.06); }
    else if(n==='ok'){ this.tone(523,0,.12,'triangle',.07); this.tone(659,.1,.12,'triangle',.07); this.tone(784,.2,.24,'triangle',.08); }
    else if(n==='tick'){ this.tone(523,0,.06,'sine',.045); }
    else if(n==='down'){ this.tone(659,0,.08,'triangle',.06); this.tone(880,.07,.12,'triangle',.06); }
  }
};
const sBtn = $('#soundBtn');
function syncSound(){ sBtn.innerHTML = '<i class="bi ' + (S.on?'bi-volume-up-fill':'bi-volume-x-fill') + '"></i>'; sBtn.classList.toggle('muted', !S.on); sBtn.setAttribute('aria-pressed', S.on); sBtn.title = S.on ? 'Suara efek: aktif — klik untuk bisukan' : 'Suara efek: nonaktif'; }
sBtn.addEventListener('click', ()=>{ S.on = !S.on; localStorage.setItem('mq_home_sound', S.on?'1':'0'); syncSound(); if(S.on) S.play('tick'); toast(S.on?'Suara efek diaktifkan':'Suara efek dibisukan'); });
syncSound();

/* ---------- nav: scroll state, progress, mobile, scrollspy ---------- */
const nav = $('#nav'), prog = $('#progress'), burger = $('#burger'), mobile = $('#mobileMenu'), toTop = $('#toTop');
function onScroll(){
  const y = scrollY;
  nav.classList.toggle('scrolled', y > 24);
  const h = document.documentElement.scrollHeight - innerHeight;
  prog.style.width = (h > 0 ? (y/h)*100 : 0) + '%';
  toTop.classList.toggle('show', y > 600);
}
addEventListener('scroll', onScroll, {passive:true}); onScroll();
toTop.addEventListener('click', ()=>scrollTo({top:0, behavior: RM?'auto':'smooth'}));
function setMenu(open){ mobile.classList.toggle('open', open); burger.setAttribute('aria-expanded', open); }
burger.addEventListener('click', ()=>setMenu(!mobile.classList.contains('open')));
mobile.addEventListener('click', e=>{ if(e.target.closest('a')) setMenu(false); });
addEventListener('keydown', e=>{ if(e.key==='Escape') setMenu(false); });
addEventListener('resize', ()=>{ if(innerWidth>=992) setMenu(false); });
const spy = new IntersectionObserver(es=>es.forEach(en=>{
  if(en.isIntersecting){ $$('#navLinks a').forEach(a=>a.classList.toggle('active', a.getAttribute('href') === '#'+en.target.id)); }
}), {rootMargin:'-40% 0px -55% 0px'});
['cara','fitur','kasir','harga','faq'].forEach(id=>{ const el=document.getElementById(id); if(el) spy.observe(el); });

/* ---------- lanterns ---------- */
const lan = $('#lanterns');
for(let i=0;i<10;i++){ const s=document.createElement('i'); const sz=5+Math.random()*5;
  s.style.left=(4+Math.random()*92)+'%'; s.style.width=sz+'px'; s.style.height=(sz*1.4)+'px';
  s.style.animationDuration=(11+Math.random()*10)+'s'; s.style.animationDelay=(-Math.random()*18)+'s';
  lan.appendChild(s); }

/* ---------- reveal + counters ---------- */
const io = new IntersectionObserver(es=>es.forEach(en=>{ if(en.isIntersecting){ en.target.classList.add('in'); io.unobserve(en.target); } }), {threshold:.15});
$$('.mq-reveal').forEach((el,i)=>{ el.style.transitionDelay=(Math.min(i%6,5)*70)+'ms'; io.observe(el); });
const cio = new IntersectionObserver(es=>es.forEach(en=>{
  if(!en.isIntersecting) return; cio.unobserve(en.target);
  const el=en.target, target=+el.dataset.count, mode=el.dataset.format, suf=el.dataset.suffix||'';
  const render=v=>{ if(mode==='jt') el.textContent=(v/1000000).toFixed(1).replace('.',',')+' jt+';
    else if(mode==='rating') el.textContent=(v/10).toFixed(1).replace('.',',')+'★';
    else el.textContent=fmt.format(v)+suf; };
  if(RM){ render(target); return; }
  const t0=performance.now(), D=1200;
  (function step(t){ const p=Math.min(1,(t-t0)/D), e=1-Math.pow(1-p,3); render(Math.round(target*e)); if(p<1) requestAnimationFrame(step); })(t0);
}), {threshold:.5});
$$('[data-count]').forEach(el=>cio.observe(el));

/* ---------- parallax ---------- */
const pxEls = $$('[data-parallax]');
if(!RM && pxEls.length){ let raf=null;
  const run=()=>{ raf=null; const y=scrollY; pxEls.forEach(el=>{ el.style.translate='0 '+(y*+el.dataset.parallax)+'px'; }); };
  addEventListener('scroll', ()=>{ if(!raf) raf=requestAnimationFrame(run); }, {passive:true});
}

/* ---------- marquee dup ---------- */
const mq = $('#marquee'); mq.innerHTML += mq.innerHTML;

/* ---------- QR (real lib + fallback) ---------- */
const BASE_PATH = <?= json_encode(url('m/')) ?>;
const demoUrl = slug => location.origin + BASE_PATH + slug;
function fallbackQR(box, size, text){
  box.innerHTML=''; const c=document.createElement('canvas'); c.width=c.height=size; const x=c.getContext('2d');
  x.fillStyle='#fff'; x.fillRect(0,0,size,size); x.fillStyle='#1b1035';
  let seed=0; for(const ch of text) seed=(seed*31+ch.charCodeAt(0))>>>0;
  const rnd=()=>{ seed=(seed*1664525+1013904223)>>>0; return seed/4294967296; };
  const n=25, m=size/n;
  const finder=(fx,fy)=>{ x.fillRect(fx*m,fy*m,7*m,7*m); x.fillStyle='#fff'; x.fillRect((fx+1)*m,(fy+1)*m,5*m,5*m); x.fillStyle='#1b1035'; x.fillRect((fx+2)*m,(fy+2)*m,3*m,3*m); };
  for(let r=0;r<n;r++) for(let c2=0;c2<n;c2++){ const inF=(r<8&&c2<8)||(r<8&&c2>=n-8)||(r>=n-8&&c2<8); if(!inF&&rnd()>.52) x.fillRect(c2*m,r*m,m,m); }
  finder(0,0); finder(n-7,0); finder(0,n-7);
  box.appendChild(c); return c;
}
function makeQR(box, size, text){
  box.innerHTML='';
  if(typeof QRCode !== 'undefined'){
    try{ new QRCode(box, {text, width:size, height:size, colorDark:'#1b1035', colorLight:'#ffffff', correctLevel:QRCode.CorrectLevel.M});
      const c=box.querySelector('canvas'); if(c) return c; }catch(e){}
  }
  return fallbackQR(box, size, text);
}
makeQR($('#qrHero'), 96, demoUrl('warung-bu-sari'));
let fiturCanvas = makeQR($('#qrFitur'), 116, demoUrl('warung-bu-sari'));
let slugT;
$('#slugInput').addEventListener('input', e=>{
  clearTimeout(slugT);
  slugT=setTimeout(()=>{ const slug=(e.target.value.trim().toLowerCase().replace(/[^a-z0-9-]+/g,'-')||'warung-bu-sari');
    fiturCanvas = makeQR($('#qrFitur'), 116, demoUrl(slug)); }, 250);
});
$('#qrDownload').addEventListener('click', ()=>{
  const c = $('#qrFitur canvas') || fiturCanvas; if(!c){ toast('QR belum siap.'); return; }
  const a=document.createElement('a'); a.href=c.toDataURL('image/png'); a.download='menuqr-'+($('#slugInput').value||'warung-bu-sari')+'.png';
  document.body.appendChild(a); a.click(); a.remove(); S.play('down'); toast('QR PNG diunduh — siap cetak!');
});
$('#qrCopy').addEventListener('click', async ()=>{
  const urlTxt = demoUrl($('#slugInput').value.trim()||'warung-bu-sari');
  try{ await navigator.clipboard.writeText(urlTxt); }catch(e){
    const ta=document.createElement('textarea'); ta.value=urlTxt; document.body.appendChild(ta); ta.select(); document.execCommand('copy'); ta.remove();
  }
  S.play('tick'); toast('Tautan menu disalin!');
});

/* ---------- phone demo ---------- */
const MENU=[
  {n:'Nasi Goreng Spesial',p:15000,e:'🍛',k:'makan'},
  {n:'Ayam Geprek + Nasi',p:18000,e:'🍗',k:'makan'},
  {n:'Mie Ayam Bakso',p:16000,e:'🍜',k:'makan'},
  {n:'Pisang Goreng Keju',p:8000,e:'🍌',k:'makan'},
  {n:'Es Teh Manis',p:5000,e:'🧋',k:'minum'},
  {n:'Kopi Susu Gula Aren',p:12000,e:'☕',k:'minum'},
  {n:'Es Jeruk Segar',p:7000,e:'🍊',k:'minum'}
];
let pk='all', cart=new Map();
const list=$('#phoneList'), cartBar=$('#phoneCart'), orderBtn=$('#phoneOrder');
function renderPhone(){
  list.innerHTML = MENU.filter(m=>pk==='all'||m.k===pk).map(m=>
    '<button class="mq-menu-item" data-n="'+m.n+'"><span class="th">'+m.e+'</span><span><span class="nm">'+m.n+'</span><br><span class="pr">'+rupiah(m.p)+'</span></span><span class="plus">+</span></button>').join('');
}
function renderCart(){
  let n=0,t=0; cart.forEach((q,m)=>{n+=q;t+=q*m.p;});
  $('#cartCount').textContent=n+' item'; $('#cartTotal').textContent=rupiah(t);
  orderBtn.disabled=n===0;
}
$('#phoneChips').addEventListener('click', e=>{ const c=e.target.closest('.mq-chip'); if(!c) return;
  pk=c.dataset.k; $$('#phoneChips .mq-chip').forEach(x=>x.classList.toggle('active',x===c)); S.play('tick'); renderPhone(); });
list.addEventListener('click', e=>{ const b=e.target.closest('.mq-menu-item'); if(!b) return;
  const m=MENU.find(x=>x.n===b.dataset.n); cart.set(m,(cart.get(m)||0)+1); renderCart(); S.play('add');
  cartBar.classList.remove('bump'); void cartBar.offsetWidth; cartBar.classList.add('bump');
  const at=$('#addToast'); at.textContent='+1 '+m.e+' '+m.n; at.classList.remove('show'); void at.offsetWidth; at.classList.add('show');
});
orderBtn.addEventListener('click', ()=>{
  if(!cart.size) return;
  let t=0, rows=''; cart.forEach((q,m)=>{ t+=q*m.p; rows+='<div class="tl"><span>'+q+'× '+m.n+'</span><span>'+rupiah(q*m.p)+'</span></div>'; });
  $('#doneTicket').innerHTML=rows+'<div class="tl tt"><span>TOTAL</span><span>'+rupiah(t)+'</span></div>';
  $('#phoneShop').style.display='none'; $('#phoneDone').classList.add('show'); S.play('ok');
});
$('#phoneReset').addEventListener('click', ()=>{ cart.clear(); renderCart(); $('#phoneDone').classList.remove('show'); $('#phoneShop').style.display='flex'; S.play('tick'); });
renderPhone(); renderCart();

/* ---------- stock toggles ---------- */
const stock=[{n:'🍗 Ayam Geprek',on:true},{n:'🧋 Es Teh Manis',on:true},{n:'🍌 Pisang Goreng',on:false}];
$('#stockDemo').innerHTML = stock.map((s,i)=>
  '<div class="mq-switchrow'+(s.on?'':' off')+'" data-i="'+i+'"><span>'+s.n+'</span><span class="st">'+(s.on?'Tersedia':'Habis')+'</span><label class="mq-switch"><input type="checkbox" '+(s.on?'checked':'')+' aria-label="Ketersediaan '+s.n+'"><i></i></label></div>').join('');
$('#stockDemo').addEventListener('change', e=>{
  const row=e.target.closest('.mq-switchrow'); const on=e.target.checked;
  row.classList.toggle('off',!on); row.querySelector('.st').textContent=on?'Tersedia':'Habis'; S.play('tick');
});

/* ---------- receipt simulation ---------- */
const POOL=[['Ayam Geprek',18000],['Es Teh Manis',5000],['Nasi Goreng',15000],['Kopi Susu',12000],['Pisang Goreng',8000]];
const rec=$('#receiptDemo'); let ri=0, rt=0;
function recLine(html){ const d=document.createElement('div'); d.className='rl'; d.innerHTML=html; rec.appendChild(d); }
function recReset(){ rec.innerHTML='<div class="rl" style="font-weight:800"><span>WARUNG BU SARI</span><span>#TRX</span></div>'; ri=0; rt=0; }
function recTick(){
  if(ri>=4){ rec.innerHTML+='<div class="rl rt"><span>TOTAL</span><span>'+rupiah(rt)+'</span></div>';
    setTimeout(recReset, 2200); ri=99; return; }
  if(ri===99) return;
  const [n,p]=POOL[Math.floor(Math.random()*POOL.length)]; ri++; rt+=p;
  recLine('<span>1× '+n+'</span><span>'+rupiah(p)+'</span>');
}
recReset();
if(!RM){ setInterval(()=>{ if(document.visibilityState==='visible') recTick(); }, 1600); } else { recTick(); recTick(); }

/* ---------- search pills ---------- */
const PILLS=['Nasi Goreng','Ayam Geprek','Mie Ayam','Es Teh Manis','Kopi Susu','Es Jeruk','Pisang Goreng','Sate Ayam'];
$('#fiturPills').innerHTML=PILLS.map(p=>'<span class="mq-pill">'+p+'</span>').join('');
$('#fiturSearch').addEventListener('input', e=>{
  const q=e.target.value.trim().toLowerCase();
  $$('#fiturPills .mq-pill').forEach(p=>p.classList.toggle('hide', q && !p.textContent.toLowerCase().includes(q)));
});

/* ---------- chart ---------- */
const chart=$('#omzetChart');
const DAYS=['Sen','Sel','Rab','Kam','Jum','Sab','Min'], VALS=[1.2,1.8,1.5,2.4,3.1,4.2,3.6];
const HUES=['#ffb020','#ff6a00','#ef2d2d','#d946ef','#7c3aed','#38bdf8','#2fd06f'];
let chartP=RM?1:0;
function drawChart(){
  const dpr=Math.min(2, devicePixelRatio||1), w=chart.clientWidth, h=190;
  chart.width=w*dpr; chart.height=h*dpr; const x=chart.getContext('2d'); x.scale(dpr,dpr);
  x.clearRect(0,0,w,h);
  const pad=26, bw=(w-pad*2)/7;
  x.strokeStyle='rgba(27,16,53,.1)'; x.lineWidth=1;
  for(let g=1;g<=4;g++){ const y=h-24-(h-58)*g/4; x.beginPath(); x.moveTo(pad,y); x.lineTo(w-pad,y); x.stroke(); }
  VALS.forEach((v,i)=>{
    const bh=(h-58)*(v/4.5)*chartP, bx=pad+i*bw+bw*.18, by=h-24-bh, bwid=bw*.64;
    const grad=x.createLinearGradient(0,by,0,h-24); grad.addColorStop(0,HUES[i]); grad.addColorStop(1,HUES[i]+'66');
    x.fillStyle=grad; x.beginPath(); x.roundRect(bx,by,bwid,bh,5); x.fill();
    x.fillStyle='#4c3f77'; x.font='700 10px "Plus Jakarta Sans"'; x.textAlign='center';
    x.fillText(DAYS[i], bx+bwid/2, h-8);
    if(chartP>.95){ x.fillStyle='#1b1035'; x.font='800 10px "Plus Jakarta Sans"'; x.fillText(v.toFixed(1).replace('.',','), bx+bwid/2, by-5); }
  });
}
new IntersectionObserver((es,ob)=>{ es.forEach(en=>{ if(!en.isIntersecting) return; ob.disconnect();
  if(RM){ chartP=1; drawChart(); return; }
  const t0=performance.now(); (function step(t){ chartP=Math.min(1,(t-t0)/900); drawChart(); if(chartP<1) requestAnimationFrame(step); })(t0);
}); },{threshold:.4}).observe(chart);
addEventListener('resize', ()=>drawChart());
drawChart();

/* ---------- flow highlight loop ---------- */
const flowCards=$$('#flow .mq-flow-card'); let fi=0;
if(!RM && flowCards.length){ setInterval(()=>{ if(document.visibilityState!=='visible') return;
  flowCards.forEach((c,i)=>c.classList.toggle('active', i===fi)); fi=(fi+1)%flowCards.length; }, 1800); }

/* ---------- pricing ---------- */
let bill='m';
function renderPrices(){
  $$('.mq-price').forEach(card=>{
    const amt=card.querySelector('[data-m]'), per=card.querySelector('[data-per]'), eq=card.querySelector('[data-eq]');
    const m=+amt.dataset.m, y=+amt.dataset.y;
    if(bill==='m'){ amt.textContent='Rp'+m+'rb'; per.textContent='/bulan'; eq.textContent=''; }
    else{ amt.textContent='Rp'+y+'rb'; per.textContent='/tahun'; eq.textContent='≈ Rp'+(y/12).toFixed(1).replace('.',',')+'rb/bulan — hemat 2 bulan'; }
    amt.animate([{transform:'translateY(6px)',opacity:0},{transform:'none',opacity:1}],{duration:250,easing:'ease'});
  });
}
$$('.mq-bill .opt').forEach(o=>o.addEventListener('click', ()=>{
  bill=o.dataset.bill; $$('.mq-bill .opt').forEach(x=>x.classList.toggle('active',x===o)); S.play('tick'); renderPrices();
}));

/* ---------- FAQ ---------- */
$$('#faqList .mq-qa').forEach(qa=>{
  const btn=qa.querySelector('button'), ans=qa.querySelector('.ans');
  btn.addEventListener('click', ()=>{
    const open=qa.classList.contains('open');
    $$('#faqList .mq-qa.open').forEach(o=>{ o.classList.remove('open'); o.querySelector('.ans').style.maxHeight='0'; o.querySelector('button').setAttribute('aria-expanded','false'); });
    if(!open){ qa.classList.add('open'); ans.style.maxHeight=ans.scrollHeight+'px'; btn.setAttribute('aria-expanded','true'); S.play('tick'); }
  });
});
})();
</script>
</body>
</html>