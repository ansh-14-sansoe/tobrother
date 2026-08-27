<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>For Our Brother 💪❤️</title>

<style>

/* =========================
   RESET
========================= */

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

html{
    scroll-behavior:smooth;
}

body{
    font-family:"Poppins","Segoe UI",Arial,sans-serif;
    background:
        radial-gradient(circle at 20% 20%, rgba(0,119,255,.18), transparent 30%),
        radial-gradient(circle at 80% 70%, rgba(0,212,255,.12), transparent 30%),
        linear-gradient(135deg,#02050b,#031426,#02050b);
    color:#fff;
    overflow-x:hidden;
}


/* =========================
   CUSTOM SCROLLBAR
========================= */

::-webkit-scrollbar{
    width:8px;
}

::-webkit-scrollbar-track{
    background:#02050b;
}

::-webkit-scrollbar-thumb{
    background:linear-gradient(#00bfff,#0077ff);
    border-radius:20px;
}


/* =========================
   BACKGROUND GLOW
========================= */

body::before{
    content:"";
    position:fixed;
    width:500px;
    height:500px;
    border-radius:50%;
    background:#008cff;
    filter:blur(180px);
    opacity:.12;
    top:-200px;
    left:-200px;
    z-index:-5;
}

body::after{
    content:"";
    position:fixed;
    width:450px;
    height:450px;
    border-radius:50%;
    background:#00d9ff;
    filter:blur(180px);
    opacity:.10;
    bottom:-200px;
    right:-150px;
    z-index:-5;
}


/* =========================
   STARS
========================= */

.stars{
    position:fixed;
    inset:0;
    width:100%;
    height:100%;
    background-image:
        radial-gradient(white 1px,transparent 1px),
        radial-gradient(rgba(255,255,255,.7) 1px,transparent 1px);
    background-size:70px 70px,110px 110px;
    background-position:0 0,30px 50px;
    opacity:.22;
    animation:starsMove 25s linear infinite;
    pointer-events:none;
    z-index:-2;
}

@keyframes starsMove{
    from{
        background-position:0 0,30px 50px;
    }
    to{
        background-position:0 300px,30px 350px;
    }
}


/* =========================
   FLOATING PARTICLES
========================= */

.particles{
    position:fixed;
    inset:0;
    pointer-events:none;
    z-index:-1;
}

.particle{
    position:absolute;
    width:4px;
    height:4px;
    background:#fff;
    border-radius:50%;
    box-shadow:0 0 12px #00c8ff;
    animation:floatParticle linear infinite;
    opacity:.7;
}

@keyframes floatParticle{

    0%{
        transform:translateY(110vh) scale(.5);
        opacity:0;
    }

    20%{
        opacity:.8;
    }

    80%{
        opacity:.8;
    }

    100%{
        transform:translateY(-10vh) scale(1);
        opacity:0;
    }
}


/* =========================
   NAVBAR
========================= */

.navbar{
    position:fixed;
    top:20px;
    left:50%;
    transform:translateX(-50%);
    width:min(92%,1000px);
    padding:14px 22px;

    display:flex;
    align-items:center;
    justify-content:space-between;

    background:rgba(255,255,255,.06);
    border:1px solid rgba(255,255,255,.12);
    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);

    border-radius:50px;

    box-shadow:
        0 15px 40px rgba(0,0,0,.35),
        inset 0 0 20px rgba(255,255,255,.03);

    z-index:100;
}

.logo{
    font-size:20px;
    font-weight:700;
    letter-spacing:.5px;
}

.logo span{
    color:#00c8ff;
}

.nav-links{
    display:flex;
    gap:8px;
}

.nav-links a{
    color:#dcefff;
    text-decoration:none;
    padding:9px 15px;
    border-radius:30px;
    font-size:14px;
    transition:.3s;
}

.nav-links a:hover{
    background:rgba(0,191,255,.12);
    color:#fff;
}


/* =========================
   HERO
========================= */

.hero{
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
    padding:120px 20px 80px;
    position:relative;
}

.hero-content{
    max-width:900px;
}

.badge{
    display:inline-flex;
    align-items:center;
    gap:8px;

    padding:9px 18px;
    border-radius:30px;

    background:rgba(0,191,255,.08);
    border:1px solid rgba(0,191,255,.25);

    color:#9deaff;
    font-size:14px;

    margin-bottom:25px;

    box-shadow:0 0 30px rgba(0,191,255,.08);
}

.badge span{
    width:8px;
    height:8px;
    border-radius:50%;
    background:#00d9ff;
    box-shadow:0 0 15px #00d9ff;
    animation:pulse 1.5s infinite;
}

@keyframes pulse{
    50%{
        transform:scale(1.6);
        opacity:.5;
    }
}

.hero h1{
    font-size:clamp(42px,7vw,78px);
    line-height:1.05;
    font-weight:800;

    background:linear-gradient(
        90deg,
        #fff,
        #b7edff,
        #00c8ff,
        #fff
    );

    background-size:250%;
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;

    animation:titleGradient 6s linear infinite;

    text-shadow:0 0 50px rgba(0,191,255,.18);
}

@keyframes titleGradient{
    0%{
        background-position:0%;
    }
    100%{
        background-position:250%;
    }
}

.hero h1 span{
    display:block;
}

.subtitle{
    margin-top:22px;
    color:#a9cbe0;
    font-size:clamp(17px,2vw,22px);
    letter-spacing:1px;
}

.subtitle strong{
    color:#fff;
}


/* =========================
   HERO BUTTONS
========================= */

.hero-buttons{
    margin-top:38px;
    display:flex;
    justify-content:center;
    flex-wrap:wrap;
    gap:10px;
}

button{
    border:none;
    cursor:pointer;
    font-family:inherit;
}

.primary-btn,
.secondary-btn{
    padding:15px 25px;
    border-radius:40px;
    font-size:15px;
    font-weight:600;
    transition:.35s;
}

.primary-btn{
    background:linear-gradient(
        135deg,
        #00c8ff,
        #0077ff
    );

    color:#fff;

    box-shadow:
        0 10px 30px rgba(0,140,255,.28),
        inset 0 1px 0 rgba(255,255,255,.3);
}

.secondary-btn{
    background:rgba(255,255,255,.06);
    color:#fff;

    border:1px solid rgba(255,255,255,.14);

    backdrop-filter:blur(10px);
}

.primary-btn:hover,
.secondary-btn:hover{
    transform:translateY(-4px) scale(1.03);
}

.primary-btn:hover{
    box-shadow:
        0 15px 40px rgba(0,140,255,.4);
}

.secondary-btn:hover{
    background:rgba(255,255,255,.1);
}


/* =========================
   SCROLL INDICATOR
========================= */

.scroll-down{
    position:absolute;
    bottom:30px;
    left:50%;
    transform:translateX(-50%);
    color:#7397ad;
    font-size:12px;
    letter-spacing:2px;
}

.scroll-down::after{
    content:"";
    display:block;
    width:1px;
    height:35px;
    background:linear-gradient(#00c8ff,transparent);
    margin:8px auto 0;
}


/* =========================
   SECTIONS
========================= */

section{
    padding:110px 20px;
    text-align:center;
}

.section-heading{
    margin-bottom:50px;
}

.section-heading .small-title{
    color:#00c8ff;
    font-size:13px;
    font-weight:600;
    text-transform:uppercase;
    letter-spacing:3px;
    margin-bottom:10px;
}

.section-heading h2{
    font-size:clamp(32px,5vw,48px);
}

.section-heading p{
    margin-top:12px;
    color:#7896a8;
}


/* =========================
   MEMORY SECTION
========================= */

.memory-wrapper{
    max-width:1100px;
    margin:auto;

    display:flex;
    align-items:center;
    justify-content:center;
    gap:50px;
    flex-wrap:wrap;
}


/* =========================
   PREMIUM PHOTO CARD
========================= */

.photo-area{
    width:320px;
    height:430px;
    perspective:1200px;
}

.slider{
    position:relative;
    width:100%;
    height:100%;

    border-radius:28px;

    overflow:hidden;

    background:#06101b;

    border:1px solid rgba(255,255,255,.15);

    box-shadow:
        0 30px 80px rgba(0,0,0,.45),
        0 0 50px rgba(0,180,255,.08);

    transition:transform .25s ease;
    transform-style:preserve-3d;
}

.slider::before{
    content:"";
    position:absolute;
    inset:0;

    background:
        linear-gradient(
            180deg,
            transparent 45%,
            rgba(0,0,0,.7)
        );

    z-index:2;
    pointer-events:none;
}

.slider img{
    width:100%;
    height:100%;
    object-fit:cover;

    display:block;

    transition:opacity .5s ease,transform .7s ease;
}

.slider:hover img{
    transform:scale(1.04);
}

.photo-label{
    position:absolute;
    bottom:20px;
    left:20px;
    z-index:5;

    text-align:left;
}

.photo-label small{
    color:#9cc8dc;
}

.photo-label h3{
    margin-top:3px;
    font-size:20px;
}


/* =========================
   MEMORY TEXT
========================= */

.memory-text{
    max-width:420px;
    text-align:left;
}

.memory-text h3{
    font-size:30px;
    margin-bottom:18px;
}

.memory-text p{
    color:#91aebd;
    line-height:1.9;
}

.memory-points{
    margin-top:25px;
}

.point{
    display:flex;
    align-items:center;
    gap:12px;
    margin:13px 0;
    color:#cde2ed;
}

.point-icon{
    width:35px;
    height:35px;
    display:flex;
    align-items:center;
    justify-content:center;

    border-radius:50%;

    background:rgba(0,191,255,.08);
    border:1px solid rgba(0,191,255,.15);
}


/* =========================
   SLIDER CONTROLS
========================= */

.slider-controls{
    display:flex;
    justify-content:center;
    gap:10px;
    margin-top:20px;
}

.dot{
    width:8px;
    height:8px;
    border-radius:50%;
    background:#365364;
    cursor:pointer;
    transition:.3s;
}

.dot.active{
    width:25px;
    border-radius:20px;
    background:#00c8ff;
    box-shadow:0 0 15px #00c8ff;
}


/* =========================
   MESSAGE SECTION
========================= */

.message-container{
    max-width:850px;
    margin:auto;
}

.message-box{
    position:relative;

    padding:50px;

    border-radius:30px;

    background:
        linear-gradient(
            145deg,
            rgba(255,255,255,.08),
            rgba(255,255,255,.025)
        );

    border:1px solid rgba(255,255,255,.12);

    backdrop-filter:blur(20px);
    -webkit-backdrop-filter:blur(20px);

    box-shadow:
        0 30px 70px rgba(0,0,0,.3),
        inset 0 1px 0 rgba(255,255,255,.08);
}

.quote{
    font-size:60px;
    line-height:.5;
    color:#00c8ff;
    opacity:.7;
}

#typingText{
    margin-top:25px;
    color:#d4e8f1;
    font-size:20px;
    line-height:2;
}

.cursor{
    display:inline-block;
    width:2px;
    height:20px;
    background:#00c8ff;
    margin-left:4px;
    animation:blink .8s infinite;
}

@keyframes blink{
    50%{
        opacity:0;
    }
}


/* =========================
   SPECIAL CARD
========================= */

.special-card{
    max-width:850px;
    margin:auto;

    padding:55px 30px;

    border-radius:30px;

    background:
        linear-gradient(
            135deg,
            rgba(0,191,255,.08),
            rgba(255,255,255,.035)
        );

    border:1px solid rgba(0,191,255,.15);

    box-shadow:
        0 30px 80px rgba(0,0,0,.35);
}

.special-icon{
    font-size:50px;
    margin-bottom:20px;
    filter:drop-shadow(0 0 20px rgba(0,191,255,.5));
}

.special-card h2{
    font-size:34px;
}

.special-card p{
    color:#91adba;
    margin:15px auto 25px;
    max-width:600px;
    line-height:1.8;
}


/* =========================
   FOOTER
========================= */

footer{
    padding:45px 20px;

    text-align:center;

    border-top:1px solid rgba(255,255,255,.08);

    background:rgba(0,0,0,.2);
}

.footer-heart{
    color:#00c8ff;
}

footer p{
    color:#718b99;
    font-size:13px;
}

footer strong{
    color:#dceff7;
}


/* =========================
   MUSIC BUTTON
========================= */

.music-control{
    position:fixed;
    right:25px;
    bottom:25px;

    width:55px;
    height:55px;

    border-radius:50%;

    background:rgba(0,191,255,.1);

    border:1px solid rgba(0,191,255,.35);

    color:#fff;

    backdrop-filter:blur(15px);

    box-shadow:
        0 10px 30px rgba(0,0,0,.4),
        0 0 25px rgba(0,191,255,.12);

    z-index:90;

    font-size:20px;

    transition:.3s;
}

.music-control:hover{
    transform:scale(1.08);
    box-shadow:0 0 30px rgba(0,191,255,.3);
}

.music-control.playing{
    animation:musicPulse 1.5s infinite;
}

@keyframes musicPulse{
    50%{
        box-shadow:
            0 0 0 10px rgba(0,191,255,.04),
            0 0 35px rgba(0,191,255,.3);
    }
}


/* =========================
   POPUP OVERLAY
========================= */

.popup-overlay{
    position:fixed;
    inset:0;

    display:none;
    align-items:center;
    justify-content:center;

    background:rgba(0,0,0,.7);

    backdrop-filter:blur(10px);

    z-index:500;
}

.popup-overlay.show{
    display:flex;
    animation:fadeIn .3s ease;
}

@keyframes fadeIn{
    from{
        opacity:0;
    }
    to{
        opacity:1;
    }
}

.popup{
    width:min(90%,500px);

    padding:45px 30px;

    border-radius:30px;

    background:
        linear-gradient(
            145deg,
            #081827,
            #04101d
        );

    border:1px solid rgba(0,191,255,.25);

    text-align:center;

    box-shadow:
        0 30px 100px rgba(0,0,0,.7),
        0 0 50px rgba(0,191,255,.1);

    animation:popupIn .4s cubic-bezier(.2,.8,.2,1);
}

@keyframes popupIn{
    from{
        transform:scale(.8) translateY(30px);
        opacity:0;
    }
    to{
        transform:scale(1) translateY(0);
        opacity:1;
    }
}

.popup-icon{
    font-size:55px;
    margin-bottom:20px;
}

.popup h2{
    font-size:32px;
}

.popup p{
    margin:18px 0;
    color:#a4bfcc;
    line-height:1.8;
}

.close-btn{
    padding:12px 25px;
    border-radius:30px;

    background:rgba(255,255,255,.08);
    color:#fff;

    border:1px solid rgba(255,255,255,.12);
}


/* =========================
   HEART ANIMATION
========================= */

.heart{
    position:fixed;
    pointer-events:none;
    font-size:20px;
    animation:heartFloat 4s linear forwards;
    z-index:300;
}

@keyframes heartFloat{

    0%{
        transform:translateY(0) scale(.5);
        opacity:0;
    }

    15%{
        opacity:1;
    }

    100%{
        transform:translateY(-300px) translateX(var(--move))
        rotate(25deg) scale(1.3);
        opacity:0;
    }
}


/* =========================
   REVEAL ANIMATION
========================= */

.reveal{
    opacity:0;
    transform:translateY(40px);
    transition:1s ease;
}

.reveal.active{
    opacity:1;
    transform:translateY(0);
}


/* =========================
   MOBILE
========================= */

/* =========================
   RESPONSIVE DESIGN
   DESKTOP → TABLET → MOBILE
========================= */

/* Prevent every element from creating horizontal overflow */
html,
body{
    width:100%;
    max-width:100%;
    overflow-x:hidden;
}

img{
    max-width:100%;
}

button,
a{
    -webkit-tap-highlight-color:transparent;
}

/* Tablets */
@media (max-width:900px){

    .navbar{
        width:calc(100% - 30px);
        padding:12px 18px;
    }

    .nav-links{
        gap:3px;
    }

    .nav-links a{
        padding:8px 10px;
        font-size:13px;
    }

    .hero{
        padding-left:20px;
        padding-right:20px;
    }

    .memory-wrapper{
        gap:35px;
    }

    .photo-area{
        width:min(320px, 42vw);
        height:min(430px, 56vw);
    }

    .memory-text{
        max-width:500px;
    }

    .message-box,
    .special-card{
        width:100%;
    }
}

/* Mobile */
@media (max-width:700px){

    body{
        font-size:15px;
    }

    .navbar{
        top:10px;
        width:calc(100% - 24px);
        padding:11px 14px;
        border-radius:22px;
    }

    .logo{
        font-size:15px;
        white-space:nowrap;
    }

    .nav-links{
        display:none;
    }

    .hero{
        min-height:100svh;
        padding:105px 16px 75px;
    }

    .hero-content{
        width:100%;
        max-width:100%;
    }

    .badge{
        max-width:100%;
        padding:8px 13px;
        font-size:11px;
        line-height:1.4;
        text-align:center;
    }

    .hero h1{
        font-size:clamp(34px, 11vw, 52px);
        line-height:1.08;
        overflow-wrap:anywhere;
    }

    .hero h1 span{
        margin-top:4px;
    }

    .subtitle{
        margin-top:16px;
        font-size:15px;
        line-height:1.7;
        letter-spacing:.3px;
    }

    .hero-buttons{
        width:100%;
        margin-top:28px;
        flex-direction:column;
        align-items:stretch;
        gap:12px;
    }

    .primary-btn,
    .secondary-btn{
        width:100%;
        min-height:50px;
        padding:13px 18px;
        font-size:14px;
    }

    .scroll-down{
        bottom:18px;
        font-size:9px;
        letter-spacing:1.5px;
    }

    section{
        width:100%;
        padding:70px 14px;
    }

    .section-heading{
        margin-bottom:32px;
    }

    .section-heading .small-title{
        font-size:10px;
        letter-spacing:2px;
    }

    .section-heading h2{
        font-size:clamp(27px, 8vw, 38px);
        line-height:1.15;
    }

    .section-heading p{
        font-size:13px;
        line-height:1.6;
        padding:0 5px;
    }

    .memory-wrapper{
        width:100%;
        flex-direction:column;
        gap:35px;
    }

    .photo-area{
        width:min(82vw, 300px);
        height:min(108vw, 395px);
        margin:auto;
    }

    .slider{
        border-radius:22px;
    }

    .photo-label{
        left:16px;
        bottom:16px;
    }

    .photo-label small{
        font-size:10px;
    }

    .photo-label h3{
        font-size:17px;
    }

    .slider-controls{
        flex-wrap:wrap;
        max-width:280px;
        margin:16px auto 0;
        gap:8px;
    }

    .dot{
        flex:0 0 auto;
    }

    .memory-text{
        width:100%;
        max-width:100%;
        text-align:center;
    }

    .memory-text h3{
        font-size:24px;
        line-height:1.25;
        margin-bottom:14px;
    }

    .memory-text p{
        font-size:14px;
        line-height:1.8;
    }

    .memory-points{
        margin-top:20px;
    }

    .point{
        justify-content:flex-start;
        text-align:left;
        gap:10px;
        margin:11px 0;
        font-size:14px;
    }

    .point-icon{
        width:32px;
        height:32px;
        min-width:32px;
    }

    .message-container{
        width:100%;
    }

    .message-box{
        width:100%;
        padding:30px 18px;
        border-radius:22px;
    }

    .quote{
        font-size:45px;
    }

    #typingText{
        margin-top:18px;
        font-size:15px;
        line-height:1.85;
        overflow-wrap:anywhere;
    }

    .cursor{
        height:16px;
    }

    .special-card{
        width:100%;
        padding:38px 18px;
        border-radius:22px;
    }

    .special-icon{
        font-size:42px;
    }

    .special-card h2{
        font-size:25px;
        line-height:1.25;
    }

    .special-card p{
        font-size:14px;
        line-height:1.8;
        margin:13px auto 22px;
    }

    footer{
        padding:32px 15px;
    }

    footer p{
        font-size:11px;
        line-height:1.7;
    }

    .music-control{
        width:50px;
        height:50px;
        right:14px;
        bottom:14px;
        font-size:18px;
    }

    .popup-overlay{
        padding:14px;
    }

    .popup{
        width:100%;
        max-width:420px;
        max-height:88svh;
        overflow-y:auto;
        padding:32px 20px;
        border-radius:24px;
    }

    .popup-icon{
        font-size:45px;
        margin-bottom:12px;
    }

    .popup h2{
        font-size:25px;
        line-height:1.25;
    }

    .popup p{
        margin:14px 0;
        font-size:14px;
        line-height:1.8;
        overflow-wrap:anywhere;
    }

    .close-btn{
        width:100%;
        min-height:46px;
    }

    .heart{
        font-size:16px;
    }

    /* Disable desktop-only 3D mouse effect on touch devices */
    .slider{
        transform:none !important;
    }
}

/* Very small phones */
@media (max-width:380px){

    .navbar{
        width:calc(100% - 18px);
        padding:10px 12px;
    }

    .logo{
        font-size:13px;
    }

    .hero{
        padding-left:12px;
        padding-right:12px;
    }

    section{
        padding-left:10px;
        padding-right:10px;
    }

    .photo-area{
        width:88vw;
        height:118vw;
    }

    .message-box,
    .special-card{
        padding-left:15px;
        padding-right:15px;
    }

    #typingText{
        font-size:14px;
    }
}

/* Landscape phones */
@media (max-height:500px) and (orientation:landscape){

    .hero{
        min-height:620px;
        padding-top:90px;
    }

    .scroll-down{
        display:none;
    }

    .popup{
        max-height:90vh;
    }
}

/* Respect devices that prefer less animation */
@media (prefers-reduced-motion:reduce){

    *,
    *::before,
    *::after{
        animation-duration:.01ms !important;
        animation-iteration-count:1 !important;
        scroll-behavior:auto !important;
        transition-duration:.01ms !important;
    }
}

</style>
</head>


<body>

<!-- BACKGROUND -->
<div class="stars"></div>
<div class="particles" id="particles"></div>


<!-- =========================
     NAVBAR
========================= -->

<nav class="navbar">

    <div class="logo">
        For Our <span>Brother ❤️</span>
    </div>

    <div class="nav-links">
        <a href="#home">Home</a>
        <a href="#memories">Memories</a>
        <a href="#message">Message</a>
        <a href="#special">Special</a>
    </div>

</nav>



<!-- =========================
     HERO
========================= -->

<section class="hero" id="home">

    <div class="hero-content">

        <div class="badge">
            <span></span>
            A Little Something From Your Sister
        </div>

        <h1>
            Best Brother
            <span>& Forever Protector 💪❤️</span>
        </h1>

        <p class="subtitle">
            This little corner of the internet is
            <strong>only for my Bhaji.</strong>
        </p>

        <div class="hero-buttons">

            <button class="primary-btn"
                    onclick="toggleMusic()">
                🎵 Play Our Song
            </button>

            <button class="secondary-btn"
                    onclick="showPopup()">
                💌 A Request From Me
            </button>

        </div>

    </div>

    <div class="scroll-down">
        SCROLL TO EXPLORE
    </div>

</section>



<!-- =========================
     MEMORIES
========================= -->

<section id="memories" class="reveal">

    <div class="section-heading">

        <div class="small-title">
            Our Moments
        </div>

        <h2>
           Our Memories📸
        </h2>

        <p>
            Some moments are too precious to be forgotten.
        </p>

    </div>


    <div class="memory-wrapper">

        <!-- PHOTO -->

        <div>

            <div class="photo-area">

                <div class="slider" id="photoCard">

                    <img
                        id="sliderImg"
                        src="resourses/photo1.jpeg"
                        alt="Our Memory"
                    >

                    <div class="photo-label">

                        <small>
                            OUR MOMENT ❤️
                        </small>

                        <h3>
                            Forever Together ❤️
                        </h3>

                    </div>

                </div>

            </div>


            <div class="slider-controls">

                <span class="dot active"
                      onclick="changePhoto(0)">
                </span>

                <span class="dot"
                      onclick="changePhoto(1)">
                </span>

                <span class="dot"
                      onclick="changePhoto(2)">
                </span>

                <span class="dot"
                      onclick="changePhoto(3)">
                </span>
                <span class="dot"
                      onclick="changePhoto(4)">
                </span>
                <span class="dot"
                      onclick="changePhoto(5)">
                </span>
                <span class="dot"
                      onclick="changePhoto(6)">
                </span>
                <span class="dot"
                      onclick="changePhoto(7)">
                </span>
                <span class="dot"
                      onclick="changePhoto(8)">
                </span>
                <span class="dot"
                      onclick="changePhoto(9)">
                </span>

            </div>

        </div>


        <!-- TEXT -->

        <div class="memory-text">

            <h3>
                More Than Just A Brother ❤️
            </h3>

            <p>
                Life becomes a little easier when you know
                there is someone standing behind you no matter
                what happens.
            </p>

            <div class="memory-points">

                <div class="point">
                    <div class="point-icon">🛡️</div>
                    Always My Protector
                </div>

                <div class="point">
                    <div class="point-icon">😂</div>
                    My Permanent Annoyance
                </div>

                <div class="point">
                    <div class="point-icon">❤️</div>
                    My Forever Support
                </div>

                <div class="point">
                    <div class="point-icon">💪</div>
                    My Strongest Bhaji
                </div>

            </div>

        </div>

    </div>

</section>



<!-- =========================
     MESSAGE
========================= -->

<section id="message" class="reveal">

    <div class="section-heading">

        <div class="small-title">
            From My Heart
        </div>

        <h2>
            A Message For You 💌
        </h2>

    </div>


    <div class="message-container">

        <div class="message-box">

            <div class="quote">
                “
            </div>

            <p id="typingText"></p>

            <span class="cursor"></span>

        </div>

    </div>

</section>



<!-- =========================
     SPECIAL SECTION
========================= -->

<section id="special" class="reveal">

    <div class="special-card">

        <div class="special-icon">
            🫶
        </div>

        <h2>
            One Little Request, Bhaji...
        </h2>

        <p>
            I know you are possessive, you scold me,
            irritate me and sometimes act like my second dad 😂
            but honestly, I wouldn't exchange you for anyone.
        </p>

        <button
            class="primary-btn"
            onclick="showPopup()">
            ❤️ Open My Request
        </button>

    </div>

</section>



<!-- =========================
     FOOTER
========================= -->

<footer>

    <p>
        Made with <span class="footer-heart">❤️</span>
        especially for
        <strong>My Bhaji</strong>
    </p>

    <p style="margin-top:8px;">
        No matter where life takes us,
        you will always be my brother & protector. 💙
    </p>

</footer>



<!-- =========================
     MUSIC BUTTON
========================= -->

<button
    class="music-control"
    id="musicButton"
    onclick="toggleMusic()"
    title="Play Music">

    🎵

</button>


<!-- =========================
     POPUP
========================= -->

<div
    class="popup-overlay"
    id="popupOverlay"
    onclick="outsideClose(event)"
>

    <div class="popup">

        <div class="popup-icon">
            💙
        </div>

        <h2>
            My Request To You
        </h2>

        <p>
            Bro, bas hamesha edan hi mere te neetu di  naal rhi. ❤️
saanu hamesha protect karda rhi, sadi care karde rehna,
Te haan… thoda jeha ghatt possessive hoya kar  😂❤️
Tusi sirf sada brother nahi, sada support system aa🫶🏻 and please mere naal har gll share krya krr .

Bas tu idda hi rhi mere naal te neetu di naal,
chahe kush v ho jaave, saadi bonding kade na badle. 🥺❤️
Rabb tainu hamesha khush rakhe,
and offcourse mai tainu tang tain krna hi a 😂🫂❤️

            <br><br>
            You will always be my hero,
            our protector and our whole world.
        </p>

        <button
            class="close-btn"
            onclick="closePopup()">

            Close ❤️

        </button>

    </div>

</div>



<!-- =========================
     AUDIO
========================= -->

<audio
    id="music"
    src="song.mp3"
    preload="auto">
</audio>



<script>

/* =========================
   MUSIC
========================= */

const music = document.getElementById("music");
const musicButton = document.getElementById("musicButton");

let isPlaying = false;

function toggleMusic(){

    if(!isPlaying){

        music.play()
        .then(()=>{

            isPlaying = true;

            musicButton.innerHTML = "⏸️";
            musicButton.classList.add("playing");

        })
        .catch(()=>{

            alert(
                "Please make sure song.mp3 is available in the same folder."
            );

        });

    }else{

        music.pause();

        isPlaying = false;

        musicButton.innerHTML = "🎵";
        musicButton.classList.remove("playing");

    }

}


/* When song finishes */

music.addEventListener("ended",()=>{

    isPlaying = false;

    musicButton.innerHTML = "🎵";
    musicButton.classList.remove("playing");

});



/* =========================
   POPUP
========================= */

function showPopup(){

    document
        .getElementById("popupOverlay")
        .classList.add("show");

}

function closePopup(){

    document
        .getElementById("popupOverlay")
        .classList.remove("show");

}

function outsideClose(e){

    if(e.target.id === "popupOverlay"){

        closePopup();

    }

}


/* ESC KEY */

document.addEventListener("keydown",(e)=>{

    if(e.key === "Escape"){

        closePopup();

    }

});



/* =========================
   PHOTO SLIDER
========================= */

const photos = [

    "resourses/photo1.jpeg",
    "resourses/photo2.jpeg",
    "resourses/photo3.jpeg",
    "resourses/photo4.jpeg",
    "resourses/photo5.jpeg",
    "resourses/photo6.jpeg",
    "resourses/photo7.jpeg",
    "resourses/photo8.jpeg",
    "resourses/photo9.jpeg",
    "resourses/photo10.jpeg",

];

let index = 0;

const sliderImg =
    document.getElementById("sliderImg");

const dots =
    document.querySelectorAll(".dot");


function changePhoto(newIndex){

    index = newIndex;

    sliderImg.style.opacity = "0";

    setTimeout(()=>{

        sliderImg.src = photos[index];

        sliderImg.style.opacity = "1";

    },250);

    dots.forEach((dot,i)=>{

        dot.classList.toggle(
            "active",
            i === index
        );

    });

}


/* Auto Slider */

setInterval(()=>{

    index = (index + 1) % photos.length;

    changePhoto(index);

},4000);



/* =========================
   3D PHOTO EFFECT
========================= */

const card =
    document.getElementById("photoCard");


card.addEventListener("mousemove",(e)=>{

    const rect =
        card.getBoundingClientRect();

    const x =
        e.clientX - rect.left;

    const y =
        e.clientY - rect.top;

    const rotateY =
        ((x / rect.width) - .5) * 18;

    const rotateX =
        ((y / rect.height) - .5) * -18;

    card.style.transform =
        `perspective(1200px)
         rotateX(${rotateX}deg)
         rotateY(${rotateY}deg)
         translateY(-5px)`;

});


card.addEventListener("mouseleave",()=>{

    card.style.transform =
        "perspective(1200px) rotateX(0deg) rotateY(0deg)";

});

/* =========================
   MOBILE SWIPE SUPPORT
========================= */

let touchStartX = 0;
let touchEndX = 0;

card.addEventListener("touchstart",(e)=>{
    touchStartX = e.changedTouches[0].screenX;
},{passive:true});

card.addEventListener("touchend",(e)=>{
    touchEndX = e.changedTouches[0].screenX;

    const swipeDistance = touchEndX - touchStartX;

    if(Math.abs(swipeDistance) > 45){

        if(swipeDistance < 0){
            changePhoto((index + 1) % photos.length);
        }else{
            changePhoto((index - 1 + photos.length) % photos.length);
        }

    }
},{passive:true});




/* =========================
   TYPING EFFECT
========================= */

const text =
"You are our possessive brother, but also the best brother in the world. Thank you for always protecting me, caring for me, irritating me, supporting me,fighting with us and somehow always being there when I need you. You are my strength, my support, my forever protector and one of the most important people in my life. No matter how much we fight or argue, you will always be my Bhaji and I will always love you. 💙❤️";

let i = 0;

const typingElement =
    document.getElementById("typingText");


function typeWriter(){

    if(i < text.length){

        typingElement.innerHTML +=
            text.charAt(i);

        i++;

        setTimeout(
            typeWriter,
            35
        );

    }

}


/* Start typing when section appears */

let typingStarted = false;

const messageSection =
    document.getElementById("message");

const typingObserver =
    new IntersectionObserver((entries)=>{

        entries.forEach(entry=>{

            if(
                entry.isIntersecting &&
                !typingStarted
            ){

                typingStarted = true;

                typeWriter();

            }

        });

    },{
        threshold:.3
    });

typingObserver.observe(messageSection);



/* =========================
   SCROLL REVEAL
========================= */

const revealElements =
    document.querySelectorAll(".reveal");


const revealObserver =
    new IntersectionObserver((entries)=>{

        entries.forEach(entry=>{

            if(entry.isIntersecting){

                entry.target.classList.add("active");

            }

        });

    },{
        threshold:.12
    });


revealElements.forEach(element=>{

    revealObserver.observe(element);

});



/* =========================
   FLOATING PARTICLES
========================= */

const particleContainer =
    document.getElementById("particles");


for(let i=0;i<35;i++){

    const particle =
        document.createElement("div");

    particle.className = "particle";

    particle.style.left =
        Math.random()*100 + "%";

    particle.style.animationDuration =
        (8 + Math.random()*15) + "s";

    particle.style.animationDelay =
        Math.random()*10 + "s";

    particle.style.opacity =
        Math.random();

    particleContainer.appendChild(particle);

}



/* =========================
   FLOATING HEARTS
========================= */

setInterval(()=>{

    if(Math.random() > .65){

        createHeart();

    }

},1200);


function createHeart(){

    const heart =
        document.createElement("div");

    heart.className = "heart";

    const hearts = [
        "❤️",
        "💙",
        "🤍",
        "💫",
        "💪",
        "✨"
    ];

    heart.innerHTML =
        hearts[
            Math.floor(
                Math.random()*hearts.length
            )
        ];

    heart.style.left =
        Math.random()*100 + "vw";

    heart.style.bottom =
        "-20px";

    heart.style.setProperty(
        "--move",
        (Math.random()*160-80) + "px"
    );

    heart.style.fontSize =
        (14 + Math.random()*15) + "px";

    document.body.appendChild(heart);

    setTimeout(()=>{

        heart.remove();

    },4000);

}



/* =========================
   BUTTON HEART EFFECT
========================= */

document.querySelectorAll("button")
.forEach(button=>{

    button.addEventListener("click",()=>{

        for(let i=0;i<4;i++){

            setTimeout(
                createHeart,
                i*100
            );

        }

    });

});

</script>

</body>
</html>