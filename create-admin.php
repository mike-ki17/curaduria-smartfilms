<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

echo "=== CREANDO USUARIO ADMINISTRADOR ===\n\n";

try {
    // Create admin role if it doesn't exist
    $adminRole = Role::firstOrCreate(['name' => 'admin']);
    echo "✅ Rol 'admin' creado/verificado\n";
    
    // Create curator role if it doesn't exist
    $curatorRole = Role::firstOrCreate(['name' => 'curator']);
    echo "✅ Rol 'curator' creado/verificado\n";
    
    // Create basic permissions
    $permissions = [
        'view-admin-panel',
        'manage-cortos',
        'manage-categories',
        'manage-users',
        'view-statistics',
        'distribute-cortos',
        'evaluate-cortos'
    ];
    
    foreach ($permissions as $permission) {
        Permission::firstOrCreate(['name' => $permission]);
    }
    echo "✅ Permisos básicos creados/verificados\n";
    
    // Assign all permissions to admin role
    $adminRole->syncPermissions(Permission::all());
    echo "✅ Permisos asignados al rol admin\n";
    
    // Create admin user
    $adminUser = User::firstOrCreate(
        ['email' => 'admin@example.com'],
        [
            'name' => 'Administrador',
            'password' => Hash::make('password123'),
            'email_verified_at' => now()
        ]
    );
    
    // Assign admin role to user
    if (!$adminUser->hasRole('admin')) {
        $adminUser->assignRole('admin');
    }
    
    echo "✅ Usuario administrador creado/actualizado:\n";
    echo "   Email: admin@example.com\n";
    echo "   Contraseña: password123\n";
    echo "   Rol: admin\n";
    
    // Create some curator users for testing
    $curators = [
        ['name' => 'Curador 1', 'email' => 'curator1@example.com'],
        ['name' => 'Curador 2', 'email' => 'curator2@example.com'],
        ['name' => 'Curador 3', 'email' => 'curator3@example.com']
    ];
    
    foreach ($curators as $curatorData) {
        $curator = User::firstOrCreate(
            ['email' => $curatorData['email']],
            [
                'name' => $curatorData['name'],
                'password' => Hash::make('password123'),
                'email_verified_at' => now()
            ]
        );
        
        if (!$curator->hasRole('curator')) {
            $curator->assignRole('curator');
        }
        
        echo "✅ Usuario curador creado: {$curatorData['name']} ({$curatorData['email']})\n";
    }
    
    echo "\n=== CREDENCIALES DE ACCESO ===\n";
    echo "👑 ADMINISTRADOR:\n";
    echo "   Email: admin@example.com\n";
    echo "   Contraseña: password123\n\n";
    
    echo "👥 CURADORES:\n";
    echo "   Curador 1: curator1@example.com / password123\n";
    echo "   Curador 2: curator2@example.com / password123\n";
    echo "   Curador 3: curator3@example.com / password123\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "\nConfiguración completada.\n";
