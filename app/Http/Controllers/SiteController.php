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

        return back()->with('success', 'Thanks! Jointmere will follow up within one business day.');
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
            'joint-replacement' => [
                'title' => 'Joint Replacement',
                'summary' => 'Hip and knee arthroplasty with implant lot tracking.',
                'body' => 'Cases store laterality, implant system, and prehab notes before OR day.',
                'image' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1600&q=80',
            ],
            'spine-surgery' => [
                'title' => 'Spine Surgery',
                'summary' => 'Decompression and fusion pathways with neuro checks.',
                'body' => 'Spine jobs flag instrumentation kits and overnight bed needs.',
                'image' => 'https://images.unsplash.com/photo-1559757175-5700dde675bc?auto=format&fit=crop&w=1600&q=80',
            ],
            'sports-medicine-surgery' => [
                'title' => 'Sports Medicine Surgery',
                'summary' => 'ACL, meniscus, and shoulder repairs for athletes.',
                'body' => 'Sports cases include return-to-play milestones shared with PT.',
                'image' => 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1600&q=80',
            ],
            'fracture-care' => [
                'title' => 'Fracture Care',
                'summary' => 'Urgent fracture fixation and casting pathways.',
                'body' => 'Fracture encounters log injury photos and DME needs for discharge.',
                'image' => 'https://images.unsplash.com/photo-1516549655169-df83a0774514?auto=format&fit=crop&w=1600&q=80',
            ],
            'outpatient-rehab' => [
                'title' => 'Outpatient Rehab',
                'summary' => 'PT plans tied to surgical protocols.',
                'body' => 'Rehab visits update milestone status on the same case board.',
                'image' => 'https://images.unsplash.com/photo-1579684453423-f84349ef60b0?auto=format&fit=crop&w=1600&q=80',
            ],
            'ortho-imaging' => [
                'title' => 'Ortho Imaging',
                'summary' => 'X-ray and MRI slots for joint and spine workups.',
                'body' => 'Imaging orders attach to consults so surgeons review before booking OR.',
                'image' => 'https://images.unsplash.com/photo-1581595220892-b0739db3ea0d?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
