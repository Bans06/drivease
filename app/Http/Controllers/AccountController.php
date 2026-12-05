<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Review;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function dashboard(Request $request): View
    {
        $bookings = $request->user()->bookings()->with('vehicle')->latest()->paginate(8);
        $favorites = $request->user()->favorites()->with(['category', 'location'])->get();

        $notifications = $request->user()->notifications()->latest()->limit(6)->get();

        return view('account.dashboard', compact('bookings', 'favorites', 'notifications'));
    }

    public function profile(Request $request): View
    {
        return view('account.profile', ['user' => $request->user()]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$request->user()->id],
            'phone' => ['nullable', 'string', 'max:40'],
        ]);
        $request->user()->update($data);

        return back()->with('success', 'Your profile has been updated.');
    }

    public function favorite(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $request->user()->favorites()->toggle($vehicle->id);

        return back()->with('success', 'Your saved vehicles have been updated.');
    }

    public function markNotificationRead(Request $request, string $notification): RedirectResponse
    {
        $item = $request->user()->notifications()->whereKey($notification)->firstOrFail();
        $item->markAsRead();

        return redirect()->to($item->data['url'] ?? route('account.dashboard'));
    }

    public function review(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id && $booking->status === 'completed', 403);

        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'body' => ['nullable', 'string', 'max:1500'],
        ]);

        Review::updateOrCreate(
            ['booking_id' => $booking->id, 'user_id' => $request->user()->id],
            ['vehicle_id' => $booking->vehicle_id, ...$data],
        );

        return back()->with('success', 'Thanks for sharing your review. It will appear after staff approval.');
    }
}
