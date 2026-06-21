# Informe técnico - Equivalencia de arquitectura
## Proyecto: ParkingSoft
## Evidencia: GA7-220501096-AA2-EV02

---

## 1. Contexto

La guía de aprendizaje solicita la codificación de un módulo web utilizando
**Servlets** y **JSP**, propios del ecosistema **Java**. Sin embargo, el
proyecto **ParkingSoft** fue construido siguiendo el plan de trabajo e
informe técnico definidos previamente, en los cuales se seleccionó como
stack tecnológico **PHP nativo bajo el patrón arquitectónico MVC**
(Modelo - Vista - Controlador), con enrutamiento por front controller y
peticiones AJAX en formato JSON.

Dado que ya existe una decisión técnica tomada y documentada en fases
anteriores del ciclo de vida del software (selección de tecnologías,
diagrama de clases, diseño de base de datos), este informe documenta la
**equivalencia conceptual** entre los elementos exigidos por la guía
(Servlet, JSP, doGet/doPost) y los elementos realmente implementados en
ParkingSoft, de forma que se cumpla el objetivo de aprendizaje
("codificar un módulo web manejando los métodos GET y POST, con
elementos de presentación dinámica del lado del servidor") sin cambiar
la tecnología ya elegida y construida para el proyecto.

---

## 2. Tabla de equivalencia

| Elemento exigido (Java) | Elemento equivalente en ParkingSoft (PHP) | Función que cumple |
|---|---|---|
| **Servlet** (`HttpServlet`, métodos `doGet` / `doPost`) | **Controller** (`Backend/Controllers/*.php`), por ejemplo `IngresoVehiculosController.php` | Recibe la petición HTTP, procesa los parámetros enviados por `GET` o `POST` y devuelve una respuesta (vista HTML o JSON) |
| **web.xml / @WebServlet** (mapeo de rutas) | `index.php` + `.htaccess` + `Backend/Libraries/Core/Load.php` | Front Controller: interpreta la URL amigable (`/ingresoVehiculos/insertIngreso`) y enruta la petición al Controller y método correspondiente |
| **JSP** (`<%= %>`, JSTL, página dinámica del servidor) | **Vista PHP** (`Frontend/Views/**/*.php`), por ejemplo `ingresoVehiculos.php` | Página HTML con código embebido del lado del servidor (`<?= $data['page_title'] ?>`) que renderiza datos dinámicos enviados desde el Controller |
| **Formulario HTML enviado por POST a un Servlet** | Formulario HTML (`<form id="formIngresoVehiculo">`) enviado vía AJAX (`$.ajax`, `type: 'POST'`) al Controller | Captura los datos del usuario (ej. placa del vehículo) y los envía al servidor para ser procesados |
| **HttpServletRequest.getParameter()** | `getJsonBody()` (función en `Backend/Helpers/Helpers.php`) y `$_GET` | Obtiene los parámetros enviados por el cliente, ya sea por query string (GET) o cuerpo de la petición (POST) |
| **DAO / capa de acceso a datos con JDBC** | **Model** (`Backend/Models/*.php`) que extiende la clase `Mysql` (`Backend/Libraries/Core/Mysql.php`), basada en `mysqli` | Ejecuta las consultas SQL (SELECT, INSERT, UPDATE) contra la base de datos `parkingsoft` |
| **JSON de respuesta de un Servlet (API REST)** | Función `response()` en `Helpers.php`, que retorna `{status, message, data}` | Estandariza la respuesta del servidor hacia el cliente (AJAX) |

---

## 3. Evidencia de uso de métodos GET y POST

El módulo **Ingreso Vehículos** (`IngresoVehiculosController.php`)
implementa ambos métodos:

- **GET** → `selectIngresosActivos()` y `selectIngresos()`: consultan y
  listan los vehículos parqueados (equivalente a `doGet`).
- **POST** → `insertIngreso()` y `registrarSalida()`: procesan el
  formulario HTML de entrada y el botón de salida (equivalente a
  `doPost`).

El archivo `Api/functions_ingresoVehiculos.js` confirma el uso explícito
de ambos verbos HTTP en las peticiones AJAX (`type: 'GET'` / `type: 'POST'`).

---

## 4. Conclusión

ParkingSoft cumple el objetivo de la actividad de aprendizaje —codificar
un módulo web que reciba datos mediante formularios HTML y los procese
en el servidor utilizando los métodos GET y POST, con una capa de
presentación dinámica generada del lado del servidor— utilizando el
stack tecnológico PHP/MVC seleccionado y construido a lo largo del
proyecto, en lugar de Servlets/JSP de Java. La arquitectura, las
responsabilidades y el flujo de datos son funcionalmente equivalentes.
