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


Ejercicio 2.1 · Tabla libros

1. ¿Por qué isbn es string y no un entero?

Porque el ISBN es un identificador, no un número con el que vayamos a realizar operaciones matemáticas. Además, puede contener ceros iniciales y separadores, por lo que conviene almacenarlo como texto.

2. ¿Por qué precio es decimal y no float?

Porque decimal permite representar cantidades monetarias con precisión fija, evitando los errores de aproximación que pueden producir los números de coma flotante (float).


Ejercicio 2.2 · Tabla socios

1. ¿Qué columna añade softDeletes() y por qué tiene sentido en socios?

Añade la columna deleted_at, que almacena la fecha y hora en la que se elimina lógicamente un registro. Tiene sentido en socios porque permite conservar su información y mantener el historial de relaciones o préstamos, aunque ya no estén activos.

2. ¿Por qué tiene menos sentido aplicar borrado lógico a géneros?

Porque los géneros son datos de clasificación y referencia. No suelen necesitar un historial de eliminaciones como los socios. Si un género deja de utilizarse, puede ser suficiente con impedir que se siga seleccionando en nuevos registros.


Ejercicio 2.3 · Índices

1. ¿Cómo se llama por defecto el índice creado por Laravel?

Laravel genera automáticamente el nombre combinando el nombre de la tabla, las columnas utilizadas y el sufijo _index.

En este ejercicio:

libros_titulo_index

autores_apellidos_nombre_index

2. ¿Qué consultas puede optimizar el índice compuesto de autores?

Puede optimizar consultas que buscan autores por apellidos o por apellidos y nombre conjuntamente, respetando el orden de las columnas del índice.

3. ¿Qué consultas no puede optimizar de forma eficiente?

No está pensado para búsquedas únicamente por nombre, porque nombre es la segunda columna del índice y no se utiliza como primera condición de búsqueda.


Ejercicio 2.4 · Detección de errores

Error 1:
Se utiliza `unique` sin paréntesis. Es necesario llamar al método correctamente mediante `unique()` para crear el índice único.
$table->string('nombre')->unique();

Error 2:
Se llama a `default()` sin indicar ningún valor. El método necesita recibir un valor predeterminado, por ejemplo `default(0)`.
$table->integer('aforo')->nullable()->default(0);
Error 3:
En el método `down()` se intenta eliminar la tabla `sala`, pero la tabla creada se llama `salas`. Hay que utilizar el mismo nombre. Se puede utilizar `Schema::dropIfExists('salas')` para eliminarla si existe.
Schema::dropIfExists('salas');
