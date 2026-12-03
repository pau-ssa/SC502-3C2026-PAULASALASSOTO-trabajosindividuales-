### Práctica programada 4 | CRUD de productos (MVC + JavaScript) ###
SC-502 Ambiente Web Cliente/Servidor · Universidad Fidélitas
Estudiante: María Paula Salas Soto
Base: Ejemplo semana 12, prototipo P03_seguridad (autenticación Bearer y roles).

CRUD de categorías del ejemplo con algunas modificaciones y productos es nuevo 
El frontend consume la API con jQuery AJAX o Fetch API sin recargar la página.

### Instrucciones Generales ###
1. Extraiga el ZIP. Copie la carpeta SC502_Backend_MVC_P4 completa en C:\xampp\htdocs.
2. En XAMPP Control Panel, inicie Apache. PHP 8.1 o superior.
3. Abra las direcciones indicadas abajo. No necesita iniciar.bat ni php -S.
4. Compruebe que config.php, app/Http.php y storage/seed.json devuelven 403 en cada prototipo. 
Si no, detenga Apache; verifique AllowOverride All en el bloque Directory de htdocs de httpd.conf y reinicie Apache. 
No exponga estas APIs en Internet.
5. Abra el index.html del ZIP de frontend local actualizado, desde cualquier carpeta del equipo.

- P4: http://localhost/SC502_Backend_MVC_P4/public/index.php

 P03 usa tokens Bearer. 
 Si Apache usa otro puerto, cambie las URL de assets/config.js en frontend.


### INSTRUCCIONES ###
#  Para el Backend
1. Copie la carpeta SC502_Backend_MVC_P4 a C:\xampp\htdocs\
2. Verifique que exista la carpeta SC502_Backend_MVC_P4\storage\ (ahí se guardan los tokens de sesión).
3. Abra el XAMPP Control Panel e inicie Apache y MySQL

#  Para la Base de datos
1. Abra phpMyAdmin: http://localhost/phpmyadmin
2. Pestaña Importar > seleccione SC502_Backend_MVC_P4/database/instalar.sql > Continuar
3. Se crea la base sc502_Practica4 con las tablas categorias y productos y sus datos de prueba.

#  Para la Configuración (config.php)
Valores por defecto (XAMPP sin cambios):
 driver:  mysql 
 dsn: mysql:host=127.0.0.1;port=3306;dbname=sc502_Practica4;charset=utf8mb4
 user: root
 password: (vacía)

- Si su MySQL tiene contraseña o usa otro puerto, ajústelo aquí.

#  Para el Frontend
1. Revise SC502_FrontEndLocal/assets/config.js:
   window.CONFIG = { api: 'http://localhost/SC502_Backend_MVC_P4/public/index.php', stage: 3 };
2. Abra SC502_FrontEndLocal/index.html con doble clic (se abre como `file:///`).
3. Elija jQuery AJAX o Fetch API

- Si Apache usa otro puerto, cambie las URL de assets/config.js en frontend.

### URLS Y PUERTOS ###
- Apache > puerto 80
- MySQL / MariaDB > puerto 3306
- phpMyAdmin > http://localhost/phpmyadmin
- URL base de la API > http://localhost/SC502_Backend_MVC_P4/public/index.php
- Frontend > SC502_FrontEndLocal/index.html abierto desde el disco file:///

### Recursos de la API ###
Todas las rutas son relativas a la URL base y requieren el encabezado `Authorization: Bearer <token>`, excepto `POST /sesion`.

| Método | Recurso | Respuesta | Rol |
|---|---|---|---|
| POST | `/sesion` | 200: token | — |
| DELETE | `/sesion` | 204 | ambos |
| GET | `/categorias` · `/categorias/{id}` | 200 | ambos |
| POST | `/categorias` | 201 | admin |
| PUT | `/categorias/{id}` | 200 | admin |
| DELETE | `/categorias/{id}` | 204 · **409** si tiene productos | admin |
| GET | `/productos` | 200: listado | ambos |
| GET | `/productos/{id}` | 200: detalle | ambos |
| POST | `/productos` | 201: producto creado | admin |
| PUT | `/productos/{id}` | 200: producto actualizado | admin |
| DELETE | `/productos/{id}` | 204: sin cuerpo | admin |

Errores: 
-401 sin token o token vencido 
-403 rol sin permiso de escritura 
-404 recurso inexistente ·
-409 conflicto de integridad o nombre duplicado 
-422 datos inválidos.
Cuerpo de error: {"error":"mensaje"}

### DATOS DE PRUEBA ###
Usuarios: Usé los mismos del ejercicio visto en clase. 
-User: admin Contraseña: AdminClase2026! Rol: admin Permisos: Lectura y escritura 
-User: consulta Contraseña: ConsultaClase2026! Rol: consulta Permisos: Solo lectura

Los otros datos de prueba estan en el backend > database > instalar.sql

### PRUEBAS ###
 Prueba, Pasos y Resultado esperado 

1. Crear y consultar: 
	Iniciar sesión como `admin` y crear un producto  
	Aparece en el listado con su categoría (201) 
2. Editar: 
	Editar un producto, cambiar datos y **Guardar**  
	El listado se actualiza sin recargar (200) 
3. Eliminar:
	Eliminar un producto y confirmar 
	Desaparece del listado (204) 
4. Persistencia  
	Recargar la página (F5) e iniciar sesión 
	Los cambios permanecen en MySQL 
5. Precio negativo 
	Enviar `"precio": -1`  
	error 422 "El precio no puede ser negativo"
6. Existencias inválidas  
	Enviar existencias: 1.5 
	error 422 "Las existencias deben ser un numero entero no negativo" |
7. Categoría inexistente [Lo limite desde el form, solo muestra categorias existentes]
	Enviar categoriaId: 99 
	error 422 "La categoria no existe" 
8. Integridad 
	Eliminar la categoría Papeleria (tiene productos) 
	error 409 "No se puede eliminar: la categoria tiene productos asociados" 
9. Eliminar categoría libre  
	Eliminar Mobiliario
	codigo 204 y se elimina 
10. Seguridad (interfaz) 
	Iniciar sesión como consulta 
	Solo listados; sin formulario para agregar datos ni botones Editar/Eliminar 
11. Seguridad (API) 
	Con el token de consulta, hacer POST /productos
	error 403 "Rol sin permiso de escritura" 
12. Sin token  
	GET /productos sin Authorization  
	error 401 "sin token o token vencido"

> Si el formulario tiene validación HTML (required, min="0")[posiblemente ya lo elimine]. Para comprobar la validación del servidor (422), quité temporalmente esos atributos o use Postman.


### SEGURIDAD ###
- CORS con lista de orígenes autorizados (`config.php` > `origins`). `Origin: null` se permite solo en laboratorio local (loopback).
- Autenticación Bearer con tokens opacos de 60 minutos. En el servidor se guarda solo su hash SHA-256. El cliente mantiene el token en memoria.
- Autorización por rol en el servidor: solo `admin` puede usar POST, PUT o DELETE.
- Consultas preparadas (PDO) en todos los accesos a datos.
- Salida segura en el DOM con `textContent` (nunca `innerHTML` con datos).
- Integridad referencial con llave foránea `ON DELETE RESTRICT`, informada como 409.

> Uso exclusivo en entorno local de laboratorio. No publicar en Internet.

### POSIBLES PROBLEMAS ###
-"Revise que la API este activa..." > Apache detenido, URL o puerto incorrectos en config.js, o carpeta mal nombrada en htdocs 
-500 al iniciar sesión > Falta la carpeta storage/ o no tiene permisos de escritura 
-500 en productos > driver no es mysql, MySQL detenido, o no se importó instalar.sql 
-401 inesperado > El token venció (60 min): inicie sesión de nuevo 

