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

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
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
            'record' => [
                'title' => 'Client Portal Farm',
                'category' => 'Agriculture',
                'blurb' => 'Field, Crop or herd, Irrigated, Handler, Tax, Sequence',
                'body' => 'Pioneerpost records Client Portal Farm for Client Portal Farm in Dublin.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Client Portal Farm',
                'category' => 'Agriculture',
                'blurb' => 'Account, Contact, Credit ok, Approved, Source, Sequence',
                'body' => 'Pioneerpost records Accounts · Client Portal Farm for Client Portal Farm in Dublin.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Pioneerpost',
                'category' => 'Agriculture',
                'blurb' => 'Money record, Issued, Due, Tax, Money state, Late fee',
                'body' => 'Pioneerpost records Money · Pioneerpost for Client Portal Farm in Dublin.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Dublin',
                'category' => 'Agriculture',
                'blurb' => 'Person, Shift, Hourly rate, Review, Crew note, Emergency contact',
                'body' => 'Pioneerpost records Crew · Dublin for Client Portal Farm in Dublin.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Client Portal Farm',
                'category' => 'Agriculture',
                'blurb' => 'Supplier, Supplier SKU, Last cost, Supplier contact, Contract until, Tax number',
                'body' => 'Pioneerpost records Suppliers · Client Portal Farm for Client Portal Farm in Dublin.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Pioneerpost',
                'category' => 'Agriculture',
                'blurb' => 'Entry, Time, Follow up, Severity, Next step, Extra note',
                'body' => 'Pioneerpost records Diary · Pioneerpost for Client Portal Farm in Dublin.',
                'image' => '',
            ],
        ];
    }
}
