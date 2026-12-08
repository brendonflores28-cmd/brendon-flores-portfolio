<?php

// Single source of truth for the portfolio copy.
// Served at GET /api/portfolio and exported for the static frontend with `php artisan portfolio:export`.

return [
    'profile' => [
        'name' => 'Brendon Flores',
        'location' => 'Bongabong, Oriental Mindoro, Philippines',
        'email' => 'brendonflores28@gmail.com',
        'phone' => '09275528001',
        'whatsapp' => '+63 927 552 8001',
        'whatsappUrl' => 'https://wa.me/639275528001',
        'roles' => ['Social media manager', 'Graphic designer', 'Video editor', 'Website creator', 'IoT developer'],
        'intro' => 'I help brands show up online with content that looks good and gets noticed, and with websites that turn visitors into customers.',
        'links' => [
            ['label' => 'OnlineJobs.ph', 'url' => 'https://www.onlinejobs.ph/jobseekers/info/4588541'],
            ['label' => 'LinkedIn', 'url' => 'https://ph.linkedin.com/in/brendon-flores-922894424'],
        ],
    ],

    'stages' => [
        ['key' => 'social', 'title' => 'Social media', 'text' => 'Planning, scheduling and upkeep for your pages, so the brand stays active and consistent.'],
        ['key' => 'design', 'title' => 'Graphic design', 'text' => 'Posts, ads and branded visuals that are clean and match your style.'],
        ['key' => 'edit', 'title' => 'Video editing', 'text' => 'Reels and short-form videos.'],
        ['key' => 'web', 'title' => 'Websites', 'text' => 'Fast, clean sites that work on any device.'],
    ],

    'about' => [
        'label' => "I'm in IT",
        'paragraphs' => [
            "Hi, I'm Brendon. I work as a freelancer from the Philippines, handling social media, design, video and websites for brands around the world.",
            "Hand me a brand and I'll keep it active, consistent and organized, with no constant check-ins needed.",
        ],
        'facts' => [
            ['n' => '3', 'l' => 'Years managing social media'],
            ['n' => '100%', 'l' => 'Remote, worldwide'],
        ],
        'why' => [
            'Reliable and easy to communicate with',
            'Quick to learn your brand and how you work',
            'Comfortable with time tracking tools like Hubstaff',
            'Backed by a main and a backup internet connection',
        ],
        'availability' => 'Weekdays 6 PM to 12 AM PHT, full-time on weekends. Ready to start right away.',
    ],

    'tools' => [
        ['title' => 'Content and design', 'text' => 'Canva, CapCut'],
        ['title' => 'Scheduling and management', 'text' => 'Meta Business Suite, Metricool, Buffer'],
        ['title' => 'Organization', 'text' => 'Notion'],
        ['title' => 'Web development', 'text' => 'Laravel, Vue, React, Node.js, MySQL, PostgreSQL'],
    ],

    'experience' => [
        [
            'role' => 'Social media manager and content creator',
            'points' => [
                'Ran content calendars and scheduled posts across several platforms with Metricool and Meta Business Suite.',
                'Made graphics, thumbnails and short videos for client brands.',
                'Designed book covers and interior pages.',
                'Wrote captions and kept each brand sounding like itself.',
            ],
        ],
        [
            'role' => 'Website creator',
            'points' => [
                'Built websites from design to database.',
                'Worked on the front end, the back end and the database.',
            ],
        ],
        [
            'role' => 'ERP and business systems developer',
            'points' => [
                'Built point of sale, inventory, attendance, HR and accounting modules.',
                'Set up secure login, user roles and activity logs.',
                'Connected barcode scanning, receipts and sales reports.',
            ],
        ],
        [
            'role' => 'Embedded systems and IoT developer',
            'points' => [
                'Built and tested embedded and IoT hardware projects.',
                'Worked with sensors, connecting devices, and networking basics.',
            ],
        ],
    ],

    'industries' => 'Marketing agencies, home services, healthcare, beauty, e-commerce, local businesses, publishing and books.',

    'webProject' => [
        'title' => 'Darren Smith Painting',
        'text' => 'Website sample: a painting business site.',
        'url' => 'https://www.darrensmithpainting.com.au/',
    ],

    'websites' => [
        ['name' => 'Darren Smith Painting', 'text' => 'A business website for a painting company, built to show the work and bring in enquiries.', 'tags' => ['Business website'], 'url' => 'https://www.darrensmithpainting.com.au/', 'logo' => true],
        ['name' => 'My Portfolio and Resume', 'text' => 'My own portfolio website with my work and resume, designed and built by me.', 'tags' => ['Portfolio website'], 'url' => 'https://brendonflores.onrender.com/'],
    ],

    'services' => [
        'intro' => 'Two kinds of work: helping a brand get seen online, and building the things behind it.',
        'groups' => [
            [
                'title' => 'Social media and creative',
                'items' => [
                    ['name' => 'Social media management', 'text' => 'I keep your pages active, consistent and organized.', 'list' => ['Content planning and calendars', 'Scheduling and posting across your pages', 'Page upkeep and consistent branding', 'Organized workflows so nothing gets missed']],
                    ['name' => 'Graphic design', 'text' => 'Clean, on-brand designs that match your style.', 'list' => ['Social media posts, ads and branded visuals', 'Thumbnails built to get clicked', 'Book covers and interior pages']],
                    ['name' => 'Video editing', 'text' => 'Reels and short-form videos for your brand.', 'list' => ['Turnaround based on how complex the edit is', 'Subtitles, color grading and sound design']],
                ],
            ],
            [
                'title' => 'Website creation',
                'items' => [
                    [
                        'name' => 'Websites for businesses',
                        'text' => 'Complete websites for businesses, from the first layout to launch and ongoing care.',
                        'list' => [
                            'Front end: responsive, mobile-first pages in Vue 3, React, TypeScript, Vite and Tailwind CSS, with light and dark themes and fast-loading images and video',
                            'Back end: Laravel and Node.js APIs, Python (FastAPI) services, MySQL and PostgreSQL databases',
                            'Lead capture: inquiry forms that save every request and email you instantly through Resend',
                            'Security: secure login with Laravel Sanctum, role-based access, validation, rate limiting and activity logs',
                            'SEO: server-side rendering and Google Search Console setup so your site gets found',
                            'Smart features: OCR document reading and question answering with Google Gemini',
                            'Launch and support: deployment on Hostinger or Render with HTTPS, uptime monitoring and fixes after launch',
                        ],
                    ],
                    ['name' => 'ERP and business systems', 'text' => 'One system to run the daily work of a business, built around how your team already operates.', 'list' => ['Point of sale with barcode scanning and printed receipts', 'Inventory and stock tracking across products and branches', 'Online shop connected to the same stock', 'Attendance, HR and payroll records', 'Accounting and sales reports', 'Role-based access, so each person only sees what they need']],
                    ['name' => 'Embedded systems and IoT', 'text' => 'Hardware projects, from the sensor to the finished system.', 'list' => ['Embedded hardware', 'Sensors and device integration', 'Troubleshooting']],
                ],
            ],
        ],
    ],

    'contact' => [
        'text' => "Got a project? Send me a message. Tell me what you need and when, and I'll get back to you.",
    ],

    'resume' => [
        'text' => 'Skills, experience and education on one page.',
    ],
];
