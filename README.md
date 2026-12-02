# Rifa UPLA — Certamen 2

Requiere PHP 8.2+, Composer y extensiones habituales de Laravel (mbstring, openssl, fileinfo, XML). Desde la carpeta del proyecto:

```bash
composer install
copy .env.example .env
php artisan key:generate
php -r "echo bin2hex(random_bytes(32));"
```
Copia el resultado en JWT_SECRET dentro de .env. En Linux/macOS usa `cp` en vez de `copy`.

```bash
php artisan serve
```
Abre http://127.0.0.1:8000. Usuario userupla / contraseña upla123. Solo credenciales de demostración. No requiere MySQL. No publiques .env.

## Postman
POST /api/login JSON {"usuario":"userupla","contrasena":"upla123"}. Copia token y usa Authorization: Bearer TOKEN. GET /api/participantes, GET /api/premios, POST /api/participantes con nombre, apellido, numero_rifa (88 por ejemplo), PUT /api/participantes/5 con los mismos campos, DELETE /api/participantes/5 (usa el ID devuelto), POST /api/salir. Repite GET para verificar 401. También se incluyen registrar, actualizar y eliminar con métodos originales bajo rutas sin .php.

## Guion del video
1. Mostrar login con CAPTCHA y rutas protegidas. Explicar Auth::attempt y regeneración de sesión; CSRF en Blade.
2. Mostrar app/Models/Rifa.php, controladores Web y Api y vistas Blade. Explicar reserva compartida, bloqueo de archivo, validación y cálculo de total; búsqueda por cuatro campos; carga privada con validación MIME.
3. Mostrar rutas web y API y middleware auth/jwt. JWT firmado HS256 con expiración de una hora, identificador y revocación mediante caché. No depende de sesión web.
4. Probar CRUD con Postman y cierre API.
5. Ventajas: separación, validación, middleware y mantenimiento; desventajas: dependencias, aprendizaje y mayor complejidad.

## Alcance y verificación
El ZIP original contiene contradicciones entre notas y código (vitrina versus CRUD visual, reservas compartidas versus sesión). Se priorizan las notas de actualización para vitrina y reservas compartidas; se conserva CRUD en API y los JSON originales. Las reservas persisten al cerrar sesión, como indican las notas; no hay sistema de pago real. No se incluye vendor: el entorno de preparación no tiene Composer ni acceso a Packagist. Se verificó sintaxis PHP, no ejecución integral.
