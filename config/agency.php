<?php

/*
|--------------------------------------------------------------------------
| Agency website content
|--------------------------------------------------------------------------
|
| All marketing copy for the single-page website lives here so it can be
| edited without touching the Blade templates. Replace the placeholder
| content (projects, testimonials, contact details) with real data.
|
*/

return [

    'name' => 'Formline',
    'tagline' => 'Digital Product & Experience Studio',
    'description' => 'Formline is an independent UX/UI design studio crafting digital products, websites and brands that people love to use and businesses love to grow with.',

    'contact' => [
        'email' => 'hello@formline.studio',
        'phone' => '+1 (555) 014-2290',
        'location' => 'Lisbon, Portugal · Working worldwide',
        'hours' => 'Mon – Fri, 9:00 – 18:00 WET',
    ],

    'social' => [
        ['name' => 'Dribbble', 'icon' => 'dribbble', 'url' => 'https://dribbble.com/'],
        ['name' => 'Behance', 'icon' => 'behance', 'url' => 'https://www.behance.net/'],
        ['name' => 'LinkedIn', 'icon' => 'linkedin', 'url' => 'https://www.linkedin.com/'],
        ['name' => 'Instagram', 'icon' => 'instagram', 'url' => 'https://www.instagram.com/'],
    ],

    'navigation' => [
        ['label' => 'Home', 'target' => 'home'],
        ['label' => 'About', 'target' => 'about'],
        ['label' => 'Services', 'target' => 'services'],
        ['label' => 'Work', 'target' => 'work'],
        ['label' => 'Testimonials', 'target' => 'testimonials'],
        ['label' => 'Contact', 'target' => 'contact'],
    ],

    'clients' => ['Aurora', 'Vessel', 'Maison Ora', 'Pulse', 'Northbound', 'Atlas', 'Kinfolk Labs', 'Brightway'],

    'hero_stats' => [
        ['value' => 4.9, 'decimals' => 1, 'suffix' => '/5', 'label' => 'Average client rating'],
        ['value' => 120, 'decimals' => 0, 'suffix' => '+', 'label' => 'Products shipped'],
    ],

    'about_stats' => [
        ['value' => 180, 'suffix' => '+', 'label' => 'Projects completed'],
        ['value' => 95, 'suffix' => '+', 'label' => 'Happy clients'],
        ['value' => 12, 'suffix' => '', 'label' => 'Years of experience'],
        ['value' => 18, 'suffix' => '', 'label' => 'Design awards'],
    ],

    'strengths' => [
        ['title' => 'Research-led', 'text' => 'Every decision is grounded in real user insight, not guesswork.'],
        ['title' => 'Senior team only', 'text' => 'You work directly with experienced designers from day one.'],
        ['title' => 'Built to ship', 'text' => 'Developer-ready files, systems and specs that survive handoff.'],
    ],

    'services' => [
        [
            'icon' => 'layers',
            'title' => 'UI/UX Design',
            'text' => 'Research, flows, wireframes and polished interfaces that make complex products feel effortless.',
            'tags' => ['Research', 'Prototyping', 'Usability'],
        ],
        [
            'icon' => 'monitor',
            'title' => 'Website Design',
            'text' => 'Conversion-focused marketing sites with bold storytelling, crafted motion and solid performance.',
            'tags' => ['Landing pages', 'CMS', 'Motion'],
        ],
        [
            'icon' => 'layout-dashboard',
            'title' => 'Web Application Design',
            'text' => 'Dashboards and SaaS platforms designed around real workflows, data density and scale.',
            'tags' => ['SaaS', 'Dashboards', 'B2B'],
        ],
        [
            'icon' => 'smartphone',
            'title' => 'Mobile App Design',
            'text' => 'Native-feeling iOS and Android experiences with thoughtful gestures and micro-interactions.',
            'tags' => ['iOS', 'Android', 'Interaction'],
        ],
        [
            'icon' => 'pen-tool',
            'title' => 'Branding & Identity',
            'text' => 'Distinct visual identities, from strategy and naming to logo, type and brand guidelines.',
            'tags' => ['Strategy', 'Logo', 'Guidelines'],
        ],
        [
            'icon' => 'component',
            'title' => 'Design Systems',
            'text' => 'Scalable component libraries and tokens that keep teams consistent and shipping faster.',
            'tags' => ['Tokens', 'Components', 'Docs'],
        ],
    ],

    'project_filters' => [
        'all' => 'All work',
        'product' => 'Product',
        'mobile' => 'Mobile',
        'web' => 'Website',
        'branding' => 'Branding',
    ],

    'projects' => [
        [
            'title' => 'Aurora Bank',
            'category' => 'mobile',
            'category_label' => 'Fintech · Mobile App',
            'description' => 'A calm, trust-first banking app that cut onboarding time in half for 400k new customers.',
            'services' => ['UX Research', 'Mobile UI', 'Prototyping'],
            'image' => 'images/work/aurora.svg',
            'year' => '2026',
            'size' => 'large',
        ],
        [
            'title' => 'Vessel',
            'category' => 'product',
            'category_label' => 'Logistics · SaaS Platform',
            'description' => 'Real-time fleet operations dashboard bringing 30 data sources into one clear command view.',
            'services' => ['Web App', 'Data Viz', 'Design System'],
            'image' => 'images/work/vessel.svg',
            'year' => '2026',
            'size' => 'default',
        ],
        [
            'title' => 'Maison Ora',
            'category' => 'branding',
            'category_label' => 'Fashion · Brand Identity',
            'description' => 'An elegant identity and e-commerce experience for a slow-fashion label from Porto.',
            'services' => ['Branding', 'Art Direction', 'E-commerce'],
            'image' => 'images/work/maison-ora.svg',
            'year' => '2025',
            'size' => 'default',
        ],
        [
            'title' => 'Pulse Health',
            'category' => 'mobile',
            'category_label' => 'Healthcare · Mobile App',
            'description' => 'A patient companion app that turned daily check-ins into a habit, lifting retention by 38%.',
            'services' => ['Service Design', 'Mobile UI', 'Accessibility'],
            'image' => 'images/work/pulse.svg',
            'year' => '2025',
            'size' => 'default',
        ],
        [
            'title' => 'Northbound',
            'category' => 'web',
            'category_label' => 'Travel · Website',
            'description' => 'An immersive, story-driven website for an adventure travel company, with booking built in.',
            'services' => ['Website', 'Motion', 'Webflow'],
            'image' => 'images/work/northbound.svg',
            'year' => '2025',
            'size' => 'default',
        ],
        [
            'title' => 'Atlas Design System',
            'category' => 'product',
            'category_label' => 'Enterprise · Design System',
            'description' => 'A token-driven system of 140+ components serving six product teams across three platforms.',
            'services' => ['Design Tokens', 'Components', 'Documentation'],
            'image' => 'images/work/atlas.svg',
            'year' => '2024',
            'size' => 'large',
        ],
    ],

    'process' => [
        ['title' => 'Discover', 'text' => 'We dig into your business, users and goals through workshops, interviews and audits.', 'duration' => '1–2 weeks'],
        ['title' => 'Strategy', 'text' => 'We map journeys, information architecture and success metrics to plan the experience.', 'duration' => '1–2 weeks'],
        ['title' => 'Design', 'text' => 'We explore visual concepts, then craft and test high-fidelity interfaces and prototypes.', 'duration' => '3–6 weeks'],
        ['title' => 'Develop', 'text' => 'We partner with engineers to turn designs into fast, accessible, functional products.', 'duration' => '4–8 weeks'],
        ['title' => 'Launch', 'text' => 'We ship, measure and keep optimising so the product keeps improving after launch.', 'duration' => 'Ongoing'],
    ],

    'testimonials' => [
        [
            'quote' => 'Formline didn\'t just redesign our app, they rethought how our customers feel about money. Onboarding completion jumped from 41% to 78% within a quarter.',
            'name' => 'Sofia Marques',
            'role' => 'Head of Product',
            'company' => 'Aurora Bank',
            'avatar' => null,
            'rating' => 5,
        ],
        [
            'quote' => 'The most senior, organised design partner we\'ve worked with. Their design system saved our engineers weeks on every release.',
            'name' => 'Daniel Okafor',
            'role' => 'VP Engineering',
            'company' => 'Atlas Cloud',
            'avatar' => null,
            'rating' => 5,
        ],
        [
            'quote' => 'They captured the soul of our brand better than we could describe it ourselves. Online sales grew 2.3× after the relaunch.',
            'name' => 'Inês Carvalho',
            'role' => 'Founder & Creative Director',
            'company' => 'Maison Ora',
            'avatar' => null,
            'rating' => 5,
        ],
        [
            'quote' => 'Complex logistics data, made genuinely simple. Our operators now find what they need in seconds rather than minutes.',
            'name' => 'Marcus Lindqvist',
            'role' => 'Chief Operating Officer',
            'company' => 'Vessel Logistics',
            'avatar' => null,
            'rating' => 5,
        ],
        [
            'quote' => 'Clear process, sharp thinking and beautiful craft. Formline felt like an extension of our own team from the very first workshop.',
            'name' => 'Priya Raman',
            'role' => 'Director of Digital',
            'company' => 'Pulse Health',
            'avatar' => null,
            'rating' => 4.5,
        ],
    ],

];
