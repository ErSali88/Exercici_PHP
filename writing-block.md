# README – Documentación de JavaScript (`app.js`)

## 1. Introducción

El archivo `app.js` contiene la lógica de la aplicación de gestión de tareas. Permite registrar usuarios, iniciar sesión, crear tareas, editarlas, eliminarlas y cambiar su estado mediante Drag & Drop.

Los datos se almacenan en `localStorage` para conservarlos aunque se cierre el navegador.

## 2. Variables principales

```javascript
let usuarios = [];
let tareas = [];
let sesion = null;
let idEditando = null;

const estados = ["pendiente", "encurso", "finalizada"];
```

Estas variables almacenan la información principal de la aplicación.

**Explicación:**

1. `usuarios`: guarda los usuarios registrados.
2. `tareas`: almacena todas las tareas.
3. `sesion`: guarda el identificador del usuario que ha iniciado sesión.
4. `idEditando`: identifica la tarea que se está modificando.
5. `estados`: contiene los tres estados posibles de las tareas.

## 3. Almacenamiento de datos

### 3.1. Función cargarDatos()

```javascript
function cargarDatos() {
  usuarios = JSON.parse(localStorage.getItem("usuarios")) || [];
  tareas = JSON.parse(localStorage.getItem("tareas")) || [];
  sesion = JSON.parse(localStorage.getItem("sesion"));
}
```

Esta función recupera la información guardada en el almacenamiento local del navegador.

**Explicación:**

1. Recupera los usuarios almacenados.
2. Recupera las tareas almacenadas.
3. Recupera la sesión del usuario.
4. Si no existen usuarios o tareas guardados, utiliza un array vacío.

### 3.2. Función guardarDatos()

```javascript
function guardarDatos() {
  localStorage.setItem("usuarios", JSON.stringify(usuarios));
  localStorage.setItem("tareas", JSON.stringify(tareas));
  localStorage.setItem("sesion", JSON.stringify(sesion));
}
```

Esta función guarda la información actual de la aplicación en `localStorage`.

**Explicación:**

1. `JSON.stringify()` convierte los datos en texto.
2. `localStorage.setItem()` guarda cada elemento.
3. Se almacenan los usuarios, las tareas y la sesión.

### 3.3. Función buscarUsuario(id)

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

## 4. Inicio de sesión y registro

### 4.1. Obtener los elementos del formulario

```javascript
const formLogin = document.getElementById("formLogin");
const formRegistro = document.getElementById("formRegistro");
const mensajeAcceso = document.getElementById("mensajeAcceso");
const cambiarForm = document.getElementById("cambiarForm");
```

Estas constantes permiten acceder desde JavaScript a los elementos HTML relacionados con el inicio de sesión y el registro.

**Explicación:**

1. `formLogin` obtiene el formulario de inicio de sesión.
2. `formRegistro` obtiene el formulario de registro.
3. `mensajeAcceso` permite mostrar mensajes de error o confirmación.
4. `cambiarForm` obtiene el enlace para alternar entre formularios.

### 4.2. Cambiar entre inicio de sesión y registro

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

Esta función permite alternar entre el formulario de inicio de sesión y el de registro.

**Explicación:**

1. Detecta cuándo el usuario hace clic en el enlace.
2. `preventDefault()` evita el comportamiento predeterminado del enlace.
3. `classList.toggle()` añade o elimina la clase `oculto`.
4. Limpia los mensajes anteriores.
5. Cambia el texto del enlace según el formulario que esté visible.

### 4.3. Comprobar el inicio de sesión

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

Esta función comprueba si el nombre y la contraseña introducidos corresponden a un usuario registrado.

**Explicación:**

1. Evita que el formulario recargue la página.
2. Obtiene el nombre y la contraseña introducidos.
3. Recorre el array de usuarios.
4. Comprueba que ambos datos coincidan.
5. Si son correctos, guarda la sesión, limpia el formulario y muestra la aplicación.
6. Si no coinciden, muestra un mensaje de error.

### 4.4. Registrar un usuario

```javascript
formRegistro.addEventListener("submit", function (e) {
  e.preventDefault();
  const nombre = document.getElementById("regUsuario").value;
  const clave = document.getElementById("regClave").value;

  if (clave.length < 3) {
    mensajeAcceso.className = "mensaje";
    mensajeAcceso.textContent = "La contraseña debe tener al menos 3 caracteres";
    return;
  }

  for (let i = 0; i < usuarios.length; i++) {
    if (usuarios[i].nombre === nombre) {
      mensajeAcceso.className = "mensaje";
      mensajeAcceso.textContent = "Ese usuario ya existe";
      return;
    }
  }

  usuarios.push({ id: Date.now(), nombre: nombre, clave: clave, rol: "usuario" });
  guardarDatos();
  formRegistro.reset();

  formRegistro.classList.add("oculto");
  formLogin.classList.remove("oculto");
  cambiarForm.textContent = "¿No tienes cuenta? Regístrate";
  mensajeAcceso.className = "mensaje ok";
  mensajeAcceso.textContent = "Cuenta creada. Ya puedes iniciar sesión";
});
```

Esta función permite crear una cuenta nueva.

**Explicación:**

1. Obtiene el nombre y la contraseña del formulario.
2. Comprueba que la contraseña tenga al menos tres caracteres.
3. Recorre los usuarios para comprobar que el nombre no esté repetido.
4. Si todo es correcto, añade el usuario al array.
5. `Date.now()` genera un identificador basado en la fecha y hora actuales.
6. Guarda los datos y limpia el formulario.
7. Vuelve al formulario de inicio de sesión y muestra un mensaje de confirmación.

### 4.5. Cerrar sesión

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

**Explicación:**

1. Pone la variable `sesion` a `null`.
2. Guarda los cambios.
3. Cancela cualquier edición de tarea pendiente.
4. Oculta la pantalla principal.
5. Vuelve a mostrar la pantalla de acceso.

## 5. Pantalla principal

### 5.1. Función mostrarApp()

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

Esta función muestra la aplicación y adapta su contenido según el rol del usuario.

**Explicación:**

1. Busca al usuario que ha iniciado sesión.
2. Oculta la pantalla de acceso y muestra la aplicación.
3. Muestra el nombre y el rol del usuario.
4. Si es administrador, muestra el formulario para crear tareas.
5. Si es un usuario normal, oculta dicho formulario.
6. Ejecuta `rellenarSelect()` y `pintarTareas()`.

### 5.2. Función rellenarSelect()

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

Esta función rellena el selector de usuarios que aparece en el formulario de tareas.

**Explicación:**

1. Obtiene el selector HTML.
2. Elimina las opciones anteriores.
3. Recorre todos los usuarios registrados.
4. Comprueba que el usuario tenga el rol `usuario`.
5. Crea una opción con su identificador y nombre.
6. Añade la opción al selector.

## 6. Mostrar las tareas

### 6.1. Función pintarTareas()

```javascript
function pintarTareas() {
  const usuario = buscarUsuario(sesion);
  const contador = { pendiente: 0, encurso: 0, finalizada: 0 };

  for (let i = 0; i < estados.length; i++) {
    document.getElementById("lista-" + estados[i]).innerHTML = "";
  }

  for (let i = 0; i < tareas.length; i++) {
    const t = tareas[i];

    if (usuario.rol === "admin" || t.usuarioId === usuario.id) {
      const tarjeta = crearTarjeta(t, usuario.rol === "admin");
      document.getElementById("lista-" + t.estado).appendChild(tarjeta);
      contador[t.estado]++;
    }
  }

  for (let i = 0; i < estados.length; i++) {
    document.getElementById("cont-" + estados[i]).textContent = contador[estados[i]];
  }
}
```

Esta función muestra las tareas en sus columnas correspondientes y actualiza los contadores.

**Explicación:**

1. Obtiene el usuario de la sesión.
2. Inicializa los contadores de los tres estados.
3. Limpia las listas de tareas anteriores.
4. Recorre todas las tareas.
5. El administrador puede ver todas; los usuarios normales solo ven las suyas.
6. Crea una tarjeta para cada tarea visible.
7. Añade la tarjeta a la columna correspondiente.
8. Actualiza el número de tareas de cada columna.

### 6.2. Función crearTarjeta(t, esAdmin)

```javascript
function crearTarjeta(t, esAdmin) {
  const tarjeta = document.createElement("div");
  tarjeta.className = "tarea estado-" + t.estado;
  tarjeta.draggable = true;

  const asignado = buscarUsuario(t.usuarioId);
  let nombreAsignado = "sin asignar";

  if (asignado !== null) {
    nombreAsignado = asignado.nombre;
  }

  tarjeta.innerHTML =
    "<h3></h3>" +
    "<p></p>" +
    '<p class="meta"></p>';

  tarjeta.children[0].textContent = t.titulo;
  tarjeta.children[1].textContent = t.descripcion;
  tarjeta.children[2].textContent = "Asignada a: " + nombreAsignado + " | Estado: " + t.estado;

  tarjeta.addEventListener("dragstart", function (e) {
    e.dataTransfer.setData("text", t.id);
    tarjeta.classList.add("arrastrando");
  });

  tarjeta.addEventListener("dragend", function () {
    tarjeta.classList.remove("arrastrando");
  });

  if (esAdmin) {
    const btnEditar = document.createElement("button");
    btnEditar.textContent = "Editar";
    btnEditar.addEventListener("click", function () {
      editarTarea(t);
    });

    const btnEliminar = document.createElement("button");
    btnEliminar.textContent = "Eliminar";
    btnEliminar.className = "btn-eliminar";
    btnEliminar.addEventListener("click", function () {
      eliminarTarea(t.id);
    });

    const acciones = document.createElement("div");
    acciones.className = "acciones";
    acciones.appendChild(btnEditar);
    acciones.appendChild(btnEliminar);
    tarjeta.appendChild(acciones);
  }

  return tarjeta;
}
```

Esta función crea visualmente una tarjeta para cada tarea.

**Explicación:**

1. Crea un elemento `div` para representar la tarea.
2. Añade clases CSS según su estado.
3. Busca el usuario al que está asignada.
4. Introduce el título, la descripción y los datos de la tarea.
5. Permite arrastrar la tarjeta mediante `draggable = true`.
6. Si comienza el arrastre, guarda el identificador de la tarea.
7. Si termina el arrastre, elimina la clase visual correspondiente.
8. Si el usuario es administrador, añade los botones Editar y Eliminar.
9. Devuelve la tarjeta creada mediante `return`.

## 7. Crear, editar y eliminar tareas

### 7.1. Obtener el formulario de tareas

```javascript
const formTarea = document.getElementById("formTarea");
```

Esta constante obtiene el formulario HTML que utiliza el administrador para crear y modificar tareas.

### 7.2. Crear o actualizar una tarea

```javascript
formTarea.addEventListener("submit", function (e) {
  e.preventDefault();
  const titulo = document.getElementById("tareaTitulo").value;
  const descripcion = document.getElementById("tareaDescripcion").value;
  const usuarioId = parseInt(document.getElementById("tareaUsuario").value);

  if (isNaN(usuarioId)) {
    alert("Primero tiene que haber algún usuario registrado");
    return;
  }

  if (idEditando === null) {
    tareas.push({
      id: Date.now(),
      titulo: titulo,
      descripcion: descripcion,
      usuarioId: usuarioId,
      estado: "pendiente"
    });
  } else {
    for (let i = 0; i < tareas.length; i++) {
      if (tareas[i].id === idEditando) {
        tareas[i].titulo = titulo;
        tareas[i].descripcion = descripcion;
        tareas[i].usuarioId = usuarioId;
      }
    }
  }

  guardarDatos();
  cancelarEdicion();
  pintarTareas();
});
```

Esta función permite crear una tarea nueva o guardar los cambios de una tarea existente.

**Explicación:**

1. Evita que el formulario recargue la página.
2. Obtiene el título, la descripción y el usuario asignado.
3. `parseInt()` convierte el identificador del usuario en un número.
4. `isNaN()` comprueba que exista un identificador válido.
5. Si `idEditando` es `null`, crea una tarea nueva con estado pendiente.
6. Si se está editando, busca la tarea y modifica sus datos.
7. Guarda los cambios, limpia el formulario y actualiza las tarjetas.

### 7.3. Función editarTarea(t)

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

Esta función carga los datos de una tarea en el formulario para poder modificarla.

**Explicación:**

1. Guarda el identificador de la tarea en `idEditando`.
2. Introduce los datos actuales en los campos del formulario.
3. Cambia el título del formulario.
4. Cambia el texto del botón para indicar que se guardarán cambios.
5. Muestra el botón para cancelar la edición.

### 7.4. Función cancelarEdicion()

```javascript
function cancelarEdicion() {
  idEditando = null;
  formTarea.reset();
  document.getElementById("tituloForm").textContent = "Nueva tarea";
  document.getElementById("btnGuardarTarea").textContent = "Crear tarea";
  document.getElementById("btnCancelarEdicion").classList.add("oculto");
}
```

Esta función cancela la edición de una tarea y devuelve el formulario a su estado inicial.

**Explicación:**

1. Pone `idEditando` a `null` para indicar que no se está editando ninguna tarea.
2. Limpia los campos del formulario.
3. Restablece el título y el texto del botón.
4. Oculta el botón de cancelar edición.

### 7.5. Activar el botón de cancelar

```javascript
document.getElementById("btnCancelarEdicion").addEventListener("click", cancelarEdicion);
```

Esta instrucción detecta cuándo se pulsa el botón de cancelar edición y ejecuta la función `cancelarEdicion()`.

### 7.6. Función eliminarTarea(id)

```javascript
function eliminarTarea(id) {
  if (!confirm("¿Seguro que quieres eliminar esta tarea?")) {
    return;
  }

  for (let i = 0; i < tareas.length; i++) {
    if (tareas[i].id === id) {
      tareas.splice(i, 1);
      break;
    }
  }

  guardarDatos();
  pintarTareas();
}
```

Esta función elimina una tarea utilizando su identificador.

**Explicación:**

1. Muestra una ventana de confirmación.
2. Si el usuario cancela, la función termina con `return`.
3. Recorre el array de tareas.
4. Busca la tarea cuyo identificador coincide.
5. `splice(i, 1)` elimina esa tarea del array.
6. `break` termina el bucle.
7. Guarda los cambios y vuelve a mostrar las tareas.

## 8. Drag & Drop (arrastrar y soltar)

### 8.1. Detectar las columnas y sus eventos

```javascript
for (let i = 0; i < estados.length; i++) {
  const estado = estados[i];
  const columna = document.getElementById("col-" + estado);

  columna.addEventListener("dragover", function (e) {
    e.preventDefault();
    columna.classList.add("sobre");
  });

  columna.addEventListener("dragleave", function () {
    columna.classList.remove("sobre");
  });

  columna.addEventListener("drop", function (e) {
    e.preventDefault();
    columna.classList.remove("sobre");
    const id = parseInt(e.dataTransfer.getData("text"));
    cambiarEstado(id, estado);
  });
}
```

Este bloque permite detectar cuándo se arrastra una tarea sobre una columna.

**Explicación:**

1. Recorre los tres estados definidos en `estados`.
2. Obtiene la columna correspondiente a cada estado.
3. `dragover` permite soltar una tarjeta y añade un efecto visual.
4. `dragleave` elimina el efecto cuando se abandona la columna.
5. `drop` detecta cuándo se suelta la tarjeta.
6. Recupera el identificador de la tarea.
7. Ejecuta `cambiarEstado()` para actualizarla.

### 8.2. Función cambiarEstado(id, nuevoEstado)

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

Esta función cambia el estado de una tarea cuando se mueve entre columnas.

**Explicación:**

1. Busca al usuario que ha iniciado sesión.
2. Recorre todas las tareas.
3. Busca la tarea mediante su identificador.
4. Comprueba que el usuario sea administrador o que la tarea le pertenezca.
5. Cambia el estado por el nuevo estado recibido.
6. Guarda los cambios y actualiza la pantalla.

## 9. Inicio de la aplicación

### 9.1. Cargar los datos

```javascript
cargarDatos();
```

Ejecuta la función `cargarDatos()` para recuperar la información guardada en el navegador cuando se inicia la aplicación.

### 9.2. Comprobar si existe un administrador

```javascript
let hayAdmin = false;

for (let i = 0; i < usuarios.length; i++) {
  if (usuarios[i].rol === "admin") {
    hayAdmin = true;
  }
}

if (hayAdmin === false) {
  usuarios.push({ id: 1, nombre: "admin", clave: "admin", rol: "admin" });
  guardarDatos();
}
```

Este bloque comprueba si ya existe un usuario administrador.

**Explicación:**

1. Inicializa `hayAdmin` con el valor `false`.
2. Recorre todos los usuarios.
3. Comprueba si alguno tiene el rol `admin`.
4. Si no existe ninguno, crea un administrador con usuario y contraseña `admin`.
5. Guarda los datos para conservar ese usuario.

### 9.3. Recuperar una sesión anterior

```javascript
if (sesion !== null && buscarUsuario(sesion) !== null) {
  mostrarApp();
}
```

Este bloque comprueba si existe una sesión anterior válida.

**Explicación:**

1. Comprueba que `sesion` no sea `null`.
2. Busca si el usuario de esa sesión sigue existiendo.
3. Si se cumplen ambas condiciones, ejecuta `mostrarApp()`.
4. Así, el usuario puede entrar directamente sin iniciar sesión de nuevo.

## 10. Conclusión

El archivo `app.js` reúne toda la funcionalidad de la aplicación. Permite gestionar usuarios y tareas, controlar el acceso según el rol, guardar información en el navegador y cambiar el estado de las tareas mediante Drag & Drop.

**Nota:** Las contraseñas se almacenan sin cifrar en `localStorage`. Este sistema sirve como ejercicio de aprendizaje, pero no es adecuado para una aplicación real.