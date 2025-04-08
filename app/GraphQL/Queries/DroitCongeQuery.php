<?php

namespace App\GraphQL\Queries;

use App\Models\DroitConge;
use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Query;

class DroitCongeQuery extends Query
{
    protected $attributes = [
        'name' => 'droitConge',
        'description' => 'Fetch DroitConge records by IDT_MATAG',
    ];

    public function type(): Type
    {
        // Ensure you are using the type defined in your schema; if not, return Type::listOf(Type::string()) instead
        return Type::listOf(\App\GraphQL\Types\DroitConge::class);
    }

    public function args(): array
    {
        return [
            'idt_matag' => [
                'name' => 'idt_matag',
                'type' => Type::string(),
                'description' => 'The matricule to filter DroitConge records',
                'rules' => ['required'], // Optional validation rules
            ],
        ];
    }

    public function resolve($root, $args)
    {
        return DroitConge::where('IDT_MATAG', $args['idt_matag'])->get();
    }
}