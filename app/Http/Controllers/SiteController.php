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

        return back()->with('success', 'Thanks! Honorcrest will follow up within one business day.');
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
            'academy-admissions' => [
                'title' => 'Academy Admissions',
                'summary' => 'Academy Admissions intake with ERP tracking.',
                'body' => 'Honorcrest academy admissions desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1527611623454-985c9431d778?auto=format&fit=crop&w=1600&q=80',
            ],
            'leadership-degree-tracks' => [
                'title' => 'Leadership Degree Tracks',
                'summary' => 'Leadership Degree Tracks intake with ERP tracking.',
                'body' => 'Honorcrest leadership degree tracks desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1517836352293-5b6e7c8b7d9f?auto=format&fit=crop&w=1600&q=80',
            ],
            'field-training-labs' => [
                'title' => 'Field Training Labs',
                'summary' => 'Field Training Labs intake with ERP tracking.',
                'body' => 'Honorcrest field training labs desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80',
            ],
            'commissioning-board-desk' => [
                'title' => 'Commissioning Board Desk',
                'summary' => 'Commissioning Board Desk intake with ERP tracking.',
                'body' => 'Honorcrest commissioning board desk desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1563986768605-322135985e30?auto=format&fit=crop&w=1600&q=80',
            ],
            'campus-housing-registrar' => [
                'title' => 'Campus Housing & Registrar',
                'summary' => 'Campus Housing & Registrar intake with ERP tracking.',
                'body' => 'Honorcrest campus housing & registrar desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1573497016921-83acd2bc2f3b?auto=format&fit=crop&w=1600&q=80',
            ],
            'continuing-officer-education' => [
                'title' => 'Continuing Officer Education',
                'summary' => 'Continuing Officer Education intake with ERP tracking.',
                'body' => 'Honorcrest continuing officer education desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1451187583697-71c0209495ee?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
