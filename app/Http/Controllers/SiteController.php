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

        return back()->with('success', 'Thanks! Cohortway will follow up within one business day.');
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
            'national-park-loop' => [
                'title' => 'National Park Loop',
                'summary' => 'Multi-day park circuits with lodging blocks and pacing notes.',
                'body' => 'Cohortway logs hotel confirmations and trailhead buffers so groups are not guessing overnight.',
                'image' => 'https://images.unsplash.com/photo-1527631746610-bca00a0539c4?auto=format&fit=crop&w=1600&q=80',
            ],
            'city-highlights-package' => [
                'title' => 'City Highlights Package',
                'summary' => 'Urban sightseeing with coach routing and meal windows.',
                'body' => 'City packages keep attraction tickets and meeting points on the tour record.',
                'image' => 'https://images.unsplash.com/photo-1517760444937-f6397edcbbcd?auto=format&fit=crop&w=1600&q=80',
            ],
            'student-alumni-group' => [
                'title' => 'Student / Alumni Group',
                'summary' => 'Campus and alumni trips with chaperone ratios and rooming rules.',
                'body' => 'Student jobs attach waiver status and emergency contacts beside the invoice.',
                'image' => 'https://images.unsplash.com/photo-1504151944562-bf48072f619f?auto=format&fit=crop&w=1600&q=80',
            ],
            'faith-friendly-escorted' => [
                'title' => 'Faith-Friendly Escorted',
                'summary' => 'Pace-aware itineraries with worship-window options.',
                'body' => 'Faith-friendly tours document quiet times and dietary needs on one board.',
                'image' => 'https://images.unsplash.com/photo-1530789253388-582c481c54b0?auto=format&fit=crop&w=1600&q=80',
            ],
            'corporate-incentive-group' => [
                'title' => 'Corporate Incentive Group',
                'summary' => 'Reward travel with branded moments and cost-center tracking.',
                'body' => 'Incentive groups keep attendee lists and spend caps visible to managers.',
                'image' => 'https://images.unsplash.com/photo-1475688621402-4257f608d4db?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-charter-overlay' => [
                'title' => 'Private Charter Overlay',
                'summary' => 'Private coach overlays on published routes with custom stops.',
                'body' => 'Charter overlays track headcount and special requests next to deposits.',
                'image' => 'https://images.unsplash.com/photo-1488085061387-422e29b40080?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
