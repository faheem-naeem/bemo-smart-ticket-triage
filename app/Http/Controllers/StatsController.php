<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Support\Facades\DB;

class StatsController extends Controller
{
    public function index()
    {
        $status = Ticket::select('status', DB::raw('count(*) as c'))->groupBy('status')->pluck('c','status')->toArray();
        $category = Ticket::select(DB::raw('coalesce(category, "uncategorized") as cat'), DB::raw('count(*) as c'))->groupBy('cat')->pluck('c','cat')->toArray();
        return response()->json([ 'status' => $status, 'category' => $category ]);
    }
}
