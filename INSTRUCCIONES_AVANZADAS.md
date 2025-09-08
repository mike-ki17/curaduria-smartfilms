# Sistema de Evaluación de Cortos - Panel de Administración Profesional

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
  - Panel de administración profesional con diseño moderno
  - Gestión completa de cortos con filtros avanzados
  - Distribución inteligente de cortos (equitativa, por carga de trabajo, aleatoria)
  - Gestión de categorías y subcategorías
  - Estadísticas avanzadas con gráficos interactivos
  - Asignación masiva de cortos
  - Reportes detallados por curador y categoría

### Curadores
- **Curador 1:** curator1@example.com / password123
- **Curador 2:** curator2@example.com / password123  
- **Curador 3:** curator3@example.com / password123
- **Funciones:**
  - Ver cortos asignados con progreso visual
  - Evaluar cortos según criterios establecidos
  - Ver progreso de evaluaciones completadas

## 🎬 Datos de Prueba Incluidos

### Categorías
- SMARTIC INCLUYENTE
- JUVENIL
- SPOT
- FILMINUTO VERTICAL
- REDVOLUCIONARIAS
- ETNIAS
- TRASMI

### Criterios de Evaluación (Subcategorías)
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

## 🎨 Panel de Administración Profesional

### Características del Diseño
- **Diseño Moderno:** Interfaz profesional con Bootstrap 5 y componentes personalizados
- **Responsive:** Adaptable a dispositivos móviles y tablets
- **Gradientes y Animaciones:** Efectos visuales profesionales
- **Iconografía:** Bootstrap Icons para mejor UX
- **Gráficos Interactivos:** Chart.js para visualización de datos

### Funcionalidades Avanzadas

#### 🔍 Filtros Avanzados
- **Filtro por Categoría:** Visualizar cortos de categorías específicas
- **Filtro por Estado:** Pendientes, en progreso, completados
- **Filtro por Curador:** Ver trabajo de curadores específicos
- **Búsqueda de Texto:** Por título, director o descripción
- **Filtros Combinados:** Múltiples criterios simultáneos

#### 📊 Gestión de Cortos
- **Vista Tabular Avanzada:** Con información detallada y progreso visual
- **Selección Múltiple:** Para acciones en lote
- **Asignación Masiva:** Asignar múltiples cortos a un curador
- **Reasignación:** Cambiar curador asignado
- **Estados Visuales:** Badges y barras de progreso
- **Paginación:** Navegación eficiente por grandes cantidades

#### 🏷️ Gestión de Categorías
- **CRUD Completo:** Crear, editar, eliminar categorías
- **Estados Activo/Inactivo:** Control de visibilidad
- **Estadísticas por Categoría:** Cortos totales, pendientes, completados
- **Validaciones:** Prevenir eliminación si hay cortos asociados

#### 📋 Gestión de Subcategorías
- **Criterios Personalizables:** Configurar criterios de evaluación
- **Puntuación Flexible:** De 1 a 10 puntos por criterio
- **Descripciones Detalladas:** Guías para evaluadores
- **Control de Estado:** Activar/desactivar criterios

#### 📈 Estadísticas y Reportes
- **Dashboard Principal:** Métricas clave en tiempo real
- **Gráficos Interactivos:** 
  - Gráfico de dona para estados de cortos
  - Gráfico de barras para distribución por categoría
- **Reportes por Curador:** Rendimiento individual detallado
- **Reportes por Categoría:** Análisis por tipo de corto
- **Progreso por Subcategoría:** Evaluación de criterios específicos

#### ⚡ Distribución Inteligente
- **Método Equitativo:** Distribución igual entre curadores
- **Método por Carga:** Asigna a curadores con menor carga de trabajo
- **Método Aleatorio:** Distribución aleatoria
- **Filtro por Categoría:** Distribuir solo cortos de categorías específicas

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

## 📋 Flujo de Trabajo Avanzado

### Para Administradores:
1. **Dashboard Principal:**
   - Ver estadísticas generales del sistema
   - Acceso rápido a funciones principales
   - Filtros avanzados para análisis específico

2. **Gestión de Cortos:**
   - Lista completa con filtros múltiples
   - Asignación individual o masiva
   - Seguimiento de progreso en tiempo real

3. **Distribución Automática:**
   - Seleccionar método de distribución
   - Filtrar por categoría específica
   - Monitorear resultados

4. **Gestión de Categorías:**
   - Crear nuevas categorías
   - Editar existentes
   - Control de estado activo/inactivo

5. **Gestión de Subcategorías:**
   - Configurar criterios de evaluación
   - Establecer puntuaciones máximas
   - Describir aspectos a evaluar

6. **Estadísticas Detalladas:**
   - Gráficos interactivos
   - Reportes por curador y categoría
   - Análisis de rendimiento

### Para Curadores:
1. **Panel de Curador:**
   - Ver cortos asignados con progreso visual
   - Estadísticas personales de trabajo
   - Acceso rápido a evaluaciones pendientes

2. **Evaluación de Cortos:**
   - Formulario estructurado por subcategorías
   - Puntuación de 1 a 10 por criterio
   - Comentarios opcionales
   - Guardado automático de progreso

3. **Seguimiento de Progreso:**
   - Barras de progreso por corto
   - Estado visual de evaluaciones
   - Historial de trabajos completados

## 🐛 Solución de Problemas Comunes

### Error: "Class 'Subcategory' not found"
Si encuentras este error en el modelo Corto, la importación ya está corregida usando namespace completo.

### Error de migración
Si las migraciones fallan, verifica que la base de datos esté configurada correctamente en `.env`.

### Error de permisos
Asegúrate de que los usuarios tengan los roles correctos asignados:
```bash
php artisan tinker
>>> $user = User::find(1); $user->assignRole('admin');
```

### Problemas con Chart.js
Si los gráficos no se muestran, verifica que Chart.js esté cargado correctamente en el layout.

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

✅ **Sistema de autenticación robusto**
✅ **Roles y permisos avanzados (Admin/Curador)**
✅ **Panel de administración profesional**
✅ **Gestión completa de categorías y subcategorías**
✅ **Distribución automática inteligente de cortos**
✅ **Sistema de evaluación por criterios personalizables**
✅ **Dashboard con estadísticas en tiempo real**
✅ **Filtros avanzados y búsqueda**
✅ **Gráficos interactivos con Chart.js**
✅ **Asignación masiva de cortos**
✅ **Reportes detallados por curador y categoría**
✅ **Interfaz responsive con Bootstrap 5**
✅ **Animaciones y efectos visuales profesionales**
✅ **Seguimiento de progreso visual**
✅ **Gestión de estados activo/inactivo**
✅ **Validaciones y confirmaciones de seguridad**

## 🎯 Nuevas Características Implementadas

### Panel de Administración Profesional
- Diseño moderno con gradientes y animaciones
- Sidebar de navegación intuitiva
- Cards con efectos hover y sombras
- Iconografía profesional con Bootstrap Icons

### Filtros Avanzados
- Filtros múltiples combinables
- Búsqueda de texto en tiempo real
- Filtros por categoría, estado, curador
- Limpieza rápida de filtros

### Gestión Inteligente de Cortos
- Vista tabular con información completa
- Selección múltiple para acciones en lote
- Asignación masiva con confirmación
- Estados visuales con badges y progreso

### Distribución Automática Avanzada
- Tres métodos de distribución (equitativo, por carga, aleatorio)
- Filtro por categoría específica
- Confirmación con modal profesional
- Feedback inmediato de resultados

### Estadísticas y Reportes
- Gráficos interactivos con Chart.js
- Dashboard con métricas clave
- Reportes detallados por curador
- Análisis por categoría y subcategoría
- Progreso visual con barras y porcentajes

### Gestión de Categorías y Subcategorías
- CRUD completo con validaciones
- Estados activo/inactivo
- Estadísticas de uso
- Confirmaciones de eliminación seguras

Este sistema ahora ofrece una experiencia de administración profesional completa con todas las herramientas necesarias para gestionar eficientemente la evaluación de cortos cinematográficos.

