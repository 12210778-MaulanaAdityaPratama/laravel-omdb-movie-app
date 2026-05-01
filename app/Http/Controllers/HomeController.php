<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Auth;
use App\favoriteModel;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('check.login');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
  public function index(Request $request)
{
    $apiKey = config('services.omdb.key');
    $keyword = $request->get('search', 'star wars');
    $year = $request->get('year');
    $type = $request->get('type');
    $plot = $request->get('plot');

    $query = [
        'apikey' => $apiKey,
        's' => $keyword,
    ];

    if($year) $query['y'] = $year;
    if($type) $query['type'] = $type;

    $client = new \GuzzleHttp\Client();

    $movies = [];

    for ($page = 1; $page <= 2; $page++) {
        $query['page'] = $page;
        $response = $client->get('http://www.omdbapi.com/', [
            'query' => $query
        ]);

        $data = json_decode($response->getBody(), true);

        if(isset($data['Search'])) {
            $movies = array_merge($movies, $data['Search']);
        } else {
            break; // Stop jika tidak ada hasil
        }
    }

    // Ambil daftar favorite ID untuk toggle tombol
   $favoriteIds = [];
$favoriteMap = [];

$userFavorites = favoriteModel::where('user_id', Auth::id())->get();

foreach ($userFavorites as $fav) {
    $favoriteIds[]              = $fav->imdb_id;
    $favoriteMap[$fav->imdb_id] = $fav->id;
}

return view('home', compact('movies', 'favoriteIds', 'favoriteMap', 'keyword'));
}

   public function fetchMovies(Request $request)
{
    $apiKey = config('services.omdb.key');
    $page = $request->get('page', 1);

    $query = [
        'apikey' => $apiKey,
        's' => $request->get('search', 'star wars'),
    ];

    if($request->get('year')) $query['y'] = $request->get('year');
    if($request->get('type')) $query['type'] = $request->get('type');

    $client = new \GuzzleHttp\Client();

    $query['page'] = $page;
    $response = $client->get('http://www.omdbapi.com/', [
        'query' => $query
    ]);

    $data = json_decode($response->getBody(), true);

    return response()->json($data['Search'] ?? []);
}
    public function show($imdbID)
{
    $apiKey = config('services.omdb.key');

    $client = new \GuzzleHttp\Client();

    $response = $client->get('http://www.omdbapi.com/', [
        'query' => [
            'apikey' => $apiKey,
            'i' => $imdbID,
            'plot' => 'full'
        ]
    ]);

    $movie = json_decode($response->getBody(), true);

    $favorite = favoriteModel::where('user_id', Auth::id())
                    ->where('imdb_id', $imdbID)
                    ->first();

    return view('detail', compact('movie', 'favorite'));
}
}