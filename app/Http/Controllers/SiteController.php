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

        return back()->with('success', 'Thanks! Collegegate will follow up within one business day.');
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
            'college-prep-tour' => [
                'title' => 'College Prep Tour',
                'summary' => 'College Prep Tour desk with pathway and eligibility Q&A.',
                'body' => 'Collegegate college prep tour logs prerequisites, counselor notes, and fee lines on one student record.',
                'image' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80',
            ],
            'rigorous-ap-pathways' => [
                'title' => 'Rigorous AP Pathways',
                'summary' => 'Rigorous AP Pathways desk with pathway and eligibility Q&A.',
                'body' => 'Collegegate rigorous ap pathways logs prerequisites, counselor notes, and fee lines on one student record.',
                'image' => 'https://images.unsplash.com/photo-1517245380407-10de1393bdab?auto=format&fit=crop&w=1600&q=80',
            ],
            'advising-seminar-block' => [
                'title' => 'Advising Seminar Block',
                'summary' => 'Advising Seminar Block desk with pathway and eligibility Q&A.',
                'body' => 'Collegegate advising seminar block logs prerequisites, counselor notes, and fee lines on one student record.',
                'image' => 'https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80',
            ],
            'portfolio-review-desk' => [
                'title' => 'Portfolio Review Desk',
                'summary' => 'Portfolio Review Desk desk with pathway and eligibility Q&A.',
                'body' => 'Collegegate portfolio review desk logs prerequisites, counselor notes, and fee lines on one student record.',
                'image' => 'https://images.unsplash.com/photo-1573164713704-8395c97db3c7?auto=format&fit=crop&w=1600&q=80',
            ],
            'ivy-track-counseling' => [
                'title' => 'Ivy Track Counseling',
                'summary' => 'Ivy Track Counseling desk with pathway and eligibility Q&A.',
                'body' => 'Collegegate ivy track counseling logs prerequisites, counselor notes, and fee lines on one student record.',
                'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1600&q=80',
            ],
            'transcript-ceeb-packet' => [
                'title' => 'Transcript & CEEB Packet',
                'summary' => 'Transcript desk with pathway and eligibility Q&A.',
                'body' => 'Collegegate transcript & ceeb packet logs prerequisites, counselor notes, and fee lines on one student record.',
                'image' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
