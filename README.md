🦸‍♂️ Proyecto Tarea 5 — Sistema de Reportes con CodeIgniter 4

Este proyecto es una aplicación web desarrollada en PHP (CodeIgniter 4) que permite realizar búsquedas, filtrado y generación de reportes en PDF a partir de una base de datos de superhéroes. Incluye consultas dinámicas, filtros por editorial y vistas optimizadas para exportar la información.

📁 Estructura del proyecto
app/
 ├── Controllers/
 │   ├── BusquedaController.php
 │   ├── FiltroController.php
 │   └── ReporteController.php
 ├── Models/
 │   └── Superhero.php
 ├── Views/
 │   ├── filtro.php
 │   ├── busqueda.php
 │   ├── busqueda_pdf.php
 │   └── reportes/
 │       ├── reporte1.php
 │       ├── reporte2.php
 │       ├── reporte3.php
 │       └── reporte4.php
├── Config/
│   └── Database.php
└── ...

⚙️ Requisitos

PHP 8.1 o superior

Composer

Servidor local (XAMPP, Laragon o similar)

MySQL / MariaDB

Extensiones de PHP habilitadas:

intl

mbstring

openssl

pdo_mysql

🚀 Instalación y configuración

Clona el repositorio o descomprime el ZIP

git clone https://github.com/VinaVieja/Tarea5.git


Instala las dependencias

composer install


Configura la conexión a la base de datos
Edita app/Config/Database.php con tus credenciales locales:

public $default = [
    'DSN'      => '',
    'hostname' => 'localhost',
    'username' => 'root',
    'password' => '',
    'database' => 'superheroes_db'
];


Importa los archivos SQL
En el directorio raíz se incluyen:

01_reference_data.sql

02_hero_attribute.sql

03_hero_power.sql

Ejecuta cada uno en tu gestor de base de datos (por ejemplo, phpMyAdmin).

Levanta el servidor local

php spark serve


Luego accede a http://localhost:8080

🧩 Funcionalidades principales
🔍 Módulo de Búsqueda

Permite buscar superhéroes por nombre y generar un PDF con los resultados.

Controlador: BusquedaController

Vista: busqueda.php

Generación PDF: busqueda_pdf.php

🧠 Módulo de Filtro

Filtra superhéroes por editorial (publisher) y muestra los resultados.

Controlador: FiltroController

Vista: filtro.php

📊 Módulo de Reportes

Genera reportes en PDF con diferentes vistas:

Reporte general simple

Reporte de finanzas (ejemplo con datos estáticos)

Reporte de superhéroes con unión de tablas

Reporte filtrado por editorial

Controlador: ReporteController

Vistas: /reportes/reporteX.php

🧱 Estructura del modelo

Superhero.php

class Superhero extends Model
{
    protected $table = 'superhero';
    protected $primaryKey = 'id';
    protected $allowedFields = ['superhero_name', 'full_name', 'publisher_id', 'alignment_id'];

    public function searchByName(string $term)
    {
        return $this->like('superhero_name', $term)->findAll();
    }

    public function getAllWithPublisher()
    {
        return $this->select('superhero.*, publisher.publisher_name, alignment.alignment')
                    ->join('publisher', 'publisher.id = superhero.publisher_id', 'left')
                    ->join('alignment', 'alignment.id = superhero.alignment_id', 'left')
                    ->findAll();
    }
}

📦 Librerías utilizadas

CodeIgniter 4.5+

HTML2PDF (para exportar reportes en PDF)

Bootstrap 5 (en las vistas para formato)

MySQL Query Builder

🧠 Créditos

Proyecto de Frankiga-GA
Basado en prácticas de generación de reportes dinámicos con CodeIgniter 4.