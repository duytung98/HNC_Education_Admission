<?php

namespace App\Http\Controllers;

use App\Models\TruongTHPT;
use Illuminate\Support\Facades\Log;

class TruongTHPTController extends Controller
{
    public function getTruongTHPT($maTinh, $maXa)
    {
        try {
            $data = TruongTHPT::select(
                'id',
                'MaTruong as ma',
                'MaTruong as maTruong',
                'TenTruong as tenTruong',
                'DiaChi as diaChi',
                'KhuVuc as khuVuc'
            )
                ->where('MaTinh', $maTinh)
                ->where('MaXa', 'like', $maXa . '%')
                ->orderByRaw('LENGTH(MaXa) ASC')
                ->orderBy('TenTruong', 'ASC')
                ->get()
                ->unique('tenTruong')
                ->values();

            return response()->json([
                'data' => $data,
            ]);
        } catch (\Throwable $th) {
            Log::error('Error fetching TruongTHPT: ' . $th->getMessage(), ['exception' => $th]);
            return response()->json(['error' => 'Đã xảy ra lỗi'], 500);
        }
    }
}
