<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validación de Mensajes Personalizados
    |--------------------------------------------------------------------------
    |
    | Mensajes de validación en español para el sistema LAAB
    |
    */

    'required' => 'El campo :attribute es obligatorio.',
    'max' => 'El campo :attribute no puede tener más de :max caracteres.',
    'min' => 'El campo :attribute debe tener al menos :min caracteres.',
    'email' => 'El campo :attribute debe ser un correo electrónico válido.',
    'unique' => 'El :attribute ya está registrado. Por favor, use un valor diferente.',
    'confirmed' => 'La confirmación de :attribute no coincide.',
    'string' => 'El campo :attribute debe ser texto.',
    'numeric' => 'El campo :attribute debe ser un número.',
    'date' => 'El campo :attribute debe ser una fecha válida.',
    'file' => 'El campo :attribute debe ser un archivo.',
    'mimes' => 'El archivo :attribute debe ser de tipo: :values.',
    'integer' => 'El campo :attribute debe ser un número entero.',
    'exists' => 'El :attribute seleccionado no es válido.',
    'accepted' => 'Debe aceptar :attribute.',

    /*
    |--------------------------------------------------------------------------
    | Atributos Personalizados
    |--------------------------------------------------------------------------
    */

    'attributes' => [
        // Login
        'email' => 'correo electrónico',
        'password' => 'contraseña',
        'remember' => 'mantener sesión activa',
        
        // Muestras
        'codigo_muestra' => 'código de muestra',
        'numero_muestra' => 'número de muestra',
        'lugar_toma' => 'lugar de toma',
        'aspecto' => 'aspecto',
        'tipo_agua' => 'tipo de agua',
        'tipo_muestra' => 'tipo de muestra',
        'fecha_coleccion' => 'fecha de colección',
        'hora_coleccion' => 'hora de colección',
        'recibido_por' => 'recibido por',
        'estado' => 'estado',
        'parametros' => 'parámetros',
        'asignado_a' => 'asignado a',
        'observaciones' => 'observaciones',
        'fecha_ins' => 'fecha de ingreso',
        'hora_ins' => 'hora de ingreso',
        'archivo_excel' => 'archivo Excel',
        
        // Usuarios
        'name' => 'nombre',
        'role' => 'rol',
        'password_confirmation' => 'confirmación de contraseña',
        
        // Cliente
        'cliente' => 'cliente',
        'direccion' => 'dirección',
        'telefono' => 'teléfono',
        'empresa_solicitante' => 'empresa solicitante',
    ],

    /*
    |--------------------------------------------------------------------------
    | Mensajes de Validación Personalizados
    |--------------------------------------------------------------------------
    */

    'custom' => [
        'email' => [
            'required' => 'Debe ingresar su correo electrónico institucional.',
            'email' => 'El correo electrónico no tiene un formato válido. Ejemplo: usuario@umariana.edu.co',
            'unique' => 'Este correo ya está registrado. Si es su cuenta, use "Recuperar contraseña".',
        ],
        'password' => [
            'required' => 'Debe ingresar su contraseña.',
            'min' => 'Su contraseña debe tener mínimo 8 caracteres.',
            'confirmed' => 'Las contraseñas no coinciden. Verifique que ambas sean idénticas.',
        ],
        'codigo_muestra' => [
            'required' => 'El código de muestra es obligatorio para identificar correctamente la muestra.',
            'unique' => 'Ya existe una muestra con este código. Use un código diferente.',
        ],
        'tipo_agua' => [
            'required' => 'Debe especificar el tipo de agua que se está analizando.',
        ],
        'archivo_excel' => [
            'required' => 'Debe seleccionar un archivo Excel para importar.',
            'file' => 'Debe seleccionar un archivo válido.',
            'mimes' => 'El archivo debe ser un archivo Excel (.xlsx o .xls).',
            'max' => 'El archivo no puede superar 10 MB. Comprima o divida los datos.',
        ],
        'estado' => [
            'required' => 'Debe seleccionar el estado actual de la muestra.',
        ],
        'fecha_coleccion' => [
            'date' => 'La fecha de colección debe ser una fecha válida (ejemplo: 2025-01-15).',
            'before_or_equal' => 'La fecha de colección no puede ser posterior a hoy.',
        ],
        'hora_coleccion' => [
            'date_format' => 'La hora debe tener formato válido (ejemplo: 14:30).',
        ],
        'captcha' => [
            'required' => 'Por favor, complete el CAPTCHA para verificar que no es un robot.',
            'captcha' => 'El CAPTCHA no es válido. Intente nuevamente.',
        ],
    ],
];

