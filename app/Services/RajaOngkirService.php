<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class RajaOngkirService
{
    private function baseUrl(): string
    {
        return rtrim(
            (string) config(
                'services.rajaongkir.base_url',
                'https://rajaongkir.komerce.id/api/v1'
            ),
            '/'
        );
    }

    private function apiKey(): string
    {
        $key = config('services.rajaongkir.api_key');

        if (!is_string($key) || trim($key) === '') {
            throw new RuntimeException(
                'API key RajaOngkir belum dikonfigurasi.'
            );
        }

        return trim($key);
    }

    /**
     * Membuat HTTP client untuk RajaOngkir/Komerce.
     */
    private function client()
    {
        return Http::withHeaders([
            'key' => $this->apiKey(),
        ])->acceptJson()->timeout(20);
    }

    /**
     * Normalisasi nama wilayah agar pencocokan tidak sensitif
     * terhadap kapitalisasi, spasi, dan awalan Kabupaten/Kota.
     */
    private function normalize(string $value): string
    {
        $value = mb_strtoupper(trim($value), 'UTF-8');

        $value = preg_replace(
            '/^(KABUPATEN ADMINISTRASI|KABUPATEN|KOTA ADMINISTRASI|KOTA)\s+/u',
            '',
            $value
        ) ?? $value;

        return preg_replace('/\s+/u', ' ', trim($value)) ?? trim($value);
    }

    /**
     * Mencari tujuan domestik berdasarkan kata kunci.
     *
     * HTTP 404 berarti hasil pencarian tidak ditemukan sehingga
     * pemanggil dapat mencoba kata kunci wilayah lainnya.
     */
    public function searchDestinations(string $keyword): array
    {
        $keyword = trim($keyword);

        if ($keyword === '') {
            return [];
        }

        $response = $this->client()->get(
            $this->baseUrl() . '/destination/domestic-destination',
            [
                'search' => $keyword,
                'limit' => 10,
                'offset' => 0,
            ]
        );

        if ($response->status() === 404) {
            return [];
        }

        $response->throw();

        $json = $response->json();

        if (!is_array($json)) {
            throw new RuntimeException(
                'Format respons pencarian wilayah RajaOngkir tidak valid.'
            );
        }

        $data = $json['data'] ?? [];

        if ($data === null) {
            return [];
        }

        if (!is_array($data)) {
            throw new RuntimeException(
                'Data tujuan RajaOngkir memiliki format yang tidak valid.'
            );
        }

        return $data;
    }

    /**
     * Menemukan ID tujuan RajaOngkir berdasarkan nama provinsi,
     * kabupaten/kota, kecamatan, dan kelurahan/desa.
     *
     * Nama wilayah dari wilayah.id bukan ID tujuan Komerce.
     */
    public function resolveDestination(
        string $province,
        string $regency,
        string $district,
        string $village
    ): array {
        $expected = [
            'province_name' => $this->normalize($province),
            'city_name' => $this->normalize($regency),
            'district_name' => $this->normalize($district),
            'subdistrict_name' => $this->normalize($village),
        ];

        // Cari dari wilayah paling spesifik ke wilayah induknya.
        $keywords = array_values(array_unique(array_filter([
            trim($village),
            trim($district),
            trim($regency),
        ])));

        foreach ($keywords as $keyword) {
            $destinations = $this->searchDestinations($keyword);

            foreach ($destinations as $destination) {
                if (!is_array($destination)) {
                    continue;
                }

                $matched = true;

                foreach ($expected as $field => $expectedValue) {
                    $actualValue = $this->normalize(
                        (string) ($destination[$field] ?? '')
                    );

                    if (
                        $actualValue === '' ||
                        $actualValue !== $expectedValue
                    ) {
                        $matched = false;
                        break;
                    }
                }

                if (
                    $matched &&
                    isset($destination['id']) &&
                    is_numeric($destination['id']) &&
                    (int) $destination['id'] > 0
                ) {
                    return $destination;
                }
            }
        }

        throw new RuntimeException(
            'Wilayah tujuan tidak ditemukan di RajaOngkir. '
            . 'Periksa nama provinsi, kabupaten/kota, kecamatan, dan kelurahan.'
        );
    }

    /**
     * Menghitung ongkir domestik untuk satu kurir.
     * Berat menggunakan gram.
     */
    public function calculateDomesticCost(
        int $origin,
        int $destination,
        int $weight,
        string $courier
    ): array {
        if ($origin < 1 || $destination < 1 || $weight < 1) {
            throw new RuntimeException(
                'ID asal, ID tujuan, dan berat harus lebih dari nol.'
            );
        }

        $courier = strtolower(trim($courier));

        if (!preg_match('/^[a-z0-9]+$/', $courier)) {
            throw new RuntimeException('Kode kurir tidak valid.');
        }

        $response = $this->client()
            ->asForm()
            ->post(
                $this->baseUrl() . '/calculate/domestic-cost',
                [
                    'origin' => $origin,
                    'destination' => $destination,
                    'weight' => $weight,
                    'courier' => $courier,
                    'price' => 'lowest',
                ]
            );

        $response->throw();

        $json = $response->json();

        if (
            !is_array($json) ||
            !is_array($json['data'] ?? null)
        ) {
            throw new RuntimeException(
                'Format respons tarif RajaOngkir tidak valid.'
            );
        }

        return $json['data'];
    }

    /**
     * Mengambil pilihan ongkir dari seluruh kurir yang dikonfigurasi.
     */
    public function getShippingOptions(
        int $destination,
        int $weight
    ): array {
        $origin = (int) config('services.rajaongkir.origin_id');

        if ($origin < 1) {
            throw new RuntimeException(
                'ID asal RajaOngkir belum dikonfigurasi.'
            );
        }

        if ($destination < 1 || $weight < 1) {
            throw new RuntimeException(
                'ID tujuan dan berat harus lebih dari nol.'
            );
        }

        $configuredCouriers = (string) config(
            'services.rajaongkir.couriers',
            'jne:jnt:sicepat:pos:tiki'
        );

        $couriers = array_values(array_unique(array_filter(
            array_map('trim', explode(':', $configuredCouriers))
        )));

        $options = [];

        foreach ($couriers as $courier) {
            try {
                $results = $this->calculateDomesticCost(
                    $origin,
                    $destination,
                    $weight,
                    $courier
                );

                foreach ($results as $result) {
                    if (!is_array($result)) {
                        continue;
                    }

                    $cost = $result['cost'] ?? null;
                    $service = $result['service'] ?? null;

                    if (
                        !is_numeric($cost) ||
                        (float) $cost < 0 ||
                        !is_string($service) ||
                        trim($service) === ''
                    ) {
                        continue;
                    }

                    $options[] = [
                        'courier_code' => strtolower(
                            (string) ($result['code'] ?? $courier)
                        ),
                        'courier_name' => (string) (
                            $result['name'] ?? strtoupper($courier)
                        ),
                        'service' => trim($service),
                        'description' => (string) (
                            $result['description'] ?? ''
                        ),
                        'cost' => (int) $cost,
                        'etd' => (string) ($result['etd'] ?? ''),
                    ];
                }
            } catch (\Throwable $exception) {
                // Kegagalan satu kurir tidak menghentikan kurir lainnya.
                report($exception);
            }
        }

        return $options;
    }
}