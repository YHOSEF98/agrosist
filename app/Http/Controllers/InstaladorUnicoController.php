<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;
use Illuminate\Support\Facades\Artisan;

class InstaladorUnicoController extends Controller
{
    public function welcome()
    {
        return view('modules.instalador.index');
    }

     public function conexion()
    {
        try {
            $conexion = DB::connection('mysql');

            $conexion->getPdo();

            $resultado = $conexion->selectOne(
                'SELECT VERSION() AS version'
            );

            return response()->json([
                'estado' => 'success',
                'mensaje' => 'Conexión establecida correctamente.',
                'servidor' => $conexion->getConfig('host'),
                'base_datos' => $conexion->getDatabaseName(),
                'version' => $resultado->version,
            ], 200, [], JSON_PRETTY_PRINT);

        } catch (\Throwable $e) {

            Log::error('Error comprobando conexión de Agrosist', [
                'mensaje' => $e->getMessage(),
            ]);

            return response()->json([
                'estado' => 'error',
                'mensaje' => 'No fue posible conectar con la base de datos.',
                'detalle' => $e->getMessage(),
            ], 500, [], JSON_PRETTY_PRINT);
        }
    }

    public function migraciones()
    {
        try {
            // Ejecutar las migraciones pendientes
            $codigo = Artisan::call('migrate', [
                '--force' => true,
            ]);

            $salida = Artisan::output();

            return response()->json([
                'estado' => $codigo === 0 ? 'success' : 'error',
                'mensaje' => $codigo === 0
                    ? 'Proceso de migraciones finalizado.'
                    : 'Se produjo un error al ejecutar las migraciones.',
                'codigo' => $codigo,
                'resultado' => $salida,
            ], $codigo === 0 ? 200 : 500, [], JSON_PRETTY_PRINT);

        } catch (\Throwable $e) {

            Log::error('Error ejecutando migraciones de Agrosist', [
                'mensaje' => $e->getMessage(),
            ]);

            return response()->json([
                'estado' => 'error',
                'mensaje' => 'No fue posible ejecutar las migraciones.',
                'detalle' => $e->getMessage(),
            ], 500, [], JSON_PRETTY_PRINT);
        }
    }

    public function seeders()
    {
        try {
            // Ejecutar los seeders principales
            $codigo = Artisan::call('db:seed', [
                '--force' => true,
            ]);

            $salida = Artisan::output();

            return response()->json([
                'estado' => $codigo === 0 ? 'success' : 'error',
                'mensaje' => $codigo === 0
                    ? 'Proceso de seeders finalizado.'
                    : 'Se produjo un error al ejecutar los seeders.',
                'codigo' => $codigo,
                'resultado' => $salida,
            ], $codigo === 0 ? 200 : 500, [], JSON_PRETTY_PRINT);

        } catch (\Throwable $e) {

            Log::error('Error ejecutando seeders de Agrosist', [
                'mensaje' => $e->getMessage(),
            ]);

            return response()->json([
                'estado' => 'error',
                'mensaje' => 'No fue posible ejecutar los seeders.',
                'detalle' => $e->getMessage(),
            ], 500, [], JSON_PRETTY_PRINT);
        }
    }

    public function storageLink()
    {
        try {
            // Crear el enlace simbólico de storage
            $codigo = Artisan::call('storage:link');

            $salida = Artisan::output();

            return response()->json([
                'estado' => $codigo === 0 ? 'success' : 'error',
                'mensaje' => $codigo === 0
                    ? 'Enlace de almacenamiento creado correctamente.'
                    : 'No fue posible crear el enlace de almacenamiento.',
                'codigo' => $codigo,
                'resultado' => $salida,
            ], $codigo === 0 ? 200 : 500, [], JSON_PRETTY_PRINT);

        } catch (\Throwable $e) {

            Log::error('Error creando storage link de Agrosist', [
                'mensaje' => $e->getMessage(),
            ]);

            return response()->json([
                'estado' => 'error',
                'mensaje' => 'No fue posible crear el enlace simbólico.',
                'detalle' => $e->getMessage(),
            ], 500, [], JSON_PRETTY_PRINT);
        }
    }
}
