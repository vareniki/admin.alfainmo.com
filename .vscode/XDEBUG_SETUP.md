# Configuración de XDebug en VS Code

## Archivos creados

Se han generado dos archivos en la carpeta `.vscode/`:

1. **launch.json** - Configuraciones de debugging
2. **tasks.json** - Tareas auxiliares

## Configuraciones disponibles

### 1. **Listen for XDebug** ✅ Recomendado para desarrollo local
- Escucha conexiones XDebug en puerto 9003
- Solo requiere iniciar el servidor en `http://localhost:8080`
- Pausa la ejecución en breakpoints

**Uso:**
1. Asegúrate de que XDebug está configurado en tu `php.ini`:
   ```ini
   zend_extension=xdebug.so
   xdebug.mode = debug
   xdebug.start_with_request = yes
   xdebug.client_port = 9003
   ```
2. Inicia el servidor PHP (si no está corriendo):
   ```bash
   php -S localhost:8080
   ```
3. En VS Code, presiona **F5** o ve a Debug > Start Debugging
4. Selecciona **"Listen for XDebug"**
5. Navega a `http://localhost:8080/admin.alfainmo.com` en tu navegador
6. Los breakpoints se activarán automáticamente

### 2. **Launch Browser with XDebug**
- Abre directamente el navegador Chrome con la URL configurada
- Requiere tener Chrome instalado
- Útil para debugging de JavaScript junto con PHP

### 3. **XDebug + Browser** (Compound Configuration)
- Ejecuta tanto el listener XDebug como abre el navegador
- Abre automáticamente `http://localhost:8080/admin.alfainmo.com`
- La más conveniente para flujo de trabajo completo

## Requisitos previos

### 1. Instalar la extensión de PHP Debug (vscode-php-debug)
```bash
code --install-extension felixbecker.php-debug
```

### 2. Configurar XDebug en tu servidor PHP

Para **Homebrew (macOS)**:
```bash
# Instalar PHP con XDebug
brew install php@7.4
# XDebug debería estar incluido
```

Para **Linux (Ubuntu/Debian)**:
```bash
sudo apt-get install php-xdebug
```

Verificar versión de XDebug:
```bash
php -m | grep xdebug
```

### 3. Confirmar configuración de XDebug

Ejecuta esto y busca las líneas de XDebug:
```bash
php -i | grep xdebug
```

Debe mostrar:
- `xdebug.mode => debug`
- `xdebug.client_port => 9003`
- `xdebug.start_with_request => yes`

## Workflow recomendado

1. **Inicia la sesión de debug en VS Code:**
   - Presiona **F5** → Selecciona "Listen for XDebug"

2. **Navega en tu aplicación:**
   - Abre `http://localhost:8080/admin.alfainmo.com` en el navegador

3. **Establece breakpoints:**
   - Haz clic a la izquierda del número de línea en VS Code
   - También puedes usar `xdebug_break();` en el código

4. **Inspecciona variables:**
   - Cuando se pause en un breakpoint, verás las variables locales, globales y vistas
   - Usa la consola de debug para evaluar expresiones

5. **Controla la ejecución:**
   - **F10** = Step Over (siguiente línea)
   - **F11** = Step Into (entrar en función)
   - **Shift+F11** = Step Out (salir de función)
   - **F5** = Continue (continuar hasta el siguiente breakpoint)

## Troubleshooting

### XDebug no se conecta
- Verifica que el puerto 9003 no esté bloqueado
- Confirma que `xdebug.client_host = localhost` en php.ini
- Prueba con `telnet localhost 9003` mientras VS Code está escuchando

### Los breakpoints no funcionan
- Asegúrate de que `xdebug.start_with_request = yes` está configurado
- Recarga la página en el navegador después de establecer breakpoints
- Verifica que el `pathMapping` sea correcto en launch.json

### El navegador no abre
- Instala la extensión de Debugger for Chrome
- Asegúrate de que Chrome está en la ruta predeterminada

## Configuración adicional

Si tu servidor está en otro host/puerto, edita el `pathMapping` en launch.json:

```json
"pathMapping": {
    "/admin.alfainmo.com": "${workspaceFolder}/",
    "/": "${workspaceFolder}/"
}
```

Y la URL en "Launch Browser":

```json
"url": "http://tu-host:tu-puerto/admin.alfainmo.com"
```
