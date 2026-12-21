<?php

namespace App\Http\Controllers;

use App\Models\Certification;
use Illuminate\Http\Request;

class CertificationController extends Controller
{
    public function index()
    {
        $certifications = Certification::orderBy('expiry_date')->get();

        $total = Certification::count();
        $completed = Certification::where('status', 'Completed')->count();
        $inProgress = Certification::where('status', 'In Progress')->count();
        $expiringSoon = Certification::whereBetween('expiry_date', [now(), now()->addDays(30)])->count();

        return view('certifications.index', compact(
            'certifications', 'total', 'completed', 'inProgress', 'expiringSoon'
        ));
    }

        public function create()
    {
        return view('certifications.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:255',
            'issuer' => 'required|max:255',
            'status' => 'required',
            'date_obtained' => 'nullable|date',
            'expiry_date' => 'nullable|date',
            'notes' => 'nullable',
        ]);

        Certification::create($data);

        return redirect('/certifications')->with('success', 'Certification added!');
    }

        public function edit(Certification $certification)
    {
        return view('certifications.edit', compact('certification'));
    }

    public function update(Request $request, Certification $certification)
    {
        $data = $request->validate([
            'name' => 'required|max:255',
            'issuer' => 'required|max:255',
            'status' => 'required',
            'date_obtained' => 'nullable|date',
            'expiry_date' => 'nullable|date',
            'notes' => 'nullable',
        ]);

        $certification->update($data);

        return redirect('/certifications')->with('success', 'Certification updated!');
    }

    public function destroy(Certification $certification)
    {
        $certification->delete();

        return redirect('/certifications')->with('success', 'Certification deleted!');
    }
}