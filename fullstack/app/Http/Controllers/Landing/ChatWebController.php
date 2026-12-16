<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Http\Requests\Landing\KirimChatWebRequest;
use App\Services\ChatWebService;
use Illuminate\Http\JsonResponse;

/** Menerima pesan widget chat web dan meneruskannya ke bot AI serta inbox CS (CB-01). */
class ChatWebController extends Controller
{
    /** Memproses satu pesan pengunjung dan mengembalikan balasan. */
    public function kirim(KirimChatWebRequest $request, ChatWebService $service): JsonResponse
    {
        return response()->json($service->proses($request->validated()));
    }
}
