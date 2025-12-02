<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class TicketService
{
    protected $basebaseUrl;
    protected $apiKey;

    public function __construct($subdomain){
        $this->baseUrl = "https://$subdomain.kazibufastnet.com/api";
        $this->apiKey = config('services.ticket.api_key');
    }

    public function sendPicture($picture, $id){
        $response = Http::withHeaders([
            'X-API-KEY' => $this->apiKey,
        ])->attach('picture',file_get_contents($picture),$picture->getClientOriginalName())->post("{$this->baseUrl}/ticket/$id");

        return $response->json();
    }

}
