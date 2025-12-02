<?php

namespace App\Services;

use \RouterOS\Client;
use \RouterOS\Query;
use Illuminate\Support\Facades\Log;
use RouterOS\Exceptions\ConnectException;
use RouterOS\Exceptions\StreamException;

class MikrotikService
{
    protected Client $client;

    public function __construct()
    {
        $this->client = new Client([
            'host'      => config('services.mikrotik.host'),
            'user'      => config('services.mikrotik.user'),
            'pass'      => config('services.mikrotik.pass'),
            'port'      => config('services.mikrotik.port'),
            'attempts'  => 3,
            'delay'     => 2,
            'timeout'   => 20,
        ]);
    }

    public function handle($method, $params){ // for queueing only use this for submitPayment for the payment not to be interrupted
        $this->client = new Client([
            'host'      => $params->host,
            'user'      => $params->user,
            'pass'      => $params->pass,
            'port'      => $params->port,
            'attempts'  => 3,
            'delay'     => 2,
            'timeout'   => 20,
        ]);
        return $this->client->{$method}($params);
    }

    public function getAccounts() { //use to see all secret and their status

        $accountsQuery = new Query('/ppp/secret/print');
        $accounts = $this->client->query($accountsQuery)->read();

        $activeQuery = new Query('/ppp/active/print');
        $active = $this->client->query($activeQuery)->read();

        $activeMap = collect($active)->mapWithKeys(function ($item) {
            return [$item['name'] => $item['address'] ?? null];
        });

        $response = collect($accounts)->map(function ($account) use ($activeMap) {
            $name     = $account['name'] ?? '';
            $isActive = $activeMap->has($name);
            $address  = $activeMap->get($name);

            return (object) [
                'id'           => $account['.id'] ?? null,
                'name'         => $name,
                'password'     => $account['password'] ?? null,
                'address'      => $address ?? null,
                'profile'      => $account['profile'] ?? null,
                'status'       => $isActive ? 'Active' : 'Offline',
                'last_log_out' => $account['last-logged-out'] ?? null,
            ];
        });

        return $response;
    }

    public function getAccount($id) {
        $query = (new Query('/ppp/secret/print'))->where('.id', $id);
        $response = $this->client->query($query)->read();
        return (object) [
            'id'           => $response[0]['.id'] ?? null,
            'name'         => $response[0]['name'] ?? null,
            'password'     => $response[0]['password'] ?? null,
            'profile'      => $response[0]['profile'] ?? null,
        ];
    }

    public function setProfile($params) { //can be use directly and queue if use in submitPayment
        $query = (new Query('/ppp/secret/print'))->where('password', $params->password);
        $result = $this->client->query($query)->read();
        if (count($result) === 0) {
            return response()->json(['error' => 'User not found']);
        }
        $secretId = $result[0]['.id'];
        $username = $result[0]['name'];
        $setQuery = (new Query('/ppp/secret/set'))->equal('.id', $secretId)->equal('profile', $params->profile);
        $response = $this->client->query($setQuery)->read();
        $response = removeActive($username);
        return $response;
    }

    public function getProfiles(){
        $query = (new Query('/ppp/profile/print'));
        $results = $this->client->query($query)->read();
        
        $response = [];
        
        foreach ($results as $result) {
            $response[] = (object)[
                'id'     =>  $result['.id'],
                'name'  =>  $result['name']
            ];
        }
        return $response;
    }

    public function getProfile($password){
        $query = (new Query('/ppp/secret/print'))->where('password', $password);
        $result = $this->client->query($query)->read();
        $response = (object) [
            'id' => $result[0]['.id'],
            'profile' => $result[0]['profile']
        ];

        return $response;
    }

    public function getStatus($password){

        $getAccount = (new Query('/ppp/secret/print'))->where('password', $password);
        $account = $this->client->query($getAccount)->read();
        $query = (new Query('/ppp/active/print'))->where('name', $account[0]['name']);
        $response = $this->client->query($query)->read() ? 'Active' : 'Offline';
        return $response;
    }

    public function createSecret($params){
        $query = (new Query('/ppp/secret/add'))
            ->equal('name', $params->name)
            ->equal('password', $params->password)
            ->equal('service', 'pppoe')
            ->equal('profile', $params->profile);

        $response = $this->client->query($query)->read();
        return $response;
    }

    public function updateSecret($params){
        $query = (new Query('/ppp/secret/set'))->equal('.id', $params->mikrotik_id)->equal('profile', $params->mikrotik_profile)->equal('password', $params->mikrotik_password)->equal('name', $params->mikrotik_name);
        $response = $this->client->query($query)->read();
        return $response;
    }

    public function removeActive($username){
        $query = (new Query('/ppp/active/print'))->where('name', $username);
        $result = $this->client->query($query)->read();

        if (count($result) === 0) {
            return false; // No active session found
        }

        // Get the .id of the active session
        $id = $result[0]['.id'];

        // Remove the active session
        $removeQuery = (new Query('/ppp/active/remove'))->equal('.id', $id);
        $this->client->query($removeQuery)->read();

        return true;
    }


    // currently not in use

    public function getSecrets(){ // use to choose
        $query = new Query('/ppp/secret/print');
        $secrets = $this->client->query($query)->read();

        $response = [];
            
            foreach ($secrets as $secret) {
                $response[] = (object)[
                    'id'           => $secret['.id'] ?? null,
                    'name'         => $secret['name'] ?? null,
                    'password'     => $secret['password'] ?? null,
                    'profile'      => $secret['profile'] ?? null,
                    'last_log_out' => $secret['last-logged-out'] ?? null,
                ];
            }
        return $response;
    }

    //get is test
    public function get(){
        $query = new Query('/ppp/secret/print');
        $response = $this->client->query($query)->read();
        return $response;
    }

}
