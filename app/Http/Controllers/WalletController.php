<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;

class WalletController extends GibrapayController
{
    public function index(Request $request)
    {
        return $this->makeRequest('get', "/wallets?token={$request->token}");
    }

    public function show($id)
    {
        return $this->makeRequest('get', "/wallet/{$id}");
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'token' => 'required'
        ]);

        return $this->makeRequest('post', '/wallets/create', [
            'nome' => $request->name,
            'token' => $request->token
        ]);
    }
}