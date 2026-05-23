# Sistema de Gestión de Empleados - Prueba Diagnóstica RHGO

Este proyecto es una aplicación web para la administración de personal, desarrollada como parte de una prueba técnica. Implementa un sistema completo de mantenimientos y consultas bajo una arquitectura robusta y eficiente.

## 🛠️ Stack Tecnológico
- **IDE:** Visual Studio Code.
- **Lenguaje:** PHP 7.3.
- **Framework:** Laravel 7.
- **Base de Datos:** MySQL.
- **Frontend:** Bootstrap.
- **Interactividad:** JavaScript & AJAX (para procesos asíncronos sin recarga de página).

## 🚀 Funcionalidades Implementadas

### 1. Registro y Gestión de Datos
Se cumple con la captura integral de información organizada en tres niveles:
- **Datos Personales:** Nombres, apellidos, DNI, Correo Electrónico y Fecha de Nacimiento.
- **Datos Empresariales:** Área, Cargo y Local.
- **Datos de Contrato:** Fecha de inicio, fecha de fin y tipo de contrato.

### 2. Mantenimientos (CRUD)
- **Operaciones:** Registro de nuevos empleados, actualización de datos existentes, bajas y eliminación de registros.
- **Búsquedas Avanzadas:** 
    - Filtrado dinámico por datos empresariales (Área, Cargo, Local).
    - Filtro por **rango de fechas** de contratación, permitiendo reportes precisos por periodos.

### 3. Validaciones de Calidad (Business Logic)
- **Unicidad de Identidad:** Validación estricta para asegurar que el DNI no se repita en la base de datos (tanto en creación como en edición).
- **Integridad Cronológica:** Validación de fechas para asegurar que la finalización del contrato no sea previa al inicio.
- **Arquitectura:** Uso de `FormRequests` para mantener los controladores limpios y centralizar la lógica de validación.

### 4. 🌟 Valor Agregado (Implementaciones Extra)
Con el fin de entregar un software de mayor nivel y demostrar buenas prácticas avanzadas, se han implementado las siguientes características adicionales que **no fueron solicitadas** explícitamente, pero aportan un gran valor:

- **Arquitectura de Software y Principios SOLID:** Se ha estructurado el proyecto garantizando el cumplimiento de los principios SOLID:
    - **S** (Single Responsibility): Controladores limpios, delegando validación a `FormRequests`, DB al `Repository`, y formateo al `Presenter`.
    - **O** (Open/Closed) e **I** (Interface Segregation): Uso de una interfaz segregada `EmployeeRepositoryInterface` abierta a la extensión.
    - **L** (Liskov Substitution): Implementaciones estrictas que respetan los contratos.
    - **D** (Dependency Inversion): Inyección de dependencias en el controlador, dependiendo de abstracciones mediante el `RepositoryServiceProvider`.
- **Patrón Presenter en Respuestas AJAX:** Los datos enviados al Frontend son mapeados y formateados previamente en el Backend, protegiendo la estructura real de la base de datos y entregando solo lo necesario y formateado.
- **Patrón Observer (Auditoría de Actividad):** Se implementó un sistema de Logs y Auditoría respaldado por eventos y listeners (e.g., `EmployeeCreated`, `EmployeeUpdated`) para registrar quién y cuándo realiza acciones críticas, visualizable desde una interfaz dedicada.
- **Soft Deletes (Papelera de Reciclaje):** En lugar de borrar registros físicamente de la base de datos de manera irreversible, se configuró eliminación lógica (*Soft Deletes*), permitiendo al usuario enviar los empleados a una papelera de la cual pueden ser restaurados o eliminados permanentemente.
- **Paginación Dinámica (Server-Side y AJAX):** La tabla cuenta con paginación integrada que no recarga la página, soportando filtros combinados en tiempo real y selector de "cantidad de registros por página".
- **Búsqueda Optimizada (Debounce):** El buscador general implementa una técnica de *debounce* de JavaScript para no saturar el servidor con múltiples peticiones innecesarias mientras el usuario escribe.
- **Exportación a CSV en Tiempo Real:** Funcionalidad para exportar el listado de empleados directamente a CSV de manera nativa (sin librerías), respetando dinámicamente los filtros de búsqueda aplicados por el usuario.
- **UI/UX y Alertas Elegantes:** 
    - Implementación de **SweetAlert2** para el manejo de confirmaciones críticas (como la eliminación) y notificaciones ágiles tipo "Toast" para los mensajes de éxito/error.
    - Modal de acciones centralizado y diseño de botones e inputs más estéticos para mejorar la experiencia de usuario.
- **Seeders y Factories:** Configuración completa de `EmployeeFactory` usando *Faker* para generar registros de prueba realistas (fechas coherentes, DNI único, emails) facilitando las pruebas de la aplicación.

## ⚙️ Configuración del Proyecto

1. **Clonado y Dependencias:**
   ```bash
   git clone <url-del-repositorio>
   composer install
   ```

2. **Base de Datos y Seeders:**
   Configurar el archivo `.env` con las credenciales de MySQL y ejecutar las migraciones junto con los seeders (para generar el usuario administrador y datos de prueba):
   ```bash
   php artisan migrate:fresh --seed
   ```

   **Credenciales del Administrador (Generado por el seeder):**
   - **Correo:** admin@test.com
   - **Contraseña:** password123
   ```

3. **Ejecución:**
   ```bash
   php artisan serve
   ```

## 📝 Notas de Implementación
- Se ha minimizado el uso de plugins externos para priorizar el uso de las herramientas nativas del Framework y JavaScript puro con AJAX, cumpliendo con la restricción de máximo 1 plugin.
- La interfaz es responsiva gracias al uso de Bootstrap.

---
*Desarrollado para la Prueba Diagnóstica de Programación - RHGO*
