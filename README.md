# TP02 Rick & Morty App Laravel

Trabajo Practico N°2 de DAW

Aplicacion web hecha con Laravel que usa la base de datos del TP01 para consultar los personajes,
episodios y ubicaciones de Rick and Morty. Tiene un explorador publico, registro y login de usuarios
y listas personalizadas para los usuarios registrados.


## Parte 1: Explorador

Alumno: Valeria Moraschetti.

(Falta completar)


## Parte 2: Base de datos, registro y login

Alumno: Josefina Acevedo.

Archivos:

- database/migrations/2026_11_23_222338_create_user_lists_table.php: crea la tabla de listas.
- database/migrations/2026_11_23_222340_create_character_user_list_table.php: crea la tabla de personajes de cada lista.
- database/migrations/2026_11_23_222342_create_episode_user_list_table.php: crea la tabla de episodios de cada lista.
- app/Http/Controllers/AuthController.php: registro, login y logout.
- resources/views/auth/register.blade.php: formulario de registro.
- resources/views/auth/login.blade.php: formulario de login.
- routes/web.php: rutas de registro, login y logout (desde "REGISTRO Y LOGIN").
- Menu de las paginas: links de Ingresar, Registrarse y Salir (bloque `@auth`).
- .env.example: archivo de configuracion de ejemplo.

### Tablas

Se usa la base `rickandmorty` del TP01 sin cambiar sus tablas (characters, episodes, locations y
character_episode). Las tablas nuevas se crean con migraciones de Laravel:

- users: usuarios registrados (la trae Laravel).
- user_lists: listas de cada usuario (id, name, type, user_id).
- character_user_list: que personajes tiene cada lista (user_list_id, character_id).
- episode_user_list: que episodios tiene cada lista (user_list_id, episode_id).

Importante:

- type puede ser 'characters' o 'episodes', segun que guarda la lista.
- character_user_list y episode_user_list tienen clave primaria compuesta, asi no se puede repetir
  un personaje o episodio en la misma lista.
- Si se borra una lista se borran sus elementos, y si se borra un usuario se borran sus listas.
- La tabla se llama user_lists porque `list` es una palabra reservada de PHP.
- character_id y episode_id son `integer` porque los id del TP01 son INT.
- Las migraciones solo agregan tablas, asi que el importador del TP01 sigue funcionando.

### Registro y login

- Para registrarse se pide nombre, email y contraseña. Se valida que el email no este repetido y que
  la contraseña tenga al menos 8 caracteres.
- La contraseña se guarda encriptada con `Hash::make()`.
- El login se hace con `Auth::attempt()` y el logout con `Auth::logout()`.
- Las paginas de login y registro usan el middleware `guest` y el logout usa `auth`.
- El explorador sigue siendo publico, no hace falta iniciar sesion.


## Parte 3: Listas personalizadas

Alumno: Ignacio Oroño.

### Funcionalidades implementadas

- Creación de listas personales de personajes o episodios.
- Visualización, modificación y eliminación de listas.
- Incorporación y eliminación de elementos.
- Prevención de elementos duplicados dentro de una lista.
- Navegación hacia el detalle de personajes y episodios.
- Restricción de acceso a las listas mediante autenticación.
- Validación de propiedad en todas las operaciones.

### Implementación técnica

Se utilizó el modelo UserList y el controlador
UserListController, siguiendo la arquitectura MVC de Laravel.

Las relaciones entre listas, personajes y episodios se
gestionan mediante relaciones Eloquent de muchos a muchos.

Las rutas están protegidas mediante el middleware auth.
Cada operación verifica que la lista pertenezca al usuario
autenticado.

### Pruebas realizadas

- Creación de listas de ambos tipos.
- Incorporación y eliminación de elementos.
- Prevención de personajes duplicados.
- Modificación y eliminación de listas.
- Restricción de acceso a listas de otros usuarios.
- Redirección al inicio de sesión de usuarios no autenticados.

### Uso de inteligencia artificial

Durante el desarrollo de las listas personalizadas utilicé ChatGPT como herramienta de apoyo para:

- Orientarme en la implementación del modelo y controlador siguiendo la arquitectura MVC de Laravel.
- Comprender el funcionamiento de las relaciones de muchos a muchos mediante Eloquent.
- Implementar las validaciones y restricciones de acceso a las listas.
- Resolver errores durante la configuración y ejecución del proyecto.
- Revisar el código y realizar pruebas de funcionamiento.

Decidí utilizar esta herramienta porque me permitió comprender mejor el funcionamiento de Laravel, resolver dudas durante el desarrollo y reducir posibles errores en la implementación.

Incorporé manualmente los fragmentos de código sugeridos, revisando su funcionamiento y adaptándolos a la estructura existente del proyecto, procurando no modificar las funcionalidades desarrolladas por mis compañeras.

También realicé pruebas en mi entorno local para verificar la creación, modificación y eliminación de listas, la incorporación de elementos, la prevención de duplicados y las restricciones de acceso entre usuarios.

Considero que el uso de inteligencia artificial me permitió agilizar el desarrollo y, al mismo tiempo, adquirir conocimientos sobre el framework y las herramientas utilizadas. La utilicé como un recurso de asistencia y aprendizaje, participando activamente en la implementación y tomando las decisiones finales sobre el código incorporado.

## Como usarlo

Requisitos: PHP 8.2 o mas nuevo (el de XAMPP sirve) con las extensiones `pdo_mysql` y `zip`
activadas, Composer y MySQL con la base `rickandmorty` del TP01 cargada.

1. Abrir una terminal en la carpeta del proyecto y ejecutar `composer install`.
2. Copiar `.env.example` y llamarlo `.env`.
3. En `.env`, poner la contraseña de MySQL de cada uno en `DB_PASSWORD`.
4. Ejecutar `php artisan key:generate`.
5. Ejecutar `php artisan migrate` para crear las tablas nuevas.
6. Ejecutar `php artisan serve`.
7. Entrar a http://localhost:8000
