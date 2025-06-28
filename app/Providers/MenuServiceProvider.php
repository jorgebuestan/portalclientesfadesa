<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class MenuServiceProvider extends ServiceProvider
{
     /*public function boot(): void
    {
        $verticalMenuJson = file_get_contents(base_path('resources/json/verticalMenu.json'));
        $verticalMenuData = json_decode($verticalMenuJson);
        View::share('sideBar', $verticalMenuData);
    }*/

    public function boot(): void
    {
        $verticalMenuJson = file_get_contents(base_path('resources/json/verticalMenu.json'));
        $verticalMenuData = json_decode($verticalMenuJson, true); // como array

        // ⚠️ Si no hay usuario logueado, mostrar menú completo
        if (!auth()->check()) {
            View::share('sideBar', json_decode(json_encode($verticalMenuData)));
            return;
        }

        // ✅ Aplicar el filtro recursivo
        $filteredMenu = $this->filterMenu($verticalMenuData);

        // ✅ Eliminar los labels que no tengan nada útil después
        $filteredMenu = $this->removeOrphanLabels($filteredMenu);

        // Convertir a objetos para Blade
        View::share('sideBar', json_decode(json_encode($filteredMenu)));
    }

    /**
     * Recorre y filtra el menú según permisos del usuario.
     */
    private function filterMenu(array $menu): array
{
    $filtered = [];
    $pendingLabel = null;

    foreach ($menu as $item) {
        if (isset($item['islabel']) && $item['islabel']) {
            // Guarda la etiqueta en espera
            $pendingLabel = $item;
            continue;
        }

        // Submenú filtrado (si existe)
        $submenu = [];
        if (!empty($item['submenu'])) {
            $submenu = $this->filterMenu($item['submenu']);
        }

        $hasPermission = empty($item['can']) || auth()->user()->can($item['can']);
        $hasVisibleSubmenu = count($submenu) > 0;

        if ($hasPermission || $hasVisibleSubmenu) {
            // Si había un label pendiente, lo incluimos antes
            if ($pendingLabel) {
                $filtered[] = $pendingLabel;
                $pendingLabel = null;
            }

            $item['submenu'] = $submenu;
            $filtered[] = $item;
        }
    }

    return $filtered;
}


    /**
     * Elimina labels sin ítems útiles después de ellos.
     */
    private function removeOrphanLabels(array $menu): array
    {
        $cleaned = [];
        $previousWasLabel = false;

        foreach ($menu as $item) {
            if (isset($item['islabel']) && $item['islabel']) {
                $previousWasLabel = true;
                continue; // por ahora no lo agregamos
            }

            if ($previousWasLabel) {
                $cleaned[] = [
                    'name' => 'SECCIÓN',
                    'icon' => 'fad fa-home',
                    'islabel' => true,
                ]; // puedes reemplazar esto con el label original si prefieres
                $previousWasLabel = false;
            }

            $cleaned[] = $item;
        }

        return $cleaned;
    }
}
