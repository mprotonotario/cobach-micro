<?php

return [
    'accepted' => 'El campo :attribute debe ser aceptado.',
    'confirmed' => 'La confirmación de :attribute no coincide.',
    'current_password' => 'La contraseña actual no es correcta.',
    'email' => 'El campo :attribute debe ser una dirección de correo electrónico válida.',
    'max' => [
        'numeric' => 'El campo :attribute no debe ser mayor a :max.',
        'string' => 'El campo :attribute no debe tener más de :max caracteres.',
    ],
    'min' => [
        'numeric' => 'El campo :attribute debe ser al menos :min.',
        'string' => 'El campo :attribute debe tener al menos :min caracteres.',
    ],
    'not_regex' => 'El formato de :attribute contiene caracteres no permitidos.',
    'password' => [
        'letters' => 'El campo :attribute debe contener al menos una letra.',
        'mixed' => 'El campo :attribute debe contener al menos una letra mayúscula y una minúscula.',
        'numbers' => 'El campo :attribute debe contener al menos un número.',
        'symbols' => 'El campo :attribute debe contener al menos un símbolo.',
        'uncompromised' => 'El :attribute ingresado ha aparecido en una filtración de datos. Elige otro diferente.',
    ],
    'required' => 'El campo :attribute es obligatorio.',
    'same' => 'Los campos :attribute y :other deben coincidir.',
    'string' => 'El campo :attribute debe ser texto.',
    'unique' => 'Este :attribute ya se encuentra registrado en otra cuenta.',

    'attributes' => [
        'name' => 'nombre completo',
        'email' => 'correo electrónico',
        'password' => 'nueva contraseña',
        'passwordConfirmation' => 'confirmación de contraseña',
        'currentPassword' => 'contraseña actual',
    ],
];
