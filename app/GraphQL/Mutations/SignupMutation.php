<?php 

namespace App\GraphQL\Mutations;

use App\Models\User;
use App\Models\IdTagent; // Import the IdTagent model
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use App\Exceptions\CustomException;

class SignupMutation
{
    public function __invoke($root, array $args)
    {
        // Validate email uniqueness
        if (User::where('email', $args['email'])->exists()) {
            throw new \Exception('Email already exists.');
        }

        // Validate matricule uniqueness
        if (User::where('matricule', $args['matricule'])->exists()) {
            throw new \Exception('Matricule already exists.');
        }

        // Check if the matricule exists in the Oracle table
        $agent = IdTagent::where('IDT_MATAG', $args['matricule'])->first();
        if (!$agent) {
            throw new \Exception('Matricule does not exist in the agent records.');
            
        }
        /*throw new \Exception(
            json_encode($agent)
         );*/

        // Create the user with data from the agent record
        // Fetch UFA label from GRH_OCT.UFA using the agent's UFA code
$ufaLabel = \DB::connection('oracle')
->table('GRH_OCT.UFA')
->where('CODE_UFA', $agent->ufa)  // <- the UFA code from agent record
->value('LIB_UFA');

// Now create user with department set as UFA
$user = User::create([
'nom' => $agent->idt_nomag,
'prenom' => $agent->idt_prnag,
'email' => $args['email'],
'password' => Hash::make($args['password']),
'matricule' => $args['matricule'],
'department' => $ufaLabel,  // ✅ Set the UFA label as department
]);


        // Generate an access token
        $tokenResult = $user->createToken('Personal Access Token');
        $token = $tokenResult->accessToken;
        $expiresIn = $tokenResult->token->expires_at->getTimestamp();

        return [
            'access_token' => $token,
            'token_type' => 'Bearer',
            'expires_in' => $expiresIn,
            'user' => $user,
        ];
    }
}