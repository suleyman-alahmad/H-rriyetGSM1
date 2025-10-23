<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DevelopersController extends Controller
{
    public function index()
    {
        $developers = [
            [
                'name' => 'Ahmet Yılmaz',
                'title' => 'Full Stack Developer',
                'photo' => '/images/developers/ahmet.jpg',
                'description' => '10 yıllık deneyime sahip full stack developer. Laravel, Vue.js ve React uzmanı.',
                'skills' => ['Laravel', 'Vue.js', 'React', 'MySQL', 'Docker'],
                'email' => 'ahmet@hurriyetgsm.com',
                'phone' => '+90 555 123 4567',
                'github' => 'https://github.com/ahmetyilmaz',
                'linkedin' => 'https://linkedin.com/in/ahmetyilmaz'
            ],
            [
                'name' => 'Mehmet Kaya',
                'title' => 'Backend Developer',
                'photo' => '/images/developers/mehmet.jpg',
                'description' => 'Backend sistemleri ve API geliştirme konusunda uzman. Laravel ve Node.js geliştiricisi.',
                'skills' => ['Laravel', 'Node.js', 'Python', 'PostgreSQL', 'Redis'],
                'email' => 'mehmet@hurriyetgsm.com',
                'phone' => '+90 555 234 5678',
                'github' => 'https://github.com/mehmetkaya',
                'linkedin' => 'https://linkedin.com/in/mehmetkaya'
            ],
            [
                'name' => 'Ayşe Demir',
                'title' => 'Frontend Developer',
                'photo' => '/images/developers/ayse.jpg',
                'description' => 'Modern ve kullanıcı dostu arayüzler tasarlama konusunda uzman. UI/UX tasarımı ve frontend development.',
                'skills' => ['Vue.js', 'React', 'Tailwind CSS', 'JavaScript', 'Figma'],
                'email' => 'ayse@hurriyetgsm.com',
                'phone' => '+90 555 345 6789',
                'github' => 'https://github.com/aysedemir',
                'linkedin' => 'https://linkedin.com/in/aysedemir'
            ],
            [
                'name' => 'Fatma Şahin',
                'title' => 'Database Administrator',
                'photo' => '/images/developers/fatma.jpg',
                'description' => 'Veritabanı yönetimi ve optimizasyonu konusunda uzman. MySQL ve PostgreSQL veritabanları.',
                'skills' => ['MySQL', 'PostgreSQL', 'Database Design', 'Query Optimization', 'Backup & Recovery'],
                'email' => 'fatma@hurriyetgsm.com',
                'phone' => '+90 555 456 7890',
                'github' => 'https://github.com/fatmasahin',
                'linkedin' => 'https://linkedin.com/in/fatmasahin'
            ]
        ];

        return view('developers.index', compact('developers'));
    }

    public function about()
    {
        $projectInfo = [
            'name' => 'Hürriyet GSM Management System',
            'version' => '1.0.0',
            'description' => 'Akıllı telefon satış ve servis yönetim sistemi',
            'technologies' => ['Laravel 10', 'Bootstrap 5', 'MySQL', 'JavaScript', 'jQuery'],
            'features' => [
                'Çok Dilli Destek',
                'Tema Desteği',
                'Barkod Sistemi',
                'Satış Yönetimi',
                'Servis Takibi',
                'Kullanıcı Yönetimi',
                'Raporlama Sistemi'
            ],
            'start_date' => '2024-01-01',
            'last_update' => now()->format('Y-m-d')
        ];

        return view('developers.about', compact('projectInfo'));
    }
}