<?php

namespace App\Validators;

use Illuminate\Support\Facades\Validator;

class TaskValidator
{
   public static function validate(array $data): array
    {
        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in_progress,completed'
        ];

        return Validator::make($data, $rules)->validate();
    }

    public static function validateUpdate(array $data): array
    {
        $rules = [
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:pending,in_progress,completed'
        ];

        return Validator::make($data, $rules)->validate();
    }
}