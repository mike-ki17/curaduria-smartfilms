# Sistema de Evaluación de Cortos

## 🚀 Configuración Inicial

### Opción 1: Configuración Automática (Recomendado)
Ejecuta el archivo `setup.bat` para configurar automáticamente la aplicación:

```bash
setup.bat
```

### Opción 2: Configuración Manual
Si prefieres hacerlo manualmente, sigue estos pasos:

1. **Instalar dependencias:**
   ```bash
   composer install
   ```

2. **Configurar variables de entorno:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Configurar base de datos en `.env`:**
   ```
   DB_CONNECTION=sqlite
   DB_DATABASE=database/database.sqlite
   ```

4. **Ejecutar migraciones y seeders:**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

5. **Iniciar servidor:**
   ```bash
   php artisan serve
   ```

## 👥 Credenciales de Prueba

### Administrador
- **Email:** admin@example.com
- **Contraseña:** password123
- **Funciones:** 
  - Ver estadísticas generales
  - Distribuir cortos entre curadores
  - Ver progreso de todos los curadores

### Curadores
- **Curador 1:** curator1@example.com / password123
- **Curador 2:** curator2@example.com / password123  
- **Curador 3:** curator3@example.com / password123
- **Funciones:**
  - Ver cortos asignados
  - Evaluar cortos según criterios establecidos
  - Ver progreso de evaluaciones

## 🎬 Datos de Prueba Incluidos

### Categorías
- SMARTIC INCLUYENTE
- JUVENIL
- SPOT
- FILMINUTO VERTICAL
- REDVOLUCIONARIAS
- ETNIAS
- TRASMI

### Criterios de Evaluación
1. **Técnica Cinematográfica** (1-10 puntos)
2. **Narrativa** (1-10 puntos)
3. **Originalidad** (1-10 puntos)
4. **Actuación** (1-10 puntos)
5. **Impacto Emocional** (1-10 puntos)

### Cortos de Ejemplo
- El Último Día
- Memorias del Futuro
- Sonrisas Perdidas
- La Decisión
- Eco
- Conexión

## 🔧 Comandos Artisan Disponibles

### Distribuir Cortos
```bash
# Distribuir todos los cortos sin asignar
php artisan cortos:distribute

# Distribuir cortos de una categoría específica
php artisan cortos:distribute --category=1
```

### Limpiar y Redistribuir
Para resetear todas las asignaciones y redistribuir:
```php
// En tinker o controlador
$service = new App\Services\DistributionService();
$service->redistributeCortos();
```

## 📋 Flujo de Trabajo

### Para Administradores:
1. Acceder al panel de administración
2. Ver estadísticas generales del sistema
3. Distribuir cortos entre curadores disponibles
4. Monitorear el progreso de cada curador

### Para Curadores:
1. Acceder al panel de curador
2. Ver lista de cortos asignados
3. Evaluar cada corto según los criterios establecidos
4. Guardar evaluaciones y comentarios
5. Ver progreso de evaluaciones completadas

## 🐛 Solución de Problemas Comunes

### Error: "Class 'Subcategory' not found"
Si encuentras este error en el modelo Corto, agrega la importación:
```php
use App\Models\Subcategory;
```

### Error de migración
Si las migraciones fallan, verifica que la base de datos esté configurada correctamente en `.env`.

### Error de permisos
Asegúrate de que los usuarios tengan los roles correctos asignados:
```bash
php artisan tinker
>>> $user = User::find(1); $user->assignRole('admin');
```

## 🔄 Comandos de Desarrollo

### Limpiar cache
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

### Ejecutar tests
```bash
php artisan test
```

### Ver rutas disponibles
```bash
php artisan route:list
```

## 📊 Estructura de la Base de Datos

- **users**: Usuarios del sistema (admin/curadores)
- **categories**: Categorías de cortos
- **subcategories**: Criterios de evaluación
- **cortos**: Cortos cinematográficos
- **evaluations**: Evaluaciones de cada corto por criterio
- **roles/permissions**: Sistema de roles y permisos

## 💡 Funcionalidades Principales

✅ **Sistema de autenticación**
✅ **Roles y permisos (Admin/Curador)**
✅ **Gestión de categorías y criterios**
✅ **Distribución automática de cortos**
✅ **Sistema de evaluación por criterios**
✅ **Dashboard con estadísticas**
✅ **Seguimiento de progreso**
✅ **Interfaz responsive con Bootstrap**

