<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Request as ServiceRequest;

class AdminController extends Controller
{
    public function index()
    {
        $requests = ServiceRequest::all();
        return view('admin.index', compact('requests'));
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|string',
            'rejection_reason' => 'nullable|string'
        ]);

        $serviceRequest = ServiceRequest::find($id);

        if ($serviceRequest) {
            $serviceRequest->status = $validated['status'];
            if ($validated['status'] == 'услуга отменена') {
                // Проверка наличия ключа 'rejection_reason'
                $serviceRequest->rejection_reason = $validated['rejection_reason'] ?? null;
            } else {
                // Очистка причины отклонения, если статус не "услуга отменена"
                $serviceRequest->rejection_reason = null;
            }
            $serviceRequest->save();
        }

        return redirect()->back()->with('success', 'Статус заявки успешно обновлен!');
    }
}