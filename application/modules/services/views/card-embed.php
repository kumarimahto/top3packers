<?php
// Lightweight card embed (scoped) — safe to include inside other views
?>

<style>
    .embed-card-main { 
        max-width: 420px; 
        margin: 0 auto; 
    }

    .embed-custom-card { 
        background: #fff; 
        border-radius: 20px; 
        overflow: hidden; 
        border: 1px solid rgba(0,0,0,0.04); 
        box-shadow: 0 18px 45px rgba(0,0,0,0.08);
        transition: 0.3s;
    }

    .embed-custom-card:hover{
        transform: translateY(-6px);
        box-shadow: 0 25px 60px rgba(0,0,0,0.12);
    }

    .embed-card-top { 
        background: linear-gradient(135deg,#D62828,#ff4d4d); 
        height:120px; 
        position:relative; 
        display:flex; 
        align-items:flex-end; 
        justify-content:center;
    }

    .embed-profile { 
        width:75px; 
        height:75px; 
        background:#FFD700; 
        border-radius:50%; 
        border:6px solid #fff; 
        position:absolute; 
        bottom:-35px; 
        display:flex; 
        align-items:center; 
        justify-content:center; 
        font-size:1.6rem; 
        color:#1a1a1a;
        box-shadow:0 8px 18px rgba(0,0,0,0.15);
    }

    .embed-card-body { 
        padding:60px 24px 28px 24px; 
        text-align:center;
    }

    .embed-title { 
        font-weight:800; 
        color:#1a1a1a; 
        margin-bottom:8px;
        font-size:1.4rem;
    }

    .embed-desc { 
        color:#5f6c72; 
        font-size:0.96rem; 
        margin-bottom:20px;
        line-height:1.6;
    }

    .embed-call { 
        background:#f8f9fa; 
        border-left:5px solid #FFD700; 
        padding:14px; 
        border-radius:12px; 
        margin-bottom:18px;
    }

    .embed-btn { 
        background: linear-gradient(135deg,#D62828,#ff4d4d);
        color:#fff; 
        border-radius:50px; 
        padding:13px 22px; 
        border:none; 
        font-weight:700; 
        width:100%;
        transition:0.3s;
    }

    .embed-btn:hover{
        transform:scale(1.04);
        box-shadow:0 10px 25px rgba(214,40,40,0.35);
    }

    .embed-stats { 
        display:flex; 
        justify-content:space-between; 
        margin-top:20px; 
        padding-top:16px; 
        border-top:1px solid #eee;
        gap:10px;
    }

    .embed-stats .stat { 
        text-align:center; 
        font-weight:700; 
        color:#1a1a1a;
        font-size:0.9rem;
    }

    .trust-line{
        margin-top:12px;
        font-size:0.85rem;
        color:#6c757d;
    }

    @media (max-width:991.98px){ 
        .embed-card-main { max-width:100%; } 
    }
</style>

<div class="embed-card-main">
    <div class="embed-custom-card">
        
        <div class="embed-card-top">
            <div class="embed-profile">
                <i class="bi bi-headset"></i>
            </div>
        </div>

        <div class="embed-card-body">

            <div class="embed-title">Get an Instant Moving Quote</div>

            <div class="embed-desc">
                Connect with our vehicle relocation experts for safe, fast, and reliable transport services. 
                Request your free quote today and enjoy hassle-free doorstep pickup, real-time tracking, 
                and fully insured delivery across India.
            </div>

            <div class="embed-call">
                <div class="small text-muted">Talk to Our Experts</div>
                <a href="<?= isset($phonehtml) ? $phonehtml : $this->comp['phonehtml'] ?>" 
                   class="h5 d-block" 
                   style="color:#D62828; font-weight:800; text-decoration:none;">
                   <?= isset($phone) ? $phone : $this->comp['phone'] ?>
                </a>
            </div>

            <button class="embed-btn">
                Get Free Quote Now
            </button>

            <div class="embed-stats">
                <div class="stat">
                    100% Insured<br>
                    <small class="text-muted">Secure Transport</small>
                </div>

                <div class="stat">
                    Live Tracking<br>
                    <small class="text-muted">Stay Updated</small>
                </div>

                <div class="stat">
                    Doorstep Pickup<br>
                    <small class="text-muted">Pan India</small>
                </div>
            </div>

            <div class="trust-line">
                ⭐ Trusted by thousands for safe vehicle relocation
            </div>

        </div>
    </div>
</div>
