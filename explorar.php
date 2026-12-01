<?php
session_start();
if (!isset($_SESSION['uid'])) {
    header('Location: login.php');
    exit;
}
$usuarioNombre = $_SESSION['nombre'] ?? '';

function e(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}

require __DIR__ . '/conexion.php';
$categorias = $mysqli->query('SELECT id, nombre FROM categorias ORDER BY nombre')
                     ->fetch_all(MYSQLI_ASSOC);
$mysqli->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgendaWeb - Explorar</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .top-nav { display: flex; align-items: center; gap: 1rem; flex-wrap: wrap; }
        .user-greeting { color: var(--text-secondary, #475569); font-size: 0.95rem; }
        .user-greeting strong { color: var(--text-primary, #0F172A); }
        .nav__link {
            color: #475569; text-decoration: none; font-weight: 500; font-size: 0.95rem;
            padding: 0.35rem 0.65rem; border-radius: 8px;
        }
        .nav__link:hover { background: #f1f5f9; color: #0F172A; }
        .nav__link.is-active { background: #CCFBF1; color: #0F766E; font-weight: 600; }
        .btn-logout {
            color: #ef4444; text-decoration: none; font-weight: 500; font-size: 0.9rem;
            padding: 0.35rem 0.75rem; border-radius: 8px; border: 1px solid #fecaca;
            background: #fff; transition: all 0.2s ease;
        }
        .btn-logout:hover { background: #fee2e2; }
        .buscador { display: flex; flex-wrap: wrap; gap: 8px; margin: 1.25rem 0 1.5rem; }
        .buscador .form-input {
            flex: 1 1 220px; width: auto; padding: 0.5rem 0.75rem;
            border: 1px solid #CBD5E1; border-radius: 8px; font-size: 0.95rem;
        }
        .buscador .form-select {
            flex: 0 1 210px; width: auto; padding: 0.5rem 0.75rem;
            border: 1px solid #CBD5E1; border-radius: 8px; font-size: 0.95rem;
        }
        .card-list {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1.5rem; margin-top: 1.5rem;
        }
        .card {
            background: #fff; border: 1px solid #E2E8F0; border-radius: 12px;
            padding: 1.5rem; box-shadow: 0 1px 3px rgba(15,23,42,0.05);
        }
        .card__badge {
            display: inline-block; background: #CCFBF1; color: #0F766E;
            font-weight: 600; font-size: 0.75rem; padding: 0.2rem 0.6rem;
            border-radius: 9999px; text-transform: uppercase; margin-bottom: 0.75rem;
        }
        .card__title { color: #0F172A; font-size: 1.15rem; margin-bottom: 0.5rem; }
        .card__meta { color: #475569; font-size: 0.875rem; margin-bottom: 0.75rem; }
        .card__text { color: #0F172A; font-size: 0.95rem; margin: 0; }
    </style>
</head>
<body>
    <div class="app-container">
        <header class="app-header" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #E2E8F0; padding-bottom: 1rem; margin-bottom: 2rem;">
            <h1>Agenda<span>Web</span></h1>
            <div class="top-nav">
                <a href="index.php" class="nav__link">Mis eventos</a>
                <a href="explorar.php" class="nav__link is-active" aria-current="page">Explorar</a>
                <span class="user-greeting">Hola, <strong><?= e($usuarioNombre) ?></strong></span>
                <a href="registrar.php" class="btn" style="background: #0F766E; color: #fff; padding: 0.5rem 1rem; border-radius: 8px; text-decoration: none; font-weight: 500;">+ Nuevo evento</a>
                <a href="logout.php" class="btn-logout">Salir</a>
            </div>
        </header>

        <main class="contenedor">
            <div class="page__header">
                <div>
                    <h2 class="page__title" style="color: #0F172A; margin-bottom: 0.25rem;">Explorar</h2>
                    <p class="page__subtitle" id="estado" role="status" style="color: #475569; font-size: 0.95rem;">Cargando eventos…</p>
                </div>
            </div>

            <form class="buscador" id="filtros" role="search">
                <input class="form-input" type="search" id="q" maxlength="60"
                       placeholder="Escribe para buscar…" aria-label="Buscar eventos">
                <select class="form-select" id="categoria" aria-label="Filtrar por categoría">
                    <option value="0">Todas las categorías</option>
                    <?php foreach ($categorias as $cat): ?>
                        <option value="<?= (int) $cat['id'] ?>"><?= e($cat['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </form>

            <section class="card-list" id="lista" aria-label="Eventos" aria-live="polite"></section>
        </main>

        <footer style="margin-top: 4rem; text-align: center; color: #475569; font-size: 0.875rem; padding: 2rem 0; border-top: 1px solid #E2E8F0;">
            <p>AgendaWeb · Rogelio Cabrera Sandoval · 2026</p>
        </footer>
    </div>

    <script src="js/explorar.js"></script>
</body>
</html>