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

        return back()->with('success', 'Thanks! Gatherfold will follow up within one business day.');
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
            'intake-brief' => [
                'title' => 'Intake Brief',
                'summary' => 'Kin, cabin, and circle band.',
                'body' => 'Gatherfold stores kin windows and the first cabin hold on one board.',
                'image' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=1600&q=80',
            ],
            'kin-match-desk' => [
                'title' => 'Kin Match Desk',
                'summary' => 'Kin sequenced for the stay.',
                'body' => 'Match jobs publish consult times and kin notes.',
                'image' => 'https://images.unsplash.com/photo-1433086966358-54859d0ed716?auto=format&fit=crop&w=1600&q=80',
            ],
            'family-itinerary' => [
                'title' => 'Family Itinerary',
                'summary' => 'Days sequenced by age-band pace.',
                'body' => 'Family jobs store protocol notes and schedule backups.',
                'image' => 'https://images.unsplash.com/photo-1470071459601-9b1fc9afed56?auto=format&fit=crop&w=1600&q=80',
            ],
            'cabin-lodging' => [
                'title' => 'Cabin Lodging',
                'summary' => 'Suite and cabin-wing windows.',
                'body' => 'Lodging jobs attach maps and cabin-suite holds.',
                'image' => 'https://images.unsplash.com/photo-1542273917363-3b1817f69a2d?auto=format&fit=crop&w=1600&q=80',
            ],
            'circle-packet' => [
                'title' => 'Circle Packet',
                'summary' => 'Docs, kits, and handoffs.',
                'body' => 'Packet jobs publish delivery windows and inventory credits.',
                'image' => 'https://images.unsplash.com/photo-1502082553048-f009c37129b9?auto=format&fit=crop&w=1600&q=80',
            ],
            'retreat-week-support' => [
                'title' => 'Retreat-Week Support',
                'summary' => 'Day-of changes with status boards.',
                'body' => 'Support jobs flag urgency and the next specialist callback.',
                'image' => 'https://images.unsplash.com/photo-1507676184812-d8277238a8f4?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
