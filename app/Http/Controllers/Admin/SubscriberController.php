<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subscriber;
use Illuminate\Support\Facades\Log;

class SubscriberController extends Controller
{
    public function index()
    {
        $subscribers = Subscriber::orderBy('created_at', 'desc')->paginate(20);
        session()->put('page', 'subscribers');
        return view('admin.subscribers.index', compact('subscribers'));
    }

    public function edit(Subscriber $subscriber)
    {
        session()->put('page', 'subscribers');
        return view('admin.subscribers.edit', compact('subscriber'));
    }

    public function update(Request $request, Subscriber $subscriber)
    {
        $data = $request->validate([
            'email' => 'required|email|max:255|unique:subscribers,email,' . $subscriber->id,
            'status' => 'sometimes|boolean',
        ]);

        $data['status'] = $request->has('status') ? (bool) $request->input('status') : false;

        try {
            $subscriber->update($data);
            return redirect(url('admin/subscribers'))->with('success_message', 'Subscriber updated successfully');
        } catch (\Throwable $e) {
            Log::error('Failed to update Subscriber: ' . $e->getMessage(), ['exception' => $e]);
            return redirect()->back()->withInput()->with('error_message', 'Failed to update subscriber.');
        }
    }

    public function destroy(Subscriber $subscriber)
    {
        try {
            $subscriber->delete();
            return redirect(url('admin/subscribers'))->with('success_message', 'Subscriber deleted');
        } catch (\Throwable $e) {
            Log::error('Failed to delete Subscriber: ' . $e->getMessage(), ['exception' => $e]);
            return redirect()->back()->with('error_message', 'Failed to delete subscriber.');
        }
    }
}
