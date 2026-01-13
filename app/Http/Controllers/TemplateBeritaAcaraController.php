<?php

namespace App\Http\Controllers;

use App\Models\TemplateBeritaAcara;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TemplateBeritaAcaraController extends Controller
{
    /**
     * Display a listing of templates with optional category filter
     */
    public function index(Request $request)
    {
        $query = TemplateBeritaAcara::with(['creator', 'updater'])
            ->orderBy('created_at', 'desc');

        // Filter by category
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        // Search
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_template', 'like', '%' . $request->search . '%')
                    ->orWhere('deskripsi', 'like', '%' . $request->search . '%');
            });
        }

        $templates = $query->paginate(10);

        return view('admin.template-berita-acara.index', compact('templates'));
    }

    /**
     * Show the form for creating a new template
     */
    public function create()
    {
        $placeholders = TemplateBeritaAcara::getAvailablePlaceholders();

        return view('admin.template-berita-acara.create', compact('placeholders'));
    }

    /**
     * Store a newly created template
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_template' => 'required|string|max:255',
            'kategori' => 'required|in:rapat_rt,rapat_rw,kegiatan_sosial,pemeriksaan,musyawarah,lainnya',
            'konten_template' => 'required|string',
            'deskripsi' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['created_by'] = Auth::id();
        $validated['updated_by'] = Auth::id();

        TemplateBeritaAcara::create($validated);

        return redirect()->route('template-berita-acara.index')
            ->with('success', 'Template berhasil dibuat.');
    }

    /**
     * Display the specified template (preview)
     */
    public function show(TemplateBeritaAcara $template_berita_acara)
    {
        // Preview dengan placeholder terisi otomatis untuk auto-filled fields
        $previewContent = $template_berita_acara->replacePlaceholders();

        return view('admin.template-berita-acara.show', ['templateBeritaAcara' => $template_berita_acara, 'previewContent' => $previewContent]);
    }

    /**
     * Show the form for editing the specified template
     */
    public function edit(TemplateBeritaAcara $template_berita_acara)
    {
        $placeholders = TemplateBeritaAcara::getAvailablePlaceholders();

        return view('admin.template-berita-acara.edit', ['templateBeritaAcara' => $template_berita_acara, 'placeholders' => $placeholders]);
    }

    /**
     * Update the specified template
     */
    public function update(Request $request, TemplateBeritaAcara $template_berita_acara)
    {
        $validated = $request->validate([
            'nama_template' => 'required|string|max:255',
            'kategori' => 'required|in:rapat_rt,rapat_rw,kegiatan_sosial,pemeriksaan,musyawarah,lainnya',
            'konten_template' => 'required|string',
            'deskripsi' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['updated_by'] = Auth::id();

        $template_berita_acara->update($validated);

        return redirect()->route('template-berita-acara.index')
            ->with('success', 'Template berhasil diperbarui.');
    }

    /**
     * Remove the specified template
     */
    public function destroy(TemplateBeritaAcara $template_berita_acara)
    {
        $template_berita_acara->delete();

        return redirect()->route('template-berita-acara.index')
            ->with('success', 'Template berhasil dihapus.');
    }

    /**
     * Duplicate an existing template
     */
    public function duplicate(TemplateBeritaAcara $template_berita_acara)
    {
        $newTemplate = $template_berita_acara->replicate();
        $newTemplate->nama_template = $template_berita_acara->nama_template . ' (Copy)';
        $newTemplate->created_by = Auth::id();
        $newTemplate->updated_by = Auth::id();
        $newTemplate->save();

        return redirect()->route('template-berita-acara.edit', $newTemplate)
            ->with('success', 'Template berhasil diduplikasi.');
    }
}
