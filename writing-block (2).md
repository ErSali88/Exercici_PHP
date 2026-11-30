# README – Documentación de JavaScript (`app.js`)

## 1. Introducción

El archivo `app.js` contiene la lógica principal de la aplicación de gestión de tareas. Se encarga de gestionar los usuarios, iniciar y cerrar sesión, crear y modificar tareas, eliminarlas y cambiar su estado mediante arrastrar y soltar.

Los datos se guardan en `localStorage`, por lo que permanecen almacenados aunque se cierre el navegador.

## 2. Variables principales

- `usuarios`: almacena los usuarios registrados.
- `tareas`: contiene todas las tareas.
- `sesion`: guarda el usuario que ha iniciado sesión.
- `idEditando`: identifica la tarea que se está modificando.
- `estados`: define los tres estados posibles: pendiente, en curso y finalizada.

## 3. Almacenamiento de datos

- `cargarDatos()`: recupera usuarios y tareas de `localStorage`.
- `guardarDatos()`: guarda los datos actuales utilizando `JSON.stringify()`.

Estas funciones permiten conservar la información entre sesiones.

## 4. Gestión de usuarios

- `buscarUsuario(id)`: busca un usuario por su identificador.
- `cambiarForm`: permite alternar entre el formulario de inicio de sesión y el de registro.
- El formulario de inicio de sesión comprueba el nombre y la contraseña.
- El formulario de registro valida que la contraseña tenga al menos tres caracteres y que el nombre de usuario no esté repetido.
- El botón de cerrar sesión finaliza la sesión actual.

## 5. Mostrar la aplicación

- `mostrarApp()`: muestra la aplicación y adapta su contenido según el rol del usuario.
- `rellenarSelect()`: carga los usuarios disponibles en el selector de asignación de tareas.
- `pintarTareas()`: muestra las tareas, actualiza los contadores y las organiza según su estado.

Los administradores pueden ver todas las tareas, mientras que los usuarios normales solamente ven las suyas.

## 6. Gestión de tareas (CRUD)

La aplicación permite realizar las operaciones principales:

- **Crear:** añade una tarea nueva con título, descripción, usuario asignado y estado inicial pendiente.
- **Leer:** muestra las tareas mediante tarjetas.
- **Actualizar:** permite modificar los datos de una tarea.
- **Eliminar:** solicita confirmación y borra la tarea seleccionada.

Funciones principales:

- `crearTarjeta(t, esAdmin)`: genera visualmente cada tarjeta.
- `editarTarea(t)`: carga los datos de una tarea en el formulario.
- `cancelarEdicion()`: cancela la modificación y restablece el formulario.
- `eliminarTarea(id)`: elimina una tarea por su identificador.

## 7. Arrastrar y soltar (Drag & Drop)

La aplicación permite cambiar el estado de las tareas arrastrando sus tarjetas entre las columnas.

- `dragstart`: inicia el arrastre y guarda el identificador de la tarea.
- `dragend`: finaliza el arrastre.
- `dragover`: permite soltar la tarjeta en una columna.
- `dragleave`: elimina el efecto visual de la columna.
- `drop`: recoge la tarea soltada y actualiza su estado.
- `cambiarEstado(id, nuevoEstado)`: modifica el estado de la tarea y guarda los cambios.

## 8. Inicialización de la aplicación

Al final del archivo se ejecutan las siguientes acciones:

1. Se cargan los datos almacenados.
2. Se comprueba si existe un administrador.
3. Si no existe, se crea uno con las credenciales iniciales `admin` / `admin`.
4. Se comprueba si había una sesión anterior.
5. Si el usuario sigue existiendo, se muestra directamente la aplicación.

## 9. Conclusión

El archivo `app.js` reúne toda la funcionalidad de la aplicación: gestión de usuarios, autenticación, almacenamiento local y operaciones CRUD de tareas. También incorpora permisos según el rol y la posibilidad de cambiar el estado de las tareas mediante Drag & Drop.

**Importante:** este proyecto utiliza `localStorage` y almacena las contraseñas sin cifrar. Es adecuado como ejercicio de aprendizaje, pero no como sistema de autenticación para una aplicación real.