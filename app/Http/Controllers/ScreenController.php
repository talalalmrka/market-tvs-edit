<?php

namespace App\Http\Controllers;

use App\Models\Screen;
use App\Models\User;
use Illuminate\Http\Request;

class ScreenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 15);
        $screens = Screen::paginate($perPage);
        $title = __('Screens');
        return view('site.screens.index', compact('title', 'screens'));
    }

    /**
     * Display a listing of the resource.
     */
    public function user(User $user, Request $request)
    {
        $perPage = $request->get('per_page', 15);
        $screens = $user->screens()->paginate($perPage);
        $title = __(':user\'s Screens', ['user' => $user->name]);
        return view('site.screens.index', compact('title', 'screens'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Screen $screen)
    {
        $title = $screen->name;
        $subtitle = $screen->user_name;
        $secondSubtitle = $screen->date_ago;
        return view('site.screens.show', compact('screen', 'title', 'subtitle', 'secondSubtitle'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Screen $screen)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Screen $screen)
    {
        //
    }
}
