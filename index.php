<?php
if (!function_exists('local_blog_image')) {
    function local_blog_image($preferred, $fallback) {
        return file_exists(__DIR__ . '/' . $preferred) ? $preferred : $fallback;
    }
}
$company = "Mithila Softech";
$tagline = "Digital Power. Business Ki Seva";
$logo_path = "assets/image/ms.png"; 
$year = date("Y");
$sectors = [
    ["name" => "Education", "img" => "assets/image/eduction.jpg", "icon" => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>'],
    ["name" => "Healthcare", "img" => "assets/image/medical.jpg", "icon" => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>'],
    ["name" => "Finance", "img" => "assets/image/finance.png", "icon" => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>'],
    ["name" => "Retail & E-commerce", "img" => "assets/image/eommerce.jpg", "icon" => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>'],
    ["name" => "Real Estate", "img" => "assets/image/realestate.jpg", "icon" => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M9 8h1"/><path d="M9 12h1"/><path d="M9 16h1"/><path d="M14 8h1"/><path d="M14 12h1"/><path d="M14 16h1"/><path d="M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"/></svg>'],
    ["name" => "Agriculture", "img" => "assets/image/agriculture.jpg", "icon" => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>'],
    ["name" => "IT & Startups", "img" => "assets/image/it-startups.jpg", "icon" => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>'],
    ["name" => "Logistics", "img" => "assets/image/logistics.jpg", "icon" => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>'],
    ["name" => "Travel & Tourism", "img" => "assets/image/travel.jpg", "icon" => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.8 19.2L16 11l3.5-3.5C21 6 21.5 4 21 3c-.5-.5-2.5 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.2-1.1.6L3 8l6 5-4 4-3-1-1 1 3 4 4 3 1-1-1-3 4-4 5 6l1.2-.7c.4-.2.7-.6.6-1.1z"/></svg>']
];
$serviceSpread = [
    ["icon"=>"01","title"=>"Web Development","desc"=>"Modern, responsive business websites and portals tailored for your brand."],
    ["icon"=>"02","title"=>"Digital Marketing","desc"=>"SEO, social media, paid ads, and campaigns that generate leads and growth."],
    ["icon"=>"03","title"=>"Mobile Apps","desc"=>"Android-friendly app solutions and customer-facing mobile experiences."],
    ["icon"=>"04","title"=>"Custom Software","desc"=>"CRM, dashboards, automation tools, and software built around your operations."]
];
$plans = [
    ["title"=>"Static Website","price"=>"4,999","desc"=>"Best for small businesses and new startups.","features"=>["3-5 responsive pages","Home, About, Services, Contact","Basic SEO setup","Fast delivery"],"popular"=>false],
    ["title"=>"Dynamic Website","price"=>"7,999","desc"=>"Great for growing businesses with content updates.","features"=>["Admin dashboard","Blog or services management","Mobile responsive design","Launch support"],"popular"=>true],
    ["title"=>"E-Commerce Website","price"=>"21,999","desc"=>"Complete online store setup for retailers and brands.","features"=>["Product catalog","Cart and checkout","Order dashboard","SEO optimized"],"popular"=>false],
    ["title"=>"Mobile Application","price"=>"49,999","desc"=>"Custom mobile app for your service or business idea.","features"=>["Android-ready","User-friendly screens","API integration","Launch assistance"],"popular"=>false],
    ["title"=>"CRM Software","price"=>"69,999","desc"=>"Manage leads, teams, and follow-ups in one place.","features"=>["Lead tracking","Reports and analytics","Role-based access","Workflow automation"],"popular"=>false],
    ["title"=>"Digital Marketing","price"=>"8,999","suffix"=>"/month","desc"=>"Monthly visibility and growth package for businesses.","features"=>["Social media support","SEO and content","Ad campaign help","Monthly reporting"],"popular"=>false]
];
$stats = [
    ["number"=>"60","label"=>"Technologies Mastered", "icon"=>"&#128187;"],
    ["number"=>"50","label"=>"Team Strength", "icon"=>"&#128101;"],
    ["number"=>"100","label"=>"Clients Worldwide", "icon"=>"&#127757;"],
    ["number"=>"20","label"=>"Services Offered", "icon"=>"&#9881;&#65039;"],
];
$awards = [
    ["name" => "GeM", "img" => "assets/image/gem.png"],
    ["name" => "Ministry of MSME", "img" => "assets/image/MSMElogo.png"],
    ["name" => "#startupindia", "img" => "assets/image/StartupIndia.png"],
    ["name" => "STARTUP BIHAR", "img" => "assets/image/startUpBihar.png"],
    ["name" => "ISO Certified", "img" => "assets/image/iso-certified.png"],
];
$clients = [
    ["name" => "L&T", "img" => "assets/image/l-and-t.png"],
    ["name" => "Wipro", "img" => "assets/image/wipro_logo.png"],
    ["name" => "Tech Mahindra", "img" => "assets/image/tech_mahindra_logo.png"],
    ["name" => "Virtusa", "img" => "assets/image/virtusa_logo.png"],
    ["name" => "Harman", "img" => "assets/image/harman_logo.png"],
    ["name" => "Hexaware", "img" => "assets/image/hexaware_logo.png"],
    ["name" => "NYC", "img" => "assets/image/nyclogo.png"], 
    ["name" => "Think Sys", "img" => "assets/image/thinksys.jpg"],
    ["name" => "Aski Inc", "img" => "assets/image/askilogoo.png"],
    ["name" => "Looks Salon - Bailey Road", "img" => "assets/image/looks-salon-bailey-road.jpg"],
    ["name" => "Somnath Group", "img" => "assets/image/somnath-group-logo.png"],
    ["name" => "India Cultural and Spiritual Center", "img" => "assets/image/icsc-logo.jpeg"],
    ["name" => "New World Condo 3", "img" => "assets/image/new-world-condo-3-logo.jpg"],
    ["name" => "MSIX Engineering & Design Solution", "img" => "assets/image/msix-engineering-design-solution-logo.png"],
];
$partners = [
    ["name" => "AWS"],
    ["name" => "Azure"],
    ["name" => "Google Cloud"],
    ["name" => "ServiceNow"],
    ["name" => "SAP"],
    ["name" => "Databricks"],
    ["name" => "Vue.ai"],
    ["name" => "Actian"],
    ["name" => "OneStream"],
    ["name" => "Salesforce"],
    ["name" => "Snowflake"],
    ["name" => "Elemica"],
];
require_once __DIR__ . '/blogs-data.php';
$testimonials = [
    ["name" => "Info somnath", "role" => "Customer", "text" => "Outstanding SEO agency! Mithila Softech helped us fix our website's technical SEO, optimize our content, and significantly increase our organic search traffic. They provide excellent monthly reports, clear communication, and most importantly real results. If you want your website to rank higher on Google, they are the team to trust.", "link" => "", "img" => "assets/image/ms.png", "company_name" => "Somnath Enterprises (Patna, Bihar)", "company_logo" => "assets/image/somnath-group-logo.png"],
    ["name" => "Asena Bulbul", "role" => "Customer", "text" => "I’m absolutely thrilled with my new website! Manish and his team did such an amazing job from start to finish. They were incredibly thorough, professional and attentive to every little detail. They really took the time to understand my vision and brought it to life perfectly. The whole process was so smooth and enjoyable, and I’m beyond happy with the final result. The website looks professional, modern and exactly how I envisioned it. I would highly recommend Manish and his team to anyone looking for a new website or wanting to give their current website a complete refresh. They are fantastic to work with!", "link" => "", "img" => "assets/image/ms.png", "company_name" => "Mirawellness ( Australia)", "company_bold" => true],
    ["name" => "Deepak Mishra", "role" => "Founder and CEO", "text" => "I had a really good experience with Mithila Softtech Company. The team is helpful, friendly, and easy to communicate with. They understand requirements well and deliver the work on time without compromising on quality. Overall, it's a reliable company with a positive work approach. I would definitely recommend Mithila Softtech to others.", "link" => "https://share.google/PYO50A25Sab77pOy5", "img" => "assets/image/deepak_mishra.jpg", "company_name" => "OGRIC (Forbesganj, Araria, Bihar , India)", "company_logo" => "assets/image/ogric-logo.png"],
    ["name" => "Pramod Kumar", "role" => "Customer", "text" => "Good experience overall. The team was cooperative, patient, and focused on understanding our business requirements before starting the work.", "link" => "https://share.google/mRT25cRYPsquMdwQT", "img" => "assets/image/pramod_kumar.jpg"],
    ["name" => "Namrata", "role" => "Customer", "text" => "Mithila Softech helped improve our website structure and local SEO. We noticed better engagement after implementing their suggestions.", "link" => "https://share.google/J6DHkkc3mdBdsAuPv", "img" => "assets/image/namrata.jpg"],
    ["name" => "Anshika Singh", "role" => "Customer", "text" => "Had a great experience working with Mithila Softech. Their team explained the SEO process clearly and helped improve our website visibility. Communication was smooth throughout the project.", "link" => "https://share.google/vOJPK0RddwMq5CkKd", "img" => "assets/image/anshika_singh.jpg"],
    ["name" => "The Abhishek Sharma", "role" => "Customer", "text" => "Mithila Softech stands out for their industry-specific approach. They don't offer a one-size-fits-all solution - they actually understand your sector and build accordingly. Clean communication, timely delivery, and real results. Would definitely work with them again.", "link" => "https://share.google/Tlfx2H8cOBZ0rlW2H", "img" => "assets/image/abhishek_sharma.jpg"],
    ["name" => "Ragini Mishra", "role" => "Customer", "text" => "The team is creative and understands branding well. They helped us improve our social media presence and website performance.", "link" => "https://share.google/cuLmepYkySKJUF3WA", "img" => "assets/image/ragini_mishra.jpg"],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Custom Software & IT Company India | Mithila Softech</title>
    <meta name="description" content="Mithila Softech delivers custom software, web, mobile apps &amp; digital marketing services to help businesses grow with scalable IT solutions.">
    <meta name="keywords" content="IT company India, software development, web development, app development">
    <meta name="google-site-verification" content="1SrAUt6GmwQvp5YRcm5h9gDUgdBxu4AaoeSRf5FZLLw" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="icon" href="assets/image/favicon.jpg" type="image/jpeg">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="services.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="princing.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="coreservices.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <style>
        /* Secondary/Highlight Elements */
        .popular-pill { background-color: var(--brand-secondary) !important; }
        
        /* Typography Updates */
        .price { color: var(--brand-primary); }
        .price span { color: var(--brand-secondary); }
        .site-footer { border-top: 4px solid var(--brand-primary); }
        .footer-badge-wrap .round-badge { background: var(--brand-secondary); }
        

        /* Sectors Manual Scrolling Slider with Buttons */
        .sector-slider-wrapper {
            position: relative;
            margin-top: 12px;
            padding: 20px 0;
        }
        .sector-track {
            display: flex;
            gap: 24px;
            overflow-x: auto;
            scroll-behavior: smooth;
            scrollbar-width: none; /* Firefox */
            -ms-overflow-style: none;  /* IE and Edge */
            padding: 10px 0; /* Padding to prevent box-shadow clipping */
        }
        .sector-track::-webkit-scrollbar {
            display: none; /* Chrome, Safari and Opera */
        }
        .sector-slider-wrapper .sector-card {
            width: 280px;
            flex-shrink: 0;
            background: #ffffff;
            border-radius: 24px;
            border: 1px solid rgba(0,0,0,0.05);
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            cursor: pointer;
            overflow: hidden;
        }
        .sector-slider-wrapper .sector-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(29, 78, 158, 0.12);
            border-color: var(--brand-primary);
        }
        .sector-img-wrap {
            width: 100%;
            height: 160px;
            overflow: hidden;
        }
        .sector-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .sector-slider-wrapper .sector-card:hover .sector-img-wrap img {
            transform: scale(1.1);
        }
        .sector-content {
            padding: 0 20px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0;
            width: 100%;
        }
        .sector-slider-wrapper .sector-icon-wrap {
            width: 56px; height: 56px; display: grid; place-items: center;
            background: #ffffff; border: 2px solid #ffffff;
            border-radius: 50%; color: var(--brand-primary);
            transition: all 0.4s ease;
            margin-top: -48px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            position: relative;
            z-index: 2;
        }
        .sector-slider-wrapper .sector-card:hover .sector-icon-wrap {
            background: linear-gradient(135deg, var(--brand-primary), var(--brand-secondary));
            color: #ffffff;
            transform: scale(1.15) rotate(5deg);
            box-shadow: 0 10px 20px rgba(29, 78, 158, 0.25);
        }
        .sector-slider-wrapper .sector-name {
            font-weight: 800; color: var(--text-dark); font-size: 1.1rem; margin-top: 0;
        }
        .scroll-btn {
            position: absolute; top: 50%; transform: translateY(-50%);
            width: 52px; height: 52px; border-radius: 50%;
            background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(8px);
            border: 1px solid rgba(29, 78, 158, 0.15); box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            color: var(--brand-primary); display: flex; align-items: center; justify-content: center;
            cursor: pointer; z-index: 10;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .scroll-btn:hover {
            background: var(--brand-primary);
            color: #ffffff;
            box-shadow: var(--shadow-strong);
            transform: translateY(-50%) scale(1.1);
        }
        .prev-btn { left: -26px; }
        .next-btn { right: -26px; }
        @media (max-width: 1200px) {
            .prev-btn { left: 5px; }
            .next-btn { right: 5px; }
        }
        @media (max-width: 768px) {
            .scroll-btn { width: 36px; height: 36px; }
            .prev-btn { left: 4px; }
            .next-btn { right: 4px; }
        }

        /* Awards & Recognition Section (Slider) */
        .awards-section {
            background-color: #f8f9fa;
        }
        .awards-slider {
            overflow: hidden;
            margin-top: 8px;
            padding: 15px 0; /* Padding prevents hover shadows from clipping */
        }
        .awards-track {
            display: flex;
            gap: 24px;
            width: max-content;
            animation: scrollAwards 18s linear infinite;
        }
        /* Pause animation on hover or click (active) */
        .awards-track:hover, .awards-track:active {
            animation-play-state: paused;
        }
        .award-item {
            flex-shrink: 0;
            padding: 0 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 110px;

            transition: transform 0.3s ease;
        }
        .award-item:hover {
            transform: translateY(-5px) scale(1.05);
        }
        .award-item img {
            width: auto;
            max-width: 240px;
            height: 70px;
            object-fit: contain;
        }
        .award-item strong {
            font-size: 0.9rem;
            text-align: center;
        }
        @keyframes scrollAwards {
            0% { transform: translateX(0); }
            100% { transform: translateX(calc(-50% - 12px)); } /* Shift by half width minus half the 24px gap */
        }
        @media (max-width: 768px) {
            .awards-track { gap: 16px; }
            .award-item img { max-width: 150px; height: 50px; }
            .award-item { min-height: 80px; padding: 0 10px; }
            @keyframes scrollAwards {
                0% { transform: translateX(0); }
                100% { transform: translateX(calc(-50% - 8px)); }
            }
        }
        @media (max-width: 480px) {
            .awards-track { gap: 12px; }
            .award-item img { max-width: 120px; height: 40px; }
            .award-item { min-height: 60px; padding: 0 8px; }
            @keyframes scrollAwards {
                0% { transform: translateX(0); }
                100% { transform: translateX(calc(-50% - 6px)); }
            }
        }

        /* UNIFORM HOMEPAGE SECTION SPACING */
        /* Change this padding value below to instantly increase or decrease the gap for ALL sections equally */
        .section {
            padding: 36px 0 !important; 
        }
        
        /* Consistent uniform spacing for elements inside sections */
        .section-heading.center {
            margin-bottom: 14px !important;
        }
        .spread-cards, .awards-slider, .sector-slider-wrapper {
            margin-top: 12px !important;
        }
        #partners .cs-grid {
            margin-top: 40px !important;
        }
        
        /* Blog Customizations */
        .blog-card {
            background: var(--card, #ffffff); border: 1px solid var(--line, #e2e8f0); border-radius: 24px;
            overflow: hidden; box-shadow: var(--shadow, 0 10px 30px rgba(0,0,0,0.05)); display: flex; flex-direction: column;
            transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.5s ease, border-color 0.5s ease;
            position: relative; cursor: pointer;
            --blog-gradient: linear-gradient(135deg, var(--green-dark, #15803d) 0%, var(--blue-dark, #1e3a8a) 100%);
        }
        .blog-card:hover { transform: translateY(-10px); box-shadow: 0 24px 56px rgba(0,0,0,0.12); border-color: transparent; }
        .blog-card-accent { position: absolute; top: 0; left: 0; right: 0; height: 4px; background: var(--blog-gradient); z-index: 3; transition: opacity 0.3s ease; }
        .blog-card:hover .blog-card-accent { opacity: 0; }
        .blog-thumb-wrap { width: 100%; height: auto; aspect-ratio: 16 / 9; overflow: hidden; position: relative; z-index: 2; background: #020617; border-radius: 20px; border: 1px solid rgba(15, 23, 42, 0.12); box-shadow: 0 14px 34px rgba(15, 23, 42, 0.12); }
        .blog-thumb { width: 100%; height: 100%; object-fit: contain; transition: none; background: #020617; border-radius: inherit; }
        .blog-thumb.blog-thumb-contain { object-fit: contain; background: #020617; }
        .blog-card .blog-thumb-wrap, .blog-card .blog-thumb-wrap .blog-thumb { background: #fff !important; }
        .blog-thumb-wrap.is-wide { aspect-ratio: 2 / 1 !important; background: #fff !important; }
        .blog-thumb-wrap.is-wide .blog-thumb { background: #fff !important; object-fit: cover !important; }
        .blog-card:hover .blog-thumb { transform: none !important; }
        .blog-card:hover .blog-thumb.blog-thumb-contain { transform: none !important; }
        .blog-content { padding: 28px; display: flex; flex-direction: column; gap: 14px; flex-grow: 1; position: relative; overflow: hidden; z-index: 2; background: #fff; }
        .blog-card-overlay { position: absolute; inset: 0; background: var(--blog-gradient); opacity: 0; transition: opacity 0.5s ease; z-index: 0; }
        .blog-card:hover .blog-card-overlay { opacity: 1; }
        .blog-meta, .blog-content h3, .blog-content p, .blog-read { position: relative; z-index: 2; }
        .blog-meta { display: flex; gap: 12px; align-items: center; flex-wrap: wrap; font-size: 0.85rem; }
        .blog-category { background: var(--blue-transparent, rgba(30, 58, 138, 0.1)); color: var(--blue-dark, #1e3a8a); border-radius: 999px; padding: 4px 10px; font-size: 0.75rem; font-weight: 700; transition: all 0.4s ease; }
        .blog-date { color: var(--muted, #64748b); font-weight: 600; transition: color 0.4s ease; }
        .blog-card:hover .blog-category { background: rgba(255,255,255,0.2); color: #fff; }
        .blog-card:hover .blog-date { color: rgba(255,255,255,0.8); }
        .blog-content h3 { color: var(--text, #0f172a); font-size: 1.15rem; font-weight: 800; line-height: 1.4; margin: 0; transition: color 0.4s ease; }
        .blog-card:hover .blog-content h3 { color: #fff; }
        .blog-content p { color: var(--muted, #64748b); font-size: 0.9rem; line-height: 1.6; margin: 0; transition: color 0.4s ease; }
        .blog-content p.blog-excerpt { min-height: 90px; display: -webkit-box; -webkit-line-clamp: 4; -webkit-box-orient: vertical; overflow: hidden; }
        .blog-card:hover .blog-content p { color: rgba(255,255,255,0.8); }
        .blog-read { color: var(--green, #16a34a); font-size: 0.95rem; font-weight: 700; display: inline-flex; align-items: center; gap: 8px; margin-top: 10px; transition: gap 0.3s ease, color 0.4s ease; text-decoration: none; }
        .blog-card:hover .blog-read { gap: 12px !important; color: #fff !important; }
        
        /* Blog Slider Components */
        .blog-slider-wrapper { position: relative; margin-top: 12px; padding: 20px 0; }
        .blog-track { display: flex; gap: 24px; overflow-x: auto; scroll-behavior: smooth; scrollbar-width: none; -ms-overflow-style: none; padding: 10px 0; }
        .blog-track::-webkit-scrollbar { display: none; }
        .blog-track .blog-card { width: 280px; flex-shrink: 0; }
        .blog-track .blog-thumb-wrap { height: auto; aspect-ratio: 16 / 9; }
        .blog-track .blog-content { padding: 20px; gap: 12px; }
        
        @media (max-width: 768px) {
            .section {
                padding: 24px 0 !important; /* Mobile uniform gap */
            }
        }
    </style>
    <link rel="canonical" href="https://www.mithilasoftech.com/" />
</head>
<body>
    <?php include 'headerhome.php'; ?>
    <main>
        <h1 style="position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0,0,0,0); border: 0;">Custom Software Development &amp; IT Solutions Company in India</h1>
        <?php 
        $hero_heading_tag = 'h2';
        $hero_title = 'Transforming Ideas into <br><span class="hero-headline-bold">Digital <span class="hero-headline-accent">Success</span></span>';
        include 'herohome.php'; 
        ?>
        
        <section class="section sectors-section reveal" id="sectors">
            <div class="container">
                <div class="section-heading center">
                    <span class="eyebrow">Industries We Serve</span>
                    <h2>Transforming Challenges <span>Across Different Sectors</span></h2>
                    <p>Delivering tailored IT and digital solutions to empower businesses, organizations, and entities across various industries.</p>
                    
                   
                </div>
                <div class="sector-slider-wrapper reveal">
                    <button class="scroll-btn prev-btn" aria-label="Scroll Left" onclick="scrollSectors(-304)">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                    </button>
                    
                    <div class="sector-track" id="sectorTrack">
                        <!-- Single Set of Cards -->
                        <?php foreach ($sectors as $index => $sector): ?>
                            <article class="sector-card" onclick="window.location.href='industry.php'">
                                <div class="sector-img-wrap">
                                    <?php if ($sector['name'] === 'Agriculture'): ?>
                                    <img src="assets/image/agriculture.jpg" alt="Mithila Softech IT solutions team" style="width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.5s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                                    <?php else: ?>
                                        <img src="<?php echo htmlspecialchars($sector['img']); ?>" alt="<?php echo htmlspecialchars($sector['name']); ?> IT services company office India" loading="lazy" />
                                    <?php endif; ?>
                                </div>
                                <div class="sector-content">
                                    <div class="sector-icon-wrap">
                                        <span class="sector-icon"><?php echo $sector["icon"]; ?></span>
                                    </div>
                                    <span class="sector-name"><?php echo $sector["name"]; ?></span>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <button class="scroll-btn next-btn" aria-label="Scroll Right" onclick="scrollSectors(304)">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    </button>
                </div>
                <div class="center-action" style="margin-top: 10px; text-align: center;">
                <a href="industry" class="button button-secondary btn-shine" style="border-radius: 999px; padding: 12px 32px; font-weight: 700;">Explore Industry Solutions -></a>
                </div>
            </div>
        </section>

        <script>
            function scrollSectors(dir) {
                const track = document.getElementById('sectorTrack');
                if (track) {
                    const card = track.querySelector('.sector-card');
                    const gap = parseInt(window.getComputedStyle(track).gap) || 24;
                    const scrollAmount = card ? (card.offsetWidth + gap) * Math.sign(dir) : dir;
                    track.scrollBy({ left: scrollAmount, behavior: 'smooth' });
                }
            }
        </script>

        <?php include 'coreserviceshome.php'; ?>
        
        <section class="section blogs-section" id="blogs" style="background: var(--bg-alt, #f8fafc);">
            <div class="container">
                <div class="section-heading center reveal">
                    <span class="eyebrow">Insights & Updates</span>
                    <h2>Our Latest <span>Blogs</span></h2>
                    <p>Stay updated with the latest technology trends, insights, and news from our team.</p>
                </div>
                
                <div class="blog-slider-wrapper">
                    <button class="scroll-btn prev-btn" aria-label="Scroll Left" onclick="scrollBlogs(-304)">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                    </button>
                    <div class="blog-track" id="blogTrack">
                    <?php foreach($blogs as $index => $blog): ?>
                        <article class="blog-card reveal" style="--delay: <?php echo ($index * 0.1); ?>s;" onclick="window.location.href='<?php echo htmlspecialchars($blog['link'] ?? 'https://www.mithilasoftech.com/blog'); ?>'">
                            <div class="blog-card-accent"></div>
                            <div class="blog-thumb-wrap<?php echo !empty($blog['wide']) ? ' is-wide' : ''; ?>">
                                <a href="<?php echo htmlspecialchars($blog['link'] ?? 'https://www.mithilasoftech.com/blog'); ?>" style="display: block; width: 100%; height: 100%;">
                                    <img class="blog-thumb blog-thumb-contain" src="<?php echo htmlspecialchars($blog['img']); ?>" alt="<?php echo htmlspecialchars($blog['title']); ?>" loading="lazy" onerror="this.onerror=null;this.src='https://placehold.co/600x400/e5e7eb/6b7280?text=Image+Unavailable';" />
                                </a>
                            </div>
                            <div class="blog-content">
                                <div class="blog-card-overlay"></div>
                                <div class="blog-meta">
                                    <span class="blog-category"><?php echo htmlspecialchars($blog['category']); ?></span>
                                    <span class="blog-date"><?php echo htmlspecialchars($blog['date']); ?></span>
                                </div>
                                <h3><a href="<?php echo htmlspecialchars($blog['link'] ?? 'https://www.mithilasoftech.com/blog'); ?>" style="color: inherit; text-decoration: none;"><?php echo htmlspecialchars($blog['title']); ?></a></h3>
                                <p class="blog-excerpt"><?php echo htmlspecialchars($blog['excerpt']); ?></p>
                                <a href="<?php echo htmlspecialchars($blog['link'] ?? 'https://www.mithilasoftech.com/blog'); ?>" class="blog-read">Read More &rarr;</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                    </div>
                    <button class="scroll-btn next-btn" aria-label="Scroll Right" onclick="scrollBlogs(304)">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    </button>
                </div>
                
                <script>
                    function scrollBlogs(dir) {
                        const track = document.getElementById('blogTrack');
                        if (track) {
                            const card = track.querySelector('.blog-card');
                            const gap = parseInt(window.getComputedStyle(track).gap) || 24;
                            const scrollAmount = card ? (card.offsetWidth + gap) * Math.sign(dir) : dir;

                            const isAtEnd = Math.ceil(track.scrollLeft + track.clientWidth) >= track.scrollWidth - 10;
                            const isAtStart = track.scrollLeft <= 10;

                            if (dir > 0 && isAtEnd) {
                                track.scrollTo({ left: 0, behavior: 'smooth' });
                            } else if (dir < 0 && isAtStart) {
                                track.scrollTo({ left: track.scrollWidth, behavior: 'smooth' });
                            } else {
                                track.scrollBy({ left: scrollAmount, behavior: 'smooth' });
                            }
                        }
                    }

                    document.addEventListener('DOMContentLoaded', () => {
                        let blogAutoScroll = setInterval(() => scrollBlogs(304), 3500);
                        const blogWrapper = document.querySelector('.blog-slider-wrapper');
                        
                        if (blogWrapper) {
                            blogWrapper.addEventListener('mouseenter', () => clearInterval(blogAutoScroll));
                            blogWrapper.addEventListener('mouseleave', () => {
                                clearInterval(blogAutoScroll);
                                blogAutoScroll = setInterval(() => scrollBlogs(304), 3500);
                            });
                            
                            // Touch events for mobile
                            blogWrapper.addEventListener('touchstart', () => clearInterval(blogAutoScroll), { passive: true });
                            blogWrapper.addEventListener('touchend', () => {
                                clearInterval(blogAutoScroll);
                                blogAutoScroll = setInterval(() => scrollBlogs(304), 3500);
                            }, { passive: true });
                        }
                    });
                </script>

                <div class="center-action" style="margin-top: 10px; text-align: center;">
                    <a href="blog" class="button button-secondary btn-shine" style="border-radius: 999px; padding: 12px 32px; font-weight: 700;">View All Blogs -></a>
                </div>
            </div>
        </section>

        <section class="section awards-section" id="awards">
            <div class="container">
                <div class="section-heading center reveal">
                    <h2>Awards & <span>Recognition</span></h2>
                    <p>Celebrated for excellence in delivering technologies industry.</p>
                </div>
                <div class="awards-slider reveal">
                    <div class="awards-track">
                        <!-- Original Set -->
                        <?php foreach($awards as $award): ?>
                            <article class="award-item">
                                <?php if(!empty($award['img'])): ?>
                                    <img src="<?php echo htmlspecialchars($award['img']); ?>" alt="<?php echo htmlspecialchars($award['name']); ?>" />
                                <?php else: ?>
                                    <strong><?php echo htmlspecialchars($award['name']); ?></strong>
                                <?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                        <!-- Duplicated Set for infinite seamless scrolling -->
                        <?php foreach($awards as $award): ?>
                            <article class="award-item" aria-hidden="true">
                                <?php if(!empty($award['img'])): ?>
                                    <img src="<?php echo htmlspecialchars($award['img']); ?>" alt="<?php echo htmlspecialchars($award['name']); ?>" />
                                <?php else: ?>
                                    <strong><?php echo htmlspecialchars($award['name']); ?></strong>
                                <?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- Partner Ecosystem Section styled like Core Services -->
        <section class="section cs-section" id="partners" style="background: linear-gradient(180deg, #f8f9fa 0%, #ffffff 100%);">
            <div class="cs-bg-orb1" style="background: radial-gradient(circle, rgba(152,55,212,0.06) 0%, transparent 70%); left: -80px; right: auto;"></div>
            <div class="cs-bg-orb2" style="background: radial-gradient(circle, rgba(34,168,75,0.08) 0%, transparent 70%); right: -60px; left: auto;"></div>

            <div class="cs-container">
                <div class="section-heading center cs-reveal" style="margin-bottom: 36px;">
            <span class="eyebrow" style="background: rgba(29, 78, 158, 0.08); color: var(--brand-secondary); border: 1px solid rgba(29, 78, 158, 0.15); padding: 6px 16px; border-radius: 100px; font-size: 0.75rem; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; margin-bottom: 12px; display: inline-block;">Clients</span>
                    <h2>Our <span>Clients</span></h2>
                    <p>We collaborate with global technology leaders to deliver robust, scalable, and secure solutions.</p>
                </div>

                <div class="awards-slider reveal">
                    <div class="awards-track" style="animation-direction: reverse;">
                        <!-- Original Set -->
                        <?php foreach($clients as $client): ?>
                            <article class="award-item">
                                <?php if(!empty($client['img'])): ?>
                                    <img src="<?php echo htmlspecialchars($client['img']); ?>" alt="<?php echo htmlspecialchars($client['name']); ?>" />
                                <?php else: ?>
                                    <strong><?php echo htmlspecialchars($client['name']); ?></strong>
                                <?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                        <!-- Duplicated Set for infinite seamless scrolling -->
                        <?php foreach($clients as $client): ?>
                            <article class="award-item" aria-hidden="true">
                                <?php if(!empty($client['img'])): ?>
                                    <img src="<?php echo htmlspecialchars($client['img']); ?>" alt="<?php echo htmlspecialchars($client['name']); ?>" />
                                <?php else: ?>
                                    <strong><?php echo htmlspecialchars($client['name']); ?></strong>
                                <?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <?php
            $googleReviewsUrl = "https://www.google.com/search?kgmid=/g/11jyz0dkq2&hl=en-IN&q=Mithila+Softech&shem=epsd1,esd2e,ltae,rimspwouoe&shndl=30&source=sh/x/loc/osrp/m5/1&kgs=3d630f2ec21d4450&utm_source=epsd1,esd2e,ltae,rimspwouoe,sh/x/loc/osrp/m5/1";
            $googleGIcon = '<svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.2-2.27H12v4.3h6.45a5.52 5.52 0 0 1-2.39 3.62v3.01h3.87c2.26-2.08 3.56-5.15 3.56-8.66Z"/><path fill="#34A853" d="M12 24c3.24 0 5.95-1.07 7.93-2.91l-3.87-3.01c-1.07.72-2.44 1.15-4.06 1.15-3.12 0-5.77-2.11-6.72-4.95H1.28v3.1A12 12 0 0 0 12 24Z"/><path fill="#FBBC05" d="M5.28 14.28A7.2 7.2 0 0 1 4.9 12c0-.79.14-1.56.38-2.28v-3.1H1.28A12 12 0 0 0 0 12c0 1.94.46 3.77 1.28 5.38l4-3.1Z"/><path fill="#EA4335" d="M12 4.77c1.76 0 3.34.61 4.58 1.8l3.43-3.43C17.94 1.19 15.23 0 12 0A12 12 0 0 0 1.28 6.62l4 3.1C6.23 6.88 8.88 4.77 12 4.77Z"/></svg>';
            $visibleTestimonials = array_slice($testimonials, 0, 3);
        ?>
        <section class="ms-testimonials-section" id="testimonials">
            <div class="mst-container">
                <div class="mst-heading">
                    <span class="mst-eyebrow">
                        <span class="mst-google-icon"><?php echo $googleGIcon; ?></span>
                        Google Reviews
                    </span>
                    <h2>What Our Clients <span>Say</span></h2>
                    <p>Real experiences from businesses and clients who have worked with Mithila Softech.</p>
                </div>

                <div class="mst-rating-box">
                    <div class="mst-rating-number">4.9</div>
                    <div class="mst-rating-details">
                        <div class="mst-stars" aria-label="4.9 out of 5 stars">&#9733; &#9733; &#9733; &#9733; &#9733;</div>
                        <span>Based on Google Reviews</span>
                    </div>
                    <div class="mst-google-logo">
                        <?php echo $googleGIcon; ?>
                        <span>Google</span>
                    </div>
                </div>

                <div class="mst-reviews-grid">
                    <?php foreach ($visibleTestimonials as $t): ?>
                        <?php
                            $name = trim((string)($t['name'] ?? 'Client'));
                            $initial = strtoupper(substr($name, 0, 1)) ?: 'C';
                            $subtitle = !empty($t['company_name']) ? $t['company_name'] : (!empty($t['role']) && $t['role'] !== 'Customer' ? $t['role'] : 'Google Review');
                            $rawText = (string)($t['text'] ?? '');
                            $safeText = htmlspecialchars($rawText);
                            $limit = 165;
                            $isLong = strlen($rawText) > $limit;
                            $cutPos = $isLong ? strrpos(substr($rawText, 0, $limit), ' ') : false;
                            $shortText = $isLong ? htmlspecialchars(substr($rawText, 0, $cutPos !== false ? $cutPos : $limit)) . '...' : $safeText;
                            $reviewLink = !empty($t['link']) ? htmlspecialchars($t['link']) : '';
                        ?>
                        <article class="mst-review-card">
                            <div class="mst-card-top">
                                <div class="mst-client">
                                    <div class="mst-avatar" aria-hidden="true"><?php echo htmlspecialchars($initial); ?></div>
                                    <div class="mst-client-meta">
                                        <h4>
                                            <?php if ($reviewLink): ?>
                                                <a href="<?php echo $reviewLink; ?>" target="_blank" rel="noopener noreferrer" title="View original review"><?php echo htmlspecialchars($name); ?></a>
                                            <?php else: ?>
                                                <?php echo htmlspecialchars($name); ?>
                                            <?php endif; ?>
                                        </h4>
                                        <span><?php echo htmlspecialchars($subtitle); ?></span>
                                    </div>
                                </div>
                                <div class="mst-google-small" aria-hidden="true"><?php echo $googleGIcon; ?></div>
                            </div>

                            <div class="mst-stars-small" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>

                            <p class="mst-review-text">
                                <span class="mst-short-text"><?php echo $shortText; ?></span>
                                <?php if ($isLong): ?>
                                    <span class="mst-full-text" style="display: none;"><?php echo $safeText; ?></span>
                                    <button type="button" class="mst-read-toggle" aria-expanded="false" onclick="const p=this.parentElement; const s=p.querySelector('.mst-short-text'); const f=p.querySelector('.mst-full-text'); const open=f.style.display==='inline'; f.style.display=open?'none':'inline'; s.style.display=open?'inline':'none'; this.textContent=open?'Read more':'Read less'; this.setAttribute('aria-expanded', open ? 'false' : 'true');">Read more</button>
                                <?php endif; ?>
                            </p>

                            <div class="mst-verified">
                                <span class="mst-verified-check" aria-hidden="true">&#10003;</span>
                                <span>Google Review</span>
                                <?php if ($reviewLink): ?>
                                    <a href="<?php echo $reviewLink; ?>" target="_blank" rel="noopener noreferrer" class="mst-verified-link">View &#8599;</a>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <div class="mst-review-cta">
                    <p>Have you worked with Mithila Softech?</p>
                    <a href="<?php echo $googleReviewsUrl; ?>" target="_blank" rel="noopener noreferrer" class="mst-review-btn">
                        <span class="mst-review-btn-icon"><?php echo $googleGIcon; ?></span>
                        View All Google Reviews
                        <span class="mst-arrow" aria-hidden="true">&#8599;</span>
                    </a>
                </div>
            </div>
        </section>

        <section class="section stats-section reveal" style="background: linear-gradient(135deg, var(--green-dark) 0%, var(--blue-dark) 100%); position: relative; overflow: hidden;">
            <div style="position: absolute; top: -50px; left: -50px; width: 300px; height: 300px; background: rgba(255,255,255,0.05); border-radius: 50%; filter: blur(50px);"></div>
            <div style="position: absolute; bottom: -50px; right: -50px; width: 300px; height: 300px; background: rgba(255,255,255,0.05); border-radius: 50%; filter: blur(50px);"></div>
            <div class="container" style="position: relative; z-index: 2;">
                <div class="section-heading center" style="text-align: center; margin-bottom: 28px;">
                    <span class="eyebrow" style="background: rgba(255,255,255,0.1); color: #ffffff !important; -webkit-text-fill-color: #ffffff !important; border: 1px solid rgba(255,255,255,0.2);">Our Impact</span>
                    <h2 style="color: #ffffff !important; margin-top: 15px; font-size: clamp(2.2rem, 4vw, 3.2rem); font-weight: 800;">Our <span style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important; background: none !important;">Strength in Numbers</span></h2>
                    <p style="color: rgba(255,255,255,0.8); font-size: 1.1rem; max-width: 600px; margin: 0 auto;">Delivering excellence and scaling businesses globally through technology.</p>
                </div>
                <div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 30px;">
                <?php foreach ($stats as $index => $stat): ?>
                    <article class="stat-card reveal" style="--delay: <?php echo ($index * 0.1); ?>s; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; padding: 28px 18px; text-align: center; backdrop-filter: blur(10px); transition: transform 0.3s ease, background 0.3s ease;">
                        <div class="stat-icon" style="font-size: 2.5rem; margin-bottom: 16px;"><?php echo $stat["icon"]; ?></div>
                        <strong style="display: block; font-size: 3.5rem; font-weight: 900; line-height: 1; margin-bottom: 8px; color: #fff;"><span class="counter" data-target="<?php echo $stat["number"]; ?>">0</span>+</strong>
                        <span style="font-size: 1rem; color: rgba(255,255,255,0.85); font-weight: 600; text-transform: uppercase; letter-spacing: 1px;"><?php echo $stat["label"]; ?></span>
                    </article>
                <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="section contact-section" id="contact">
            <div class="container">
                <div class="contact-grid">
                    <div class="contact-copy reveal">
                        <span class="eyebrow" style="margin-bottom: 20px;">Contact Us</span>
                        <h2>Let's Work <br><span>Together</span></h2>
                        <p>Have a project in mind? Need website, software, or digital business support? Share your requirement and our team will connect with you.</p>
                    </div>
                    <div class="contact-form-wrap reveal" style="box-shadow: 0 30px 60px rgba(0,0,0,0.6), inset 0 0 20px rgba(255,255,255,0.05);">
                       <!--Contact form starts here-->
                       <form class="contact-form" action="contact-submit.php" method="POST">
    <div class="form-row">
        <label>
            Full Name
            <input type="text" name="name" placeholder="Rahul Sharma" required>
        </label>

        <label>
            Email Address
            <input type="email" name="email" placeholder="rahul@example.com" required>
        </label>
    </div>

    <label>
        Phone Number
        <input type="text" name="phone" placeholder="+91 99719 21698" required>
    </label>

    <label>
        Message
        <textarea
            name="message"
            rows="5"
            placeholder="Tell us about your project or requirement..."
            required
        ></textarea>
    </label>

    <button type="submit" class="button button-primary">
        Send Message
    </button>

    <div class="success-message" id="form-success">
        Message sent!
    </div>
</form>
<!--Contact form ends here-->
                    </div>
                </div>
            </div>
        </section>

        <section class="section global-presence-section reveal" id="global-presence" style="background: #f8fafc; position: relative; overflow: hidden; padding: 80px 0;">
            <div style="position: absolute; inset: 0; background-image: radial-gradient(rgba(29, 78, 158, 0.15) 2px, transparent 2px); background-size: 30px 30px; opacity: 0.5; z-index: 1;"></div>
            
            <div class="container" style="position: relative; z-index: 2;">
                <div class="section-heading center">
                    <span class="eyebrow" style="background: rgba(29, 78, 158, 0.1); color: var(--green); border: 1px solid rgba(29, 78, 158, 0.2);">Global Footprint</span>
                    <h2>Our Global <span>Presence</span></h2>
                    <p>Delivering technological excellence from our offices across India and the USA.</p>
                </div>
                <div class="global-presence-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 24px; margin-top: 40px; max-width: 900px; margin-left: auto; margin-right: auto;">
                    <!-- Location 1 -->
                    <div class="gp-card reveal" style="background: #ffffff; border: 1px solid rgba(0,0,0,0.05); border-radius: 16px; padding: 24px 20px; text-align: center; box-shadow: 0 8px 20px rgba(0,0,0,0.04); transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); position: relative; overflow: hidden;">
                        <div class="gp-gradient-line" style="position: absolute; top: 0; left: 0; right: 0; height: 3px; background: linear-gradient(135deg, var(--green) 0%, var(--blue) 100%);"></div>
                        <div class="gp-icon" style="margin-bottom: 12px; transition: transform 0.4s ease; animation: gpUpDownBlink 1.5s infinite ease-in-out;"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--green)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg></div>
                        <h3 style="font-size: 1.15rem; color: var(--text); margin-bottom: 8px; font-weight: 800; display: flex; align-items: center; justify-content: center; gap: 8px;">Patna, Bihar <span class="gp-blink-dot" title="Active Office"></span></h3>
                        <p style="color: var(--muted); font-size: 0.9rem; line-height: 1.5; margin: 0;">B-Hub, 5th Floor, Maurya Lok Complex, Block A, Patna, Bihar-800001</p>
                    </div>
                    <!-- Location 2 -->
                    <div class="gp-card reveal" style="--delay: 0.1s; background: #ffffff; border: 1px solid rgba(0,0,0,0.05); border-radius: 16px; padding: 24px 20px; text-align: center; box-shadow: 0 8px 20px rgba(0,0,0,0.04); transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); position: relative; overflow: hidden;">
                        <div class="gp-gradient-line" style="position: absolute; top: 0; left: 0; right: 0; height: 3px; background: linear-gradient(135deg, var(--green) 0%, var(--blue) 100%);"></div>
                        <div class="gp-icon" style="margin-bottom: 12px; transition: transform 0.4s ease; animation: gpUpDownBlink 1.5s infinite ease-in-out 0.2s;"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--green)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg></div>
                        <h3 style="font-size: 1.15rem; color: var(--text); margin-bottom: 8px; font-weight: 800; display: flex; align-items: center; justify-content: center; gap: 8px;">New Delhi <span class="gp-blink-dot" title="Active Office"></span></h3>
                        <p style="color: var(--muted); font-size: 0.9rem; line-height: 1.5; margin: 0;">B - 142 B, Pandav Nagar<br>New Delhi 110092</p>
                    </div>
                    <!-- Location 3 -->
                    <div class="gp-card reveal" style="--delay: 0.2s; background: #ffffff; border: 1px solid rgba(0,0,0,0.05); border-radius: 16px; padding: 24px 20px; text-align: center; box-shadow: 0 8px 20px rgba(0,0,0,0.04); transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); position: relative; overflow: hidden;">
                        <div class="gp-gradient-line" style="position: absolute; top: 0; left: 0; right: 0; height: 3px; background: linear-gradient(135deg, var(--green) 0%, var(--blue) 100%);"></div>
                        <div class="gp-icon" style="margin-bottom: 12px; transition: transform 0.4s ease; animation: gpUpDownBlink 1.5s infinite ease-in-out 0.4s;"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--green)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg></div>
                        <h3 style="font-size: 1.15rem; color: var(--text); margin-bottom: 8px; font-weight: 800; display: flex; align-items: center; justify-content: center; gap: 8px;">Bangalore <span class="gp-blink-dot" title="Active Office"></span></h3>
                        <p style="color: var(--muted); font-size: 0.9rem; line-height: 1.5; margin: 0;">Vaishnavi Tech Park, Ambalipura / Bellandur Gate, Sy. No. 16/1 and 17/2, Bangalore South, Karnataka, India - 560103</p>
                    </div>
                    <!-- Location 4 -->
                    <div class="gp-card reveal" style="--delay: 0.3s; background: #ffffff; border: 1px solid rgba(0,0,0,0.05); border-radius: 16px; padding: 24px 20px; text-align: center; box-shadow: 0 8px 20px rgba(0,0,0,0.04); transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); position: relative; overflow: hidden;">
                        <div class="gp-gradient-line" style="position: absolute; top: 0; left: 0; right: 0; height: 3px; background: linear-gradient(135deg, var(--green) 0%, var(--blue) 100%);"></div>
                        <div class="gp-icon" style="margin-bottom: 12px; transition: transform 0.4s ease; animation: gpUpDownBlink 1.5s infinite ease-in-out 0.6s;"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--green)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg></div>
                        <h3 style="font-size: 1.15rem; color: var(--text); margin-bottom: 8px; font-weight: 800; display: flex; align-items: center; justify-content: center; gap: 8px;">Sheridan, USA <span class="gp-blink-dot" title="Active Office"></span></h3>
                        <p style="color: var(--muted); font-size: 0.9rem; line-height: 1.5; margin: 0;">Sheridan, Wyoming<br>USA</p>
                    </div>
                </div>
            </div>
            <style>
                /* All 4 offices in one row on laptops and desktops */
                @media (min-width: 992px) { .global-presence-section .global-presence-grid { grid-template-columns: repeat(4, minmax(0, 1fr)) !important; padding-left: 0 !important; padding-right: 0 !important; } }
                .gp-card:hover { transform: translateY(-8px) scale(1.02) !important; box-shadow: 0 15px 35px rgba(29, 78, 158, 0.12) !important; border-color: rgba(29, 78, 158, 0.2) !important; }
                .gp-card:hover .gp-icon { transform: scale(1.15) rotate(5deg) !important; }
                .gp-blink-dot { display: inline-block; width: 8px; height: 8px; background-color: #22c55e; border-radius: 50%; box-shadow: 0 0 0 rgba(34, 197, 94, 0.4); animation: gpPulse 2s infinite; }
                @keyframes gpPulse { 0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7); } 70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(34, 197, 94, 0); } 100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); } }
                .gp-gradient-line { animation: gpLineGlow 2s infinite alternate; }
                @keyframes gpLineGlow { 0% { opacity: 0.7; box-shadow: 0 0 5px rgba(29, 78, 158, 0.2); } 100% { opacity: 1; box-shadow: 0 0 15px rgba(152, 55, 212, 0.8); } }
                @keyframes gpUpDownBlink { 0%, 100% { transform: translateY(0); opacity: 1; } 50% { transform: translateY(-8px); opacity: 0.5; } }
            </style>
        </section>
    </main>
    <?php include 'footer-new.php'; ?>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const observerOptions = { threshold: 0.1 };
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('active');
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);
            document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
            
            // Number Counter Logic
            const counterObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const counter = entry.target;
                        const target = +counter.getAttribute('data-target');
                        const duration = 2000; // Animation duration in ms (2 seconds)
                        const increment = target / (duration / 16); // Approx 60 frames per second
                        let current = 0;
                        
                        const updateCounter = () => {
                            current += increment;
                            if (current < target) {
                                counter.innerText = Math.ceil(current);
                                requestAnimationFrame(updateCounter);
                            } else {
                                counter.innerText = target;
                            }
                        };
                        setTimeout(updateCounter, 800);
                        observer.unobserve(counter); // Stop observing once animated
                    }
                });
            }, { threshold: 0.5 });
            document.querySelectorAll(".counter").forEach(el => counterObserver.observe(el));

            const contactForm = document.querySelector('.contact-form');
            const successMessage = document.getElementById('form-success');

            contactForm.addEventListener('submit', async function (e) {
            e.preventDefault();
        
            const submitButton = contactForm.querySelector('button[type="submit"]');
        
            submitButton.disabled = true;
            submitButton.textContent = 'Sending...';
        
            try {
                const formData = new FormData(contactForm);
        
                const response = await fetch(contactForm.action, {
                    method: 'POST',
                    body: formData
                });
        
                const text = await response.text();

                if (!response.ok || !text.includes("INSERT successful")) {
                    console.error("Contact form response:", text);
                    throw new Error("Failed to send message");
                }

                // Show success message
                successMessage.style.display = "block";
        
                // Clear form
                contactForm.reset();

                submitButton.textContent = 'Message Sent!';
        
            } catch (error) {
                    console.error('Contact form error:', error);
            
                    alert(error.message && error.message !== 'Failed to send message'
                        ? error.message
                        : 'Something went wrong. Please try again.');
            
                    submitButton.disabled = false;
                    submitButton.textContent = 'Send Message';
                }
             });
        });
    </script>

    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/919971921698" target="_blank" rel="noopener noreferrer" class="whatsapp-float" aria-label="Contact us on WhatsApp">
      <svg viewBox="0 0 24 24" width="32" height="32" fill="white">
        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
      </svg>
    </a>
</body>
</html>







