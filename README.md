## 🚀 Instrucciones de Despliegue

Sigue estos pasos para descargar y ejecutar la aplicación en tu entorno local.

### Prerrequisitos
* Tener instalado **Docker** y **Docker Compose**.

### Ejecución

1.  **Clonar el repositorio:**
    Abre una terminal y ejecuta:

    git clone [https://github.com/luissanvil2/Practica-3-Docker.git]

2.  **Acceder al directorio:**
    cd Practica-3-Docker

3.  **Levantar la aplicación:**
    Ejecuta el siguiente comando para construir las imágenes y arrancar los servicios:

    docker-compose up -d --build

### 🌐 Acceso a la Aplicación

Una vez iniciados los contenedores, abre tu navegador y accede a:

* **Aplicación Web:** [http://localhost:8080]
* **Gestor de Base de Datos (Adminer):** [http://localhost:8081]
  * *Sistema:* PostgreSQL
  * *Servidor:* db
  * *Usuario:* admin
  * *Contraseña:* password123
  * *Base de datos:* misvisitas

### 🛑 Detener la aplicación
Para parar y eliminar los contenedores, ejecuta:

docker-compose down