<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;
use App\Models\DataModels;

class MessageController extends Controller
{
    public function index()
    {
        $messages = DB::table('messages')
            ->join('amigos', 'messages.sender_id', '=', 'amigos.id')
            ->select('messages.*', 'amigos.username as sender_name')
            ->latest()
            ->take(20)
            ->get()
            ->reverse(); // show oldest first

        $amigoId = session('id'); // or auth()->id() if you use auth

        return view('chat.index', compact('messages', 'amigoId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:255',
        ]);

        DB::table('messages')->insert([
            'sender_id' => session('id'), // or however you get current amigo
            'message' => $request->message,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back();
    }
}
