<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DocumentoController extends Controller
{
    public function index()
    {
        return response()->json([
            'message' => 'Documentos OK'
        ]);
    }
}
