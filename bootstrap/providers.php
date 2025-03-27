<?php

return [
    App\Providers\AppServiceProvider::class,
    App\Providers\FortifyServiceProvider::class,
    App\Providers\JetstreamServiceProvider::class,
    App\Providers\AuthServiceProvider::class,
    App\Providers\MenuServiceProvider::class,
    \App\Providers\MorphMapServiceProvider::class,
    \App\Providers\LivewireComponentProvider::class,
    \App\Providers\RepositoryServiceProvider::class,
    Hydrat\Laravel2FA\Laravel2FAServiceProvider::class,
];
