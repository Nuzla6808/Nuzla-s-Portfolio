<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $data = [
            'profile' => [
                'name' => 'Nuzla Nawshad',
                'title' => 'Frontend Developer and UX/UI Designer',
                'description' => 'A versatile Frontend Developer and UX/UI Designer with expertise in web development, UI/UX design, and strategic marketing. Combining technical proficiency with creative marketing insights to build innovative digital solutions and drive impactful brand strategies.',
                'location' => 'Gelioya, Kandy, Sri Lanka',
                'email' => 'nuzla9445@gmail.com',
                'phone' => '+94 77 713 6277',
                'linkedin' => 'https://www.linkedin.com/in/nuzla-nawshad',
                'github' => 'https://github.com/Nuzla6808',
            ],
            
            'experiences' => [
                [
                    'title' => 'Social Media Handler',
                    'company' => 'Freelancer - Part Time',
                    'period' => 'January 2026 - Present',
                    'responsibilities' => [
                        'Design high-engagement visual assets, including social media posts, infographics, and short-form videos using Adobe Illustrator, Canva, and Figma.',
                        'Manage daily operations across social media channels, engaging with the audience to build brand loyalty and increase organic reach.',
                        'Develop and execute monthly content calendars aligned with marketing goals to drive traffic and user engagement.'
                    ]
                ],
                [
                    'title' => 'Associate Frontend Developer',
                    'company' => 'Infora Tech - Part Time',
                    'period' => 'June 2025 - March 2026',
                    'responsibilities' => [
                        'Architect and maintain responsive web applications using React.js, TypeScript, and PHP.',
                        'Manage the full development lifecycle of WordPress platforms, from UI design to custom theme and plugin engineering.',
                        'Design mobile application interfaces in Figma and translate them into functional code.',
                        'Implement and manage MySQL databases to support data-driven website functionality.'
                    ]
                ],
                [
                    'title' => 'Associate UX/UI Designer',
                    'company' => 'Muve Mobility (PVT) (LTD)',
                    'period' => 'August 2025 - September 2025',
                    'responsibilities' => [
                        'Produced comprehensive wireframes, mockups, and interactive prototypes in Figma to visualize complex user flows',
                        'Conducted iterative user research and usability testing to gather data-driven insights for design optimization.',
                        'Collaborated closely with senior designers and product teams to translate user requirements into intuitive, user-friendly interfaces.'
                    ]
                ],
            ],
            
            'projects' => [
                [
                    'title' => 'Logistic Cargo',
                    'description' => 'A comprehensive cargo ship and logistics management system with intuitive UI for tracking shipments, managing inventory, and optimizing delivery routes.',
                    'tags' => ['UI/UX Design', 'Figma', 'Logistics'],
                    'link' => '#',
                    'category' => 'UXUI'
                ],
                [
                    'title' => 'Event Management System',
                    'description' => 'Evento - A modern event management platform that streamlines event planning, ticketing, and attendee management with a clean and user-friendly interface.',
                    'tags' => ['UI/UX Design', 'Figma', 'Event Management'],
                    'link' => '#',
                    'category' => 'UXUI'
                ],
                [
                    'title' => 'MUVE Passenger App',
                    'description' => 'A sleek mobile application for passengers and drivers, featuring real-time tracking, seamless booking, and intuitive navigation for enhanced mobility experience.',
                    'tags' => ['Mobile Design', 'Figma', 'Transportation'],
                    'link' => '#',
                    'category' => 'UXUI'
                ],
                [
                    'title' => 'Hypemedia Photography',
                    'description' => 'A stunning photography portfolio website built with Cubkit for SLT Competition, showcasing professional photography work with elegant galleries and smooth navigation.',
                    'tags' => ['Web Development', 'Cubkit', 'Photography'],
                    'link' => '#',
                    'category' => 'UXUI'
                ],
                [
                    'title' => 'Yuno - Task Manager',
                    'description' => 'A complete redesign of a task management UI kit featuring modern aesthetics, intuitive workflows, and comprehensive component library for productivity applications.',
                    'tags' => ['UI/UX Design', 'Figma', 'Task Management'],
                    'link' => '#',
                    'category' => 'UXUI'
                ],
                [
                    'title' => 'Sustain Build Consultants',
                    'description' => 'A professional WordPress website for a construction consulting firm, featuring service portfolios, project showcases, and client testimonials with responsive design.',
                    'tags' => ['WordPress', 'Web Development', 'Consulting'],
                    'link' => '#',
                    'category' => 'Frontend Developer'
                ],
                [
                    'title' => 'Infora Academy',
                    'description' => 'A modern and interactive educational platform built with React.Js. Features responsive design, intuitive navigation, and comprehensive course management for an enhanced learning experience.',
                    'tags' => ['React.Js', 'Web Development', 'Education'],
                    'link' => 'https://inforaacademy.com/',
                    'category' => 'Frontend Developer'
                ],
            ],
            
            'skills' => [
                'technical' => [
                    'Visual Studio Code',
                    'Adobe Illustrator',
                    'Figma',
                    'HTML/CSS',
                    'JavaScript',
                    'React.js',
                    'PHP',
                    'MySQL',
                    'WordPress',
                    'Bootstrap',
                    'Microsoft Office',
                    'Canva',
                    'Java',
                    'Framer'
                ],
                'soft' => [
                    'Teamwork',
                    'Communication',
                    'Critical Thinking',
                    'Time Management',
                    'Creativity',
                    'Negotiation'
                ]
            ],
            
            'education' => [
                [
                    'degree' => 'Digital Marketing',
                    'field' => '',
                    'institution' => 'Self - Directed',
                    'location' => 'Online',
                    'period' => 'June 2025 - Present'
                ],
                [
                    'degree' => 'Pearson BTEC HND in Computing',
                    'field' => 'Software Engineering',
                    'institution' => 'Solent University',
                    'location' => 'London, UK',
                    'period' => 'Jan 2023 - Mar 2025'
                ],
                [
                    'degree' => 'Diploma in Technology',
                    'field' => '',
                    'institution' => 'Metropolitan University',
                    'location' => 'London, UK',
                    'period' => 'Feb 2020 - June 2020'
                ],
            ],
            
            'references' => [
                [
                    'name' => 'Mohammed Rikaz',
                    'title' => 'Senior Software Developer at Minutes UAE',
                    'phone' => '+94 775 223 1014 • +971 55 475 5996'
                ]
            ],
        ];
        
        return view('portfolio', $data);
    }

    public function projectsUxui(): View
    {
        $projects = [
            [
                'title' => 'Logistic Cargo',
                'description' => 'A comprehensive cargo ship and logistics management system with intuitive UI for tracking shipments, managing inventory, and optimizing delivery routes.',
                'tags' => ['UI/UX Design', 'Figma', 'Logistics'],
                'link' => '#'
            ],
            [
                'title' => 'Event Management System',
                'description' => 'Evento - A modern event management platform that streamlines event planning, ticketing, and attendee management with a clean and user-friendly interface.',
                'tags' => ['UI/UX Design', 'Figma', 'Event Management'],
                'link' => '#'
            ],
            [
                'title' => 'MUVE Passenger App',
                'description' => 'A sleek mobile application for passengers and drivers, featuring real-time tracking, seamless booking, and intuitive navigation for enhanced mobility experience.',
                'tags' => ['Mobile Design', 'Figma', 'Transportation'],
                'link' => '#'
            ],
            [
                'title' => 'Hypemedia Photography',
                'description' => 'A stunning photography portfolio website built with Cubkit for SLT Competition, showcasing professional photography work with elegant galleries and smooth navigation.',
                'tags' => ['Web Development', 'Cubkit', 'Photography'],
                'link' => '#'
            ],
            [
                'title' => 'Yuno - Task Manager',
                'description' => 'A complete redesign of a task management UI kit featuring modern aesthetics, intuitive workflows, and comprehensive component library for productivity applications.',
                'tags' => ['UI/UX Design', 'Figma', 'Task Management'],
                'link' => '#'
            ],
        ];

        return view('projects.uxui', ['projects' => $projects, 'category' => 'UX/UI Design']);
    }

    public function projectsFrontendDeveloper(): View
    {
        $projects = [
            [
                'title' => 'Sustain Build Consultants',
                'description' => 'A professional WordPress website for a construction consulting firm, featuring service portfolios, project showcases, and client testimonials with responsive design.',
                'tags' => ['WordPress', 'Web Development', 'Consulting'],
                'link' => '#'
            ],
            [
                'title' => 'Infora Academy',
                'description' => 'A modern and interactive educational platform built with React.Js, designed and developed using Cursor AI. Features responsive design, intuitive navigation, and comprehensive course management for an enhanced learning experience.',
                'tags' => ['React.Js', 'Web Development', 'Education'],
                'link' => 'https://inforaacademy.com/'
            ],
        ];

        return view('projects.frontend', ['projects' => $projects, 'category' => 'Frontend Developer']);
    }

}

