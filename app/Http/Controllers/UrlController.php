<?php

namespace App\Http\Controllers;

use App\Models\UrlModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class UrlController extends Controller
{
    public function store(Request $request)
    {
//        return response()->json($request);
        $request->validate([
            'url' => 'required|url'
        ]);


        $shortCode = Str::random(6);

//return Auth::user()->email;
        $url =UrlModel::create([
            'user_id' => auth()->id(),
            'original_url' => $request->url,
            'short_code' => $shortCode
        ]);

        return response()->json([
            'message' => 'URL shortened successfully',
            'short_url' => url($url->short_code)
        ]);
    }


    public function index()
    {
        $urls = auth()->user()->urls()->get();

        return response()->json($urls->map(function ($url) {
            return [
                'original_url' => $url->original_url,
                'short_url' => $url->short_url,
                'visits' => $url->visits
            ];
        }));
    }


    public function redirect($shortCode)
    {
        $url = UrlModel::where('short_code', $shortCode)->firstOrFail();


        $url->increment('visits');

        return redirect()->to($url->original_url);
    }
}
