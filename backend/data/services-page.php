<?php
/**
 * Services Page Data
 */

return [
    'hero' => [
        'heading' => 'Digital Services Built to Grow Your Business',
        'subheading' => 'From high-converting UI/UX and custom PHP web applications to SEO and cloud optimization, we deliver end-to-end digital solutions.',
        'ctaText' => 'Get a Free Quote',
        'ctaUrl' => '#get-a-quote',
    ],
    'services' => [
        [
            'title' => 'UI/UX & Brand Design',
            'description' => 'Modern, conversion-focused interfaces crafted to engage visitors across desktop and mobile.',
            'deliverables' => ['Wireframes & Prototypes', 'Responsive Web UI', 'Brand Identity & Guidelines'],
            'theme' => 'bg-blue-50/70 border-blue-200/80 hover:border-blue-400',
            'dot' => 'bg-blue-600',
        ],
        [
            'title' => 'Custom PHP & Web Apps',
            'description' => 'Fast, modular, and secure web applications engineered around your exact business workflow.',
            'deliverables' => ['Clean Modular PHP', 'REST APIs & Admin Panels', 'Database Architecture'],
            'theme' => 'bg-emerald-50/70 border-emerald-200/80 hover:border-emerald-400',
            'dot' => 'bg-emerald-600',
        ],
        [
            'title' => 'SEO & Digital Marketing',
            'description' => 'Data-driven SEO and paid campaigns designed to bring qualified leads and measurable ROI.',
            'deliverables' => ['Technical & On-Page SEO', 'Google & Meta Ads', 'Conversion Tracking'],
            'theme' => 'bg-amber-50/75 border-amber-200/80 hover:border-amber-400',
            'dot' => 'bg-amber-600',
        ],
        [
            'title' => 'E-Commerce Solutions',
            'description' => 'High-speed online storefronts with seamless checkout, inventory sync, and order tracking.',
            'deliverables' => ['Custom Storefront UI', 'Payment Gateway Setup', 'Order & Stock Dashboard'],
            'theme' => 'bg-rose-50/70 border-rose-200/80 hover:border-rose-400',
            'dot' => 'bg-rose-600',
        ],
        [
            'title' => 'CRM & ERP Integration',
            'description' => 'Automate lead capture, sales pipelines, and internal operations in one unified system.',
            'deliverables' => ['Custom CRM Dashboards', 'WhatsApp & Email Alerts', 'HRMS & Billing Modules'],
            'theme' => 'bg-violet-50/70 border-violet-200/80 hover:border-violet-400',
            'dot' => 'bg-violet-600',
        ],
        [
            'title' => 'Cloud & Speed Optimization',
            'description' => 'Core Web Vitals tuning, caching, security hardening, and reliable cloud deployments.',
            'deliverables' => ['Page Speed Optimization', 'SSL & Server Hardening', 'Automated Backups'],
            'theme' => 'bg-cyan-50/70 border-cyan-200/80 hover:border-cyan-400',
            'dot' => 'bg-cyan-600',
        ],
    ],
    'process' => [
        ['step' => '01', 'title' => 'Discovery & Strategy', 'text' => 'We understand your goals, audience, and technical requirements before starting.'],
        ['step' => '02', 'title' => 'UI/UX Design', 'text' => 'Clean, responsive layouts and interactive prototypes tailored to your brand.'],
        ['step' => '03', 'title' => 'Development & QA', 'text' => 'Modular PHP & Tailwind code tested across devices for speed and security.'],
        ['step' => '04', 'title' => 'Launch & Support', 'text' => 'Smooth deployment, SEO readiness, and dedicated ongoing maintenance.'],
    ],
    'technologies' => [
        'frontend' => [
            'label' => 'Frontend',
            'items' => [
                ['name' => 'HTML5', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/html5/html5-original.svg'],
                ['name' => 'React', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/react/react-original.svg'],
                ['name' => 'CSS3', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/css3/css3-original.svg'],
                ['name' => 'Angular', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/angularjs/angularjs-original.svg'],
                ['name' => 'TypeScript', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/typescript/typescript-original.svg'],
                ['name' => 'Vue.js', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/vuejs/vuejs-original.svg'],
                ['name' => 'Bootstrap', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/bootstrap/bootstrap-original.svg'],
                ['name' => 'Next.js', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/nextjs/nextjs-original.svg'],
                ['name' => 'Tailwind CSS', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/tailwindcss/tailwindcss-original.svg'],
                ['name' => 'jQuery', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/jquery/jquery-original.svg'],
            ],
        ],
        'backend' => [
            'label' => 'Backend',
            'items' => [
                ['name' => 'PHP', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/php/php-original.svg'],
                ['name' => 'Laravel', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/laravel/laravel-original.svg'],
                ['name' => 'Node.js', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/nodejs/nodejs-original.svg'],
                ['name' => 'Python', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/python/python-original.svg'],
                ['name' => 'Express', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/express/express-original.svg'],
            ],
        ],
        'database' => [
            'label' => 'Database',
            'items' => [
                ['name' => 'MySQL', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/mysql/mysql-original.svg'],
                ['name' => 'PostgreSQL', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/postgresql/postgresql-original.svg'],
                ['name' => 'MongoDB', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/mongodb/mongodb-original.svg'],
                ['name' => 'Redis', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/redis/redis-original.svg'],
                ['name' => 'Firebase', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/firebase/firebase-plain.svg'],
            ],
        ],
        'tools' => [
            'label' => 'Tools',
            'items' => [
                ['name' => 'Git', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/git/git-original.svg'],
                ['name' => 'Docker', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/docker/docker-original.svg'],
                ['name' => 'Figma', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/figma/figma-original.svg'],
                ['name' => 'AWS', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/amazonwebservices/amazonwebservices-original-wordmark.svg'],
                ['name' => 'VS Code', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/vscode/vscode-original.svg'],
            ],
        ],
    ],
    'faqs' => [
        [
            'q' => 'How long does it take to build a custom website?',
            'a' => 'A standard business website typically takes 1–2 weeks, while custom web applications or CRM/e-commerce platforms take 3–6 weeks depending on scope.',
        ],
        [
            'q' => 'Do you provide mobile-friendly and SEO-ready designs?',
            'a' => 'Yes, every website we build is responsive for mobile/tablet/desktop and follows clean semantic HTML and Core Web Vitals best practices.',
        ],
        [
            'q' => 'Can I manage website content myself after launch?',
            'a' => 'Yes, we build modular Admin Panels so you can update text, images, products, services, and view leads without touching code.',
        ],
        [
            'q' => 'Do you offer ongoing support and maintenance?',
            'a' => 'Yes, we provide 24/7 technical support, security updates, backups, and feature enhancements after launch.',
        ],
    ],
];
