# Gestor de tareas

## 1. Descripción del proyecto

Este proyecto consiste en una aplicación web de gestión de tareas desarrollada utilizando HTML, CSS y JavaScript.

La aplicación permite registrar usuarios, iniciar sesión y gestionar tareas mediante un panel visual organizado en tres columnas:

- Pendientes.
- En curso.
- Finalizadas.

El sistema dispone de dos tipos de usuarios:

- **Administrador (admin):** puede crear, asignar, editar y eliminar tareas. También puede visualizar todas las tareas registradas.
- **Usuario:** puede visualizar sus propias tareas y cambiar su estado mediante el sistema de arrastrar y soltar (Drag and Drop).

Los datos se almacenan en el navegador mediante `localStorage`, por lo que no es necesario utilizar una base de datos externa.

---

## 2. Estructura del proyecto

El proyecto está formado por tres archivos principales:

```text
gestor-tareas/
│
├── index.html
├── style.css
└── app.js
```

### Función de cada archivo

| Archivo | Función |
|---|---|
| index.html | Contiene la estructura y los elementos de la aplicación. |
| style.css | Controla el diseño visual, los colores, los tamaños y la distribución. |
| app.js | Contiene toda la lógica: usuarios, sesiones, tareas y eventos. |

Los tres archivos están relacionados entre sí:

1. HTML crea los elementos que aparecen en pantalla.
2. CSS determina cómo se muestran esos elementos.
3. JavaScript controla su funcionamiento y modifica el contenido dinámicamente.

---

# 3. Archivo index.html

El archivo `index.html` contiene toda la estructura de la aplicación.

## 3.1. Configuración inicial

```html
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gestor de tareas</title>
  <link rel="stylesheet" href="style.css">
</head>
```

Explicación:

- `<!DOCTYPE html>`: indica que el documento utiliza HTML5.
- `<html lang="es">`: establece el idioma español.
- `<meta charset="UTF-8">`: permite utilizar caracteres especiales, como tildes y ñ.
- `<meta name="viewport">`: adapta la página al tamaño de la pantalla del dispositivo.
- `<title>`: establece el título que aparece en la pestaña del navegador.
- `<link rel="stylesheet">`: conecta el documento HTML con el archivo CSS.

## 3.2. Pantalla de acceso

```html
<section id="pantallaAcceso">
```

Esta sección contiene los formularios de inicio de sesión y registro.

### Formulario de inicio de sesión

```html
<form id="formLogin">
  <h2>Iniciar sesion</h2>
  <input type="text" id="loginUsuario" placeholder="Usuario" required>
  <input type="password" id="loginClave" placeholder="Contraseña" required>
  <button type="submit">Entrar</button>
</form>
```

Elementos:

- `form`: crea un formulario.
- `input type="text"`: permite introducir el nombre de usuario.
- `input type="password"`: permite introducir la contraseña ocultando visualmente sus caracteres.
- `placeholder`: muestra un texto orientativo dentro del campo.
- `required`: obliga a rellenar el campo antes de enviar el formulario.
- `button type="submit"`: envía el formulario.

Los identificadores `formLogin`, `loginUsuario` y `loginClave` permiten que JavaScript acceda posteriormente a estos elementos.

### Formulario de registro

```html
<form id="formRegistro" class="oculto">
```

Funciona de manera similar al formulario de acceso, pero permite crear una cuenta nueva.

La clase `oculto` hace que el formulario permanezca escondido inicialmente.

### Mensajes y cambio de formulario

```html
<p id="mensajeAcceso" class="mensaje"></p>
<a href="#" id="cambiarForm">No tienes cuenta? Registrate</a>
```

- `mensajeAcceso`: muestra mensajes de error o confirmación.
- `cambiarForm`: permite alternar entre el inicio de sesión y el registro.

## 3.3. Pantalla principal

```html
<section id="pantallaApp" class="oculto">
```

Es la sección que contiene el gestor de tareas. Inicialmente permanece oculta hasta que un usuario inicia sesión correctamente.

### Cabecera

```html
<header>
  <span id="infoSesion"></span>
  <button id="btnSalir">Salir</button>
</header>
```

- `header`: contiene la cabecera de la aplicación.
- `infoSesion`: muestra el nombre y el rol del usuario conectado.
- `btnSalir`: permite cerrar la sesión.

### Formulario de tareas

```html
<form id="formTarea" class="oculto">
```

Este formulario permite al administrador crear nuevas tareas o modificar las existentes.

Contiene:

- `tareaTitulo`: campo para introducir el título.
- `tareaDescripcion`: campo para escribir una descripción.
- `tareaUsuario`: selector para elegir al usuario al que se asignará la tarea.
- `btnGuardarTarea`: botón para crear una tarea o guardar los cambios.
- `btnCancelarEdicion`: botón para cancelar una modificación.

El formulario está oculto inicialmente porque solamente debe estar disponible para el administrador.

### Panel de tareas

```html
<main id="panel">
```

Es el panel principal que organiza las tareas en tres columnas.

**Columna de pendientes:**

```html
<div class="columna" id="col-pendiente">
  <h2>Pendientes
    <span id="cont-pendiente">0</span>
  </h2>
  <div id="lista-pendiente"></div>
</div>
```

**Columna en curso:**

```html
<div class="columna" id="col-encurso">
```

**Columna de finalizadas:**

```html
<div class="columna" id="col-finalizada">
```

Cada columna dispone de:

- Un identificador propio.
- Un título.
- Un contador de tareas.
- Un contenedor donde JavaScript introduce las tarjetas correspondientes.

### Conexión con JavaScript

```html
<script src="app.js"></script>
```

Esta línea conecta el documento HTML con el archivo JavaScript, que contiene toda la lógica de la aplicación.

---

# 4. Archivo style.css

El archivo CSS controla la apariencia visual de la aplicación.

## 4.1. Estilos generales

```css
body {
  font-family: Arial, sans-serif;
  background: #eeeeee;
  margin: 0;
}
```

- `font-family`: establece el tipo de letra.
- `background`: establece el color de fondo.
- `margin: 0`: elimina los márgenes predeterminados del navegador.

## 4.2. Clase oculto

```css
.oculto {
  display: none !important;
}
```

Oculta completamente cualquier elemento que tenga esta clase.

Se utiliza para controlar qué formularios y pantallas aparecen en cada momento.

`!important` hace que esta regla tenga prioridad frente a otras declaraciones de `display`.

## 4.3. Campos de formulario

```css
input, textarea, select {
  width: 100%;
  padding: 6px;
  margin-bottom: 8px;
  box-sizing: border-box;
}
```

Esta regla afecta a todos los campos de entrada, áreas de texto y selectores.

- `width: 100%`: ocupa todo el ancho disponible.
- `padding`: añade espacio interior.
- `margin-bottom`: separa los campos verticalmente.
- `box-sizing: border-box`: incluye el relleno y los bordes dentro del ancho total.

## 4.4. Botones

```css
button {
  padding: 6px 12px;
  cursor: pointer;
}
```

Añade espacio interior a los botones y cambia el cursor al pasar por encima.

## 4.5. Caja de acceso

```css
.caja {
  width: 300px;
  margin: 80px auto;
  padding: 20px;
  background: white;
  border: 1px solid #999999;
}
```

Define el diseño de la caja que contiene los formularios de acceso y registro.

- `width`: establece el ancho.
- `margin: 80px auto`: separa la caja de la parte superior y la centra horizontalmente.
- `padding`: crea espacio interior.
- `background`: establece el fondo blanco.
- `border`: añade un borde gris.

## 4.6. Mensajes

```css
.mensaje {
  color: red;
}

.mensaje.ok {
  color: green;
}
```

La clase `mensaje` muestra los errores en rojo.

La combinación `mensaje.ok` aplica el color verde cuando la operación se realiza correctamente.

## 4.7. Cabecera

```css
header {
  display: flex;
  justify-content: space-between;
  padding: 10px 20px;
  background: #2e5aac;
  color: white;
}
```

- `display: flex`: utiliza Flexbox para organizar los elementos.
- `justify-content: space-between`: separa los elementos hacia los extremos.
- `padding`: añade espacio interior.
- `background`: establece el fondo azul.
- `color`: establece el texto en blanco.

## 4.8. Formulario de tareas

```css
#formTarea {
  width: 500px;
  margin: 15px auto;
  padding: 15px;
  background: white;
  border: 1px solid #999999;
}
```

El símbolo `#` permite seleccionar un elemento mediante su identificador HTML.

Este estilo centra el formulario de creación y edición de tareas.

## 4.9. Botones del formulario

```css
.botones {
  display: flex;
  gap: 8px;
}
```

Organiza los botones horizontalmente y deja una separación de 8 píxeles entre ellos.

## 4.10. Panel principal

```css
#panel {
  display: flex;
  gap: 15px;
  padding: 15px;
}
```

Utiliza Flexbox para colocar las tres columnas una al lado de otra.

## 4.11. Columnas

```css
.columna {
  flex: 1;
  min-height: 300px;
  padding: 10px;
}
```

- `flex: 1`: permite que las columnas compartan el espacio disponible.
- `min-height`: establece una altura mínima.
- `padding`: añade espacio interior.

Cada columna tiene un color diferente:

```css
#col-pendiente {
  background: #fff9c4;
}

#col-encurso {
  background: #d6ebff;
}

#col-finalizada {
  background: #d9f2dc;
}
```

Esto permite identificar visualmente los diferentes estados de las tareas.

## 4.12. Efecto Drag and Drop

```css
.columna.sobre {
  outline: 2px dashed black;
}
```

Cuando una tarea se arrastra encima de una columna, se añade la clase `sobre`.

Esto dibuja un borde discontinuo para indicar dónde se puede soltar la tarea.

```css
.tarea.arrastrando {
  opacity: 0.4;
}
```

Reduce la opacidad de la tarjeta mientras se está arrastrando.

## 4.13. Tarjetas de tareas

```css
.tarea {
  background: white;
  padding: 10px;
  margin-bottom: 10px;
  border-left: 6px solid gray;
}
```

Cada tarea se representa mediante una tarjeta blanca con un borde lateral.

Los estados tienen colores diferentes:

```css
.estado-pendiente {
  border-left-color: orange;
}

.estado-encurso {
  border-left-color: blue;
}

.estado-finalizada {
  border-left-color: green;
}
```

Además, las tareas finalizadas muestran su título tachado:

```css
.estado-finalizada h3 {
  text-decoration: line-through;
}
```

## 4.14. Información adicional y acciones

```css
.meta {
  font-size: 12px;
}
```

Reduce el tamaño del texto que muestra el usuario asignado y el estado.

```css
.acciones {
  display: flex;
  gap: 6px;
}
```

Organiza los botones de editar y eliminar dentro de cada tarjeta.

---

# 5. Archivo app.js

El archivo JavaScript es el encargado de controlar el funcionamiento completo de la aplicación.

Aquí se encuentran las variables, funciones, eventos y operaciones que permiten gestionar usuarios y tareas.

## 5.1. Variables principales

```javascript
let usuarios = [];
let tareas = [];
let sesion = null;
let idEditando = null;
```

Estas variables almacenan la información principal de la aplicación.

| Variable | Función |
|---|---|
| usuarios | Almacena todos los usuarios registrados. |
| tareas | Almacena todas las tareas creadas. |
| sesion | Guarda el identificador del usuario conectado. |
| idEditando | Guarda el identificador de la tarea que se está modificando. |

Se utiliza `let` porque el contenido de estas variables puede cambiar durante la ejecución.

Los corchetes `[]` representan un array vacío.

El valor `null` indica que actualmente no hay ninguna sesión iniciada o ninguna tarea seleccionada para editar.

### Estados disponibles

```javascript
const estados = ["pendiente", "encurso", "finalizada"];
```

Define los tres estados posibles de una tarea.

Se utiliza `const` porque la referencia a este array no se reasigna durante la ejecución.

---

# 6. Funciones de almacenamiento

La aplicación utiliza `localStorage` para guardar la información en el navegador.

## 6.1. cargarDatos()

```javascript
function cargarDatos() {
  usuarios = JSON.parse(localStorage.getItem("usuarios")) || [];
  tareas = JSON.parse(localStorage.getItem("tareas")) || [];
  sesion = JSON.parse(localStorage.getItem("sesion"));
}
```

Esta función recupera la información almacenada anteriormente.

Explicación:

- `localStorage.getItem()`: obtiene un dato guardado en el navegador.
- `JSON.parse()`: convierte un texto JSON en un objeto o array de JavaScript.
- `|| []`: si no existen datos guardados, utiliza un array vacío.

De esta forma, cuando se vuelve a abrir la aplicación, se pueden recuperar los usuarios y las tareas.

En el caso de la sesión, si no existe ninguna guardada, el resultado será `null`.

## 6.2. guardarDatos()

```javascript
function guardarDatos() {
  localStorage.setItem("usuarios", JSON.stringify(usuarios));
  localStorage.setItem("tareas", JSON.stringify(tareas));
  localStorage.setItem("sesion", JSON.stringify(sesion));
}
```

Guarda la información actual en el navegador.

Explicación:

- `localStorage.setItem()`: guarda un dato utilizando una clave.
- `JSON.stringify()`: convierte un array u objeto en texto JSON.

Se guardan tres elementos:

1. Usuarios.
2. Tareas.
3. Sesión actual.

Esta función se utiliza cada vez que se producen cambios importantes.

Por ejemplo, al registrar un usuario, crear una tarea, modificarla o cerrar sesión.

## 6.3. buscarUsuario(id)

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

Busca un usuario dentro del array `usuarios` utilizando su identificador.

Explicación:

- `for`: recorre todos los elementos del array.
- `usuarios.length`: indica cuántos usuarios existen.
- `usuarios[i]`: accede al usuario de la posición actual.
- `===`: compara dos valores comprobando también su tipo.
- `return usuarios[i]`: devuelve el usuario encontrado.
- `return null`: indica que no se ha encontrado ningún usuario.

Esta función se utiliza, por ejemplo, para conocer los datos del usuario que ha iniciado sesión.

---

# 7. Sistema de inicio de sesión y registro

## 7.1. Obtener los elementos HTML

```javascript
const formLogin = document.getElementById("formLogin");
const formRegistro = document.getElementById("formRegistro");
const mensajeAcceso = document.getElementById("mensajeAcceso");
const cambiarForm = document.getElementById("cambiarForm");
```

`document.getElementById()` permite acceder a un elemento HTML mediante su identificador.

Los elementos se guardan en constantes para poder utilizarlos posteriormente.

## 7.2. Cambiar entre inicio de sesión y registro

```javascript
cambiarForm.addEventListener("click", function (e) {
  e.preventDefault();
  formLogin.classList.toggle("oculto");
  formRegistro.classList.toggle("oculto");
  mensajeAcceso.textContent = "";
});
```

Esta función se ejecuta cuando el usuario pulsa el enlace para cambiar de formulario.

Explicación:

- `addEventListener()`: añade un evento a un elemento.
- `"click"`: indica que el evento se ejecuta al hacer clic.
- `function(e)`: función que recibe el objeto del evento.
- `e.preventDefault()`: evita el comportamiento predeterminado del enlace.
- `classList.toggle()`: añade una clase si no existe o la elimina si ya está aplicada.
- `textContent`: permite modificar el texto de un elemento.

También se modifica el texto del enlace según el formulario que esté visible.

## 7.3. Iniciar sesión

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

Esta función comprueba los datos introducidos por el usuario.

Funcionamiento:

1. Detecta el envío del formulario.
2. Evita que la página se recargue.
3. Recupera el nombre y la contraseña.
4. Recorre el array de usuarios.
5. Comprueba que el nombre y la contraseña coincidan.
6. Si los datos son correctos, guarda el identificador en `sesion`.
7. Guarda los datos.
8. Limpia el formulario.
9. Ejecuta `mostrarApp()` para entrar en la aplicación.

Si no encuentra ninguna coincidencia, muestra el mensaje de error.

**Conceptos importantes:**

- `.value`: obtiene el valor de un campo.
- `&&`: significa AND, es decir, ambas condiciones deben cumplirse.
- `.reset()`: limpia los campos del formulario.
- `return`: finaliza la ejecución de la función.

## 7.4. Registrar un usuario

```javascript
formRegistro.addEventListener("submit", function (e) {
  e.preventDefault();

  const nombre = document.getElementById("regUsuario").value;
  const clave = document.getElementById("regClave").value;
```

Primero se recuperan los datos introducidos.

### Comprobar la longitud de la contraseña

```javascript
if (clave.length < 3) {
  mensajeAcceso.className = "mensaje";
  mensajeAcceso.textContent = "La contraseña debe tener al menos 3 caracteres";
  return;
}
```

- `.length`: devuelve la longitud de una cadena de texto.
- `< 3`: comprueba si tiene menos de tres caracteres.
- `return`: detiene el registro si no cumple la condición.

### Comprobar que el usuario no exista

```javascript
for (let i = 0; i < usuarios.length; i++) {
  if (usuarios[i].nombre === nombre) {
    mensajeAcceso.className = "mensaje";
    mensajeAcceso.textContent = "Ese usuario ya existe";
    return;
  }
}
```

Recorre todos los usuarios registrados y comprueba si el nombre ya está utilizado.

Si existe, muestra un mensaje y cancela el registro.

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

Cada usuario contiene cuatro propiedades:

| Propiedad | Función |
|---|---|
| id | Identificador único generado mediante Date.now(). |
| nombre | Nombre del usuario. |
| clave | Contraseña introducida. |
| rol | Tipo de usuario. |

`push()` añade un nuevo elemento al final del array.

`Date.now()` devuelve la fecha y hora actual en milisegundos desde el 1 de enero de 1970.

Después se guardan los datos, se limpia el formulario y se vuelve al inicio de sesión.

Se muestra el mensaje: "Cuenta creada. Ya puedes iniciar sesión".

---

# 8. Cerrar sesión

```javascript
document.getElementById("btnSalir").addEventListener("click", function () {
  sesion = null;
  guardarDatos();
  cancelarEdicion();

  document.getElementById("pantallaApp").classList.add("oculto");
  document.getElementById("pantallaAcceso").classList.remove("oculto");
});
```

Esta función permite abandonar la aplicación.

Funcionamiento:

1. Cambia la variable `sesion` a `null`.
2. Guarda el cambio en `localStorage`.
3. Cancela cualquier edición que estuviera activa.
4. Oculta la pantalla principal.
5. Vuelve a mostrar la pantalla de acceso.

`classList.add()` añade una clase.

`classList.remove()` elimina una clase.

---

# 9. Pantalla principal

## 9.1. mostrarApp()

```javascript
function mostrarApp() {
  const usuario = buscarUsuario(sesion);

  document.getElementById("pantallaAcceso").classList.add("oculto");
  document.getElementById("pantallaApp").classList.remove("oculto");

  document.getElementById("infoSesion").textContent =
    usuario.nombre + " (" + usuario.rol + ")";
}
```

Esta función prepara la aplicación después de iniciar sesión.

Primero busca al usuario conectado utilizando `buscarUsuario()`.

Después oculta la pantalla de acceso y muestra la aplicación.

También muestra el nombre y el rol del usuario.

### Control de permisos

```javascript
if (usuario.rol === "admin") {
  document.getElementById("formTarea").classList.remove("oculto");
} else {
  document.getElementById("formTarea").classList.add("oculto");
}
```

Comprueba el rol del usuario.

- Si es administrador, muestra el formulario de tareas.
- Si es un usuario normal, lo mantiene oculto.

Finalmente ejecuta:

```javascript
rellenarSelect();
pintarTareas();
```

Estas funciones rellenan el selector de usuarios y muestran las tareas correspondientes.

## 9.2. rellenarSelect()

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

Funcionamiento:

1. Busca el selector HTML.
2. Limpia su contenido anterior mediante `innerHTML = ""`.
3. Recorre todos los usuarios.
4. Comprueba que su rol sea `usuario`.
5. Crea una opción HTML con `document.createElement()`.
6. Asigna el identificador al valor de la opción.
7. Muestra el nombre del usuario.
8. Añade la opción al selector mediante `appendChild()`.

Los administradores no aparecen en este selector porque las tareas se asignan a usuarios normales.

---

# 10. Visualización de tareas

## 10.1. pintarTareas()

```javascript
function pintarTareas() {
  const usuario = buscarUsuario(sesion);
  const contador = {
    pendiente: 0,
    encurso: 0,
    finalizada: 0
  };
```

Esta función se encarga de mostrar todas las tarjetas y actualizar los contadores.

Primero identifica al usuario conectado.

Después crea un objeto `contador` que almacena el número de tareas de cada estado.

### Limpiar las columnas

```javascript
for (let i = 0; i < estados.length; i++) {
  document.getElementById("lista-" + estados[i]).innerHTML = "";
}
```

Limpia las tres listas antes de volver a dibujar las tareas.

Esto evita que aparezcan tarjetas duplicadas cuando se actualiza el panel.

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

Recorre todas las tareas y comprueba los permisos.

- El administrador puede ver todas las tareas.
- El usuario normal solamente puede ver las tareas que tiene asignadas.

Para mostrar cada tarea se ejecuta `crearTarjeta()`.

Después se introduce la tarjeta en la columna correspondiente utilizando su estado.

También se incrementa el contador de ese estado.

### Actualizar contadores

```javascript
for (let i = 0; i < estados.length; i++) {
  document.getElementById("cont-" + estados[i]).textContent =
    contador[estados[i]];
}
```

Actualiza los números que aparecen en las cabeceras de las tres columnas.

## 10.2. crearTarjeta(t, esAdmin)

```javascript
function crearTarjeta(t, esAdmin) {
  const tarjeta = document.createElement("div");
  tarjeta.className = "tarea estado-" + t.estado;
  tarjeta.draggable = true;
```

Esta función construye dinámicamente una tarjeta HTML para cada tarea.

Recibe dos parámetros:

- `t`: contiene los datos de la tarea.
- `esAdmin`: indica si el usuario conectado es administrador.

La tarjeta recibe una clase CSS según su estado y se habilita para poder arrastrarla.

### Buscar el usuario asignado

```javascript
const asignado = buscarUsuario(t.usuarioId);
let nombreAsignado = "sin asignar";

if (asignado !== null) {
  nombreAsignado = asignado.nombre;
}
```

Busca al usuario que tiene asignada la tarea.

Si encuentra al usuario, utiliza su nombre. Si no, muestra "sin asignar".

### Crear el contenido

```javascript
tarjeta.innerHTML =
  "<h3></h3>" +
  "<p></p>" +
  '<p class="meta"></p>';
```

Crea tres elementos HTML dentro de la tarjeta.

Después utiliza `textContent` para introducir:

- El título.
- La descripción.
- El nombre del usuario asignado y el estado.

Se utiliza `textContent` para insertar los datos como texto y no interpretarlos como código HTML.

### Evento dragstart

```javascript
tarjeta.addEventListener("dragstart", function (e) {
  e.dataTransfer.setData("text", t.id);
  tarjeta.classList.add("arrastrando");
});
```

Se ejecuta cuando comienza a arrastrarse una tarjeta.

- `dragstart`: evento que detecta el inicio del arrastre.
- `dataTransfer.setData()`: guarda el identificador de la tarea que se está arrastrando.
- `classList.add()`: añade la clase visual `arrastrando`.

### Evento dragend

```javascript
tarjeta.addEventListener("dragend", function () {
  tarjeta.classList.remove("arrastrando");
});
```

Se ejecuta cuando termina el arrastre y elimina el efecto visual de opacidad.

### Botones de administrador

```javascript
if (esAdmin) {
```

Comprueba si el usuario conectado es administrador.

Si lo es, crea dos botones:

**Botón editar:**

```javascript
btnEditar.addEventListener("click", function () {
  editarTarea(t);
});
```

Cuando se pulsa, ejecuta `editarTarea()` y carga los datos de la tarea en el formulario.

**Botón eliminar:**

```javascript
btnEliminar.addEventListener("click", function () {
  eliminarTarea(t.id);
});
```

Cuando se pulsa, ejecuta `eliminarTarea()` utilizando el identificador de la tarea.

Finalmente, los dos botones se introducen dentro de un contenedor llamado `acciones`.

La función devuelve la tarjeta completa mediante:

```javascript
return tarjeta;
```

---

# 11. Crear, editar y eliminar tareas

## 11.1. Formulario de tareas

```javascript
const formTarea = document.getElementById("formTarea");
```

Guarda una referencia al formulario HTML para poder controlar su envío.

## 11.2. Crear o actualizar una tarea

```javascript
formTarea.addEventListener("submit", function (e) {
  e.preventDefault();

  const titulo = document.getElementById("tareaTitulo").value;
  const descripcion = document.getElementById("tareaDescripcion").value;
  const usuarioId = parseInt(document.getElementById("tareaUsuario").value);
```

Primero se recuperan los datos del formulario.

`parseInt()` convierte el identificador seleccionado en un número entero.

### Comprobar que exista un usuario

```javascript
if (isNaN(usuarioId)) {
  alert("Primero tiene que haber algún usuario registrado");
  return;
}
```

`isNaN()` comprueba si un valor no es un número válido.

Si no hay ningún usuario disponible, se muestra una alerta y se detiene la operación.

### Comprobar si es una tarea nueva

```javascript
if (idEditando === null) {
```

Si `idEditando` es `null`, significa que estamos creando una tarea nueva.

Se añade al array:

```javascript
tareas.push({
  id: Date.now(),
  titulo: titulo,
  descripcion: descripcion,
  usuarioId: usuarioId,
  estado: "pendiente"
});
```

Cada tarea contiene:

| Propiedad | Función |
|---|---|
| id | Identificador de la tarea. |
| titulo | Nombre de la tarea. |
| descripcion | Explicación de lo que hay que realizar. |
| usuarioId | Identificador del usuario asignado. |
| estado | Situación actual de la tarea. |

Las tareas nuevas siempre empiezan con el estado `pendiente`.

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

Si `idEditando` tiene un valor, significa que estamos modificando una tarea existente.

Se recorre el array hasta encontrar el identificador correspondiente.

Una vez encontrada, se actualizan el título, la descripción y el usuario asignado.

El estado se mantiene porque no se modifica en este bloque.

### Guardar los cambios

```javascript
guardarDatos();
cancelarEdicion();
pintarTareas();
```

Después de crear o modificar una tarea:

1. Se guardan los datos.
2. Se limpia el formulario y se restablece el modo de creación.
3. Se actualizan las tarjetas de la pantalla.

## 11.3. editarTarea(t)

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

Esta función prepara el formulario para editar una tarea existente.

Funcionamiento:

1. Guarda el identificador de la tarea en `idEditando`.
2. Introduce el título actual en el formulario.
3. Introduce la descripción.
4. Selecciona al usuario asignado.
5. Cambia el título del formulario.
6. Cambia el texto del botón principal.
7. Muestra el botón de cancelar.

Es importante porque permite utilizar el mismo formulario para crear y editar tareas.

## 11.4. cancelarEdicion()

```javascript
function cancelarEdicion() {
  idEditando = null;
  formTarea.reset();

  document.getElementById("tituloForm").textContent = "Nueva tarea";
  document.getElementById("btnGuardarTarea").textContent = "Crear tarea";

  document.getElementById("btnCancelarEdicion").classList.add("oculto");
}
```

Esta función cancela el modo de edición y devuelve el formulario a su estado inicial.

- `idEditando = null`: indica que ya no se está editando ninguna tarea.
- `formTarea.reset()`: limpia los campos.
- Se restablece el título del formulario.
- Se restablece el texto del botón.
- Se vuelve a ocultar el botón de cancelar.

También se conecta con el botón correspondiente:

```javascript
document.getElementById("btnCancelarEdicion")
  .addEventListener("click", cancelarEdicion);
```

## 11.5. eliminarTarea(id)

```javascript
function eliminarTarea(id) {
  if (!confirm("¿Seguro que quieres eliminar esta tarea?")) {
    return;
  }
```

Esta función elimina una tarea utilizando su identificador.

Primero muestra una ventana de confirmación.

- `confirm()`: muestra un mensaje con las opciones aceptar y cancelar.
- Si el usuario cancela, la función termina mediante `return`.

### Eliminar del array

```javascript
for (let i = 0; i < tareas.length; i++) {
  if (tareas[i].id === id) {
    tareas.splice(i, 1);
    break;
  }
}
```

Recorre el array hasta encontrar la tarea.

`splice(i, 1)` elimina un elemento de la posición indicada.

`break` detiene el bucle después de eliminar la tarea.

Finalmente:

```javascript
guardarDatos();
pintarTareas();
```

Guarda los cambios y actualiza la pantalla.

---

# 12. Sistema Drag and Drop

El sistema Drag and Drop permite cambiar el estado de una tarea arrastrando su tarjeta de una columna a otra.

## 12.1. Preparar las columnas

```javascript
for (let i = 0; i < estados.length; i++) {
  const estado = estados[i];
  const columna = document.getElementById("col-" + estado);
```

Recorre los tres estados y obtiene la columna HTML correspondiente.

## 12.2. Evento dragover

```javascript
columna.addEventListener("dragover", function (e) {
  e.preventDefault();
  columna.classList.add("sobre");
});
```

Se ejecuta cuando una tarjeta pasa por encima de una columna.

`e.preventDefault()` es necesario para permitir que el elemento pueda soltarse dentro de la columna.

También añade la clase `sobre` para destacar visualmente la zona.

## 12.3. Evento dragleave

```javascript
columna.addEventListener("dragleave", function () {
  columna.classList.remove("sobre");
});
```

Se ejecuta cuando la tarjeta deja de estar encima de la columna.

Elimina el resaltado visual.

## 12.4. Evento drop

```javascript
columna.addEventListener("drop", function (e) {
  e.preventDefault();
  columna.classList.remove("sobre");

  const id = parseInt(e.dataTransfer.getData("text"));

  cambiarEstado(id, estado);
});
```

Se ejecuta cuando se suelta una tarea dentro de una columna.

Funcionamiento:

1. Evita el comportamiento predeterminado.
2. Elimina el resaltado de la columna.
3. Recupera el identificador de la tarea arrastrada.
4. Convierte el identificador en número.
5. Ejecuta `cambiarEstado()` para actualizar su estado.

## 12.5. cambiarEstado(id, nuevoEstado)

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

Después recorre las tareas hasta encontrar la correspondiente.

Comprueba los permisos:

- El administrador puede cambiar el estado de cualquier tarea.
- El usuario normal solamente puede cambiar el estado de sus propias tareas.

Si tiene permiso, actualiza la propiedad `estado`.

Finalmente guarda los cambios y vuelve a dibujar el panel.

---

# 13. Inicio de la aplicación

Esta parte del código se ejecuta cuando se carga JavaScript.

## 13.1. Recuperar los datos

```javascript
cargarDatos();
```

Recupera los usuarios, las tareas y la sesión almacenados anteriormente.

## 13.2. Comprobar si existe un administrador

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

Si se encuentra uno, la variable `hayAdmin` cambia a `true`.

## 13.3. Crear el administrador inicial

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

Si no existe ningún administrador, se crea automáticamente uno con estos datos:

- Usuario: `admin`
- Contraseña: `admin`
- Rol: `admin`

Esta cuenta permite administrar la aplicación desde el primer momento.

## 13.4. Recuperar una sesión anterior

```javascript
if (sesion !== null && buscarUsuario(sesion) !== null) {
  mostrarApp();
}
```

Comprueba si existe una sesión guardada y si el usuario correspondiente todavía existe.

Si ambas condiciones se cumplen, ejecuta `mostrarApp()`.

De esta forma, no es necesario volver a iniciar sesión cada vez que se recarga la página.

---

# 14. Métodos y conceptos de JavaScript utilizados

Esta tabla resume los métodos y conceptos principales que aparecen en el proyecto.

| Método o concepto | Explicación |
|---|---|
| `getElementById()` | Busca un elemento HTML por su identificador. |
| `addEventListener()` | Añade un evento a un elemento. |
| `preventDefault()` | Evita el comportamiento predeterminado de un evento. |
| `classList.add()` | Añade una clase CSS. |
| `classList.remove()` | Elimina una clase CSS. |
| `classList.toggle()` | Añade o elimina una clase automáticamente. |
| `textContent` | Lee o modifica el contenido de texto. |
| `innerHTML` | Lee o modifica el contenido HTML. |
| `createElement()` | Crea un elemento HTML. |
| `appendChild()` | Añade un elemento dentro de otro. |
| `push()` | Añade un elemento a un array. |
| `splice()` | Elimina o modifica elementos de un array. |
| `length` | Devuelve la longitud de una cadena o un array. |
| `reset()` | Restablece los campos de un formulario. |
| `parseInt()` | Convierte un valor en un número entero. |
| `isNaN()` | Comprueba si un valor no es un número válido. |
| `Date.now()` | Devuelve la fecha y hora actual en milisegundos. |
| `JSON.parse()` | Convierte texto JSON en datos JavaScript. |
| `JSON.stringify()` | Convierte datos JavaScript en texto JSON. |
| `localStorage.getItem()` | Recupera un dato del almacenamiento local. |
| `localStorage.setItem()` | Guarda un dato en el almacenamiento local. |
| `confirm()` | Muestra una ventana de confirmación. |
| `return` | Devuelve un valor o finaliza una función. |
| `break` | Finaliza un bucle. |
| `for` | Repite instrucciones recorriendo elementos. |
| `if / else` | Permite ejecutar diferentes instrucciones según una condición. |
| `===` | Compara dos valores y sus tipos. |
| `!==` | Comprueba que dos valores sean diferentes. |
| `&&` | Operador lógico AND. |
| `||` | Operador lógico OR. |

---

# 15. Funcionamiento general de la aplicación

El funcionamiento completo se puede resumir en los siguientes pasos:

1. El usuario abre la aplicación.
2. JavaScript recupera los datos de `localStorage`.
3. Se comprueba si existe un administrador.
4. Si no existe, se crea automáticamente.
5. Aparece la pantalla de inicio de sesión.
6. El usuario introduce sus credenciales.
7. JavaScript comprueba los datos.
8. Si son correctos, se abre el panel principal.
9. Se comprueba el rol del usuario.
10. Se muestran las tareas correspondientes.
11. El administrador puede crear, editar y eliminar tareas.
12. Los usuarios pueden cambiar el estado de sus propias tareas mediante Drag and Drop.
13. Cada modificación se guarda en `localStorage`.
14. El usuario puede cerrar sesión mediante el botón Salir.

---

# 16. Pruebas que se pueden realizar

Para comprobar el funcionamiento de la aplicación se pueden realizar las siguientes pruebas:

| Prueba | Resultado esperado |
|---|---|
| Entrar con admin/admin | Acceso al panel de administración. |
| Entrar con credenciales incorrectas | Aparece un mensaje de error. |
| Registrar un usuario nuevo | Se crea una cuenta correctamente. |
| Registrar un usuario repetido | Aparece un mensaje indicando que ya existe. |
| Registrar una contraseña inferior a 3 caracteres | Aparece un mensaje de error. |
| Crear una tarea como administrador | La tarea aparece en pendientes. |
| Asignar una tarea a un usuario | La tarea aparece en la cuenta de ese usuario. |
| Editar una tarea | Se actualizan sus datos. |
| Cancelar una edición | El formulario vuelve a su estado inicial. |
| Eliminar una tarea | Desaparece del panel. |
| Arrastrar una tarea | Cambia al estado de la columna de destino. |
| Cerrar sesión | Se vuelve a la pantalla de acceso. |
| Recargar la página | Se conservan los datos guardados. |

---

# 17. Consideraciones y limitaciones

El proyecto funciona utilizando almacenamiento local del navegador, por lo que tiene algunas limitaciones importantes:

- Los datos no se comparten entre diferentes navegadores o dispositivos.
- Si se elimina el almacenamiento local del navegador, se pueden perder los datos.
- Las contraseñas se guardan directamente en texto plano, por lo que este sistema no es adecuado para utilizarlo en producción.
- El administrador inicial utiliza las credenciales `admin/admin`.
- La aplicación no utiliza un servidor ni una base de datos externa.
- La validación de permisos se realiza mediante JavaScript en el navegador, por lo que no constituye un sistema de seguridad real frente a usuarios que manipulen el código.

Para una aplicación real sería necesario incorporar un backend, una base de datos y un sistema seguro de autenticación y autorización.

---

# 18. Conclusión

Este proyecto permite aplicar conocimientos fundamentales de desarrollo web mediante la creación de una aplicación funcional de gestión de tareas.

Durante su desarrollo se utilizan conceptos de HTML para construir formularios y estructuras, CSS para diseñar la interfaz y JavaScript para gestionar la lógica de funcionamiento.

Los aspectos principales que se trabajan son:

- Manipulación del DOM.
- Gestión de eventos.
- Funciones y parámetros.
- Arrays y objetos.
- Condicionales y bucles.
- Formularios HTML.
- Almacenamiento mediante `localStorage`.
- Conversión de datos JSON.
- Gestión de usuarios y roles.
- Operaciones CRUD (crear, consultar, actualizar y eliminar).
- Drag and Drop.

El resultado es una aplicación que permite gestionar tareas de forma visual, diferenciando los permisos del administrador y de los usuarios normales.
