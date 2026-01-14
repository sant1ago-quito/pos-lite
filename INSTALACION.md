# 📦 POS Lite - Guía de Instalación

## 🎯 Para el Cliente Final

### Requisitos Mínimos
- Windows 10 o superior
- 2 GB de RAM
- 500 MB de espacio en disco
- Conexión a Internet (solo para la instalación inicial)

---

## 🚀 Instalación Automática (RECOMENDADO)

### Opción 1: Con Laragon (Más fácil)

1. **Descargar Laragon**
   - Ve a: https://laragon.org/download/
   - Descarga "Laragon Full"
   - Instala con las opciones por defecto

2. **Instalar POS Lite**
   - Copia la carpeta `pos-lite` en: `C:\laragon\www\`
   - Abre Laragon
   - Click en "Start All"
   - Abre tu navegador y ve a: `http://pos-lite.test`

✅ **¡Listo! El sistema ya está funcionando**

---

### Opción 2: Instalación Manual

#### Paso 1: Instalar PHP
1. Descargar PHP 8.1 desde: https://windows.php.net/download/
2. Extraer en `C:\php`
3. Agregar `C:\php` a las variables de entorno PATH

#### Paso 2: Configurar PHP
1. Copiar `php.ini-development` y renombrarlo a `php.ini`
2. Abrir `php.ini` y descomentar (quitar `;`):
   ```
   extension=pdo_sqlite
   extension=sqlite3
   extension=mbstring
   extension=openssl
   ```

#### Paso 3: Instalar Composer
1. Descargar desde: https://getcomposer.org/download/
2. Instalar con opciones por defecto

#### Paso 4: Instalar el Sistema
1. Abrir CMD o PowerShell
2. Navegar a la carpeta: `cd C:\pos-lite`
3. Ejecutar: `composer install --no-dev`
4. Ejecutar: `php artisan key:generate`
5. Ejecutar: `php artisan migrate`
6. Ejecutar: `php artisan db:seed --class=ProductSeeder`

#### Paso 5: Iniciar el Sistema
```bash
php artisan serve
```
Abrir navegador en: `http://127.0.0.1:8000`

---

## 🔧 Solución de Problemas

### El sistema no abre
- Verificar que Laragon esté iniciado
- Verificar que no haya otro programa usando el puerto 80

### Error "Could not find driver"
- Verificar que SQLite esté habilitado en `php.ini`
- Reiniciar Laragon después de cambios

### Base de datos vacía
- Ejecutar: `php artisan migrate:fresh --seed`

---

## 📱 Acceso al Sistema

**URL Local:** `http://pos-lite.test` (con Laragon) o `http://127.0.0.1:8000`

**Módulos disponibles:**
- 📊 Dashboard - Página de inicio
- 🏪 Vender - Punto de venta
- 📦 Productos - Gestión de inventario
- 📥 Entrada Stock - Reabastecimiento

---

## 💾 Respaldos

### Hacer backup de la base de datos
1. Copiar el archivo: `database/database.sqlite`
2. Guardar en lugar seguro con fecha (ejemplo: `backup-2026-01-14.sqlite`)

### Restaurar backup
1. Detener el sistema
2. Reemplazar `database/database.sqlite` con el backup
3. Reiniciar el sistema

---

## 📞 Soporte

Para soporte técnico, contactar a tu proveedor del sistema.
