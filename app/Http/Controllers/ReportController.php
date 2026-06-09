<?php

namespace App\Http\Controllers;

use App\Models\PublicationCategory;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Report::query()
            ->with('publicationCategory')
            ->published();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('year', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where(function ($q) use ($request) {
                $q->where('category', $request->category)
                    ->orWhereHas('publicationCategory', fn ($cat) => $cat->where('slug', $request->category));
            });
        }

        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }

        $reports = $query->latest('published_date')->paginate(12)->withQueryString();

        $years = Report::published()->distinct()->pluck('year')->filter()->sort()->reverse();
        $categories = PublicationCategory::active()->ordered()->get();

        return view('landing.resources.reports', compact('reports', 'years', 'categories'));
    }
}
