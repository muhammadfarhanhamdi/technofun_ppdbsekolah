<?php

namespace App\Http\View\Composers;

use App\Models\Testimonial;
use App\Models\News;
use Illuminate\View\View;

class FrontendComposer
{
    /**
     * Bind data to the view.
     */
    public function compose(View $view): void
    {
        $testimonials = Testimonial::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get();

        $latestNews = News::where('is_active', true)
            ->orderBy('published_date', 'desc')
            ->limit(6)
            ->get();

        $view->with('testimonials', $testimonials)
             ->with('latestNews', $latestNews);
    }
}
