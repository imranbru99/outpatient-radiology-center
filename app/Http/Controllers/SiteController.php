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

        return back()->with('success', 'Thanks! Beamhaven will follow up within one business day.');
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
            'digital-xray' => [
                'title' => 'Digital X-Ray',
                'summary' => 'Walk-in and scheduled digital radiography with referring notes.',
                'body' => 'Beamhaven keeps morning X-ray lanes moving with clear prep and quick portal routing.',
                'image' => 'https://images.unsplash.com/photo-1551601651-2a8555f1a136?auto=format&fit=crop&w=1600&q=80',
            ],
            'ultrasound' => [
                'title' => 'Ultrasound',
                'summary' => 'Abdomen, pelvic, vascular, and soft-tissue ultrasound slots.',
                'body' => 'US capacity is capped so waitlists stay honest for Charlotte clinics.',
                'image' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1600&q=80',
            ],
            'fluoroscopy' => [
                'title' => 'Fluoroscopy',
                'summary' => 'Outpatient fluoro studies scheduled with contrast prep scripts.',
                'body' => 'Fluoro blocks share calendar space so rooms do not collide with DEXA.',
                'image' => 'https://images.unsplash.com/photo-1631815588090-d4bfec5b1ccb?auto=format&fit=crop&w=1600&q=80',
            ],
            'dexa-bone-density' => [
                'title' => 'DEXA Bone Density',
                'summary' => 'Bone density exams with baseline comparison notes.',
                'body' => 'DEXA appointments store prior baselines on the job for follow-up visits.',
                'image' => 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=1600&q=80',
            ],
            'walk-in-xray' => [
                'title' => 'Walk-In X-Ray',
                'summary' => 'Same-day X-ray lanes for urgent clinic referrals.',
                'body' => 'Walk-ins are timed against scheduled blocks so neither lane collapses.',
                'image' => 'https://images.unsplash.com/photo-1505751172876-fa1923c5c528?auto=format&fit=crop&w=1600&q=80',
            ],
            'portal-copies' => [
                'title' => 'Portal & Copies',
                'summary' => 'Secure results portal and media copies for patients and clinics.',
                'body' => 'Copy requests are logged against the exam job for auditability.',
                'image' => 'https://images.unsplash.com/photo-1666214280557-f1b502b0c4f1?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
