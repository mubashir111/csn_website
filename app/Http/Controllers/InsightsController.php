<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Insight;

class InsightsController extends Controller
{
    public function index(Request $request)
    {
        // "Weeks Insights" - Latest 4
        $weeksInsights = Insight::latest()->take(4)->get();

        // "Past Insights" - Pagination (SKIP the first 4)
        $excludeIds = $weeksInsights->pluck('id')->toArray();
        
        $paginator = Insight::whereNotIn('id', $excludeIds)
                            ->latest()
                            ->paginate(6);

        return view('insights.index', compact('weeksInsights', 'paginator'));
    }

    public function show($slug)
    {
        $post = Insight::where('slug', $slug)->firstOrFail();
        return view('insights.show', compact('post'));
    }
}
