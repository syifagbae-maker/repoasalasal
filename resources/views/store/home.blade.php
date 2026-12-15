<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f8dce9">
    <title>VELORA — Beauty, Care & Confidence</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;500;600;700;800;900&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root{
            --pink:#d9438e;--pink-deep:#c52e7d;--pink-mid:#e879ad;--pink-light:#f9dce9;
            --pink-pale:#fff2f7;--rose:#f4c9dc;--ink:#302630;--muted:#786b75;
            --line:#f0dce6;--white:#fff;--shadow:0 8px 26px rgba(113,58,88,.08);
        }
        *{box-sizing:border-box;margin:0;padding:0}
        html{scroll-behavior:smooth}
        body{
            font-family:'Nunito Sans',sans-serif;color:var(--ink);
            background:
              radial-gradient(ellipse at 5% 14%,rgba(255,211,231,.75),transparent 28%),
              radial-gradient(ellipse at 95% 38%,rgba(242,220,238,.72),transparent 30%),
              linear-gradient(180deg,#fff5f9 0%,#fbedf4 46%,#fff5f9 100%);
            background-attachment:fixed;font-size:14px;
        }
        a{text-decoration:none;color:inherit}button,input{font:inherit}button{cursor:pointer}
        .announcement{height:34px;display:flex;justify-content:center;align-items:center;gap:23px;background:linear-gradient(90deg,#df8bad,#e9a3bd,#d984aa);color:#fff;font-size:11px;font-weight:800;letter-spacing:.35px}
        .announcement span{white-space:nowrap}
        .site-header{position:sticky;top:0;z-index:50;background:rgba(255,250,253,.96);backdrop-filter:blur(14px);box-shadow:0 4px 18px rgba(94,49,73,.06);border-bottom:1px solid #f2e2ea}
        .header-main{max-width:1460px;margin:auto;min-height:78px;padding:12px 34px;display:grid;grid-template-columns:240px minmax(260px,1fr) auto;align-items:center;gap:34px}
        .logo{font-family:'Playfair Display',serif;font-size:36px;letter-spacing:2px;color:#c93681;font-weight:700;line-height:1}
        .logo small{display:block;text-align:center;font-family:'Nunito Sans',sans-serif;font-size:8px;letter-spacing:4px;color:#a66b89;font-weight:800;margin-top:5px}
        .search{position:relative}
        .search input{width:100%;height:44px;border:1px solid #edcada;border-radius:28px;background:#fff;padding:0 48px 0 20px;font-size:14px;color:#594b55;outline:none;box-shadow:0 2px 7px rgba(119,68,94,.035)}
        .search input:focus{border-color:#df81ad;box-shadow:0 0 0 3px rgba(217,67,142,.09)}
        .search input::placeholder{color:#a497a0}
        .search button{position:absolute;right:8px;top:6px;width:32px;height:32px;border:0;background:transparent;color:var(--pink);font-size:20px}
        .header-actions{display:flex;align-items:center;gap:23px;font-size:13px;font-weight:800;white-space:nowrap}
        .header-actions a{display:flex;align-items:center;gap:7px;transition:.2s}
        .header-actions a:hover{color:var(--pink)}
        .header-logout{display:inline-flex;align-items:center}
        .header-logout button{border:0;background:transparent;color:#9b5278;font-size:13px;font-weight:800;cursor:pointer}
        .header-logout button:hover{color:var(--pink)}
        .action-icon{font-size:23px;line-height:1;color:#c93681}
        .cart-count{display:inline-flex;align-items:center;justify-content:center;min-width:17px;height:17px;border-radius:50%;background:var(--pink);color:#fff;font-size:10px;margin-left:-9px;margin-top:-15px}
        .main-nav{background:#fff9fc;border-top:1px solid #f7eaf0}
        .nav-inner{max-width:1460px;margin:auto;padding:0 34px;min-height:47px;display:flex;justify-content:center;align-items:center;gap:clamp(18px,3vw,43px);overflow-x:auto}
        .nav-inner a{font-size:13px;font-weight:800;white-space:nowrap;color:#3e333c;padding:15px 0;position:relative}
        .nav-inner a:after{content:"";position:absolute;left:0;right:100%;bottom:8px;height:2px;background:var(--pink);transition:.2s}
        .nav-inner a:hover,.nav-inner a.active{color:var(--pink)}
        .nav-inner a:hover:after{right:0}
        .hero-wrap{max-width:1500px;margin:0 auto;padding:0 22px}
        .hero{height:360px;margin-top:0;position:relative;overflow:hidden;background:#f8dce9;box-shadow:0 10px 28px rgba(126,62,93,.12)}
        .hero-image{position:absolute;inset:0;background-image:linear-gradient(90deg,rgba(255,226,239,.96) 0%,rgba(255,229,241,.83) 37%,rgba(255,226,239,.05) 69%),url('https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=1800&q=90');background-position:center, right 44%;background-size:cover}
        .hero-content{position:relative;z-index:2;max-width:610px;padding:64px 0 40px 9%}
        .hero-brand{font-size:17px;letter-spacing:2px;color:#45333f;font-weight:900;margin-bottom:12px}
        .hero-kicker{font-size:12px;letter-spacing:2px;text-transform:uppercase;color:#a84d7e;font-weight:900;margin-bottom:10px}
        .hero h1{font-size:43px;line-height:1.12;color:#bd246f;font-weight:900;max-width:570px;margin-bottom:15px}
        .hero p{font-size:16px;line-height:1.55;color:#453741;max-width:420px;margin-bottom:23px;font-weight:700}
        .shop-btn{display:inline-flex;align-items:center;gap:12px;background:linear-gradient(100deg,#df3e8b,#c62c7b);color:#fff;padding:13px 29px;border-radius:28px;font-size:13px;font-weight:900;letter-spacing:.5px;box-shadow:0 6px 15px rgba(202,48,124,.2);transition:.2s}
        .shop-btn:hover{transform:translateY(-2px);box-shadow:0 9px 20px rgba(202,48,124,.28)}
        .hero-badge{position:absolute;right:15%;top:45px;width:105px;height:105px;border:2px solid white;border-radius:50%;background:rgba(217,67,142,.9);color:#fff;display:flex;align-items:center;justify-content:center;text-align:center;font-size:16px;line-height:1.15;font-weight:900;box-shadow:0 0 0 4px rgba(217,67,142,.18)}
        .hero-dots{position:absolute;bottom:16px;left:50%;display:flex;gap:9px;transform:translateX(-50%)}
        .hero-dots i{width:9px;height:9px;border-radius:50%;background:#fff;box-shadow:0 1px 4px #a65d81}
        .hero-dots i:first-child{background:#d93688}
        .service-bar{max-width:1410px;margin:16px auto 0;padding:16px 25px;background:rgba(255,239,247,.9);border:1px solid #f5dce8;border-radius:13px;display:grid;grid-template-columns:repeat(4,1fr);gap:15px}
        .service{display:flex;align-items:center;justify-content:center;gap:13px}
        .service-icon{font-size:28px;color:#d93688}
        .service strong{display:block;font-size:14px;font-weight:900;color:#382c36}
        .service small{display:block;font-size:11px;color:#766873;font-weight:700}
        .page-section{max-width:1410px;margin:35px auto 0;padding:0 25px}
        .category-row{display:grid;grid-template-columns:repeat(10,minmax(0,1fr));gap:14px}
        .category-item{text-align:center;min-width:0}
        .category-circle{width:86px;height:86px;margin:0 auto 8px;border-radius:50%;overflow:hidden;background:linear-gradient(145deg,#ffe5f0,#f4ccdf);display:flex;align-items:center;justify-content:center;border:1px solid #f6d9e7;box-shadow:0 5px 13px rgba(134,69,103,.07);transition:.2s}
        .category-circle img{width:100%;height:100%;object-fit:cover;mix-blend-mode:multiply}
        .category-circle span{font-size:30px;color:#d34b91}
        .category-item:hover .category-circle{transform:translateY(-4px);box-shadow:0 9px 18px rgba(134,69,103,.13)}
        .category-item h3{font-size:13px;line-height:1.25;font-weight:900;color:#3e303a}
        .promo-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-top:34px}
        .promo-card{height:145px;position:relative;overflow:hidden;border-radius:14px;padding:22px 25px;display:flex;align-items:center;box-shadow:0 6px 18px rgba(126,68,98,.07);background:#f3d9ed}
        .promo-card:after{content:"";position:absolute;right:-8px;top:-20px;width:53%;height:145%;background-size:cover;background-position:center;opacity:.88;mask-image:linear-gradient(90deg,transparent,#000 30%)}
        .promo-card.one{background:linear-gradient(105deg,#eadcf2,#f8eaf7)}
        .promo-card.one:after{background-image:url('https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=700&q=85')}
        .promo-card.two{background:linear-gradient(105deg,#f6e3dc,#fff0e8)}
        .promo-card.two:after{background-image:url('https://images.unsplash.com/photo-1601049541289-9b1b7bbbfe19?auto=format&fit=crop&w=700&q=85')}
        .promo-card.three{background:linear-gradient(105deg,#f8d9e8,#fcebf3)}
        .promo-card.three:after{background-image:url('https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=700&q=85')}
        .promo-copy{position:relative;z-index:2;max-width:62%}
        .promo-brand{font-family:'Playfair Display',serif;font-size:24px;color:#66516d;margin-bottom:4px}
        .promo-copy p{font-size:13px;color:#584655;font-weight:800;line-height:1.3}
        .promo-copy strong{display:block;font-size:30px;line-height:1;color:#d02f80;margin-top:5px;font-weight:900}
        .promo-copy small{font-size:10px;color:#6d5968;font-weight:800}
        .section-heading{display:flex;justify-content:space-between;align-items:end;margin-bottom:17px}
        .section-eyebrow{font-size:10px;letter-spacing:2px;text-transform:uppercase;color:#c34b88;font-weight:900;margin-bottom:4px}
        .section-heading h2{font-size:27px;line-height:1.2;font-weight:900;color:#342934}
        .see-all{font-size:13px;color:#c72e7d;font-weight:900}
        .see-all:hover{text-decoration:underline}
        .products{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:14px}
        .product-card{position:relative;min-width:0;background:#fff;border:1px solid #f0dfe7;border-radius:12px;overflow:hidden;box-shadow:0 4px 15px rgba(106,60,86,.045);transition:.22s}
        .product-card:hover{transform:translateY(-4px);box-shadow:0 12px 25px rgba(106,60,86,.12);border-color:#e9b8d0}
        .product-visual{height:220px;position:relative;padding:9px;background:linear-gradient(145deg,#fff8fb,#f8eaf1);display:flex;align-items:center;justify-content:center}
        .product-visual img{width:100%;height:100%;object-fit:contain;mix-blend-mode:multiply;transition:.3s}
        .product-card:hover .product-visual img{transform:scale(1.045)}
        .product-badge{position:absolute;top:11px;left:10px;background:#d83c88;color:#fff;border-radius:20px;padding:5px 9px;font-size:9px;font-weight:900;letter-spacing:.3px}
        .wishlist-heart{position:absolute;top:9px;right:11px;border:0;background:rgba(255,255,255,.9);color:#d7438d;width:29px;height:29px;border-radius:50%;font-size:19px;line-height:1}
        .product-info{padding:12px 13px 14px}
        .product-brand{font-size:10px;color:#a25c80;text-transform:uppercase;letter-spacing:.7px;font-weight:900;margin-bottom:5px}
        .product-name{font-size:13px;font-weight:800;line-height:1.4;color:#3c303a;min-height:37px}
        .rating{font-size:11px;color:#e4a52f;margin-top:7px}.rating span{color:#91848d;margin-left:3px}
        .price-line{display:flex;align-items:center;gap:6px;flex-wrap:wrap;margin-top:8px}
        .price{font-size:15px;font-weight:900;color:#302630}
        .old-price{font-size:10px;color:#a99da5;text-decoration:line-through}
        .product-cta{display:block;text-align:center;margin-top:11px;border:1px solid #d95a9b;color:#c63883;border-radius:6px;padding:8px 6px;font-size:10px;font-weight:900;transition:.2s}
        .product-cta:hover{background:#d9438e;color:#fff}
        .wide-promo{margin-top:36px;border-radius:16px;min-height:165px;padding:30px 45px;background:linear-gradient(100deg,#f4d7e7,#f9e9f1 55%,#f0dff0);display:flex;align-items:center;justify-content:space-between;gap:20px;overflow:hidden;position:relative;border:1px solid #efd3e2}
        .wide-promo:after{content:"";position:absolute;right:8%;top:-65px;width:250px;height:250px;border-radius:50%;background:radial-gradient(circle,#fff8fc 0 22%,#edbad3 23% 45%,transparent 46%);opacity:.8}
        .wide-promo-copy{position:relative;z-index:2}
        .wide-promo h2{font-family:'Playfair Display',serif;font-size:30px;color:#a63e78;margin:5px 0}
        .wide-promo p{font-size:13px;color:#6e5968;font-weight:700}
        .wide-promo .shop-btn{position:relative;z-index:3}
        .brand-list{display:grid;grid-template-columns:repeat(6,1fr);gap:12px}
        .brand-pill{padding:19px 8px;text-align:center;border:1px solid #efd8e4;border-radius:10px;background:linear-gradient(145deg,#fffafd,#f9eaf2);font-size:13px;font-weight:900;color:#89516f;letter-spacing:.4px}
        .newsletter{max-width:1410px;margin:45px auto 0;padding:0 25px}
        .newsletter-inner{padding:30px 35px;border-radius:15px;background:linear-gradient(105deg,#f8dce9,#fff0f6);display:flex;align-items:center;justify-content:space-between;gap:20px}
        .newsletter h2{font-size:23px;color:#a63e78;font-weight:900}
        .newsletter p{font-size:12px;color:#755f6d;margin-top:4px}
        .newsletter-note{font-size:11px;color:#8a7180;font-weight:700}
        .footer{margin-top:50px;background:linear-gradient(115deg,#55394e,#493244 65%,#65435a);color:#fff;padding:45px 25px 22px}
        .footer-inner{max-width:1360px;margin:auto;display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:38px}
        .footer-logo{font-family:'Playfair Display',serif;font-size:28px;letter-spacing:2px;color:#ffb9d8;margin-bottom:12px}
        .footer h4{font-size:13px;margin-bottom:12px;color:#fff;font-weight:900}
        .footer p,.footer a{font-size:12px;line-height:2;color:#e5d4df}
        .footer a:hover{color:#ffb9d8}
        .copyright{max-width:1360px;margin:28px auto 0;padding-top:17px;border-top:1px solid rgba(255,255,255,.17);font-size:10px;color:#c9b7c3}
        .popup-backdrop{position:fixed;inset:0;z-index:100;display:none;align-items:center;justify-content:center;padding:18px;background:rgba(47,27,40,.48)}
        .popup-backdrop.show{display:flex}
        .popup{position:relative;width:min(540px,100%);min-height:265px;border-radius:18px;overflow:hidden;background:linear-gradient(120deg,#f6d5e5,#fff4f9 72%);box-shadow:0 20px 60px rgba(39,19,32,.25);display:flex;align-items:center}
        .popup-copy{position:relative;z-index:2;padding:34px;max-width:360px}
        .popup-copy small{font-size:10px;letter-spacing:2px;color:#c34b88;font-weight:900;text-transform:uppercase}
        .popup-copy h2{font-family:'Playfair Display',serif;font-size:31px;line-height:1.15;color:#6e3556;margin:10px 0}
        .popup-copy p{font-size:13px;color:#715c69;line-height:1.6;margin-bottom:18px}
        .popup-art{position:absolute;right:-15px;bottom:-30px;width:43%;height:115%;background:linear-gradient(145deg,rgba(239,151,190,.3),rgba(213,76,145,.7)),url('https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=700&q=85') center/cover;clip-path:ellipse(72% 70% at 72% 60%)}
        .popup-close{position:absolute;right:12px;top:10px;z-index:4;border:0;background:#fff;color:#a94b7c;border-radius:50%;width:30px;height:30px;font-size:19px}
        @media(max-width:1050px){
            .header-main{grid-template-columns:190px 1fr auto;gap:18px;padding:12px 22px}
            .logo{font-size:31px}.header-actions{gap:14px}.header-actions .action-label{display:none}
            .category-row{grid-template-columns:repeat(5,1fr);row-gap:18px}
            .products{grid-template-columns:repeat(4,minmax(0,1fr))}
            .nav-inner{justify-content:flex-start}
        }
        @media(max-width:720px){
            .announcement{gap:10px;font-size:9px;overflow:hidden}.announcement span:nth-child(n+3){display:none}
            .header-main{grid-template-columns:1fr auto;gap:12px;padding:12px 15px}
            .logo{font-size:29px}.search{grid-column:1/-1;grid-row:2}
            .header-actions{grid-column:2;grid-row:1;gap:12px}
            .main-nav .nav-inner{padding:0 15px;gap:22px;min-height:43px}
            .nav-inner a{font-size:12px}
            .hero-wrap{padding:0}.hero{height:310px}
            .hero-image{background-image:linear-gradient(90deg,rgba(255,226,239,.97),rgba(255,226,239,.76) 55%,rgba(255,226,239,.1)),url('https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=1100&q=85');background-position:center,right center}
            .hero-content{padding:48px 25px;max-width:78%}.hero h1{font-size:32px}.hero p{font-size:13px}
            .hero-badge{right:5%;top:25px;width:75px;height:75px;font-size:12px}
            .service-bar{margin:12px 12px 0;padding:13px 8px;grid-template-columns:repeat(2,1fr);gap:13px}
            .service{justify-content:flex-start;padding-left:8px}.service-icon{font-size:23px}.service strong{font-size:12px}.service small{font-size:10px}
            .page-section{padding:0 14px;margin-top:28px}
            .category-row{grid-template-columns:repeat(5,minmax(0,1fr));gap:14px 7px}
            .category-circle{width:58px;height:58px}.category-item h3{font-size:10px}
            .promo-grid{grid-template-columns:1fr;gap:10px;margin-top:24px}
            .promo-card{height:115px}
            .section-heading h2{font-size:23px}
            .products{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
            .product-visual{height:175px}.product-info{padding:10px}.product-name{font-size:12px;min-height:35px}
            .price{font-size:13px}
            .wide-promo{padding:25px 22px;display:block}.wide-promo h2{font-size:25px}.wide-promo .shop-btn{margin-top:16px}
            .brand-list{grid-template-columns:repeat(3,1fr)}
            .newsletter-inner{padding:23px;display:block}.newsletter h2{font-size:20px}.newsletter-note{display:block;margin-top:12px}
            .footer-inner{grid-template-columns:1fr 1fr;gap:25px}
        }
        @media(max-width:420px){
            .hero{height:290px}.hero-content{padding:40px 20px;max-width:83%}.hero h1{font-size:28px}.hero-brand{font-size:14px}
            .category-circle{width:52px;height:52px}
            .product-visual{height:155px}
            .footer-inner{grid-template-columns:1fr}
            .popup-copy{padding:27px;max-width:78%}.popup-copy h2{font-size:25px}.popup-art{width:35%}
        }

        /* VELORA refresh: clean white storefront + vivid beauty-pink accents */
        body{background:#fff;font-size:14px;color:#29232a}
        .announcement{height:38px;background:#fff3f7;color:#d93678;font-size:12px}
        .site-header{background:#fff;box-shadow:0 2px 12px rgba(50,25,40,.07);border-bottom:1px solid #f3e9ee}
        .header-main{max-width:1320px;min-height:76px;grid-template-columns:220px minmax(260px,1fr) auto;gap:28px}
        .logo{color:#30242e;font-size:35px}
        .logo small{color:#ad7a91}
        .search input{border-radius:5px;background:#fff;height:43px;border-color:#e8e1e5}
        .search button{color:#777}
        .header-actions{gap:20px}
        .main-nav{background:#fff;border-top:0}
        .nav-inner{max-width:1320px;min-height:52px;gap:clamp(18px,2.6vw,36px)}
        .nav-inner a{padding:15px 0;color:#332c32}
        .nav-inner a:after{background:#e72e78}
        .hero-wrap{max-width:1320px;padding:0 22px}
        .hero{height:300px;margin-top:12px;border-radius:4px;box-shadow:none}
        .hero-image{background-image:linear-gradient(90deg,rgba(255,235,243,.95),rgba(255,235,243,.7) 40%,rgba(255,235,243,.04) 72%),url('https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=1800&q=90')}
        .hero h1{color:#c92269}
        .service-bar{background:#fff;border:1px solid #f1e6eb;border-radius:6px;box-shadow:0 3px 14px rgba(50,25,40,.04)}
        .page-section{max-width:1320px}
        .category-circle{border-radius:50%;background:#fff0f5}
        .promo-card{border-radius:6px}
        .section-heading h2{font-size:25px}
        .products{grid-template-columns:repeat(5,minmax(0,1fr));gap:16px}
        .product-card{border:1px solid #eee7eb;border-radius:7px;box-shadow:0 2px 9px rgba(30,20,28,.05)}
        .product-visual{height:235px;background:#fff;padding:12px}
        .product-badge{background:#e72e78;border-radius:2px}
        .wishlist-heart{border:1px solid #eee;border-radius:50%}
        .product-cta{background:#fff;border-color:#e32d76;color:#d32670;border-radius:4px}
        .product-cta:hover{background:#e32d76}
        .flash-sale{max-width:1320px;margin:28px auto 0;padding:0 22px}
        .flash-top{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px}
        .flash-title{font-size:27px;font-weight:900;color:#30242e}
        .flash-title span{color:#e72e78}
        .flash-timer{background:#e72e78;color:#fff;border-radius:4px;padding:8px 13px;font-size:13px;font-weight:900}
        .flash-track{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:14px;background:linear-gradient(110deg,#9b1763,#d52b82 55%,#9e1a68);padding:18px;border-radius:5px}
        .flash-track .product-card{border:0}
        .flash-track .product-visual{height:190px}
        .flash-track .product-info{padding:10px}
        .flash-track .product-cta{font-size:10px}
        .flash-tag{position:absolute;top:0;left:0;background:#e72e78;color:#fff;padding:5px 8px;font-size:10px;font-weight:900;z-index:2}
        .wide-promo{border-radius:7px}
        .brand-pill{border-radius:5px;background:#fff;border-color:#eee1e8}
        .newsletter-inner{border-radius:7px}
        .footer{background:#342630}
        @media(max-width:1050px){
            .header-main{grid-template-columns:180px 1fr auto;gap:15px}
            .flash-track{grid-template-columns:repeat(3,minmax(0,1fr))}
        }
        @media(max-width:720px){
            .announcement{font-size:9px;gap:9px}
            .header-main{grid-template-columns:1fr auto}
            .hero-wrap{padding:0}.hero{height:270px}
            .hero-content{padding:40px 22px;max-width:78%}
            .flash-sale{padding:0 12px}
            .flash-track{grid-template-columns:repeat(2,minmax(0,1fr));padding:10px;gap:9px}
            .flash-track .product-visual{height:155px}
            .products{grid-template-columns:repeat(2,minmax(0,1fr))}
            .product-visual{height:180px}
        }


        /* Final alignment and spacing refinements */
        .header-main,.nav-inner,.hero-wrap,.service-bar,.page-section,.flash-sale,.newsletter-inner,.footer-inner{
            width:100%;
        }
        .header-main{max-width:1320px;padding-left:28px;padding-right:28px}
        .nav-inner{max-width:1320px;padding-left:28px;padding-right:28px}
        .hero-wrap{max-width:1320px;padding:0 28px}
        .hero{height:315px;border-radius:8px;overflow:hidden}
        .hero-content{padding-top:68px;padding-left:7%;max-width:650px}
        .hero h1{font-family:'Playfair Display',serif;font-size:clamp(34px,3.5vw,48px);max-width:540px}
        .hero p{max-width:440px}
        .hero-badge{right:9%;top:38px;width:92px;height:92px;font-size:13px}
        .service-bar,.page-section,.flash-sale,.newsletter{max-width:1320px;padding-left:28px;padding-right:28px}
        .service-bar{margin-top:18px;border-radius:8px}
        .page-section{margin-top:38px}
        .category-row{grid-template-columns:repeat(10,minmax(0,1fr));align-items:start;justify-items:center;gap:16px}
        .category-item{width:100%;max-width:112px}
        .category-circle{width:78px;height:78px}
        .promo-grid{gap:18px;margin-top:38px}
        .promo-card{height:150px;border-radius:8px}
        .section-heading{min-height:42px;margin-bottom:18px}
        .products{grid-template-columns:repeat(auto-fit,minmax(205px,230px));justify-content:center;align-items:stretch;gap:18px}
        .product-card{width:100%;border-radius:8px}
        .product-visual{height:215px;padding:12px;background:#fff}
        .product-info{min-height:150px;display:flex;flex-direction:column}
        .product-name{min-height:38px}
        .price-line{margin-top:auto;padding-top:9px}
        .product-cta{margin-top:12px;padding:9px 8px;font-size:11px}
        .flash-sale{margin-top:36px}
        .flash-top{margin-bottom:16px}
        .flash-title{font-size:25px}
        .flash-track{grid-template-columns:repeat(auto-fit,minmax(195px,220px));justify-content:center;gap:16px;padding:20px;border-radius:8px}
        .flash-track .product-visual{height:180px}
        .flash-track .product-info{min-height:142px}
        .brand-list{grid-template-columns:repeat(auto-fit,minmax(150px,1fr));justify-items:stretch;gap:14px}
        .brand-pill{min-height:58px;display:flex;align-items:center;justify-content:center}
        .wide-promo{min-height:170px;border-radius:8px}
        .newsletter-inner{max-width:1264px;margin:auto;border-radius:8px}
        .footer-inner{max-width:1264px}
        .cart-count{min-width:16px;height:16px;font-size:9px}
        .action-icon{font-size:20px}
        @media(max-width:1050px){
            .header-main{padding-left:20px;padding-right:20px}
            .hero-wrap,.service-bar,.page-section,.flash-sale,.newsletter{padding-left:20px;padding-right:20px}
            .category-row{grid-template-columns:repeat(5,minmax(0,1fr))}
            .products{grid-template-columns:repeat(auto-fit,minmax(190px,220px))}
            .flash-track{grid-template-columns:repeat(auto-fit,minmax(180px,210px))}
        }
        @media(max-width:720px){
            .hero-wrap{padding:0}.hero{height:270px;border-radius:0}
            .hero-content{padding:38px 20px;max-width:82%}
            .hero h1{font-size:31px}
            .hero-badge{width:68px;height:68px;font-size:10px;right:5%;top:20px}
            .service-bar,.page-section,.flash-sale,.newsletter{padding-left:14px;padding-right:14px}
            .category-row{grid-template-columns:repeat(5,minmax(0,1fr));gap:16px 8px}
            .category-circle{width:58px;height:58px}
            .promo-grid{grid-template-columns:1fr}
            .products{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
            .product-visual{height:165px}
            .product-info{min-height:145px;padding:10px}
            .flash-track{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;padding:10px}
            .flash-track .product-visual{height:150px}
            .brand-list{grid-template-columns:repeat(2,minmax(0,1fr))}
        }


        /* Hero carousel: 3 clickable slides */
        .hero-carousel{position:relative;isolation:isolate;background:#f8dce9}
        .hero-slide{position:absolute;inset:0;opacity:0;visibility:hidden;transition:opacity .55s ease;pointer-events:none}
        .hero-slide.active{opacity:1;visibility:visible;pointer-events:auto;z-index:1}
        .hero-slide .hero-image{position:absolute;inset:0;background-image:linear-gradient(90deg,rgba(255,235,243,.96) 0%,rgba(255,229,241,.82) 39%,rgba(255,226,239,.04) 74%),var(--hero-photo);background-size:cover;background-position:center,right 45%}
        .hero-slide .hero-content{position:relative;z-index:2}
        .hero-arrow{position:absolute;z-index:5;top:50%;transform:translateY(-50%);width:38px;height:38px;border:1px solid rgba(255,255,255,.85);border-radius:50%;background:rgba(255,255,255,.88);color:#cf2d78;font-size:27px;line-height:1;box-shadow:0 3px 12px rgba(70,30,50,.12)}
        .hero-arrow.prev{left:16px}.hero-arrow.next{right:16px}
        .hero-dots{z-index:6;left:50%;bottom:15px;display:flex;gap:8px}
        .hero-dots button{width:9px;height:9px;border:0;border-radius:50%;background:rgba(255,255,255,.85);box-shadow:0 1px 5px #8c5571;padding:0}
        .hero-dots button.active{width:24px;border-radius:8px;background:#d93688}
        /* Product shelves align from the left, with consistent card sizing */
        .products{grid-template-columns:repeat(5,minmax(0,1fr));justify-content:start;align-items:stretch}
        .product-card{min-width:0}
        .product-info{display:flex;flex-direction:column;min-height:148px}
        .product-cta{margin-top:auto}
        .demo-product{position:relative}
        .demo-product .product-badge{background:#8e7b88}
        .demo-note{display:block;margin-top:5px;color:#9a8993;font-size:9px;font-weight:700}
        @media(max-width:1050px){.products{grid-template-columns:repeat(4,minmax(0,1fr))}}
        @media(max-width:720px){.products{grid-template-columns:repeat(2,minmax(0,1fr))}.hero-arrow{width:31px;height:31px;font-size:22px}.hero-arrow.prev{left:8px}.hero-arrow.next{right:8px}}


        /* Rich lower-page editorial sections */
        .flash-sale{margin-top:40px}
        .flash-track{grid-template-columns:repeat(5,minmax(0,1fr));align-items:stretch;justify-content:stretch;gap:15px;padding:20px}
        .flash-track .product-card{min-width:0}
        .flash-track .product-info{min-height:155px;display:flex;flex-direction:column}
        .flash-track .price-line{margin-top:auto;padding-top:8px}
        .demo-note{display:block;margin-top:7px;color:#a28c98;font-size:9px;line-height:1.4}
        .demo-cta{display:block;text-align:center;margin-top:10px;border:1px solid #efc8d9;border-radius:4px;padding:8px;color:#bd7896;background:#fff7fa;font-size:10px;font-weight:900}
        .velora-benefits{margin-top:52px}
        .benefit-heading{text-align:center;margin-bottom:23px}
        .benefit-heading h2{font:700 30px 'Playfair Display',serif;color:#392b35;margin:5px 0 7px}
        .benefit-heading p{font-size:13px;color:#8a7882}
        .benefit-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px}
        .benefit-card{min-height:170px;text-align:center;padding:24px 18px;background:linear-gradient(145deg,#fff,#fff4f8);border:1px solid #f1dfe8;border-radius:10px;box-shadow:0 5px 18px rgba(112,59,87,.045)}
        .benefit-card>span{display:grid;place-items:center;width:42px;height:42px;margin:0 auto 12px;border-radius:50%;background:#fbe1ec;color:#d33b83;font-size:22px}
        .benefit-card h3{font-size:14px;color:#493542;margin-bottom:7px}
        .benefit-card p{font-size:11px;line-height:1.65;color:#8a7882}
        .beauty-editorial{display:grid;grid-template-columns:1fr 1fr;min-height:280px;margin-top:45px;border-radius:12px;overflow:hidden;background:#f9e4ed;border:1px solid #f1d8e4}
        .editorial-image{min-height:280px;background:url('https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=1000&q=88') center/cover}
        .editorial-copy{padding:40px 42px;display:flex;flex-direction:column;align-items:flex-start;justify-content:center}
        .editorial-copy h2{font:700 30px/1.2 'Playfair Display',serif;color:#873b63;margin:7px 0 12px;max-width:440px}
        .editorial-copy p{font-size:13px;line-height:1.8;color:#765e6d;max-width:450px;margin-bottom:20px}
        .popup-backdrop{backdrop-filter:blur(5px);background:rgba(48,25,40,.58)}
        .popup.popup-wide{width:min(760px,100%);min-height:0;display:block;padding:35px;background:linear-gradient(135deg,#fff8fb,#f8dce9 55%,#f2c5dc);border:1px solid rgba(255,255,255,.8);border-radius:22px}
        .popup-head{text-align:center;padding:6px 25px 20px}
        .popup-kicker{font-size:10px;letter-spacing:3px;font-weight:900;color:#c03b7d}
        .popup-head h2{font:700 34px 'Playfair Display',serif;color:#713653;margin:9px 0}
        .popup-head p{font-size:13px;color:#826b79}
        .popup-offers{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px}
        .popup-offer{min-height:155px;border-radius:13px;padding:18px 15px;display:flex;flex-direction:column;justify-content:flex-end;color:#fff;position:relative;overflow:hidden;box-shadow:0 8px 18px rgba(116,48,83,.12)}
        .popup-offer:before{content:"";position:absolute;inset:0;opacity:.96;z-index:0}
        .offer-one:before{background:linear-gradient(145deg,rgba(177,35,104,.42),rgba(130,24,83,.93)),url('https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=500&q=80') center/cover}
        .offer-two:before{background:linear-gradient(145deg,rgba(209,93,139,.25),rgba(158,53,105,.9)),url('https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=500&q=80') center/cover}
        .offer-three:before{background:linear-gradient(145deg,rgba(179,116,151,.28),rgba(105,67,113,.9)),url('https://images.unsplash.com/photo-1601049541289-9b1b7bbbfe19?auto=format&fit=crop&w=500&q=80') center/cover}
        .popup-offer>*{position:relative;z-index:1}
        .popup-offer .offer-icon{font-size:22px;margin-bottom:auto}
        .popup-offer small{font-size:8px;letter-spacing:1.3px;font-weight:900;margin:14px 0 5px}
        .popup-offer strong{font:700 18px 'Playfair Display',serif}
        .popup-offer>span:last-child{font-size:10px;margin-top:4px;color:#fff0f6}
        .popup-main-cta{display:flex;justify-content:center;align-items:center;gap:10px;width:max-content;margin:23px auto 0;padding:13px 28px;border-radius:30px;background:linear-gradient(100deg,#e63d8c,#c72c78);color:#fff;font-size:12px;font-weight:900;box-shadow:0 7px 17px rgba(199,44,120,.22)}
        .popup-footnote{text-align:center;color:#a77b91;font-size:9px;letter-spacing:2px;font-weight:900;margin-top:15px}
        .popup-close{background:#fff;box-shadow:0 2px 9px rgba(90,40,65,.1)}
        @media(max-width:1050px){.flash-track{grid-template-columns:repeat(4,minmax(0,1fr))}.benefit-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
        @media(max-width:720px){
            .flash-track{grid-template-columns:repeat(2,minmax(0,1fr));padding:11px;gap:10px}
            .benefit-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
            .benefit-card{padding:18px 12px;min-height:155px}
            .benefit-heading h2{font-size:24px}
            .beauty-editorial{grid-template-columns:1fr}
            .editorial-image{min-height:180px}
            .editorial-copy{padding:25px}
            .editorial-copy h2{font-size:25px}
            .popup.popup-wide{padding:27px 17px 22px}
            .popup-head{padding:8px 15px 17px}
            .popup-head h2{font-size:26px}
            .popup-offers{gap:8px}
            .popup-offer{min-height:135px;padding:12px 10px}
            .popup-offer strong{font-size:15px}
            .popup-offer small{font-size:7px}
        }


        .newsletter{margin-top:48px;margin-bottom:0}
        .newsletter-inner{position:relative;overflow:hidden;min-height:126px;padding:30px 36px;background:linear-gradient(105deg,#f7d7e5 0%,#fff0f6 52%,#f9e2ed 100%);border:1px solid #f0d4e1;box-shadow:0 7px 22px rgba(126,62,93,.06)}
        .newsletter-inner:after{content:"✧";position:absolute;right:25%;top:-36px;font-size:145px;line-height:1;color:rgba(213,73,139,.09);pointer-events:none}
        .newsletter h2{font:700 25px 'Playfair Display',serif;color:#a63e78}
        .newsletter p{font-size:13px;line-height:1.6}
        .newsletter-note{position:relative;z-index:1;letter-spacing:1px}
        .footer{margin-top:42px}
        @media(max-width:720px){.newsletter-inner{padding:23px 20px;min-height:0}.newsletter h2{font-size:21px}.newsletter-inner:after{right:4%;font-size:100px}}



        /* VELORA CUSTOMER STOREFRONT — FINAL VISUAL POLISH */
        :root {
            --pink: #df3985;
            --pink-deep: #b91f69;
            --pink-light: #fff0f6;
            --ink: #30232d;
        }

        .announcement {
            min-height: 36px;
            height: auto;
            padding: 8px 14px;
            background: linear-gradient(90deg, #fce5ef, #fff5f9 50%, #fce5ef);
            color: #b82e70;
            font-size: 11px;
            letter-spacing: .45px;
        }

        .site-header {
            border-bottom: 1px solid #f1dce6;
            box-shadow: 0 7px 24px rgba(105, 43, 76, .075);
        }

        .header-main {
            min-height: 84px;
            grid-template-columns: 225px minmax(250px, 1fr) auto;
            gap: 30px;
        }

        .logo {
            color: #9e245c;
            letter-spacing: 2.5px;
            text-shadow: 0 3px 12px rgba(197, 46, 125, .08);
        }

        .search input {
            height: 46px;
            border: 1px solid #ead2df;
            border-radius: 30px;
            background: #fffafd;
            transition: .2s ease;
        }

        .search input:focus {
            background: #fff;
            border-color: #d9438e;
            box-shadow: 0 0 0 4px rgba(217, 67, 142, .09);
        }

        .header-actions {
            gap: 18px;
            font-size: 12px;
        }

        .header-actions a,
        .header-logout button {
            transition: .2s ease;
        }

        .header-actions a:hover,
        .header-logout button:hover {
            color: #d52f7c;
            transform: translateY(-1px);
        }

        .main-nav {
            background: linear-gradient(180deg, #fff, #fff9fc);
        }

        .nav-inner {
            min-height: 50px;
            gap: clamp(22px, 3.5vw, 48px);
        }

        .nav-inner a {
            padding: 15px 2px 14px;
            font-size: 13px;
            font-weight: 900;
        }

        .nav-inner a.active {
            color: #d52f7c;
        }

        .nav-inner a:after {
            height: 3px;
            border-radius: 5px;
            bottom: 6px;
        }

        .hero-wrap {
            padding-top: 8px;
        }

        .hero {
            height: 340px;
            border-radius: 16px;
            box-shadow: 0 15px 34px rgba(124, 45, 85, .12);
        }

        .hero-image {
            background-image:
                linear-gradient(90deg, rgba(255, 231, 241, .98) 0%, rgba(255, 232, 242, .84) 38%, rgba(255, 226, 239, .04) 76%),
                url('https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=1800&q=90');
        }

        .hero-slide .hero-image {
            background-image:
                linear-gradient(90deg, rgba(255, 231, 241, .98) 0%, rgba(255, 232, 242, .84) 38%, rgba(255, 226, 239, .04) 76%),
                var(--hero-photo);
        }

        .hero-content {
            padding-top: 69px;
        }

        .hero-brand {
            color: #4d3442;
            letter-spacing: 2.4px;
        }

        .hero h1 {
            color: #b92369;
            text-shadow: 0 3px 15px rgba(185, 35, 105, .07);
        }

        .hero-badge {
            background: linear-gradient(145deg, #eb6da7, #c92c79);
            box-shadow: 0 0 0 5px rgba(217, 67, 142, .13), 0 10px 25px rgba(143, 37, 89, .18);
        }

        .hero-arrow {
            width: 42px;
            height: 42px;
            font-weight: 900;
            transition: .2s ease;
        }

        .hero-arrow:hover {
            color: white;
            background: #d9438e;
            transform: translateY(-50%) scale(1.06);
        }

        .service-bar {
            margin-top: 19px;
            padding: 19px 24px;
            border-radius: 14px;
            background: linear-gradient(105deg, #fff, #fff5f9);
            box-shadow: 0 7px 22px rgba(112, 55, 86, .055);
        }

        .service {
            justify-content: flex-start;
            padding: 4px 12px;
        }

        .service-icon {
            display: grid;
            place-items: center;
            width: 43px;
            height: 43px;
            flex: 0 0 43px;
            border-radius: 13px;
            background: #fde6f0;
            color: #ca347d;
        }

        .service strong {
            font-size: 13px;
        }

        .page-section {
            margin-top: 43px;
        }

        .category-row {
            gap: 18px;
        }

        .category-circle {
            width: 88px;
            height: 88px;
            border: 3px solid #fff;
            box-shadow: 0 0 0 1px #f0cddd, 0 8px 18px rgba(122, 53, 88, .09);
        }

        .category-item:hover .category-circle {
            box-shadow: 0 0 0 2px #e88ab5, 0 12px 22px rgba(122, 53, 88, .14);
        }

        .category-item h3 {
            font-size: 12px;
            font-weight: 900;
        }

        .promo-card {
            height: 160px;
            border-radius: 14px;
            box-shadow: 0 9px 22px rgba(112, 55, 86, .08);
            transition: .25s ease;
        }

        .promo-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 27px rgba(112, 55, 86, .13);
        }

        .section-heading {
            align-items: center;
            margin-bottom: 20px;
        }

        .section-heading h2 {
            font-size: 27px;
            letter-spacing: -.4px;
        }

        .section-eyebrow {
            letter-spacing: 2.2px;
        }

        .product-card {
            border-radius: 13px;
            box-shadow: 0 6px 18px rgba(85, 46, 68, .055);
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 14px 28px rgba(85, 46, 68, .12);
        }

        .product-visual {
            background: linear-gradient(145deg, #fffafd, #fff0f6);
        }

        .product-badge {
            border-radius: 20px;
            padding: 6px 10px;
            box-shadow: 0 3px 8px rgba(140, 37, 87, .12);
        }

        .wishlist-heart {
            width: 34px;
            height: 34px;
            border: 1px solid #f3dce7;
            box-shadow: 0 3px 10px rgba(80, 40, 60, .07);
            transition: .2s ease;
        }

        .wishlist-heart:hover {
            background: #d9438e;
            color: #fff;
        }

        .product-info {
            padding: 14px;
        }

        .product-name {
            color: #332632;
            font-size: 13px;
            font-weight: 900;
        }

        .price {
            color: #b91f69;
        }

        .product-cta {
            border-radius: 22px;
            padding: 10px 8px;
            font-size: 11px;
        }

        .product-cta:hover {
            box-shadow: 0 5px 13px rgba(217, 67, 142, .18);
        }

        .flash-track {
            padding: 21px;
            border-radius: 15px;
            background: linear-gradient(115deg, #9f1c63 0%, #d62e83 54%, #a31d68 100%);
            box-shadow: 0 12px 27px rgba(151, 27, 95, .16);
        }

        .flash-title {
            font-size: 28px;
            letter-spacing: -.4px;
        }

        .flash-timer {
            border-radius: 24px;
            padding: 10px 17px;
            box-shadow: 0 5px 14px rgba(170, 31, 100, .16);
        }

        .wide-promo {
            border-radius: 15px;
            box-shadow: 0 8px 22px rgba(112, 55, 86, .06);
        }

        .brand-pill {
            border-radius: 12px;
            background: linear-gradient(145deg, #fff, #fff4f8);
            transition: .2s ease;
        }

        .brand-pill:hover {
            border-color: #e9a4c2;
            color: #c52e7d;
            transform: translateY(-3px);
        }

        .benefit-card {
            border-radius: 15px;
            transition: .2s ease;
        }

        .benefit-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 25px rgba(112, 55, 86, .1);
        }

        .beauty-editorial {
            border-radius: 17px;
            box-shadow: 0 10px 25px rgba(112, 55, 86, .08);
        }

        .newsletter-inner {
            border-radius: 15px;
            box-shadow: 0 8px 23px rgba(112, 55, 86, .07);
        }

        .footer {
            background: linear-gradient(120deg, #3e2a39, #593149 70%, #713c5b);
        }

        @media(max-width:1050px) {
            .header-main {
                grid-template-columns: 185px minmax(180px, 1fr) auto;
                gap: 17px;
            }
            .nav-inner { gap: 25px; }
            .hero { height: 315px; }
            .category-row { grid-template-columns: repeat(5, minmax(0, 1fr)); }
        }

        @media(max-width:720px) {
            .announcement { font-size: 9px; }
            .header-main { grid-template-columns: 1fr auto; }
            .nav-inner { gap: 23px; }
            .hero { height: 280px; border-radius: 0; }
            .hero-content { padding-top: 42px; }
            .service-bar { border-radius: 10px; }
            .service { padding-left: 4px; }
            .category-circle { width: 62px; height: 62px; }
            .section-heading h2 { font-size: 23px; }
            .flash-title { font-size: 21px; }
            .flash-track { border-radius: 10px; }
        }



        /* VELORA BRIGHT PINK EDITION — category, search, cards and editorial */
        :root {
            --pink: #ec2380;
            --pink-deep: #c51168;
            --pink-mid: #f04b9a;
            --pink-light: #ffe2ef;
            --pink-pale: #fff3f8;
            --ink: #291b25;
            --muted: #725d6b;
            --line: #f3c6dc;
            --shadow: 0 10px 28px rgba(177, 25, 100, .10);
        }

        body {
            color: #291b25;
            background:
                radial-gradient(ellipse at 4% 12%, rgba(255, 218, 236, .55), transparent 27%),
                radial-gradient(ellipse at 96% 48%, rgba(255, 226, 241, .48), transparent 28%),
                #fff;
        }

        .announcement {
            background: linear-gradient(90deg, #c91669, #ed368d 48%, #c91669);
            color: #fff;
            font-weight: 900;
        }

        .logo { color: #c51168; }
        .logo small { color: #bd4d83; }
        .action-icon { color: #d91c75; }
        .header-actions a:hover, .header-logout button:hover { color: #e51d7b; }

        /* Search button is now a visible pink action button */
        .search input {
            border: 1px solid #efb8d2;
            background: #fff9fc;
            border-radius: 28px;
            padding-right: 54px;
        }
        .search button {
            right: 6px;
            top: 5px;
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: linear-gradient(135deg, #f34b9c, #c9156a);
            color: #fff;
            font-size: 21px;
            font-weight: 900;
            box-shadow: 0 4px 10px rgba(201, 21, 106, .24);
            transition: .2s ease;
        }
        .search button:hover {
            background: linear-gradient(135deg, #c9156a, #9e0d51);
            transform: scale(1.06);
        }
        .search input:focus {
            border-color: #e52c83;
            box-shadow: 0 0 0 4px rgba(229, 44, 131, .12);
        }

        .nav-inner a { font-weight: 900; }
        .nav-inner a.active, .nav-inner a:hover { color: #d51670; }
        .nav-inner a:after { background: linear-gradient(90deg, #f34b9c, #bd0e62); }

        .hero {
            border: 1px solid #f4c3da;
            box-shadow: 0 16px 38px rgba(177, 25, 100, .14);
        }
        .hero h1 { color: #c51168; }
        .hero-kicker, .section-eyebrow { color: #c01868; }
        .shop-btn {
            background: linear-gradient(110deg, #f04498, #d41470 65%, #b90d61);
            box-shadow: 0 8px 20px rgba(197, 17, 104, .26);
        }
        .shop-btn:hover { box-shadow: 0 12px 25px rgba(197, 17, 104, .34); }

        /* Category strip follows the supplied reference: ten neat round tiles */
        #kategori { margin-top: 34px; }
        .category-row {
            grid-template-columns: repeat(10, minmax(0, 1fr));
            align-items: start;
            justify-items: center;
            gap: 12px;
        }
        .category-item {
            width: 100%;
            max-width: 124px;
            text-align: center;
        }
        .category-circle {
            width: clamp(64px, 6.2vw, 92px);
            height: clamp(64px, 6.2vw, 92px);
            margin: 0 auto 9px;
            border: 2px solid #f3c5da;
            background: linear-gradient(145deg, #fff, #ffeaf3);
            box-shadow: 0 0 0 4px #fff, 0 5px 17px rgba(190, 34, 111, .13);
            transition: transform .22s ease, box-shadow .22s ease;
        }
        .category-circle img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            mix-blend-mode: normal;
        }
        .category-circle span {
            color: #d21a72;
            font-size: clamp(23px, 2.1vw, 31px);
            font-weight: 900;
        }
        .category-item h3 {
            color: #34232e;
            font-size: clamp(10px, .9vw, 13px);
            line-height: 1.25;
            font-weight: 900;
        }
        .category-item:hover .category-circle {
            transform: translateY(-5px) scale(1.04);
            box-shadow: 0 0 0 4px #fff, 0 10px 23px rgba(190, 34, 111, .22);
        }

        .section-heading h2, .flash-title { color: #2e1d29; font-weight: 900; }
        .section-heading h2 span, .flash-title span { color: #d41470; }
        .see-all { color: #c51168; }

        .product-card {
            border: 1px solid #f0c9dc;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 7px 20px rgba(113, 43, 79, .075);
        }
        .product-visual {
            background: linear-gradient(145deg, #fffafd, #ffedf5);
        }
        .product-brand { color: #bd397b; }
        .product-name { color: #2d2029; font-weight: 900; }
        .price { color: #c51168; font-size: 16px; }
        .product-badge, .flash-tag {
            background: linear-gradient(110deg, #f04498, #c51168);
            color: #fff;
        }
        .product-cta {
            border: 0;
            color: #fff;
            background: linear-gradient(110deg, #ed3c91, #c51168);
            box-shadow: 0 5px 12px rgba(197, 17, 104, .16);
        }
        .product-cta:hover { background: linear-gradient(110deg, #c51168, #990d4e); }
        .wishlist-heart { color: #d41470; }

        .flash-track {
            background: linear-gradient(115deg, #a80f5a 0%, #e51c7b 52%, #b20e61 100%);
            box-shadow: 0 14px 30px rgba(172, 17, 91, .22);
        }
        .flash-timer {
            background: linear-gradient(110deg, #f04498, #c51168);
        }
        .promo-card.one { background: linear-gradient(110deg, #f4c7df, #ffeaf4); }
        .promo-card.two { background: linear-gradient(110deg, #f7d0dc, #fff0f2); }
        .promo-card.three { background: linear-gradient(110deg, #f3c6e0, #ffe8f2); }
        .promo-copy strong { color: #c51168; }

        .wide-promo {
            min-height: 190px;
            padding: 34px 42px;
            border: 1px solid #f1b8d2;
            border-radius: 17px;
            background: linear-gradient(105deg, #f8cfe2 0%, #ffe8f2 52%, #f4c9df 100%);
            box-shadow: 0 12px 28px rgba(177, 25, 100, .12);
        }
        .wide-promo .section-eyebrow {
            color: #b70f60;
            font-weight: 900;
            letter-spacing: 2.4px;
        }
        .wide-promo h2 {
            color: #b50e60;
            font-size: clamp(27px, 2.4vw, 36px);
            font-weight: 700;
        }
        .wide-promo p { color: #573747; font-weight: 800; }
        .wide-promo:after {
            background: radial-gradient(circle, #fff8fc 0 22%, #ed8db9 23% 45%, transparent 46%);
            opacity: .72;
        }

        .brand-pill {
            color: #9f1559;
            border-color: #f0bfd5;
            background: linear-gradient(145deg, #fff, #fff0f6);
            font-weight: 900;
        }
        .benefit-card {
            border-color: #f1c5d9;
            background: linear-gradient(145deg, #fff, #fff0f6);
        }
        .benefit-card>span {
            color: #fff;
            background: linear-gradient(145deg, #f04b9c, #bd1265);
            box-shadow: 0 5px 12px rgba(189, 18, 101, .2);
        }
        .benefit-card h3 { color: #3a2331; font-weight: 900; }
        .editorial-copy h2 { color: #b50e60; }
        .newsletter-inner {
            background: linear-gradient(105deg, #f6c8df, #ffeaf3 55%, #f5c7dd);
            border-color: #efb5d1;
        }
        .newsletter h2 { color: #b50e60; }
        .footer { background: linear-gradient(115deg, #3b2031, #65123f 70%, #8e1855); }

        @media(max-width:1050px) {
            .category-row { grid-template-columns: repeat(5, minmax(0, 1fr)); row-gap: 20px; }
            .category-circle { width: 78px; height: 78px; }
        }
        @media(max-width:720px) {
            .category-row { grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 18px 8px; }
            .category-circle { width: 60px; height: 60px; }
            .category-item h3 { font-size: 10px; }
            .wide-promo { min-height: 0; padding: 27px 22px; }
            .wide-promo h2 { font-size: 25px; }
        }


        /* VELORA FINAL — EXTRA BRIGHT PINK */
        :root {
            --pink: #ff1685;
            --pink-deep: #d90068;
            --pink-mid: #ff4da6;
            --pink-light: #ffe0ef;
            --pink-pale: #fff1f8;
        }
        .announcement {
            background: linear-gradient(90deg,#d90068 0%,#ff1685 48%,#d90068 100%);
            color:#fff;
            box-shadow:0 3px 12px rgba(217,0,104,.2);
        }
        .logo { color:#e60070; }
        .logo small { color:#d64b8d; }
        .action-icon { color:#ed0877; }
        .search input {
            border:2px solid #ffacd0;
            background:#fff7fb;
        }
        .search input:focus {
            border-color:#ff1685;
            box-shadow:0 0 0 4px rgba(255,22,133,.15),0 5px 18px rgba(255,22,133,.08);
        }
        .search button {
            background:linear-gradient(135deg,#ff4da6,#df006b);
            color:#fff;
            box-shadow:0 5px 13px rgba(217,0,104,.3);
        }
        .nav-inner a.active,.nav-inner a:hover { color:#e60070; }
        .nav-inner a:after { background:linear-gradient(90deg,#ff4da6,#d90068); }
        .hero {
            border:2px solid #ffc0dc;
            box-shadow:0 16px 40px rgba(217,0,104,.17);
        }
        .hero h1 { color:#d90068; text-shadow:0 3px 18px rgba(217,0,104,.14); }
        .hero-kicker,.section-eyebrow { color:#df006b; }
        .shop-btn,.product-cta {
            background:linear-gradient(110deg,#ff4da6 0%,#f20b7d 48%,#c90062 100%);
            color:#fff;
            box-shadow:0 7px 17px rgba(217,0,104,.23);
        }
        .shop-btn:hover,.product-cta:hover {
            background:linear-gradient(110deg,#e90070,#a90050);
            color:#fff;
            box-shadow:0 10px 22px rgba(217,0,104,.32);
        }
        .hero-badge {
            background:linear-gradient(145deg,#ff69b2,#e00070);
            box-shadow:0 0 0 5px rgba(255,22,133,.18),0 12px 28px rgba(217,0,104,.25);
        }
        .service-bar {
            border:1px solid #ffc2dc;
            background:linear-gradient(105deg,#fff,#fff0f7);
            box-shadow:0 8px 24px rgba(217,0,104,.08);
        }
        .service-icon {
            background:linear-gradient(145deg,#ff4da6,#d90068);
            color:#fff;
            box-shadow:0 5px 13px rgba(217,0,104,.2);
        }
        .category-circle {
            border:2px solid #ffacd0;
            background:linear-gradient(145deg,#fff,#ffe2f0);
            box-shadow:0 0 0 4px #fff,0 7px 20px rgba(217,0,104,.16);
        }
        .category-item:hover .category-circle {
            box-shadow:0 0 0 4px #fff,0 11px 25px rgba(217,0,104,.27);
        }
        .promo-card { border:1px solid #ffb7d5; }
        .promo-copy strong { color:#d90068; }
        .section-heading h2 { color:#30202a; }
        .see-all { color:#d90068; }
        .product-card {
            border:1px solid #ffc1dc;
            box-shadow:0 7px 20px rgba(217,0,104,.08);
        }
        .product-card:hover {
            border-color:#ff5aa8;
            box-shadow:0 14px 30px rgba(217,0,104,.17);
        }
        .product-visual {
            background:linear-gradient(145deg,#fff8fc,#ffeaf4);
        }
        .product-badge,.flash-tag {
            background:linear-gradient(110deg,#ff4da6,#d90068);
            box-shadow:0 4px 11px rgba(217,0,104,.2);
        }
        .product-brand { color:#d52b7d; }
        .price { color:#d90068; }
        .product-cta {
            border:0;
            border-radius:24px;
        }
        .wishlist-heart {
            color:#e60070;
            border-color:#ffc4dd;
        }
        .wishlist-heart:hover {
            color:#fff;
            background:#e60070;
        }
        .flash-track {
            background:linear-gradient(115deg,#a90050 0%,#ed0877 52%,#b9005c 100%);
            box-shadow:0 14px 32px rgba(217,0,104,.24);
        }
        .flash-timer {
            background:linear-gradient(110deg,#ff4da6,#c90062);
        }
        .wide-promo {
            border:1px solid #ffacd0;
            background:linear-gradient(105deg,#ffc6df 0%,#fff0f7 52%,#ffb8d7 100%);
            box-shadow:0 12px 30px rgba(217,0,104,.12);
        }
        .wide-promo h2,.newsletter h2 { color:#c90062; }
        .brand-pill {
            color:#b9005c;
            border-color:#ffc0dc;
            background:linear-gradient(145deg,#fff,#fff0f7);
        }
        .benefit-card {
            border-color:#ffc0dc;
            background:linear-gradient(145deg,#fff,#fff0f7);
        }
        .benefit-card>span {
            background:linear-gradient(145deg,#ff4da6,#d90068);
            color:#fff;
        }
        .beauty-editorial {
            border-color:#ffc0dc;
            background:linear-gradient(110deg,#ffe1ef,#fff5fa);
        }
        .editorial-copy h2 { color:#c90062; }
        .newsletter-inner {
            border:1px solid #ffacd0;
            background:linear-gradient(105deg,#ffc6df,#fff0f7 55%,#ffb8d7);
            box-shadow:0 10px 27px rgba(217,0,104,.12);
        }
        .footer {
            background:linear-gradient(115deg,#351426,#72113f 68%,#a20e58);
        }
        .popup.popup-wide {
            border:2px solid #ffacd0;
            box-shadow:0 22px 65px rgba(166,0,80,.3);
        }
        .popup-main-cta {
            background:linear-gradient(100deg,#ff4da6,#d90068);
        }
        @media(max-width:720px) {
            .hero { border-left:0;border-right:0; }
            .service-bar { border-color:#ffc0dc; }
            .product-card { box-shadow:0 5px 15px rgba(217,0,104,.08); }
        }

    </style>
</head>
<body>
    @auth
        @php
            $veloraUnreadNotifications = \Illuminate\Support\Facades\DB::table('notifications')
                ->where('user_id', Auth::id())
                ->where('is_read', 0)
                ->count();
        @endphp
        <a href="{{ route('notifications.index') }}" aria-label="Notifikasi"
           style="position:fixed;right:22px;bottom:24px;z-index:9998;width:54px;height:54px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#e978ad,#c83d87);color:white;font-size:23px;box-shadow:0 7px 22px rgba(160,55,110,.28);text-decoration:none;">
            ♧
            @if($veloraUnreadNotifications > 0)
                <span style="position:absolute;top:-4px;right:-4px;min-width:20px;height:20px;padding:0 5px;border-radius:20px;background:#6d3159;color:#fff;font:800 10px/20px Arial;text-align:center;">{{ $veloraUnreadNotifications > 99 ? '99+' : $veloraUnreadNotifications }}</span>
            @endif
        </a>
    @endauth

    @if(session('success') || session('error'))
        <div id="velora-notification"
             style="position:fixed;top:22px;right:22px;z-index:10000;max-width:min(420px,calc(100vw - 32px));padding:17px 21px;border-radius:13px;background:{{ session('success') ? '#f0fff5' : '#fff0f1' }};color:{{ session('success') ? '#247747' : '#bd3458' }};border:1px solid {{ session('success') ? '#b9e8c9' : '#f2c5ce' }};box-shadow:0 10px 30px rgba(70,30,55,.16);font-size:13px;font-weight:800;line-height:1.6;">
            {{ session('success') ?? session('error') }}
            <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup" style="float:right;margin-left:12px;border:0;background:transparent;color:inherit;font-size:18px;cursor:pointer;">×</button>
        </div>
        <script>
            setTimeout(() => {
                const notice = document.getElementById('velora-notification');
                if (notice) {
                    notice.style.transition = 'opacity .4s ease';
                    notice.style.opacity = '0';
                    setTimeout(() => notice.remove(), 400);
                }
            }, 6000);
        </script>
    @endif

    <div class="announcement">
        <span>✓ 100% Original</span><span>|</span>
        <span>♧ Gratis Ongkir Min. Belanja Rp199.000</span><span>|</span>
        <span>◇ Banyak Promo</span><span>|</span>
        <span>✧ Beauty Rewards</span>
    </div>

    <header class="site-header">
        <div class="header-main">
            <a href="{{ route('home') }}" class="logo">✦ VELORA<small>BEAUTY & CARE</small></a>
            <form class="search" action="{{ route('home') }}" method="GET">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk, brand, atau kategori...">
                <button type="submit" aria-label="Cari">⌕</button>
            </form>
            <div class="header-actions">
                @guest
                    <a href="{{ route('login') }}"><span class="action-icon">♙</span><span class="action-label">Masuk / Daftar</span></a>
                    <a href="{{ route('login') }}"><span class="action-icon">♡</span><span class="action-label">Wishlist</span></a>
                    <a href="{{ route('login') }}"><span class="action-icon">🛒</span><span class="action-label">Keranjang</span></a>
                @else
                    <a href="{{ route('home') }}"><span class="action-icon">♙</span><span class="action-label">{{ Auth::user()->name }}</span></a>
                    <a href="#featured"><span class="action-icon">♡</span><span class="action-label">Wishlist</span></a>
                    <a href="{{ route('cart.index') }}"><span class="action-icon">🛒</span><span class="action-label">Keranjang</span></a>
                    <form class="header-logout" action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit">Keluar</button>
                    </form>
                @endguest
            </div>
        </div>
        <nav class="main-nav">
            <div class="nav-inner">
                <a href="#brands">Brands</a>
                <a href="#kategori">Makeup</a>
                <a href="#kategori">Skincare</a>
                <a href="{{ route('haircare') }}">Haircare</a>
                <a href="{{ route('bodycare') }}">Bodycare</a>
                <a href="{{ route('bestsellers') }}">Best Sellers</a>
                <a href="/promo">Promo</a>
            </div>
        </nav>
    </header>

    <main>
        @php
            // Pencarian homepage: menyaring produk yang sudah dikirim oleh HomeController.
            $veloraSearchQuery = trim((string) request('search', ''));
            $veloraSearchResults = collect();

            if ($veloraSearchQuery !== '') {
                $veloraAvailableProducts = collect($featuredProducts ?? [])
                    ->concat(collect($newProducts ?? []))
                    ->filter()
                    ->unique('id');

                $veloraNeedle = mb_strtolower($veloraSearchQuery, 'UTF-8');

                $veloraSearchResults = $veloraAvailableProducts->filter(function ($product) use ($veloraNeedle) {
                    $fields = [
                        $product->name ?? '',
                        $product->brand_name ?? '',
                        $product->description ?? '',
                        data_get($product, 'category.name', ''),
                        data_get($product, 'category_name', ''),
                    ];

                    foreach ($fields as $field) {
                        if (mb_stripos((string) $field, $veloraNeedle, 0, 'UTF-8') !== false) {
                            return true;
                        }
                    }

                    return false;
                })->values();
            }
        @endphp


        @if($veloraSearchQuery !== '')
            <div id="velora-search-toast" role="status" aria-live="polite"
                 style="position:fixed;top:24px;left:50%;transform:translateX(-50%);z-index:99999;
                        width:min(92vw,460px);padding:15px 20px;border-radius:14px;
                        background:#4b1232;color:#fff;box-shadow:0 12px 35px rgba(50,10,30,.25);
                        display:flex;align-items:center;gap:12px;font-size:14px;">
                <span style="font-size:22px;">⌕</span>
                <span>
                    @if($veloraSearchResults->isNotEmpty())
                        Pencarian “{{ $veloraSearchQuery }}”: {{ $veloraSearchResults->count() }} produk ditemukan.
                    @else
                        Produk untuk “{{ $veloraSearchQuery }}” belum ditemukan. Coba kata kunci lain.
                    @endif
                </span>
                <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi"
                        style="margin-left:auto;border:0;background:transparent;color:#fff;font-size:22px;cursor:pointer;">×</button>
            </div>
            <script>
                window.setTimeout(function () {
                    const toast = document.getElementById('velora-search-toast');
                    if (toast) {
                        toast.style.transition = 'opacity .35s ease, transform .35s ease';
                        toast.style.opacity = '0';
                        toast.style.transform = 'translate(-50%, -12px)';
                        window.setTimeout(() => toast.remove(), 400);
                    }
                }, 4500);
            </script>
        @endif

        @php
            $heroSlides = [];
            if (isset($banners) && $banners->count()) {
                foreach ($banners->take(3) as $banner) {
                    $title = trim((string) $banner->title);
                    if ($title === '' || preg_match('/^banner\s*\d*$/i', $title)) {
                        $title = 'Your glow, your way.';
                    }
                    $heroSlides[] = [
                        'title' => $title,
                        'subtitle' => $banner->subtitle ?: 'Temukan beauty essentials pilihan untuk merawat dan mengekspresikan dirimu.',
                        'image' => asset('storage/'.$banner->image),
                        'link' => $banner->link ?: '#featured',
                        'kicker' => 'YOUR BEAUTY, YOUR WAY',
                    ];
                }
            }
            $fallbackSlides = [
                ['title'=>'Glow beautifully, every day.','subtitle'=>'Temukan skincare dan makeup favorit untuk menemani setiap versi terbaik dirimu.','image'=>'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=1800&q=90','link'=>'#featured','kicker'=>'DISCOVER YOUR GLOW'],
                ['title'=>'A little care, a lot of confidence.','subtitle'=>'Rawat dirimu dengan pilihan beauty essentials dari VELORA.','image'=>'https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=1800&q=90','link'=>'#kategori','kicker'=>'LOVE YOURSELF MORE'],
                ['title'=>'Find your beauty favorites.','subtitle'=>'Jelajahi koleksi skincare, makeup, haircare, dan banyak lagi.','image'=>'https://images.unsplash.com/photo-1601049541289-9b1b7bbbfe19?auto=format&fit=crop&w=1800&q=90','link'=>'#new','kicker'=>'BEAUTY STARTS HERE'],
            ];
            foreach ($fallbackSlides as $fallback) {
                if (count($heroSlides) >= 3) break;
                $heroSlides[] = $fallback;
            }
        @endphp

        @if($veloraSearchQuery !== '')
            <section class="page-section" style="max-width:1240px;margin:0 auto;padding:55px 5% 80px;">
                <div style="display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-bottom:28px;">
                    <div style="color:#a20d58;font-size:12px;font-weight:800;letter-spacing:3px;">PRODUK VELORA</div>
                    <a href="{{ route('home') }}" style="color:#8d174d;text-decoration:none;font-size:13px;font-weight:700;">← Kembali ke beranda</a>
                </div>

                @if($veloraSearchResults->isNotEmpty())
                    <div class="velora-search-grid">
                        @foreach($veloraSearchResults as $index => $product)
                            <article class="product-card velora-search-card" style="min-width:0;">
                                <div class="product-visual" style="position:relative;">
                                    @if(!empty($product->image))
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" loading="lazy">
                                    @else
                                        <img src="https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=650&q=88" alt="{{ $product->name }}" loading="lazy">
                                    @endif
                                    <button class="wishlist-heart" type="button" aria-label="Wishlist" onclick="window.location.href='{{ route('login') }}'">♡</button>
                                </div>
                                <div class="product-info">
                                    <div class="product-brand">{{ $product->brand_name ?? 'VELORA BEAUTY' }}</div>
                                    <div class="product-name">{{ $product->name }}</div>
                                    <div class="price-line">
                                        <span class="price">Rp {{ number_format($product->discount_price ?: $product->price,0,',','.') }}</span>
                                        @if($product->discount_price)
                                            <span class="old-price">Rp {{ number_format($product->price,0,',','.') }}</span>
                                        @endif
                                    </div>
                                    <a href="{{ route('products.show', $product->id) }}" class="product-cta">BELI SEKARANG</a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div style="text-align:center;padding:65px 20px;background:#fff7fb;border-radius:18px;color:#6b5260;">
                        <div style="font-size:42px;margin-bottom:12px;">⌕</div>
                        <h2 style="font-size:20px;color:#4b1232;margin:0 0 8px;">Produk belum ditemukan</h2>
                        <p style="margin:0 0 20px;">Coba gunakan kata kunci lain untuk menemukan produk yang kamu cari.</p>
                        <a href="{{ route('home') }}" style="display:inline-block;background:#8d174d;color:#fff;padding:11px 22px;border-radius:24px;text-decoration:none;font-weight:700;">Lihat semua produk</a>
                    </div>
                @endif
            </section>
        @else
        <div class="hero-wrap">
            <section class="hero hero-carousel" id="veloraHero">
                @foreach($heroSlides as $index => $slide)
                    <article class="hero-slide {{ $index === 0 ? 'active' : '' }}" data-slide="{{ $index }}" style="--hero-photo:url('{{ $slide['image'] }}')">
                        <div class="hero-image"></div>
                        <div class="hero-content">
                            <div class="hero-brand">VELORA BEAUTY PICKS</div>
                            <div class="hero-kicker">{{ $slide['kicker'] }}</div>
                            <h1>{{ $slide['title'] }}</h1>
                            <p>{{ $slide['subtitle'] }}</p>
                            <a class="shop-btn" href="{{ $slide['link'] }}">SHOP NOW <span>›</span></a>
                        </div>
                        <div class="hero-badge">BEAUTY<br>FAVORITES</div>
                    </article>
                @endforeach
                <button class="hero-arrow prev" type="button" aria-label="Banner sebelumnya">‹</button>
                <button class="hero-arrow next" type="button" aria-label="Banner berikutnya">›</button>
                <div class="hero-dots" aria-label="Pilih banner">
                    @foreach($heroSlides as $index => $slide)
                        <button type="button" class="{{ $index === 0 ? 'active' : '' }}" data-go-slide="{{ $index }}" aria-label="Banner {{ $index + 1 }}"></button>
                    @endforeach
                </div>
            </section>
        </div>

        <section class="service-bar" aria-label="Keunggulan VELORA">
            <div class="service"><span class="service-icon">♧</span><div><strong>100% Original</strong><small>Produk asli & resmi</small></div></div>
            <div class="service"><span class="service-icon">♧</span><div><strong>Gratis Ongkir</strong><small>Min. belanja Rp199.000</small></div></div>
            <div class="service"><span class="service-icon">◇</span><div><strong>Banyak Promo</strong><small>Temukan penawaran menarik</small></div></div>
            <div class="service"><span class="service-icon">♕</span><div><strong>Beauty Rewards</strong><small>Belanja makin menyenangkan</small></div></div>
        </section>


            @php
                $productPhotos = [
                    'photo-1608248543803-ba4f8c70ae0b','photo-1556229010-6c3f2c9ca5f8',
                    'photo-1598440947619-2c35fc9aa908','photo-1601049541289-9b1b7bbbfe19',
                    'photo-1608571423902-eed4a5ad8108','photo-1611930022073-b7a4ba5fcccd',
                    'photo-1571781926291-c477ebfd024b','photo-1596462502278-27bfdc403348',
                    'photo-1600185365483-26d7a4cc7519','photo-1612817288484-6f916006741a',
                    'photo-1556228720-195a672e8a03','photo-1570194065650-d99fb4bedf0a'
                ];
            @endphp

        <section class="flash-sale" id="flash-sale">
            <div class="flash-top">
                <div class="flash-title">⚡ <span>FLASH SALE</span> VELORA</div>
                <div class="flash-timer">PROMO HARI INI</div>
            </div>
            <div class="flash-track">
                @foreach($featuredProducts->take(5) as $index => $product)
                    <article class="product-card">
                        <div class="product-visual">
                            <span class="flash-tag">SPECIAL DEAL</span>
                            @if(!empty($product->image))
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" loading="lazy">
                            @else
                                <img src="https://images.unsplash.com/{{ $productPhotos[$index % count($productPhotos)] }}?auto=format&fit=crop&w=650&q=88" alt="{{ $product->name }}" loading="lazy">
                            @endif
                            <button class="wishlist-heart" type="button" aria-label="Wishlist" onclick="window.location.href='{{ route('login') }}'">♡</button>
                        </div>
                        <div class="product-info">
                            <div class="product-brand">{{ $product->brand_name ?? 'VELORA BEAUTY' }}</div>
                            <div class="product-name">{{ $product->name }}</div>
                            <div class="price-line">
                                <span class="price">Rp {{ number_format($product->discount_price ?: $product->price,0,',','.') }}</span>
                                @if($product->discount_price)<span class="old-price">Rp {{ number_format($product->price,0,',','.') }}</span>@endif
                            </div>
                            <a href="{{ route('products.show', $product->id) }}" class="product-cta">BELI SEKARANG</a>
                        </div>
                    </article>
                @endforeach
                @php
                    $flashDemo = [
                        ['brand'=>'VELORA BEAUTY','name'=>'Hydrating Glow Serum','price'=>'89.000','old'=>'119.000','photo'=>'photo-1608248543803-ba4f8c70ae0b'],
                        ['brand'=>'VELORA BEAUTY','name'=>'Daily Gentle Cleanser','price'=>'65.000','old'=>'85.000','photo'=>'photo-1556229010-6c3f2c9ca5f8'],
                        ['brand'=>'VELORA BEAUTY','name'=>'Brightening Essence','price'=>'79.000','old'=>'99.000','photo'=>'photo-1598440947619-2c35fc9aa908'],
                        ['brand'=>'VELORA BEAUTY','name'=>'Nourishing Body Lotion','price'=>'55.000','old'=>'75.000','photo'=>'photo-1601049541289-9b1b7bbbfe19'],
                        ['brand'=>'VELORA BEAUTY','name'=>'Soft Matte Lip Cream','price'=>'49.000','old'=>'69.000','photo'=>'photo-1596462502278-27bfdc403348'],
                        ['brand'=>'VELORA BEAUTY','name'=>'Daily UV Sunscreen','price'=>'59.000','old'=>'79.000','photo'=>'photo-1608571423902-eed4a5ad8108'],
                        ['brand'=>'VELORA BEAUTY','name'=>'Rose Petal Face Mist','price'=>'45.000','old'=>'60.000','photo'=>'photo-1611930022073-b7a4ba5fcccd'],
                    ];
                    $flashDemoCount = max(0, 10 - $featuredProducts->take(5)->count());
                @endphp
                @for($flashIndex = 0; $flashIndex < $flashDemoCount; $flashIndex++)
                    @php $demoFlash = $flashDemo[$flashIndex % count($flashDemo)]; @endphp
                    <article class="product-card demo-product">
                        <div class="product-visual">
                            <span class="flash-tag">PREVIEW DEAL</span>
                            <img src="https://images.unsplash.com/{{ $demoFlash['photo'] }}?auto=format&fit=crop&w=650&q=88" alt="{{ $demoFlash['name'] }}" loading="lazy">
                        </div>
                        <div class="product-info">
                            <div class="product-brand">{{ $demoFlash['brand'] }}</div>
                            <div class="product-name">{{ $demoFlash['name'] }}</div>
                            <div class="price-line"><span class="price">Rp {{ $demoFlash['price'] }}</span><span class="old-price">Rp {{ $demoFlash['old'] }}</span></div>
                            <span class="product-cta demo-cta">SEGERA HADIR</span>
                            <small class="demo-note">Produk contoh — belum bisa dibeli</small>
                        </div>
                    </article>
                @endfor
            </div>
        </section>

        <section class="page-section" id="kategori">
            <div class="category-row">
                @php
                    $categoryVisuals = [
                        ['Makeup','https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=240&q=85'],
                        ['Skincare','https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=240&q=85'],
                        ['Haircare','https://images.unsplash.com/photo-1601049541289-9b1b7bbbfe19?auto=format&fit=crop&w=240&q=85'],
                        ['Bodycare','https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?auto=format&fit=crop&w=240&q=85'],
                        ['Fragrance','https://images.unsplash.com/photo-1594035910387-fea47794261f?auto=format&fit=crop&w=240&q=85'],
                        ['Tools & Accessories','https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?auto=format&fit=crop&w=240&q=85'],
                        ['Men','https://images.unsplash.com/photo-1547887538-e3a2f32cb1cc?auto=format&fit=crop&w=240&q=85'],
                        ['New Arrivals',''],
                        ['Best Sellers',''],
                        ['Promo','']
                    ];
                @endphp
                @foreach($categoryVisuals as $visual)
                    <a class="category-item" href="{{ $visual[0] === 'Haircare' ? route('haircare') : ($visual[0] === 'Bodycare' ? route('bodycare') : ($visual[0] === 'Best Sellers' ? route('bestsellers') : '#featured')) }}">
                        <div class="category-circle">
                            @if($visual[1])
                                <img src="{{ $visual[1] }}" alt="{{ $visual[0] }}" loading="lazy">
                            @else
                                <span>{{ $visual[0] === 'Promo' ? '%' : ($visual[0] === 'Best Sellers' ? '♕' : '☆') }}</span>
                            @endif
                        </div>
                        <h3>{{ $visual[0] }}</h3>
                    </a>
                @endforeach
            </div>
        </section>

        <section class="page-section promo-grid" id="promo">
            <a href="#featured" class="promo-card one"><div class="promo-copy"><div class="promo-brand">SOMETHINC</div><p>Discover your daily essentials</p><strong>BEAUTY PICKS</strong><small>Explore the collection</small></div></a>
            <a href="#featured" class="promo-card two"><div class="promo-copy"><div class="promo-brand">Wardah</div><p>Your everyday beauty companion</p><strong>GLOW ON</strong><small>Find your favorites</small></div></a>
            <a href="#featured" class="promo-card three"><div class="promo-copy"><div class="promo-brand">emina</div><p>Make every day lovely</p><strong>LOVE YOUR LOOK</strong><small>Explore more at VELORA</small></div></a>
        </section>

        <section class="page-section" id="featured">
            <div class="section-heading">
                <div><div class="section-eyebrow">Customer favorites</div><h2>Best Sellers</h2></div>
                <a href="{{ route('bestsellers') }}" class="see-all">Lihat Semua ›</a>
            </div>
            <div class="products">
                @foreach($featuredProducts as $index => $product)
                    <article class="product-card">
                        <div class="product-visual">
                            @if(!empty($product->image))
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" loading="lazy">
                            @else
                                <img src="https://images.unsplash.com/{{ $productPhotos[$index % count($productPhotos)] }}?auto=format&fit=crop&w=650&q=88" alt="{{ $product->name }}" loading="lazy">
                            @endif
                            <span class="product-badge">BEST SELLER</span>
                            <button class="wishlist-heart" type="button" aria-label="Wishlist" onclick="window.location.href='{{ route('login') }}'">♡</button>
                        </div>
                        <div class="product-info">
                            <div class="product-brand">{{ $product->brand_name ?? 'VELORA BEAUTY' }}</div>
                            <div class="product-name">{{ $product->name }}</div>
                            <div class="rating">★★★★★ <span>Beauty pick</span></div>
                            <div class="price-line">
                                <span class="price">Rp {{ number_format($product->discount_price ?: $product->price,0,',','.') }}</span>
                                @if($product->discount_price)<span class="old-price">Rp {{ number_format($product->price,0,',','.') }}</span>@endif
                            </div>
                            <a href="{{ route('products.show', $product->id) }}" class="product-cta">LIHAT PRODUK</a>
                        </div>
                    </article>
                @endforeach
                @php
                    $demoProducts = [
                        ['brand'=>'VELORA BEAUTY','name'=>'Hydrating Glow Serum','price'=>'89.000','photo'=>'photo-1608248543803-ba4f8c70ae0b'],
                        ['brand'=>'VELORA BEAUTY','name'=>'Daily Gentle Facial Cleanser','price'=>'65.000','photo'=>'photo-1556229010-6c3f2c9ca5f8'],
                        ['brand'=>'VELORA BEAUTY','name'=>'Brightening Essence','price'=>'79.000','photo'=>'photo-1598440947619-2c35fc9aa908'],
                        ['brand'=>'VELORA BEAUTY','name'=>'Nourishing Body Lotion','price'=>'55.000','photo'=>'photo-1601049541289-9b1b7bbbfe19'],
                        ['brand'=>'VELORA BEAUTY','name'=>'Soft Matte Lip Cream','price'=>'49.000','photo'=>'photo-1596462502278-27bfdc403348'],
                    ];
                    $demoCount = max(0, 5 - $featuredProducts->count());
                @endphp
                @for($demoIndex = 0; $demoIndex < $demoCount; $demoIndex++)
                    @php $demo = $demoProducts[$demoIndex]; @endphp
                    <article class="product-card demo-product">
                        <div class="product-visual">
                            <img src="https://images.unsplash.com/{{ $demo['photo'] }}?auto=format&fit=crop&w=650&q=88" alt="{{ $demo['name'] }}" loading="lazy">
                            <span class="product-badge">COMING SOON</span>
                            <span class="wishlist-heart" aria-hidden="true">♡</span>
                        </div>
                        <div class="product-info">
                            <div class="product-brand">{{ $demo['brand'] }}</div>
                            <div class="product-name">{{ $demo['name'] }}</div>
                            <div class="rating">★★★★★ <span>Preview</span></div>
                            <div class="price-line"><span class="price">Rp {{ $demo['price'] }}</span></div>
                            <span class="product-cta" style="opacity:.65;cursor:default">SEGERA HADIR</span>
                            <small class="demo-note">Produk contoh — belum tersedia</small>
                        </div>
                    </article>
                @endfor
            </div>
        </section>

        <section class="page-section wide-promo">
            <div class="wide-promo-copy">
                <div class="section-eyebrow">A little beauty moment</div>
                <h2>Your beauty journey starts here.</h2>
                <p>Temukan produk yang cocok untuk ritual cantikmu setiap hari.</p>
            </div>
            <a href="#new" class="shop-btn">EXPLORE MORE <span>›</span></a>
        </section>

        <section class="page-section" id="brands">
            <div class="section-heading"><div><div class="section-eyebrow">Find your favorites</div><h2>Popular Beauty Brands</h2></div></div>
            <div class="brand-list">
                @forelse($featuredProducts->pluck('brand_name')->filter()->unique()->take(6) as $brandName)
                    <div class="brand-pill">{{ $brandName }}</div>
                @empty
                    <div class="brand-pill">SOMETHINC</div><div class="brand-pill">WARDAH</div><div class="brand-pill">EMINA</div>
                    <div class="brand-pill">SKINTIFIC</div><div class="brand-pill">AZARINE</div><div class="brand-pill">HA美</div>
                @endforelse
            </div>
        </section>

        <section class="page-section" id="new">
            <div class="section-heading"><div><div class="section-eyebrow">Fresh from VELORA</div><h2>New Arrivals</h2></div><a href="#new" class="see-all">Lihat Semua ›</a></div>
            <div class="products">
                @forelse($newProducts as $index => $product)
                    <article class="product-card">
                        <div class="product-visual">
                            @if(!empty($product->image))
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" loading="lazy">
                            @else
                                <img src="https://images.unsplash.com/{{ $productPhotos[($index + 4) % count($productPhotos)] }}?auto=format&fit=crop&w=650&q=88" alt="{{ $product->name }}" loading="lazy">
                            @endif
                            <span class="product-badge">NEW</span>
                            <button class="wishlist-heart" type="button" aria-label="Wishlist" onclick="window.location.href='{{ route('login') }}'">♡</button>
                        </div>
                        <div class="product-info">
                            <div class="product-brand">{{ $product->brand_name ?? 'VELORA BEAUTY' }}</div>
                            <div class="product-name">{{ $product->name }}</div>
                            <div class="rating">★★★★★ <span>Beauty pick</span></div>
                            <div class="price-line">
                                <span class="price">Rp {{ number_format($product->discount_price ?: $product->price,0,',','.') }}</span>
                                @if($product->discount_price)<span class="old-price">Rp {{ number_format($product->price,0,',','.') }}</span>@endif
                            </div>
                            <a href="{{ route('products.show', $product->id) }}" class="product-cta">LIHAT PRODUK</a>
                        </div>
                    </article>
                @empty
                    <div style="grid-column:1/-1;text-align:center;padding:35px;background:#fff7fb;border-radius:12px;color:#806b79">Produk terbaru akan tampil di sini.</div>
                @endforelse
            </div>
        </section>

        <section class="velora-benefits page-section">
            <div class="benefit-heading">
                <div class="section-eyebrow">The VELORA experience</div>
                <h2>Beauty shopping, made lovely.</h2>
                <p>Detail kecil yang membuat pengalaman belanjamu lebih nyaman.</p>
            </div>
            <div class="benefit-grid">
                <article class="benefit-card"><span>✦</span><h3>Beauty Finds</h3><p>Temukan pilihan skincare dan makeup untuk rutinitas harianmu.</p></article>
                <article class="benefit-card"><span>♡</span><h3>Curated for You</h3><p>Koleksi pilihan yang mudah dijelajahi dalam satu tempat.</p></article>
                <article class="benefit-card"><span>✧</span><h3>Lovely Offers</h3><p>Pantau promo dan penawaran menarik dari VELORA.</p></article>
                <article class="benefit-card"><span>♕</span><h3>Feel-Good Care</h3><p>Belanja kebutuhan beauty dengan pengalaman yang menyenangkan.</p></article>
            </div>
        </section>

        <section class="beauty-editorial page-section">
            <div class="editorial-image"></div>
            <div class="editorial-copy">
                <div class="section-eyebrow">A little ritual, a lot of glow</div>
                <h2>Your everyday beauty ritual starts here.</h2>
                <p>Luangkan waktu untuk merawat diri. Jelajahi pilihan beauty essentials dan temukan produk yang cocok untuk menemani harimu.</p>
                <a href="#featured" class="shop-btn">EXPLORE BEAUTY PICKS ›</a>
            </div>
        </section>

        <section class="newsletter">
            <div class="newsletter-inner">
                <div><h2>A little more beauty in your inbox.</h2><p>Ikuti kabar terbaru dan inspirasi beauty dari VELORA.</p></div>
                <span class="newsletter-note">DISCOVER • CARE • GLOW</span>
            </div>
        </section>

        @endif

    </main>

    <footer class="footer" id="footer">
        <div class="footer-inner">
            <div><div class="footer-logo">✦ VELORA</div><p>Beauty is not about perfection. It is about feeling confident in your own skin.</p><p>Discover your beauty, define your confidence.</p></div>
            <div><h4>EXPLORE</h4><p><a href="#kategori">Shop by Category</a></p><p><a href="{{ route('bestsellers') }}">Best Sellers</a></p><p><a href="#new">New Arrivals</a></p><p><a href="#promo">Promotions</a></p></div>
            <div><h4>MY ACCOUNT</h4>
                @guest
                    <p><a href="{{ route('login') }}">Login</a></p>
                    <p><a href="{{ route('register') }}">Create Account</a></p>
                @else
                    <p>Halo, {{ Auth::user()->name }}</p>
                    <p><a href="{{ route('cart.index') }}">Keranjang Saya</a></p>
                @endguest
                <p><a href="#featured">Wishlist</a></p>
            </div>
            <div><h4>NEED HELP?</h4><p>Customer Care</p><p>Shipping Information</p><p>Terms & Conditions</p><p>Privacy Policy</p></div>
            <!-- FLOATING WHATSAPP, INSTAGRAM & CUSTOMER SERVICE -->
    <div class="velora-contact" id="veloraContact">

        <section class="velora-chat-panel" id="veloraChatPanel"
                 aria-label="Chat Customer Service VELORA" aria-hidden="true">
            <div class="velora-chat-head">
                <div>
                    <strong>VELORA Customer Care</strong>
                    <small>Halo! Ada yang bisa kami bantu?</small>
                </div>
                <button type="button" class="velora-chat-close"
                        id="veloraChatClose" aria-label="Tutup chat">&times;</button>
            </div>

            <div class="velora-chat-body">
                <div class="velora-chat-welcome">
                    Halo, selamat datang di VELORA Beauty! 💗<br>
                    Silakan tuliskan pertanyaan atau kendala kamu.
                    Pesan akan diteruskan ke WhatsApp Customer Service kami.
                </div>

                <form id="veloraChatForm">
                    <textarea id="veloraChatMessage" class="velora-chat-input"
                              maxlength="1000" required
                              placeholder="Tulis pesan kamu di sini..."></textarea>
                    <button type="submit" class="velora-chat-send">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M20.52 3.48A11.8 11.8 0 0 0 12.1 0C5.55 0 .22 5.33.22 11.88c0 2.1.55 4.15 1.6 5.96L.12 24l6.32-1.66a11.9 11.9 0 0 0 5.66 1.44h.01c6.55 0 11.88-5.33 11.88-11.88 0-3.17-1.24-6.15-3.47-8.42ZM12.1 21.75a9.9 9.9 0 0 1-5.04-1.38l-.36-.21-3.75.98 1-3.65-.24-.38a9.83 9.83 0 0 1-1.51-5.23c0-5.46 4.44-9.9 9.91-9.9 2.65 0 5.14 1.03 7.01 2.9a9.84 9.84 0 0 1 2.9 7c0 5.47-4.44 9.91-9.92 9.91Zm5.44-7.42c-.3-.15-1.77-.87-2.04-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.47-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.49s1.07 2.89 1.22 3.09c.15.2 2.1 3.2 5.09 4.49.71.31 1.27.5 1.7.64.72.23 1.37.2 1.89.12.58-.09 1.77-.72 2.02-1.42.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35Z"/>
                        </svg>
                        Kirim ke WhatsApp CS
                    </button>
                </form>
            </div>
            <div class="velora-chat-foot">VELORA Beauty & Care</div>
        </section>

        <a class="velora-contact-action velora-contact-wa"
           href="https://wa.me/6283193449181"
           target="_blank" rel="noopener noreferrer"
           aria-label="Hubungi VELORA melalui WhatsApp"
           title="WhatsApp VELORA">
            <span class="velora-contact-label">WhatsApp</span>
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M20.52 3.48A11.8 11.8 0 0 0 12.1 0C5.55 0 .22 5.33.22 11.88c0 2.1.55 4.15 1.6 5.96L.12 24l6.32-1.66a11.9 11.9 0 0 0 5.66 1.44h.01c6.55 0 11.88-5.33 11.88-11.88 0-3.17-1.24-6.15-3.47-8.42ZM12.1 21.75a9.9 9.9 0 0 1-5.04-1.38l-.36-.21-3.75.98 1-3.65-.24-.38a9.83 9.83 0 0 1-1.51-5.23c0-5.46 4.44-9.9 9.91-9.9 2.65 0 5.14 1.03 7.01 2.9a9.84 9.84 0 0 1 2.9 7c0 5.47-4.44 9.91-9.92 9.91Zm5.44-7.42c-.3-.15-1.77-.87-2.04-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.47-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.49s1.07 2.89 1.22 3.09c.15.2 2.1 3.2 5.09 4.49.71.31 1.27.5 1.7.64.72.23 1.37.2 1.89.12.58-.09 1.77-.72 2.02-1.42.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35Z"/>
            </svg>
        </a>

        <a class="velora-contact-action velora-contact-ig"
           href="https://www.instagram.com/syifa_gbe/"
           target="_blank" rel="noopener noreferrer"
           aria-label="Kunjungi Instagram VELORA"
           title="Instagram @syifa_gbe">
            <span class="velora-contact-label">Instagram</span>
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M7.8 2h8.4A5.8 5.8 0 0 1 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8A5.8 5.8 0 0 1 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2Zm0 2A3.8 3.8 0 0 0 4 7.8v8.4A3.8 3.8 0 0 0 7.8 20h8.4a3.8 3.8 0 0 0 3.8-3.8V7.8A3.8 3.8 0 0 0 16.2 4H7.8ZM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10Zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6Zm5.25-3.5a1.25 1.25 0 1 1 0 2.5 1.25 1.25 0 0 1 0-2.5Z"/>
            </svg>
        </a>

        <button type="button" class="velora-contact-action velora-contact-cs"
                id="veloraChatToggle" aria-label="Buka Chat Customer Service"
                aria-expanded="false" title="Chat Customer Service">
            <span class="velora-contact-label">Chat CS</span>
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M4 3h16a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2h-5.2L9 22v-4H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm0 2v11h7v2.17L14.17 16H20V5H4Zm3 3h10v2H7V8Zm0 4h7v2H7v-2Z"/>
            </svg>
        </button>
    </div>
        </div>
        <div class="copyright">© {{ date('Y') }} VELORA Beauty & Care. All rights reserved.</div>
    </footer>

    <div class="popup-backdrop" id="veloraPopup" aria-hidden="true">
        <section class="popup popup-wide" role="dialog" aria-modal="true" aria-labelledby="popupTitle">
            <button type="button" class="popup-close" id="popupClose" aria-label="Tutup">&times;</button>
            <div class="popup-head">
                <span class="popup-kicker">WELCOME TO VELORA</span>
                <h2 id="popupTitle">A little beauty treat for you.</h2>
                <p>Temukan beauty favorites dan penawaran spesial dari VELORA.</p>
            </div>
            <div class="popup-offers">
                <a href="#flash-sale" class="popup-offer offer-one">
                    <span class="offer-icon">✦</span><small>BEAUTY DEALS</small><strong>Flash Sale Picks</strong><span>Jelajahi pilihan promo</span>
                </a>
                <a href="{{ route('bestsellers') }}" class="popup-offer offer-two">
                    <span class="offer-icon">♡</span><small>COMMUNITY FAVORITES</small><strong>Best Sellers</strong><span>Produk pilihan pelanggan</span>
                </a>
                <a href="#new" class="popup-offer offer-three">
                    <span class="offer-icon">✧</span><small>FRESH FINDS</small><strong>New Arrivals</strong><span>Temukan koleksi terbaru</span>
                </a>
            </div>
            <a href="#flash-sale" class="popup-main-cta" id="popupShop">EXPLORE VELORA <span>›</span></a>
            <div class="popup-footnote">DISCOVER • CARE • GLOW</div>
        </section>
    </div>

    <style>
        /* VELORA FLOATING CONTACT */
        .velora-contact {
            position: fixed;
            right: 22px;
            bottom: 22px;
            z-index: 9998;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 11px;
            font-family: 'Nunito Sans', sans-serif;
        }
        .velora-contact-action {
            position: relative;
            width: 54px;
            height: 54px;
            border: 0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            text-decoration: none;
            font-size: 23px;
            cursor: pointer;
            box-shadow: 0 5px 18px rgba(48, 20, 37, .22);
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .velora-contact-action:hover {
            color: #fff;
            transform: translateY(-3px) scale(1.04);
            box-shadow: 0 8px 22px rgba(48, 20, 37, .25);
        }
        .velora-contact-wa { background: #25D366; }
        .velora-contact-ig {
            background: linear-gradient(45deg,#feda75,#fa7e1e,#d62976,#962fbf,#4f5bd5);
        }
        .velora-contact-cs { background: linear-gradient(145deg,#ec2380,#9e1558); }
        .velora-contact-action svg {
            width: 25px;
            height: 25px;
            display: block;
            fill: currentColor;
        }
        .velora-contact-label {
            position: absolute;
            right: 65px;
            padding: 7px 11px;
            border-radius: 20px;
            background: #fff;
            color: #9e1558;
            font-size: 11px;
            font-weight: 900;
            white-space: nowrap;
            box-shadow: 0 3px 12px rgba(48,20,37,.12);
            pointer-events: none;
        }
        .velora-chat-panel {
            display: none;
            width: 320px;
            max-width: calc(100vw - 34px);
            margin-bottom: 3px;
            overflow: hidden;
            border: 1px solid #f0d5e2;
            border-radius: 17px;
            background: #fff;
            box-shadow: 0 12px 38px rgba(48,20,37,.22);
        }
        .velora-chat-panel.is-open {
            display: block;
            animation: veloraChatAppear .22s ease-out;
        }
        @keyframes veloraChatAppear {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .velora-chat-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 17px;
            color: #fff;
            background: linear-gradient(115deg,#9e1558,#ec2380);
        }
        .velora-chat-head strong {
            display: block;
            font-size: 14px;
            font-weight: 900;
        }
        .velora-chat-head small {
            display: block;
            margin-top: 3px;
            color: #ffe7f1;
            font-size: 10px;
        }
        .velora-chat-close {
            width: 30px;
            height: 30px;
            border: 0;
            border-radius: 50%;
            background: rgba(255,255,255,.18);
            color: #fff;
            font-size: 22px;
            line-height: 1;
            cursor: pointer;
        }
        .velora-chat-body {
            padding: 16px;
            background: #fff8fb;
        }
        .velora-chat-welcome {
            margin-bottom: 13px;
            padding: 12px;
            border: 1px solid #f2dce7;
            border-radius: 12px 12px 12px 3px;
            background: #fff;
            color: #66515e;
            font-size: 12px;
            line-height: 1.6;
        }
        .velora-chat-input {
            display: block;
            width: 100%;
            min-height: 82px;
            resize: vertical;
            padding: 11px 12px;
            border: 1px solid #ead1df;
            border-radius: 10px;
            outline: none;
            background: #fff;
            color: #392b35;
            font: 12px/1.5 'Nunito Sans', sans-serif;
        }
        .velora-chat-input:focus { border-color: #df3985; box-shadow: 0 0 0 3px rgba(223,57,133,.10); }
        .velora-chat-send {
            display: flex;
            width: 100%;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 10px;
            padding: 12px;
            border: 0;
            border-radius: 10px;
            background: #9e1558;
            color: #fff;
            font: 900 12px 'Nunito Sans', sans-serif;
            cursor: pointer;
            transition: background .2s ease;
        }
        .velora-chat-send:hover { background: #c51d70; }
        .velora-chat-foot {
            padding: 9px 12px;
            border-top: 1px solid #f4e6ed;
            color: #a18d99;
            background: #fff;
            text-align: center;
            font-size: 10px;
        }
        @media (max-width: 480px) {
            .velora-contact { right: 14px; bottom: 16px; gap: 9px; }
            .velora-contact-action { width: 49px; height: 49px; }
            .velora-contact-label { right: 59px; }
            .velora-chat-panel { width: min(320px, calc(100vw - 28px)); }
        }

        /* CONTACT SEKARANG BERADA DI DALAM FOOTER */
        .footer-inner { grid-template-columns: 2fr 1fr 1fr 1fr auto; align-items: start; }
        .velora-contact {
            position: relative; right: auto; bottom: auto; z-index: 2;
            display: flex; flex-direction: column; align-items: flex-end;
            justify-content: flex-start; gap: 12px; min-width: 165px;
            font-family: 'Nunito Sans', sans-serif;
        }
        .velora-contact-action {
            position: relative; width: auto; height: auto; min-height: 54px;
            padding: 0; gap: 12px; border-radius: 0;
            display: flex; flex-direction: row; align-items: center;
            justify-content: flex-end; background: transparent !important;
            box-shadow: none;
        }
        .velora-contact-action:hover { transform: translateY(-2px); box-shadow: none; }
        .velora-contact-label {
            position: static; display: inline-flex; align-items: center;
            justify-content: center; min-width: 96px; padding: 10px 15px;
            border-radius: 24px; background: #fff; color: #9e1558;
            font-size: 12px; font-weight: 900;
            box-shadow: 0 3px 12px rgba(48,20,37,.12);
        }
        .velora-contact-action svg {
            flex: 0 0 54px; width: 54px; height: 54px; padding: 14px;
            border-radius: 50%; display: block; fill: #fff;
        }
        .velora-contact-wa svg { background: #25D366; }
        .velora-contact-ig svg { background: linear-gradient(45deg,#feda75,#fa7e1e,#d62976,#962fbf,#4f5bd5); }
        .velora-contact-cs svg { background: linear-gradient(145deg,#ec2380,#9e1558); }
        .velora-chat-panel {
            position: absolute; right: 0; bottom: calc(100% + 12px);
            margin: 0; z-index: 10;
        }
        @media (max-width: 900px) {
            .footer-inner { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .velora-contact { align-items: flex-start; }
        }
        @media (max-width: 480px) {
            .footer-inner { grid-template-columns: 1fr; }
            .velora-contact { align-items: flex-start; }
            .velora-chat-panel { width: min(320px, calc(100vw - 28px)); }
        }
    
        /* Search results: card sejajar dengan judul PRODUK VELORA, ukuran sedang */
        .velora-search-grid{
            display:grid;
            grid-template-columns:repeat(auto-fill,minmax(245px,260px));
            justify-content:start;
            align-items:stretch;
            gap:22px;
            margin:0;
        }
        .velora-search-card{
            width:100%;
            max-width:260px;
            border-radius:12px;
            overflow:hidden;
        }
        .velora-search-card .product-visual{
            height:220px;
            padding:12px;
            background:#fff8fb;
        }
        .velora-search-card .product-visual img{
            width:100%;
            height:100%;
            object-fit:contain;
        }
        .velora-search-card .product-info{padding:14px 15px 16px;}
        .velora-search-card .product-brand{font-size:11px;letter-spacing:.6px;}
        .velora-search-card .product-name{font-size:14px;min-height:40px;line-height:1.45;}
        .velora-search-card .price{font-size:16px;}
        .velora-search-card .product-cta{font-size:11px;padding:9px 8px;margin-top:11px;}
        @media(max-width:720px){
            .velora-search-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;}
            .velora-search-card{max-width:none;}
            .velora-search-card .product-visual{height:170px;}
        }
        @media(max-width:420px){
            .velora-search-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;}
            .velora-search-card .product-visual{height:145px;}
            .velora-search-card .product-info{padding:10px;}
            .velora-search-card .product-name{font-size:12px;}
        }
</style>



    <script>
        (function () {
            const toggle = document.getElementById('veloraChatToggle');
            const panel = document.getElementById('veloraChatPanel');
            const close = document.getElementById('veloraChatClose');
            const form = document.getElementById('veloraChatForm');
            const message = document.getElementById('veloraChatMessage');
            const phone = '6283193449181';

            if (!toggle || !panel || !close || !form || !message) return;

            function openChat() {
                panel.classList.add('is-open');
                panel.setAttribute('aria-hidden', 'false');
                toggle.setAttribute('aria-expanded', 'true');
                message.focus();
            }

            function closeChat() {
                panel.classList.remove('is-open');
                panel.setAttribute('aria-hidden', 'true');
                toggle.setAttribute('aria-expanded', 'false');
            }

            toggle.addEventListener('click', function () {
                panel.classList.contains('is-open') ? closeChat() : openChat();
            });

            close.addEventListener('click', closeChat);

            form.addEventListener('submit', function (event) {
                event.preventDefault();
                const text = message.value.trim();
                if (!text) {
                    message.focus();
                    return;
                }

                const whatsappText = encodeURIComponent(
                    'Halo Customer Service VELORA! 💗\n\n' +
                    text +
                    '\n\nSaya menghubungi melalui website VELORA.'
                );

                window.open(
                    'https://wa.me/' + phone + '?text=' + whatsappText,
                    '_blank',
                    'noopener,noreferrer'
                );
                message.value = '';
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') closeChat();
            });
        })();
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const hero = document.getElementById('veloraHero');
            if (hero) {
                const slides = Array.from(hero.querySelectorAll('.hero-slide'));
                const dots = Array.from(hero.querySelectorAll('[data-go-slide]'));
                let current = 0;
                let timer;
                const show = (index) => {
                    current = (index + slides.length) % slides.length;
                    slides.forEach((slide, i) => slide.classList.toggle('active', i === current));
                    dots.forEach((dot, i) => dot.classList.toggle('active', i === current));
                };
                const restart = () => {
                    window.clearInterval(timer);
                    timer = window.setInterval(() => show(current + 1), 5500);
                };
                hero.querySelector('.hero-arrow.prev')?.addEventListener('click', () => { show(current - 1); restart(); });
                hero.querySelector('.hero-arrow.next')?.addEventListener('click', () => { show(current + 1); restart(); });
                dots.forEach(dot => dot.addEventListener('click', () => { show(Number(dot.dataset.goSlide)); restart(); }));
                show(0);
                restart();
            }
            const popup = document.getElementById('veloraPopup');
            const close = document.getElementById('popupClose');
            const shop = document.getElementById('popupShop');
            if (!popup || !close) return;
            const hide = () => { popup.classList.remove('show'); popup.setAttribute('aria-hidden', 'true'); };
            if (!sessionStorage.getItem('veloraPromoSeen')) {
                window.setTimeout(() => {
                    popup.classList.add('show');
                    popup.setAttribute('aria-hidden', 'false');
                    sessionStorage.setItem('veloraPromoSeen', '1');
                }, 2200);
            }
            close.addEventListener('click', hide);
            popup.addEventListener('click', e => { if (e.target === popup) hide(); });
            if (shop) shop.addEventListener('click', hide);
            document.addEventListener('keydown', e => { if (e.key === 'Escape') hide(); });
        });
    </script>
</body>
</html>
