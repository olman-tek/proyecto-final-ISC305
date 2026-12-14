# Hotel Vista Mar

Sistema web de **reservaciones y facturación** para un hotel pequeño. Proyecto final de **ISC-305 Programación Web** (UNAH). Está hecho con Laravel (renderizado del lado del servidor con Blade), MySQL y una API REST protegida con Laravel Sanctum.

**Autor(es):** Olman Fernando Moreno Izaguirre - 20192300257

---

## 1. El problema

Un hotel pequeño suele llevar sus reservaciones y facturas en cuadernos u hojas sueltas. Eso produce errores que cuestan dinero:

- Habitaciones reservadas dos veces para las mismas fechas.
- Totales mal calculados (noches, servicios, impuestos).
- Facturas sin correlativo ordenado, sin el CAI o con el ISV mal desglosado.
- Información dispersa: nadie sabe de un vistazo cuántas habitaciones hay libres ni cuánto se facturó en el mes.

**Objetivo:** una aplicación que centralice habitaciones, clientes, servicios, reservaciones y facturas, evite los traslapes de fechas, calcule los costos solos y emita facturas con numeración correlativa. Está pensada para ofrecerse como servicio a hoteles pequeños.

## 2. Los cinco módulos

| Módulo | Tipo | Función |
|---|---|---|
| **Habitaciones** | Catálogo | Inventario de habitaciones con tipo, capacidad, precio por noche y estado (Disponible, Reservada, Ocupada, Sucia, Mantenimiento), con acciones para marcarlas como limpias y enviarlas a mantenimiento. |
| **Clientes** | Catálogo | Huéspedes con identidad y RTN (necesario para la factura), con su historial de reservaciones y facturas. |
| **Servicios adicionales** | Catálogo | Desayuno, lavandería, transporte, etc., con su precio. |
| **Reservaciones** | Transaccional | Crea la estadía, calcula noches y costos, suma servicios y cambia el estado de la habitación. |
| **Facturación** | Documento fiscal | Genera la factura de cada reservación con CAI, RTN, ISV 15% y tasa turística 4%. |

Cada módulo tiene crear, mostrar, actualizar y eliminar, con búsqueda, filtros y paginación del servidor. Los criterios de búsqueda y filtro se conservan al cambiar de página y se pueden limpiar. El inicio de sesión no cuenta como módulo.

Además hay:

- Un **panel de inicio** con la ocupación, las reservaciones activas, las próximas llegadas, lo facturado en el mes y una alerta cuando el CAI está por vencer.
- Otros dos reportes en el menú *Reportes*: **ocupación por mes** (noches vendidas frente a noches disponibles) y **servicios más vendidos** (unidades e ingreso por servicio, por año). Son consultas de solo lectura.
- Los servicios se clasifican en Alimentos, Lavandería, Spa, Transporte u Otros; las reservaciones registran canal (Directa por defecto) y huéspedes, limitados por la capacidad de la habitación. El reporte de solo lectura **Reservaciones por canal** presenta cantidad e ingreso con filtro por año.
- Las habitaciones admiten piso y observaciones opcionales. Los clientes registran país, Honduras por defecto.
- Un **reporte de facturación** (menú *Reportes*) con todos los meses del año elegido: facturas emitidas, subtotal, ISV, tasa turística y total de cada mes, un gráfico de barras, el mejor mes y el total del año. Muestra también el ingreso del hotel sin impuestos, porque el ISV y la tasa turística no son ganancia del hotel. Solo cuenta facturas emitidas, por su fecha de emisión.

### Reglas de negocio

**Reservaciones** (módulo transaccional)

- Una reservación no puede traslaparse con otra activa de la misma habitación. Una estadía que sale el día 10 y otra que entra el día 10 no se traslapan.
- No se reserva una habitación en mantenimiento.
- La fecha de salida debe ser posterior a la de entrada.
- Guarda el precio por noche y el de cada servicio al momento de reservar, para que cambios de precio posteriores no alteren reservaciones ni facturas ya hechas.
- Se puede **editar** mientras esté Activa y no tenga una factura vigente (Borrador o Emitida). La habitación no se cambia.
- **Cancelar** y **finalizar** (check-out) solo aplican a reservaciones Activas. Al cancelar la habitación queda Disponible; al finalizar queda **Sucia** hasta que se marque como limpia.
- Las habitaciones en estado **Sucia** se pueden reservar. Después del check-out quedan sucias; al marcarlas como limpias pasan a **Reservada** si tienen una reservación Activa, o a **Disponible** si no tienen ninguna.
- Solo se **elimina** una reservación Cancelada y sin facturas.

**Facturación**

- La factura nace en **Borrador**, sin número. Al **emitirla** toma el siguiente número del CAI, copia el CAI y el RTN del emisor y fija la fecha de emisión.
- No se emite si el CAI venció o si se agotó el rango autorizado.
- Una factura emitida **no se borra, se anula**. Su número no se reutiliza.
- Solo se **elimina** un Borrador. Solo se **edita** un Borrador (nombre y RTN del cliente en la factura; los montos salen de la reservación).
- Una reservación no puede tener dos facturas vigentes, y una reservación cancelada no se factura.

**Cálculo de impuestos**

| Concepto | Cálculo |
|---|---|
| Subtotal | alojamiento + servicios |
| ISV 15% | 15% del subtotal |
| Tasa por servicios turísticos 4% | 4% **solo del alojamiento** |
| Total | subtotal + ISV + tasa turística |

Ejemplo: 2 noches a L 1,000.00 y L 200.00 en servicios dan un subtotal de L 2,200.00, ISV de L 330.00, tasa turística de L 80.00 y un total de **L 2,610.00**.

Supuestos: los precios de habitaciones y servicios **no incluyen impuestos**, y el ISV no se calcula sobre la tasa turística.

> **Aviso sobre los datos fiscales.** El CAI, el RTN del hotel y el rango de numeración que carga el seeder son **datos de demostración**. Un sistema real necesita el CAI autorizado por el SAR. Antes de usarlo en un negocio real hay que confirmar los requisitos con el SAR o con un contador.

## 3. Tecnologías

| | |
|---|---|
| Lenguaje y framework | PHP 8.4.1 o superior, Laravel 13 |
| Base de datos | MySQL (migraciones y seeders de Laravel) |
| Vistas | Blade (SSR) y Bootstrap 5.3 con Bootstrap Icons |
| Autenticación web | Sesión de Laravel, contraseñas con hash, protección CSRF |
| Autenticación API | Laravel Sanctum (token Bearer con vigencia de 2 horas) |
| Documentación de la API | Colección de Postman |

Bootstrap, los íconos y la tipografía están dentro de `public/`, así que **no hace falta Node.js ni compilar assets**, y la aplicación se ve igual sin conexión a internet.

## 4. Requisitos

- PHP 8.4.1 o superior (lo exigen las dependencias fijadas en `composer.lock`) con las extensiones `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json` y `fileinfo`.
- Composer 2.
- MySQL 8 (o MariaDB equivalente) en ejecución.
- Git.
- Postman, para probar la API.

## 5. Instalación

```bash
# 1. Clonar el repositorio y entrar a la carpeta de la aplicación (donde está el archivo artisan)
git clone https://github.com/olman-tek/proyecto-final-ISC305.git
cd proyecto-final-ISC305/HotelVistaMar

# 2. Instalar las dependencias
composer install

# 3. Crear el archivo de configuración y la llave de la aplicación
copy .env.example .env        # en Linux o macOS: cp .env.example .env
php artisan key:generate
```

> Si en su copia el archivo `artisan` está en la raíz del repositorio, omita `cd proyecto-final-ISC305/HotelVistaMar` y use la carpeta donde se encuentra `artisan`.

### Configuración de la base de datos

Cree la base de datos vacía en MySQL:

```sql
CREATE DATABASE HotelVistaMar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Revise estas claves en el archivo `.env` y ajuste el usuario y la contraseña de su MySQL local:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=HotelVistaMar
DB_USERNAME=root
DB_PASSWORD=
```

El archivo `.env` no se sube al repositorio. El archivo `.env.example` no contiene claves ni contraseñas.

### Migraciones y datos de demostración

```bash
php artisan migrate --seed
```

Para **reconstruir la base desde cero** (borra todas las tablas y datos de la base configurada, así que solo debe usarse en desarrollo):

```bash
php artisan migrate:fresh --seed
```

Los seeders cargan datos de demostración para los cinco módulos:

| Seeder | Qué crea |
|---|---|
| `UsuarioSeeder` | El usuario administrador de demostración |
| `HabitacionSeeder` | Habitaciones de varios tipos y precios |
| `ClienteSeeder` | Clientes con identidad y RTN |
| `ServicioSeeder` | Servicios adicionales |
| `ConfiguracionFiscalSeeder` | Datos fiscales de demostración (RTN del hotel, CAI y rango de numeración) |
| `ReservacionSeeder` | 5 reservaciones en estados Activa, Cancelada y Finalizada |
| `FacturaSeeder` | 3 facturas: una Emitida, una en Borrador y una Anulada |

Los seeders de habitaciones, clientes, servicios y configuración fiscal usan `updateOrCreate` para mantener los registros de demostración reproducibles. El seeder de usuarios busca la cuenta por correo antes de guardarla; los de reservaciones y facturas se detienen si ya hay registros para no duplicarlos. Las fechas de las reservaciones son relativas al día de ejecución y se crean con el mismo servicio que usa la aplicación, por lo que respetan las reglas del sistema.

### Ejecutar la aplicación

```bash
php artisan serve
```

Abra `http://127.0.0.1:8000`.

### Credenciales de demostración

| Usuario | Contraseña |
|---|---|
| `admin` | `12345678` |

Son credenciales solo para demostración. En un entorno real deben cambiarse.

## 6. Seguridad

- Inicio y cierre de sesión funcionales. Todas las rutas de los módulos exigen sesión; sin ella se redirige al login.
- Contraseñas almacenadas con hash (`Hash::make`); nunca en texto legible.
- Validación en el servidor con `FormRequest` en todos los formularios, además de la validación del navegador.
- Protección CSRF (`@csrf`) en todos los formularios.
- El login web y el de la API están limitados a 6 intentos por minuto por dirección IP (el límite se comparte entre ambos). Si se supera, responde `429` y hay que esperar un minuto.
- La API exige token Bearer (Sanctum) en todos los módulos; el token vence a las 2 horas y se revoca al cerrar sesión.
- Las operaciones que modifican varias tablas (crear o editar una reservación, cancelar, finalizar, emitir una factura) se ejecutan dentro de una transacción de base de datos con bloqueo de filas. Si algo falla, no queda nada a medias, y dos usuarios no pueden tomar la misma habitación ni el mismo número de factura.

## 7. API REST

URL base: `http://127.0.0.1:8000/api`

Todas las solicitudes deben enviar `Accept: application/json`. Las que llevan cuerpo también `Content-Type: application/json`.

### Obtener y usar el token

1. Inicie sesión (la ruta es pública):

   ```http
   POST /api/login
   Content-Type: application/json

   { "username": "admin", "password": "12345678" }
   ```

   Respuesta `200`:

   ```json
   {
     "token_type": "Bearer",
     "access_token": "1|...",
     "expires_in": 7200,
     "user": { "id": 1, "name": "Administrador", "username": "admin" }
   }
   ```

2. Envíe el token en cada solicitud protegida:

   ```http
   Authorization: Bearer 1|...
   ```

3. `POST /api/logout` revoca el token usado.

### Endpoints

Las rutas protegidas son las mismas para los cinco módulos. Para `{recurso}` use `habitaciones`, `clientes`, `servicios`, `reservaciones` o `facturas`.

| Método | Ruta | Descripción |
|---|---|---|
| `GET` | `/api/{recurso}` | Listado paginado (10 por página) con búsqueda y filtros |
| `GET` | `/api/{recurso}/{id}` | Detalle de un registro |
| `POST` | `/api/{recurso}` | Crear (en facturas, genera el borrador de una reservación) |
| `PUT` | `/api/{recurso}/{id}` | Actualizar |
| `DELETE` | `/api/{recurso}/{id}` | Eliminar, si las reglas lo permiten |
| `PATCH` | `/api/reservaciones/{id}/cancelar` | Cancelar una reservación |
| `PATCH` | `/api/reservaciones/{id}/finalizar` | Finalizar una reservación |
| `PATCH` | `/api/facturas/{id}/emitir` | Emitir una factura en borrador |
| `PATCH` | `/api/facturas/{id}/anular` | Anular una factura emitida |
| `GET` | `/api/me` | Usuario del token |
| `POST` | `/api/logout` | Revocar el token |

### Parámetros de los listados

| Módulo | Parámetros opcionales |
|---|---|
| Habitaciones | `buscar` (número), `tipo`, `estado`, `page` |
| Clientes | `buscar` (nombre, apellido o identidad), `rtn` (`con` o `sin`), `page` |
| Servicios | `buscar` (nombre), `precio_min`, `precio_max`, `categoria` (Alimentos, Lavandería, Spa, Transporte u Otros), `page` |
| Reservaciones | `buscar` (cliente, identidad o habitación), `estado`, `desde` (AAAA-MM-DD), `canal` (Directa, Teléfono, Web o Agencia), `page` |
| Facturas | `buscar` (número, cliente o RTN), `estado`, `desde` (AAAA-MM-DD), `page` |

Los parámetros se combinan entre sí. Ejemplo:

```http
GET /api/reservaciones?estado=Activa&desde=2026-12-01&canal=Web&page=2
```

### Ejemplo: crear una reservación

```http
POST /api/reservaciones
Authorization: Bearer 1|...
Accept: application/json
Content-Type: application/json

{
  "cliente_id": 1,
  "habitacion_id": 6,
  "fecha_entrada": "2027-01-10",
  "fecha_salida": "2027-01-12",
  "servicios": { "1": 2 },
  "observaciones": "Llegada tarde"
}
```

`servicios` es un objeto `{ "ID_servicio": cantidad }`. Responde `201` con la reservación, su cliente, la habitación y los servicios, con los totales calculados.

### Códigos de respuesta

| Código | Significado |
|---|---|
| `200` | Consulta o actualización correcta |
| `201` | Registro creado |
| `204` | Eliminado, sin cuerpo |
| `401` | Falta el token, es inválido o venció |
| `404` | El registro no existe |
| `409` | Una regla de negocio lo impide (traslape de fechas, estado que no lo permite, registro con dependencias) |
| `422` | Falló la validación; el cuerpo trae `errors` por campo |
| `429` | Se superó el límite de solicitudes |

Formato de los errores de validación:

```json
{ "message": "Resumen del problema.", "errors": { "campo": ["Detalle."] } }
```

Los errores `404` y `409` solo traen `message`.

### Colección de Postman

El archivo está en [`HotelVistaMar/postman/Hotel_Vista_Mar_API.postman_collection.json`](HotelVistaMar/postman/Hotel_Vista_Mar_API.postman_collection.json).

1. En Postman, use **Import** y seleccione el archivo.
2. Revise la variable `base_url` de la colección (por defecto `http://127.0.0.1:8000/api`).
3. Ejecute **Autenticación > Login (obtener token)**. El token se guarda solo en la variable `token`.
4. Ejecute cualquier otra solicitud.

La colección tiene una carpeta por módulo, descripciones, encabezados, parámetros, cuerpos JSON de ejemplo y respuestas de ejemplo exitosas y de error. No incluye tokens reales.

## 8. Estructura del proyecto

```
HotelVistaMar/
├── app/
│   ├── Http/
│   │   ├── Controllers/            Controladores web (uno por módulo) y de inicio
│   │   │   └── Api/                Controladores de la API (JSON)
│   │   └── Requests/               Validaciones de los formularios y de la API
│   ├── Models/                     Modelos Eloquent y sus relaciones
│   └── Services/                   Reglas de negocio y transacciones
│       ├── ReservacionService.php  Crear, editar, cancelar y finalizar reservaciones
│       └── FacturaService.php      Generar borrador, emitir y anular facturas
├── database/
│   ├── migrations/                 Estructura de las tablas
│   └── seeders/                    Datos de demostración
├── resources/views/                Vistas Blade por módulo (layouts, auth, inicio...)
├── routes/
│   ├── web.php                     Rutas de la aplicación web
│   └── api.php                     Rutas de la API
├── public/                         Estilos, imágenes, fuentes y librerías locales
└── postman/                        Colección de Postman
```

Los controladores web y los de la API usan los mismos servicios, así que las reglas de negocio son idénticas en ambos lados.

## 9. Casos de prueba

Casos de prueba sobre los datos de demostración.

| N.º | Prueba | Resultado esperado |
|---|---|---|
| CP-01 | Iniciar sesión con `admin` / `12345678` | Entra al panel de inicio |
| CP-02 | Iniciar sesión con una contraseña incorrecta | Mensaje de credenciales incorrectas |
| CP-03 | Abrir `/habitaciones` sin sesión | Redirige al login |
| CP-04 | Crear una habitación con un número ya existente | Error de validación; no se guarda |
| CP-05 | Eliminar una habitación que tiene reservaciones | Se rechaza con un mensaje |
| CP-06 | Crear un cliente con una identidad de formato inválido | Error de validación en el campo |
| CP-07 | Eliminar un servicio ya usado en una reservación | Se rechaza con un mensaje |
| CP-08 | Crear una reservación válida con servicios | Totales correctos; la habitación pasa a Reservada |
| CP-09 | Crear una reservación que choca con otra de la misma habitación | Se rechaza; no se guarda nada |
| CP-10 | Fecha de salida igual o anterior a la de entrada | Error de validación en el campo |
| CP-11 | Editar una reservación activa sin factura | Se recalculan noches y totales; el precio por noche no cambia |
| CP-12 | Editar una reservación que ya tiene factura vigente | No se permite |
| CP-13 | Cancelar una reservación activa | Queda Cancelada y la habitación vuelve a Disponible |
| CP-14 | Finalizar una reservación activa | Queda Finalizada y la habitación queda en estado `Sucia` hasta que se marque como limpia |
| CP-15 | Eliminar una reservación cancelada sin facturas / una activa | La primera se elimina; la segunda no tiene botón y la API responde 409 |
| CP-16 | Generar la factura de una reservación | Borrador sin número, con ISV 15% y tasa turística 4% sobre el alojamiento |
| CP-17 | Generar una segunda factura de la misma reservación | Se rechaza: ya hay una vigente |
| CP-18 | Emitir un borrador | Recibe el siguiente número del CAI, el CAI y la fecha de hoy |
| CP-19 | Emitir con el CAI vencido o el rango agotado | Se rechaza con un mensaje |
| CP-20 | Anular una factura emitida | Queda Anulada; su número no se reutiliza |
| CP-21 | Eliminar una factura emitida / un borrador | La emitida se rechaza; el borrador se elimina |
| CP-22 | Buscar, filtrar y cambiar de página en un listado | Los criterios se conservan; "Limpiar" los quita; sin resultados se muestra un mensaje |
| CP-23 | Llamar a la API sin token | `401` |
| CP-24 | `POST /api/login`, usar el token y luego `POST /api/logout` | El token funciona y después de cerrar sesión responde `401` |
| CP-25 | `POST /api/reservaciones` con el cuerpo vacío | `422` con los errores por campo |
| CP-26 | Abrir *Reportes* y cambiar el año | Muestra los meses del año elegido y el total anual; las facturas anuladas no cuentan |

## 10. Alcance y trabajo futuro

**Incluye:** inicio de sesión, los cinco módulos con búsqueda, paginación y filtros, una API protegida documentada en Postman, facturación con numeración correlativa, CAI de demostración, RTN y desglose de impuestos, y un reporte de facturación mensual y anual.

**Queda fuera de esta versión:**

- Pagos en línea.
- Facturación electrónica con validación en línea.
- Factura en PDF o imprimible y exportación de reportes a Excel.
- Salones de eventos, caja con turnos y bitácora de auditoría.
- Roles y permisos diferenciados.
- Aplicación móvil para recepción y para huéspedes, que consumiría esta misma API.

## 11. Licencia

Proyecto académico de la UNAH. Uso educativo.
