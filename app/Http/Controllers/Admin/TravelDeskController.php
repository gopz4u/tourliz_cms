<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\FixedItinerary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TravelDeskController extends Controller
{
    public function index()
    {
        return view('admin.travel-desk.index');
    }

    public function show()
    {
        $workspace = DB::table('travel_desk_workspace')->where('id', 1)->first();
        $destinations = Destination::orderBy('name')->pluck('name');

        $fixed = Schema::hasTable('fixed_itineraries')
            ? FixedItinerary::orderBy('title')->get(['id', 'title'])
            : [];

        return response()->json([
            'revision' => $workspace->revision,
            'data' => json_decode($workspace->records, true),
            'destinations' => $destinations,
            'fixed' => $fixed,
        ])->header('Cache-Control', 'private, no-store');
    }

    public function fixed($id)
    {
        $record = FixedItinerary::with('destination')->findOrFail($id);
        $days = collect($record->days)->map(function ($day, $index) {
            $items = collect($day['items'] ?? [])->map(function ($item) {
                return $item['title'] ?? $item['name'] ?? $item['description'] ?? '';
            })->filter()->implode(', ');

            return implode(' · ', array_filter([
                'Day ' . ($day['day_number'] ?? $index + 1),
                $day['title'] ?? '',
                strip_tags($day['description'] ?? ''),
                $items,
            ]));
        })->implode("\n");

        $hotels = collect($record->days)->flatMap(function ($day) {
            return collect($day['items'] ?? [])->filter(function ($item) {
                return ($item['item_type'] ?? '') === 'hotel' && !empty($item['title']);
            })->map(function ($item) {
                return implode(' · ', array_filter([$item['title'], $item['room_type'] ?? '']));
            })->values();
        })->unique()->implode("\n");

        return response()->json([
            'hotels' => $hotels,
            'title' => $record->title,
            'destination' => optional($record->destination)->name,
            'duration' => $record->duration,
            'itinerary' => $days ?: strip_tags((string) $record->itinerary_description),
            'inclusions' => implode("\n", $record->inclusions),
            'exclusions' => implode("\n", $record->exclusions),
            'currency' => in_array($record->currency, ['INR', 'MYR', 'SGD'], true) ? $record->currency : null,
        ])->header('Cache-Control', 'private, no-store');
    }

    public function update(Request $request)
    {
        abort_if(strlen($request->getContent()) > 1500000, 413, 'The Travel Desk storage limit has been reached.');

        $input = $request->validate([
            'revision' => 'required|integer|min:0',
            'data' => 'required|array',
            'data.packages' => 'present|array',
            'data.quotes' => 'present|array',
            'data.destinations' => 'present|array',
            'data.destinations.*' => 'required|string|max:120',
        ]);

        $data = array_intersect_key($input['data'], array_flip(['packages', 'quotes', 'destinations']));
        $revision = (int) $input['revision'] + 1;
        $updated = DB::table('travel_desk_workspace')->where('id', 1)
            ->where('revision', $input['revision'])
            ->update(['revision' => $revision, 'records' => json_encode($data, JSON_THROW_ON_ERROR)]);

        if (!$updated) {
            return response()->json(['message' => 'The desk changed in another tab or device. Reload before saving.'], 409);
        }

        return response()->json(['revision' => $revision]);
    }
}
