# Evidencias de pruebas – Guía 05: Autenticación y roles

**Proyecto:** ComicStore  
**Módulo:** Autenticación y control de acceso por roles  
**Resultado general:** 19 de 19 pruebas aprobadas.

## F.1. Registro de resultados de las pruebas

| Código | Prueba | Resultado | Observaciones |
|---|---|---|---|
| CP01 | Inicio de sesión como administrador | OK | Acceso correcto al sistema y visualización de las opciones correspondientes. |
| CP02 | Inicio de sesión con contraseña incorrecta | OK | Se muestra el mensaje de error y se conserva el correo ingresado. |
| CP03 | Inicio de sesión con correo inexistente | OK | El sistema rechaza el acceso y muestra el mensaje de error. |
| CP04 | Envío del formulario de inicio de sesión vacío | OK | Se muestran errores indicando que el correo y la contraseña son obligatorios. |
| CP05 | Límite de intentos fallidos de inicio de sesión | OK | Después de seis intentos fallidos se activa la limitación de solicitudes. |
| CP06 | Acceso a clientes sin iniciar sesión | OK | El sistema redirige al usuario a la página de inicio de sesión. |
| CP07 | Acceso a login con sesión iniciada | OK | El sistema redirige al usuario autenticado a la página de inicio. |
| CP08 | Acceso a clientes después de cerrar sesión | OK | El sistema solicita iniciar sesión nuevamente. |
| CP09 | Atención al cliente registra un cliente | OK | El cliente se registra correctamente y aparece la notificación de éxito. |
| CP10 | Atención al cliente intenta acceder a empleados y usuarios | OK | El sistema deniega el acceso a ambas secciones mediante error 403. |
| CP11 | Atención al cliente consulta el detalle de un cliente | OK | Se permite consultar el detalle, pero no aparece la opción para eliminar. |
| CP12 | Vendedor consulta el listado y detalle de clientes | OK | Puede consultar la información, pero no aparecen las opciones de registrar, editar o eliminar. |
| CP13 | Vendedor intenta acceder directamente al registro de clientes | OK | El sistema deniega el acceso mediante error 403. |
| CP14 | Administrador elimina un cliente sin ventas | OK | El cliente de prueba se elimina correctamente. |
| CP15 | Creación de usuario con contraseña de tres caracteres | OK | Laravel rechaza la contraseña y muestra el error de longitud mínima de ocho caracteres. |
| CP16 | Creación de usuario e inicio de sesión | OK | El usuario se crea correctamente, puede iniciar sesión y visualiza las opciones correspondientes a su rol. |
| CP17 | Edición de usuario sin modificar la contraseña | OK | Los datos se actualizan y la contraseña anterior continúa funcionando. |
| CP18 | Administrador intenta cambiar su propio rol o eliminarse | OK | Se rechaza el cambio de rol y no aparece el botón para eliminar la propia cuenta. |
| CP19 | Verificación de rutas y middleware por rol | OK | Se comprueba la aplicación de los middleware de autenticación y autorización en las rutas de clientes. |

## F.2. Resultado general

Se ejecutaron las 19 pruebas correspondientes a la autenticación y el control de acceso por roles del sistema ComicStore.

**Resumen:**

- Pruebas ejecutadas: 19.
- Pruebas aprobadas: 19.
- Pruebas fallidas: 0.
- Porcentaje de aprobación: 100 %.

**Conclusión:**

Las pruebas realizadas verificaron correctamente el inicio y cierre de sesión, las validaciones del formulario de autenticación, la limitación de intentos fallidos y el control de acceso según los roles de Administrador, Vendedor y Atención al cliente.

También se comprobó la gestión de usuarios, la validación de contraseñas, la conservación de contraseñas al editar cuentas y la protección de la cuenta del administrador.

Por lo tanto, el módulo de autenticación y control de acceso por roles de ComicStore cumple satisfactoriamente con las comprobaciones establecidas en la Guía de Laboratorio 05.