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
                'name' => 'Anand Admin',
                'password' => Hash::make('password'),
            ]
        );

        Service::query()->delete();
        Blog::query()->delete();
        Testimonial::query()->delete();
        GalleryItem::query()->delete();
        Book::query()->delete();

        $services = [
            [
                'title' => 'Mindset and Self-Belief',
                'slug' => 'mindset-and-self-belief',
                'short_description' => 'Understand how your thoughts influence your decisions. Learn to question limiting beliefs, recognise your strengths and build confidence through preparation and action.',
                'description' => "Your thoughts quietly shape the choices you make each day.\n\nIn this program, you learn to notice limiting beliefs, recognise your strengths, and build confidence through preparation and action — not empty motivation.\n\nA warm, practical space for clearer decisions and a stronger sense of self.",
                'image' => '/images/static/insight.jpg',
                'sort_order' => 1,
            ],
            [
                'title' => 'Communication and Presentation Skills',
                'slug' => 'communication-and-presentation-skills',
                'short_description' => 'Develop the ability to explain ideas clearly, listen with attention and speak confidently in meetings, presentations and everyday conversations.',
                'description' => "Clear communication opens doors at work and in life.\n\nYou will practise explaining ideas simply, listening with attention, and speaking with confidence in meetings, presentations, and everyday conversations.\n\nCome as you are — leave with a clearer voice.",
                'image' => '/images/static/collaboration.jpg',
                'sort_order' => 2,
            ],
            [
                'title' => 'Student and Youth Development',
                'slug' => 'student-and-youth-development',
                'short_description' => 'Help young people understand their interests, improve learning habits and develop skills that support responsible choices and future opportunities.',
                'description' => "Young people need guidance that feels practical and kind.\n\nThis program helps students understand their interests, improve learning habits, and develop skills that support responsible choices and future opportunities.\n\nBuilt for schools, colleges, and youth groups.",
                'image' => '/images/static/writing.jpg',
                'sort_order' => 3,
            ],
            [
                'title' => 'Sales and Marketing Skills',
                'slug' => 'sales-and-marketing-skills',
                'short_description' => 'Learn to identify customer needs, present suitable solutions and follow up professionally. Build trust through clear information and reliable service.',
                'description' => "Good sales begin with understanding people.\n\nLearn to identify customer needs, present suitable solutions, and follow up professionally. Build trust through clear information and reliable service — skills drawn from real market experience.",
                'image' => '/images/static/productivity.jpg',
                'sort_order' => 4,
            ],
            [
                'title' => 'Team Building and Leadership',
                'slug' => 'team-building-and-leadership',
                'short_description' => 'Improve cooperation through clear goals, defined responsibilities and useful feedback. Help team members develop the confidence and judgement to take ownership of their work.',
                'description' => "Strong teams grow when goals, roles, and feedback are clear.\n\nThis program helps leaders and team members cooperate better, take ownership of their work, and develop the confidence and judgement needed for everyday leadership.",
                'image' => '/images/static/teamwork.jpg',
                'sort_order' => 5,
            ],
            [
                'title' => 'Healthy Habits and Life Balance',
                'slug' => 'healthy-habits-and-life-balance',
                'short_description' => 'Review how work, rest and personal responsibilities fit into your day. Build manageable routines that make space for your health, relationships and personal needs.',
                'description' => "Progress feels better when life stays balanced.\n\nReview how work, rest, and personal responsibilities fit into your day. Build manageable routines that make space for your health, relationships, and personal needs — without guilt or extremes.",
                'image' => '/images/static/meditation.jpg',
                'sort_order' => 6,
            ],
        ];

        foreach ($services as $service) {
            Service::query()->create($service + ['is_active' => true]);
        }

        $blogs = [
            [
                'title' => 'Build Confidence With Small Daily Actions',
                'slug' => 'build-confidence-with-small-daily-actions',
                'excerpt' => 'Confidence grows when you prepare well and take the next clear step — not when you wait to feel ready.',
                'content' => "Many people wait to feel confident before they begin. In truth, confidence usually follows action.\n\nStart with one small preparation step each day — practise a short introduction, write a clearer message, or review what went well yesterday. Over time, these habits strengthen self-belief in a natural way.\n\nYou do not need a perfect plan. You need a next step you can take today.",
                'image' => '/images/static/insight.jpg',
                'category' => 'Confidence',
                'published_at' => now()->subDays(10),
            ],
            [
                'title' => 'Speak So People Can Understand You',
                'slug' => 'speak-so-people-can-understand-you',
                'excerpt' => 'Clear communication is a skill you can practise — in meetings, classrooms, and everyday conversations.',
                'content' => "When your ideas matter, clarity matters more than big words.\n\nPause, organise your point, and speak simply. Listen with attention before you reply. These habits help in presentations, team discussions, and family conversations alike.\n\nCommunication improves with practise — and a little patience with yourself.",
                'image' => '/images/static/collaboration.jpg',
                'category' => 'Communication',
                'published_at' => now()->subDays(6),
            ],
            [
                'title' => 'Balance Work, Health, and Family',
                'slug' => 'balance-work-health-and-family',
                'excerpt' => 'Meaningful growth includes your health and relationships — not only your professional goals.',
                'content' => "A busy calendar can quietly push health and family to the side. Lasting progress needs space for all three.\n\nLook at your week honestly. Protect rest. Keep simple routines for movement and meals. Give relationships their rightful place.\n\nWhen your days feel more balanced, your work often becomes clearer too.",
                'image' => '/images/static/calm.jpg',
                'category' => 'Life Balance',
                'published_at' => now()->subDays(2),
            ],
        ];

        foreach ($blogs as $blog) {
            Blog::query()->create($blog + [
                'author' => 'Anand Vinod Dhumal',
                'is_published' => true,
            ]);
        }

        $testimonials = [
            [
                'name' => 'Training Participant',
                'role' => 'Working Professional',
                'company' => 'Pune',
                'quote' => 'Anand Sir’s sessions helped me speak with more clarity at work. I feel more prepared and less hesitant in meetings.',
                'rating' => 5,
                'sort_order' => 1,
            ],
            [
                'name' => 'Youth Participant',
                'role' => 'Student',
                'company' => 'Maharashtra',
                'quote' => 'The training was practical and easy to relate to. I understood my strengths better and started building better learning habits.',
                'rating' => 5,
                'sort_order' => 2,
            ],
            [
                'name' => 'Business Owner',
                'role' => 'Entrepreneur',
                'company' => 'Peth',
                'quote' => 'Our team communication improved after the sessions. Goals became clearer and people took more ownership of their work.',
                'rating' => 5,
                'sort_order' => 3,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::query()->create($testimonial + ['is_active' => true]);
        }

        $gallery = [
            [
                'title' => 'Training Programme',
                'image' => '/images/static/workshop.jpg',
                'caption' => 'Practical learning in session',
                'category' => 'Training',
                'sort_order' => 1,
            ],
            [
                'title' => 'Community Learning',
                'image' => '/images/static/team.jpg',
                'caption' => 'Learning closer to home',
                'category' => 'Community',
                'sort_order' => 2,
            ],
            [
                'title' => 'Team Discussion',
                'image' => '/images/static/meeting.jpg',
                'caption' => 'Building clarity together',
                'category' => 'Programs',
                'sort_order' => 3,
            ],
            [
                'title' => 'Mentoring Moment',
                'image' => '/images/static/facilitator.jpg',
                'caption' => 'Guided personal growth',
                'category' => 'Mentoring',
                'sort_order' => 4,
            ],
            [
                'title' => 'Youth Development',
                'image' => '/images/static/writing.jpg',
                'caption' => 'Skills for students and young people',
                'category' => 'Youth',
                'sort_order' => 5,
            ],
            [
                'title' => 'Professional Journey',
                'image' => '/images/static/conference.jpg',
                'caption' => 'From training rooms to everyday life',
                'category' => 'Journey',
                'sort_order' => 6,
            ],
        ];

        foreach ($gallery as $item) {
            GalleryItem::query()->create($item + ['is_active' => true]);
        }

        Book::query()->create([
            'title' => 'Let Your Mindset Upgrade Your Future',
            'slug' => 'let-your-mindset-upgrade-your-future',
            'author' => 'Anand Vinod Dhumal',
            'description' => "Success becomes more meaningful when you understand what you want it to bring into your life.\n\nIn Let Your Mindset Upgrade Your Future, Mr. Anand Vinod Dhumal connects personal growth with practical action. Across twenty chapters, the book explores self-belief, healthy habits, family relationships, useful skills, leadership and business growth.\n\nStories, exercises and clear points help you relate each lesson to your own circumstances.\n\nDiscover Yourself and Build Your Foundation — understand your experiences, care for your health, strengthen family connections and develop trust in your ability to learn.\n\nTurn Your Mindset into Progress — define meaningful goals and support them with dedication, practical skills and effective communication.\n\nBuild Success That Gives You Freedom — develop a strong team, prepare new leaders and organise your work. Explore what financial freedom and time freedom mean in your own life.",
            'cover_image' => '/images/static/book-cover-1.jpg',
            'price' => null,
            'purchase_url' => null,
            'sort_order' => 1,
            'is_active' => true,
        ]);
    }
}
