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
        'intro' => 'Freelance social media manager, graphic designer, video editor and website creator. I help brands show up online with content that looks good and gets noticed.',
        'links' => [
            ['label' => 'OnlineJobs.ph', 'url' => 'https://www.onlinejobs.ph/jobseekers/info/4588541'],
            ['label' => 'LinkedIn', 'url' => 'https://ph.linkedin.com/in/brendon-flores-922894424'],
        ],
    ],

    'stages' => [
        ['key' => 'social', 'title' => 'Social media', 'text' => 'Planning, scheduling and upkeep for your pages, so the brand stays active and consistent.'],
        ['key' => 'design', 'title' => 'Graphic design', 'text' => 'Posts, ads and branded visuals that are clean and match your style.'],
        ['key' => 'edit', 'title' => 'Video editing', 'text' => 'Reels and short-form videos, turned around fast.'],
        ['key' => 'web', 'title' => 'Websites', 'text' => 'Sites that load fast, look sharp on any device and turn visitors into customers.'],
    ],

    'about' => [
        'label' => "I'm in IT",
        'paragraphs' => [
            "Hi, I'm Brendon Flores, a freelance social media manager, graphic designer, video editor and website creator. I help brands show up online with content that looks good and gets noticed, and with websites that turn visitors into customers.",
            "I have 3 years of experience managing social media and creating content for clients around the world. I'm based in the Philippines, fluent in English and Tagalog, and I work remotely. You can hand me a brand and I'll keep it active, consistent and organized, with no constant check-ins needed.",
        ],
        'facts' => [
            ['n' => '3', 'l' => 'Years managing social media'],
            ['n' => '2', 'l' => 'Languages: English and Tagalog'],
            ['n' => '100%', 'l' => 'Remote, ready to start right away'],
        ],
        'why' => [
            'Reliable and easy to communicate with',
            'Quick to learn your brand and how you work',
            'Comfortable with time tracking tools like Hubstaff',
            'Backed by a main and a backup internet connection',
        ],
        'availability' => 'Weekdays 6 PM to 12 AM PHT, and full-time on weekends. I can start right away.',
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

    'services' => [
        'intro' => 'Two kinds of work: helping a brand get seen online, and building the things behind it.',
        'groups' => [
            [
                'title' => 'Social media and creative',
                'items' => [
                    ['name' => 'Social media management', 'text' => 'I keep your pages active, consistent and organized.', 'list' => ['Content planning and calendars', 'Scheduling and posting across your pages', 'Page upkeep and consistent branding', 'Organized workflows so nothing gets missed']],
                    ['name' => 'Graphic design', 'text' => 'Clean, on-brand designs that match your style.', 'list' => ['Social media posts, ads and branded visuals', 'Thumbnails built to get clicked', 'Book covers and interior pages']],
                    ['name' => 'Video editing', 'text' => 'Reels and short-form videos.', 'list' => ['Fast turnaround, with timing based on how complex the edit is', 'Subtitles and captions, color grading, sound design']],
                ],
            ],
            [
                'title' => 'Website creation',
                'items' => [
                    [
                        'name' => 'Websites for businesses',
                        'text' => 'I design and build complete websites for businesses, from the first layout to launch and ongoing care. Each site is made to load fast, look sharp on any device, and turn visitors into customers.',
                        'list' => [
                            'Design and front end: responsive, mobile-first pages in Vue 3, TypeScript, React, Vite and Tailwind CSS, with light and dark themes, reusable components, and optimized images and video for fast loading on phones',
                            'Back end and data: Laravel and Node.js (Express) back ends and REST APIs, Python (FastAPI) services, and MySQL and PostgreSQL (Supabase) databases',
                            'Lead capture: inquiry forms that save every request and send instant email alerts through Resend',
                            'Security and access: secure login with Laravel Sanctum, role-based access so each staff member sees only what they should, input validation, rate limiting and activity logs',
                            'Business systems: online shops, point of sale, inventory, barcode and receipt printing, attendance, HR and accounting, all connected to one database',
                            'SEO and visibility: server-side rendering and Google Search Console setup so your site gets found',
                            'Smart features: document reading with OCR and question answering using RAG with Google Gemini',
                            'Launch and support: deployment on Hostinger and Render with HTTPS, uptime monitoring, security updates and fixes after launch, with every role and feature tested before release',
                        ],
                    ],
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
