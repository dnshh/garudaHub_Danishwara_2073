<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function store(Request $request, Project $project)
    {
        abort_unless((int) $project->klien_id === (int) $request->user()->id, 403);

        $pemenang = $project->bids()->where('is_winner', true)->first();

        if ($project->status !== 'ditutup' || ! $pemenang) {
            return back()->with('status', 'Rating hanya bisa diberikan setelah pemenang dipilih.')
                         ->with('status_type', 'err');
        }

        if ($project->rating()->exists()) {
            return back()->with('status', 'Proyek ini sudah diberi rating.')
                         ->with('status_type', 'err');
        }

        $data = $request->validate([
            'skor'   => ['required', 'integer', 'between:1,5'],
            'ulasan' => ['nullable', 'string', 'max:500'],
        ]);

        $project->rating()->create($data + [
            'klien_id'     => $request->user()->id,
            'developer_id' => $pemenang->developer_id,
        ]);

        return redirect()->route('projects.show', $project)
            ->with('status', 'Terima kasih, rating tersimpan.');
    }
}