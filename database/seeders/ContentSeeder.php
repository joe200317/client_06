<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Book;
use App\Models\GalleryItem;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@mindtraining.in'],
            [
                'name' => 'Mind Training Admin',
                'password' => Hash::make('password'),
            ]
        );

        $services = [
            [
                'title' => '1-to-1 Mind Training',
                'slug' => '1-to-1-mind-training',
                'short_description' => 'Personalized coaching to sharpen focus, reduce mental noise, and elevate leadership presence.',
                'description' => "Our 1-to-1 Mind Training sessions are designed for professionals who want deep, personalized growth.\n\nTogether we work on attention training, emotional regulation, decision clarity, and sustainable performance habits.\n\nIdeal for founders, senior leaders, and high-potential professionals seeking lasting transformation.",
                'image' => 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=1000&q=80',
                'sort_order' => 1,
            ],
            [
                'title' => 'Corporate Programs',
                'slug' => 'corporate-programs',
                'short_description' => 'Team workshops that build focus, collaboration, and resilient workplace culture.',
                'description' => "Corporate Programs bring practical mind training into your organization.\n\nWe design workshops and multi-session journeys for leadership teams, managers, and employees — covering mindfulness, communication, stress mastery, and high-performance habits.\n\nEvery program is tailored to your business goals and culture.",
                'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1000&q=80',
                'sort_order' => 2,
            ],
            [
                'title' => 'Productivity & Time Management',
                'slug' => 'productivity-time-management',
                'short_description' => 'Train your mind to prioritize clearly, execute deeply, and protect energy across the workday.',
                'description' => "Productivity is not about doing more — it is about directing attention wisely.\n\nThis program helps professionals build intentional schedules, reduce distraction loops, and create focused work rhythms that improve results without burnout.",
                'image' => 'https://images.unsplash.com/photo-1484480974693-6ca0a78fb36b?auto=format&fit=crop&w=1000&q=80',
                'sort_order' => 3,
            ],
            [
                'title' => 'Stress & Emotional Wellness',
                'slug' => 'stress-emotional-wellness',
                'short_description' => 'Build emotional balance and resilience for high-pressure roles and modern work life.',
                'description' => "Stress & Emotional Wellness training equips you with tools to stay grounded under pressure.\n\nParticipants learn breath-based regulation, cognitive reframing, and practical rituals that restore calm, improve relationships, and protect long-term wellbeing.",
                'image' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=1000&q=80',
                'sort_order' => 4,
            ],
        ];

        foreach ($services as $service) {
            Service::query()->updateOrCreate(['slug' => $service['slug']], $service + ['is_active' => true]);
        }

        $blogs = [
            [
                'title' => 'A Calm Mind Leads to Better Decisions',
                'slug' => 'a-calm-mind-leads-to-better-decisions',
                'excerpt' => 'Why mental stillness is a competitive advantage for modern leaders making high-stakes choices.',
                'content' => "In fast-moving workplaces, leaders are rewarded for speed. Yet the best decisions rarely come from urgency alone.\n\nA calm mind expands perspective. It helps you notice bias, hear what others are really saying, and choose actions that serve both people and performance.\n\nMind training is not about slowing ambition — it is about sharpening judgment.",
                'image' => 'https://images.unsplash.com/photo-1499209974431-9dddcece7f88?auto=format&fit=crop&w=1000&q=80',
                'category' => 'Leadership',
                'published_at' => now()->subDays(12),
            ],
            [
                'title' => 'Focus Is a Trainable Skill',
                'slug' => 'focus-is-a-trainable-skill',
                'excerpt' => 'Attention is not fixed. With deliberate practice, professionals can rebuild deep focus in a distracted world.',
                'content' => "Most professionals underestimate how trainable focus really is.\n\nThrough short daily practices — single-tasking drills, breath awareness, and intentional breaks — you can reclaim attention and improve the quality of your work.\n\nThe goal is not perfection. The goal is consistent presence.",
                'image' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1000&q=80',
                'category' => 'Productivity',
                'published_at' => now()->subDays(8),
            ],
            [
                'title' => 'Building Emotional Strength at Work',
                'slug' => 'building-emotional-strength-at-work',
                'excerpt' => 'Emotional wellness is not soft. It is the foundation of resilient teams and sustainable excellence.',
                'content' => "Teams that can name stress, recover quickly, and communicate with empathy outperform those that ignore emotional realities.\n\nEmotional strength means staying steady when pressure rises — and creating space for others to do the same.\n\nMind training makes this possible through awareness, regulation, and practice.",
                'image' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1000&q=80',
                'category' => 'Wellness',
                'published_at' => now()->subDays(3),
            ],
        ];

        foreach ($blogs as $blog) {
            Blog::query()->updateOrCreate(
                ['slug' => $blog['slug']],
                $blog + ['author' => 'Mind Training', 'is_published' => true]
            );
        }

        $testimonials = [
            [
                'name' => 'Ananya Sharma',
                'role' => 'Corporate Professional',
                'company' => 'Pune',
                'quote' => 'The 1-to-1 sessions helped me manage pressure with clarity. I am more focused in meetings and far more present with my team.',
                'rating' => 5,
                'sort_order' => 1,
            ],
            [
                'name' => 'Rohit Mehta',
                'role' => 'Entrepreneur',
                'company' => 'Mumbai',
                'quote' => 'Mind Training gave our leadership group practical tools we still use every week. The impact on decision quality has been remarkable.',
                'rating' => 5,
                'sort_order' => 2,
            ],
            [
                'name' => 'Priya Nair',
                'role' => 'Team Lead',
                'company' => 'Bengaluru',
                'quote' => 'Our team communication improved within weeks. People are calmer, more intentional, and more supportive of one another.',
                'rating' => 5,
                'sort_order' => 3,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::query()->updateOrCreate(
                ['name' => $testimonial['name'], 'role' => $testimonial['role']],
                $testimonial + ['is_active' => true]
            );
        }

        $gallery = [
            [
                'title' => 'Leadership Workshop',
                'image' => 'https://images.unsplash.com/photo-1558403194-611308249627?auto=format&fit=crop&w=1000&q=80',
                'caption' => 'Corporate leadership cohort in session',
                'category' => 'Workshops',
                'sort_order' => 1,
            ],
            [
                'title' => 'Guided Mindfulness',
                'image' => 'https://images.unsplash.com/photo-1593811167562-9cef47bfc4d7?auto=format&fit=crop&w=1000&q=80',
                'caption' => 'Breath and awareness practice',
                'category' => 'Sessions',
                'sort_order' => 2,
            ],
            [
                'title' => 'Team Collaboration',
                'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1000&q=80',
                'caption' => 'Building aligned high-trust teams',
                'category' => 'Corporate',
                'sort_order' => 3,
            ],
            [
                'title' => 'Executive Coaching',
                'image' => 'https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&w=1000&q=80',
                'caption' => 'One-to-one clarity coaching',
                'category' => 'Coaching',
                'sort_order' => 4,
            ],
            [
                'title' => 'Outdoor Reflection',
                'image' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=1000&q=80',
                'caption' => 'Nature-supported mindfulness practice',
                'category' => 'Wellness',
                'sort_order' => 5,
            ],
            [
                'title' => 'Strategy & Stillness',
                'image' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=1000&q=80',
                'caption' => 'Integrating calm into high performance',
                'category' => 'Programs',
                'sort_order' => 6,
            ],
        ];

        foreach ($gallery as $item) {
            GalleryItem::query()->updateOrCreate(
                ['title' => $item['title']],
                $item + ['is_active' => true]
            );
        }

        $books = [
            [
                'title' => 'The Focused Leader',
                'slug' => 'the-focused-leader',
                'author' => 'Mind Training Collective',
                'description' => "A practical guide to training attention, making clearer decisions, and leading with calm authority in demanding environments.\n\nIncludes daily practices, reflection prompts, and frameworks used in our corporate programs.",
                'cover_image' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&w=800&q=80',
                'price' => 499,
                'sort_order' => 1,
            ],
            [
                'title' => 'Calm Under Pressure',
                'slug' => 'calm-under-pressure',
                'author' => 'Mind Training Collective',
                'description' => "Learn how to regulate stress responses, rebuild emotional resilience, and stay grounded when stakes are high.\n\nWritten for professionals who want strength without burnout.",
                'cover_image' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=800&q=80',
                'price' => 449,
                'sort_order' => 2,
            ],
            [
                'title' => 'Habits of a Clear Mind',
                'slug' => 'habits-of-a-clear-mind',
                'author' => 'Mind Training Collective',
                'description' => "Small daily habits that compound into sharper thinking, better energy, and more meaningful work.\n\nA companion resource for anyone beginning a mind training journey.",
                'cover_image' => 'https://images.unsplash.com/photo-1589998059171-988d887df646?auto=format&fit=crop&w=800&q=80',
                'price' => 399,
                'sort_order' => 3,
            ],
        ];

        foreach ($books as $book) {
            Book::query()->updateOrCreate(['slug' => $book['slug']], $book + ['is_active' => true]);
        }
    }
}
