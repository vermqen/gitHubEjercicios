# 🚀 Solución para Trabajar en Laravel sin Permisos de Administrador

Guía práctica para que los aprendices puedan empezar a trabajar en sus proyectos Laravel desde cualquier ambiente (aula de clase, casa, café) **sin necesidad de instalar software que requiera permisos de administrador**.

---

## 📑 Tabla de Contenidos

1. [🎯 Resumen del Problema](#-resumen-del-problema)
2. [☁️ Solución A: Desarrollo en la Nube con GitHub Codespaces (Recomendada)](#️-solución-a-desarrollo-en-la-nube-con-github-codespaces-recomendada)
3. [☁️ Solución B: Desarrollo en la Nube con Gitpod (Alternativa Gratuita)](#️-solución-b-desarrollo-en-la-nube-con-gitpod-alternativa-gratuita)
4. [💻 Solución C: Entorno 100% Portable en USB (Sin Internet)](#-solución-c-entorno-100-portable-en-usb-sin-internet)
5. [🗄️ Solución para Base de Datos: GUI sin Permisos de Admin](#️-solución-para-base-de-datos-gui-sin-permisos-de-admin)
6. [📋 Flujo de Trabajo Recomendado para el Grupo](#-flujo-de-trabajo-recomendado-para-el-grupo)
7. [⚡ Comparativa de Soluciones](#-comparativa-de-soluciones)

---

## 🎯 Resumen del Problema

| Problema                               | Causa                                                                                      |
| :------------------------------------- | :----------------------------------------------------------------------------------------- |
| Cambio de ambiente (aula) cada semana  | Hay que reinstalar todo el entorno en cada PC.                                             |
| Permisos de administrador requeridos   | XAMPP, DataGrip, Composer global, Node.js requieren instalación con privilegios elevados. |
| XAMPP complejo de configurar           | Requiere configurar Apache, MySQL, PHP, puertos, etc. manualmente.                         |
| SQLite sin interfaz gráfica eficiente | El manejo por línea de comandos es poco amigable para aprendices.                         |
| DataGrip no se puede instalar          | Requiere permisos de administrador y licencia.                                             |

---

## ☁️ Solución A: Desarrollo en la Nube con GitHub Codespaces (⭐ Recomendada)

**GitHub Codespaces** te da un entorno de desarrollo completo en la nube (VS Code en el navegador o conectado desde VS Code local), con terminal, PHP, Composer, Node.js, MySQL/SQLite, extensiones y todo preinstalado. **No se instala nada en el PC.**

### ✅ Ventajas

- **Cero instalación local**. Solo necesitas un navegador web.
- **Funciona en cualquier PC**, tablet o Chromebook.
- **El entorno es idéntico** para todos los aprendices (mismo PHP, mismas extensiones, mismo SO Linux).
- **60 horas/mes gratis** por cuenta GitHub (plan Free).
- **Git integrado**. Cada aprendiz trabaja en su rama y hace push directamente.
- **Persistente**. El codespace guarda tu trabajo aunque cierres el navegador.

### 🛠️ Configuración Inicial (Solo la hace el instructor una vez)

#### 1. Crear el archivo `.devcontainer/devcontainer.json` en la raíz del proyecto

Este archivo le dice a Codespaces qué entorno crear automáticamente:

```json
{
    "name": "Laravel - Sistema Control Portatiles",
    "image": "mcr.microsoft.com/devcontainers/php:1-8.3-bookworm",

    "features": {
        "ghcr.io/devcontainers/features/node:1": {
            "version": "20"
        }
    },

    "forwardPorts": [8000, 5173],

    "postCreateCommand": "cp .env.example .env && composer install && php artisan key:generate && touch database/database.sqlite && php artisan migrate --graceful && npm install && npm run build",

    "postStartCommand": "php artisan serve --host=0.0.0.0 &",

    "customizations": {
        "vscode": {
            "extensions": [
                "bmewburn.vscode-intelephense-client",
                "shufo.vscode-blade-formatter",
                "onecentlin.laravel-blade",
                "mikestead.dotenv",
                "alexcvzz.vscode-sqlite",
                "cweijan.vscode-database-client2"
            ],
            "settings": {
                "php.validate.executablePath": "/usr/bin/php"
            }
        }
    }
}
```

> [!NOTE]
> El entorno usa **SQLite** por defecto (cero configuración). No se instala MariaDB/MySQL porque SQLite es suficiente para desarrollo y aprendizaje, y elimina la complejidad de configurar un servidor de BD.

#### 2. Subir el proyecto a GitHub

> [!TIP]
> No necesitas crear un archivo `.env` separado para Codespaces. El `postCreateCommand` copia automáticamente `.env.example` (que ya viene configurado con SQLite y locale en español).

```powershell
git add .
git commit -m "Agregar configuración de Codespaces"
git push origin main
```

### 🎓 Instrucciones para cada Aprendiz

#### Paso 1: Crear su propio repositorio a partir del proyecto

Cada aprendiz debe tener su **propio repositorio** en GitHub donde trabajar de forma independiente. Hay dos formas:

##### Opción A: Importar el repositorio (⭐ Recomendada)

Esto crea una **copia independiente** (sin vínculo al repo original):

1. Ir a **[github.com/new/import](https://github.com/new/import)**
2. En **"Your old repository's clone URL"** pegar la URL del repo del instructor:
   ```
   https://github.com/INSTRUCTOR/nombre-del-proyecto.git
   ```
3. En **"Repository name"** escribir un nombre propio, por ejemplo: `mi-proyecto-laravel`
4. Seleccionar **Public** o **Private** según prefiera
5. Clic en **"Begin import"**
6. Esperar unos segundos → ¡Listo! Ya tienen su propia copia

##### Opción B: Fork del repositorio

Más rápido, pero mantiene un vínculo visible al repo original:

1. Ir al repositorio del instructor en GitHub
2. Clic en el botón **"Fork"** (esquina superior derecha)
3. Seleccionar su cuenta personal como destino
4. Clic en **"Create fork"**

> [!NOTE]
> **¿Cuál elegir?** Si quieres que los aprendices trabajen de forma 100% independiente sin relación con tu repo, usa **Opción A (Import)**. Si quieres que puedan enviarte Pull Requests con su trabajo, usa **Opción B (Fork)**.

---

#### Paso 2: Crear un Codespace en su repositorio

1. Ir a **su propio repositorio** (no el del instructor): `https://github.com/SU-USUARIO/mi-proyecto-laravel`
2. Clic en el botón verde **`<> Code`**
3. Seleccionar la pestaña **"Codespaces"**
4. Clic en **"Create codespace on main"**

```
┌──────────────────────────────────────┐
│  <> Code  ▼                          │
│ ┌──────────┬────────────┐            │
│ │  Local   │ Codespaces │ ◄── aquí   │
│ └──────────┴────────────┘            │
│                                      │
│  Codespaces                          │
│                                      │
│  ┌────────────────────────────────┐  │
│  │ + Create codespace on main    │  │ ◄── clic aquí
│  └────────────────────────────────┘  │
└──────────────────────────────────────┘
```

5. **Esperar 2-3 minutos** mientras se construye el entorno. Verán un log en pantalla con el progreso. El `devcontainer.json` se encarga de:
   - ✅ Instalar PHP 8.3 + Node.js 20
   - ✅ Ejecutar `composer install` y `npm install`
   - ✅ Copiar `.env.example` → `.env`
   - ✅ Generar la APP_KEY
   - ✅ Crear la base de datos SQLite
   - ✅ Ejecutar todas las migraciones
   - ✅ Compilar los assets con Vite
   - ✅ Iniciar el servidor Laravel automáticamente

**¡No hay que ejecutar ningún comando!** Todo es automático.

---

#### Paso 3: Ver la aplicación corriendo

Cuando el Codespace termine de construirse, el servidor Laravel ya estará corriendo. Para ver la app:

1. En VS Code (en el navegador), mirar la barra inferior → panel **"PORTS"** (puertos)
2. Buscar el **puerto 8000** → en la columna **"Forwarded Address"** aparecerá una URL como:
   ```
   https://tu-usuario-xxxx-8000.app.github.dev
   ```
3. **Hacer clic en esa URL** o en el ícono del 🌐 (Open in Browser) → se abre la app en una pestaña nueva

```
┌─ PORTS ──────────────────────────────────────────────────────┐
│  Port   │ Protocol │ Forwarded Address              │ Estado │
│─────────┼──────────┼────────────────────────────────┼────────│
│  8000   │ HTTPS    │ 🌐 xxx-8000.app.github.dev     │ 🟢     │ ◄── clic en 🌐
│  5173   │ HTTPS    │ 🌐 xxx-5173.app.github.dev     │ ⚪     │
└──────────────────────────────────────────────────────────────┘
```

> [!IMPORTANT]
> **Si la app no carga o muestra un error**, abrir la terminal integrada (`Ctrl + Ñ` o `` Ctrl + ` ``) y ejecutar:
> ```bash
> php artisan serve --host=0.0.0.0
> ```
> Luego refrescar la pestaña del navegador.

> [!TIP]
> **Si el puerto aparece como "Private"**, hacer clic derecho sobre el puerto 8000 → **Port Visibility** → **Public**. Esto es necesario para que el navegador pueda acceder a la app.

---

#### Paso 4: Ver y gestionar la base de datos SQLite

El Codespace ya tiene instalada la extensión **Database Client** para ver la base de datos gráficamente:

1. En la **barra lateral izquierda** de VS Code, buscar el ícono de **base de datos** (cilindro) o presionar `Ctrl + Shift + P` y escribir **"Database Client: Open"**
2. Clic en el botón **"+"** (New Connection)
3. Seleccionar **"SQLite"** como tipo de base de datos
4. En el campo de archivo, navegar a:
   ```
   database/database.sqlite
   ```
5. Clic en **"Connect"**

Ahora pueden:
- 📋 **Ver todas las tablas** expandiendo la conexión en el panel lateral
- 🔍 **Ejecutar consultas SQL** haciendo clic derecho → "New Query"
- ✏️ **Editar registros** directamente haciendo doble clic en una celda
- 📊 **Exportar datos** haciendo clic derecho en una tabla → "Export"

```
┌─ DATABASE CLIENT ──────────────────────┐
│  ▼ 📁 database.sqlite                  │
│    ▼ 📁 Tables                         │
│      📋 users                          │ ◄── clic para ver datos
│      📋 teams                          │
│      📋 team_members                   │
│      📋 productos                      │
│      📋 portatiles                     │
│      📋 estados_portatiles             │
│      📋 roles                          │
│      📋 usuarios                       │
│      📋 asignacion                     │
│      📋 sessions                       │
│      📋 cache                          │
│      📋 migrations                     │
│    ▶ 📁 Views                          │
└────────────────────────────────────────┘
```

> [!TIP]
> **Atajo rápido**: También pueden abrir una terminal y usar `php artisan tinker` para consultas rápidas:
> ```bash
> php artisan tinker
> >>> App\Models\User::all();
> >>> DB::table('productos')->get();
> ```

---

#### Paso 5: Guardar y subir cambios

Como el repositorio es **suyo**, pueden hacer push directamente:

```bash
git add .
git commit -m "Mi primer cambio"
git push origin main
```

> [!IMPORTANT]
> **Gestión del Codespace**: GitHub ofrece **60 horas/mes gratis**. Para ahorrar horas:
> - **Detener el Codespace** cuando no lo estén usando: Ir a [github.com/codespaces](https://github.com/codespaces) → clic en **"..."** → **"Stop codespace"**
> - **El Codespace se detiene automáticamente** después de 30 minutos de inactividad
> - **No se borran los datos**: Al reabrir el Codespace, todo sigue igual que como lo dejaron
> - **Para eliminarlo**: Solo si ya no lo necesitan → **"..."** → **"Delete"**

---

## ☁️ Solución B: Desarrollo en la Nube con Gitpod (Alternativa Gratuita)

**Gitpod** funciona de forma similar a Codespaces, pero ofrece **50 horas/mes gratis** y no está atado exclusivamente a GitHub.

### 🛠️ Configuración Inicial

#### 1. Crear el archivo `.gitpod.yml` en la raíz del proyecto

```yaml
image: gitpod/workspace-full

tasks:
  - name: Setup Laravel
    init: |
      cp .env.example .env
      composer install
      php artisan key:generate
      touch database/database.sqlite
      php artisan migrate --graceful
      npm install
      npm run build
    command: |
      php artisan serve --host=0.0.0.0

ports:
  - port: 8000
    onOpen: open-preview
    visibility: public
  - port: 5173
    onOpen: ignore

vscode:
  extensions:
    - bmewburn.vscode-intelephense-client
    - shufo.vscode-blade-formatter
    - onecentlin.laravel-blade
    - alexcvzz.vscode-sqlite
    - cweijan.vscode-database-client2
```

#### 2. Subir a GitHub y abrir con Gitpod

Cada aprendiz simplemente antepone `gitpod.io/#` a la URL del repositorio:

```
https://gitpod.io/#https://github.com/tu-usuario/tu-proyecto
```

Automáticamente se crea un entorno con PHP, Node.js, Composer, y el proyecto corriendo.

---

## 💻 Solución C: Entorno 100% Portable en USB (Sin Internet)

Si no hay internet confiable en el aula, esta solución permite llevar todo el entorno en una memoria USB. **No requiere permisos de administrador** ya que todo se ejecuta de forma portable.

### 🛠️ Herramientas Portables (Descargar previamente en casa)

| Herramienta                     | Descripción                                                                          | Descarga                                                                                                           |
| :------------------------------ | :------------------------------------------------------------------------------------ | :----------------------------------------------------------------------------------------------------------------- |
| **Laragon Portable**      | Servidor local portátil con PHP 8.3, MySQL, Apache, Composer, Node.js todo incluido. | [laragon.org/download](https://laragon.org/download/) (versión Portable)                                           |
| **VS Code Portable**      | Editor de código sin instalación.                                                   | [code.visualstudio.com](https://code.visualstudio.com/docs/editor/portable) → descargar `.zip`, no el instalador |
| **DB Browser for SQLite** | GUI para SQLite portable (`.zip`).                                                  | [sqlitebrowser.org](https://sqlitebrowser.org/dl/) → descargar la versión **PortableApp**                   |
| **Git Portable**          | Control de versiones sin instalación.                                                | [git-scm.com](https://git-scm.com/downloads/win) → versión **Portable**                                     |

### 📁 Estructura de la USB

```
USB (D:\)
├── Laragon\               ← Servidor local portable
│   ├── bin\
│   │   ├── php\php-8.3\
│   │   ├── mysql\
│   │   ├── composer\
│   │   └── nodejs\
│   └── www\
│       └── proyecto\      ← Tu proyecto Laravel (clonar aquí)
├── VSCode-Portable\       ← Editor portable
├── DBBrowser-SQLite\      ← GUI para SQLite
└── Git-Portable\          ← Git portable
```

### 🎓 Instrucciones para cada Aprendiz

1. **Conectar la USB** al PC del aula.
2. **Abrir `Laragon\laragon.exe`** → clic en **"Start All"** (inicia Apache + MySQL sin instalación).
3. **Abrir `VSCode-Portable\Code.exe`** → Abrir la carpeta `Laragon\www\proyecto`.
4. **Abrir terminal en VS Code** y ejecutar:

```powershell
# Configurar PHP en el PATH temporal de la sesión
$env:PATH = "D:\Laragon\bin\php\php-8.3;D:\Laragon\bin\composer;D:\Laragon\bin\nodejs;D:\Git-Portable\bin;$env:PATH"

# Clonar el proyecto (solo la primera vez)
git clone https://github.com/tu-usuario/tu-proyecto .

# Instalar todo con un solo comando
composer setup

# Iniciar el servidor
php artisan serve
```

> [!TIP]
> **`composer setup`** ejecuta automáticamente: `composer install` → copia `.env.example` → genera key → ejecuta migraciones → `npm install` → `npm run build`. ¡Un solo comando en vez de seis!

> [!TIP]
> **Laragon es la mejor opción portable** porque:
>
> - No necesita permisos de administrador.
> - Incluye PHP, MySQL, Composer, Node.js y Git en un solo paquete.
> - Tiene interfaz gráfica propia.
> - Soporta SSL, virtual hosts y múltiples versiones de PHP.

---

## 🗄️ Solución para Base de Datos: GUI sin Permisos de Admin

### Opción 1: DB Browser for SQLite (Portable — ⭐ Recomendada con SQLite)

**No requiere instalación.** Descarga el `.zip` portable, descomprime y ejecuta.

- **Descarga:** [sqlitebrowser.org/dl](https://sqlitebrowser.org/dl/) → **"DB Browser for SQLite - PortableApp"**
- **Uso:** Abre el archivo `database/database.sqlite` de tu proyecto directamente.
- Permite ver tablas, ejecutar consultas SQL, editar registros y exportar datos visualmente.

### Opción 2: Extensión SQLite en VS Code (Sin instalar nada extra)

Instala la extensión directamente desde VS Code (no requiere admin):

1. Abre VS Code → `Ctrl + Shift + X` → buscar **"SQLite Viewer"** o **"Database Client"**.
2. Instalar **"Database Client JDBC"** (`cweijan.vscode-database-client2`).
3. En el panel lateral aparecerá **"Database"** → clic en **"+"** → seleccionar **SQLite** → navegar a `database/database.sqlite`.
4. Desde ahí puedes explorar tablas, ejecutar queries y ver datos en una interfaz gráfica integrada en VS Code.

### Opción 3: phpMyAdmin Web (Si usan MySQL con Laragon)

Laragon incluye phpMyAdmin por defecto. Solo abre el navegador y entra a:

```
http://localhost/phpmyadmin
```

### Opción 4: HeidiSQL Portable (MySQL/MariaDB)

Descarga la versión portable (`.zip`) de [heidisql.com](https://www.heidisql.com/download.php). Es un cliente de base de datos ligero y no requiere instalación.

---

## 📋 Flujo de Trabajo Recomendado para el Grupo

### Si hay Internet confiable → Usar **GitHub Codespaces** (Solución A)

```
┌───────────────────────────────────────────────────────────────┐
│  FLUJO CON CODESPACES                                         │
│                                                               │
│  Instructor                     Aprendices                    │
│  ─────────                      ──────────                    │
│  1. Sube proyecto a GitHub      1. Import o Fork del repo     │
│  2. Configura devcontainer      2. Crear Codespace en SU repo │
│  3. Comparte URL del repo       3. ¡Todo se instala solo!     │
│                                 4. Trabajar en el código      │
│                                 5. git push a SU repo         │
│                                 6. Ver app en el navegador    │
│                                 7. Ver BD con Database Client │
└───────────────────────────────────────────────────────────────┘
```

### Si NO hay Internet → Usar **USB Portable con Laragon** (Solución C)

```
┌─────────────────────────────────────────────────────────┐
│  FLUJO CON USB PORTABLE                                 │
│                                                         │
│  Instructor                   Aprendices                │
│  ─────────                    ──────────                │
│  1. Prepara USB con           1. Conectar USB           │
│     Laragon + VS Code         2. Abrir Laragon          │
│     + proyecto clonado        3. Abrir VS Code          │
│  2. Clona tantas USBs         4. ¡Trabajar!             │
│     como aprendices           5. Guardar en USB         │
│  3. Reparte en clase          6. En casa: git push      │
└─────────────────────────────────────────────────────────┘
```

---

## ⚡ Comparativa de Soluciones

| Criterio                               |    ☁️ Codespaces    |         ☁️ Gitpod         |    💻 USB Portable    |
| :------------------------------------- | :--------------------: | :-------------------------: | :--------------------: |
| **Requiere Internet**            |         ✅ Sí         |           ✅ Sí           |         ❌ No         |
| **Permisos de Admin**            |         ❌ No         |            ❌ No            |         ❌ No         |
| **Costo**                        |    Gratis (60h/mes)    |      Gratis (50h/mes)      |         Gratis         |
| **Instalación en PC**           |        Ninguna        |           Ninguna           |        Ninguna        |
| **Configuración inicial**       |    ⚡ Una sola vez    |       ⚡ Una sola vez       |    🔧 Preparar USBs    |
| **Entorno idéntico para todos** |         ✅ Sí         |           ✅ Sí           |         ✅ Sí         |
| **Soporte MySQL**                |         ✅ Sí         |           ✅ Sí           |         ✅ Sí         |
| **Soporte SQLite GUI**           | ✅ Extensión VS Code |    ✅ Extensión VS Code    | ✅ DB Browser portable |
| **Git integrado**                |         ✅ Sí         |           ✅ Sí           |    ✅ Git portable    |
| **Rendimiento**                  | Bueno (depende de red) |   Bueno (depende de red)   |  ⚡ Excelente (local)  |
| **Persistencia de datos**        | ✅ Codespace persiste | ⚠️ Se borra tras 14 días |      ✅ En la USB      |

> [!IMPORTANT]
> **Recomendación Final:**
>
> - Si el aula tiene internet estable → **GitHub Codespaces** (Solución A). Es la opción más rápida, cero fricción y todos trabajan con el mismo entorno exacto.
> - Si el internet es intermitente o no hay → **Laragon Portable en USB** (Solución C). Cada aprendiz tiene su entorno completo en la memoria USB.
> - Para la **base de datos**: usar **SQLite + extensión Database Client en VS Code** elimina la necesidad de DataGrip, phpMyAdmin o cualquier otra herramienta externa.
