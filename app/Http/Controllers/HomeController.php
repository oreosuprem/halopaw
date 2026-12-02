<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ClinicService;
use App\Models\ClinicSetting;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $services = ClinicService::where('is_active', true)->orderBy('id')->get();
        $doctors = User::where('role', 'doctor')->where('is_active', true)->with('doctorProfile')->get();
        $products = Product::where('is_active', true)->where('is_featured', true)->with('category')->take(4)->get();
        $promotions = Promotion::where('is_active', true)->get();
        $articles = Article::published()->with('author')->latest('published_at')->take(3)->get();

        return view('home', compact('services', 'doctors', 'products', 'promotions', 'articles'));
    }

    public function articles(Request $request)
    {
        $query = Article::published()->with(['author', 'relatedProduct'])->latest('published_at');

        if ($request->filled('hewan')) {
            $species = trim((string) $request->query('hewan'));
            $query->where('target_species', 'like', "%{$species}%");
        }

        if ($request->filled('q')) {
            $term = trim((string) $request->query('q'));
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('summary', 'like', "%{$term}%");
            });
        }

        $articles = $query->paginate(9)->withQueryString();
        return view('articles.index', compact('articles'));
    }

    public function articleShow(Article $article)
    {
        abort_unless($article->is_published, 404);
        $article->load(['author', 'relatedProduct']);
        $relatedArticles = Article::published()
            ->where('id', '!=', $article->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('articles.show', compact('article', 'relatedArticles'));
    }

    public function services()
    {
        $services = ClinicService::where('is_active', true)->orderBy('category')->get()->groupBy('category');
        return view('services', compact('services'));
    }

    public function doctors()
    {
        $doctors = User::where('role', 'doctor')->where('is_active', true)->with('doctorProfile')->get();
        $reviewsByDoctor = \App\Models\Review::where('reviewable_type', 'doctor')
            ->whereIn('reviewable_id', $doctors->pluck('id'))
            ->with('user')
            ->latest()
            ->get()
            ->groupBy('reviewable_id');

        return view('doctors', compact('doctors', 'reviewsByDoctor'));
    }

    public function about()
    {
        $settings = [
            'name' => ClinicSetting::getValue('clinic_name', 'HALOPAW Veterinary Care & Pet Shop'),
            'phone' => ClinicSetting::getValue('clinic_phone', '085693957894'),
            'email' => ClinicSetting::getValue('clinic_email', 'help@halopaw.com'),
            'address' => ClinicSetting::getValue('clinic_address', 'Jl. Margonda No. 262, Kemiri Muka, Kec. Beji, Kota Depok, Jawa Barat 16432'),
            'hours' => ClinicSetting::getValue('clinic_hours', 'Setiap Hari: 08:00 - 20:00 WIB'),
        ];

        return view('about', compact('settings'));
    }
}
