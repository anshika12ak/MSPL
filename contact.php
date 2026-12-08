<?php
$activePage = 'contact';
$logo_path = "assets/image/ms.png";

$base_dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$base_url = $base_dir === '/' ? '/' : $base_dir . '/';

$svg = '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">%s</svg>';

$contact_methods = [
    [
        'title' => 'Call Us',
        'text' => 'Speak directly with our team about your project or an existing service.',
        'action' => '+91 99719 21698',
        'href' => 'tel:+919971921698',
        'icon' => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>',
    ],
    [
        'title' => 'WhatsApp',
        'text' => 'Send a quick question, a screenshot or your requirement on chat.',
        'action' => 'Start a chat',
        'href' => 'https://wa.me/919971921698',
        'external' => true,
        'icon' => '<path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>',
    ],
    [
        'title' => 'Email Us',
        'text' => 'Best for detailed requirements, documents and proposals.',
        'action' => 'info@mithilasoftech.com',
        'href' => 'mailto:info@mithilasoftech.com',
        'icon' => '<path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/><polyline points="22,6 12,13 2,6"/>',
    ],
    [
        'title' => 'Book a Call',
        'text' => 'Choose a date and time that suits you and talk to us online.',
        'action' => 'Pick a time',
        'href' => 'https://calendly.com/mithilasoftech',
        'external' => true,
        'icon' => '<rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
    ],
];

// Same addresses as the "Our Global Presence" section in index.php: keep both in step.
$offices = [
    ['name' => 'Patna, Bihar', 'address' => 'B-Hub, 5th Floor, Maurya Lok Complex, Block A, Patna, Bihar-800001'],
    ['name' => 'New Delhi', 'address' => "B - 142 B, Pandav Nagar\nNew Delhi 110092"],
    ['name' => 'Bangalore', 'address' => 'Vaishnavi Tech Park, Ambalipura / Bellandur Gate, Sy. No. 16/1 and 17/2, Bangalore South, Karnataka, India - 560103'],
    ['name' => 'Sheridan, USA', 'address' => "Sheridan, Wyoming\nUSA"],
];

$steps = [
    ['title' => 'We review your message', 'text' => 'Our team reads your requirement and works out which service fits it best.'],
    ['title' => 'We talk it through', 'text' => 'We contact you to understand your goals, features, timeline and budget.'],
    ['title' => 'You get a clear plan', 'text' => 'We share the recommended approach, scope and cost so you can decide with confidence.'],
];

// 'a' may contain links, so it is printed as HTML. Edit only here.
$faqs = [
    ['q' => 'What services can I contact you about?', 'a' => 'You can contact us about <a href="website-design">web development</a>, <a href="app-development">mobile apps</a>, <a href="custom-software">custom software</a>, <a href="digital-marketing">digital marketing</a>, <a href="software-testing">software testing</a> and <a href="recruitment-services">recruitment services</a>. If you are not sure what you need, describe the problem and we will suggest a solution.'],
    ['q' => 'How much will my project cost?', 'a' => 'The cost depends on the features, design, integrations and timeline. Share your requirement in the form above and we will discuss the scope with you before giving a price.'],
    ['q' => 'What should I include in my message?', 'a' => 'Tell us what your business does, what you want to build or improve, and when you need it. Links to your current website or to examples you like are also helpful.'],
    ['q' => 'Do you work with clients outside India?', 'a' => 'Yes. We have offices in India and the USA and work with clients in other countries too. Meetings can be held online, so you can work with us from anywhere.'],
    ['q' => 'I want to apply for a job or internship. Where do I apply?', 'a' => 'Please see our <a href="careers">Jobs</a> and <a href="internships">Internships</a> pages for current openings and how to apply.'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <base href="<?php echo htmlspecialchars($base_url); ?>">
    <title>Contact Mithila Softech | Get IT Solutions Today</title>
    <meta name="description" content="Contact Mithila Softech for software, web, mobile app &amp; digital marketing services. Call, WhatsApp, email or send your requirement online.">
    <meta name="keywords" content="contact IT company, hire developers India">
    <meta name="google-site-verification" content="1SrAUt6GmwQvp5YRcm5h9gDUgdBxu4AaoeSRf5FZLLw" />
    <link rel="canonical" href="https://www.mithilasoftech.com/contact" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="icon" href="assets/image/favicon.jpg" type="image/jpeg">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=20261118b">
    <style>
        .ct-section { padding: 80px 0; background: linear-gradient(180deg, #ffffff 0%, #f8f9fa 100%); }
        .ct-section .section-heading h2 span { background: linear-gradient(135deg, var(--green) 0%, var(--blue) 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .ct-grid { display: grid; gap: 24px; margin-top: 40px; }
        .ct-grid-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        .ct-grid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }

        /* Cards: same look as the feature cards on the service pages */
        .ct-card { --card-grad: linear-gradient(135deg, var(--green) 0%, var(--green-dark) 100%); position: relative; z-index: 1; overflow: hidden; display: flex; flex-direction: column; align-items: center; text-align: center; padding: 32px 22px; background: #ffffff; border: 1px solid rgba(29, 78, 158, 0.1); border-radius: 24px; box-shadow: var(--shadow); color: var(--muted); text-decoration: none; transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.4s ease; }
        .ct-card:nth-child(even) { --card-grad: linear-gradient(135deg, var(--blue) 0%, var(--blue-dark) 100%); }
        .ct-icon { width: 60px; height: 60px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; margin-bottom: 18px; border-radius: 16px; background: var(--card-grad); color: #ffffff; font-size: 1.4rem; font-weight: 800; box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1); }
        .ct-card h3 { margin: 0 0 10px; font-size: 1.3rem; line-height: 1.25; font-weight: 800; color: var(--text); transition: color 0.4s ease; }
        .ct-card p { margin: 0; font-size: 1rem; line-height: 1.65; transition: color 0.4s ease; }
        .ct-action { margin-top: auto; padding-top: 18px; font-weight: 700; color: var(--green); overflow-wrap: anywhere; transition: color 0.4s ease; }
        a.ct-card::before { content: ""; position: absolute; inset: 0; z-index: -1; background: var(--card-grad); opacity: 0; transition: opacity 0.4s ease; }
        a.ct-card:hover, a.ct-card:focus-visible { transform: translateY(-8px); box-shadow: 0 24px 40px rgba(29, 78, 158, 0.15); }
        a.ct-card:hover::before, a.ct-card:focus-visible::before { opacity: 1; }
        a.ct-card:hover h3, a.ct-card:hover .ct-action, a.ct-card:focus-visible h3, a.ct-card:focus-visible .ct-action { color: #ffffff; }
        a.ct-card:hover p, a.ct-card:focus-visible p { color: rgba(255, 255, 255, 0.85); }
        a.ct-card:hover .ct-icon, a.ct-card:focus-visible .ct-icon { background: rgba(255, 255, 255, 0.2); }

        /* Form section: shared dark contact section from style.css */
        .contact-section .contact-grid { display: grid; gap: 56px; }
        .ct-points { list-style: none; margin: 28px 0 0; padding: 0; display: grid; gap: 16px; }
        .ct-points li { display: flex; align-items: flex-start; gap: 12px; color: rgba(255, 255, 255, 0.9); line-height: 1.6; }
        .ct-points svg { flex-shrink: 0; width: 22px; height: 22px; margin-top: 2px; color: #60a5fa; }
        .ct-form-status { display: none; margin: 0; font-weight: 600; line-height: 1.6; }
        .ct-form-status.is-ok { display: block; color: #4ade80 !important; }
        .ct-form-status.is-error { display: block; color: #fca5a5 !important; }
        .ct-form-status a { color: inherit; }

        /* Questions */
        .ct-faqs { max-width: 900px; margin: 40px auto 0; display: grid; gap: 14px; }
        .ct-faq { background: #ffffff; border: 1px solid rgba(29, 78, 158, 0.12); border-radius: 16px; box-shadow: 0 6px 16px rgba(15, 23, 42, 0.04); }
        .ct-faq summary { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 20px 24px; cursor: pointer; list-style: none; font-weight: 700; font-size: 1.05rem; color: var(--text); }
        .ct-faq summary::-webkit-details-marker { display: none; }
        .ct-faq summary::after { content: "+"; flex-shrink: 0; font-size: 1.5rem; line-height: 1; color: var(--blue); }
        .ct-faq[open] summary::after { content: "\2212"; }
        .ct-faq p { margin: 0; padding: 0 24px 22px; color: var(--muted); line-height: 1.75; }
        .ct-faq p a { color: var(--green); font-weight: 600; }

        @media (max-width: 1100px) { .ct-grid-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 860px) { .ct-grid-3, .contact-section .contact-grid { grid-template-columns: minmax(0, 1fr); } .contact-section .contact-grid { gap: 36px; } }
        @media (max-width: 600px) { .ct-section { padding: 56px 0; } .ct-grid-4 { grid-template-columns: minmax(0, 1fr); } .ct-grid { gap: 16px; } .ct-faq summary { padding: 18px; } .ct-faq p { padding: 0 18px 18px; } }
    </style>
</head>
<body>
<?php include 'headerhome.php'; ?>

<main>
<?php
$hero_badge = 'Contact Us';
$hero_title = 'Let&rsquo;s Talk About <br><span class="hero-headline-accent">Your Project</span>';
$hero_subtext = 'Need a website, mobile app, custom software or digital marketing support? Tell us what you want to achieve and our team will help you find the right solution.';
$hero_bg_image = 'assets/image/digitalseva.jpg';
include 'heropage.php';
?>

<section class="ct-section">
    <div class="container">
        <div class="section-heading center">
            <span class="eyebrow">Get in Touch</span>
            <h2>Choose How to <span>Reach Us</span></h2>
            <p>Call, chat, email or book a meeting, whichever is easiest for you.</p>
        </div>
        <div class="ct-grid ct-grid-4">
            <?php foreach ($contact_methods as $method): ?>
            <a class="ct-card" href="<?php echo htmlspecialchars($method['href']); ?>"<?php echo !empty($method['external']) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
                <span class="ct-icon"><?php echo sprintf($svg, $method['icon']); ?></span>
                <h3><?php echo htmlspecialchars($method['title']); ?></h3>
                <p><?php echo htmlspecialchars($method['text']); ?></p>
                <span class="ct-action"><?php echo htmlspecialchars($method['action']); ?></span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section contact-section" id="contact-form">
    <div class="container">
        <div class="contact-grid">
            <div class="contact-copy">
                <span class="eyebrow">Send a Message</span>
                <h2>Tell Us What <br><span>You Need</span></h2>
                <p>Fill in the form and our team will get back to you. A few details help us give you a more useful answer:</p>
                <ul class="ct-points">
                    <?php foreach (['What your business does and who your customers are', 'What you want to build, fix or improve', 'Your preferred timeline and budget, if you have one'] as $point): ?>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><span><?php echo htmlspecialchars($point); ?></span></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="contact-form-wrap">
                <form class="contact-form" id="contactPageForm" action="contact-submit.php" method="POST">
                    <div class="form-row">
                        <label>Full Name
                            <input type="text" name="name" autocomplete="name" placeholder="Your name" required>
                        </label>
                        <label>Email Address
                            <input type="email" name="email" autocomplete="email" placeholder="you@example.com" required>
                        </label>
                    </div>
                    <label>Phone Number
                        <input type="tel" name="phone" autocomplete="tel" placeholder="Your phone number" required>
                    </label>
                    <label>How can we help?
                        <textarea name="message" rows="5" placeholder="Tell us about your project or requirement..." required></textarea>
                    </label>
                    <button type="submit" class="button button-primary">Send Message</button>
                    <p class="ct-form-status" id="contactPageStatus" role="status" aria-live="polite"></p>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="ct-section" id="offices" style="padding-bottom: 0; background: #ffffff;">
    <div class="container">
        <div class="section-heading center">
            <span class="eyebrow">Our Offices</span>
            <h2>Where to <span>Find Us</span></h2>
            <p>Our offices across India and the USA.</p>
        </div>
        <div class="ct-grid ct-grid-4">
            <?php foreach ($offices as $office): ?>
            <div class="ct-card">
                <span class="ct-icon"><?php echo sprintf($svg, '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>'); ?></span>
                <h3><?php echo htmlspecialchars($office['name']); ?></h3>
                <p><?php echo nl2br(htmlspecialchars($office['address'])); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="ct-section">
    <div class="container">
        <div class="section-heading center">
            <span class="eyebrow">What Happens Next</span>
            <h2>From First Message to <span>Clear Plan</span></h2>
            <p>Here is what you can expect after you contact us.</p>
        </div>
        <div class="ct-grid ct-grid-3">
            <?php foreach ($steps as $i => $step): ?>
            <div class="ct-card">
                <span class="ct-icon"><?php echo $i + 1; ?></span>
                <h3><?php echo htmlspecialchars($step['title']); ?></h3>
                <p><?php echo htmlspecialchars($step['text']); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="ct-section" style="padding-top: 0; background: #f8f9fa;">
    <div class="container">
        <div class="section-heading center">
            <span class="eyebrow">FAQs</span>
            <h2>Common <span>Questions</span></h2>
            <p>Quick answers before you get in touch.</p>
        </div>
        <div class="ct-faqs">
            <?php foreach ($faqs as $i => $faq): ?>
            <details class="ct-faq"<?php echo $i === 0 ? ' open' : ''; ?>>
                <summary><?php echo htmlspecialchars($faq['q']); ?></summary>
                <p><?php echo $faq['a']; ?></p>
            </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>
</main>

<?php include 'footer-new.php'; ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('contactPageForm');
    const status = document.getElementById('contactPageStatus');
    const button = form.querySelector('button[type="submit"]');

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        button.disabled = true;
        button.textContent = 'Sending...';
        status.className = 'ct-form-status';
        try {
            const response = await fetch(form.action, { method: 'POST', body: new FormData(form) });
            const text = await response.text();
            // contact-submit.php includes this text only when the message was saved
            if (!response.ok || !text.includes('INSERT successful')) throw new Error('Message was not saved');
            form.reset();
            status.textContent = 'Thank you! Your message has been received. Our team will get back to you shortly.';
            status.classList.add('is-ok');
        } catch (error) {
            console.error('Contact form error:', error);
            status.innerHTML = 'Sorry, your message could not be sent. Please try again, or <a href="https://wa.me/919971921698" target="_blank" rel="noopener noreferrer">message us on WhatsApp</a>.';
            status.classList.add('is-error');
        }
        button.disabled = false;
        button.textContent = 'Send Message';
    });
});
</script>
</body>
</html>
