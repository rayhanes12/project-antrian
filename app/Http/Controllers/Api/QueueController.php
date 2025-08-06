<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Queue;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class QueueController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $queues = Queue::orderBy('position', 'asc')->get();
        
        return response()->json([
            'success' => true,
            'data' => $queues
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'number' => 'required|integer|unique:queues,number'
        ]);

        $lastPosition = Queue::max('position') ?? 0;
        
        $queue = Queue::create([
            'number' => $request->number,
            'status' => 'waiting',
            'position' => $lastPosition + 1
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Queue number added successfully',
            'data' => $queue
        ], 201);
    }

    /**
     * Get current queue number
     */
    public function current(): JsonResponse
    {
        $currentQueue = Queue::where('status', 'current')->first();
        
        return response()->json([
            'success' => true,
            'data' => $currentQueue
        ]);
    }

    /**
     * Move to next queue
     */
    public function next(): JsonResponse
    {
        // Mark current queue as completed
        $currentQueue = Queue::where('status', 'current')->first();
        if ($currentQueue) {
            $currentQueue->update(['status' => 'completed']);
        }

        // Get next waiting queue
        $nextQueue = Queue::where('status', 'waiting')
            ->orderBy('position', 'asc')
            ->first();

        if ($nextQueue) {
            $nextQueue->update(['status' => 'current']);
            
            return response()->json([
                'success' => true,
                'message' => 'Moved to next queue',
                'data' => $nextQueue
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'No more queues in waiting list'
        ], 404);
    }

    /**
     * Move to previous queue
     */
    public function prev(): JsonResponse
    {
        // Mark current queue as waiting
        $currentQueue = Queue::where('status', 'current')->first();
        if ($currentQueue) {
            $currentQueue->update(['status' => 'waiting']);
        }

        // Get previous completed queue
        $prevQueue = Queue::where('status', 'completed')
            ->orderBy('position', 'desc')
            ->first();

        if ($prevQueue) {
            $prevQueue->update(['status' => 'current']);
            
            return response()->json([
                'success' => true,
                'message' => 'Moved to previous queue',
                'data' => $prevQueue
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'No previous queue available'
        ], 404);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $queue = Queue::findOrFail($id);
        
        return response()->json([
            'success' => true,
            'data' => $queue
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $queue = Queue::findOrFail($id);
        
        $request->validate([
            'number' => 'sometimes|integer|unique:queues,number,' . $id,
            'status' => 'sometimes|in:waiting,current,completed',
            'position' => 'sometimes|integer'
        ]);

        $queue->update($request->only(['number', 'status', 'position']));

        return response()->json([
            'success' => true,
            'message' => 'Queue updated successfully',
            'data' => $queue
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $queue = Queue::findOrFail($id);
        $queue->delete();

        return response()->json([
            'success' => true,
            'message' => 'Queue deleted successfully'
        ]);
    }
}
