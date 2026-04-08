<?php

namespace App\Menu\Filters;

use Illuminate\Support\Facades\Auth;
use JeroenNoten\LaravelAdminLte\Helpers\MenuItemHelper;
use JeroenNoten\LaravelAdminLte\Menu\Filters\FilterInterface;

/**
 * Menú lateral: administrador ve el panel completo; clientes solo «Mis muestras» y «Mi perfil».
 * Cualquier otro rol no administrador no ve entradas (evita enlaces rotos).
 */
class LaabMenuFilter implements FilterInterface
{
    public function transform($item)
    {
        if (! is_array($item)) {
            return $item;
        }

        $user = Auth::user();
        if (! $user) {
            return $item;
        }

        $isAdmin = $user->hasRole('Administrador');
        $route = $item['route'] ?? null;
        $isHeader = isset($item['header']);
        $isFullscreen = ($item['type'] ?? null) === 'fullscreen-widget';

        if ($isAdmin) {
            if ($route === 'cliente.panel') {
                $item['restricted'] = true;
            }

            return $item;
        }

        $allowed = $user->hasRole('Cliente')
            ? ['cliente.panel', 'usuario.editProfile']
            : [];

        if ($isHeader || $isFullscreen) {
            $item['restricted'] = true;

            return $item;
        }

        if (MenuItemHelper::isSubmenu($item)) {
            return $item;
        }

        if ($route && in_array($route, $allowed, true)) {
            return $item;
        }

        if (isset($item['url']) && empty($route)) {
            $item['restricted'] = true;

            return $item;
        }

        $item['restricted'] = true;

        return $item;
    }
}
