<?php

return [

    /*
    | Search engine indexing. Keep false while the site lives on the staging
    | subdomain; set SITE_ALLOW_INDEXING=true only after the move to the
    | production domain.
    */
    'allow_indexing' => (bool) env('SITE_ALLOW_INDEXING', false),

];
