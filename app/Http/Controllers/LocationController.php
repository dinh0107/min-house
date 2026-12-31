<?php

namespace App\Http\Controllers;

use App\Models\VisitorLocation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class LocationController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'accuracy' => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'page_url' => ['nullable', 'string', 'max:300'],
        ]);

        $ip = $request->ip();
        // shortcut: read-then-insert check (no unique DB index); add unique index on ip_address if concurrent duplicate requests matter.
        if ($ip !== null && $ip !== '') {
            $existing = VisitorLocation::query()->where('ip_address', $ip)->first();
            if ($existing) {
                return response()->json([
                    'ok' => true,
                    'skipped' => true,
                    'id' => $existing->id,
                    'address' => $existing->address,
                    'latitude' => $existing->latitude,
                    'longitude' => $existing->longitude,
                ]);
            }
        }

        $lat = round((float) $validated['latitude'], 7);
        $lng = round((float) $validated['longitude'], 7);
        $address = $this->reverseGeocode($lat, $lng);

        $record = VisitorLocation::query()->create([
            'ip_address' => $ip,
            'latitude' => $lat,
            'longitude' => $lng,
            'accuracy' => isset($validated['accuracy']) ? (int) round((float) $validated['accuracy']) : null,
            'address' => $address,
            'page_url' => Str::limit((string) ($validated['page_url'] ?? $request->headers->get('referer', '/')), 300, ''),
            'user_agent' => Str::limit((string) $request->userAgent(), 300, ''),
        ]);

        return response()->json([
            'ok' => true,
            'id' => $record->id,
            'address' => $record->address,
            'latitude' => $record->latitude,
            'longitude' => $record->longitude,
        ]);
    }

    /**
     * Best-effort reverse geocoding via OpenStreetMap Nominatim; never blocks saving coordinates.
     * shortcut: external Nominatim rate limit (1 req/s); switch to a keyed geocoder or queue under high traffic.
     */
    private function reverseGeocode(float $lat, float $lng): ?string
    {
        if (app()->runningUnitTests()) {
            return null;
        }

        try {
            $response = Http::timeout(2)
                ->withHeaders(['User-Agent' => 'MinHouseWholesale/1.0'])
                ->get('https://nominatim.openstreetmap.org/reverse', [
                    'format' => 'jsonv2',
                    'lat' => $lat,
                    'lon' => $lng,
                    'accept-language' => 'vi',
                ]);

            if (! $response->successful()) {
                return null;
            }

            $addr = $response->json('address', []);
            $parts = array_filter([
                $addr['suburb'] ?? $addr['quarter'] ?? $addr['town'] ?? null,
                $addr['city_district'] ?? $addr['county'] ?? $addr['district'] ?? null,
                $addr['city'] ?? $addr['state'] ?? null,
            ]);

            if ($parts !== []) {
                return Str::limit(implode(', ', array_unique($parts)), 250, '');
            }

            $display = $response->json('display_name');

            return is_string($display) ? Str::limit($display, 250, '') : null;
        } catch (Throwable) {
            return null;
        }
    }
}
