<?php

// Single source of truth for the portfolio copy.
// Served at GET /api/portfolio and exported for the static frontend with `php artisan portfolio:export`.

return [
    'profile' => [
        'name' => 'Brendon Flores',
        'location' => 'Bongabong, Oriental Mindoro, Philippines',
        'school' => 'IT student, Mindoro State University',
        'email' => 'brendonflores28@gmail.com',
        'phone' => '09275528001',
        'roles' => ['Social media manager', 'Graphic designer', 'Video editor', 'Full stack developer', 'IoT developer'],
        'intro' => "I handle social media, design and video for small brands. I also build websites and IoT projects, but that's a separate line of work.",
        'links' => [
            ['label' => 'OnlineJobs.ph', 'url' => 'https://www.onlinejobs.ph/jobseekers/info/4588541'],
            ['label' => 'LinkedIn', 'url' => 'https://ph.linkedin.com/in/brendon-flores-922894424'],
        ],
    ],

    'about' => [
        'paragraphs' => [
            "I manage brand accounts. That means planning the content calendar, making the posts (graphics, thumbnails, short videos, now and then a book cover), writing the captions and keeping the voice the same from post to post.",
            "On the technical side I build websites and work on embedded and IoT hardware. I'm studying IT at Mindoro State University, and most of my builds start as school or client projects.",
            "I keep the two apart on purpose. One job is getting a brand seen. The other is building what runs behind it.",
        ],
    ],

    'skills' => [
        ['title' => 'Social media and creative', 'text' => 'Social media management, content planning and scheduling, graphic design, logo and brand identity, video editing, thumbnails built to get clicked, book covers and interior pages.'],
        ['title' => 'Technical', 'text' => 'Full stack web development, embedded systems and IoT.'],
    ],

    'tools' => [
        ['title' => 'Creative and social', 'text' => 'CapCut, Canva, Metricool, Meta Business Suite, MeisterTask, Listadum, Monday.com'],
        ['title' => 'Technical', 'text' => 'VS Code, phpMyAdmin, Firestore, Arduino IDE, Windsurf, Laragon, Cisco Packet Tracer, Postman'],
        ['title' => 'AI', 'text' => 'Claude, ChatGPT, Gemini, Qwen Studio, HeyGen, Perplexity, Grok, Flow, ElevenLabs, Pepit'],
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
        ['role' => 'Logo designer', 'points' => ['Designed logos and brand assets for clients.']],
        [
            'role' => 'Full stack web developer',
            'points' => [
                'Built websites from design to database, including the Afhim Wear online store.',
                'Worked on the front end, the back end and the database (Firestore).',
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
        'title' => 'Afhim Wear',
        'text' => 'Online clothing store. I did the design, front end, back end and database.',
        'url' => 'https://afhim-wear.projectsmiledentalclinic.com/',
    ],

    'services' => [
        'intro' => 'Two kinds of work: helping a brand get seen online, and building the things behind it.',
        'groups' => [
            [
                'title' => 'Social media and creative',
                'items' => [
                    ['name' => 'Social media management', 'text' => 'I run the account from calendar to comments.', 'list' => 'Content calendars, scheduling and posting, captions, community management, analytics'],
                    ['name' => 'Content creation', 'text' => 'Posts made for the feed.', 'list' => 'Carousels, Reels, Stories, a consistent visual style'],
                    ['name' => 'Thumbnail design', 'text' => 'Thumbnails made to get the click.', 'list' => 'YouTube thumbnails, social graphics, split layouts, bold type'],
                    ['name' => 'Video editing', 'text' => 'Ads, short-form and longer edits.', 'list' => 'Motion graphics, subtitles and captions, color grading, sound design'],
                    ['name' => 'Graphic design', 'text' => 'Posters, flyers, business cards and social graphics.', 'list' => 'Print materials, social media items, marketing collateral, brand guidelines'],
                    ['name' => 'Logo design', 'text' => 'A logo that fits the brand.', 'list' => 'Custom logos, brand identity, a few concepts to choose from, vector files'],
                    ['name' => 'Book covers and pages', 'text' => 'Covers and interiors for authors and publishers.', 'list' => 'Cover design, interior layout, print and digital formats, typography'],
                ],
            ],
            [
                'title' => 'Technical',
                'items' => [
                    ['name' => 'Full stack web development', 'text' => 'Websites built from start to finish. See Afhim Wear.', 'list' => 'Front end, back end, database, responsive and SEO friendly'],
                    ['name' => 'Embedded systems and IoT', 'text' => 'Hardware projects, from the sensor to the finished system.', 'list' => 'Embedded hardware, sensors and device integration, troubleshooting'],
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
