<?php

namespace Database\Seeders;

use App\Models\Job;
use Illuminate\Database\Seeder;

class JobSeeder extends Seeder
{
    public function run(): void
    {
        $jobs = [
            [
                'title' => 'Senior Laravel Developer',
                'company' => 'TechFlow Solutions',
                'location' => 'Remote / Mumbai',
                'salary' => '$80k - $120k',
                'description' => 'We are looking for an experienced Laravel developer to join our core team. You will be responsible for building scalable backend systems...',
                'type' => 'Full-time',
                'status' => 'active',
            ],
            [
                'title' => 'Frontend React Engineer',
                'company' => 'CreativeHub',
                'location' => 'Bangalore, India',
                'salary' => '₹15L - ₹25L',
                'description' => 'Looking for a React expert who loves building pixel-perfect UIs and has a deep understanding of state management...',
                'type' => 'Full-time',
                'status' => 'active',
            ],
            [
                'title' => 'UI/UX Designer',
                'company' => 'DesignPro Agency',
                'location' => 'Hybrid / Delhi',
                'salary' => '₹8L - ₹12L',
                'description' => 'Join our award-winning design agency. You will work on various client projects ranging from mobile apps to web platforms...',
                'type' => 'Contract',
                'status' => 'active',
            ],
            [
                'title' => 'PHP Backend Intern',
                'company' => 'StartupInc',
                'location' => 'Pune, India',
                'salary' => '₹20k/month',
                'description' => 'A great opportunity for freshers to learn modern PHP and Laravel in a fast-paced environment...',
                'type' => 'Internship',
                'status' => 'active',
            ],
            [
                'title' => 'Mobile App Developer (Flutter)',
                'company' => 'AppGenie',
                'location' => 'Remote',
                'salary' => '$50k - $70k',
                'description' => 'We are scaling our mobile team and need a Flutter enthusiast to help us build the next generation of social apps...',
                'type' => 'Full-time',
                'status' => 'active',
            ],
            [
                'title' => 'Marketing Specialist',
                'company' => 'GlobalTrade',
                'location' => 'Hyderabad, India',
                'salary' => '₹6L - ₹10L',
                'description' => 'Help us grow our international presence through strategic digital marketing and social media campaigns...',
                'type' => 'Full-time',
                'status' => 'active',
            ],
        ];

        foreach ($jobs as $job) {
            Job::create($job);
        }

        Job::factory()->count(100)->create();
    }
}
