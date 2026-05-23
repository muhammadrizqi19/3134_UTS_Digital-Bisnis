<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * Display event detail page.
     *
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        return view('event-detail');
    }

    /**
     * Display checkout page.
     *
     * @return \Illuminate\View\View
     */
    public function checkout()
    {
        return view('checkout');
    }

    /**
     * Display ticket page.
     *
     * @return \Illuminate\View\View
     */
    public function ticket()
    {
        return view('ticket');
    }

    /**
     * Process payment submission.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function processPayment(Request $request)
    {
        // Validate incoming request
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|regex:/^08[0-9]{8,10}$/|max:13',
        ], [
            'name.required' => 'Nama lengkap harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'phone.required' => 'No. WhatsApp harus diisi',
            'phone.regex' => 'No. WhatsApp harus dimulai dengan 08 dan 10-12 digit',
        ]);

        // Here you can integrate with Midtrans or your payment gateway
        // For now, we'll store the order and redirect to payment method selection

        // TODO: Save transaction to database
        // TODO: Integrate with Midtrans payment gateway

        // Redirect to ticket page with success (or payment gateway)
        return redirect()->route('ticket')->with('success', 'Pembayaran berhasil diproses!');
    }
}
