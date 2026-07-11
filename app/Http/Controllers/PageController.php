<?php

namespace App\Http\Controllers;

use App\Enums\ContentType;
use App\Models\Branch;
use App\Models\Content;
use App\Models\Review;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Setting;

class PageController extends Controller
{
    public function home()
    {
        return view('home', [
            'categories' => ServiceCategory::where('is_active', true)->orderBy('sort_order')->get(),
            'featuredServices' => Service::where('is_active', true)->where('is_featured', true)->orderBy('sort_order')->get(),
            'branches' => Branch::where('is_active', true)->orderBy('created_at')->get(),
            'testimonials' => Review::where('is_approved', true)->where('is_featured', true)->orderBy('id')->get(),
            'testimonialStats' => json_decode(Setting::where('key', 'testimonial_stats')->value('value'), true) ?? [],
            'faqs' => Content::where('type', ContentType::Faq)->where('is_published', true)->orderBy('published_at')->get(),
        ]);
    }

    public function about()
    {
        return view('pages.about');
    }

    public function services()
    {
        return view('pages.services', [
            'categories' => ServiceCategory::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function booking()
    {
        return view('pages.booking', [
            'branches' => Branch::where('is_active', true)->orderBy('created_at')->get(),
            'services' => Service::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function contact()
    {
        return view('pages.contact', [
            'branches' => Branch::where('is_active', true)->orderBy('created_at')->get(),
        ]);
    }

    public function blog()
    {
        $articles = Content::with('category')
            ->where('type', ContentType::Article)
            ->where('is_published', true)
            ->orderByDesc('published_at')
            ->get();

        return view('pages.blog', [
            'articles' => $articles,
            'categories' => array_merge(['الكل'], $articles->pluck('category.name_ar')->unique()->values()->all()),
        ]);
    }

    public function videos()
    {
        $videos = Content::with('category')
            ->where('type', ContentType::Video)
            ->where('is_published', true)
            ->orderByDesc('published_at')
            ->get();

        return view('pages.videos', [
            'videos' => $videos,
            'categories' => array_merge(['الكل'], $videos->pluck('category.name_ar')->unique()->values()->all()),
        ]);
    }

    public function portal()
    {
        return view('pages.portal');
    }
}
