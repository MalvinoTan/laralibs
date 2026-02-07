<?php

return [

    /*
    |--------------------------------------------------------------------------
    | LDAP Hostname
    |--------------------------------------------------------------------------
    |
    | This specifies the server address of your LDAP directory. It is highly
    | recommended to keep this value in your .env file for security and
    | flexibility across different environments (development, production).
    |
    */
    'hostname' => env('LDAP_HOSTNAME', '127.0.0.1'),

    /*
    |--------------------------------------------------------------------------
    | LDAP Port
    |--------------------------------------------------------------------------
    |
    | Here you may specify the port used to connect to your LDAP server.
    | The default port is 389 for standard LDAP connections and 636 for
    | LDAP (LDAP over SSL).
    |
    */
    'port' => env('LDAP_PORT', 389),

    /*
    |--------------------------------------------------------------------------
    | LDAP Protocol Version
    |--------------------------------------------------------------------------
    |
    | This sets the LDAP protocol version to be used for the connection.
    | Version 3 is the modern standard and should be used unless you have
    | a specific reason to use an older version.
    |
    */
    'version' => env('LDAP_VERSION', 3),

    /*
    |--------------------------------------------------------------------------
    | Default Base DN
    |--------------------------------------------------------------------------
    |
    | The Base Distinguished Name (DN) is the starting point for LDAP searches.
    | Think of it as the root "folder" in the directory tree where the
    | application will start looking for users or groups. Setting this
    | here avoids having to specify it in every LDAP call.
    | e.g., 'dc=example,dc=com'
    |
    */
    'default_dn' => env('LDAP_DEFAULT_DN', ''),
];