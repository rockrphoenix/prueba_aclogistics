# Spacecraft Garage

Aplicacion web para gestionar una flota de naves espaciales para misiones a Marte.

## Requisitos

- PHP 8.0+
- MySQL 5.7+
- Servidor web (Apache, Nginx, o PHP built-in server)

## Instalacion

1. **Clonar o copiar el proyecto**

2. **Crear la base de datos**
   ```bash
   mysql -u root -p < database/schema.sql
   ```

3. **Configurar la conexion**

   Editar `config/config.php` con tus credenciales:
   ```php
   'db' => [
       'host' => '127.0.0.1',
       'name' => 'spacecrafts',
       'user' => 'root',
       'pass' => 'tu_password'
   ]
   ```

4. **Iniciar el servidor**
   ```bash
   cd public
   php -S localhost:8000
   ```

5. **Acceder a la aplicacion**

   Abrir `http://localhost:8000` en el navegador.

## Usuario de prueba

- **Email:** `admin@test.com`
- **Password:** `admin123`

---

## Estructura del Proyecto (MVC)

```
prueba_final/
├── app/
│   ├── Controllers/        # Logica de negocio
│   │   ├── AuthController.php
│   │   ├── SpacecraftController.php
│   │   └── AIController.php
│   ├── Models/             # Acceso a datos
│   │   ├── DB.php
│   │   ├── User.php
│   │   └── Spacecraft.php
│   └── Views/              # Plantillas HTML
│       ├── layouts/
│       ├── auth/
│       └── spacecraft/
├── config/
│   └── config.php
├── database/
│   └── schema.sql
└── public/                 # Punto de entrada web
    ├── api/
    ├── assets/
    ├── storage/uploads/
    └── *.php
```

---

## Funcionalidades

### Autenticacion (Normal Mode)
- Registro con confirmacion de email
- Login con validacion
- Recuperar contrasena
- Logout

### Dashboard (Normal Mode + AI)
- Lista de spacecrafts con grid animado
- Busqueda por nombre
- Filtros por nacionalidad y ano
- AI Search con lenguaje natural

### New Spacecraft (Normal Mode)
- Formulario con validaciones
- Upload de imagen
- Preview de imagen

### Vehicle Overview (Normal + Hard Mode)
- Gauges circulares animados
- Sliders interactivos
- Guardado en tiempo real
- Indicador de estado del sistema
- AI Scenario para ajuste automatico de valores

---

## Uso del AI Mock

La IA funciona detectando **palabras clave** en el texto que escribes.

### AI Search (Dashboard)

Usa estas palabras clave para filtrar spacecrafts:

| Query ejemplo | Que filtra |
|--------------|------------|
| `spacecrafts from mexico` | nationality = MX |
| `built after 2022` | year_min = 2023 |
| `american spacecrafts since 2020` | nationality = US, year_min = 2020 |
| `japanese before 2023` | nationality = JP, year_max = 2022 |
| `in 2024` | year_min = 2024, year_max = 2024 |
| `named Mars Pioneer` | search = "Mars Pioneer" |

**Paises soportados:**
- `mexico`, `mexican`, `mx`
- `usa`, `united states`, `american`, `us`
- `japan`, `japanese`, `jp`
- `germany`, `german`, `de`
- `france`, `french`, `fr`
- `uk`, `britain`, `british`, `england`
- `china`, `chinese`, `cn`
- `russia`, `russian`, `ru`
- `india`, `indian`
- `brazil`, `brazilian`, `br`

**Ejemplos completos:**
```
Show me mexican spacecrafts after 2022
American ships built since 2020
Japanese spacecraft in 2023
Find spacecrafts named Pioneer
```

---

### AI Scenario (Vehicle Overview)

Escribe un escenario y la IA ajustara automaticamente todos los valores del spacecraft.

| Palabra clave | Escenario | Efecto |
|--------------|-----------|--------|
| `atmosphere`, `reentry` | Atmospheric reentry | Altitude 120km, temp 42C, inclinacion 45 |
| `landing`, `touchdown` | Landing sequence | Altitude 5km, velocity 0.5, fuel 15% |
| `launch`, `takeoff`, `liftoff` | Launch sequence | Power 100%, fuel 90%, inclinacion 70 |
| `emergency`, `critical`, `alarm` | Emergency situation | CO2 0.6%, power 45%, temp 48C |
| `docking`, `dock`, `station` | Station docking | Velocity 0.1, inclinacion 2, altitude 400km |
| `cruise`, `transit`, `travel` | Interplanetary cruise | Velocity 10, inclinacion 0, stable |
| `sleep`, `rest`, `standby` | Crew rest mode | Power 50%, temp 18C |
| `mars` | Mars orbit insertion | Altitude 250km, fuel 40% |

**Ejemplos de uso:**
```
entering atmosphere
prepare for landing
emergency situation
docking with station
going to mars
crew rest mode
launch sequence
```

> **Nota:** Si escribes algo que no contiene ninguna palabra clave reconocida,
> se aplicaran los valores por defecto de "Stable orbit".

---

## API Endpoints

### POST `/api/ai_search.php`
Parsea una query de lenguaje natural y devuelve filtros.

**Request:**
```json
{
  "query": "mexican spacecrafts after 2022"
}
```

**Response:**
```json
{
  "filters": {
    "nationality": "MX",
    "year_min": 2023
  },
  "original_query": "mexican spacecrafts after 2022",
  "parsed": true
}
```

### POST `/api/ai_scenario.php`
Parsea un escenario y devuelve valores para el spacecraft.

**Request:**
```json
{
  "prompt": "entering atmosphere"
}
```

**Response:**
```json
{
  "scenario": "Atmospheric reentry",
  "values": {
    "altitude": 120,
    "velocity": 6.5,
    "cabin_temp": 42,
    "pressure": 14,
    "co2": 0.08,
    "inclination": 45,
    "fuel": 35,
    "power": 90
  },
  "prompt": "entering atmosphere"
}
```

### POST `/api/save_status.php`
Guarda un valor de status del spacecraft.

**Request:**
```json
{
  "spacecraft_id": 1,
  "field": "altitude",
  "value": 350
}
```

**Response:**
```json
{
  "success": true,
  "field": "altitude",
  "value": 350
}
```

---

## Tecnologias

- **Backend:** PHP 8 puro (sin frameworks)
- **Base de datos:** MySQL con PDO
- **Frontend:** HTML5, CSS3, JavaScript vanilla
- **Arquitectura:** MVC
- **Seguridad:** Password hashing, prepared statements, XSS protection
