<?php

return [
    /**
     * Control if the seeder should create a user per role while seeding the data.
     */
    'create_users' => true,

    /**
     * Control if all the laratrust tables should be truncated before running the seeder.
     */
    'truncate_tables' => true,

    'roles_structure' => [
        'superadmin' => [
            'users' => 'c,r,u,d',
            'generations' => 'c,r,u,d',
            'attendances' => 'c,r,u,d',
            'curriculums' => 'c,r,u,d',
            'profile' => 'r,u,d',
        ],
        'admindaerah' => [
            'generations' => 'r,u',
            'attendances' => 'r,u',
            'curriculums' => 'r,u',
            'profile' => 'r,u',
        ],
        'admindesa' => [
            'generations' => 'r,u',
            'attendances' => 'r,u',
            'curriculums' => 'r,u',
            'profile' => 'r,u',
        ],
        'adminkelompok' => [
            'generations' => 'r,u',
            'attendances' => 'r,u',
            'curriculums' => 'r,u',
            'profile' => 'r,u',
        ],
        'user' => [
            'profile' => 'r,u',
        ],

    ],

    'permissions_map' => [
        'c' => 'create',
        'r' => 'read',
        'u' => 'update',
        'd' => 'delete',
    ],
];
