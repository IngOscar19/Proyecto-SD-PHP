# 🏡 Microservicio de Propiedades (Backend PHP)

Este proyecto es una API RESTful desarrollada en **PHP Nativo** siguiendo una arquitectura MVC. Se encarga de la gestión de propiedades inmobiliarias (CRUD), validación de seguridad mediante **JWT** y persistencia de datos en **PostgreSQL**.

## 🚀 Características

* **Arquitectura:** MVC (Modelo-Vista-Controlador).
* **Base de Datos:** PostgreSQL.
* **Seguridad:** Autenticación vía JWT (JSON Web Tokens).
* **Ruteo:** Router personalizado.
* **Contenerización:** Docker y Docker Compose.

---

## 📋 Requisitos Previos

Asegúrate de tener instalado:
* [Docker Desktop](https://www.docker.com/products/docker-desktop/)
* [Composer](https://getcomposer.org/) 
* Git
* PHP 

---

## ⚙️ Configuración del Entorno 

Antes de iniciar, ajusta el archivo **`Connection.php`** en la raíz del proyecto  con las siguientes variables.

> **Nota:** Si usas Docker, el `DB_HOST` suele ser el nombre del servicio en el docker-compose (ej. `postgres_dev` o `db`). Si corres PHP localmente, usa `localhost`.

```ini
# Configuración de Base de Datos
    private static $host = "localhost";
    private static $db_name = "db_propiedades"; 
    private static $user_name = "root";     
    private static $password = "12345678";     
    private static $port = "5432";

# Configuración JWT (Debe coincidir con el microservicio de Usuarios)
JWT_SECRET=tu_clave_secreta_super_segura
````

-----

## 🐳 Levantar con Docker (Recomendado)

Si ya tienes el archivo `docker-compose.yml` configurado en la raíz, sigue estos pasos:

### 1\. Construir e Iniciar Contenedores

Ejecuta el siguiente comando en la terminal para descargar las imágenes y levantar el servidor:

```bash
docker-compose up -d --build
```

  * `-d`: Ejecuta los contenedores en segundo plano (detached mode).
  * `--build`: Fuerza la reconstrucción de la imagen si hubo cambios en el Dockerfile.

### 2\. Verificar que está corriendo

Puedes ver los contenedores activos con:

```bash
docker ps
```

### 3\. Detener los servicios

Para apagar todo:

```bash
docker-compose down
```

-----

## 🐘 Ejecución Manual (Sin Docker)

Si prefieres correrlo en tu máquina local con PHP instalado:

1.  **Instalar dependencias:**
    ```bash
    composer install
    ```
2.  **Generar mapa de clases:**
    ```bash
    composer dump-autoload
    ```
3.  **Iniciar servidor de desarrollo:**
    ```bash
    php -S localhost:8000 -t public
    ```
    *La API estará disponible en `http://localhost:8000`*

-----

## 🔌 Endpoints de la API

La API responde en formato JSON. Se requiere el Header `Authorization: Bearer <TOKEN>` para las rutas protegidas.

### 🏠 Propiedades

| Método | Endpoint | Descripción | Auth |
| :--- | :--- | :--- | :--- |
| **GET** | `/properties` | Obtiene todas las propiedades (Feed Global). | ✅ |
| **GET** | `/properties/my` | Obtiene solo las propiedades del usuario logueado. | ✅ |
| **GET** | `/properties/detail?params={"id":"uuid"}` | Obtiene el detalle de una propiedad específica. | ✅ |
| **POST** | `/properties` | Crea una nueva propiedad. | ✅ |
| **PUT** | `/properties` | Actualiza una propiedad existente (requiere ID en body). | ✅ |
| **DELETE** | `/properties` | Elimina una propiedad (requiere ID en body). | ✅ |

### Ejemplo de JSON para Crear (POST):

```json
{
    "tipo_propiedad": "Casa",
    "direccion": "Av. Principal 123",
    "ciudad": "San Miguel de Allende",
    "codigo_postal": "37700",
    "precio": 3500000.00,
    "metros_cuadrados": 150.5,
    "habitaciones": 3,
    "banos": 2,
    "disponible": true
}
```

-----

## 🗄️ Base de Datos

El proyecto incluye un script SQL (`script_postgres.sql`) para inicializar la base de datos.

Si usas Docker, puedes restaurar la estructura y datos ejecutando:

```bash
cat script_postgres.sql | docker exec -i postgres_dev psql -U root -d db_propiedades
```

*(Asegúrate de que el contenedor de BD se llame `postgres_dev` o ajusta el nombre).*

-----

## 🛠️ Solución de Problemas Comunes

  * **Error "Class not found":**
    Ejecuta `composer dump-autoload` para regenerar el mapa de clases.
  * **Error de Conexión BD:**
    Verifica que el `DB_HOST` en el `Connection.php` coincida con el nombre del servicio en Docker o `localhost` si es local.
  * **Error de CORS:**
    Verifica que los headers en `index.php` permitan el origen de tu Frontend (Angular).

<!-- end list -->

```
```











