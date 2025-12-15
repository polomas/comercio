<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subscriber;
use Illuminate\Support\Facades\Log;

class SubscriptionController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email|max:255',
        ]);

        try {
            $email = strtolower(trim($data['email']));
            $subscriber = Subscriber::where('email', $email)->first();
            if ($subscriber) {
                if ($subscriber->status) {
                    return redirect()->back()->with('error_message', 'You are already subscribed.');
                }
                $subscriber->status = true;
                $subscriber->save();
                return redirect()->back()->with('success_message', 'Subscription reactivated.');
            }

            Subscriber::create([
                'email' => $email,
                'status' => true,
            ]);

            return redirect()->back()->with('success_message', 'Thank you for subscribing.');
        } catch (\Throwable $e) {
            Log::error('Subscription error: ' . $e->getMessage(), ['exception' => $e]);
            return redirect()->back()->with('error_message', 'There was an error processing your subscription.');
        }
    }
}
