# ⚡ Guía de Configuración Inicial de Filament PHP

Esta guía documenta paso a paso la instalación, configuración y puesta en marcha de **Filament v3** en el proyecto, adaptada a la estructura de base de datos del **Sistema de Control de Portátiles**.

---

## 📑 Tabla de Contenidos

1. [📦 Paso 1: Instalación de Dependencias](#-paso-1-instalación-de-dependencias)
2. [🖥️ Paso 2: Creación del Panel Administrativo](#️-paso-2-creación-del-panel-administrativo)
3. [👤 Paso 3: Creación del Usuario Administrador](#-paso-3-creación-del-usuario-administrador)
4. [🧱 Paso 4: Creación y Configuración de Modelos Eloquent](#-paso-4-creación-y-configuración-de-modelos-eloquent)
5. [🎨 Paso 5: Generación de Recursos CRUD (Filament Resources)](#-paso-5-generación-de-recursos-crud-filament-resources)
6. [🛠️ Paso 6: Personalización de Formularios y Tablas](#️-paso-6-personalización-de-formularios-y-tablas)
7. [🚀 Paso 7: Comandos Útiles y Despliegue en Producción (Hostinger)](#-paso-7-comandos-útiles-y-despliegue-en-producción-hostinger)

---

## 📦 Paso 1: Instalación de Dependencias

Ejecuta el siguiente comando en la raíz del proyecto para instalar Filament. Se utiliza el flag `-W` (`--with-all-dependencies`) para asegurar la compatibilidad con las dependencias de Livewire:

```powershell
composer require filament/filament:"^3.2" -W
```

---

## 🖥️ Paso 2: Creación del Panel Administrativo

Genera la estructura del panel de administración mediante el comando de instalación de Filament:

```powershell
php artisan filament:install --panels
```

> [!NOTE]
> Al ejecutar el comando te solicitará el ID del panel. Presiona `Enter` para aceptar el valor por defecto (**`admin`**).

Esto creará automáticamente el archivo de configuración del panel en:
`app/Providers/Filament/AdminPanelProvider.php`

La ruta de acceso al panel será: **`http://127.0.0.1:8000/admin`**

---

## 👤 Paso 3: Creación del Usuario Administrador

Crea el primer usuario con credenciales de acceso para iniciar sesión:

```powershell
php artisan make:filament-user
```

Ingresa los datos solicitados en la consola interactiva:

- **Name:** Administrador
- **Email address:** `admin@example.com`
- **Password:** *(Tu contraseña de acceso)*

---

## 🧱 Paso 4: Creación y Configuración de Modelos Eloquent

Crea los modelos para las tablas del sistema de control de portátiles:

```powershell
php artisan make:model EstadoPortatil
php artisan make:model Portatil
php artisan make:model Rol
php artisan make:model Usuario
php artisan make:model Asignacion
```

### Configuración de cada modelo con sus tablas y relaciones:

#### 1. `app/Models/EstadoPortatil.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoPortatil extends Model
{
    protected $table = 'sistema_control_portatiles_estados_portatiles';
    protected $primaryKey = 'idEstado';

    protected $fillable = [
        'nombreEstado',
        'portatilAsignado',
        'portatilDisponible',
    ];

    public function portatiles(): HasMany
    {
        return $this->hasMany(Portatil::class, 'idEstado', 'idEstado');
    }

    public function asignaciones(): HasMany
    {
        return $this->hasMany(Asignacion::class, 'idEstado', 'idEstado');
    }
}
```

#### 2. `app/Models/Rol.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rol extends Model
{
    protected $table = 'sistema_control_portatiles_roles';
    protected $primaryKey = 'idRol';

    protected $fillable = [
        'nombreRol',
        'instructor',
        'encargado',
    ];

    public function usuarios(): HasMany
    {
        return $this->hasMany(Usuario::class, 'idRol', 'idRol');
    }
}
```

#### 3. `app/Models/Portatil.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Portatil extends Model
{
    protected $table = 'sistema_control_portatiles_portatiles';
    protected $primaryKey = 'placa';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'placa',
        'marca',
        'idEstado',
    ];

    public function estado(): BelongsTo
    {
        return $this->belongsTo(EstadoPortatil::class, 'idEstado', 'idEstado');
    }

    public function asignaciones(): HasMany
    {
        return $this->hasMany(Asignacion::class, 'placa', 'placa');
    }
}
```

#### 4. `app/Models/Usuario.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Usuario extends Model
{
    protected $table = 'sistema_control_portatiles_usuarios';
    protected $primaryKey = 'documento';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'documento',
        'nombreCompleto',
        'idRol',
    ];

    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'idRol', 'idRol');
    }

    public function asignaciones(): HasMany
    {
        return $this->hasMany(Asignacion::class, 'documento', 'documento');
    }
}
```

#### 5. `app/Models/Asignacion.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Asignacion extends Model
{
    protected $table = 'sistema_control_portatiles_asignacion';
    protected $primaryKey = 'idAsignacion';

    protected $fillable = [
        'documento',
        'placa',
        'fechaAsignacion',
        'horaAsignacion',
        'idEstado',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'documento', 'documento');
    }

    public function portatil(): BelongsTo
    {
        return $this->belongsTo(Portatil::class, 'placa', 'placa');
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(EstadoPortatil::class, 'idEstado', 'idEstado');
    }
}
```

---

## 🎨 Paso 5: Generación de Recursos CRUD (Filament Resources)

Filament incluye el generador automático de interfaces CRUD con la bandera `--generate`, la cual analiza las columnas y tipos de datos de las tablas de la BD para construir los formularios y tablas:

```powershell
php artisan make:filament-resource Portatil --generate
php artisan make:filament-resource Usuario --generate
php artisan make:filament-resource Asignacion --generate
php artisan make:filament-resource Rol --generate
php artisan make:filament-resource EstadoPortatil --generate
```

Esto creará la estructura dentro de `app/Filament/Resources/`:

```
app/Filament/Resources/
├── AsignacionResource.php
├── AsignacionResource/
│   └── Pages/
│       ├── CreateAsignacion.php
│       ├── EditAsignacion.php
│       └── ListAsignacions.php
├── EstadoPortatilResource.php
├── PortatilResource.php
├── RolResource.php
└── UsuarioResource.php
```

---

## 🛠️ Paso 6: Personalización de Formularios y Tablas

### Ejemplo: Personalizar `PortatilResource.php`

En `app/Filament/Resources/PortatilResource.php`, puedes enriquecer la definición de formulario (`form`) y tabla (`table`):

```php
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;

public static function form(Form $form): Form
{
    return $form
        ->schema([
            Forms\Components\TextInput::make('placa')
                ->label('Placa / Serial')
                ->required()
                ->maxLength(50)
                ->unique(ignoreRecord: true),

            Forms\Components\TextInput::make('marca')
                ->label('Marca del Equipo')
                ->required()
                ->maxLength(50),

            Forms\Components\Select::make('idEstado')
                ->label('Estado')
                ->relationship('estado', 'nombreEstado')
                ->searchable()
                ->preload()
                ->required(),
        ]);
}

public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\TextColumn::make('placa')
                ->label('Placa')
                ->searchable()
                ->sortable(),

            Tables\Columns\TextColumn::make('marca')
                ->label('Marca')
                ->searchable(),

            Tables\Columns\TextColumn::make('estado.nombreEstado')
                ->label('Estado')
                ->badge()
                ->sortable(),

            Tables\Columns\TextColumn::make('created_at')
                ->label('Fecha Registro')
                ->dateTime('d/m/Y H:i')
                ->toggleable(isToggledHiddenByDefault: true),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('idEstado')
                ->label('Filtrar por Estado')
                ->relationship('estado', 'nombreEstado'),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ]);
}
```

### Agrupar recursos en el menú de navegación

Para organizar el menú lateral en grupos, añade la propiedad `$navigationGroup` en cada Resource:

```php
protected static ?string $navigationGroup = 'Inventario';
protected static ?string $navigationIcon = 'heroicon-o-computer-desktop';
```

---

## 🚀 Paso 7: Comandos Útiles y Despliegue en Producción (Hostinger)

### Servidor Local

```powershell
composer run dev
# o alternativamente:
php artisan serve
```

### Comandos de Optimización para Producción

Al desplegar en Hostinger o cualquier servidor en producción, ejecuta:

```bash
# Publicar y enlazar almacenamiento público
php artisan storage:link

# Optimizar componentes y vistas de Filament
php artisan filament:cache-components
php artisan filament:optimize

# Limpieza general de cachés (en caso de cambios en .env o rutas)
php artisan optimize:clear
php artisan optimize
```
