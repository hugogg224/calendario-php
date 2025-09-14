//Este es un archivo de lectura acerca del proyecto

//En el archivo database.php dentro de la carpeta config realizamos la conexión inicial hacia la base de datos, la cual  constantemente fue usada dentro de nuestros archivos en models.

//En los models tenemos las peticiones y funciones hechas a la base de datos a través del metodo POST, el cual permite enviar las peticiones de manera más privada. Tenemos el modelo de la tabla de eventos(create para generarel evento, fin by id para editar, udpate y delete para las modificaciones y remover) y de la tabla usuarios(para el login y register, donde ciframos las contraseñas para mayor seguridad)

//En los controladores usamos las funciones creadas en los modelos, donde colocamos la lógica que queremos proveerle al sistema.

//En las vistas se muestra la interfaz y los espacios para obtener los datos que se procesarán en los controladores y serán pasados a los modelos para integrarlos en la db.

********************************************************
*Si no nos logeamos no podemos crear eventos, solo verlos en el calendario

*Podemos registrarnos como estudiante o profesor y luego iniciar sesión

*Como estudiante o profesor podemos crear actividades

*Solo el usuario con rol de administrador puede editar o eliminar actividades
********************************************************
