
# 🌍 Proyecto Tierra Media API REST – Proyecto Laravel

📚 **Asignatura:** Desarrollo Full Stack

🧙‍♂️ **Universo:** Tolkien – Tierra Media

🛠 **Tecnologías:** Laravel · PHP · SQLite · Postman · WSL

👤 **Autor:** Alberto Jiménez Rodríguez

👤 **Profesor:** Alfredo Moreno Vozmediano

📅 **Estado:** ✅ API funcional + Tests superados

---

## 📸 ENTORNO PRINCIPAL DEL PROYECTO EN VSCODE

![Entorno principal del proyecto en VS Code](POSTMAN/entornoVsCodeLaravel.png) 
 
👉 Carpetas importantes marcadas:

- `Controllers`
- `Models`
- `routes/api.php`
- `database/migrations`
- `database/seeders`
- carpeta `POSTMAN`

---

## 🧠 Objetivo del proyecto

Construir un **API REST completa** sobre la Tierra Media que permita:

- Operaciones **CRUD** (Create, Read, Update, Delete)
- Gestión de **relaciones entre entidades**
- Implementación de **endpoints opcionales**
- Verificación mediante **colecciones de Postman**
- Entrega profesional y estructurada

---

## 🖥️ Entorno de trabajo

### 🐧 WSL (Windows Subsystem for Linux)

El proyecto se ha desarrollado **íntegramente dentro de WSL**, lo que permite:

- Entorno Linux real
- Mejor compatibilidad con PHP y Laravel
- Uso directo de comandos `php`, `composer`, `artisan`

📌 **Ruta típica del proyecto:**

```bash
/home/usuario/Proyectos/ProyectoTierraMedia

```

---

## 🚀 Creación del proyecto Laravel

```bash
composer create-project laravel/laravel ProyectoTierraMedia
cd ProyectoTierraMedia

```

Configuración inicial:

- Base de datos **SQLite**
- Archivo `database/database.sqlite`
- Configuración en `.env`

```
DB_CONNECTION=sqlite
DB_DATABASE=/ruta/al/proyecto/database/database.sqlite

```

---

## 🗂️ Estructura del proyecto (visión general)

```
app/
 ├── Http/Controllers
 ├── Models

database/
 ├── migrations
 ├── seeders

routes/
 └── api.php

POSTMAN/
 ├── colecciones
 └── pruebas

```

👉 **Todo organizado y limpio**, sin archivos ajenos en `routes/`.

---

## 🧱 Modelo de datos (Entidades)

### Entidades principales:

- 🌍 **Region**
- 🏰 **Realm**
- 🧝 **Hero**
- 👹 **Creature**
- 💍 **Artifact**

### Relaciones:

- Region ➜ tiene muchos Realms
- Region ➜ tiene muchas Creatures
- Realm ➜ tiene muchos Heroes
- Realm ➜ tiene muchos Artifacts
- Hero ↔ Artifact ➜ relación **Many-to-Many** (`artifact_hero`)

---

## 🧬 Migraciones

Las migraciones definen la estructura de la base de datos.

Se crearon migraciones para:

- Todas las entidades
- Tabla pivote `artifact_hero`
- Claves foráneas y borrado en cascada

```bash
php artisan migrate

```

---

## 🌱 Seeders (Datos iniciales)

Se añadieron seeders para cargar datos reales del universo Tolkien:

- Regiones
- Reinos
- Héroes
- Criaturas
- Artefactos
- Relación artefacto–héroe

```bash
php artisan db:seed

```

Esto permite **probar el API desde el primer momento**.

---

## 🧠 Controladores

Cada entidad tiene su controlador correspondiente:

- `RegionController`
- `RealmController`
- `HeroController`
- `CreatureController`
- `ArtifactController`
- `ArtifactHeroController` (tabla pivote)

Responsabilidades:

- CRUD completo
- Gestión de relaciones
- Endpoints opcionales
- Respuestas JSON claras y coherentes

---

## 🛣️ Rutas del API (`routes/api.php`)

Se usan **apiResource** para el CRUD estándar:

```php
Route::apiResource('regions',RegionController::class);
Route::apiResource('realms',RealmController::class);
Route::apiResource('heroes',HeroController::class);
Route::apiResource('creatures',CreatureController::class);
Route::apiResource('artifacts',ArtifactController::class);

```

### Endpoints adicionales:

- `heroes/{id}/artifacts`
- `realms/{id}/heroes`
- `regions/{id}/creatures`
- `heroes-alive`
- `creatures-dangerous`
- `artifacts-top`

---

## ▶️ Comandos útiles durante el desarrollo

```bash
php artisan down
php artisan optimize:clear
php artisan route:clear
php artisan config:clear
php artisan view:clear
composer dump-autoload
php artisan up
php artisan serve

```

Servidor:

```
http://127.0.0.1:8000

```

---

## 🧪 Testing con Postman

### 📁 Organización

```
POSTMAN/
├── colecciones
│   ├── tierra_media_api_rest.postman_collection.json (profesor)
│   └── tierra_media_alberto.postman_collection.json (propia)
└── pruebas
    ├── PruebasProfesor
    └── PruebasAlberto

```

---

## 🧪 Colección del profesor

✔️ Se ejecutaron **todos los tests**

✔️ 0 errores

✔️ CRUD + relaciones + endpoints opcionales

### 📸 Capturas – Pruebas del profesor

**Estado previo a la ejecución de tests:**

![PrePruebas](POSTMAN/pruebas/PruebasProfesor/PrePruebas.png)

**Resultados correctos de la colección del profesor (parte 1):**

![Pruebas OK 1](POSTMAN/pruebas/PruebasProfesor/PruebasOK1.png)

**Resultados correctos de la colección del profesor (parte 2):**

![Pruebas OK 2](POSTMAN/pruebas/PruebasProfesor/PruebasOK2.png)

---

## 🧪 Colección propia (Alberto)

Colección creada manualmente para:

- Probar endpoints principales
- Probar endpoints opcionales
- Validar funcionamiento general del API

### 📸 Capturas – Colección propia (Alberto)

**Estado inicial antes de ejecutar la colección propia:**

![Antes de las pruebas](POSTMAN/pruebas/PruebasAlberto/AntesDePruebas.png)

**Resultados correctos de la colección propia creada por el alumno:**

![Pruebas OK Alberto](POSTMAN/pruebas/PruebasAlberto/PruebasOKAlberto.png)


---

## 🏁 Conclusión

✅ API REST completamente funcional

✅ Tests del profesor superados

✅ Colección propia creada

✅ Proyecto bien estructurado

✅ Preparado para entrega y defensa en clase