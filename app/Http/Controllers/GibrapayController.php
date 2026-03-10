<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class GibrapayController extends Controller
{
    protected $baseUrl = 'https://gibrapay.online/v1';

    protected function makeRequest($method, $endpoint, $data = [], $headers = [])
    {
        $defaultHeaders = [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json'
        ];

        $headers = array_merge($defaultHeaders, $headers);
        
        try {
            $response = Http::withHeaders($headers)
                ->$method("{$this->baseUrl}{$endpoint}", $data);
            
            return $response->json();
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
        }
    }
}