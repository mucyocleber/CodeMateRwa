<?php
/**
 * About section data configuration
 */

class AboutData {
    public static function getMissionData() {
        return [
            'title' => 'Our Mission',
            'description' => 'To democratize technology access in Rwanda by providing world-class software solutions, comprehensive training programs, and fostering a thriving tech ecosystem that creates opportunities for all.',
            'points' => [
                'Deliver cutting-edge solutions',
                'Train the next generation', 
                'Build sustainable partnerships'
            ]
        ];
    }
    
    public static function getVisionData() {
        return [
            'title' => 'Our Vision',
            'description' => 'To position Rwanda as a leading technology hub in Africa, where innovation thrives, digital literacy is universal, and technology serves as a catalyst for economic growth and social development.',
            'goals' => [
                ['2030', 'Digital Rwanda Vision'],
                ['1000+', 'Developers Trained']
            ]
        ];
    }
    
    public static function getCoreValues() {
        return [
            [
                'name' => 'Innovation',
                'icon' => 'fas fa-lightbulb',
                'description' => 'Embracing cutting-edge technologies and creative solutions'
            ],
            [
                'name' => 'Community', 
                'icon' => 'fas fa-users',
                'description' => 'Building strong relationships and supporting local talent'
            ],
            [
                'name' => 'Excellence',
                'icon' => 'fas fa-star', 
                'description' => 'Delivering exceptional quality in everything we do'
            ],
            [
                'name' => 'Integrity',
                'icon' => 'fas fa-handshake',
                'description' => 'Maintaining transparency and ethical practices'
            ]
        ];
    }
    
    public static function getServicesOverview() {
        return [
            [
                'name' => 'Software Development',
                'icon' => 'fas fa-code',
                'description' => 'Custom web and mobile applications using modern technologies like React, Node.js, Flutter, and Python.',
                'features' => ['Web Apps', 'Mobile Apps', 'APIs']
            ],
            [
                'name' => 'Training & Mentorship',
                'icon' => 'fas fa-graduation-cap', 
                'description' => 'Comprehensive coding bootcamps, workshops, and one-on-one mentorship programs for aspiring developers.',
                'features' => ['Bootcamps', 'Workshops', 'Mentoring']
            ],
            [
                'name' => 'Digital Transformation',
                'icon' => 'fas fa-chart-line',
                'description' => 'Helping businesses modernize their operations through technology adoption and digital strategy consulting.',
                'features' => ['Strategy', 'Automation', 'Analytics']
            ],
            [
                'name' => 'Community Building',
                'icon' => 'fas fa-network-wired',
                'description' => 'Organizing tech events, hackathons, and networking sessions to strengthen Rwanda\'s tech ecosystem.',
                'features' => ['Events', 'Hackathons', 'Networking']
            ]
        ];
    }
    
    public static function getStatCards() {
        return [
            [
                'icon' => 'fas fa-project-diagram',
                'label' => 'Projects Delivered',
                'description' => 'Successful software solutions across various industries'
            ],
            [
                'icon' => 'fas fa-users-cog', 
                'label' => 'Developers Trained',
                'description' => 'Skilled professionals now working in tech industry'
            ],
            [
                'icon' => 'fas fa-building',
                'label' => 'Business Partners', 
                'description' => 'Companies we\'ve helped transform digitally'
            ],
            [
                'icon' => 'fas fa-calendar-check',
                'label' => 'Events Hosted',
                'description' => 'Tech meetups, workshops, and community gatherings'
            ]
        ];
    }
}