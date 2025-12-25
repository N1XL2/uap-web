<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use App\Models\Equipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IssueController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Issue::query()->with('equipment')->orderByDesc('created_at')->paginate(10);
        return response()->json($items);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'equipment_id' => ['required', 'exists:equipment,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'issued_to' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        return DB::transaction(function () use ($data) {
            $equipment = Equipment::lockForUpdate()->find($data['equipment_id']);
            if ($equipment->stock < $data['quantity']) {
                return response()->json(['message' => 'Insufficient stock'], 422);
            }
            $issue = Issue::create($data);
            $equipment->decrement('stock', $data['quantity']);
            return response()->json($issue->load('equipment'), 201);
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(Issue $issue)
    {
        return response()->json($issue->load('equipment'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Issue $issue)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Issue $issue)
    {
        $data = $request->validate([
            'equipment_id' => ['sometimes', 'required', 'exists:equipment,id'],
            'quantity' => ['sometimes', 'required', 'integer', 'min:1'],
            'issued_to' => ['sometimes', 'required', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        return DB::transaction(function () use ($data, $issue) {
            $originalQuantity = $issue->quantity;
            $originalEquipmentId = $issue->equipment_id;

            $issue->fill($data);
            $issue->save();

            if (array_key_exists('quantity', $data) || array_key_exists('equipment_id', $data)) {
                $oldEquipment = Equipment::lockForUpdate()->find($originalEquipmentId);
                $newEquipment = Equipment::lockForUpdate()->find($issue->equipment_id);

                if ($originalEquipmentId !== $issue->equipment_id) {
                    $oldEquipment->increment('stock', $originalQuantity);
                    if ($newEquipment->stock < $issue->quantity) {
                        return response()->json(['message' => 'Insufficient stock'], 422);
                    }
                    $newEquipment->decrement('stock', $issue->quantity);
                } else {
                    $diff = $issue->quantity - $originalQuantity;
                    if ($diff > 0) {
                        if ($newEquipment->stock < $diff) {
                            return response()->json(['message' => 'Insufficient stock'], 422);
                        }
                        $newEquipment->decrement('stock', $diff);
                    } elseif ($diff < 0) {
                        $newEquipment->increment('stock', -$diff);
                    }
                }
            }

            return response()->json($issue->load('equipment'));
        });
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Issue $issue)
    {
        return DB::transaction(function () use ($issue) {
            $equipment = Equipment::lockForUpdate()->find($issue->equipment_id);
            $equipment->increment('stock', $issue->quantity);
            $issue->delete();
            return response()->json(['message' => 'Deleted']);
        });
    }
}
