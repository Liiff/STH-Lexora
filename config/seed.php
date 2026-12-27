<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Kredensial Akun Seeder
    |--------------------------------------------------------------------------
    | Password dibaca dari environment. Jika kosong, seeder membuat password
    | acak yang kuat dan menampilkannya satu kali di konsol (tidak disimpan
    | dalam source code). Jangan gunakan password lemah di production.
    */
    'admin_email' => env('SEED_ADMIN_EMAIL', 'admin@sthlexora.ac.id'),
    'admin_password' => env('SEED_ADMIN_PASSWORD'),
    'editor_email' => env('SEED_EDITOR_EMAIL', 'editor@sthlexora.ac.id'),
    'editor_password' => env('SEED_EDITOR_PASSWORD'),

];
