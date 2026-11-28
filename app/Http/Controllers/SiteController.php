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

        return back()->with('success', 'Thanks! Peaklatch will follow up within one business day — sooner after major hail.');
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
            'roof-inspection' => [
                'title' => 'Roof Inspection',
                'summary' => 'Photo-documented inspection with repair vs replace recommendations.',
                'body' => 'Peaklatch climbs, photographs, and writes a scope you can share with insurers — including ventilation and flashing notes.',
                'image' => 'https://images.unsplash.com/photo-1632778149955-e80f8ceca2e8?auto=format&fit=crop&w=1600&q=80',
            ],
            'asphalt-shingle-roof' => [
                'title' => 'Asphalt Shingle Roof',
                'summary' => 'Tear-off and install with underlayment, ice-dam protection, and ridge venting.',
                'body' => 'We match shingle lines, ice-dam edges, and ridge ventilation so Front Range winters do not find weak seams.',
                'image' => 'https://images.unsplash.com/photo-1600585154526-990dced4db0d?auto=format&fit=crop&w=1600&q=80',
            ],
            'standing-seam-metal' => [
                'title' => 'Standing Seam Metal',
                'summary' => 'Metal roof installs with snow retention options for steep slopes.',
                'body' => 'Metal packages include panel layout, fastener systems, and snow-stop planning where roofs dump onto walks.',
                'image' => 'https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?auto=format&fit=crop&w=1600&q=80',
            ],
            'storm-repair' => [
                'title' => 'Storm Repair',
                'summary' => 'Hail and wind repairs with matched materials and photo claims support.',
                'body' => 'Storm work starts with documentation, then targeted repairs or full slopes when damage crosses the threshold.',
                'image' => 'https://images.unsplash.com/photo-1600607687644-c7171b42498b?auto=format&fit=crop&w=1600&q=80',
            ],
            'ventilation-upgrade' => [
                'title' => 'Ventilation Upgrade',
                'summary' => 'Attic intake and exhaust balancing to reduce ice dams and shingle heat.',
                'body' => 'We measure attic ventilation and correct intake/exhaust so new roofs are not cooked from below.',
                'image' => 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=1600&q=80',
            ],
            'gutter-coordination' => [
                'title' => 'Gutter Coordination',
                'summary' => 'Downspout and gutter alignment timed with roof edge work.',
                'body' => 'Gutter coordination keeps drip edges and fascia clean so water leaves the roof the way the details intended.',
                'image' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
