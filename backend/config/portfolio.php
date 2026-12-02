<?php

// Single source of truth for the portfolio copy.
// Served at GET /api/portfolio and exported for the static frontend with `php artisan portfolio:export`.

return [
    'profile' => [
        'name' => 'Brendon Flores',
        'fullName' => 'Brendon M. Flores',
        'title' => 'Social Media Manager',
        'badge' => 'IT Student',
        'location' => 'Oriental Mindoro, Philippines',
        'contactLocation' => 'Bongabong, Oriental Mindoro',
        'email' => 'brendonflores28@gmail.com',
        'phone' => '09275528001',
        'roles' => ['Social Media Manager', 'Graphic Designer', 'Video Editor', 'Full Stack Developer', 'IoT Developer'],
        'intro' => "I help brands grow their online presence through social media management, content creation, and design. On the creative side, I manage social accounts, design logos and high-CTA thumbnails, edit video, and build book covers. On the technical side, I build full stack websites and work on Embedded Systems & IoT projects.",
        'links' => [
            ['label' => 'Online Jobs', 'url' => 'https://www.onlinejobs.ph/jobseekers/info/4588541'],
            ['label' => 'LinkedIn', 'url' => 'https://ph.linkedin.com/in/brendon-flores-922894424'],
        ],
    ],

    'about' => [
        'heading' => 'Social Media Manager & Content Creator',
        'paragraphs' => [
            "I'm a Social Media Manager and Content Creator. I manage brand accounts, plan content calendars, design logos, graphics, and high-CTA thumbnails, edit video, and design book covers.",
            "Separately, I'm also a Full Stack Web Developer and Embedded Systems & IoT Developer. I'm an IT student at Mindoro State University, and outside of content and design work, I build full stack websites and work on embedded systems and IoT hardware projects.",
            "I keep these two sides of my work distinct: one is about growing a brand's online presence, the other is about building the systems behind it.",
        ],
        'tracks' => [
            [
                'title' => 'Creative & Social Media',
                'items' => [
                    ['name' => 'Social Media Management', 'text' => 'Content calendars, scheduling & posting, captions, community management, analytics'],
                    ['name' => 'Graphic Design & Logos', 'text' => 'Logos, brand identity, posters, social graphics, high-CTA thumbnails, book covers & pages, video editing'],
                ],
            ],
            [
                'title' => 'Technical',
                'items' => [
                    ['name' => 'Full Stack Web Development', 'text' => 'Custom websites, front end, back end, database'],
                    ['name' => 'Embedded Systems & IoT', 'text' => 'Embedded systems and IoT hardware projects, sensors, device integration'],
                ],
            ],
        ],
    ],

    'skills' => [
        ['title' => 'Social Media & Creative', 'items' => ['Social Media Management', 'Content Strategy & Scheduling', 'Graphic Design', 'Logo & Brand Identity Design', 'Video Editing', 'High-CTA Thumbnail Design', 'Book Cover & Page Design']],
        ['title' => 'Technical', 'items' => ['Full Stack Web Development', 'Embedded Systems & IoT']],
    ],

    'tools' => [
        ['title' => 'Social Media & Creative', 'items' => ['CapCut', 'Canva', 'Metricool', 'Meta Business Suite', 'MeisterTask', 'Listadum', 'Monday.com']],
        ['title' => 'Technical', 'items' => ['VS Code', 'phpMyAdmin', 'Firestore', 'Arduino IDE', 'Windsurf', 'Laragon', 'Cisco Packet Tracer', 'Postman']],
        ['title' => 'AI Tools', 'items' => ['Claude', 'ChatGPT', 'Gemini', 'Qwen Studio', 'HeyGen', 'Perplexity', 'Grok', 'Flow', 'ElevenLabs', 'Pepit']],
    ],

    'experience' => [
        [
            'title' => 'Social Media & Creative',
            'roles' => [
                ['role' => 'Social Media Manager & Content Creator', 'points' => [
                    'Managed content calendars and scheduled/published posts across multiple platforms using Metricool and Meta Business Suite',
                    'Designed graphics, thumbnails, and short-form video for client brands',
                    'Created book cover and interior page designs',
                    'Wrote captions and maintained brand voice consistency',
                ]],
                ['role' => 'Logo Designer', 'points' => ['Designed logos and brand identity assets for clients']],
            ],
        ],
        [
            'title' => 'Technical',
            'roles' => [
                ['role' => 'Full Stack Web Developer', 'points' => [
                    'Built full stack websites end-to-end, including the Afhim Wear e-commerce site',
                    'Worked across front end, back end, and database (Firestore)',
                ]],
                ['role' => 'Embedded Systems & IoT Developer', 'points' => [
                    'Built and tested embedded systems and IoT hardware projects',
                    'Worked with sensors, device integration, and networking fundamentals',
                ]],
            ],
        ],
    ],

    'industries' => ['Marketing Agencies', 'Home Services', 'Healthcare', 'Beauty', 'E-commerce', 'Local Businesses', 'Publishing/Books'],

    'webProject' => [
        'badge' => 'Featured Project',
        'title' => 'Afhim Wear: E-commerce Website',
        'role' => 'Role: Full Stack Developer (design, front end, back end, database)',
        'url' => 'https://afhim-wear.projectsmiledentalclinic.com/',
    ],

    'services' => [
        'intro' => 'From social media management to full stack development, I offer two distinct tracks of service tailored to help your brand grow online and build the systems behind it.',
        'groups' => [
            [
                'title' => 'Social Media & Creative Services',
                'items' => [
                    ['name' => 'Social Media Management', 'text' => 'Growing and managing brand accounts from calendar to community.', 'list' => ['Content Calendars', 'Scheduling & Posting', 'Captions', 'Community Management & Analytics']],
                    ['name' => 'Logo Design', 'text' => "Creating unique memorable logos that capture your brand's essence.", 'list' => ['Custom Logo Creation', 'Brand Identity', 'Multiple Concepts', 'Vector Files']],
                    ['name' => 'High-CTA Thumbnail Design', 'text' => 'Eye-catching thumbnails that boost click-through rates.', 'list' => ['YouTube Thumbnails', 'Social Media Graphics', 'Split Composition', 'Bold Typography']],
                    ['name' => 'Video Editing', 'text' => 'Professional video editing for ads, documentaries, and more.', 'list' => ['Motion Graphics', 'Subtitles & Captions', 'Color Grading', 'Sound Design']],
                    ['name' => 'Graphic Design', 'text' => 'Posters, flyers, business cards, and social media graphics.', 'list' => ['Print Materials', 'Social Media Items', 'Marketing Collateral', 'Brand Guidelines']],
                    ['name' => 'Book Cover & Page Design', 'text' => 'Cover and interior page design for authors and publishers.', 'list' => ['Cover Design', 'Interior Page Layout', 'Print & Digital Formats', 'Typography']],
                    ['name' => 'Social Media Content Creation', 'text' => 'Content built for the feed: carousels, Reels, and Stories.', 'list' => ['Carousels', 'Reels', 'Stories', 'On-Brand Visual Style']],
                ],
            ],
            [
                'title' => 'Technical Services',
                'items' => [
                    ['name' => 'Full Stack Web Development', 'text' => 'Custom websites built end-to-end. See the Afhim Wear project.', 'list' => ['Front End', 'Back End', 'Database', 'Responsive & SEO Friendly']],
                    ['name' => 'Embedded Systems & IoT', 'text' => 'Embedded hardware projects, from sensor to system.', 'list' => ['Embedded Hardware', 'Sensor & Device Integration', 'Troubleshooting']],
                ],
            ],
        ],
    ],

    'contact' => [
        'heading' => "Let's create something amazing",
        'text' => "Have a project in mind? I'd love to hear from you. Let's discuss how I can help bring your vision to life with creative design solutions.",
    ],

    'resume' => [
        'text' => 'A full overview of my skills, experience, and education.',
        'file' => 'files/Brendon-Flores-Resume.pdf',
    ],
];
