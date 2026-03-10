<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;

class TransactionController extends GibrapayController
{
    public function transfer(Request $request)
    {
        $request->validate([
            'wallet_id' => 'required',
            'amount' => 'required|numeric',
            'phone_number' => 'required|regex:/^(84|85|86|87)\d{7}$/',
            'api_key' => 'required'
        ]);

        return $this->makeRequest('post', '/transfer', [
            'wallet_id' => $request->wallet_id,
            'amount' => $request->amount,
            'number_phone' => $request->phone_number
        ], [
            'API-Key' => $request->api_key
        ]);
    }

    public function withdraw(Request $request)
    {
        $request->validate([
            'wallet_id' => 'required',
            'amount' => 'required|numeric',
            'phone_number' => 'required|regex:/^(84|85|86|87)\d{7}$/',
            'api_key' => 'required'
        ]);

        return $this->makeRequest('post', '/withdraw', [
            'wallet_id' => $request->wallet_id,
            'amount' => $request->amount,
            'number_phone' => $request->phone_number
        ], [
            'API-Key' => $request->api_key
        ]);
    }

    public function getTransactions($walletId, Request $request)
    {
        return $this->makeRequest('get', "/transactions/{$walletId}", [], [
            'API-Key' => $request->header('API-Key')
        ]);
    }
}