<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ParticipantController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $participants = Participant::withCount('enrollments')
            ->when($q, fn ($query) => $query->where('name', 'like', "%{$q}%")
                ->orWhere('email', 'like', "%{$q}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('participants.index', compact('participants', 'q'));
    }

    public function show(Participant $participant)
    {
        $participant->load('enrollments.course');

        return view('participants.show', compact('participant'));
    }

    public function create()
    {
        return view('participants.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:participants,email'],
            'phone' => ['nullable', 'string', 'max:25'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('participants', 'public');
        }

        Participant::create($validated);

        return redirect()->route('participants.index')
            ->with('success', 'Participant berhasil ditambahkan.');
    }

    public function edit(Participant $participant)
    {
        return view('participants.edit', compact('participant'));
    }

    public function update(Request $request, Participant $participant)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('participants', 'email')->ignore($participant->id)],
            'phone' => ['nullable', 'string', 'max:25'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('photo')) {
            if ($participant->photo && Storage::disk('public')->exists($participant->photo)) {
                Storage::disk('public')->delete($participant->photo);
            }
            $validated['photo'] = $request->file('photo')->store('participants', 'public');
        }

        $participant->update($validated);

        return redirect()->route('participants.index')
            ->with('success', 'Data participant & foto berhasil diperbarui.');
    }

    public function destroy(Participant $participant)
    {
        if ($participant->photo && Storage::disk('public')->exists($participant->photo)) {
            Storage::disk('public')->delete($participant->photo);
        }

        $participant->delete();

        return redirect()->route('participants.index')
            ->with('success', 'Participant berhasil dihapus.');
    }
}