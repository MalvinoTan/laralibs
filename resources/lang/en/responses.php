<?php

return [

    '400' => [
        'title' => 'Bad Request',
        'message' => 'The request could not be understood or was missing required parameters.',
    ],

    '401' => [
        'title' => 'Unauthorized',
        'message' => 'Authentication failed or user does not have permissions for the requested operation.',
    ],

    '403' => [
        'title' => 'Forbidden',
        'message' => 'You do not have permission to access this resource.',
    ],

    '404' => [
        'title' => 'Not Found',
        'message' => 'The requested resource could not be found.',
    ],

    '405' => [
        'title' => 'Method Not Allowed',
        'message' => 'The HTTP method used is not supported for this endpoint.',
    ],

    '410' => [
        'title' => 'Gone',
        'message' => 'The requested resource is no longer available and has been permanently removed.',
    ],

    '422' => [
        'title' => 'Unprocessable Entity',
        'message' => 'The given data was invalid.',
    ],

    '500' => [
        'title' => 'Internal Server Error',
        'message' => 'An unexpected error occurred on the server. Please try again later.',
    ],

];