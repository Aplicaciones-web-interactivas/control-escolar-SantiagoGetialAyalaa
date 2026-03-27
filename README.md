# 📚 Sistema de Control Escolar - Laravel

## 🧾 Descripción

Este proyecto es un sistema de control escolar desarrollado en Laravel que permite gestionar:

* Usuarios (administradores, maestros y alumnos)
* Materias
* Horarios
* Grupos
* Inscripciones
* Calificaciones
* Tareas
* Entregas de tareas en formato PDF

El sistema está diseñado para facilitar la gestión académica y el seguimiento de actividades escolares.

---

## ⚙️ Tecnologías utilizadas

* PHP
* Laravel
* Blade (motor de plantillas)
* SQLite (base de datos)
* HTML / CSS

---

## 🚀 Instalación y ejecución

### 1. Clonar el repositorio

```bash
git clone <URL_DEL_REPOSITORIO>
cd nombre-del-proyecto
```

---

### 2. Instalar dependencias

```bash
composer install
```

---

### 3. Configurar archivo de entorno

```bash
cp .env.example .env
```

---

### 4. Generar clave de la aplicación

```bash
php artisan key:generate
```

---

### 5. Configurar base de datos

En el archivo `.env`:

```env
DB_CONNECTION=sqlite
```

Crear el archivo de base de datos:

```bash
touch database/database.sqlite
```

---

### 6. Ejecutar migraciones

```bash
php artisan migrate:fresh
```

---

### 7. Crear enlace de almacenamiento (para archivos PDF)

```bash
php artisan storage:link
```

---

### 8. Ejecutar el servidor

```bash
php artisan serve
```

Abrir en navegador:

```
http://127.0.0.1:8000
```

---

## 👥 Roles del sistema

### 🔐 Administrador

* Gestión general del sistema

### 👨‍🏫 Maestro

* Crear tareas
* Asignar tareas a grupos
* Ver entregas de alumnos

### 👨‍🎓 Alumno

* Visualizar tareas asignadas
* Subir tareas en formato PDF

---

## 📦 Módulos del sistema

### 📘 Materias

* Crear, editar y eliminar materias

### 🕒 Horarios

* Asignar materias a maestros
* Definir horarios de clase

### 👥 Grupos

* Asociar grupos a horarios

### 📝 Inscripciones

* Inscribir alumnos en grupos

### 📊 Calificaciones

* Registrar calificaciones por alumno

### 📚 Tareas

* Los maestros pueden:

  * Crear tareas
  * Asignarlas a grupos
  * Definir fecha de entrega

### 📤 Entregas

* Los alumnos pueden:

  * Subir archivos PDF
  * Entregar tareas
* Validaciones:

  * Solo archivos PDF
  * Tamaño máximo 2MB
  * No se permite doble entrega

---

## 🔄 Flujo del sistema

### 👨‍🏫 Maestro

1. Crea materia
2. Crea horario
3. Crea grupo
4. Crea tarea

### 👨‍🎓 Alumno

1. Se inscribe a un grupo
2. Visualiza tareas
3. Sube archivo PDF como entrega

---

## 🔒 Validaciones implementadas

* Campos obligatorios en formularios
* Solo usuarios con rol adecuado acceden a funciones
* Solo alumnos activos pueden inscribirse
* Subida de archivos limitada a PDF
* Evita entregas duplicadas

---

## 📁 Estructura básica

```
app/
 ├── Models/
 ├── Http/Controllers/
resources/
 ├── views/
routes/
 ├── web.php
database/
 ├── migrations/
```

---

## 🧠 Notas importantes

* El sistema utiliza sesiones para manejar autenticación básica
* No se utilizan librerías avanzadas para mantener simplicidad
* Está diseñado con fines académicos

---

## 🧪 Pruebas recomendadas

* Crear usuarios con distintos roles
* Crear materias, horarios y grupos
* Inscribir alumnos
* Crear tareas
* Subir entregas en PDF

---

## 📌 Autor

Desarrollado por estudiante de Ingeniería (proyecto académico).

---

## 📄 Licencia

Uso académico.
