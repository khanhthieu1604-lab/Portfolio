<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Message;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    private $accessCode = 'THIEU-COMMANDER';

    public function login()
    {
        if (Session::has('admin_access')) {
            return redirect('/command-center/dashboard');
        }
        return view('admin.login');
    }

    public function checkLogin(Request $request)
    {
        $code = $request->input('code');
        if ($code === $this->accessCode) {
            Session::put('admin_access', true);
            return redirect('/command-center/dashboard');
        }
        return back()->with('error', 'ACCESS DENIED: INVADER DETECTED');
    }

    public function dashboard()
    {
        if (!Session::has('admin_access')) {
            return redirect('/command-center');
        }

        $bookings = Booking::orderBy('created_at', 'desc')->get();
        $messages = Message::orderBy('created_at', 'desc')->get();

        return view('admin.dashboard', compact('bookings', 'messages'));
    }

    public function logout()
    {
        Session::forget('admin_access');
        return redirect('/command-center');
    }
}
