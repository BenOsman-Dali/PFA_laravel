<?php

namespace App\GraphQL\Mutations;

use App\Models\Note;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;
use Illuminate\Support\Facades\Log; // Optional for debugging

class UpsertNote
{
    /**
     * Resolve the mutation.
     *
     * @param  mixed  $root
     * @param  array<string, mixed>  $args
     * @param  \Nuwave\Lighthouse\Support\Contracts\GraphQLContext  $context
     * @param  \GraphQL\Type\Definition\ResolveInfo  $resolveInfo
     * @return \App\Models\Note
     */
    public function resolve($root, array $args, GraphQLContext $context, ResolveInfo $resolveInfo): Note
    {
        $input = $args['input'];
        $matricule = $input['matricule'];
        $annee = $input['annee'];
        $trimestre = $input['trimestre'];
        $noteTrimestre = $input['note_trimestre'];

        // Détermine le nom de la colonne de note basé sur le trimestre
        $noteColumn = 'noteAnnTr' . $trimestre; // e.g., noteAnnTr1, noteAnnTr2

        // Utilise firstOrNew pour obtenir l'instance existante ou en créer une nouvelle
        // sans la sauvegarder immédiatement.
        $note = Note::firstOrNew(
            [
                'matricule' => $matricule,
                'annee' => $annee,
            ]
            // Les valeurs par défaut définies dans le modèle seront appliquées ici
            // si c'est une nouvelle instance.
        );

        // Met à jour la note pour le trimestre spécifique
        $note->{$noteColumn} = $noteTrimestre;

        // ---- Logique pour la colonne 'note' (À ADAPTER) ----
        // Exemple : Calculer la moyenne des notes trimestrielles renseignées
        $notesTrimestres = [
            $note->noteAnnTr1,
            $note->noteAnnTr2,
            $note->noteAnnTr3,
            $note->noteAnnTr4,
        ];
        // Filtre les notes non nulles ou non zéro (selon votre logique de valeur par défaut)
        $notesValides = array_filter($notesTrimestres, function($val) {
            // Adaptez cette condition si vous utilisez null comme défaut
            // Note: Utiliser 0.0 comme défaut peut rendre ce filtre délicat si 0 est une note valide.
            // Préférer null comme défaut pourrait être plus clair.
            return $val !== null && $val != 0.0; 
        });

        if (count($notesValides) > 0) {
            $note->note = array_sum($notesValides) / count($notesValides);
        } else {
             // Si aucune note valide n'est présente (soit c'est la première note, soit toutes sont à 0.0/null)
            // Si la note actuelle ajoutée est valide, elle devient la note globale.
             if ($noteTrimestre != 0.0 && $noteTrimestre !== null) {
                 $note->note = $noteTrimestre;
             } else {
                 $note->note = 0.0; // Ou null si aucune note n'est encore entrée et la note actuelle est 0/null
             }
        }
        // ---- Fin de la logique pour la colonne 'note' ----


        // Sauvegarde l'enregistrement (crée ou met à jour)
        $note->save();

        // Optionnel: Log pour débogage
        // Log::info("Note upserted/created: ", $note->toArray());

        // Retourne l'objet Note sauvegardé
        return $note;
    }
} 