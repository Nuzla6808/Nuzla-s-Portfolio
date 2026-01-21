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
                'title' => 'Full Stack Developer | Marketing Manager',
                'description' => 'A versatile Full Stack Developer and Marketing Manager with expertise in web development, UI/UX design, and strategic marketing. Combining technical proficiency with creative marketing insights to build innovative digital solutions and drive impactful brand strategies.',
                'location' => 'Gelioya, Kandy, Sri Lanka',
                'email' => 'nuzla9445@gmail.com',
                'phone' => '+94 77 713 6277',
                'linkedin' => 'https://www.linkedin.com/in/nuzla-nawshad',
                'github' => 'https://github.com/Nuzla6808',
            ],
            
            'experiences' => [
                [
                    'title' => 'Marketing Manager',
                    'company' => 'Infora Tech',
                    'period' => 'January 2026 - Present',
                    'responsibilities' => [
                        'Developing and executing comprehensive marketing strategies to enhance brand visibility',
                        'Managing digital marketing campaigns across multiple platforms',
                        'Analyzing market trends and customer insights to drive business growth',
                        'Collaborating with cross-functional teams to align marketing initiatives with business objectives',
                        'Creating engaging content and managing social media presence'
                    ]
                ],
                [
                    'title' => 'Full Stack Developer',
                    'company' => 'Infora Tech',
                    'period' => 'June 2025 - Present',
                    'responsibilities' => [
                        'Developing and maintaining full-stack web applications using modern technologies',
                        'Building responsive front-end interfaces with HTML, CSS, JavaScript, and React',
                        'Implementing back-end solutions with PHP and MySQL databases',
                        'Designing mobile applications and UI/UX prototypes in Figma',
                        'Managing the entire development lifecycle from design to deployment'
                    ]
                ],
                [
                    'title' => 'UX/UI Designer Intern',
                    'company' => 'Muve Mobility (PVT) (LTD)',
                    'period' => 'August 2025 - September 2025',
                    'responsibilities' => [
                        'Assisted in creating wireframes, mockups, and prototypes using Figma',
                        'Conducted user research and usability testing to gather feedback',
                        'Collaborated with senior designers and product teams to translate user needs into intuitive interfaces'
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

