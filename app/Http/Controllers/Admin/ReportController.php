<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PublicationCategory;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::with('publicationCategory')->latest()->paginate(10);

        return view('admin.reports.index', compact('reports'));
    }

    public function create()
    {
        $categories = PublicationCategory::active()->ordered()->get();

        return view('admin.reports.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'required|file|mimes:pdf|max:10240',
            'thumbnail' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'year' => 'nullable|string|max:4',
            'publication_category_id' => ['required', 'exists:publication_categories,id'],
            'highlights' => 'nullable|string',
            'published_date' => 'nullable|date',
            'is_featured' => 'boolean',
            'status' => ['required', Rule::in(Report::statuses())],
            'access_type' => ['required', Rule::in(Report::accessTypes())],
        ]);

        $category = PublicationCategory::findOrFail($validated['publication_category_id']);
        $validated['category'] = $category->slug;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time().'_'.$file->getClientOriginalName();
            $filePath = $file->storeAs(config('publications.document_directory'), $fileName, config('publications.document_disk'));

            $validated['file_path'] = $filePath;
            $validated['file_size'] = $this->formatFileSize($file->getSize());
        }

        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request->file('thumbnail');
            $thumbnailName = 'thumb_'.time().'.'.$thumbnail->getClientOriginalExtension();
            $thumbnailPath = $thumbnail->storeAs(config('publications.thumbnail_directory'), $thumbnailName, 'public');
            $validated['thumbnail_path'] = $thumbnailPath;
        }

        if (! empty($validated['highlights'])) {
            $validated['highlights'] = array_map('trim', explode(',', $validated['highlights']));
        }

        $validated['is_featured'] = $request->boolean('is_featured');

        Report::create($validated);

        return redirect()->route('admin.reports.index')
            ->with('success', 'Publication uploaded successfully.');
    }

    public function show(Report $report)
    {
        $report->load('publicationCategory');

        return view('admin.reports.show', compact('report'));
    }

    public function edit(Report $report)
    {
        $categories = PublicationCategory::active()->ordered()->get();

        return view('admin.reports.edit', compact('report', 'categories'));
    }

    public function update(Request $request, Report $report)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf|max:10240',
            'thumbnail' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'year' => 'nullable|string|max:4',
            'publication_category_id' => ['required', 'exists:publication_categories,id'],
            'highlights' => 'nullable|string',
            'published_date' => 'nullable|date',
            'is_featured' => 'boolean',
            'status' => ['required', Rule::in(Report::statuses())],
            'access_type' => ['required', Rule::in(Report::accessTypes())],
        ]);

        $category = PublicationCategory::findOrFail($validated['publication_category_id']);
        $validated['category'] = $category->slug;

        $documentDisk = config('publications.document_disk');

        if ($request->hasFile('file')) {
            if ($report->file_path) {
                Storage::disk($documentDisk)->delete($report->file_path);
            }

            $file = $request->file('file');
            $fileName = time().'_'.$file->getClientOriginalName();
            $filePath = $file->storeAs(config('publications.document_directory'), $fileName, $documentDisk);

            $validated['file_path'] = $filePath;
            $validated['file_size'] = $this->formatFileSize($file->getSize());
        }

        if ($request->hasFile('thumbnail')) {
            if ($report->thumbnail_path) {
                Storage::disk('public')->delete($report->thumbnail_path);
            }

            $thumbnail = $request->file('thumbnail');
            $thumbnailName = 'thumb_'.time().'.'.$thumbnail->getClientOriginalExtension();
            $thumbnailPath = $thumbnail->storeAs(config('publications.thumbnail_directory'), $thumbnailName, 'public');
            $validated['thumbnail_path'] = $thumbnailPath;
        }

        if (! empty($validated['highlights'])) {
            $validated['highlights'] = array_map('trim', explode(',', $validated['highlights']));
        }

        $validated['is_featured'] = $request->boolean('is_featured');

        $report->update($validated);

        return redirect()->route('admin.reports.index')
            ->with('success', 'Publication updated successfully.');
    }

    public function destroy(Report $report)
    {
        $documentDisk = config('publications.document_disk');

        if ($report->file_path) {
            Storage::disk($documentDisk)->delete($report->file_path);
        }

        if ($report->thumbnail_path) {
            Storage::disk('public')->delete($report->thumbnail_path);
        }

        $report->delete();

        return redirect()->route('admin.reports.index')
            ->with('success', 'Publication deleted successfully.');
    }

    public function downloadDocument(Report $report)
    {
        if (! $report->documentExists()) {
            return redirect()
                ->back()
                ->with('error', 'Document not found in storage.');
        }

        $fileName = basename($report->file_path);

        return Storage::disk(config('publications.document_disk'))
            ->download($report->file_path, $fileName);
    }

    public function viewDocument(Report $report)
    {
        if (! $report->documentExists()) {
            return redirect()
                ->back()
                ->with('error', 'Document not found in storage.');
        }

        return response()->file($report->documentDiskPath(), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.basename($report->file_path).'"',
        ]);
    }

    private function formatFileSize($bytes): string
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2).' GB';
        }

        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2).' MB';
        }

        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 2).' KB';
        }

        return $bytes.' bytes';
    }
}
