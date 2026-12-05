<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DriverController extends Controller
{
    public function dashboard(Request $request): View
    {
        $driver = $request->user()->driverProfile;
        abort_unless($driver, 403);

        $bookings = $driver->bookings()
            ->with(['user', 'vehicle'])
            ->whereIn('status', ['pending', 'confirmed'])
            ->orderBy('starts_at')
            ->paginate(12);

        return view('driver.dashboard', compact('driver', 'bookings'));
    }
}
