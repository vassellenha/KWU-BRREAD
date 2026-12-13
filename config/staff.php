<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Hidden staff modules
    |--------------------------------------------------------------------------
    |
    | Modules listed here are switched off on the web: no sidebar link, no
    | routes (the address answers 404) and no landing page after sign-in.
    | Nothing is deleted, the data and the code stay in place, so putting a
    | module back means removing it from this list. Use the module keys from
    | App\Models\User (mrp, accounting, sales, ...), separated by commas.
    | Set STAFF_HIDDEN_MODULES= (empty) to show everything again.
    |
    */

    'hidden_modules' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('STAFF_HIDDEN_MODULES', 'mrp,accounting,sales')),
    ))),

];
