<?php
declare(strict_types=1);

const RUTA_FRONT = '../frontend/';

/** Escapa un texto antes de mostrarlo en HTML (evita XSS). */
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

/** Cabecera común de todas las páginas (HTML, menú según el rol). */
function cabecera(string $titulo, ?array $usuario = null): void
{
    include __DIR__ . '/includes/cabecera.php';
}

/** Pie común de todas las páginas. */
function pie(): void
{
    include __DIR__ . '/includes/pie.php';
}