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

        // Check and populate missing position from Oracle
        if (empty($user->position)) {
            try {
                $matricule = $user->matricule;
                $idtAgent = IdTagent::where('IDT_MATAG', $matricule)->first();

                if ($idtAgent && $idtAgent->IDT_POS_CODE) {
                    $posteLabel = optional(DB::connection('oracle')
                        ->table('GRH_OCT.POSITION')
                        ->where('POS_CODE', $idtAgent->IDT_POS_CODE)
                        ->first())->pos_dsg;

                    if ($posteLabel) {
                        $user->position = $posteLabel;
                        $user->save();

                        // 🔁 Force reload user to get updated data
                        $user = User::with('modules')->find($user->id);
                    }
                }
            } catch (\Exception $e) {
                Log::error("Erreur lors de la récupération du poste depuis Oracle : " . $e->getMessage());
            }
        }

        $tokenResult = $user->createToken('Personal Access Token');
        $token = $tokenResult->accessToken;
        $expiresIn = $tokenResult->token->expires_at->getTimestamp();

        return [
            'access_token' => $token,
            'token_type' => 'Bearer',
            'expires_in' => $expiresIn,
            'user' => $user, // Already reloaded with 'modules'
        ];
    }
}
