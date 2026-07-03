<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SpotmeSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // Insertar Roles
        DB::table('roles')->insert([
            ['role_name' => 'Conductor', 'created_at' => $now],
            ['role_name' => 'Administrador', 'created_at' => $now],
            ['role_name' => 'Monitorista', 'created_at' => $now],
        ]);

        // Insertar Alarma
        DB::table('alarms')->insert([
            [
                'alarm_name'  => 'Boton de panico',
                'description' => 'Botón para indicar eventos de riesgo del conductor',
                'alarm_code'  => 'AC001',
                'created_at'  => $now,
            ],
            [
                'alarm_name'  => 'Entrada a Geocerca',
                'description' => 'Geocerca UTT',
                'alarm_code'  => 'AC002',
                'created_at'  => $now,
            ],
            [
                'alarm_name'  => 'Salida de Geocerca',
                'description' => 'Geocerca UTT',
                'alarm_code'  => 'AC003',
                'created_at'  => $now,
            ],
        ]);

        // Insertar Acciones del AuditLog
        DB::table('actions')->insert([
            ['action_name' => 'Crear'],
            ['action_name' => 'Editar'],
            ['action_name' => 'Eliminar'],
        ]);

        // Insertar usuarios de demostración (datos ficticios).
        // La contraseña sale de SEED_USER_PASSWORD; si está vacía, se genera una al azar.
        $password = env('SEED_USER_PASSWORD');
        if (empty($password)) {
            $password = Str::random(16);
            $this->command?->warn("SEED_USER_PASSWORD está vacía. Contraseña de los usuarios demo: {$password}");
        }
        $passwordHash = Hash::make($password);

        // [role_id, name, last_name, username, email, is_complete]
        // Roles: 1 = Conductor, 2 = Administrador, 3 = Monitorista
        $users = [
            [2, 'SpotMe',        'Admin',  'SpotMe',            'admin@example.com',        false],
            [2, 'Administrador', 'Demo 1', 'admin_demo1',       'admin1@example.com',       true],
            [2, 'Administrador', 'Demo 2', 'admin_demo2',       'admin2@example.com',       true],
            [3, 'Monitorista',   'Demo 1', 'monitorista_demo1', 'monitorista1@example.com', true],
            [1, 'Conductor',     'Demo 1', 'conductor_demo1',   'conductor1@example.com',   true],
            [3, 'Monitorista',   'Demo 2', 'monitorista_demo2', 'monitorista2@example.com', true],
            [2, 'Administrador', 'Demo 3', 'admin_demo3',       'admin3@example.com',       true],
            [1, 'Conductor',     'Demo 2', 'conductor_demo2',   'conductor2@example.com',   true],
            [2, 'Administrador', 'Demo 4', 'admin_demo4',       'admin4@example.com',       true],
            [3, 'Monitorista',   'Demo 3', 'monitorista_demo3', 'monitorista3@example.com', true],
            [1, 'Conductor',     'Demo 3', 'conductor_demo3',   'conductor3@example.com',   true],
        ];

        foreach ($users as $i => [$roleId, $name, $lastName, $username, $email, $isComplete]) {
            DB::table('users')->insert([
                'role_id'     => $roleId,
                'name'        => $name,
                'last_name'   => $lastName,
                'username'    => $username,
                'email'       => $email,
                'nss'         => 10000000001 + $i,
                'phone'       => 5550000001 + $i,
                'password'    => $passwordHash,
                'is_active'   => true,
                'is_complete' => $isComplete,
                'created_at'  => $now,
            ]);
        }

        // Insertar Vehículo por Defecto
        $vehicleId = DB::table('vehicles')->insertGetId([
            'vehicle_name' => 'Spotme Test',
            'vin'          => '1HGCM82633A004352',
            'mark'         => 'Chevrolet',
            'model'        => 'Camaro',
            'year'         => 2018,
            'is_active'    => true,
            'created_at'   => $now,
        ]);

        // Insertar Dispositivo asociado al vehículo
        DB::table('devices')->insert([
            'vehicle_id'   => $vehicleId,
            'serial_number'=> '2C95E3498CD4',
            'is_active'    => true,
            'created_at'   => $now,
        ]);

        // Insertar Driverchanges por defecto.
        DB::table('driverchanges')->insert([
            'user_id' => 1,
            'vehicle_id' => $vehicleId,
            'date_time' => $now,
            'created_at' => $now,
        ]);

        // Insertar Geocerca por defecto.
        DB::table('geofences')->insert([
            'device_id' => 1, // Asumiendo que el dispositivo tiene ID 1
            'name' => 'UTT',
            'latitude' => 25.5318741,
            'longitude' => -103.3213018,
            'radius' => 100, // Radio en metros
            'is_active' => true,
            'created_at' => $now,
        ]);
    }
}
