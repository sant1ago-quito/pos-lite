# 📖 POS Lite - Manual de Usuario

## 🎯 Inicio Rápido

1. **Abrir el sistema:** Doble clic en `iniciar.bat`
2. **Acceder:** El navegador se abrirá automáticamente en `http://127.0.0.1:8000`
3. **¡Listo para usar!**

---

## 📊 Dashboard (Página Principal)

Al iniciar verás:
- **Ventas del día/semana/mes** - Cambia el periodo con los botones arriba
- **Ganancias totales** - Cuánto has ganado
- **Productos más vendidos** - Top 5
- **Alertas de stock bajo** - Productos que necesitas reponer

💡 **Consejo:** Revisa el Dashboard cada mañana para saber cómo va tu negocio

---

## 🏪 Punto de Venta (Vender)

### Cómo hacer una venta:

1. **Buscar producto**
   - Escribe el nombre o código en la barra de búsqueda
   - Los resultados aparecen instantáneamente

2. **Agregar al carrito**
   - Click en el producto o en "Agregar"
   - Aparecerá en el carrito del lado derecho

3. **Ajustar cantidad**
   - Usa los botones **+** y **-** para cambiar cantidad
   - O elimina con la **✕**

4. **Procesar venta**
   - Verifica el total
   - Click en **"PROCESAR VENTA"**
   - ¡Listo! El stock se actualiza automáticamente

### 🎯 Atajos y Tips:
- La búsqueda funciona con nombres parciales (ej: "coca" encuentra "Coca Cola")
- Puedes buscar por código de barras si lo tienes escaneado
- El sistema NO te dejará vender más de lo que tienes en stock

---

## 📦 Gestión de Productos

### Ver todos los productos
- Click en "📦 Productos" en el menú
- Usa la búsqueda para encontrar rápidamente
- Filtra por: Todos / Stock Bajo / Sin Stock

### Agregar nuevo producto

1. Click en **"➕ Nuevo Producto"**
2. Llena el formulario:
   - **Código:** Puede ser inventado (001, 002...) o código de barras
   - **Nombre:** Nombre del producto
   - **Precio:** Lo que le vas a cobrar al cliente
   - **Costo:** Lo que te costó a ti comprarlo
   - **Stock:** Cuántas unidades tienes
   - **Stock Mínimo:** Alerta cuando llegue a este número

3. Click en **"Guardar"**

### Editar producto
- Click en **"✏️ Editar"** en la tabla
- Modifica lo que necesites
- Click en **"Actualizar"**

### Activar/Desactivar
- Usa el switch (botón deslizable)
- Los productos desactivados NO aparecen en el punto de venta
- Útil para productos temporales o discontinuados

### Eliminar producto
- Click en **"🗑️ Eliminar"**
- ⚠️ NO se puede eliminar si tiene ventas registradas

---

## 📥 Entrada de Stock (Reabastecimiento)

### Cuándo usar esto:
- Cuando recibes mercancía nueva
- Al comprar a proveedores
- Para corregir inventario después de un conteo

### Cómo registrar entrada:

1. **Buscar el producto**
   - Escribe nombre o código
   - Click en "Seleccionar"

2. **Ingresar cantidad**
   - Escribe cuántas unidades recibiste
   - Verás una vista previa del nuevo stock

3. **Agregar nota (opcional)**
   - Ej: "Compra a proveedor Juan, factura #123"
   - Te ayuda a recordar de dónde vino

4. **Click en "✅ Registrar Entrada"**

💡 El stock se suma automáticamente al que ya tenías

---

## 🚨 Alertas de Stock Bajo

### ¿Cómo funciona?
- Cada producto tiene un "Stock Mínimo" (lo defines tú)
- Cuando el stock llega a ese número o menos, aparece una alerta
- Verás productos resaltados en amarillo o rojo

### Qué hacer:
1. Ir a **Dashboard** o **Productos**
2. Ver cuáles productos tienen stock bajo
3. Ir a **Entrada de Stock** para reabastecer

---

## 💡 Tips para Uso Diario

### Rutina recomendada:

**Al abrir el negocio:**
1. Abrir el sistema (`iniciar.bat`)
2. Revisar Dashboard para ver situación general
3. Revisar alertas de stock bajo

**Durante el día:**
- Usar principalmente el Punto de Venta
- Procesar ventas normalmente

**Al cerrar:**
- Revisar Dashboard para ver ventas del día
- Anotar productos que se están agotando

**Semanal:**
- Hacer backup de la base de datos (copiar `database/database.sqlite`)
- Revisar productos más vendidos
- Ajustar precios si es necesario

---

## 💾 Respaldos (MUY IMPORTANTE)

### Hacer backup manual:

1. Detener el sistema (Ctrl+C en la ventana)
2. Ir a la carpeta: `database/`
3. Copiar el archivo `database.sqlite`
4. Guardarlo con fecha: `backup-2026-01-14.sqlite`

💡 **Recomendación:** Hacer backup cada semana o cada día si tienes muchas ventas

### Restaurar un backup:

1. Detener el sistema
2. Reemplazar `database/database.sqlite` con tu backup
3. Iniciar el sistema de nuevo

---

## ❓ Preguntas Frecuentes

### ¿Puedo usar esto en dos computadoras?
Sí, copia toda la carpeta `pos-lite` a otra computadora e instala igual.

### ¿Necesito Internet?
Solo para instalar. Después funciona 100% offline.

### ¿Se pueden borrar las ventas?
No, las ventas son permanentes para mantener historial. 

### ¿Cómo agrego más productos?
Ve a "Productos" → "Nuevo Producto"

### ¿Puedo cambiar precios?
Sí, edita el producto en "Productos"

### El sistema no abre
- Verifica que `iniciar.bat` esté corriendo
- Revisa que no haya otra aplicación usando el puerto 8000

### ¿Cómo actualizo el stock sin vender?
Usa "Entrada de Stock" para agregar. Para reducir sin vender, edita el producto directamente.

---

## 🆘 Solución de Problemas Comunes

| Problema | Solución |
|----------|----------|
| No abre el navegador | Abre manualmente: http://127.0.0.1:8000 |
| Error de base de datos | Ejecuta `instalar.bat` de nuevo |
| Productos no aparecen en venta | Verifica que estén "Activos" en Productos |
| Stock negativo | No debería pasar, reporta el bug |
| Olvidé cuánto stock tengo | Ve a Dashboard o Productos |

---

## 📞 Soporte

**Antes de contactar soporte:**
1. ¿Ejecutaste `instalar.bat`?
2. ¿El sistema está iniciado? (ventana negra abierta)
3. ¿Qué mensaje de error aparece exactamente?

**Contacto:** [Tu información de contacto aquí]

---

## 🎓 Mejores Prácticas

1. **Backups regulares** - No lo olvides
2. **Actualiza precios** - Mantén rentabilidad
3. **Revisa stock bajo** - Evita quedarte sin productos
4. **Desactiva productos descontinuados** - En vez de eliminarlos
5. **Usa códigos consistentes** - Facilita búsqueda

---

¡Gracias por usar POS Lite! 🎉
