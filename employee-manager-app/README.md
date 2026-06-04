# Sistema de Gestión de Empleados - Prueba Diagnóstica I+D (`employee-manager-app`)

Este proyecto es un mini gestor de empleados estructurado bajo **Arquitectura Hexagonal** y los **Principios SOLID**, desarrollado para cumplir con las observaciones del feedback y los requerimientos del documento `FMT-RRHH-023`.

---

## 🛠️ Stack Tecnológico
*   **Lenguaje:** PHP 7.3+
*   **Framework:** Laravel 7
*   **Base de Datos:** MySQL
*   **Frontend:** Bootstrap 4 & Vanilla CSS
*   **Interactividad:** jQuery, AJAX (Fetch API) & jQuery-Validation (para validación visual en tiempo real en frontend).

---

## ⚙️ Instrucciones de Instalación y Ejecución

Sigue estos pasos para instalar y ejecutar el proyecto localmente:

1.  **Clonar el repositorio** y acceder a la carpeta del proyecto:
    ```bash
    cd employee-manager-app
    ```
2.  **Instalar dependencias de PHP** (Composer):
    ```bash
    composer install
    ```
3.  **Configurar Variables de Entorno:**
    *   Duplicar el archivo `.env.example` y nombrarlo `.env`:
        ```bash
        copy .env.example .env
        ```
    *   Generar la llave de la aplicación:
        ```bash
        php artisan key-generate
        ```
    *   Configurar las credenciales de base de datos en `.env` (apuntando a `db_empleados`).
4.  **Ejecutar Migraciones y Poblado de Datos (Seeders):**
    *   Este comando creará toda la estructura relacional normalizada y agregará datos de prueba (incluyendo catálogos, administrador e historial de contratos):
        ```bash
        php artisan migrate:fresh --seed
        ```
5.  **Credenciales de Acceso Generadas por Seeder:**
    *   **Usuario:** `admin@test.com`
    *   **Contraseña:** `password123`
6.  **Iniciar Servidor de Desarrollo:**
    ```bash
    php artisan serve
    ```
    *   Accede en tu navegador a: `http://localhost:8000`

---

## 📝 Justificación de Decisiones de Diseño

### 1. ¿Cómo modelaste empleados, contratos y los catálogos (área/cargo/local)? ¿Por qué?
Para este desarrollo preferí hacer una **normalización estricta** en la base de datos. Separé las tablas de `areas`, `cargos` y `locales` como catálogos maestros independientes, y creé una tabla `contracts` para manejar los contratos, todo enlazado mediante llaves foráneas (`foreign keys`).

Tomé esta decisión porque si guardaba el área o el cargo como texto plano directamente en la tabla de empleados (por ejemplo, escribir "Sistemas" en cada empleado), se generaría redundancia, errores tipográficos o inconsistencias si alguien escribe mal una palabra. Además, si el día de mañana un área cambia de nombre o se muda de oficina, solo tengo que modificar un registro maestro y no actualizar miles de empleados uno por uno. Esto hace que la base de datos sea mucho más limpia y escalable.

### 2. ¿Cómo guardas el historial cuando un empleado renueva contrato?
Utilicé una relación **1 a N** (un empleado puede tener múltiples contratos a lo largo del tiempo). Cuando un empleado renueva su contrato, no sobreescribo el que ya tiene. En su lugar, ejecuto una **transacción de base de datos** para asegurar la consistencia, donde realizo dos acciones:
1. Busco el contrato que actualmente está marcado como activo (`activo = true`) y lo desactivo pasándolo a `activo = false`.
2. Inserto una nueva fila en la tabla de contratos vinculada al empleado, con sus nuevas fechas y tipo de contrato, marcándola como la vigente (`activo = true`).

Elegí este camino porque de esta forma garantizamos la integridad referencial y guardamos una bitácora exacta de toda la vida contractual del empleado en la empresa, sin perder ningún dato histórico de lo que cobraba o cuándo empezó.

### 3. ¿Qué casos bordes consideraste en el resumen de activos?
Al programar el resumen de empleados activos, me aseguré de cubrir los siguientes escenarios que suelen causar problemas:
*   **Contratos Indefinidos (sin fecha de fin):** Muchos empleados tienen `fecha_fin = NULL` porque su contrato no expira. Si solo buscaba entre rangos de fechas, estos empleados iban a quedar fuera. Por eso incluí una validación que acepta tanto a los que tienen un contrato sin fecha de fin como a los que tienen una fecha de fin igual o posterior al día del corte.
*   **Empleados inactivos (Bajas Lógicas):** Si a un empleado se le da de baja administrativa marcándolo como inactivo (`activo = false`), el sistema no lo contabiliza en el resumen, incluso si las fechas de su contrato coinciden con la fecha consultada.
*   **Soft Deletes (Borrados del sistema):** Excluí del conteo a todos los empleados eliminados usando `whereNull('deleted_at')` (aprovechando la funcionalidad de Soft Deletes) para asegurarme de que no afectaran las métricas de la empresa.

### 4. ¿Cómo te aseguraste de que el DNI sea único también al editar?
Para que el validador no diera un falso positivo al editar (ya que si guardas los cambios de un empleado sin cambiar su DNI, Laravel podría decirte que ese DNI ya existe en la base de datos), configuré una regla de exclusión en la validación de la petición ([UpdateEmployeeRequest](file:///d:/devworkspace/prueba_rhgo/rhgo-empleados-app/employee-manager-app/app/Http/Requests/UpdateEmployeeRequest.php)):
```php
'dni' => 'required|numeric|digits:8|unique:employees,dni,' . $employeeId,
```
Con esto, el validador busca duplicados en toda la tabla `employees`, pero ignora el ID del empleado que se está editando en ese momento. Así, si no cambias el DNI, te deja guardar sin problemas, pero si intentas cambiarlo por el de otro empleado que ya existe, sí arrojará el error de validación correspondiente.

### 5. ¿Qué harías distinto si tuvieras más tiempo, o si hubiera 100,000 empleados?
Si tuviera más tiempo para el desarrollo o si la base de datos creciera a unos 100,000 empleados, implementaría los siguientes cambios para no comprometer el rendimiento:
*   **Índices en la Base de Datos:** Añadiría índices compuestos en la tabla `contracts` (especialmente para `employee_id`, `activo` y las fechas de inicio/fin), y también un índice en la tabla `employees` para el `dni` y el `email`. Esto aceleraría exponencialmente las consultas y las búsquedas con filtros.
*   **Manejo de Caché (Redis):** Guardaría en caché los catálogos maestros (áreas, cargos, locales) ya que casi nunca cambian, y también almacenaría temporalmente los conteos analíticos del resumen de activos. Solo borraría esa caché cuando se registre un nuevo empleado o se modifique un contrato.
*   **Cola de Trabajo Asíncrona (Queues):** Escribir logs de auditoría directamente en el hilo de la petición HTTP ralentiza la respuesta al usuario. En su lugar, despacharía estos eventos a una cola de Laravel (usando Redis o base de datos) para que un proceso en segundo plano (worker) se encargue de registrar los logs sin retrasar la interfaz del usuario.
*   **Paginación del lado del servidor real:** Para las tablas e inputs con listas desplegables grandes, me aseguraría de cargar los datos de forma progresiva en lugar de renderizar todo de golpe.
