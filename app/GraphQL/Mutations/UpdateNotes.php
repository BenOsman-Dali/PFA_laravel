<?php

namespace App\GraphQL\Mutations;

use App\Models\Note;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Arr;

class UpdateNotes
{
    /**
     * Resolve the mutation.
     *
     * @param  mixed  $root
     * @param  array<string, mixed>  $args
     * @param  \Nuwave\Lighthouse\Support\Contracts\GraphQLContext  $context
     * @param  \GraphQL\Type\Definition\ResolveInfo  $resolveInfo
     * @return \App\Models\Note|null
     */
    public function resolve($root, array $args, GraphQLContext $context, ResolveInfo $resolveInfo): ?Note
    {
        $input = $args['input'];
        $matricule = $input['matricule'];
        $annee = $input['annee'];

        try {
            $note = Note::where('matricule', $matricule)
                        ->where('annee', $annee)
                        ->firstOrFail();

            // Champs de note pouvant être mis à jour
            $noteFields = ['note', 'noteAnnTr1', 'noteAnnTr2', 'noteAnnTr3', 'noteAnnTr4'];
            $updateData = [];

            // Prépare les données de mise à jour uniquement pour les champs fournis dans l'input
            foreach ($noteFields as $field) {
                if (Arr::has($input, $field)) {
                    // Vérifie si la valeur fournie est différente de null avant de l'ajouter
                    // Cela évite d'écraser une valeur existante avec null si le champ est optionnel dans l'input
                    // et que le client ne le fournit pas.
                    // Si vous voulez explicitement permettre de mettre un champ à null, retirez cette vérification.
                    if ($input[$field] !== null) {
                         $updateData[$field] = $input[$field];
                    }
                    // Si vous voulez permettre de définir explicitement à null:
                    // $updateData[$field] = $input[$field];
                }
            }

            // Applique les mises à jour s'il y a des données à mettre à jour
            if (!empty($updateData)) {
                $note->fill($updateData);
            }

            // ---- SUPPRESSION DE LA LOGIQUE DE RECALCUL ----
            // La note globale est mise à jour uniquement si elle est fournie dans l'input.
            // ---- FIN DE LA SUPPRESSION ----

            // Sauvegarde les modifications uniquement s'il y a eu des changements
            if ($note->isDirty()) {
                 $note->save();
            }

            return $note;

        } catch (ModelNotFoundException $e) {
            return null;
        }
    }
} 