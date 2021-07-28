<?php
namespace App\Http\Controllers\Api\Admin\V1;

use App\Http\Requests\V1\LoginRequest;
use App\Http\Requests\V1\RegisterRequest;
use App\Services\PassportTokenService;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController {

    public function login(LoginRequest $request,PassportTokenService $passportTokenService){
        $data=$request->validated();
        $user=User::where('email',$data['email'])->first();

        if (is_null($user)){
            return response()->json(['msg'=>'Пользователь с текущим email не существует!'],422);
        }

        if (!Hash::check($data['password'], $user->password)) {
            return response()->json([
                'msg' => 'Не верный пароль!'
            ], 422);
        }

        $token=$passportTokenService->createToken([
            'email'=>$data['email'],
            'password'=>$data['password']
        ]);

        return response()->json(['token'=>$token],201);
    }

    public function register(RegisterRequest $request,PassportTokenService $passportTokenService){
        $data=$request->validated();
        $user=User::where('email',$data['email'])->first();

        if (!is_null($user)){
            return response()->json(['msg'=>'Пользователь с текущим email уже существует!'],406);
        }

        User::create([
            'name'=>$data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password'])
        ]);

        $token=$passportTokenService->createToken([
            'email'=>$data['email'],
            'password'=>$data['password']
        ]);

        return response()->json(['token'=>$token],201);
    }

    public function logout(Request $request){
        $user=$request->user();
        foreach ($user->tokens as $token) {
            $token->delete();
        }
        return response()->json([],200);
    }
}

?>