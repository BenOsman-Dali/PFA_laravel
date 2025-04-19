<?php

namespace App\GraphQL\Mutations;

use App\Models\User;
use App\Models\IdTagent;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class LoginMutation
{
    public function __invoke($root, array $args)
    {
        Log::info('Login attempt:', [
            'email' => $args['email'],
            'password' => $args['password'],
        ]);

        $user = User::where('EMAIL', $args['email'])->first();

        Log::info('User found:', $user ? $user->toArray() : ['message' => 'No user found']);

        if (!$user) {
            Log::error('User not found for email:', ['email' => $args['email']]);
            throw new \Exception('Invalid credentials.');
        }

        Log::info('Hashed password from database:', ['hashed_password' => $user->getAuthPassword()]);

        if (!Hash::check($args['password'], $user->getAuthPassword())) {
            Log::error('Password check failed:', [
                'input_password' => $args['password'],
                'hashed_password' => $user->getAuthPassword(),
            ]);
            throw new \Exception('Invalid credentials.');
        }

        // Check if user.position is null
        if (empty($user->position)) {
            $matricule = $user->matricule;
            $idtAgent = IdTagent::where('IDT_MATAG', $matricule)->first();

            if ($idtAgent) {
                $posCode = $idtAgent->IDT_POS_CODE;
                $posLabel = DB::connection('oracle')
                    ->table('GRH_OCT.POSITION')
                    ->where('POS_CODE', $posCode)
                    ->value('POS_DSG');

                if ($posLabel) {
                    $user->position = $posLabel;
                    $user->save();
                }
            }
        }

        $tokenResult = $user->createToken('Personal Access Token');
        $token = $tokenResult->accessToken;
        $expiresIn = $tokenResult->token->expires_at->getTimestamp();

        return [
            'access_token' => $token,
            'token_type' => 'Bearer',
            'expires_in' => $expiresIn,
            'user' => $user->load('modules'),
        ];
    }
}