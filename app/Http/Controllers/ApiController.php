<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Booking;
use App\Models\Message;

class ApiController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('q');
        $cars = DB::table('demo_cars')
            ->where('name', 'like', "%{$query}%")
            ->orWhere('type', 'like', "%{$query}%")
            ->get();
        return response()->json($cars);
    }

    public function book(Request $request)
    {
        $carName = $request->input('car_name');
        $phone = $request->input('phone');

        if (!$carName || !$phone) {
            return response()->json(['success' => false, 'message' => 'Thiếu thông tin!']);
        }

        Booking::create([
            'car_name' => $carName,
            'customer_phone' => $phone
        ]);

        return response()->json(['success' => true, 'message' => 'Đã chốt đơn thành công!']);
    }

    public function sendMessage(Request $request)
    {
        $msg = $request->input('message');

        if (!$msg) {
            return response()->json(['success' => false]);
        }

        Message::create([
            'content' => $msg,
            'sender_ip' => $request->ip()
        ]);

        return response()->json(['success' => true]);
    }
}
