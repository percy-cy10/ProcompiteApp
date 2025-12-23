<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\Request;

class EvaluacionController extends BaseController
{
    public function index() { return $this->success([]); }
    public function store(Request $req) { return $this->success([]); }
    public function show($id) { return $this->success([]); }
    public function update(Request $req, $id) { return $this->success([]); }
    public function destroy($id) { return $this->success([]); }

    public function pendientes() { return $this->success([]); }
    public function planesAsignados() { return $this->success([]); }
}
