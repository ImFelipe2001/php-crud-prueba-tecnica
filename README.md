
## Instalación / Ejecución en XAMPP
1. Inicia Apache y MySQL desde el panel de XAMPP.
2. Copia la carpeta `prueba-tecnica-crud` a `C:\xampp\htdocs\`.
3. Importa el archivo `schema.sql` en phpMyAdmin:
   - Abre `http://localhost/phpmyadmin`
   - Ve a la pestaña **Importar**, selecciona `schema.sql` y ejecuta.
   - O ve a **SQL** y pega el contenido del `schema.sql` y ejecuta.
4. Abre en el navegador: `http://localhost/prueba-tecnica-crud/public/index.php`
5. Si tu usuario/contraseña de MySQL son distintos, edita:
   - `classes/Database.php` y actualiza `$user` y `$pass` y/o `$db`.

