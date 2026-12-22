<?php
/**
 * Products Page Data (CRM & HRMS)
 */

return [
    'hero' => [
        'heading' => 'Smart CRM & HRMS Built for Growing Teams',
        'subheading' => 'Two powerful, customizable platforms—Addymize CRM and Addymize HRMS—designed to streamline your sales pipeline and workforce operations.',
        'ctaText' => 'Request Live Demo',
        'ctaUrl' => '#get-a-quote',
    ],
    'products' => [
        [
            'id' => 'crm',
            'badge' => 'Sales & Lead Management',
            'title' => 'Addymize CRM',
            'description' => 'Capture every lead, automate follow-ups, and close deals faster with a clean, visual sales pipeline built for modern teams.',
            'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1100&q=80',
            'accent' => 'text-blue-600 bg-blue-50 border-blue-100',
            'btnClass' => 'bg-blue-600 hover:bg-blue-700 text-white',
            'ctaText' => 'Request CRM Demo',
            'modules' => [
                ['title' => 'Lead & Deal Pipeline', 'text' => 'Track inquiries across stages from first contact to deal won.'],
                ['title' => 'WhatsApp & Email Alerts', 'text' => 'Instant notifications so your team never misses a hot lead.'],
                ['title' => 'Follow-Up Reminders', 'text' => 'Automated daily tasks, call logs, and activity history.'],
                ['title' => 'Real-Time Analytics', 'text' => 'Monitor team performance, conversion rates, and revenue.'],
            ],
        ],
        [
            'id' => 'hrms',
            'badge' => 'Workforce & Payroll Suite',
            'title' => 'Addymize HRMS',
            'description' => 'Simplify attendance, leave approvals, employee onboarding, and monthly payroll in one unified HR dashboard.',
            'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1100&q=80',
            'accent' => 'text-emerald-700 bg-emerald-50 border-emerald-100',
            'btnClass' => 'bg-slate-900 hover:bg-slate-800 text-white',
            'ctaText' => 'Request HRMS Demo',
            'modules' => [
                ['title' => 'Attendance & Shifts', 'text' => 'Daily check-in/out logs, shift rosters, and late tracking.'],
                ['title' => 'Leave Management', 'text' => 'One-click leave requests, approvals, and holiday calendars.'],
                ['title' => 'Automated Payroll', 'text' => 'Salary calculations, deductions, and instant PDF payslips.'],
                ['title' => 'Employee Portal', 'text' => 'Centralized documents, profiles, and self-service access.'],
            ],
        ],
    ],
    'benefits' => [
        ['step' => '01', 'title' => 'Fast Deployment', 'text' => 'Go live in days instead of months with ready-to-use modules.'],
        ['step' => '02', 'title' => '100% Customizable', 'text' => 'Tailored branding, workflows, and fields for your business.'],
        ['step' => '03', 'title' => 'Clean Source Code', 'text' => 'Modular PHP & Tailwind architecture with full control.'],
        ['step' => '04', 'title' => '24/7 Support', 'text' => 'Dedicated onboarding, updates, and technical assistance.'],
    ],
    'faqs' => [
        [
            'q' => 'Can Addymize CRM and HRMS be customized for our workflow?',
            'a' => 'Yes, both platforms are 100% customizable—including custom fields, approval hierarchies, branding, and role-based permissions.',
        ],
        [
            'q' => 'How quickly can we go live with CRM or HRMS?',
            'a' => 'Standard deployment takes 2–5 business days, including your company branding, data import, and team onboarding.',
        ],
        [
            'q' => 'Do we get full source code and hosting control?',
            'a' => 'Yes, we offer both cloud-hosted plans and self-hosted deployments with clean, modular PHP & Tailwind source code.',
        ],
        [
            'q' => 'Is WhatsApp, Email, and Biometric integration supported?',
            'a' => 'Yes, Addymize CRM supports WhatsApp & Email lead alerts, and Addymize HRMS supports shift logs, biometric sync, and automated PDF payslips.',
        ],
    ],
];
