<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

class AdminProjectController extends Controller
{
    public function index(Request $request): View
    {
        $query = Project::latest();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%")
                    ->orWhere('teknologi', 'like', "%{$q}%")
                    ->orWhere('mahasiswa', 'like', "%{$q}%")
                    ->orWhere('status', 'like', "%{$q}%");
            });
        }

        $projects = $query->get();

        return view('admin.projects.index', compact('projects'));
    }

    public function create(): View
    {
        return view('admin.projects.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, imageRequired: true);

        $data['image'] = $this->uploadImage($request->file('image'));

        Project::create($data);

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function show(Project $project): RedirectResponse
    {
        return redirect()->route('admin.projects.index');
    }

    public function edit(Project $project): View
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $data = $this->validated($request, imageRequired: false);

        if ($request->hasFile('image')) {
            $this->deleteImage($project->image);
            $data['image'] = $this->uploadImage($request->file('image'));
        }

        $project->update($data);

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Data berhasil diperbarui');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $this->deleteImage($project->image);
        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Data berhasil dihapus');
    }

    // Tambahan: Export PDF semua project
    public function exportPdf()
    {
        $projects = Project::all();

        $pdf = Pdf::loadView('admin.projects.pdf', compact('projects'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-projects.pdf');
    }

    // Tambahan: Export PDF satu project berdasarkan id
    public function exportPdfById($id)
    {
        $project = Project::findOrFail($id);

        $pdf = Pdf::loadView('admin.projects.pdf_by_id', compact('project'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-project-' . $project->id . '.pdf');
    }

    private function validated(Request $request, bool $imageRequired): array
    {
        return $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'teknologi'   => 'required|string|max:255',
            'mahasiswa'   => 'required|string|max:255',
            'status'      => 'required|in:Dalam Pengerjaan,Selesai',
            'image'       => ($imageRequired ? 'required' : 'nullable') . '|image|max:2048',
        ]);
    }

    private function uploadImage(UploadedFile $file): string
    {
        $name = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('images'), $name);

        return $name;
    }

    private function deleteImage(?string $image): void
    {
        if ($image && file_exists(public_path('images/' . $image))) {
            unlink(public_path('images/' . $image));
        }
    }
}
