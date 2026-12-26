<?php

return [
    'required' => 'The :attribute field is required.',
    'string' => 'The :attribute must be a string.',
    'email' => 'The :attribute must be a valid email address.',
    'max' => [
        'string' => 'The :attribute must not be greater than :max characters.',
        'file' => 'The :attribute must not be greater than :max kilobytes.',
    ],
    'min' => [
        'string' => 'The :attribute must be at least :min characters.',
    ],
    'confirmed' => 'The :attribute confirmation does not match.',
    'current_password' => 'The :attribute is incorrect.',
    'unique' => 'The :attribute has already been taken.',
    'lowercase' => 'The :attribute must only contain lowercase letters.',
    'in' => 'The selected :attribute is invalid.',
    'image' => 'The :attribute must be an image.',
    'mimes' => 'The :attribute must be a file of type: :values.',
    'attributes' => [
        'name' => 'name',
        'email' => 'email address',
        'phone' => 'mobile number',
        'division' => 'division',
        'district' => 'district',
        'area_name' => 'upazila or area',
        'house_street' => 'house or street address',
        'current_password' => 'current password',
        'password' => 'password',
        'password_confirmation' => 'password confirmation',
        'locale' => 'language',
        'return_route' => 'return page',
        'payment_proof' => 'payment screenshot',
    ],
];
