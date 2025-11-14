# Sistema de consulta de estudiantes (GRID)

Una aplicación web desarrollada con PHP y HTML para consultar y filtrar información de estudiantes con capacidades avanzadas de búsqueda y ordenamiento.

## Características principales

### Sistema de lectura avanzada
- **Visualización completa**: Consulta y visualización de todos los registros de estudiantes en una tabla organizada
- **Interfaz intuitiva**: Diseño HTML limpio y responsive para fácil navegación y consulta de datos

### Sistema de filtros avanzados
- **Filtros por campo**: Capacidad de filtrar estudiantes por cualquier campo de la tabla (nombre, apellido, altura, carrera, etc.)
- **Tipos de filtros múltiples**:
  - **Filtros exactos**: Búsqueda de valores específicos (ej: estudiantes que miden exactamente 1.72)
  - **Filtros por rango menor**: Valores menores a un criterio (ej: estudiantes con altura menor de 1.80)
  - **Filtros por rango mayor**: Valores mayores a un criterio (ej: estudiantes con altura mayor de 1.60)
  - **Filtros por texto**: Búsqueda parcial en campos de texto (nombre, apellido, email)

### Sistema de Ordenamiento
- **Ordenamiento bidireccional**: Capacidad de ordenar cualquier campo en orden ascendente (A-Z, 0-9) o descendente (Z-A, 9-0)
- **Ordenamiento múltiple**: Posibilidad de combinar criterios de ordenamiento
- **Interfaz visual**: Indicadores claros del campo y dirección de ordenamiento actual

## Tecnologías Utilizadas

- **Backend**: PHP con consultas preparadas para seguridad óptima
- **Frontend**: HTML5 y CSS3 para una interfaz de usuario responsive
- **Base de Datos**: MySQL con estructura optimizada para consultas
- **Conexión Segura**: PDO (PHP Data Objects) para prevención de inyecciones SQL

## Requisitos del Sistema

- Servidor web local (localhost) compatible con PHP
- PHP 7.4 o superior
- MySQL 5.7 o superior
- Navegador web moderno con JavaScript habilitado

## Configuración inicial de la base de datos

**IMPORTANTE**: Para el correcto funcionamiento del sistema:

1. **Base de datos principal**: Debes tener instalada e importada la base de datos que viene incluida en la carpeta del proyecto (`educar.sql`)

2. **Ejecución**: Después de ejecutar en Xampp tanto apache como MySQL, dirigirse al navegador de su preferencia y digitar "localhost/GRID estudiantes - AFMV" y presionar Enter

2. **Solución de problemas**: En caso de encontrar algún error durante la ejecución o configuración inicial, ejecuta en tu gestor de base de datos MySQL el archivo `primera_instancia.sql` que solucionará problemas comunes de inicialización y configuración

## Solución de problemas comunes

Si experimentas dificultades técnicas:

1. **Verificación de base de datos**: Confirma que la base de datos `educar` esté creada e importada correctamente
2. **Script de respaldo**: Ejecuta `primera_instancia.sql` dentro de la base de datos `educar` para resolver problemas de inicialización y configuraciones faltantes
3. **Logs del sistema**: Revisa los logs de PHP y MySQL para identificar errores específicos
4. **Extensiones PHP**: Verifica que las extensiones de PDO MySQL estén habilitadas en tu configuración de PHP
5. **Permisos**: Asegúrate de que el servidor web tenga los permisos necesarios para acceder a los archivos del proyecto
6. **Usuarios**: Recuerda que el usuario principal para usar la aplicacion es "basico" y su contraseña es "prueba"