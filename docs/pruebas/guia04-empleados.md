# Pruebas del módulo Empleados (Guía 04)

Fecha: 13/12/2026 · Responsable: Manuel Alejandro Garcia Pinto

| Caso | Resultado | Observación |
|------|-----------|-------------|
| CP01 | OK | Se mostró el listado con 5 empleados activos y sus cantidades de ventas. |
| CP02 | OK | El filtro Inactivos mostró 1 empleado y el filtro Todos mostró 6. |
| CP03 | OK | El filtro combinado por cargo Vendedor y búsqueda de la letra "a" mostró únicamente empleados que cumplían ambos criterios. |
| CP04 | OK | El formulario vacío mostró errores en los campos obligatorios: DNI, nombres, apellidos y cargo. |
| CP05 | OK | El teléfono 812345678 fue rechazado porque debe comenzar con 9. |
| CP06 | OK | El sistema rechazó un DNI existente y mostró el mensaje de duplicado en español. |
| CP07 | OK | Se modificó el selector mediante las herramientas del navegador (F12) para enviar el cargo Gerente. Laravel rechazó el valor con el mensaje "Seleccione un cargo de la lista". |
| CP08 | OK | Se registró a Pedro Ramírez Soto con la cuenta vendedor2@comicstore.test. Apareció el aviso verde y el total de empleados activos aumentó a 6. |
| CP09 | OK | Al abrir otro formulario, la cuenta Vendedor Dos ya no apareció en el selector porque estaba vinculada a un empleado. |
| CP10 | OK | Se modificó únicamente el cargo de un empleado y los cambios se guardaron sin generar un falso error de DNI duplicado. |
| CP11 | OK | Al intentar editar un empleado utilizando el DNI de otro, Laravel rechazó el cambio por duplicidad. |
| CP12 | OK | Se desactivó a Carlos Mendoza, vinculado a vendedor@comicstore.test. El sistema mostró el aviso correspondiente y cambió su estado a Inactivo. |
| CP13 | OK | Se activó nuevamente a Carlos Mendoza y su estado cambió a Activo. |
| CP14 | OK | Se ejecutó php artisan route:list --path=empleados y se comprobó que no existe ninguna ruta DELETE. |