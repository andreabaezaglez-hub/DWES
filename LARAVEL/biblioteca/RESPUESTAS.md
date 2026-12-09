Ejercicio 1.3 · Jugar con los lotes

¿Cuál es la diferencia entre rollback, reset, refresh y fresh?

migrate:rollback: deshace el último lote de migraciones ejecutado, utilizando el método down() de cada migración.

migrate:reset: revierte todas las migraciones ejecutadas, utilizando sus métodos down().

migrate:refresh: revierte todas las migraciones y después vuelve a ejecutarlas desde el principio.

migrate:fresh: elimina todas las tablas de la base de datos y vuelve a ejecutar todas las migraciones.

¿Qué comando no ejecuta nunca los métodos down()?

El comando migrate:fresh, porque elimina directamente las tablas de la base de datos 
en lugar de utilizar los métodos down() de las migraciones.
