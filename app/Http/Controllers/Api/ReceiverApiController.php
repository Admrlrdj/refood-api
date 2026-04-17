<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Receiver;
use Illuminate\Http\Request;

class ReceiverApiController extends Controller
{
    public function getCapacityChart(Request $request)
    {
        // Interaktivitas: Filter limit data
        $limit = $request->query('limit', 5);

        $query = Receiver::orderBy('capacity', 'desc');

        if ($limit !== 'all') {
            $query->limit((int)$limit);
        }

        $receivers = $query->get();

        return response()->json([
            'labels' => $receivers->pluck('organization_name'),
            'data' => $receivers->pluck('capacity'),
        ]);
    }

    public function index()
    {
        $receivers = Receiver::all();
        return response()->json([
            'success' => true,
            'message' => 'Daftar semua panti asuhan berhasil diambil',
            'data'    => $receivers
        ], 200);
    }
}
