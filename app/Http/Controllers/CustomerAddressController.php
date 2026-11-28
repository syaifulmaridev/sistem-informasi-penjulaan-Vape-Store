<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class CustomerAddressController extends Controller
{
    /**
     * Menampilkan halaman alamat pelanggan.
     */
    public function edit(Request $request): View
    {
        $customer = $request->user();

        abort_unless($customer, 401);

        $path = resource_path(
            'views/store/checkout/address-edit.blade.php'
        );

        abort_unless(
            file_exists($path),
            500,
            'File halaman alamat tidak ditemukan. Periksa nama dan lokasi file Blade.'
        );

        return view()->file($path, [
            'customer' => $customer,
        ]);
    }

    /**
     * Mengambil daftar provinsi.
     */
    public function provinces(): JsonResponse
    {
        return $this->wilayah('provinces.json');
    }

    /**
     * Mengambil kabupaten/kota berdasarkan kode provinsi.
     */
    public function regencies(string $provinceCode): JsonResponse
    {
        abort_unless(
            preg_match('/^\d{2}$/', $provinceCode) === 1,
            404,
            'Kode provinsi tidak valid.'
        );

        return $this->wilayah(
            "regencies/{$provinceCode}.json"
        );
    }

    /**
     * Mengambil kecamatan berdasarkan kode kabupaten/kota.
     */
    public function districts(string $regencyCode): JsonResponse
    {
        abort_unless(
            preg_match('/^\d{2}\.\d{2}$/', $regencyCode) === 1,
            404,
            'Kode kabupaten/kota tidak valid.'
        );

        return $this->wilayah(
            "districts/{$regencyCode}.json"
        );
    }

    /**
     * Mengambil kelurahan/desa berdasarkan kode kecamatan.
     */
    public function villages(string $districtCode): JsonResponse
    {
        abort_unless(
            preg_match('/^\d{2}\.\d{2}\.\d{2}$/', $districtCode) === 1,
            404,
            'Kode kecamatan tidak valid.'
        );

        return $this->wilayah(
            "villages/{$districtCode}.json"
        );
    }

    /**
     * Mengambil data wilayah dari wilayah.id dan menyimpannya di cache.
     */
    private function wilayah(string $endpoint): JsonResponse
    {
        $cacheKey = 'wilayah_indonesia_' . str_replace(
            '/',
            '_',
            $endpoint
        );

        $data = Cache::remember(
            $cacheKey,
            now()->addDay(),
            function () use ($endpoint) {
                $response = Http::acceptJson()
                    ->timeout(15)
                    ->get(
                        'https://wilayah.id/api/' . $endpoint
                    );

                $response->throw();

                $json = $response->json();

                if (!is_array($json) || !isset($json['data'])) {
                    throw new \RuntimeException(
                        'Respons API wilayah tidak memiliki data yang valid.'
                    );
                }

                return $json;
            }
        );

        return response()->json($data);
    }

    /**
     * Menyimpan alamat pengiriman pelanggan.
     *
     * province, regency, district, dan village yang dikirim
     * oleh formulir harus berupa NAMA wilayah, bukan kode wilayah.
     */
    
public function update(Request $request): RedirectResponse
{
    $validated = $request->validate([
        'recipient_name' => ['required', 'string', 'max:255'],
        'phone' => ['required', 'string', 'max:25'],
        'shipping_address' => ['required', 'string', 'max:2000'],

        'province' => ['required', 'string', 'max:100'],
        'regency' => ['required', 'string', 'max:100'],
        'district' => ['required', 'string', 'max:100'],
        'village' => ['required', 'string', 'max:100'],

        'address_note' => ['required', 'string', 'max:1000'],
        'latitude' => ['required', 'numeric', 'between:-90,90'],
        'longitude' => ['required', 'numeric', 'between:-180,180'],
    ]);

    $customer = $request->user();

    abort_unless($customer, 401);

    /*
     * Terjemahkan kode wilayah.id menjadi nama wilayah jika
     * formulir mengirim kode, atau pertahankan nama jika sudah benar.
     */
    $resolveRegion = function (
        string $value,
        string $endpoint,
        string $parentCode = ''
    ): array {
        $value = trim($value);

        $isCode = preg_match(
            '/^\d{2}(?:\.\d{2}){0,2}(?:\.\d{4})?$/',
            $value
        ) === 1;

        if (!$isCode) {
            return ['name' => $value, 'code' => null];
        }

        $url = match ($endpoint) {
            'provinces' => 'provinces.json',
            'regencies' => "regencies/{$parentCode}.json",
            'districts' => "districts/{$parentCode}.json",
            'villages' => "villages/{$parentCode}.json",
            default => throw new \RuntimeException(
                'Jenis wilayah tidak valid.'
            ),
        };

        $data = $this->wilayah($url)->getData(true)['data'] ?? [];

        foreach ($data as $item) {
            if ((string) ($item['code'] ?? '') === $value) {
                return [
                    'name' => trim($item['name']),
                    'code' => $value,
                ];
            }
        }

        throw \Illuminate\Validation\ValidationException::withMessages([
            $endpoint => 'Kode wilayah tidak ditemukan. Silakan pilih ulang alamat.',
        ]);
    };

    /*
     * Selesaikan wilayah dari tingkat terbesar ke terkecil.
     * Nama yang dikirim form juga diverifikasi terhadap daftar resmi.
     */
    $resolveByNameOrCode = function (
        string $value,
        string $endpoint,
        string $parentCode = ''
    ) use ($resolveRegion): array {
        $value = trim($value);

        $isCode = preg_match(
            '/^\d{2}(?:\.\d{2}){0,2}(?:\.\d{4})?$/',
            $value
        ) === 1;

        if ($isCode) {
            return $resolveRegion($value, $endpoint, $parentCode);
        }

        $url = match ($endpoint) {
            'provinces' => 'provinces.json',
            'regencies' => "regencies/{$parentCode}.json",
            'districts' => "districts/{$parentCode}.json",
            'villages' => "villages/{$parentCode}.json",
            default => throw new \RuntimeException(
                'Jenis wilayah tidak valid.'
            ),
        };

        $data = $this->wilayah($url)->getData(true)['data'] ?? [];

        foreach ($data as $item) {
            if (mb_strtolower(trim($item['name'] ?? '')) === mb_strtolower($value)) {
                return [
                    'name' => trim($item['name']),
                    'code' => $item['code'] ?? null,
                ];
            }
        }

        throw \Illuminate\Validation\ValidationException::withMessages([
            $endpoint => 'Nama wilayah tidak cocok dengan wilayah yang dipilih. Silakan pilih ulang.',
        ]);
    };

    $province = $resolveByNameOrCode($validated['province'], 'provinces');
    $regency = $resolveByNameOrCode(
        $validated['regency'],
        'regencies',
        (string) $province['code']
    );
    $district = $resolveByNameOrCode(
        $validated['district'],
        'districts',
        (string) $regency['code']
    );
    $village = $resolveByNameOrCode(
        $validated['village'],
        'villages',
        (string) $district['code']
    );

    $address = implode(', ', array_filter([
        trim($validated['address_note']),
        $village['name'],
        $district['name'],
        $regency['name'],
        $province['name'],
    ]));

    $customer->forceFill([
        'recipient_name' => trim($validated['recipient_name']),
        'phone' => trim($validated['phone']),
        'shipping_address' => $address,
        'province' => $province['name'],
        'regency' => $regency['name'],
        'district' => $district['name'],
        'village' => $village['name'],
        'address_note' => trim($validated['address_note']),
        'latitude' => $validated['latitude'],
        'longitude' => $validated['longitude'],
        'has_shipping_address' => true,
    ])->save();

    return redirect()
        ->route('checkout.index')
        ->with(
            'success',
            'Alamat pengiriman berhasil disimpan. Silakan lanjutkan checkout.'
        );
}

}