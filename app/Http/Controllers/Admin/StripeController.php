<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StripeSetting;
use Illuminate\Support\Facades\Log;

class StripeController extends Controller
{
    public function index()
    {
        $setting = StripeSetting::first();
        session()->put('page', 'stripe');
        return view('admin.stripe.index', compact('setting'));
    }

    public function create()
    {
        // Always allow rendering the create view. Use Edit to modify existing settings.
        session()->put('page', 'stripe');
        return view('admin.stripe.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'publishable_key' => 'required|string',
            'secret_key' => 'required|string',
            'webhook_secret' => 'nullable|string',
            'status' => 'sometimes|boolean',
        ]);

        $data['status'] = $request->has('status') ? (bool) $request->input('status') : false;

        try {
            StripeSetting::create($data);
            return redirect(url('admin/stripe-settings'))->with('success_message', 'Stripe settings created successfully');
        } catch (\Throwable $e) {
            Log::error('Failed to create Stripe settings: ' . $e->getMessage(), ['exception' => $e]);
            return redirect()->back()->withInput()->with('error_message', 'Failed to create settings.');
        }
    }

    public function edit(StripeSetting $stripe_setting)
    {
        session()->put('page', 'stripe');
        return view('admin.stripe.edit', ['setting' => $stripe_setting]);
    }

    public function update(Request $request, StripeSetting $stripe_setting)
    {
        $data = $request->validate([
            'publishable_key' => 'required|string',
            'secret_key' => 'required|string',
            'webhook_secret' => 'nullable|string',
            'status' => 'sometimes|boolean',
        ]);

        $data['status'] = $request->has('status') ? (bool) $request->input('status') : false;

        try {
            $stripe_setting->update($data);
            return redirect(url('admin/stripe-settings'))->with('success_message', 'Stripe settings updated successfully');
        } catch (\Throwable $e) {
            Log::error('Failed to update Stripe settings: ' . $e->getMessage(), ['exception' => $e]);
            return redirect()->back()->withInput()->with('error_message', 'Failed to update settings.');
        }
    }

    public function destroy(StripeSetting $stripe_setting)
    {
        try {
            $stripe_setting->delete();
            return redirect(url('admin/stripe-settings'))->with('success_message', 'Stripe settings deleted successfully');
        } catch (\Throwable $e) {
            Log::error('Failed to delete Stripe settings: ' . $e->getMessage(), ['exception' => $e]);
            return redirect()->back()->with('error_message', 'Failed to delete settings.');
        }
    }
}
