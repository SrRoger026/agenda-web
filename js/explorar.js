// Referencias a los elementos del DOM en explorar.php
const lista    = document.getElementById('lista');
const estado   = document.getElementById('estado');
const campoQ   = document.getElementById('q');
const campoCat = document.getElementById('categoria');

// Convierte '2026-11-20' a '20/11/2026' sin desfase de zona horaria
function formatearFecha(fecha) {
    const [a, m, d] = fecha.split('-');
    return `${d}/${m}/${a}`;
}

// Construye UNA tarjeta DOM de forma segura usando textContent (anti-XSS)
function crearTarjeta(ev) {
    const tarjeta = document.createElement('article');
    tarjeta.className = 'card';

    const etiqueta = document.createElement('span');
    etiqueta.className = 'card__badge';
    etiqueta.textContent = ev.categoria;

    const titulo = document.createElement('h2');
    titulo.className = 'card__title';
    titulo.textContent = ev.titulo;

    const cuando = document.createElement('p');
    cuando.className = 'card__meta';
    cuando.textContent = formatearFecha(ev.fecha) + (ev.hora ? ' · ' + ev.hora : '');

    tarjeta.append(etiqueta, titulo, cuando);

    if (ev.descripcion) {
        const texto = document.createElement('p');
        texto.className = 'card__text';
        texto.textContent = ev.descripcion;
        tarjeta.append(texto);
    }

    return tarjeta;
}

// Renderiza la lista completa o el estado vacío correspondiente
function pintar(datos) {
    lista.replaceChildren();
    const buscando = datos.filtros.q !== '' || datos.filtros.categoria !== 0;

    if (datos.total === 0) {
        estado.textContent = buscando
            ? 'Sin resultados para tu búsqueda.'
            : 'Aún no tienes eventos registrados.';
        return;
    }

    const s = datos.total === 1 ? '' : 's';
    estado.textContent = `${datos.total} evento${s} `
                       + (buscando ? `encontrado${s}` : `registrado${s}`);

    datos.eventos.forEach(ev => lista.append(crearTarjeta(ev)));
}

// Ciclo AJAX: 1. Pedir -> 2. Revisar -> 3. Convertir -> 4. Pintar
async function cargarEventos() {
    const params = new URLSearchParams({
        q: campoQ.value.trim(),
        categoria: campoCat.value
    });
    estado.textContent = 'Cargando eventos…';

    try {
        const res = await fetch('api.php?' + params);

        if (res.status === 401) {
            estado.innerHTML = 'Tu sesión terminó. <a href="login.php">Inicia sesión</a> de nuevo.';
            lista.replaceChildren();
            return;
        }

        if (!res.ok) {
            throw new Error('La API respondió ' + res.status);
        }

        const datos = await res.json();
        pintar(datos);
    } catch (error) {
        console.error(error);
        estado.textContent = 'No se pudieron cargar los eventos. Intenta de nuevo más tarde.';
        lista.replaceChildren();
    }
}

// Búsqueda en vivo con espera (debounce) de 300 ms
let espera;
campoQ.addEventListener('input', () => {
    clearTimeout(espera);
    espera = setTimeout(cargarEventos, 300);
});

campoCat.addEventListener('change', cargarEventos);

// Evita que presionar Enter recargue la página
document.getElementById('filtros').addEventListener('submit', e => e.preventDefault());

// Carga inicial al abrir explorar.php
cargarEventos();