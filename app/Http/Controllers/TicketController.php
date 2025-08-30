<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\UpdateTicketRequest;
use App\Jobs\ClassifyTicket;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->toString();
        $status = $request->string('status')->toString();
        $category = $request->string('category')->toString();
        $per = max(1, min(50, (int)$request->integer('per_page', 10)));

        $query = Ticket::query();
        if ($q) {
            $query->where(function($x) use ($q){
                $x->where('subject','like',"%{$q}%")
                  ->orWhere('body','like',"%{$q}%");
            });
        }
        if ($status) $query->where('status', $status);
        if ($category) $query->where('category', $category);

        $page = $query->orderByDesc('created_at')->paginate($per);

        return response()->json([
            'data' => $page->items(),
            'meta' => [
                'current_page' => $page->currentPage(),
                'per_page' => $page->perPage(),
                'total' => $page->total(),
            ]
        ]);
    }

    public function store(StoreTicketRequest $request)
    {
        $t = Ticket::create($request->validated());
        return response()->json($t, 201);
    }

    public function show(string $id) { return response()->json(Ticket::findOrFail($id)); }

    public function update(UpdateTicketRequest $request, string $id)
    {
        $t = Ticket::findOrFail($id);
        $data = $request->validated();
        if (array_key_exists('category', $data)) $t->category_is_manual = true;
        $t->fill($data)->save();
        return response()->json($t);
    }

    public function classify(string $id)
    {
        $t = Ticket::findOrFail($id);
        ClassifyTicket::dispatch($t->id);
        return response()->json(['queued' => true]);
    }
}
