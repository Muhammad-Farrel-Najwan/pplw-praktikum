<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        return view('admin.facilities.index', [
            'facilities' => Facility::query()->withCount('fields')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, AuditLogger $audit): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:facilities,name'],
        ]);

        $facility = Facility::create($validated);
        $audit->log($request->user(), 'facility.created', $facility, 'Fasilitas ditambahkan.');

        return back()->with('status', 'Fasilitas ditambahkan.');
    }

    public function update(Request $request, Facility $facility, AuditLogger $audit): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:facilities,name,'.$facility->id],
        ]);

        $facility->update($validated);
        $audit->log($request->user(), 'facility.updated', $facility, 'Fasilitas diperbarui.');

        return back()->with('status', 'Fasilitas diperbarui.');
    }

    public function destroy(Facility $facility, AuditLogger $audit): RedirectResponse
    {
        if ($facility->fields()->exists()) {
            return back()->with('error', 'Fasilitas masih digunakan oleh lapangan.');
        }

        $audit->log(request()->user(), 'facility.deleted', $facility, 'Fasilitas dihapus.');
        $facility->delete();

        return back()->with('status', 'Fasilitas dihapus.');
    }
}
