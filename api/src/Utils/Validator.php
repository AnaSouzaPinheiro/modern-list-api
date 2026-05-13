<?php

namespace App\Utils;

class Validator 
{
    public static function validateUpdate(array $rules, array $data)
    {
        $validated = [];

        foreach ($rules as $field => $rule) {

            if (!array_key_exists($field, $data)) {
                continue;
            }

            $value = $data[$field];

            if ($rule === 'required') {
                if ($value === null || trim($value) === '') {
                    throw new \Exception("The field ($field) cannot be empty.");
                }
            }

            $validated[$field] = $value;
        }

        return $validated;
    }

    public static function validateCreate(array $rules, array $data)
    {
        $validated = [];

        foreach ($rules as $field => $rule) {
            $value = null;

            if (array_key_exists($field, $data)) {
                $value = $data[$field];
            }

            if ($rule === 'required') {
                if (!array_key_exists($field, $data) ||!isset($value) || $value === null || trim($value) === '') {
                    throw new \Exception("The field ($field) is required.");
                }
            }

            $validated[$field] = $value;
        }

        return $validated;
    }
}