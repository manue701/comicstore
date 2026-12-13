# Pruebas del módulo Clientes (Guía 03)

Fecha: 13/12/2026 · Responsable: Manuel Alejandro Garcia Pinto

| Caso | Acción | Resultado esperado | RF / RN | Obtenido |
|------|--------|--------------------|---------|----------|
| CP01 | Abrir `/clientes` | 10 clientes por página, 40 en total y opción Siguiente | RF05 | APROBADO: se muestran 10 clientes, total de 40 y opción Siguiente. |
| CP02 | Buscar un DNI existente | Mostrar un solo cliente | RF05 | APROBADO: se muestra únicamente el cliente correspondiente al DNI buscado. |
| CP03 | Buscar parte de un apellido en minúsculas | Mostrar solo coincidencias | RF05 | APROBADO: la búsqueda encuentra las coincidencias aunque se utilicen minúsculas. |
| CP04 | Con búsqueda activa, ir a la página 2 | La URL conserva `?buscar=` | RF05 | APROBADO: el parámetro de búsqueda se conserva al cambiar de página. |
| CP05 | Guardar el formulario vacío | Mostrar errores en los campos obligatorios | RF04 | APROBADO: se muestran los mensajes de validación correspondientes. |
| CP06 | Ingresar un DNI de 7 dígitos | Mostrar mensaje indicando que debe tener 8 dígitos y conservar los datos | RN01 | APROBADO: se muestra el mensaje de validación y se conservan los datos ingresados. |
| CP07 | Ingresar el DNI de un cliente existente | Mostrar «Ya existe un cliente con este DNI» | RN01 | APROBADO: se impide el registro duplicado y aparece el mensaje correspondiente. |
| CP08 | Ingresar un correo sin formato válido | Mostrar mensaje de correo no válido | RF04 | APROBADO: se muestra el mensaje de validación del correo electrónico. |
| CP09 | Ingresar el celular `812345678` | Mostrar mensaje indicando que debe empezar con 9 | RF04 | APROBADO: se rechaza el número y se muestra el mensaje correspondiente. |
| CP10 | Registrar un cliente válido | Mostrar la ficha con aviso verde y total de 41 clientes | RF04 | APROBADO: se registra el cliente, aparece el aviso verde y el total aumenta a 41. |
| CP11 | Editar únicamente el celular | No presentar error de DNI y mostrar aviso verde | RF06 | APROBADO: se actualiza el celular sin error de DNI y aparece el aviso verde. |
| CP12 | Editar un cliente utilizando el DNI de otro cliente | Mostrar «Ya existe un cliente con este DNI» | RF06, RN01 | APROBADO: se impide guardar el DNI duplicado y aparece el mensaje correspondiente. |
| CP13 | Eliminar un cliente que tiene ventas | Mostrar aviso rojo y mantener el cliente existente | RF07 | APROBADO: se impide la eliminación y el cliente continúa registrado. |
| CP14 | Eliminar el cliente registrado en CP10 | Mostrar aviso verde y regresar al total de 40 clientes | RF07 | APROBADO: se elimina el cliente y el total vuelve a 40. |
| CP15 | Abrir `/clientes/99999` | Mostrar página 404 | RF05 | APROBADO: se muestra la página 404 para el cliente inexistente. |
