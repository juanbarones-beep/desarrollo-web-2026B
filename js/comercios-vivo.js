document.addEventListener('DOMContentLoaded', () => {
    const campoBuscar = document.getElementById('buscarComercio');
    const cuerpoTabla = document.getElementById('cuerpoTablaComercios');
    const resumenTotal = document.getElementById('resumenTotal');
    const cajaError = document.getElementById('errorApi');
    const datalistMunicipios = document.getElementById('lista-municipios');

    let temporizador = null;

    // 1. IMPORTAR CATÁLOGO EXTERNO (datos/municipios.json)
    async function cargarMunicipios() {
        if (!datalistMunicipios) return;
        try {
            const r = await fetch('datos/municipios.json');
            if (!r.ok) throw new Error('No se encontró el catálogo de municipios.');
            const datos = await r.json();

            for (const mun of datos.municipios) {
                const opcion = document.createElement('option');
                opcion.value = mun;
                datalistMunicipios.appendChild(opcion);
            }
        } catch (err) {
            console.warn('Catálogo externo:', err.message);
        }
    }

    // 2. PINTAR FILAS DE FORMA SEGURA CON textContent (Nunca innerHTML con datos de usuario)
    function pintarComercios(lista) {
        cuerpoTabla.innerHTML = '';

        if (lista.length === 0) {
            const fila = cuerpoTabla.insertRow();
            const celda = fila.insertCell();
            celda.colSpan = 6;
            celda.textContent = 'No se encontraron comercios con ese criterio.';
            return;
        }

        for (const c of lista) {
            const fila = cuerpoTabla.insertRow();

            const agregarCelda = (texto, esEncabezado = false) => {
                const celda = esEncabezado ? document.createElement('th') : fila.insertCell();
                if (esEncabezado) {
                    celda.scope = 'row';
                    fila.appendChild(celda);
                }
                celda.textContent = texto;
                return celda;
            };

            agregarCelda(c.id, true);
            agregarCelda(c.nombre);
            agregarCelda(c.municipio);
            agregarCelda(c.sector);
            agregarCelda(c.estado);

            // Celda de acciones (Editar y Eliminar conectados a comercios.php)
            const celdaAcciones = fila.insertCell();
            const contenedor = document.createElement('div');
            contenedor.className = 'acciones-tabla';

            const enlaceEditar = document.createElement('a');
            enlaceEditar.href = `comercios.php?editar=${encodeURIComponent(c.id)}`;
            enlaceEditar.className = 'btn-accion';
            enlaceEditar.textContent = 'Editar';

            const formEliminar = document.createElement('form');
            formEliminar.action = 'comercios.php';
            formEliminar.method = 'post';
            formEliminar.className = 'form-inline';
            formEliminar.onsubmit = () => confirm('¿Seguro que deseas eliminar este comercio de la base de datos?');

            const inputAccion = document.createElement('input');
            inputAccion.type = 'hidden';
            inputAccion.name = 'accion';
            inputAccion.value = 'eliminar';

            const inputId = document.createElement('input');
            inputId.type = 'hidden';
            inputId.name = 'id';
            inputId.value = c.id;

            const btnEliminar = document.createElement('button');
            btnEliminar.type = 'submit';
            btnEliminar.className = 'btn-accion btn-eliminar';
            btnEliminar.textContent = 'Eliminar';

            formEliminar.append(inputAccion, inputId, btnEliminar);
            contenedor.append(enlaceEditar, formEliminar);
            celdaAcciones.appendChild(contenedor);
        }
    }

    // 3. CONSULTAR SERVICIO CON FETCH Y COMPROBAR respuesta.ok
    async function actualizarTabla(filtro = '') {
        try {
            cajaError.style.display = 'none';
            const url = filtro === ''
                ? 'api/comercios.php'
                : `api/comercios.php?q=${encodeURIComponent(filtro)}`;

            const respuesta = await fetch(url); // 1ª espera: cabeceras

            if (!respuesta.ok) {
                if (respuesta.status === 401) {
                    throw new Error('Sesión no iniciada (401). Inicia sesión en Acceso para consultar los datos.');
                }
                throw new Error(`Error del servidor (${respuesta.status}) al consultar api/comercios.php`);
            }

            const datos = await respuesta.json(); // 2ª espera: cuerpo JSON
            pintarComercios(datos.comercios);
            resumenTotal.textContent = `Total de comercios encontrados en MariaDB: ${datos.total}`;
        } catch (error) {
            cajaError.textContent = error.message;
            cajaError.style.display = 'block';
        }
    }

    // 4. BÚSQUEDA EN VIVO CON ANTIRREBOTE DE 300 ms
    if (campoBuscar) {
        campoBuscar.addEventListener('input', () => {
            clearTimeout(temporizador);
            temporizador = setTimeout(() => {
                actualizarTabla(campoBuscar.value.trim());
            }, 300);
        });
    }

    // Inicialización al cargar la página
    cargarMunicipios();
    actualizarTabla();
});