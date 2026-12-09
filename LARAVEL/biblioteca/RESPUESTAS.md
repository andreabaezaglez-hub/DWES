Ejercicio 1.3 · Jugar con los lotes

¿Cuál es la diferencia entre rollback, reset, refresh y fresh?

migrate:rollback: deshace el último lote de migraciones ejecutado, utilizando el método down() de cada migración.

migrate:reset: revierte todas las migraciones ejecutadas, utilizando sus métodos down().

migrate:refresh: revierte todas las migraciones y después vuelve a ejecutarlas desde el principio.

migrate:fresh: elimina todas las tablas de la base de datos y vuelve a ejecutar todas las migraciones.

¿Qué comando no ejecuta nunca los métodos down()?

El comando migrate:fresh, porque elimina directamente las tablas de la base de datos 
en lugar de utilizar los métodos down() de las migraciones.



Ejercicio 1.4 · Detectar un error en down()
¿Qué consecuencias puede tener un método down() incorrecto cuando se trabaja en equipo?

Si el método down() tiene un nombre de tabla incorrecto, puede no eliminar la tabla que debería borrar. Laravel puede marcar la migración como revertida aunque la tabla siga existiendo, dejando la base de datos en un estado incoherente.

Esto puede provocar errores al volver a ejecutar la migración, porque la tabla ya existe, y diferencias entre las bases de datos de los miembros del equipo. Por eso es importante comprobar que los métodos up() y down() realizan correctamente las operaciones inversas.