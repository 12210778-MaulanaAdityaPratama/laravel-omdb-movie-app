<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\favoriteModel;
use Illuminate\Support\Facades\Auth;
class favoriteController extends Controller
{
     public function index()
    {
        $favorites = Auth::user()->favorites()->get();
        return view('favorite', compact('favorites'));
    }

    public function store(Request $request)
    {
        favoriteModel::firstOrCreate([
            'user_id' => Auth::id(),
            'imdb_id' => $request->imdb_id
        ], [
            'title' => $request->title,
            'poster' => $request->poster,
            'year' => $request->year
        ]);

        return redirect()->back()->with('success', __('messages.add_favorite_success'));
    }
    public function destroy($id)
    {
        $favorite = favoriteModel::findOrFail($id);
        if ($favorite->user_id == Auth::id()) {
            $favorite->delete();
        }
        return redirect()->back()->with('success', __('messages.remove_favorite_success'));
    }
}
