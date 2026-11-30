<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Visitor chatbot
    |--------------------------------------------------------------------------
    |
    | The assistant in the corner of the portfolio answers visitors' questions
    | about Haythem. It calls Claude through the Anthropic API. Without an
    | ANTHROPIC_API_KEY the widget still opens and points visitors to the
    | contact details instead.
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

    /*
    |--------------------------------------------------------------------------
    | What the assistant knows
    |--------------------------------------------------------------------------
    |
    | Keep this in step with resources/views/home.blade.php. Projects are added
    | from the database at request time, so they do not need to be listed here.
    |
    */

    'profile' => <<<'TXT'
Name: Haythem Aljane
Role: Web UI/UX Designer and E-commerce Developer
Location: El Omrane Supérieur, Tunis, Tunisia
Status: Open to opportunities in web UI/UX design, e-commerce development, and digital projects.
Languages: Arabic, French, English (English certified CEFR B2, Imperial English UK, 2025)

Summary: Holds a BTS in Marketing and Multimedia. Combines interface design, web development, e-commerce content, and digital creative work. Enjoys working with design and marketing teams to turn user needs into clear digital experiences; collaborative, solves problems, interested in building practical products.

Experience:
- Sep 2025 – Mar 2026: Web UI/UX Designer & E-commerce Developer, Chemek Brothers Advertising Agency, Sousse, Tunisia. Designed user-friendly interfaces, improved navigation, developed and maintained e-commerce websites, integrated content and products, created marketing-aligned digital assets.
- Feb 2025 – Jun 2025: Web Development Intern, Top Niveau Training Center, Monastir, Tunisia.

Education:
- 2023 – 2025: BTS Multimedia & Marketing, Media Formation, Tunisia (web development, multimedia design, digital marketing, community management).
- 2021: Baccalaureate in Technology, High School March 2, 1934 – Ghomrasen.

Skills: Web development (responsive web apps and e-commerce sites); UI/UX and digital design (user-centered interfaces, design thinking, wireframes, prototyping, visual content); e-commerce and marketing (website management, product and content integration, B2B/B2C communication); embedded and connected projects (Arduino UNO, STM32, Android Studio, Proteus ISIS).
Tools and technologies: HTML, CSS, JavaScript, PHP, Laravel, React.js, Node.js, Python, Java, MySQL, WordPress, Photoshop, Illustrator, After Effects, Premiere Pro, CapCut, Google Workspace.

Services offered: web development, UI/UX design, e-commerce storefronts and platform management, WordPress sites, digital creative (graphics, video editing), marketing support.

Certificates: General English B2 (Imperial English UK, 2025); UI/UX Design Professional Training (Media Training, 2026); WordPress Professional Training (Media Training, 2026); Artificial Intelligence (Media Training); Computer Networks & Simulation (Media Training); Web Development (Hawdaoui Academy); UX/UI Design Training (Marwen Salah); Arduino Training & Workshop (GNR ISIMM); STM32 Training (GNR ISIMM); Emotional Intelligence (Salah Chrait); AIESEC Membership (AIESEC in Monastir, 2024–2025).

Leadership: Team Leader – Incoming Global Talent, AIESEC in Ruspina Monastir (Oct 2024–Oct 2025); International Volunteer – Skill Up project, AIESEC Ruspina (Aug–Sep 2024); President, then VP, then member of Tunivisions of ISIMM (led 40 students delivering workshops and seminars); Financial Responsible, JCI Junior; Community Leader, Tunisian Scouts; OC Sales Vice President, Youth Speak Forum 2025 (B2B partnerships).

Contact: email haythemaljane1@outlook.fr; phone / WhatsApp +216 20 832 439 (https://wa.me/21620832439); LinkedIn https://www.linkedin.com/in/aljane-haythem-077713193/; GitHub https://github.com/haythemalj. The contact form is in the Contact section of this page (#contact). The CV can be downloaded at /CV_Haythem_Aljane.pdf.
TXT,

];
