<?php

/*
| The default admin. It is created automatically on the first login attempt
| while the users table is empty, and is ignored once any user exists.
*/

return [
    'name' => env('ADMIN_NAME', 'Admin'),
    'email' => env('ADMIN_EMAIL'),
    'password' => env('ADMIN_PASSWORD'),
];
