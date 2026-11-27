<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sport;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SportController extends Controller
{
    public function index(): View
    {
        return view('admin.sports.index', [
            'sports' => Sport::query()->withCount('fields')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, AuditLogger $audit): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:sports,name'],
        ]);

        $sport = Sport::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'is_active' => true,
        ]);

        $audit->log($request->user(), 'sport.created', $sport, 'Kategori olahraga ditambahkan.');

        return back()->with('status', 'Kategori olahraga ditambahkan.');
    }

    public function update(Request $request, Sport $sport, AuditLogger $audit): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:sports,name,'.$sport->id],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $sport->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'is_active' => (bool) ($validated['is_active'] ?? $sport->is_active),
        ]);

        $audit->log($request->user(), 'sport.updated', $sport, 'Kategori olahraga diperbarui.');

        return back()->with('status', 'Kategori olahraga diperbarui.');
    }

    public function destroy(Sport $sport, AuditLogger $audit): RedirectResponse
    {
        if ($sport->fields()->exists()) {
            return back()->with('error', 'Kategori masih digunakan oleh lapangan.');
        }

        $audit->log(request()->user(), 'sport.deleted', $sport, 'Kategori olahraga dihapus.');
        $sport->delete();

        return back()->with('status', 'Kategori olahraga dihapus.');
    }
}
