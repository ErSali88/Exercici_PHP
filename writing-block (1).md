# README – Documentación completa de JavaScript (app.js)

## 1. Introducción

El archivo `app.js` contiene toda la lógica de funcionamiento de la aplicación Gestor de tareas.

Está desarrollado en JavaScript y se encarga de gestionar los usuarios, las sesiones, las tareas y las diferentes acciones que se pueden realizar dentro de la aplicación.

Sus principales responsabilidades son:

- Registrar nuevos usuarios.
- Iniciar y cerrar sesiones.
- Diferenciar los permisos del administrador y los usuarios normales.
- Crear nuevas tareas.
- Consultar y visualizar las tareas.
- Editar tareas existentes.
- Eliminar tareas.
- Cambiar el estado de las tareas mediante Drag and Drop.
- Guardar y recuperar información utilizando `localStorage`.

---

# 2. Variables principales

Al principio del archivo encontramos las variables principales:

```javascript
let usuarios = [];
let tareas = [];
let sesion = null;
let idEditando = null;
```

Estas variables almacenan la información que utiliza la aplicación durante su funcionamiento.

### usuarios

```javascript
let usuarios = [];
```

Es un array que almacena todos los usuarios registrados.

Cada usuario contiene:

- `id`: identificador del usuario.
- `nombre`: nombre de usuario.
- `clave`: contraseña.
- `rol`: tipo de usuario (admin o usuario).

### tareas

```javascript
let tareas = [];
```

Es un array que almacena todas las tareas creadas.

Cada tarea contiene:

- `id`: identificador de la tarea.
- `titulo`: título de la tarea.
- `descripcion`: descripción.
- `usuarioId`: identificador del usuario asignado.
- `estado`: situación actual de la tarea.

### sesion

```javascript
let sesion = null;
```

Almacena el identificador del usuario que ha iniciado sesión.

Si su valor es `null`, significa que no hay ninguna sesión activa.

### idEditando

```javascript
let idEditando = null;
```

Almacena el identificador de la tarea que se está editando.

Si vale `null`, significa que no estamos modificando ninguna tarea y que el formulario se encuentra preparado para crear una nueva.

### Estados disponibles

```javascript
const estados = ["pendiente", "encurso", "finalizada"];
```

Define los tres estados posibles de una tarea.

Se utiliza para recorrer las columnas y gestionar los diferentes estados de las tareas.

---

# 3. Almacenamiento de datos (localStorage)

La aplicación utiliza `localStorage` para guardar la información en el navegador.

Esto permite conservar los datos aunque se cierre o se recargue la página.

## 3.1. Función cargarDatos()

```javascript
function cargarDatos() {
  usuarios = JSON.parse(localStorage.getItem("usuarios")) || [];
  tareas = JSON.parse(localStorage.getItem("tareas")) || [];
  sesion = JSON.parse(localStorage.getItem("sesion"));
}
```

Esta función recupera la información que se había guardado anteriormente.

**Explicación:**

- `localStorage.getItem()`: recupera un dato almacenado en el navegador.
- `JSON.parse()`: convierte un texto JSON en un objeto o array de JavaScript.
- `|| []`: si no existen usuarios o tareas guardados, inicializa un array vacío.

La función recupera tres elementos:

1. Los usuarios registrados.
2. Las tareas existentes.
3. La sesión del usuario.

## 3.2. Función guardarDatos()

```javascript
function guardarDatos() {
  localStorage.setItem("usuarios", JSON.stringify(usuarios));
  localStorage.setItem("tareas", JSON.stringify(tareas));
  localStorage.setItem("sesion", JSON.stringify(sesion));
}
```

Esta función guarda la información actualizada en el navegador.

**Explicación:**

- `localStorage.setItem()`: guarda información utilizando una clave.
- `JSON.stringify()`: convierte los datos JavaScript en texto JSON para poder almacenarlos.

Se utiliza cada vez que se modifica información importante, como al registrar un usuario, crear una tarea, modificarla o cerrar sesión.

## 3.3. Función buscarUsuario(id)

```javascript
function buscarUsuario(id) {
  for (let i = 0; i < usuarios.length; i++) {
    if (usuarios[i].id === id) {
      return usuarios[i];
    }
  }

  return null;
}
```

Esta función busca un usuario dentro del array `usuarios` utilizando su identificador.

**Explicación:**

1. Recorre todos los usuarios mediante un bucle `for`.
2. Comprueba si el identificador coincide con el que estamos buscando.
3. Si encuentra al usuario, lo devuelve mediante `return`.
4. Si no encuentra ninguno, devuelve `null`.

Esta función se utiliza en diferentes partes de la aplicación para recuperar los datos de un usuario.

---

# 4. Inicio de sesión y registro

## 4.1. Obtener los elementos del formulario

```javascript
const formLogin = document.getElementById("formLogin");
const formRegistro = document.getElementById("formRegistro");
const mensajeAcceso = document.getElementById("mensajeAcceso");
const cambiarForm = document.getElementById("cambiarForm");
```

Se utilizan `document.getElementById()` para obtener elementos HTML mediante sus identificadores.

Se guardan en constantes para poder utilizarlos posteriormente sin tener que buscarlos cada vez.

## 4.2. Cambiar entre inicio de sesión y registro

```javascript
cambiarForm.addEventListener("click", function (e) {
  e.preventDefault();

  formLogin.classList.toggle("oculto");
  formRegistro.classList.toggle("oculto");
  mensajeAcceso.textContent = "";

  if (formLogin.classList.contains("oculto")) {
    cambiarForm.textContent = "¿Ya tienes cuenta? Inicia sesión";
  } else {
    cambiarForm.textContent = "¿No tienes cuenta? Regístrate";
  }
});
```

Esta función permite alternar entre el formulario de inicio de sesión y el formulario de registro.

**Explicación:**

- `addEventListener("click")`: detecta cuando el usuario pulsa el enlace.
- `e.preventDefault()`: evita el comportamiento predeterminado del enlace.
- `classList.toggle()`: añade o elimina una clase CSS.
- `textContent`: modifica el texto de un elemento.
- `classList.contains()`: comprueba si un elemento tiene una clase determinada.

También cambia el texto del enlace dependiendo del formulario que esté visible.

## 4.3. Formulario de inicio de sesión

```javascript
formLogin.addEventListener("submit", function (e) {
  e.preventDefault();

  const nombre = document.getElementById("loginUsuario").value;
  const clave = document.getElementById("loginClave").value;

  for (let i = 0; i < usuarios.length; i++) {
    if (usuarios[i].nombre === nombre && usuarios[i].clave === clave) {
      sesion = usuarios[i].id;
      guardarDatos();
      formLogin.reset();
      mensajeAcceso.textContent = "";
      mostrarApp();
      return;
    }
  }

  mensajeAcceso.className = "mensaje";
  mensajeAcceso.textContent = "Usuario o contraseña incorrectos";
});
```

Esta función comprueba si los datos introducidos corresponden a un usuario registrado.

**Funcionamiento paso a paso:**

1. Detecta el envío del formulario mediante el evento `submit`.
2. Evita que la página se recargue.
3. Recupera el nombre y la contraseña introducidos.
4. Recorre el array de usuarios.
5. Comprueba que coincidan tanto el nombre como la contraseña.
6. Si los datos son correctos, guarda el identificador del usuario en `sesion`.
7. Guarda los datos mediante `guardarDatos()`.
8. Limpia el formulario con `reset()`.
9. Ejecuta `mostrarApp()` para acceder a la aplicación.
10. Si no encuentra ninguna coincidencia, muestra un mensaje de error.

El operador `&&` significa AND y obliga a que las dos condiciones sean verdaderas.

## 4.4. Formulario de registro

```javascript
formRegistro.addEventListener("submit", function (e) {
  e.preventDefault();

  const nombre = document.getElementById("regUsuario").value;
  const clave = document.getElementById("regClave").value;
```

Esta parte recupera los datos introducidos por el usuario que quiere registrarse.

### Comprobar la contraseña

```javascript
if (clave.length < 3) {
  mensajeAcceso.className = "mensaje";
  mensajeAcceso.textContent = "La contraseña debe tener al menos 3 caracteres";
  return;
}
```

Comprueba que la contraseña tenga como mínimo tres caracteres.

- `.length`: obtiene la longitud del texto.
- `< 3`: comprueba si tiene menos de tres caracteres.
- `return`: detiene el registro si no cumple la condición.

### Comprobar si el usuario ya existe

```javascript
for (let i = 0; i < usuarios.length; i++) {
  if (usuarios[i].nombre === nombre) {
    mensajeAcceso.className = "mensaje";
    mensajeAcceso.textContent = "Ese usuario ya existe";
    return;
  }
}
```

Recorre los usuarios registrados para comprobar que el nombre elegido no esté utilizado.

Si encuentra un usuario con el mismo nombre, muestra un mensaje y cancela el registro.

### Crear el usuario

```javascript
usuarios.push({
  id: Date.now(),
  nombre: nombre,
  clave: clave,
  rol: "usuario"
});
```

Añade un nuevo usuario al array.

**Propiedades del usuario:**

- `id`: identificador generado con `Date.now()`.
- `nombre`: nombre introducido.
- `clave`: contraseña introducida.
- `rol`: establece el tipo de usuario como `usuario`.

`push()` añade un elemento al final de un array.

Después se guardan los datos, se limpia el formulario y se vuelve al formulario de inicio de sesión.

Finalmente se muestra un mensaje de confirmación.

---

# 5. Cerrar sesión

```javascript
document.getElementById("btnSalir").addEventListener("click", function () {
  sesion = null;
  guardarDatos();
  cancelarEdicion();

  document.getElementById("pantallaApp").classList.add("oculto");
  document.getElementById("pantallaAcceso").classList.remove("oculto");
});
```

Esta función permite cerrar la sesión del usuario actual.

**Funcionamiento:**

1. Cambia la variable `sesion` a `null`.
2. Guarda el cambio en `localStorage`.
3. Cancela cualquier edición que estuviera activa.
4. Oculta la pantalla principal.
5. Muestra nuevamente la pantalla de acceso.

Se utiliza `classList.add()` para ocultar elementos y `classList.remove()` para volver a mostrarlos.

---

# 6. Pantalla principal de la aplicación

## 6.1. Función mostrarApp()

```javascript
function mostrarApp() {
  const usuario = buscarUsuario(sesion);

  document.getElementById("pantallaAcceso").classList.add("oculto");
  document.getElementById("pantallaApp").classList.remove("oculto");
  document.getElementById("infoSesion").textContent = usuario.nombre + " (" + usuario.rol + ")";

  if (usuario.rol === "admin") {
    document.getElementById("formTarea").classList.remove("oculto");
  } else {
    document.getElementById("formTarea").classList.add("oculto");
  }

  rellenarSelect();
  pintarTareas();
}
```

Esta función muestra la aplicación después de iniciar sesión correctamente.

**Funcionamiento:**

1. Busca los datos del usuario conectado.
2. Oculta la pantalla de acceso.
3. Muestra la pantalla principal.
4. Muestra el nombre y el rol del usuario.
5. Comprueba si el usuario es administrador.
6. Si es administrador, muestra el formulario de tareas.
7. Si es un usuario normal, mantiene el formulario oculto.
8. Ejecuta `rellenarSelect()` y `pintarTareas()`.

Es una de las funciones principales porque prepara toda la interfaz dependiendo del usuario conectado.

## 6.2. Función rellenarSelect()

```javascript
function rellenarSelect() {
  const select = document.getElementById("tareaUsuario");
  select.innerHTML = "";

  for (let i = 0; i < usuarios.length; i++) {
    if (usuarios[i].rol === "usuario") {
      const opcion = document.createElement("option");
      opcion.value = usuarios[i].id;
      opcion.textContent = usuarios[i].nombre;
      select.appendChild(opcion);
    }
  }
}
```

Esta función introduce los usuarios normales dentro del selector del formulario de tareas.

**Funcionamiento:**

1. Obtiene el selector HTML.
2. Limpia las opciones anteriores.
3. Recorre todos los usuarios.
4. Comprueba que tengan el rol `usuario`.
5. Crea una nueva opción mediante `document.createElement()`.
6. Asigna el identificador del usuario a `value`.
7. Introduce el nombre del usuario como texto.
8. Añade la opción al selector mediante `appendChild()`.

Los administradores no aparecen en este selector porque las tareas se asignan a usuarios normales.

---

# 7. Mostrar las tareas

## 7.1. Función pintarTareas()

```javascript
function pintarTareas() {
  const usuario = buscarUsuario(sesion);
  const contador = { pendiente: 0, encurso: 0, finalizada: 0 };
```

Esta función se encarga de mostrar las tareas en sus correspondientes columnas y actualizar los contadores.

Primero identifica al usuario conectado y crea un objeto para contar las tareas de cada estado.

### Limpiar las columnas

```javascript
for (let i = 0; i < estados.length; i++) {
  document.getElementById("lista-" + estados[i]).innerHTML = "";
}
```

Recorre los tres estados y limpia las listas antes de volver a dibujar las tareas.

Esto evita que las tarjetas aparezcan duplicadas cuando se actualiza el panel.

### Mostrar las tareas

```javascript
for (let i = 0; i < tareas.length; i++) {
  const t = tareas[i];

  if (usuario.rol === "admin" || t.usuarioId === usuario.id) {
    const tarjeta = crearTarjeta(t, usuario.rol === "admin");
    document.getElementById("lista-" + t.estado).appendChild(tarjeta);
    contador[t.estado]++;
  }
}
```

Recorre todas las tareas y comprueba quién puede visualizarlas.

- El administrador puede ver todas las tareas.
- Los usuarios normales solamente pueden ver las tareas que tienen asignadas.

Para mostrar cada tarea se ejecuta `crearTarjeta()`.

Después se introduce la tarjeta en la columna correspondiente y se incrementa su contador.

El operador `||` significa OR: basta con que una de las condiciones sea verdadera.

### Actualizar los contadores

```javascript
for (let i = 0; i < estados.length; i++) {
  document.getElementById("cont-" + estados[i]).textContent = contador[estados[i]];
}
```

Actualiza los números que aparecen junto a los nombres de las columnas.

## 7.2. Función crearTarjeta(t, esAdmin)

```javascript
function crearTarjeta(t, esAdmin) {
  const tarjeta = document.createElement("div");
  tarjeta.className = "tarea estado-" + t.estado;
  tarjeta.draggable = true;
```

Esta función crea dinámicamente una tarjeta HTML para cada tarea.

Recibe dos parámetros:

- `t`: contiene la información de la tarea.
- `esAdmin`: indica si el usuario conectado es administrador.

La tarjeta recibe una clase CSS dependiendo de su estado y se habilita para poder arrastrarla.

### Obtener el usuario asignado

```javascript
const asignado = buscarUsuario(t.usuarioId);
let nombreAsignado = "sin asignar";

if (asignado !== null) {
  nombreAsignado = asignado.nombre;
}
```

Busca el usuario que tiene asignada la tarea.

Si encuentra al usuario, muestra su nombre. Si no lo encuentra, utiliza el texto `sin asignar`.

### Crear el contenido de la tarjeta

```javascript
tarjeta.innerHTML =
  "<h3></h3>" +
  "<p></p>" +
  '<p class="meta"></p>';

tarjeta.children[0].textContent = t.titulo;
tarjeta.children[1].textContent = t.descripcion;
tarjeta.children[2].textContent = "Asignada a: " + nombreAsignado + " | Estado: " + t.estado;
```

Primero crea tres elementos HTML:

- Un encabezado para el título.
- Un párrafo para la descripción.
- Un párrafo para la información adicional.

Después introduce los datos de la tarea utilizando `textContent`.

### Evento dragstart

```javascript
tarjeta.addEventListener("dragstart", function (e) {
  e.dataTransfer.setData("text", t.id);
  tarjeta.classList.add("arrastrando");
});
```

Se ejecuta cuando comienza a arrastrarse una tarjeta.

- `dragstart`: detecta el inicio del arrastre.
- `dataTransfer.setData()`: guarda el identificador de la tarea que se está arrastrando.
- `classList.add()`: añade una clase CSS para aplicar el efecto visual.

### Evento dragend

```javascript
tarjeta.addEventListener("dragend", function () {
  tarjeta.classList.remove("arrastrando");
});
```

Se ejecuta cuando termina el arrastre y elimina el efecto visual aplicado anteriormente.

### Botones de administrador

```javascript
if (esAdmin) {
```

Comprueba si el usuario es administrador.

Si lo es, crea los botones de edición y eliminación.

**Botón editar:**

```javascript
btnEditar.addEventListener("click", function () {
  editarTarea(t);
});
```

Ejecuta `editarTarea()` y carga la información de la tarea en el formulario.

**Botón eliminar:**

```javascript
btnEliminar.addEventListener("click", function () {
  eliminarTarea(t.id);
});
```

Ejecuta `eliminarTarea()` utilizando el identificador de la tarea.

Finalmente, los botones se introducen dentro de un contenedor llamado `acciones`.

La función devuelve la tarjeta completa:

```javascript
return tarjeta;
```

---

# 8. Crear, editar y eliminar tareas (CRUD)

CRUD corresponde a las operaciones básicas de gestión de datos:

- Create: crear.
- Read: consultar.
- Update: actualizar.
- Delete: eliminar.

En este proyecto se utilizan para gestionar las tareas.

## 8.1. Obtener el formulario

```javascript
const formTarea = document.getElementById("formTarea");
```

Obtiene el formulario HTML donde se introducen los datos de las tareas.

## 8.2. Crear o actualizar una tarea

```javascript
formTarea.addEventListener("submit", function (e) {
  e.preventDefault();

  const titulo = document.getElementById("tareaTitulo").value;
  const descripcion = document.getElementById("tareaDescripcion").value;
  const usuarioId = parseInt(document.getElementById("tareaUsuario").value);
```

Esta función detecta el envío del formulario y recupera sus datos.

`parseInt()` convierte el identificador seleccionado en un número entero.

### Comprobar que exista un usuario

```javascript
if (isNaN(usuarioId)) {
  alert("Primero tiene que haber algún usuario registrado");
  return;
}
```

`isNaN()` comprueba si el valor no es un número válido.

Si no hay ningún usuario disponible, muestra una alerta y detiene la operación.

### Crear una tarea nueva

```javascript
if (idEditando === null) {
  tareas.push({
    id: Date.now(),
    titulo: titulo,
    descripcion: descripcion,
    usuarioId: usuarioId,
    estado: "pendiente"
  });
}
```

Si `idEditando` es `null`, significa que estamos creando una tarea nueva.

Se añade al array `tareas` con sus correspondientes propiedades.

Todas las tareas nuevas empiezan con el estado `pendiente`.

### Actualizar una tarea existente

```javascript
else {
  for (let i = 0; i < tareas.length; i++) {
    if (tareas[i].id === idEditando) {
      tareas[i].titulo = titulo;
      tareas[i].descripcion = descripcion;
      tareas[i].usuarioId = usuarioId;
    }
  }
}
```

Si existe un identificador en `idEditando`, significa que estamos modificando una tarea.

Se recorre el array hasta encontrar la tarea correspondiente y se actualizan sus datos.

El estado no cambia porque no se modifica en este bloque.

### Guardar los cambios

```javascript
guardarDatos();
cancelarEdicion();
pintarTareas();
```

Después de crear o actualizar una tarea:

1. Se guardan los cambios.
2. Se limpia el formulario.
3. Se actualiza la pantalla.

## 8.3. Función editarTarea(t)

```javascript
function editarTarea(t) {
  idEditando = t.id;

  document.getElementById("tareaTitulo").value = t.titulo;
  document.getElementById("tareaDescripcion").value = t.descripcion;
  document.getElementById("tareaUsuario").value = t.usuarioId;

  document.getElementById("tituloForm").textContent = "Editar tarea";
  document.getElementById("btnGuardarTarea").textContent = "Guardar cambios";
  document.getElementById("btnCancelarEdicion").classList.remove("oculto");
}
```

Esta función prepara el formulario para modificar una tarea existente.

**Funcionamiento:**

1. Guarda el identificador de la tarea.
2. Introduce el título actual.
3. Introduce la descripción.
4. Selecciona el usuario asignado.
5. Cambia el título del formulario.
6. Cambia el texto del botón principal.
7. Muestra el botón de cancelar.

## 8.4. Función cancelarEdicion()

```javascript
function cancelarEdicion() {
  idEditando = null;
  formTarea.reset();

  document.getElementById("tituloForm").textContent = "Nueva tarea";
  document.getElementById("btnGuardarTarea").textContent = "Crear tarea";
  document.getElementById("btnCancelarEdicion").classList.add("oculto");
}
```

Esta función cancela la edición y devuelve el formulario a su estado inicial.

- `idEditando = null`: deja de existir una tarea seleccionada para editar.
- `reset()`: limpia los campos.
- Se recupera el título original.
- Se recupera el texto del botón.
- Se oculta el botón de cancelar.

También se conecta con el botón correspondiente:

```javascript
document.getElementById("btnCancelarEdicion").addEventListener("click", cancelarEdicion);
```

## 8.5. Función eliminarTarea(id)

```javascript
function eliminarTarea(id) {
  if (!confirm("¿Seguro que quieres eliminar esta tarea?")) {
    return;
  }
```

Esta función elimina una tarea utilizando su identificador.

Primero muestra una ventana de confirmación.

Si el usuario cancela la operación, la función termina.

### Eliminar la tarea del array

```javascript
for (let i = 0; i < tareas.length; i++) {
  if (tareas[i].id === id) {
    tareas.splice(i, 1);
    break;
  }
}
```

Recorre todas las tareas hasta encontrar el identificador correspondiente.

- `splice(i, 1)`: elimina un elemento de la posición indicada.
- `break`: detiene el bucle después de eliminar la tarea.

Finalmente:

```javascript
guardarDatos();
pintarTareas();
```

Guarda los cambios y actualiza la pantalla.

---

# 9. Sistema Drag and Drop

El sistema Drag and Drop permite cambiar el estado de una tarea arrastrando su tarjeta de una columna a otra.

## 9.1. Preparar las columnas

```javascript
for (let i = 0; i < estados.length; i++) {
  const estado = estados[i];
  const columna = document.getElementById("col-" + estado);
```

Recorre los tres estados y obtiene la columna HTML correspondiente.

## 9.2. Evento dragover

```javascript
columna.addEventListener("dragover", function (e) {
  e.preventDefault();
  columna.classList.add("sobre");
});
```

Se ejecuta cuando una tarjeta pasa por encima de una columna.

`e.preventDefault()` permite que el elemento pueda soltarse dentro de esa columna.

También añade la clase `sobre` para destacar visualmente la zona.

## 9.3. Evento dragleave

```javascript
columna.addEventListener("dragleave", function () {
  columna.classList.remove("sobre");
});
```

Se ejecuta cuando la tarjeta deja de estar encima de la columna.

Elimina el resaltado visual.

## 9.4. Evento drop

```javascript
columna.addEventListener("drop", function (e) {
  e.preventDefault();
  columna.classList.remove("sobre");

  const id = parseInt(e.dataTransfer.getData("text"));
  cambiarEstado(id, estado);
});
```

Se ejecuta cuando se suelta una tarea dentro de una columna.

**Funcionamiento:**

1. Evita el comportamiento predeterminado.
2. Elimina el resaltado de la columna.
3. Recupera el identificador de la tarea arrastrada.
4. Convierte el identificador en un número.
5. Ejecuta `cambiarEstado()`.

## 9.5. Función cambiarEstado(id, nuevoEstado)

```javascript
function cambiarEstado(id, nuevoEstado) {
  const usuario = buscarUsuario(sesion);

  for (let i = 0; i < tareas.length; i++) {
    if (tareas[i].id === id) {
      if (usuario.rol === "admin" || tareas[i].usuarioId === usuario.id) {
        tareas[i].estado = nuevoEstado;
      }
    }
  }

  guardarDatos();
  pintarTareas();
}
```

Esta función modifica el estado de una tarea.

Recibe dos parámetros:

- `id`: identificador de la tarea.
- `nuevoEstado`: estado al que se quiere cambiar.

Primero busca al usuario conectado.

Después recorre todas las tareas hasta encontrar la correspondiente.

Comprueba los permisos:

- El administrador puede cambiar el estado de cualquier tarea.
- El usuario normal solamente puede cambiar el estado de sus propias tareas.

Si tiene permiso, modifica la propiedad `estado`.

Finalmente guarda los cambios y actualiza el panel.

---

# 10. Inicialización de la aplicación

Esta parte del código se ejecuta al cargar el archivo JavaScript.

## 10.1. Recuperar los datos

```javascript
cargarDatos();
```

Recupera los usuarios, las tareas y la sesión almacenados anteriormente en el navegador.

## 10.2. Comprobar si existe un administrador

```javascript
let hayAdmin = false;

for (let i = 0; i < usuarios.length; i++) {
  if (usuarios[i].rol === "admin") {
    hayAdmin = true;
  }
}
```

Inicialmente se supone que no existe ningún administrador.

Se recorren todos los usuarios para comprobar si alguno tiene el rol `admin`.

Si encuentra uno, la variable `hayAdmin` cambia a `true`.

## 10.3. Crear el administrador inicial

```javascript
if (hayAdmin === false) {
  usuarios.push({
    id: 1,
    nombre: "admin",
    clave: "admin",
    rol: "admin"
  });

  guardarDatos();
}
```

Si no existe ningún administrador, se crea automáticamente uno con estas credenciales:

- Usuario: `admin`.
- Contraseña: `admin`.
- Rol: `admin`.

Esta cuenta permite administrar la aplicación desde el primer momento.

## 10.4. Recuperar una sesión anterior

```javascript
if (sesion !== null && buscarUsuario(sesion) !== null) {
  mostrarApp();
}
```

Comprueba si existe una sesión guardada y si el usuario correspondiente todavía existe.

Si ambas condiciones se cumplen, ejecuta `mostrarApp()`.

De esta manera, el usuario puede continuar dentro de la aplicación después de recargar la página.

---

# 11. Resumen de todas las funciones

En esta tabla aparecen todas las funciones principales del archivo `app.js` y su responsabilidad.

| Función | Para qué sirve |
|---|---|
| `cargarDatos()` | Recupera la información de localStorage. |
| `guardarDatos()` | Guarda usuarios, tareas y sesión. |
| `buscarUsuario(id)` | Busca un usuario por su identificador. |
| `mostrarApp()` | Muestra la aplicación y comprueba el rol. |
| `rellenarSelect()` | Introduce usuarios en el selector de asignación. |
| `pintarTareas()` | Muestra las tareas y actualiza los contadores. |
| `crearTarjeta(t, esAdmin)` | Construye una tarjeta para cada tarea. |
| `editarTarea(t)` | Carga una tarea en el formulario de edición. |
| `cancelarEdicion()` | Cancela la edición y limpia el formulario. |
| `eliminarTarea(id)` | Elimina una tarea del array. |
| `cambiarEstado(id, nuevoEstado)` | Modifica el estado de una tarea. |

Además de estas funciones, existen varios eventos que ejecutan operaciones directamente, como los formularios de login y registro, el cierre de sesión y los eventos Drag and Drop.

---

# 12. Métodos y conceptos de JavaScript utilizados

| Método o concepto | Explicación |
|---|---|
| `getElementById()` | Busca un elemento HTML por su ID. |
| `addEventListener()` | Añade un evento a un elemento. |
| `preventDefault()` | Evita el comportamiento predeterminado de un evento. |
| `classList.add()` | Añade una clase CSS. |
| `classList.remove()` | Elimina una clase CSS. |
| `classList.toggle()` | Añade o elimina una clase. |
| `classList.contains()` | Comprueba si existe una clase. |
| `textContent` | Modifica o recupera texto. |
| `innerHTML` | Modifica el contenido HTML. |
| `createElement()` | Crea un elemento HTML. |
| `appendChild()` | Añade un elemento dentro de otro. |
| `push()` | Añade elementos a un array. |
| `splice()` | Elimina o modifica elementos de un array. |
| `length` | Devuelve la longitud de un array o texto. |
| `reset()` | Limpia los campos de un formulario. |
| `parseInt()` | Convierte un valor en número entero. |
| `isNaN()` | Comprueba si un valor no es un número válido. |
| `Date.now()` | Obtiene la fecha y hora actual en milisegundos. |
| `JSON.parse()` | Convierte texto JSON en datos JavaScript. |
| `JSON.stringify()` | Convierte datos JavaScript en texto JSON. |
| `localStorage.getItem()` | Recupera datos del navegador. |
| `localStorage.setItem()` | Guarda datos en el navegador. |
| `confirm()` | Muestra una ventana de confirmación. |
| `return` | Devuelve un valor o finaliza una función. |
| `break` | Finaliza un bucle. |
| `for` | Recorre elementos mediante un bucle. |
| `if / else` | Permite tomar decisiones. |
| `===` | Compara valores y tipos. |
| `!==` | Comprueba si dos valores son diferentes. |
| `&&` | Operador lógico AND. |
| `||` | Operador lógico OR. |

---

# 13. Consideraciones importantes

El código actual tiene algunas limitaciones que es importante conocer:

1. Las contraseñas se guardan directamente en `localStorage`, sin cifrado ni hash.
2. Los datos se almacenan únicamente en el navegador donde se utiliza la aplicación.
3. Si se elimina el almacenamiento local, se pueden perder los usuarios y las tareas.
4. El administrador inicial utiliza las credenciales `admin/admin`.
5. Los permisos se controlan mediante JavaScript en el navegador y no mediante un servidor seguro.
6. No existe una base de datos externa ni un backend.

Estas limitaciones no impiden que la aplicación funcione como ejercicio de desarrollo web, pero deben tenerse en cuenta si se quisiera utilizar en un entorno real.

---

# 14. Conclusión

El archivo `app.js` es el núcleo funcional del proyecto Gestor de tareas.

A través de sus funciones permite gestionar usuarios, controlar sesiones, administrar tareas y actualizar la información de forma dinámica.

Los principales conocimientos de JavaScript aplicados son:

- Declaración de variables y constantes.
- Creación y utilización de funciones.
- Arrays y objetos.
- Bucles y condicionales.
- Manipulación del DOM.
- Gestión de eventos.
- Formularios.
- Almacenamiento local.
- Conversión de datos JSON.
- Operaciones CRUD.
- Drag and Drop.
- Control de roles y permisos.

El objetivo principal es utilizar JavaScript para convertir una estructura HTML estática en una aplicación interactiva donde los usuarios puedan gestionar sus propias tareas y el administrador pueda controlar el conjunto de la aplicación.