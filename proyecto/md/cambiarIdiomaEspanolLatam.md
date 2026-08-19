# 🌎 Guía para Cambiar el Idioma a Español (LATAM) en Laravel y Filament

Esta guía explica paso a paso cómo configurar el idioma **Español / Español Latinoamericano** para toda la aplicación (mensajes del sistema, validaciones, autenticación, fechas y el panel de Filament).

---

## 📑 Tabla de Contenidos

1. [⚙️ Paso 1: Configurar Variables de Entorno (`.env`)](#️-paso-1-configurar-variables-de-entorno-env)
2. [🕒 Paso 2: Configurar Zona Horaria y Localización (`config/app.php`)](#-paso-2-configurar-zona-horaria-y-localización-configappphp)
3. [📦 Paso 3: Instalar Paquete Oficial de Traducciones (Recomendado)](#-paso-3-instalar-paquete-oficial-de-traducciones-recomendado)
4. [📝 Paso 4: Publicar y Personalizar Archivos de Idioma (`lang/es/`)](#-paso-4-publicar-y-personalizar-archivos-de-idioma-langes)
5. [🎨 Paso 5: Idioma Español en Filament Admin](#-paso-5-idioma-español-en-filament-admin)
6. [🧹 Paso 6: Limpiar Caché para Aplicar Cambios](#-paso-6-limpiar-caché-para-aplicar-cambios)

---

## ⚙️ Paso 1: Configurar Variables de Entorno (`.env`)

Abre tu archivo [`.env`](file:///c:/laravel/proyecto/.env) y agrega o modifica las siguientes variables:

```dotenv
APP_LOCALE=es
APP_FALLBACK_LOCALE=es
APP_FAKER_LOCALE=es_CO
APP_TIMEZONE=America/Bogota
```

> [!TIP]
> **Zonas Horarias comunes en LATAM (`APP_TIMEZONE` / `APP_FAKER_LOCALE`):**
>
> - **Colombia / Perú / Ecuador / Panamá:** `America/Bogota` | `es_CO` / `es_PE` / `es_EC`
> - **México:** `America/Mexico_City` | `es_MX`
> - **Argentina:** `America/Argentina/Buenos_Aires` | `es_AR`
> - **Chile:** `America/Santiago` | `es_CL`
> - **Venezuela:** `America/Caracas` | `es_VE`

---

## 🕒 Paso 2: Configurar Zona Horaria y Localización (`config/app.php`)

Verifica que en [`config/app.php`](file:///c:/laravel/proyecto/config/app.php) la clave `'timezone'` lea la variable de entorno:

```php
'timezone' => env('APP_TIMEZONE', 'America/Bogota'),

'locale' => env('APP_LOCALE', 'es'),

'fallback_locale' => env('APP_FALLBACK_LOCALE', 'es'),

'faker_locale' => env('APP_FAKER_LOCALE', 'es_CO'),
```

---

## 📦 Paso 3: Instalar Paquete Oficial de Traducciones (Recomendado)

El ecosistema de Laravel cuenta con **Laravel-Lang**, que contiene todas las traducciones oficiales al español de validaciones, contraseñas, paginación y autenticación.

Ejecuta en tu terminal:

```powershell
# 1. Instalar el gestor de paquetes de idiomas
composer require laravel-lang/common --dev

# 2. Agregar el idioma español
php artisan lang:add es

# 3. Actualizar traducciones
php artisan lang:update
```

Este comando descargará y configurará automáticamente la carpeta `lang/es` y el archivo `lang/es.json`.

---

## 📝 Paso 4: Publicar y Personalizar Archivos de Idioma (`lang/es/`)

Si prefieres crearlo manualmente o personalizar nombres de atributos:

1. Publica los archivos base de Laravel:

   ```powershell
   php artisan lang:publish
   ```
2. Crea la carpeta `lang/es/` y dentro el archivo de validación `lang/es/validation.php`:

```php
<?php

return [
    'accepted' => 'El campo :attribute debe ser aceptado.',
    'accepted_if' => 'El campo :attribute debe ser aceptado cuando :other sea :value.',
    'active_url' => 'El campo :attribute debe ser una URL válida.',
    'after' => 'El campo :attribute debe ser una fecha posterior a :date.',
    'after_or_equal' => 'El campo :attribute debe ser una fecha posterior o igual a :date.',
    'alpha' => 'El campo :attribute solo debe contener letras.',
    'alpha_dash' => 'El campo :attribute solo debe contener letras, números, guiones y guiones bajos.',
    'alpha_num' => 'El campo :attribute solo debe contener letras y números.',
    'array' => 'El campo :attribute debe ser un conjunto.',
    'before' => 'El campo :attribute debe ser una fecha anterior a :date.',
    'before_or_equal' => 'El campo :attribute debe ser una fecha anterior o igual a :date.',
    'between' => [
        'array' => 'El campo :attribute tiene que tener entre :min - :max elementos.',
        'file' => 'El campo :attribute debe pesar entre :min - :max kilobytes.',
        'numeric' => 'El campo :attribute tiene que estar entre :min - :max.',
        'string' => 'El campo :attribute tiene que tener entre :min - :max caracteres.',
    ],
    'boolean' => 'El campo :attribute debe tener un valor verdadero o falso.',
    'confirmed' => 'La confirmación de :attribute no coincide.',
    'current_password' => 'La contraseña actual es incorrecta.',
    'date' => 'El campo :attribute debe ser una fecha válida.',
    'date_equals' => 'El campo :attribute debe ser una fecha igual a :date.',
    'date_format' => 'El campo :attribute debe coincidir con el formato :format.',
    'declined' => 'El campo :attribute debe ser rechazado.',
    'different' => 'El campo :attribute y :other deben ser diferentes.',
    'digits' => 'El campo :attribute debe tener :digits dígitos.',
    'digits_between' => 'El campo :attribute debe tener entre :min y :max dígitos.',
    'email' => 'El campo :attribute no es un correo válido.',
    'exists' => 'El campo :attribute seleccionado es inválido.',
    'file' => 'El campo :attribute debe ser un archivo.',
    'filled' => 'El campo :attribute es obligatorio.',
    'image' => 'El campo :attribute debe ser una imagen.',
    'in' => 'El campo :attribute es inválido.',
    'integer' => 'El campo :attribute debe ser un número entero.',
    'max' => [
        'array' => 'El campo :attribute no debe tener más de :max elementos.',
        'file' => 'El campo :attribute no debe ser mayor que :max kilobytes.',
        'numeric' => 'El campo :attribute no debe ser mayor a :max.',
        'string' => 'El campo :attribute no debe ser mayor a :max caracteres.',
    ],
    'min' => [
        'array' => 'El campo :attribute debe tener al menos :min elementos.',
        'file' => 'El campo :attribute debe ser de al menos :min kilobytes.',
        'numeric' => 'El campo :attribute debe ser al menos :min.',
        'string' => 'El campo :attribute debe ser de al menos :min caracteres.',
    ],
    'numeric' => 'El campo :attribute debe ser numérico.',
    'password' => [
        'letters' => 'La :attribute debe contener al menos una letra.',
        'mixed' => 'La :attribute debe contener al menos una letra mayúscula y una minúscula.',
        'numbers' => 'La :attribute debe contener al menos un número.',
        'symbols' => 'La :attribute debe contener al menos un símbolo.',
        'uncompromised' => 'La :attribute proporcionada ha aparecido en una filtración de datos.',
    ],
    'required' => 'El campo :attribute es obligatorio.',
    'same' => 'Los campos :attribute y :other deben coincidir.',
    'string' => 'El campo :attribute debe ser una cadena de texto.',
    'unique' => 'El campo :attribute ya ha sido registrado.',
    'url' => 'El campo :attribute debe ser una URL válida.',

    /*
    |--------------------------------------------------------------------------
    | Nombres de atributos personalizados para el Sistema de Portátiles
    |--------------------------------------------------------------------------
    */
    'attributes' => [
        'documento' => 'número de documento',
        'nombreCompleto' => 'nombre completo',
        'idRol' => 'rol de usuario',
        'nombreRol' => 'nombre del rol',
        'placa' => 'placa del equipo',
        'marca' => 'marca del portátil',
        'idEstado' => 'estado del equipo',
        'nombreEstado' => 'nombre del estado',
        'fechaAsignacion' => 'fecha de asignación',
        'horaAsignacion' => 'hora de asignación',
        'email' => 'correo electrónico',
        'password' => 'contraseña',
        'password_confirmation' => 'confirmación de la contraseña',
    ],
];
```

---

## 🎨 Paso 5: Idioma Español en Filament Admin

**Filament v3 detecta automáticamente el idioma de la aplicación.**

Una vez configurado `APP_LOCALE=es`, Filament traducirá automáticamente al español:

- Botones de acción (*Crear, Editar, Guardar, Cancelar, Eliminar, Filtrar*).
- Mensajes de confirmación y modales.
- Notificaciones de éxito y error.
- Buscadores y paginación de tablas.

Si deseas forzar el idioma español directamente en el panel administrativo, puedes hacerlo en `app/Providers/Filament/AdminPanelProvider.php`:

```php
use Filament\Panel;
use Filament\PanelProvider;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            // ...
            ->spa() // Opcional: Navegación SPA ultra rápida
            ->authGuard('web');
    }
}
```

---

## 🧹 Paso 6: Limpiar Caché para Aplicar Cambios

Cada vez que modifiques archivos de idioma o variables de configuración, ejecuta:

```powershell
php artisan optimize:clear
```

Esto refrescará la configuración y el proyecto quedará 100% en **Español**.
