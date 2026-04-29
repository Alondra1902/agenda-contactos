# 📒 Agenda de Contactos

## Integrantes del equipo
- De los Santos Molina Lourdes Alondra
- Morales Ruiz Erick Leonardo
- Toledo Velasquez Cesar Yael

## Nombre de la materia
- Programación Web / Desarrollo Web con PHP

## Descripción del proyecto
Aplicación web dinámica para gestionar una agenda de contactos. Permite crear, ver, editar, eliminar y buscar contactos, incluyendo subida de fotos. Desarrollada con PHP, MySQL y PDO.

## Tecnologías utilizadas
- **PHP** — Lógica del servidor, validaciones, CRUD
- **MySQL / MariaDB** — Base de datos relacional
- **PDO** — Conexión segura a base de datos con sentencias preparadas
- **HTML5** — Estructura y validación en cliente
- **CSS3** — Estilos externos (`css/styles.css`)

## Funcionalidades implementadas (CRUD completo)

| Operación | Archivo | Descripción |
|-----------|---------|-------------|
| **CREATE** | `crear.php` + `guardar.php` | Formulario y guardado de nuevos contactos |
| **READ** | `index.php` | Listado de todos los contactos |
| **READ** | `ver.php` | Detalle individual de un contacto |
| **UPDATE** | `editar.php` + `actualizar.php` | Formulario y actualización de contactos |
| **DELETE** | `eliminar.php` | Eliminación con confirmación via POST |
| **SEARCH** | `index.php` | Búsqueda por nombre, apellido, teléfono o email |

## Estructura del proyecto
```
/
├── index.php           # Listado de contactos (READ)
├── crear.php           # Formulario de creación (CREATE vista)
├── guardar.php         # Procesa INSERT
├── editar.php          # Formulario de edición (UPDATE vista)
├── actualizar.php      # Procesa UPDATE
├── ver.php             # Detalle de contacto (READ individual)
├── eliminar.php        # Eliminación con confirmación (DELETE)
├── agenda_contactos.sql
│
├── config/
│   └── db.php          # Conexión PDO
│
├── includes/
│   ├── header.php
│   ├── menu.php
│   └── footer.php
│
├── css/
│   └── styles.css
│
└── uploads/            # Fotos de contactos
```

## Seguridad implementada
- **PDO con sentencias preparadas** — prevención de SQL Injection
- **`htmlspecialchars()`** — sanitización de salida (XSS)
- **Validación en servidor** — PHP valida todos los campos
- **Validación en cliente** — HTML5 (`required`, `type`, `pattern`)
- **Eliminación via POST** — evita borrado accidental por GET
- **Verificación de tipo MIME real** — para subida de fotos segura
- **Errores SQL no visibles al usuario** — se registran en log

## Instalación y uso

1. Importa `agenda_contactos.sql` en tu base de datos MySQL
2. Edita `config/db.php` con tus credenciales
3. Sube los archivos a tu hosting (InfinityFree, 000webhost, etc.)
4. Asegúrate de que la carpeta `uploads/` tenga permisos de escritura (755 o 777)
5. Abre `index.php` en el navegador

## Link del sistema publicado
🌐 http://agenda-contactos.xo.je
