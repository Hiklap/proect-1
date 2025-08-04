<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Request as ServiceRequest;
use Illuminate\Support\Facades\Auth;

class RequestController extends Controller
{
    public function index()
    {
        $requests = ServiceRequest::where('user_id', Auth::id())->get();
        return view('dashboard.index', compact('requests'));
    }

    public function create()
    {
        return view('request.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'address' => 'required|string',
            'contact_details' => 'required|regex:/^\+7\d{10}$/',
            'desired_date' => 'required|date',
            'desired_time' => 'required|date_format:H:i',
            'service_type' => 'required|string',
            'other_service_description' => 'nullable|string',
            'payment_type' => 'required|string'
        ]);

        ServiceRequest::create([
            'user_id' => Auth::id(),
            'address' => $validated['address'],
            'contact_details' => $validated['contact_details'],
            'desired_date' => $validated['desired_date'],
            'desired_time' => $validated['desired_time'],
            'service_type' => $validated['service_type'],
            'other_service_description' => $validated['service_type'] === 'Иная услуга' ? $validated['other_service_description'] : null,
            'payment_type' => $validated['payment_type'],
            'status' => 'новая заявка'
        ]);

        return redirect()->route('dashboard')->with('success', 'Заявка успешно создана!');
    }
}