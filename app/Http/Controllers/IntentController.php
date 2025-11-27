<?php

namespace App\Http\Controllers;

use App\Models\Intent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IntentController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $intents = Intent::where('institution_id', $user->institution_id)->get();

        return view('intents.index', compact('intents'));
    }

    public function create()
    {
        return view('intents.create');
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name'           => 'required|string|max:255',
            'description'    => 'nullable|string',
            'default_answer' => 'required|string',
            'active'         => 'nullable|boolean',
        ]);

        $data['institution_id'] = $user->institution_id;
        $data['active'] = $request->has('active');

        Intent::create($data);

        return redirect()->route('intents.index')->with('success', 'Intención creada correctamente.');
    }

    public function edit(Intent $intent)
    {
        $this->authorizeIntent($intent);

        return view('intents.edit', compact('intent'));
    }

    public function update(Request $request, Intent $intent)
    {
        $this->authorizeIntent($intent);

        $data = $request->validate([
            'name'           => 'required|string|max:255',
            'description'    => 'nullable|string',
            'default_answer' => 'required|string',
            'active'         => 'nullable|boolean',
        ]);

        $data['active'] = $request->has('active');

        $intent->update($data);

        return redirect()->route('intents.index')->with('success', 'Intención actualizada correctamente.');
    }

    public function destroy(Intent $intent)
    {
        $this->authorizeIntent($intent);

        $intent->delete();

        return redirect()->route('intents.index')->with('success', 'Intención eliminada correctamente.');
    }

    protected function authorizeIntent(Intent $intent)
    {
        $user = Auth::user();

        if ($intent->institution_id !== $user->institution_id) {
            abort(403);
        }
    }
}
