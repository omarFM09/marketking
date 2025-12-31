<?php

namespace App\Http\Controllers;

use App\Client;
use App\Membership;
use Illuminate\Http\Request;

class MembershipController extends Controller
{

    public function index()
    {
        //
    }

    public function create()
    {
        //
    }

    public function store(Request $request, Client $client)
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'price' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
            'payment_type' => 'required|in:efectivo,yape',
        ]);
        $validated['client_id'] = $client->id; // Asegurar el client_id
        // Asociar automáticamente al cliente
        $membership = new Membership($validated);
        $client->memberships()->save($membership);
    
        return redirect()->route('clients.show', $client)
            ->with('success', 'Membresía registrada exitosamente');
    }
    public function show(Membership $membership)
    {
        //
    }

    public function edit(Membership $membership)
    {
        //
    }

    public function update(Request $request, Membership $membership)
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'price' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
            'payment_type' => 'required|in:efectivo,yape',
        ]);

        $membership->update($validated);

        return redirect()->route('clients.show', $membership->client)
            ->with('success', 'Membresía actualizada exitosamente');
    }

    public function destroy(Membership $membership)
    {
        $client = $membership->client;
        $membership->delete();

        return redirect()->route('clients.show', $client)
            ->with('success', 'Membresía eliminada exitosamente');
    }
}
