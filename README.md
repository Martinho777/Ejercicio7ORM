# Pokemon Lab - Laravel y Eloquent

## Descripción

Este proyecto modela un dominio inspirado en Pokémon usando Laravel y Eloquent. El sistema maneja regiones, hábitats, tipos, habilidades, movimientos, entrenadores, especies de Pokémon, ejemplares capturados, batallas y participaciones en batalla.

## Tecnologías utilizadas

- Laravel
- PHP
- Eloquent ORM
- MySQL
- Docker Compose
- TablePlus
- VS Code

## Tablas del proyecto

1. regions
2. habitats
3. pokemon_types
4. abilities
5. moves
6. trainers
7. pokemon_species
8. pokemon_instances
9. battles
10. battle_entries

## Relaciones principales

- Region tiene muchas PokemonSpecies.
- Habitat tiene muchas PokemonSpecies.
- PokemonType tiene muchas PokemonSpecies.
- Ability tiene muchas PokemonSpecies.
- Move tiene muchas PokemonSpecies.
- Trainer tiene muchos PokemonInstance.
- PokemonSpecies tiene muchos PokemonInstance.
- PokemonInstance pertenece a Trainer.
- PokemonInstance pertenece a PokemonSpecies.
- Battle tiene muchas BattleEntry.
- BattleEntry pertenece a Battle.
- BattleEntry pertenece a PokemonInstance.
- BattleEntry pertenece a Trainer.

## Configuración de base de datos

El proyecto usa MySQL en Docker. El archivo `docker-compose.yml` levanta un contenedor MySQL con la base de datos `pokemon_lab`.

Datos de conexión en el archivo `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=pokemon_lab
DB_USERNAME=pokemon_user
DB_PASSWORD=pokemon_pass
```

## Levantar Docker

```bash
docker compose up -d
```

## Correr migraciones

```bash
php artisan migrate
```

## Correr migraciones y seeders

```bash
php artisan migrate:fresh --seed
```

## Registros generados

El seeder genera más de 10,000 registros distribuidos entre regiones, hábitats, tipos, habilidades, movimientos, entrenadores, especies de Pokémon, ejemplares capturados, batallas y entradas de batalla.

## Consultas Eloquent

Las consultas se encuentran en el archivo `routes/web.php`, en la ruta:

```txt
/consultas-pokemon
```

Para probarlas, primero se ejecuta el servidor:

```bash
php artisan serve
```

Luego se abre en el navegador:

```txt
http://127.0.0.1:8000/consultas-pokemon
```

## Consultas implementadas

1. Pokémon de tipo Electric ordenados por velocidad.
2. Entrenadores con más Pokémon capturados y mínimo 3 medallas.
3. Ejemplares de nivel alto usando Eager Loading.
4. Batallas donde hubo daño alto.
5. Movimientos físicos con poder mayor o igual a 80.

## Eager Loading

Una de las consultas usa:

```php
with(['pokemonSpecies.type', 'trainer'])
```

Esto aplica Eager Loading para evitar el problema N+1. Se usa porque carga las relaciones necesarias desde el inicio, en lugar de hacer una consulta adicional por cada ejemplar de Pokémon.

## Autor

Martin Villatoro
