# Health-Core · Núcleo central

Nodo central del sistema distribuido de telemedicina y farmacias automatizadas Health-Core.
Es la única fuente de verdad: guarda pacientes, médicos, expedientes, recetas firmadas, cobertura
y la auditoría de consumos. El centro clínico y el dispensador solo hablan con esta API.

- API: https://healthcore-core.onrender.com/api
- Panel de administración: https://healthcore-core.onrender.com/admin

Hecho con Laravel 12, Sanctum y Supabase (PostgreSQL).

## Arquitectura

```
Médico ──> Centro clínico ──┐  X-API-KEY + token
                            ├──> Núcleo (Laravel) ──> Supabase
Paciente ─> Dispensador ────┘  X-API-KEY
Administrador ─────────────────> Panel /admin
```

- Cada nodo tiene una API Key. El núcleo guarda solo su hash SHA-256 y su tipo (`clinico` o `dispensador`).
- El médico inicia sesión desde el clínico y recibe un token de Sanctum.
- Las recetas se firman con HMAC-SHA256 usando `FIRMA_SECRET`. El código que se le da al paciente son los primeros 6 caracteres de la firma.
- El surtido se hace en una transacción con bloqueo de la receta (`lockForUpdate`) y con `Idempotency-Key`, así una receta solo se puede surtir una vez.

## Endpoints

Todas las rutas van bajo `/api` y piden el header `X-API-KEY`. Las del clínico además piden `Authorization: Bearer <token>`.

| Método | Ruta | Nodo |
|---|---|---|
| GET | /nodos/me | los dos |
| POST | /auth/medicos/login | clínico |
| GET | /pacientes?curp= | clínico |
| POST | /pacientes | clínico |
| GET | /pacientes/{id}/expedientes | clínico |
| POST | /expedientes | clínico |
| GET | /medicamentos | clínico |
| POST | /recetas | clínico |
| POST | /pacientes/{id}/recargas | clínico (pide `Idempotency-Key`) |
| GET | /recetas/{folio}?codigo= | dispensador |
| POST | /recetas/{folio}/surtir | dispensador (pide `Idempotency-Key`) |

Los errores siempre vienen como `{ "error": "mensaje" }`:

| Código | Cuándo |
|---|---|
| 401 | Falta la API Key, es inválida o está revocada; token del médico inválido |
| 403 | El tipo de nodo no puede usar esa ruta |
| 404 | Paciente o receta no existe, o el código no coincide |
| 409 | Receta ya surtida o vencida; `Idempotency-Key` repetida con otros datos |
| 422 | Faltan campos o la cobertura es insuficiente |

El contrato completo está en [openapi.yaml](openapi.yaml).

## Base de datos

Las tablas se crean con las migraciones de Laravel y tienen RLS activo, así que la API pública de
Supabase no puede leerlas; solo el núcleo entra con el usuario de la base.

`nodos`, `medicos`, `pacientes`, `expedientes`, `medicamentos`, `recetas`, `receta_items`,
`consumos` (solo se inserta) y `recargas`.

Datos de prueba del seeder:

- Médicos: `laura.mendoza@healthcore.test` y `carlos.ruiz@healthcore.test`, contraseña `medico123`
- Pacientes: Juan Pérez (CURP `PELJ900101HGTRPN01`), María González (`GORM850512MGTNMR02`) y Pedro Hernández (`HESP000720HGTRTD03`, con poca cobertura)
- Medicamentos `MED-001` a `MED-006`; `MED-005` (Tramadol) y `MED-006` (Clonazepam) son controlados

## Panel de administración

En `/admin` el administrador puede:

- Crear nodos y generar su API Key (se muestra una sola vez) o revocarla
- Registrar médicos y activarlos o desactivarlos
- Agregar medicamentos y cambiar su precio o si son controlados
- Ver la auditoría de consumos, con filtro de controlados y por dispensador

## Instalación local

No hace falta PHP instalado, todo corre con Docker.

```bash
cp .env.example .env
# llenar DB_HOST, DB_USERNAME, DB_PASSWORD (Session pooler de Supabase), FIRMA_SECRET y ADMIN_*
docker build -t healthcore-core .
docker run --rm -v "$PWD":/app -w /app healthcore-core composer install
docker run --rm -v "$PWD":/app -w /app healthcore-core php artisan key:generate
docker run --rm -v "$PWD":/app -w /app healthcore-core php artisan migrate --seed
docker run --rm -v "$PWD":/app -w /app -p 8088:8000 healthcore-core php artisan serve --host=0.0.0.0 --port=8000
```

El seeder imprime las API Keys de prueba la primera vez que se corre.

### Variables de entorno

| Variable | Para qué |
|---|---|
| `APP_KEY` | Llave de Laravel |
| `DB_HOST`, `DB_USERNAME`, `DB_PASSWORD` | Session pooler de Supabase |
| `DB_SSLMODE` | `require` |
| `FIRMA_SECRET` | Secreto para firmar las recetas |
| `ADMIN_EMAIL`, `ADMIN_PASSWORD` | Usuario del panel (los usa el seeder) |

## Despliegue

Se despliega en Render con el `Dockerfile` (ver `render.yaml`). Al arrancar corre las migraciones
y levanta el servidor en el puerto que da Render. Cada push a `main` vuelve a desplegar.

## Pruebas en Postman

La colección está en `postman/healthcore-core.postman_collection.json`. Hay que llenar las
variables `api_key_clinico`, `api_key_dispensador` y `api_key_revocada` y correrla en orden con el Runner.

Incluye el flujo completo (login, consulta, receta, recarga, validar y surtir) y las pruebas obligatorias:

- Petición sin API Key → 401
- API Key revocada → 401
- API Key del dispensador en una ruta del clínico → 403
- Surtir dos veces la misma receta → 409
- Reintento con la misma `Idempotency-Key` → mismo resultado
- Receta con código incorrecto → 404
