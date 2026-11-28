<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Focusgrove will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'adhd-intake-mapping' => [
                'title' => 'ADHD Intake Mapping',
                'summary' => 'Friction audit and first-system blueprint.',
                'body' => 'Focusgrove maps where tasks die — mornings, email, or evenings — before prescribing tools.',
                'image' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1600&q=80',
            ],
            'weekly-planning-coaching' => [
                'title' => 'Weekly Planning Coaching',
                'summary' => 'Sunday/Monday planning rituals that survive the week.',
                'body' => 'Plans include time buffers and reset cues so one bad day does not erase the system.',
                'image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1600&q=80',
            ],
            'body-doubling-lab' => [
                'title' => 'Body-Doubling Lab',
                'summary' => 'Facilitated parallel work blocks for initiation.',
                'body' => 'Labs reduce start friction for writing, admin, and study without judgment.',
                'image' => 'https://images.unsplash.com/photo-1484480974693-6ca0a06fb63f?auto=format&fit=crop&w=1600&q=80',
            ],
            'teen-academic-systems' => [
                'title' => 'Teen Academic Systems',
                'summary' => 'Homework pipelines, backpack resets, and parent handoff scripts.',
                'body' => 'Teen plans respect autonomy while giving adults clear roles.',
                'image' => 'https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?auto=format&fit=crop&w=1600&q=80',
            ],
            'workplace-focus-plan' => [
                'title' => 'Workplace Focus Plan',
                'summary' => 'Meeting hygiene, deep-work blocks, and manager-friendly updates.',
                'body' => 'Workplace coaching is practical for offices that will not wait for a perfect brain day.',
                'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1600&q=80',
            ],
            'accountability-checkin' => [
                'title' => 'Accountability Check-In',
                'summary' => 'Short midweek resets when systems slip.',
                'body' => 'Check-ins repair plans fast instead of waiting for the next full session.',
                'image' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
