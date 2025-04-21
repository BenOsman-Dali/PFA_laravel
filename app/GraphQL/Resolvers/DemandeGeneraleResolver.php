<?php

namespace App\GraphQL\Resolvers;

use App\Models\DemandeGenerale;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Carbon;
use Nuwave\Lighthouse\Execution\Upload\HandlesFileUploads;
use GraphQL\Type\Definition\ResolveInfo;
use Illuminate\Http\UploadedFile;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class DemandeGeneraleResolver
{
    use HandlesFileUploads;

    // 🔍 Affiche toutes les demandes
    public function resolveAll(): \Illuminate\Database\Eloquent\Collection
    {
        return DemandeGenerale::all();
    }

    // 🔍 Affiche par matricule
    public function resolveByMatricule($rootValue, array $args)
    {
        return DemandeGenerale::where('matricule', $args['matricule'])->get();
    }

    // ➕ Crée une nouvelle demande générale
    public function create($rootValue, array $args)
    {
        return DemandeGenerale::create([
            'nom' => $args['nom'],
            'prenom' => $args['prenom'],
            'matricule' => $args['matricule'],
            'type' => $args['type'],
            'department' => $args['department'],
            'fonction' => $args['fonction'],
            'status' => "0",
            'date_soumission' => now(),
            'date_traitement' => null,
            'document' => null,
        ]);
    }

    // ✅ Met à jour le status + ajoute le document
    public function update($rootValue, array $args)
    {
        $demande = DemandeGenerale::findOrFail($args['id']);
    
        if (isset($args['document']) && $args['document'] instanceof UploadedFile) {
            $file = $args['document'];
            $extension = $file->getClientOriginalExtension();
            $filename = 'demande_' . $demande->id . '.' . $extension;
    
            $file->storeAs('demande_generale', $filename, 'public');
            $demande->document = $filename;
        }
    
        $demande->status = $args['status'];
        $demande->date_traitement = now();
        $demande->save();
    
        return $demande;
    }
    
}
