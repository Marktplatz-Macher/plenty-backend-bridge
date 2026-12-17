<?php

namespace BackendBridge\Providers;

use Plenty\Plugin\ServiceProvider;

/**
 * Registriert die REST-Routen der Maske.
 */
class BackendBridgeServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->getApplication()->register(BackendBridgeRouteServiceProvider::class);
    }
}
