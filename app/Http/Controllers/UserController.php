<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Poll;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $now = now();

        $polls = Poll::where('expire_date', '>=', $now)
            ->whereDoesntHave('votes', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->orderBy('expire_date', 'asc')
            ->paginate(3);

        $polls->getCollection()->transform(function ($poll) use ($now) {
            $expireAtNoon = Carbon::parse($poll->expire_date)->setTime(12, 0, 0);
            $poll->is_expired = $now->gte($expireAtNoon);
            $poll->days_left = $now->diffInDays($expireAtNoon, false);
            return $poll;
        });

        return view('voters.dashboard', compact('polls'));
    }



    public function create()
    {
        return view('register');
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/')->with('success', 'Registration successful! Please log in.');
    }


    public function show($id)
    {
        //
    }


    public function edit()
    {
        $user = auth()->user();
        return view('voters.edit-profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = User::find(Auth::id()); // ensures Eloquent model

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6|confirmed',
        ]);

        $user->name = $request->name;
        $user->username = $request->username;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save(); // works safely

        return redirect()->route('voters.profile')->with('success', 'Profile updated successfully!');
    }

    public function destroy($id)
    {
        //
    }

    public function vote(Request $request, Poll $poll)
    {
        $request->validate([
            'option' => 'required|in:option1,option2,option3,option4',
        ]);

        $alreadyVoted = Vote::where('poll_id', $poll->id)
            ->where('user_id', Auth::id())
            ->exists();

        if ($alreadyVoted) {
            return back()->with('error', 'You have already voted for this poll.');
        }

        Vote::create([
            'poll_id' => $poll->id,
            'user_id' => Auth::id(),
            'option' => $request->option,
        ]);

        return back()->with('success', 'Thank you for participating in the poll!');
    }

    public function profile()
    {
        $user = auth()->user(); // Get the currently logged-in user
        return view('voters.profile', compact('user'));
    }
}
