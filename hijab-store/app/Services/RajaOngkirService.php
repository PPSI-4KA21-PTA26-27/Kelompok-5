<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class RajaOngkirService
{
    protected $apiKey;
    protected $baseUrl;
    protected $originCity;

    public function __construct()
    {
        $this->apiKey     = env('RAJAONGKIR_API_KEY');
        $this->baseUrl    = rtrim(env('RAJAONGKIR_BASE_URL', 'https://rajaongkir.komerce.id/api/v1'), '/');
        $this->originCity = env('RAJAONGKIR_ORIGIN_CITY', 155); // 155 = Jakarta Utara
    }

    /**
     * Ambil Data Seluruh Provinsi (Komerce RajaOngkir API V1)
     */
    public function getProvinces()
    {
        if (empty($this->apiKey)) {
            return config('rajaongkir_data.provinces', []);
        }

        // Hanya cache jika API berhasil mengembalikan data valid
        $cached = Cache::get('rajaongkir_provinces_v1');
        if (!empty($cached)) {
            return $cached;
        }

        try {
            $response = Http::withHeaders(['key' => $this->apiKey])
                ->timeout(8)
                ->withoutVerifying()
                ->get("{$this->baseUrl}/destination/province");

            if ($response->successful()) {
                $data = $response->json('data') ?? $response->json('rajaongkir.results') ?? [];

                if (!empty($data)) {
                    // Normalisasi key agar kompatibel dengan view (province_id & province)
                    $normalized = array_map(function ($item) {
                        return [
                            'province_id' => (string) ($item['id'] ?? $item['province_id'] ?? ''),
                            'province'    => $item['name'] ?? $item['province'] ?? '',
                        ];
                    }, $data);

                    Cache::put('rajaongkir_provinces_v1', $normalized, 86400);
                    return $normalized;
                }
            }

            Log::error('RajaOngkir Provinces API Error: ' . $response->body());
        } catch (\Exception $e) {
            Log::warning('RajaOngkir Provinces Exception: ' . $e->getMessage());
        }

        return config('rajaongkir_data.provinces', []);
    }

    /**
     * Ambil Data Kota/Kabupaten Berdasarkan ID Provinsi
     */
    public function getCities($provinceId)
    {
        $cacheKey = 'rajaongkir_cities_v1_' . $provinceId;
        $cached = Cache::get($cacheKey);
        if (!empty($cached)) {
            return $cached;
        }

        if (!empty($this->apiKey)) {
            try {
                $response = Http::withHeaders(['key' => $this->apiKey])
                    ->timeout(8)
                    ->withoutVerifying()
                    ->get("{$this->baseUrl}/destination/city/{$provinceId}");

                if ($response->successful()) {
                    $data = $response->json('data') ?? $response->json('rajaongkir.results') ?? [];

                    if (!empty($data)) {
                        // Normalisasi key agar kompatibel dengan view (city_id, type, city_name)
                        $normalized = array_map(function ($item) {
                            return [
                                'city_id'   => (string) ($item['id'] ?? $item['city_id'] ?? ''),
                                'type'      => $item['type'] ?? '',
                                'city_name' => $item['name'] ?? $item['city_name'] ?? '',
                            ];
                        }, $data);

                        Cache::put($cacheKey, $normalized, 86400);
                        return $normalized;
                    }
                }

                Log::error('RajaOngkir Cities API Error: ' . $response->body());
            } catch (\Exception $e) {
                Log::warning('RajaOngkir Cities Exception: ' . $e->getMessage());
            }
        }

        $allCities = config('rajaongkir_data.cities', []);
        return $allCities[$provinceId] ?? [];
    }

    /**
     * Hitung Ongkir Real-Time (Komerce RajaOngkir API V1)
     */
    public function getShippingCost($destinationCityId, $weightGram, $courier)
    {
        $weight = max(1, (int) $weightGram);
        $courierCode = strtolower(trim($courier));

        if (!empty($this->apiKey)) {
            try {
                $response = Http::asForm()
                    ->withHeaders(['key' => $this->apiKey])
                    ->timeout(10)
                    ->withoutVerifying()
                    ->post("{$this->baseUrl}/calculate/domestic-cost", [
                        'origin'      => $this->originCity,
                        'destination' => $destinationCityId,
                        'weight'      => $weight,
                        'courier'     => $courierCode,
                    ]);

                if ($response->successful()) {
                    $results = $response->json('data') ?? [];

                    if (!empty($results)) {
                        // Normalisasi format layanan agar cocok dengan struktur cost[0]['value'] di checkout.blade.php
                        return array_map(function ($item) {
                            return [
                                'service'     => $item['service'] ?? 'REG',
                                'description' => $item['description'] ?? 'Layanan Pengiriman',
                                'cost'        => [
                                    [
                                        'value' => (int) ($item['cost'] ?? 0),
                                        'etd'   => str_replace([' HARI', ' hari', 'Hari'], '', $item['etd'] ?? '2-3'),
                                        'note'  => $item['note'] ?? '',
                                    ]
                                ]
                            ];
                        }, $results);
                    }
                }

                Log::error('RajaOngkir Cost API Error: ' . $response->body());
            } catch (\Exception $e) {
                Log::warning('RajaOngkir Cost Exception: ' . $e->getMessage());
            }
        }

        // Fallback tarif realistis berdasarkan jarak zona (bukan flat 12.000) jika API offline
        return $this->calculateZoneFallback((int) $destinationCityId, $weight, $courierCode);
    }

    /**
     * Fallback Tarif Dinamis Berdasarkan Zona Wilayah (Asal Jakarta)
     */
    protected function calculateZoneFallback(int $destinationCityId, int $weightGram, string $courier): array
    {
        $weightKg = max(1, (int) ceil($weightGram / 1000));

        // Estimasi tarif dasar per kg dari Jakarta berdasarkan rentang ID kota RajaOngkir
        $baseRatePerKg = match (true) {
            in_array($destinationCityId, [151, 152, 153, 154, 155, 54, 55, 78, 79, 114, 115, 455, 456]) => 10000, // Jabodetabek
            $destinationCityId >= 1 && $destinationCityId <= 500 && in_array($destinationCityId, [22, 23, 105, 106, 107, 108, 109]) => 13000, // Jawa Barat lainnya
            default => 28000, // Luar Pulau Jawa (termasuk Jambi, Sumatera, Kalimantan, Sulawesi)
        };

        if ($courier === 'pos') {
            $baseRatePerKg = (int) round($baseRatePerKg * 0.9);
        } elseif ($courier === 'tiki') {
            $baseRatePerKg = (int) round($baseRatePerKg * 1.05);
        }

        return [
            [
                'service'     => 'REG',
                'description' => 'Layanan Reguler',
                'cost'        => [
                    [
                        'value' => $baseRatePerKg * $weightKg,
                        'etd'   => $baseRatePerKg > 15000 ? '3-5' : '1-2',
                        'note'  => ''
                    ]
                ]
            ],
            [
                'service'     => ($courier === 'tiki') ? 'ONS' : 'YES',
                'description' => 'Layanan Kilat / Esok Sampai',
                'cost'        => [
                    [
                        'value' => (int) round($baseRatePerKg * 1.6) * $weightKg,
                        'etd'   => '1-2',
                        'note'  => ''
                    ]
                ]
            ]
        ];
    }
}