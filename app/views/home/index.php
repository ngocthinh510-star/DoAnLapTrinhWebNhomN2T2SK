<?php
declare(strict_types=1);

/**
 * Public landing page for THỦ KHOA English.
 * AuthMiddleware is loaded by public/index.php.
 */
$isLoggedIn = AuthMiddleware::check();
$loginUrl = $isLoggedIn
    ? AuthMiddleware::homeUrl()
    : 'index.php?controller=auth&action=login';
$loginLabel = $isLoggedIn ? 'Vào hệ thống' : 'Đăng nhập';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#20382d">
<meta name="description" content="Trung tâm Ngoại ngữ THỦ KHOA – đồng hành cùng trẻ em, học sinh, sinh viên và người đi làm trên hành trình chinh phục tiếng Anh.">
<title>THỦ KHOA English | Tiếng Anh tự tin – Tương lai rộng mở</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
:root{--forest:#20382d;--forest2:#304e3e;--sage:#c5d3c1;--sage2:#e7eee4;--cream:#f7f3eb;--paper:#fffdf8;--sand:#eee7da;--clay:#bd8061;--gold:#e5c77e;--ink:#26352c;--muted:#69766d;--line:#e6dfd3;--shadow:0 22px 65px #20382d18;--radius:26px}
*{box-sizing:border-box}html{scroll-behavior:smooth;scroll-padding-top:90px}body{margin:0;background:var(--cream);color:var(--ink);font-family:'Be Vietnam Pro','Segoe UI',Tahoma,Arial,sans-serif}a{text-decoration:none;color:inherit}img{max-width:100%;display:block}.container{width:min(1180px,calc(100% - 44px));margin:auto}.section{padding:100px 0}.eyebrow{display:inline-flex;align-items:center;gap:10px;color:#956b50;font-size:.72rem;font-weight:800;letter-spacing:.17em;text-transform:uppercase}.eyebrow:before{content:'';height:1px;width:27px;background:currentColor}.heading{font-size:clamp(2.2rem,4.5vw,3.65rem);line-height:1.12;letter-spacing:-.055em;font-weight:900;color:var(--forest);margin:15px 0 18px;text-wrap:balance;word-break:normal;overflow-wrap:normal}.lead{color:var(--muted);line-height:1.9;font-size:.98rem}.btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;border-radius:999px;padding:14px 23px;font-weight:800;font-size:.87rem;transition:.25s;border:1px solid transparent}.btn-green{background:var(--sage);color:var(--forest);border-color:#afc1ad}.btn-green:hover{background:#b5c8b3;transform:translateY(-3px);box-shadow:0 12px 25px #20382d20}.btn-white{border-color:#ffffff88;color:white}.btn-white:hover{background:#ffffff18;color:white}
/* announcement + nav */.topline{background:#172d23;color:#e7eee4;font-size:.72rem;padding:9px 0}.topline .container{display:flex;justify-content:space-between;align-items:center;gap:18px}.topline .container span:last-child{white-space:nowrap;text-align:right;font-size:.7rem}.topline b{color:var(--gold)}.nav{position:sticky;top:0;z-index:50;background:#f7f3ebed;backdrop-filter:blur(16px);border-bottom:1px solid #e7e0d5;transition:.25s}.nav.scrolled{box-shadow:0 8px 30px #20382d12}.nav-inner{height:82px;display:flex;align-items:center;justify-content:space-between;gap:24px}.brand{display:flex;align-items:center;gap:12px;flex:none}.brand-mark{width:47px;height:47px;border-radius:16px;background:var(--forest);color:var(--sage);display:grid;place-items:center;font-size:1.45rem}.brand-word{font-weight:900;font-size:1.22rem;letter-spacing:.09em;color:var(--forest)}.brand-word small{display:block;font-size:.57rem;letter-spacing:.18em;color:#8b755f;margin-top:3px}.nav-links{display:flex;align-items:center;gap:26px}.nav-links a{font-size:.82rem;font-weight:700;color:#3e4c42;transition:.2s}.nav-links a:hover{color:#a36d4e}.nav-actions{display:flex;align-items:center;gap:12px}.login{background:var(--forest);color:white;padding:12px 19px;border-radius:999px;font-size:.82rem;font-weight:800}.login:hover{background:var(--forest2);color:white}.footer .footer-login{background:#f7f3eb;color:#20382d;border:1px solid #d8dfd3;box-shadow:0 7px 18px #071b1225}.footer .footer-login:hover{background:#e5eddf;color:#172d23;transform:translateY(-2px)}.menu-toggle{display:none;border:0;background:var(--sage2);color:var(--forest);width:43px;height:43px;border-radius:13px;font-size:1.3rem}
/* hero */.hero{position:relative;overflow:hidden;background:var(--forest);color:white;padding:58px 0 86px}.hero:before{content:'';position:absolute;width:670px;height:670px;border:1px solid #ffffff18;border-radius:50%;right:-235px;top:-390px;box-shadow:0 0 0 60px #ffffff08,0 0 0 120px #ffffff05}.hero:after{content:'ENGLISH';position:absolute;right:3%;bottom:-58px;font-size:clamp(7rem,17vw,16rem);font-weight:900;letter-spacing:-.08em;color:#ffffff06;pointer-events:none}.hero-grid{display:grid;grid-template-columns:1.02fr .98fr;align-items:center;gap:55px;position:relative;z-index:2}.hero-kicker{display:inline-flex;align-items:center;gap:9px;border:1px solid #ffffff35;background:#ffffff12;color:#e8eee7;padding:9px 14px;border-radius:999px;font-size:.73rem;font-weight:800;letter-spacing:.07em}.hero-kicker i{color:var(--gold)}.hero h1{font-size:clamp(2.45rem,4.15vw,3.85rem);line-height:1.12;letter-spacing:-.055em;font-weight:900;margin:25px 0 20px;max-width:660px}.hero h1 em{font-style:normal;color:#cbd9c5;position:relative}.hero-copy{font-size:1rem;line-height:1.9;color:#e0e8df;max-width:570px}.hero-buttons{display:flex;flex-wrap:wrap;gap:12px;margin-top:29px}.hero-points{display:flex;flex-wrap:wrap;gap:18px;margin-top:31px;color:#e4ebe3;font-size:.76rem}.hero-points span{display:flex;align-items:center;gap:7px}.hero-points i{color:var(--gold)}.hero-visual{height:535px;position:relative}.hero-main-photo{position:absolute;inset:0 25px 18px 0;border-radius:34px;overflow:hidden;background:#dbe4d7;box-shadow:0 30px 70px #0d201a70}.hero-main-photo img{width:100%;height:100%;object-fit:cover}.hero-main-photo:after{content:'';position:absolute;inset:45% 0 0;background:linear-gradient(transparent,#14271ebd)}.hero-caption{position:absolute;left:27px;bottom:43px;z-index:2;color:white}.hero-caption small{font-size:.69rem;letter-spacing:.15em;font-weight:800;color:#dce7d9}.hero-caption strong{display:block;font-size:1.45rem;line-height:1.3;margin-top:7px}.hero-float{position:absolute;right:-5px;top:28px;z-index:3;background:var(--paper);color:var(--forest);width:178px;padding:17px;border-radius:20px;box-shadow:var(--shadow);transform:rotate(3deg)}.hero-float .float-icon{width:37px;height:37px;border-radius:12px;background:#f6e8cb;color:#8c6445;display:grid;place-items:center;font-size:1.15rem}.hero-float b{display:block;margin:10px 0 4px;font-size:.87rem}.hero-float small{color:var(--muted);font-size:.69rem;line-height:1.5;display:block}.hero-sticker{position:absolute;left:-26px;bottom:0;background:var(--gold);color:#3b3526;border-radius:17px;padding:13px 17px;font-size:.76rem;font-weight:900;box-shadow:var(--shadow);transform:rotate(-4deg)}
/* trust strip */.trust-wrap{position:relative;z-index:5;margin-top:-34px}.trust{background:var(--paper);border:1px solid var(--line);border-radius:22px;box-shadow:var(--shadow);padding:21px 28px;display:grid;grid-template-columns:repeat(4,1fr);gap:16px}.trust-item{display:flex;align-items:center;gap:12px}.trust-icon{width:44px;height:44px;border-radius:14px;background:var(--sage2);color:var(--forest);display:grid;place-items:center;font-size:1.2rem;flex:none}.trust-item b{font-size:.83rem;display:block;color:var(--forest)}.trust-item small{font-size:.69rem;color:var(--muted)}
/* age paths */.age-section{padding-top:110px}.section-top{text-align:center;max-width:760px;margin:0 auto 48px}.section-top .lead{max-width:650px;margin:0 auto}.age-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}.age-card{position:relative;min-height:430px;border-radius:25px;overflow:hidden;background:#d8dfd4;isolation:isolate;box-shadow:0 14px 40px #20382d12;transition:.3s}.age-card:hover{transform:translateY(-8px);box-shadow:var(--shadow)}.age-card img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:-2;transition:transform .6s}.age-card:hover img{transform:scale(1.06)}.age-card:after{content:'';position:absolute;inset:20% 0 0;background:linear-gradient(transparent,#14271edb);z-index:-1}.age-content{position:absolute;left:25px;right:25px;bottom:25px;color:white}.age-label{display:inline-flex;background:#f7f3ebeb;color:var(--forest);border-radius:999px;padding:7px 12px;font-size:.67rem;font-weight:900;letter-spacing:.08em}.age-content h3{font-size:1.55rem;font-weight:900;margin:13px 0 8px}.age-content p{color:#e6ece4;font-size:.82rem;line-height:1.7;margin:0 0 15px}.age-link{display:inline-flex;align-items:center;gap:8px;font-size:.79rem;font-weight:800;color:#e5d29d}
/* heading rhythm fixes */
.pathway .section-top{max-width:1040px}
.pathway .section-top .heading{max-width:1000px;margin-left:auto;margin-right:auto;font-size:clamp(2.05rem,3.45vw,3.15rem);line-height:1.14;text-wrap:balance}
.teacher-grid>.reveal .heading{max-width:620px;font-size:clamp(2.05rem,3.15vw,2.95rem);line-height:1.15;text-wrap:balance}
@media(max-width:900px){.pathway .section-top{max-width:760px}.pathway .section-top .heading{font-size:clamp(2rem,5.2vw,2.8rem)}.teacher-grid>.reveal .heading{font-size:clamp(2rem,5vw,2.65rem)}}
@media(max-width:560px){.pathway .section-top .heading,.teacher-grid>.reveal .heading{font-size:clamp(1.85rem,8vw,2.35rem);line-height:1.16}}
/* about */.about{background:#eee9df}.about-grid{display:grid;grid-template-columns:1fr 1fr;gap:75px;align-items:center}.about-visual{position:relative;padding:0 45px 35px 0}.about-visual img{height:490px;width:100%;object-fit:cover;border-radius:28px}.about-mini{position:absolute;right:0;bottom:0;background:var(--sage);color:var(--forest);padding:20px 23px;border-radius:19px;max-width:230px;box-shadow:var(--shadow)}.about-mini b{display:block;font-size:1.2rem}.about-mini span{font-size:.75rem;line-height:1.55}.check-list{list-style:none;padding:0;margin:26px 0}.check-list li{display:flex;gap:12px;margin:14px 0;color:#4e5b51;font-size:.89rem;line-height:1.75}.check-list i{color:#77927c;margin-top:3px;font-size:1.1rem}
/* learning experiences */.experience{background:var(--cream)}.experience-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:17px}.experience-card{background:var(--paper);border:1px solid var(--line);border-radius:21px;padding:24px;min-height:230px;transition:.25s}.experience-card:hover{transform:translateY(-6px);box-shadow:var(--shadow)}.exp-icon{height:53px;width:53px;border-radius:17px;display:grid;place-items:center;font-size:1.45rem;margin-bottom:23px}.experience-card:nth-child(1) .exp-icon{background:#e5eee2;color:#496a50}.experience-card:nth-child(2) .exp-icon{background:#f7e8d8;color:#a56e4b}.experience-card:nth-child(3) .exp-icon{background:#e7e9f1;color:#59658b}.experience-card:nth-child(4) .exp-icon{background:#f4edcf;color:#92763b}.experience-card small{font-size:.66rem;letter-spacing:.14em;font-weight:900;color:#9a7458}.experience-card h3{font-size:1.12rem;font-weight:900;color:var(--forest);margin:8px 0}.experience-card p{font-size:.8rem;line-height:1.7;color:var(--muted);margin:0}
/* pathway */.pathway{background:#e9e5da}.path-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:21px}.path-card{background:var(--paper);border-radius:23px;padding:15px;border:1px solid #e2dbcf;transition:.25s}.path-card:hover{transform:translateY(-6px);box-shadow:var(--shadow)}.path-img{height:205px;overflow:hidden;border-radius:16px;position:relative;background:var(--sage2)}.path-img img{width:100%;height:100%;object-fit:cover}.path-num{position:absolute;top:13px;left:13px;width:39px;height:39px;border-radius:50%;display:grid;place-items:center;background:var(--gold);color:#3b3526;font-weight:900}.path-card .tag{font-size:.68rem;color:#9a7054;font-weight:900;letter-spacing:.13em;display:block;margin:19px 0 8px}.path-card h3{font-size:1.2rem;font-weight:900;color:var(--forest)}.path-card p{font-size:.83rem;color:var(--muted);line-height:1.75}.chips{display:flex;gap:7px;flex-wrap:wrap}.chips span{font-size:.67rem;font-weight:800;padding:7px 10px;background:#f1ede4;border-radius:99px;color:#6c604f}
/* program feature */.programs{background:var(--forest);color:white;position:relative;overflow:hidden}.programs:after{content:'A–Z';position:absolute;right:-15px;bottom:-95px;font-size:19rem;font-weight:900;color:#ffffff06;line-height:1}.program-layout{position:relative;z-index:1;display:grid;grid-template-columns:.9fr 1.1fr;gap:65px;align-items:center}.programs .heading{color:white}.programs .lead{color:#d4dfd5}.program-list{display:grid;grid-template-columns:1fr 1fr;gap:13px}.program-item{border:1px solid #ffffff24;background:#ffffff0a;border-radius:18px;padding:21px;min-height:150px}.program-item i{font-size:1.35rem;color:var(--gold)}.program-item b{display:block;margin:12px 0 6px;font-size:.91rem}.program-item small{color:#d4dfd5;line-height:1.6;display:block;font-size:.73rem}
/* teachers and CTA */.teacher-grid{display:grid;grid-template-columns:1fr 1fr;gap:65px;align-items:center}.teacher-photo{height:470px;border-radius:28px;overflow:hidden;position:relative;background:var(--sage2)}.teacher-photo img{width:100%;height:100%;object-fit:cover}.teacher-photo:after{content:'';position:absolute;inset:50% 0 0;background:linear-gradient(transparent,#172c22b9)}.teacher-caption{position:absolute;z-index:2;bottom:24px;left:25px;color:white}.teacher-caption small{color:#e4d39f;font-weight:900;letter-spacing:.12em}.teacher-caption b{display:block;font-size:1.5rem;margin-top:7px}.method-steps{margin-top:25px}.method-step{display:flex;gap:15px;padding:15px 0;border-bottom:1px solid var(--line)}.method-step:last-child{border:0}.step-n{width:39px;height:39px;border-radius:13px;background:var(--sage2);color:var(--forest);display:grid;place-items:center;font-weight:900;flex:none}.method-step b{font-size:.9rem;color:var(--forest)}.method-step p{font-size:.79rem;color:var(--muted);line-height:1.65;margin:5px 0 0}
.cta{padding:30px 0 100px}.cta-box{background:var(--sage2);border-radius:30px;padding:48px;display:grid;grid-template-columns:1fr .9fr;gap:50px;align-items:center;position:relative;overflow:hidden}.cta-box:after{content:'HELLO!';position:absolute;right:-5px;top:-40px;font-size:9rem;font-weight:900;color:#20382d08}.cta-copy,.form-card{position:relative;z-index:1}.cta-copy h2{font-size:clamp(2rem,3.5vw,3.1rem);line-height:1.12;color:var(--forest);font-weight:900;letter-spacing:-.05em;margin:14px 0}.cta-copy p{color:#647267;line-height:1.8;font-size:.9rem}.form-card{background:var(--paper);border-radius:22px;padding:26px;box-shadow:0 15px 40px #20382d10}.form-card h3{font-size:1.1rem;color:var(--forest);font-weight:900;margin-bottom:17px}.field{margin-bottom:13px}.field label{font-size:.75rem;font-weight:800;color:#4c5b50;display:block;margin-bottom:7px}.field input,.field select,.field textarea{width:100%;border:1px solid #deded2;background:#fffefa;border-radius:12px;padding:12px 13px;font:inherit;font-size:.8rem;color:var(--ink);outline:none}.field input:focus,.field select:focus,.field textarea:focus{border-color:#8da88f;box-shadow:0 0 0 3px #c5d3c155}.form-note{font-size:.68rem;color:var(--muted);line-height:1.55;margin-top:10px}
/* footer */.footer{background:#172d23;color:#d9e1d8;padding:65px 0 25px}.footer-grid{display:grid;grid-template-columns:1.6fr 1fr 1fr 1fr;gap:35px}.footer .brand-word{color:white}.footer p,.footer a:not(.brand){font-size:.78rem;color:#c3cec3;line-height:1.8}.footer a:hover{color:var(--gold)}.footer h4{font-size:.78rem;color:var(--gold);letter-spacing:.1em;text-transform:uppercase;margin-bottom:17px}.footer-bottom{border-top:1px solid #ffffff20;margin-top:40px;padding-top:20px;display:flex;justify-content:space-between;gap:15px;color:#aebcaf;font-size:.7rem}.backtop{position:fixed;right:22px;bottom:22px;width:46px;height:46px;border:0;border-radius:50%;background:var(--sage);color:var(--forest);font-size:1.15rem;box-shadow:var(--shadow);display:none;z-index:40}.backtop.show{display:block}.reveal{opacity:0;transform:translateY(20px);transition:opacity .65s,transform .65s}.reveal.visible{opacity:1;transform:none}
@media(max-width:980px){.nav-links{gap:13px}.hero-grid{gap:30px}.hero-visual{height:455px}.trust{grid-template-columns:repeat(2,1fr)}.about-grid,.program-layout,.teacher-grid{gap:42px}.experience-grid{grid-template-columns:repeat(2,1fr)}.footer-grid{grid-template-columns:1.5fr 1fr 1fr}.footer-grid>div:last-child{grid-column:2/4}}
@media(max-width:760px){.container{width:min(100% - 32px,600px)}.section{padding:72px 0}.topline .container{justify-content:center;text-align:center}.topline .hide-mobile{display:none}.nav-inner{height:70px}.menu-toggle{display:block}.nav-links{display:none;position:absolute;top:70px;left:0;right:0;background:var(--cream);padding:17px 24px 22px;border-bottom:1px solid var(--line);box-shadow:0 15px 25px #20382d12;flex-direction:column;align-items:stretch;gap:0}.nav-links.open{display:flex}.nav-links a{padding:12px 0;border-bottom:1px solid var(--line)}.nav-actions{gap:8px}.login{padding:11px 13px;font-size:.75rem}.hero{padding:54px 0 72px}.hero-grid{grid-template-columns:1fr;gap:35px}.hero h1{font-size:clamp(2.35rem,9.5vw,3.35rem);line-height:1.12;letter-spacing:-.05em}.hero-visual{height:390px;margin:0 6px}.hero-main-photo{inset:0 15px 15px 0}.hero-float{right:0;top:12px;width:150px;padding:13px}.hero-sticker{left:-5px}.trust{grid-template-columns:1fr 1fr;padding:16px;gap:12px}.trust-item{gap:9px}.trust-icon{width:37px;height:37px}.trust-item b{font-size:.73rem}.trust-item small{font-size:.62rem}.age-section{padding-top:78px}.age-grid,.path-grid{grid-template-columns:1fr}.age-card{min-height:390px}.about-grid,.program-layout,.teacher-grid{grid-template-columns:1fr;gap:38px}.about-visual{padding:0 22px 25px 0}.about-visual img{height:370px}.experience-grid{grid-template-columns:1fr 1fr;gap:11px}.experience-card{padding:18px;min-height:220px}.experience-card h3{font-size:1rem}.path-img{height:220px}.program-list{gap:10px}.program-item{padding:16px;min-height:145px}.teacher-photo{height:360px}.cta{padding:10px 0 70px}.cta-box{grid-template-columns:1fr;padding:28px 20px;gap:25px}.form-card{padding:20px}.footer-grid{grid-template-columns:1fr 1fr;gap:28px}.footer-grid>div:first-child{grid-column:1/-1}.footer-grid>div:last-child{grid-column:auto}.footer-bottom{flex-direction:column}}
@media(max-width:390px){.brand-word{font-size:1.03rem}.brand-mark{width:40px;height:40px}.login{font-size:.7rem}.experience-grid{grid-template-columns:1fr}.hero-visual{height:330px}.trust{grid-template-columns:1fr}.program-list{grid-template-columns:1fr}}
@media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}.reveal{opacity:1;transform:none;transition:none}*{transition:none!important}}
</style>

<style id="polish-fixes">
/* Form controls: consistent rendering across Chrome, Edge and Firefox */
.field{min-width:0;margin:0 0 16px}
.field label{font-size:.78rem;line-height:1.5;margin:0 0 8px;color:#405047}
.field input,.field select,.field textarea{display:block;width:100%;min-width:0;min-height:52px;padding:13px 44px 13px 15px;border:1px solid #d9ded3;border-radius:14px;background-color:#fffefa;color:#26352c;font-family:inherit;font-size:14px;font-weight:500;line-height:1.5;letter-spacing:0;outline:none;box-shadow:none;transition:border-color .2s,box-shadow .2s;appearance:none;-webkit-appearance:none}
.field input::placeholder,.field textarea::placeholder{color:#9aa39b}
.field select{cursor:pointer;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='18' height='18' viewBox='0 0 24 24' fill='none' stroke='%23566b5b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 16px center;background-size:17px}
.field input:focus,.field select:focus,.field textarea:focus{border-color:#78947d;box-shadow:0 0 0 4px #c5d3c155}
.field input:focus-visible,.field select:focus-visible,.field textarea:focus-visible,.form-card button:focus-visible{outline:2px solid #58765e;outline-offset:2px}
.field input:invalid:not(:placeholder-shown){border-color:#c77b69}
.form-card button[type=submit]{min-height:54px;width:100%;font-family:inherit;font-size:.9rem;cursor:pointer;margin-top:3px}
.form-note{font-size:.74rem;line-height:1.65;overflow-wrap:anywhere;margin-top:12px}
#formMessage{min-height:0;padding:0;border-radius:10px}
#formMessage:not(:empty){padding:10px 12px;background:#edf3ea}
.form-card{min-width:0}
.image-fallback{position:relative;overflow:hidden;background:radial-gradient(circle at 75% 20%,#f5e6c7 0 10%,transparent 11%),linear-gradient(135deg,#dce7d8,#f1e7d8 55%,#c7d7c6)!important}
.image-fallback:before{content:'THỦ KHOA  ·  ENGLISH LEARNING';position:absolute;inset:0;display:grid;place-items:center;text-align:center;padding:24px;color:#294435;font-size:.8rem;font-weight:900;letter-spacing:.12em;background:linear-gradient(135deg,#ffffff18,#20382d08)}
.hero-main-photo.image-fallback:before{color:#fff;background:linear-gradient(135deg,#20382d22,#20382d55)}
.age-card.image-fallback:before,.teacher-photo.image-fallback:before{color:#fff;background:linear-gradient(135deg,#20382d22,#20382d88)}
@media(max-width:760px){.field input,.field select,.field textarea{font-size:16px;min-height:50px}.form-card{padding:20px 17px}.form-note{font-size:.72rem}}
</style>
</head>
<body>
<div class="topline"><div class="container"><span><b>THỦ KHOA ENGLISH</b> · Mở rộng thế giới bằng ngôn ngữ</span><span class="hide-mobile">Đồng hành cùng người học ở mọi độ tuổi</span></div></div>
<nav class="nav" id="siteNav"><div class="container nav-inner">
<a class="brand" href="#home" aria-label="THỦ KHOA trang chủ"><span class="brand-mark"><i class="bi bi-book-half"></i></span><span class="brand-word">THỦ KHOA<small>ENGLISH EDUCATION</small></span></a>
<div class="nav-links" id="navLinks"><a href="#about">Về THỦ KHOA</a><a href="#pathways">Đối tượng học viên</a><a href="#programs">Chương trình</a><a href="#method">Phương pháp</a><a href="#contact">Tư vấn</a></div>
<div class="nav-actions"><a class="login" href="<?= htmlspecialchars($loginUrl, ENT_QUOTES, 'UTF-8') ?>"><i class="bi bi-person-circle"></i> <?= htmlspecialchars($loginLabel, ENT_QUOTES, 'UTF-8') ?></a><button class="menu-toggle" id="menuToggle" aria-label="Mở menu"><i class="bi bi-list"></i></button></div>
</div></nav>
<main>
<header class="hero" id="home"><div class="container hero-grid">
<div class="reveal"><span class="hero-kicker"><i class="bi bi-stars"></i> TRUNG TÂM NGOẠI NGỮ THỦ KHOA</span>
<h1>Tiếng Anh tự tin.<br><em>Tương lai rộng mở.</em></h1>
<p class="hero-copy">Dù bạn bắt đầu làm quen với tiếng Anh, đang học tập hay muốn phát triển năng lực để bứt phá trong công việc, THỦ KHOA luôn có định hướng phù hợp với trình độ và mục tiêu riêng của bạn.</p>
<div class="hero-buttons"><a class="btn btn-green" href="#pathways">Khám phá lộ trình học <i class="bi bi-arrow-right"></i></a><a class="btn btn-white" href="#contact">Nhận tư vấn chương trình</a></div>
<div class="hero-points"><span><i class="bi bi-check-circle-fill"></i> Lộ trình theo mục tiêu</span><span><i class="bi bi-chat-dots-fill"></i> Tăng cường thực hành</span><span><i class="bi bi-graph-up-arrow"></i> Theo dõi tiến bộ</span></div></div>
<div class="hero-visual reveal"><div class="hero-main-photo"><img src="https://www.playandtalk.co.il/kids-learning.jpg" alt="Giáo viên hướng dẫn người học thực hành tiếng Anh theo nhóm" fetchpriority="high" onerror="this.style.display='none';this.parentElement.classList.add('image-fallback')"><div class="hero-caption"><small>LEARN · EXPLORE · GROW</small><strong>Học bằng trải nghiệm.<br>Trưởng thành bằng tự tin.</strong></div></div><div class="hero-float"><span class="float-icon"><i class="bi bi-chat-square-heart-fill"></i></span><b>Speak with confidence</b><small>Tạo cơ hội để mỗi người học được lắng nghe và thể hiện chính mình.</small></div><div class="hero-sticker">YOUR ENGLISH JOURNEY STARTS HERE ✦</div></div>
</div></header>
<div class="trust-wrap"><div class="container"><div class="trust reveal"><div class="trust-item"><span class="trust-icon"><i class="bi bi-people"></i></span><div><b>Mọi độ tuổi</b><small>Từ trẻ em đến người đi làm</small></div></div><div class="trust-item"><span class="trust-icon"><i class="bi bi-chat-square-text"></i></span><div><b>Học qua tương tác</b><small>Khuyến khích sử dụng tiếng Anh</small></div></div><div class="trust-item"><span class="trust-icon"><i class="bi bi-compass"></i></span><div><b>Lộ trình rõ ràng</b><small>Bắt đầu từ năng lực hiện tại</small></div></div><div class="trust-item"><span class="trust-icon"><i class="bi bi-people"></i></span><div><b>Đồng hành sát sao</b><small>Phản hồi trong quá trình học tập</small></div></div></div></div></div>
<section class="section age-section" id="pathways"><div class="container"><div class="section-top reveal"><span class="eyebrow">Chương trình theo đối tượng</span><h2 class="heading">Mỗi người học,<br>một hành trình riêng.</h2><p class="lead">Từ trẻ em mới làm quen ngôn ngữ đến học sinh, sinh viên và người đi làm cần nâng cao năng lực, lộ trình được định hướng theo trình độ và mục tiêu thực tế.</p></div>
<div class="age-grid">
<a class="age-card reveal" href="#contact"><img src="https://www.shane.co.jp/files/topics/35153_ext_06_1.jpg" alt="Học sinh nhỏ tuổi tham gia hoạt động tiếng Anh cùng giáo viên" loading="lazy" onerror="this.style.display='none';this.parentElement.classList.add('image-fallback')"><div class="age-content"><span class="age-label">TRẺ EM & THIẾU NHI</span><h3>Khơi mở niềm yêu thích</h3><p>Làm quen ngôn ngữ qua hình ảnh, trò chơi, câu chuyện và hoạt động tương tác gần gũi.</p><span class="age-link">Khám phá chương trình <i class="bi bi-arrow-right"></i></span></div></a>
<a class="age-card reveal" href="#contact"><img src="https://media.vov.vn/sites/default/files/styles/large/public/2025-11/tieng_anh_2.jpg" alt="Học sinh thực hành giao tiếp tiếng Anh theo nhóm" loading="lazy" onerror="this.style.display='none';this.parentElement.classList.add('image-fallback')"><div class="age-content"><span class="age-label">HỌC SINH & SINH VIÊN</span><h3>Phát triển năng lực</h3><p>Củng cố kiến thức, phát triển bốn kỹ năng và sử dụng tiếng Anh tự tin trong học tập.</p><span class="age-link">Khám phá chương trình <i class="bi bi-arrow-right"></i></span></div></a>
<a class="age-card reveal" href="#contact"><img src="https://www.memuro.net/administration/kouhou/morning/2023/09/images/DSC_1.jpg" alt="Học sinh trung học học tập và trao đổi trong lớp" loading="lazy" onerror="this.style.display='none';this.parentElement.classList.add('image-fallback')"><div class="age-content"><span class="age-label">NGƯỜI ĐI LÀM</span><h3>Ứng dụng vào thực tế</h3><p>Nâng cao giao tiếp, mở rộng cơ hội nghề nghiệp và sử dụng tiếng Anh hiệu quả trong công việc.</p><span class="age-link">Khám phá chương trình <i class="bi bi-arrow-right"></i></span></div></a>
</div></div></section>
<section class="section about" id="about"><div class="container about-grid"><div class="about-visual reveal"><img src="https://www.lejardindanglais.com/public/img/medium/unnamed2png_680cf57a97aad.png" alt="Giáo viên tương tác cùng người học trong giờ học tiếng Anh" loading="lazy" onerror="this.style.display='none';this.parentElement.classList.add('image-fallback')"><div class="about-mini"><b>Learn with purpose.</b><span>Học tập có định hướng, tiến bộ qua từng trải nghiệm.</span></div></div><div class="reveal"><span class="eyebrow">Về THỦ KHOA</span><h2 class="heading">Không chỉ học tiếng Anh. Học cách tự tin bước ra thế giới.</h2><p class="lead">THỦ KHOA hướng đến xây dựng môi trường học tập tích cực, nơi mọi người học được khuyến khích chủ động khám phá, thực hành và vận dụng tiếng Anh vào học tập, công việc cũng như đời sống.</p><ul class="check-list"><li><i class="bi bi-check-circle"></i><span><b>Cá nhân hóa lộ trình:</b> Tôn trọng độ tuổi, năng lực và mục tiêu riêng của từng người học.</span></li><li><i class="bi bi-check-circle"></i><span><b>Học đi đôi với thực hành:</b> Tạo cơ hội nghe, nói, đọc, viết trong những ngữ cảnh gần gũi.</span></li><li><i class="bi bi-check-circle"></i><span><b>Ghi nhận sự tiến bộ:</b> Khuyến khích nỗ lực và giúp mỗi người học nhận biết bước tiến của mình.</span></li></ul><a class="btn btn-green" href="#method">Tìm hiểu phương pháp <i class="bi bi-arrow-right"></i></a></div></div></section>
<section class="section experience"><div class="container"><div class="section-top reveal"><span class="eyebrow">Trải nghiệm học tập</span><h2 class="heading">Tiếng Anh sống động<br>qua bốn kỹ năng.</h2><p class="lead">Một môi trường học tập hiệu quả giúp người học ở mọi độ tuổi tiếp xúc với ngôn ngữ đa dạng, thực hành thường xuyên và tự tin sử dụng điều đã học.</p></div><div class="experience-grid">
<article class="experience-card reveal"><span class="exp-icon"><i class="bi bi-headphones"></i></span><small>01 · LISTENING</small><h3>Nghe hiểu</h3><p>Làm quen ngữ điệu, nhận biết thông tin và hiểu tiếng Anh trong ngữ cảnh.</p></article>
<article class="experience-card reveal"><span class="exp-icon"><i class="bi bi-chat-dots"></i></span><small>02 · SPEAKING</small><h3>Giao tiếp</h3><p>Luyện phát âm, phản xạ và diễn đạt suy nghĩ một cách tự nhiên.</p></article>
<article class="experience-card reveal"><span class="exp-icon"><i class="bi bi-book"></i></span><small>03 · READING</small><h3>Đọc hiểu</h3><p>Mở rộng vốn từ, nắm bắt ý chính và phát triển khả năng đọc độc lập.</p></article>
<article class="experience-card reveal"><span class="exp-icon"><i class="bi bi-pencil-square"></i></span><small>04 · WRITING</small><h3>Diễn đạt</h3><p>Rèn cách xây dựng câu, trình bày ý tưởng và viết theo mục đích.</p></article>
</div></div></section>
<section class="section pathway"><div class="container"><div class="section-top reveal"><span class="eyebrow">Hành trình phát triển</span><h2 class="heading">Vững nền tảng – <span class="keep-together">Mở tiềm năng</span> – Chạm đến mục tiêu.</h2><p class="lead">Lấy cảm hứng từ quá trình sinh trưởng của một cái cây, hành trình học tập tại THỦ KHOA được hình dung qua ba chặng phát triển.</p></div><div class="path-grid">
<article class="path-card reveal"><div class="path-img"><img src="https://images.unsplash.com/photo-1455390582262-044cdead277a?auto=format&fit=crop&w=900&q=85" alt="Sách vở và ghi chép học tập" loading="lazy"><span class="path-num">01</span></div><span class="tag">GIAI ĐOẠN 01 · GỐC RỄ</span><h3>Xây nền tảng</h3><p>Củng cố phát âm, từ vựng, ngữ pháp và hình thành thói quen học tập chủ động.</p><div class="chips"><span>Phát âm</span><span>Từ vựng</span><span>Ngữ pháp</span></div></article>
<article class="path-card reveal"><div class="path-img"><img src="https://framerusercontent.com/images/ubaLyxy7X531KSFc2wUla2J7P8.webp?height=960&width=1440" alt="Học sinh học tiếng Anh theo nhóm" loading="lazy"><span class="path-num">02</span></div><span class="tag">GIAI ĐOẠN 02 · THÂN & CÀNH</span><h3>Phát triển năng lực</h3><p>Mở rộng vốn ngôn ngữ, luyện tập bốn kỹ năng và tăng khả năng giao tiếp trong ngữ cảnh.</p><div class="chips"><span>Nghe – Nói</span><span>Đọc – Viết</span><span>Thực hành</span></div></article>
<article class="path-card reveal"><div class="path-img"><img src="https://d34ad2g4hirisc.cloudfront.net/volunteer_positions/photos/000/095/128/main/c4c-img1.jpg" alt="Học sinh hợp tác trong hoạt động học tập" loading="lazy"><span class="path-num">03</span></div><span class="tag">GIAI ĐOẠN 03 · TÁN & QUẢ</span><h3>Bứt phá mục tiêu</h3><p>Vận dụng tiếng Anh tự tin hơn, đánh giá tiến bộ và chuẩn bị cho những cột mốc học tập.</p><div class="chips"><span>Ứng dụng</span><span>Đánh giá</span><span>Tự tin</span></div></article>
</div></div></section>
<section class="section programs" id="programs"><div class="container program-layout"><div class="reveal"><span class="eyebrow" style="color:var(--gold)">Chương trình đào tạo</span><h2 class="heading">Một nền tảng tốt.<br>Nhiều cánh cửa mở ra.</h2><p class="lead">Nội dung học được định hướng theo độ tuổi, trình độ đầu vào và mục tiêu cá nhân – từ giao tiếp đời sống đến học tập và phát triển nghề nghiệp.</p><a class="btn btn-green" href="#contact">Nhận tư vấn lộ trình <i class="bi bi-arrow-right"></i></a></div><div class="program-list reveal"><div class="program-item"><i class="bi bi-stars"></i><b>English Discovery</b><small>Khơi gợi hứng thú và làm quen tiếng Anh cho trẻ em.</small></div><div class="program-item"><i class="bi bi-chat-square-heart"></i><b>English Communication</b><small>Phát triển phản xạ và khả năng giao tiếp trong tình huống thực tế.</small></div><div class="program-item"><i class="bi bi-journal-check"></i><b>English Foundation</b><small>Củng cố từ vựng, ngữ pháp và các kỹ năng ngôn ngữ cốt lõi.</small></div><div class="program-item"><i class="bi bi-bullseye"></i><b>English Achievement</b><small>Phát triển tiếng Anh theo mục tiêu học tập, chứng chỉ hoặc công việc.</small></div></div></div></section>
<section class="section" id="method"><div class="container teacher-grid"><div class="teacher-photo reveal"><img src="https://prcdn.freetls.fastly.net/release_image/28894/412/28894-412-90c7302a4bed148dd4516d39aa6ccb11-650x434.jpg?auto=webp&fit=bounds&format=jpeg&height=480&width=720" alt="Giáo viên đồng hành cùng người học trong hoạt động tiếng Anh" loading="lazy"><div class="teacher-caption"><small>ACTIVE LEARNING · REAL PRACTICE</small><b>Học chủ động.<br>Giao tiếp tự tin.</b></div></div><div class="reveal"><span class="eyebrow">Phương pháp giảng dạy</span><h2 class="heading">Để mỗi giờ học đều tạo nên một bước tiến.</h2><p class="lead">Học ngôn ngữ cần mục tiêu rõ ràng, môi trường khuyến khích tương tác và phản hồi phù hợp với từng người học.</p><div class="method-steps"><div class="method-step"><span class="step-n">01</span><div><b>Khám phá năng lực</b><p>Tìm hiểu trình độ, điểm mạnh và nhu cầu học tập ban đầu.</p></div></div><div class="method-step"><span class="step-n">02</span><div><b>Định hướng lộ trình</b><p>Lựa chọn nội dung và hoạt động phù hợp với trình độ, độ tuổi và mục tiêu.</p></div></div><div class="method-step"><span class="step-n">03</span><div><b>Học qua tương tác</b><p>Khuyến khích trao đổi, hợp tác và vận dụng tiếng Anh thường xuyên.</p></div></div><div class="method-step"><span class="step-n">04</span><div><b>Phản hồi và phát triển</b><p>Ghi nhận tiến bộ, xác định nội dung cần cải thiện và điều chỉnh.</p></div></div></div></div></div></section>
<section class="cta" id="contact"><div class="container"><div class="cta-box"><div class="cta-copy reveal"><span class="eyebrow">Bắt đầu hành trình tiếng Anh</span><h2>Cùng bạn xây dựng nền tảng cho tương lai.</h2><p>Để lại thông tin để THỦ KHOA có thể trao đổi về độ tuổi, nhu cầu và định hướng học tiếng Anh phù hợp với bạn.</p><p><i class="bi bi-shield-check"></i> Thông tin được sử dụng cho mục đích liên hệ tư vấn.</p></div>
<form class="form-card reveal" id="consultForm" novalidate>
    <h3>Đăng ký tư vấn chương trình</h3>

    <div class="field">
        <label for="parentName">Họ và tên phụ huynh / học viên *</label>
        <input
            id="parentName"
            name="parentName"
            type="text"
            required
            autocomplete="name"
            placeholder="Nhập họ và tên"
            maxlength="100"
        >
        <small id="nameError" class="form-note"></small>
    </div>

    <div class="field">
        <label for="phone">Số điện thoại liên hệ *</label>
        <input
            id="phone"
            name="phone"
            type="tel"
            required
            inputmode="numeric"
            pattern="0[0-9]{9}"
            maxlength="10"
            placeholder="Ví dụ: 0912345678"
        >
        <small id="phoneError" class="form-note"></small>
    </div>

    <div class="field">
        <label for="grade">Bạn thuộc nhóm người học nào?</label>
        <select id="grade" name="grade">
            <option value="">Chọn nhóm phù hợp</option>
            <option>Trẻ em / thiếu nhi</option>
            <option>Học sinh THCS – THPT</option>
            <option>Sinh viên</option>
            <option>Người đi làm</option>
            <option>Khác / cần tư vấn thêm</option>
        </select>
    </div>

    <div class="field">
        <label for="need">Nhu cầu quan tâm</label>
        <select id="need" name="need">
            <option>Chưa xác định – cần tư vấn</option>
            <option>Tiếng Anh nền tảng</option>
            <option>Tiếng Anh giao tiếp</option>
            <option>Tiếng Anh theo mục tiêu học tập / công việc</option>
        </select>
    </div>

    <button class="btn btn-green" type="submit" style="width:100%">
        Gửi yêu cầu tư vấn <i class="bi bi-arrow-right"></i>
    </button>

    <div class="form-note">
        Bản xem trước giao diện: thông tin chưa được gửi hoặc lưu.
        Cần kết nối máy chủ để tiếp nhận đăng ký.
    </div>

    <div id="formMessage" role="status" aria-live="polite" class="form-note"></div>
</form>
</div></div></section>
</main>
<footer class="footer"><div class="container"><div class="footer-grid"><div><a class="brand" href="#home"><span class="brand-mark"><i class="bi bi-book-half"></i></span><span class="brand-word">THỦ KHOA<small>ENGLISH EDUCATION</small></span></a><p style="max-width:330px;margin-top:18px">Trung tâm Ngoại ngữ THỦ KHOA – đồng hành cùng người học ở mọi độ tuổi trên hành trình phát triển năng lực tiếng Anh.</p><p><i class="bi bi-geo-alt" style="color:var(--gold)"></i> Đà Nẵng, Việt Nam</p></div><div><h4>Khám phá</h4><p><a href="#about">Về THỦ KHOA</a></p><p><a href="#pathways">Đối tượng học viên</a></p><p><a href="#method">Phương pháp</a></p></div><div><h4>Chương trình</h4><p><a href="#programs">Tiếng Anh nền tảng</a></p><p><a href="#programs">Tiếng Anh giao tiếp</a></p><p><a href="#contact">Tư vấn lộ trình</a></p></div><div><h4>Cổng thành viên</h4><p>Dành cho học viên và giáo viên đang tham gia chương trình tại trung tâm.</p><a class="btn footer-login" href="<?= htmlspecialchars($loginUrl, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($loginLabel, ENT_QUOTES, 'UTF-8') ?> <i class="bi bi-box-arrow-in-right"></i></a></div></div><div class="footer-bottom"><span>© 2026 Trung tâm Ngoại ngữ THỦ KHOA.</span><span>Vững nền tảng · Tự tin hội nhập</span></div></div></footer>
<button class="backtop" id="backTop" aria-label="Lên đầu trang"><i class="bi bi-arrow-up"></i></button>
<script>
const nav=document.getElementById('siteNav'),toggle=document.getElementById('menuToggle'),links=document.getElementById('navLinks'),back=document.getElementById('backTop');
toggle.addEventListener('click',()=>{links.classList.toggle('open');toggle.innerHTML=links.classList.contains('open')?'<i class="bi bi-x-lg"></i>':'<i class="bi bi-list"></i>'});
links.querySelectorAll('a').forEach(a=>a.addEventListener('click',()=>{links.classList.remove('open');toggle.innerHTML='<i class="bi bi-list"></i>'}));
function scrollUI(){nav.classList.toggle('scrolled',scrollY>15);back.classList.toggle('show',scrollY>450)}addEventListener('scroll',scrollUI,{passive:true});scrollUI();back.addEventListener('click',()=>scrollTo({top:0,behavior:'smooth'}));
if('IntersectionObserver'in window){const io=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){e.target.classList.add('visible');io.unobserve(e.target)}}),{threshold:.12});document.querySelectorAll('.reveal').forEach(el=>io.observe(el))}else document.querySelectorAll('.reveal').forEach(el=>el.classList.add('visible'));

const consultForm = document.getElementById('consultForm');
const formMessage = document.getElementById('formMessage');

const nameInput = document.getElementById('parentName');
const phoneInput = document.getElementById('phone');

const nameError = document.getElementById('nameError');
const phoneError = document.getElementById('phoneError');

// Không tự động thay đổi nội dung khi đang gõ họ tên.
// Việc lọc ký tự trong sự kiện input có thể làm gián đoạn UniKey/EVKey
// khi bộ gõ đang ghép các ký tự tiếng Việt (ví dụ: HUỲNH).
nameInput.addEventListener('input', function () {
    nameError.textContent = '';
    formMessage.textContent = '';
});

// Chỉ cho phép nhập số từ 0 đến 9, tối đa 10 số
phoneInput.addEventListener('input', function () {
    this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);

    phoneError.textContent = '';
    formMessage.textContent = '';
});

// Xóa thông báo lỗi khi người dùng thay đổi lựa chọn
consultForm.addEventListener('change', function () {
    formMessage.textContent = '';
});

// Kiểm tra dữ liệu khi gửi form
consultForm.addEventListener('submit', function (e) {
    e.preventDefault();

    let isValid = true;

    const name = nameInput.value.trim();
    const phone = phoneInput.value.trim();

    nameError.textContent = '';
    phoneError.textContent = '';
    formMessage.textContent = '';

    // Kiểm tra họ tên
    const namePattern = /^[\p{L}\p{M}]+(?:\s+[\p{L}\p{M}]+)*$/u;

    if (name === '') {
        nameError.textContent = 'Vui lòng nhập họ và tên.';
        nameError.style.color = '#a34e3c';
        isValid = false;
    } else if (!namePattern.test(name)) {
        nameError.textContent =
            'Họ tên chỉ được chứa chữ cái và khoảng trắng.';
        nameError.style.color = '#a34e3c';
        isValid = false;
    }

    // Kiểm tra số điện thoại
    const phonePattern = /^0[0-9]{9}$/;

    if (phone === '') {
        phoneError.textContent = 'Vui lòng nhập số điện thoại.';
        phoneError.style.color = '#a34e3c';
        isValid = false;
    } else if (!phonePattern.test(phone)) {
        phoneError.textContent =
            'Số điện thoại phải có đúng 10 chữ số và bắt đầu bằng số 0.';
        phoneError.style.color = '#a34e3c';
        isValid = false;
    }

    if (!isValid) {
        return;
    }

    formMessage.textContent =
        'Thông tin đã được kiểm tra hợp lệ. Đây là bản demo, chưa gửi đến máy chủ.';

    formMessage.style.color = '#42684a';
});

// Keep a graceful visual fallback if a remote photo is unavailable.
document.querySelectorAll('img').forEach(img=>{img.addEventListener('error',()=>{img.style.display='none';img.parentElement.classList.add('image-fallback')},{once:true});});
</script>
<style>.photo-fallback{background:linear-gradient(135deg,#b9cdb7,#e7d9c5)!important}.photo-fallback:before{content:'ENGLISH CLASSROOM';position:absolute;inset:0;display:grid;place-items:center;color:#20382d;font-weight:900;letter-spacing:.15em;font-size:1rem}</style>

<style>.pathway .section-top .heading .keep-together{white-space:nowrap;display:inline-block}</style>
</body></html>
