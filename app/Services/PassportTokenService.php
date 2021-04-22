<?php
namespace App\Services;
use DB;
use Request;
/**
 * Class PassportTokenService
 * @package App\Services
 */
class PassportTokenService {

    /**
     * @param array $userInfo
     * @return mixed
     */
    public function createToken(array $userInfo){
        $client = DB::table('oauth_clients')
            ->where('password_client', true)
            ->first();

        $data = [
            'grant_type' => 'password',
            'client_id' => $client->id,
            'client_secret' => $client->secret,
            'username' => $userInfo['email'],
            'password' => $userInfo['password'],
        ];

        $request = Request::create('/oauth/token', 'POST', $data);
        $response = app()->handle($request);
        $data = json_decode($response->getContent());
        $token=$data->token_type.' '.$data->access_token;
        return $token;
    }

}

?>