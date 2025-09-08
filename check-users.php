<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Spatie\Permission\Models\Role;

echo "=== USUARIOS EN LA BASE DE DATOS ===\n\n";

try {
    $users = User::all(['id', 'name', 'email', 'created_at']);
    
    if ($users->count() > 0) {
        echo "Total de usuarios: " . $users->count() . "\n\n";
        
        foreach ($users as $user) {
            echo "ID: " . $user->id . "\n";
            echo "Nombre: " . $user->name . "\n";
            echo "Email: " . $user->email . "\n";
            echo "Creado: " . $user->created_at . "\n";
            
            // Check roles
            $roles = $user->roles->pluck('name')->toArray();
            if (!empty($roles)) {
                echo "Roles: " . implode(', ', $roles) . "\n";
            } else {
                echo "Roles: Sin roles asignados\n";
            }
            
            echo "---\n";
        }
    } else {
        echo "No hay usuarios en la base de datos.\n";
    }
    
    echo "\n=== ROLES DISPONIBLES ===\n";
    $roles = Role::all(['id', 'name']);
    foreach ($roles as $role) {
        echo "ID: " . $role->id . " - Nombre: " . $role->name . "\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\nVerificación completada.\n";
