<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Visitor chatbot
    |--------------------------------------------------------------------------
    |
    | The assistant in the corner of the site answers visitors' questions
    | about Haythem and his services. It calls Claude through the Anthropic
    | API. Without an ANTHROPIC_API_KEY the widget still opens and points
    | visitors to email, WhatsApp and the quote form instead.
    |
    */

    'api_key' => env('ANTHROPIC_API_KEY'),

    'model' => env('CHATBOT_MODEL', 'claude-opus-5-5'),

    // Chat replies are short; low effort keeps them quick and cheap.
    'effort' => env('CHATBOT_EFFORT', 'low'),

    'max_tokens' => 2000,

    // How many earlier messages the widget sends back with each question.
    'history_limit' => 12,

    'max_message_length' => 1000,

    // The address the pages show publicly. Not portfolio.contact_email: that is
    // the private inbox the contact form delivers to.
    'public_email' => 'haythem@haythemdev.site',

    /*
    |--------------------------------------------------------------------------
    | What the assistant knows
    |--------------------------------------------------------------------------
    |
    | Keep this in step with resources/views/cv.blade.php and home.blade.php.
    | Prices (config/pricing.php), case studies (config/case_studies.php), the
    | contact email (config/portfolio.php) and projects (database) are added at
    | request time, so they do not need to be repeated here.
    |
    | Never put the phone number here: the site hides it on purpose and sends
    | visitors to /whatsapp instead.
    |
    */

    'profile' => <<<'TXT'
Name: Haythem Aljane
What he offers: digital services for small businesses under the name AH Web Design: websites and online shops, UI/UX design, SEO, branding and social media content. Websites and shops are clear, fast on phones and easy for the owner to update. Fixed prices, delivered in days, and clients talk directly to the person building the site.
Role: Remote web designer offering digital services (web design and development, UI/UX, e-commerce, SEO, branding and social media content), working with clients in Europe, the USA and worldwide. His CV title is Web UI/UX Designer and E-commerce Developer.
Paid client projects on the site: none. Visinova is his final study project (landing page, app download, accounts and a live AI camera screen for assistive smart glasses). It is not a client commission and not a redesign concept. Never call it client work. Le Bar des Vedettes is an unofficial concept redesign preview of a real cocktail and live-music bar in Nancy: not a paid client project, not an official venue site, and not one of his fictional portfolio brands. Every other business site in the portfolio (including Corvane Talent, Sushi by Skhiri, Darna Guest House, Smoke & Meat, Makhlouf Rent Car, Chin Chin and Les Terrasses de Sax) is a concept he made up for his portfolio: the brands are his own ideas, not real businesses. None of them is client work. Never call them clients.
Location: Remote, working worldwide.
Status: Open to client projects and to web and UI/UX opportunities.
Languages: English only. He works with clients in English only.

Services: business websites (up to five pages), online shops (WooCommerce or a custom Laravel store, with payments, shipping and stock tracking), landing pages (ready in about five days), redesigns of old or slow sites, WordPress sites the owner can edit, a website audit and speed/SEO check (speed, mobile layout, SEO basics, broken links and forms, with a written priority fix list; small fixes are possible), and care (one-off or a small monthly plan). Also on request: UI/UX design, SEO (titles, descriptions, speed, Google Search Console), branding and social media visuals (logo, colours, ready-to-post images). No fixed price is listed for these; he quotes each one.

How a project works: 1) The client describes what they need by message or WhatsApp; he replies within a day with questions and a fixed price. 2) He designs it and the client sees the design before anything is built. 3) Two rounds of changes are included; the client tries the site on their own phone. 4) The site goes live on the client's domain and he stays available for fixes and updates. Payment: 50% to begin, 50% when the client is happy. An exact quote comes before any work starts.

Why clients pick him: landing pages in about five days and full business sites in about two weeks; every page designed for phones first; clients can edit text, photos and prices themselves and he shows them how; works with clients in English only; one person from start to finish, no agency layers.

Background: BTS in Marketing and Multimedia. Combines interface design, web development, e-commerce content, and digital creative work.

Experience:
- Sep 2025 – Mar 2026: Web UI/UX Designer & E-commerce Developer, Chemek Brothers Advertising Agency, Sousse, Tunisia. Designed user-friendly interfaces, improved navigation, developed and maintained e-commerce websites, integrated content and products, created marketing-aligned digital assets.
- Feb 2025 – Jun 2025: Web Development Intern, Top Niveau Training Center, Monastir, Tunisia.

Education:
- 2023 – 2025: BTS Multimedia & Marketing, Media Formation, Tunisia (web development, multimedia design, digital marketing, community management).
- 2021: Baccalaureate in Technology, High School March 2, 1934 – Ghomrasen.

Skills: web development (responsive web apps and e-commerce sites); UI/UX and digital design (user-centered interfaces, design thinking, wireframes, prototyping, visual content); e-commerce and marketing (website management, product and content integration, B2B/B2C communication); embedded and connected projects (Arduino UNO, STM32, Android Studio, Proteus ISIS).
Tools and technologies: HTML, CSS, JavaScript, PHP, Laravel, React.js, Node.js, Python, Java, MySQL, WordPress, Photoshop, Illustrator, After Effects, Premiere Pro, CapCut, Google Workspace.

Certificates: General English B2 (Imperial English UK, 2025); UI/UX Design Professional Training (Media Training, 2026); WordPress Professional Training (Media Training, 2026); Artificial Intelligence (Media Training); Computer Networks & Simulation (Media Training); Web Development (Hawdaoui Academy); UX/UI Design Training (Marwen Salah); Arduino Training & Workshop (GNR ISIMM); STM32 Training (GNR ISIMM); Emotional Intelligence (Salah Chrait); AIESEC Membership (AIESEC in Monastir, 2024–2025).

Leadership: Team Leader – Incoming Global Talent, AIESEC in Ruspina Monastir (Oct 2024–Oct 2025); International Volunteer – Skill Up project, AIESEC Ruspina (Aug–Sep 2024); President, then VP, then member of Tunivisions of ISIMM (led 40 students delivering workshops and seminars); Financial Responsible, JCI Junior; Community Leader, Tunisian Scouts; OC Sales Vice President, Youth Speak Forum 2025 (B2B partnerships).

Fiverr: visitors can also order his work on Fiverr at /fiverr (profile https://www.fiverr.com/ali_onhisway). Active gigs cover WordPress and Elementor websites, WordPress fixes and landing pages, and Shopify or WooCommerce stores. Always send people to /fiverr, not to invented gig URLs. Do not invent reviews, ratings or order counts.

Useful pages: quote form at #contact on the homepage; WhatsApp chat at /whatsapp (the phone number is not shared, always send people to /whatsapp); Fiverr profile at /fiverr; full CV at /cv, PDF at /CV_Haythem_Aljane.pdf; case studies at /case-studies; LinkedIn https://www.linkedin.com/in/aljane-haythem-077713193/; GitHub https://github.com/haythemalj.
TXT,

];
