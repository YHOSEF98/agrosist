<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permisos = [
            'roles.ver',
            'roles.crear',
            'roles.editar',
            'roles.eliminar',
            'empresas.ver',
            'empresas.crear',
            'empresas.editar',
            'empresas.eliminar',
            'usuarios.ver',
            'usuarios.crear',
            'usuarios.editar',
            'usuarios.eliminar',
            'fincas.ver',
            'fincas.crear',
            'fincas.editar',
            'fincas.eliminar',
            'teams.ver',
            'teams.crear',
            'teams.editar',
            'teams.eliminar',
            'lotes.ver',
            'lotes.crear',
            'lotes.editar',
            'lotes.eliminar',
            'acopios.ver',
            'acopios.crear',
            'acopios.editar',
            'acopios.eliminar',
            'areas.ver',
            'areas.crear',
            'areas.editar',
            'areas.eliminar',
            'cargos.ver',
            'cargos.crear',
            'cargos.editar',
            'cargos.eliminar',
            'labores.ver',
            'labores.crear',
            'labores.editar',
            'labores.eliminar',
            'trabajadores.ver',
            'trabajadores.crear',
            'trabajadores.editar',
            'trabajadores.eliminar',
            'cuadrillas.ver',
            'cuadrillas.crear',
            'cuadrillas.editar',
            'cuadrillas.eliminar',
            'pluviometros.ver',
            'pluviometros.crear',
            'pluviometros.editar',
            'pluviometros.eliminar',
            'pluviometrias.ver',
            'pluviometria.crear',
            'pluviometria.editar',
            'pluviometria.eliminar',
            'reportes_diarios.ver',
            'reportes_diarios.crear',
            'reportes_diarios.editar',
            'reportes_diarios.eliminar',
            'proveedores.ver',
            'proveedores.crear',
            'proveedores.editar',
            'proveedores.eliminar',
            'conductores.ver',
            'conductores.crear',
            'conductores.editar',
            'conductores.eliminar',
            'remision.ver',
            'remision.crear',
            'remision.editar',
            'remision.eliminar',
            'viajes_frutos.ver',
            'viajes_frutos.crear',
            'viajes_frutos.editar',
            'viajes_frutos.eliminar',
            'sociodemograficos.ver',
            'sociodemograficos.crear',
            'sociodemograficos.editar',
            'sociodemograficos.eliminar',
        ];

        foreach ($permisos as $permiso) {
            Permission::firstOrCreate([
                'name' => $permiso,
                'guard_name' => 'web',
            ]);
        }
    }
}
