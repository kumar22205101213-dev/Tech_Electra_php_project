<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        // Validation
        $validated = $request->validate([
            'first_name'    => 'required|string|max:255',
            'last_name'     => 'required|string|max:255',
            'phone'         => 'required|string|regex:/^01[0-9]{9}$/',
            'email'         => 'nullable|email',
            'address'       => 'required|string|max:500',
            'upazila_thana' => 'required|string',
            'district'      => 'required|string',
            'payment'       => 'required|in:cod,online',
            'delivery'      => 'required|in:home,express',
        ]);

        // Delivery charge
        $deliveryCharge = $request->delivery === 'home' ? 100 : 300;

        // User ID (লগইন থাকলে Auth, না থাকলে session থেকে)
        $userId = null;
        if (Auth::check()) {
            $userId = Auth::id();
        } elseif (Session::has('user_id')) {
            $userId = Session::get('user_id');
        }

        // Cart থেকে টোটাল এমাউন্ট নাও (যদি cart থাকে session-এ রাখো)
        $cartTotal = Session::has('cart_total') ? Session::get('cart_total') : 0;
        $grandTotal = $cartTotal + $deliveryCharge;

        try {
            Order::create([
                'first_name'      => $request->first_name,
                'last_name'       => $request->last_name,
                'phone'           => $request->phone,
                'email'           => $request->email,
                'address'         => $request->address,
                'upazila_thana'   => $request->upazila_thana,
                'district'        => $request->district,
                'order_note'      => $request->order_note ?? null,
                'payment_method'  => $request->payment,
                'delivery_method' => $request->delivery,
                'delivery_charge' => $deliveryCharge,
                'user_id'         => $userId,
            ]);

            // অর্ডার সফল হলে কার্ট খালি করো
            Session::forget(['cart', 'cart_total']);

            return redirect()->back()->with('success', 'Your order has been placed successfully! We will contact you shortly');

        } catch (\Exception $e) {
            // এরর দেখাবে ঠিক কী হচ্ছে
            return redirect()->back()
                ->withInput()
                ->with('error', 'There was a problem placing the order. Error: ' . $e->getMessage());
        }
    }
}