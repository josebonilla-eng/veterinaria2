<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/PacienteDAO.php';

class SubMenuItem
{
    private string $texto;
    private string $enlace;
    private string $icono;

    public function __construct(string $texto, string $enlace = "#", string $icono = "•")
    {
        $this->texto  = $texto;
        $this->enlace = $enlace;
        $this->icono  = $icono;
    }

    public function render(): string
    {
        return '
            <a href="' . htmlspecialchars($this->enlace) . '" 
               class="w3-bar-item w3-button submenu-item">
                <span class="w3-margin-right">' . $this->icono . '</span>' . htmlspecialchars($this->texto) . '
            </a>';
    }
}

class MenuPrincipal
{
    private string $titulo;
    private string $icono;
    private array $submenus = [];
    private string $idPanel;

    public function __construct(string $titulo, string $icono, string $idPanel)
    {
        $this->titulo  = $titulo;
        $this->icono   = $icono;
        $this->idPanel = $idPanel;
    }

    public function agregarSubMenu(SubMenuItem $item): void
    {
        $this->submenus[] = $item;
    }

    public function render(): string
    {
        $html = '
        <button onclick="toggleSubmenu(\'' . $this->idPanel . '\')" 
                class="w3-bar-item w3-button w3-left-align menu-principal">
            <span class="w3-margin-right">' . $this->icono . '</span>' . htmlspecialchars($this->titulo) . '
            <span class="w3-right flecha-submenu" id="flecha-' . $this->idPanel . '">▾</span>
        </button>
        <div id="' . $this->idPanel . '" class="w3-hide submenu-container">';

        foreach ($this->submenus as $sub) {
            $html .= $sub->render();
        }

        $html .= '</div>';

        return $html;
    }
}

class BarraLateral
{
    private string $nombreClinica;
    private string $nombreAdmin;
    private string $logoTexto;
    private array $menus = [];

    public function __construct(string $nombreClinica, string $nombreAdmin, string $logoTexto)
    {
        $this->nombreClinica = $nombreClinica;
        $this->nombreAdmin   = $nombreAdmin;
        $this->logoTexto     = $logoTexto;
    }

    public function agregarMenu(MenuPrincipal $menu): void
    {
        $this->menus[] = $menu;
    }

    private function renderIdentidad(): string
    {
        return '
        <div class="w3-white w3-margin-bottom identidad-panel">
            <div class="w3-center w3-padding-24">
                <div class="logo-circulo w3-center">
                    <span>' . htmlspecialchars($this->logoTexto) . '</span>
                </div>
                <h3 class="w3-margin-top w3-margin-bottom-0 nombre-clinica">' . htmlspecialchars($this->nombreClinica) . '</h3>
                <p class="w3-small subtitulo-clinica">Sistema de Gestión Veterinaria</p>
                <hr class="separador-identidad">
                <div class="w3-row perfil-admin">
                    <div class="w3-col s3">
                        <div class="avatar-admin">👤</div>
                    </div>
                    <div class="w3-col s9 w3-left-align">
                        <p class="w3-margin-bottom-0 nombre-admin">' . htmlspecialchars($this->nombreAdmin) . '</p>
                        <p class="w3-small rol-admin">Administrador</p>
                    </div>
                </div>
            </div>
        </div>';
    }

    public function render(): string
    {
        $html = '<div class="w3-sidebar w3-bar-block w3-collapse w3-top barra-lateral" 
                      style="z-index:3;width:270px;" id="mySidebar">';

        $html .= $this->renderIdentidad();

        $html .= '<div class="menus-panel">';

        foreach ($this->menus as $menu) {
            $html .= '<div class="w3-bar-block menu-bloque">' . $menu->render() . '</div>';
        }

        $html .= '</div>';
        $html .= '<div class="w3-hide-large w3-hide-medium w3-padding-16"></div>';
        $html .= '</div>';

        return $html;
    }
}

class CampoFormulario
{
    private string $etiqueta;
    private string $nombre;
    private string $tipo;
    private string $columnas;
    private string $placeholder;
    private string $valor;

    public function __construct(string $etiqueta, string $nombre, string $tipo = "text", string $columnas = "s6", string $placeholder = "", string $valor = "")
    {
        $this->etiqueta    = $etiqueta;
        $this->nombre      = $nombre;
        $this->tipo        = $tipo;
        $this->columnas    = $columnas;
        $this->placeholder = $placeholder;
        $this->valor       = $valor;
    }

    public function render(): string
    {
        return '
        <div class="w3-half w3-container w3-margin-bottom">
            <label class="etiqueta-campo"><b>' . htmlspecialchars($this->etiqueta) . '</b></label>
            <input class="w3-input campo-input" type="' . $this->tipo . '" 
                   name="' . $this->nombre . '" 
                   value="' . htmlspecialchars($this->valor) . '"
                   placeholder="' . htmlspecialchars($this->placeholder) . '">
        </div>';
    }
}

class FormularioRegistroPacientes
{
    private array $campos = [];
    private string $etiquetaObservaciones = "Alergias / Observaciones";
    private ?array $pacienteEditar;

    public function __construct(?array $pacienteEditar = null)
    {
        $this->pacienteEditar = $pacienteEditar;
    }

    public function agregarCampo(CampoFormulario $campo): void
    {
        $this->campos[] = $campo;
    }

    public function render(): string
    {
        $esEdicion  = $this->pacienteEditar !== null;
        $idPaciente = $esEdicion ? (int) $this->pacienteEditar['id'] : '';
        $observaciones = $esEdicion ? htmlspecialchars($this->pacienteEditar['observaciones'] ?? '') : '';

        $html = '
        <div class="w3-white w3-padding-24 w3-margin-bottom panel-seccion" id="registro-pacientes">
            <h2 class="titulo-seccion">
                <span class="icono-titulo">' . ($esEdicion ? '✏️' : '🐾') . '</span>' . ($esEdicion ? 'Editar Paciente' : 'Registro de Pacientes') . '
            </h2>
            <form action="procesar_paciente.php" method="post">
                <input type="hidden" name="accion" value="guardar">
                <input type="hidden" name="id" value="' . $idPaciente . '">
                <div class="w3-row-padding">';

        foreach ($this->campos as $campo) {
            $html .= $campo->render();
        }

        $html .= '
                    <div class="w3-container w3-margin-bottom">
                        <label class="etiqueta-campo"><b>' . htmlspecialchars($this->etiquetaObservaciones) . '</b></label>
                        <textarea class="w3-input campo-input campo-textarea" name="observaciones" 
                                  rows="4" placeholder="Ingrese alergias conocidas u observaciones médicas...">' . $observaciones . '</textarea>
                    </div>
                </div>

                <div class="w3-padding-16 w3-right-align">';

        if ($esEdicion) {
            $html .= '<a href="index.php" class="w3-button boton-secundario w3-margin-right">✖ Cancelar</a>';
        } else {
            $html .= '<button type="reset" class="w3-button boton-secundario w3-margin-right">✖ Limpiar</button>';
        }

        $html .= '
                    <button type="submit" class="w3-button boton-primario">
                        ' . ($esEdicion ? '💾 Actualizar Paciente' : '💾 Guardar Paciente') . '
                    </button>
                </div>
            </form>
        </div>';

        return $html;
    }
}

class TarjetaResumen
{
    public function __construct(
        private string $titulo,
        private string $valor,
        private string $icono,
        private string $color
    ) {}

    public function render(): string
    {
        return '
        <div class="w3-quarter w3-container w3-margin-bottom">
            <div class="tarjeta-resumen">
                <div class="w3-row">
                    <div class="w3-col s4">
                        <div class="icono-circulo ' . $this->color . '">' . $this->icono . '</div>
                    </div>
                    <div class="w3-col s8 w3-right-align">
                        <p class="valor-tarjeta w3-margin-bottom-0"><b>' . htmlspecialchars($this->valor) . '</b></p>
                        <p class="titulo-tarjeta w3-small">' . htmlspecialchars($this->titulo) . '</p>
                    </div>
                </div>
            </div>
        </div>';
    }
}

class TablaPacientes
{
    private array $pacientes;
    private int $paginaActual;
    private int $totalPaginas;
    private int $totalRegistros;

    public function __construct(array $pacientes, int $paginaActual, int $totalPaginas, int $totalRegistros)
    {
        $this->pacientes      = $pacientes;
        $this->paginaActual   = $paginaActual;
        $this->totalPaginas   = max($totalPaginas, 1);
        $this->totalRegistros = $totalRegistros;
    }

    private function renderFila(array $p): string
    {
        $nombreSeguro = htmlspecialchars($p['nombre_mascota'], ENT_QUOTES);

        return '
        <tr>
            <td>' . htmlspecialchars($p['nombre_mascota']) . '</td>
            <td>' . htmlspecialchars($p['especie']) . '</td>
            <td>' . htmlspecialchars($p['raza']) . '</td>
            <td>' . number_format((float) $p['peso'], 1) . ' kg</td>
            <td>' . htmlspecialchars($p['nombre_propietario']) . '</td>
            <td>' . htmlspecialchars($p['dni_propietario']) . '</td>
            <td class="w3-center acciones-tabla">
                <a href="index.php?editar=' . (int) $p['id'] . '#registro-pacientes" class="boton-icono boton-editar" title="Editar">✏️</a>
                <a href="procesar_paciente.php?accion=eliminar&amp;id=' . (int) $p['id'] . '" 
                   class="boton-icono boton-eliminar" title="Eliminar"
                   onclick="return confirm(\'¿Eliminar a ' . $nombreSeguro . '? Esta acción no se puede deshacer.\');">🗑️</a>
            </td>
        </tr>';
    }

    private function renderPaginacion(): string
    {
        if ($this->totalPaginas <= 1) {
            return '';
        }

        $anterior   = max(1, $this->paginaActual - 1);
        $siguiente  = min($this->totalPaginas, $this->paginaActual + 1);

        $html = '<div class="paginacion w3-center w3-margin-top">';

        $html .= '<a href="index.php?pagina=' . $anterior . '#lista-mascotas" 
                      class="enlace-pagina' . ($this->paginaActual <= 1 ? ' deshabilitado' : '') . '">‹ Anterior</a>';

        for ($i = 1; $i <= $this->totalPaginas; $i++) {
            $activo = $i === $this->paginaActual ? ' activo' : '';
            $html .= '<a href="index.php?pagina=' . $i . '#lista-mascotas" class="enlace-pagina' . $activo . '">' . $i . '</a>';
        }

        $html .= '<a href="index.php?pagina=' . $siguiente . '#lista-mascotas" 
                      class="enlace-pagina' . ($this->paginaActual >= $this->totalPaginas ? ' deshabilitado' : '') . '">Siguiente ›</a>';

        $html .= '</div>';

        return $html;
    }

    public function render(): string
    {
        $html = '
        <div class="w3-white w3-margin-bottom panel-seccion" id="lista-mascotas">
            <div class="w3-padding-24">
                <h2 class="titulo-seccion">
                    <span class="icono-titulo">📋</span>Listado de Pacientes
                    <span class="contador-registros">(' . $this->totalRegistros . ' en total)</span>
                </h2>
                <div class="w3-responsive">
                <table class="w3-table tabla-pacientes">
                    <thead>
                        <tr>
                            <th>Mascota</th>
                            <th>Especie</th>
                            <th>Raza</th>
                            <th>Peso</th>
                            <th>Propietario</th>
                            <th>DNI</th>
                            <th class="w3-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>';

        if (empty($this->pacientes)) {
            $html .= '<tr><td colspan="7" class="w3-center sin-registros">No hay pacientes registrados todavía.</td></tr>';
        } else {
            foreach ($this->pacientes as $p) {
                $html .= $this->renderFila($p);
            }
        }

        $html .= '
                    </tbody>
                </table>
                </div>' . $this->renderPaginacion() . '
            </div>
        </div>';

        return $html;
    }
}

class DashboardVeterinario
{
    private BarraLateral $barraLateral;
    private FormularioRegistroPacientes $formulario;
    private TablaPacientes $tabla;
    private array $tarjetas = [];
    private ?string $mensaje;
    private string $tipoMensaje;

    public function __construct(
        BarraLateral $barraLateral,
        FormularioRegistroPacientes $formulario,
        TablaPacientes $tabla,
        ?string $mensaje = null,
        string $tipoMensaje = "exito"
    ) {
        $this->barraLateral = $barraLateral;
        $this->formulario   = $formulario;
        $this->tabla        = $tabla;
        $this->mensaje      = $mensaje;
        $this->tipoMensaje  = $tipoMensaje;
    }

    public function agregarTarjeta(TarjetaResumen $tarjeta): void
    {
        $this->tarjetas[] = $tarjeta;
    }

    private function renderTarjetas(): string
    {
        $html = '<div class="w3-row-padding">';
        foreach ($this->tarjetas as $tarjeta) {
            $html .= $tarjeta->render();
        }
        $html .= '</div>';
        return $html;
    }

    private function renderMensaje(): string
    {
        if (!$this->mensaje) {
            return '';
        }

        $clase = $this->tipoMensaje === 'error' ? 'alerta-error' : 'alerta-exito';
        $icono = $this->tipoMensaje === 'error' ? '⚠️' : '✅';

        return '<div class="alerta ' . $clase . ' w3-margin-bottom">' . $icono . ' ' . htmlspecialchars($this->mensaje) . '</div>';
    }

    public function render(): string
    {
        ob_start();
        ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Administrativo Veterinario</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- W3.CSS Framework (solo utilidades de layout/grid) -->
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --azul-marino: #0f2942;
            --azul-acento: #1d5b8f;
            --azul-claro: #eaf1f7;
            --dorado: #c9a24b;
            --gris-texto: #5b6572;
            --gris-fondo: #eef1f5;
            --blanco: #ffffff;
            --borde: #e2e6ec;
            --verde: #1f8a5f;
            --naranja: #d97b1f;
            --rojo: #c0392b;
            --sombra: 0 2px 10px rgba(15, 41, 66, 0.06);
            --sombra-hover: 0 6px 18px rgba(15, 41, 66, 0.10);
        }

        * { box-sizing: border-box; }

        body {
            font-family: "Inter", "Segoe UI", Arial, sans-serif;
            background-color: var(--gris-fondo);
            color: #26313d;
            margin: 0;
        }

        h1, h2, h3, h4 {
            font-family: "Poppins", "Segoe UI", Arial, sans-serif;
        }

        /* ---------- BARRA LATERAL ---------- */
        .barra-lateral {
            background-color: var(--blanco);
            border-right: 1px solid var(--borde);
            overflow-y: auto;
            height: 100%;
        }

        .identidad-panel {
            background: linear-gradient(180deg, var(--azul-marino) 0%, #163a5c 100%);
            border-bottom: 3px solid var(--dorado);
        }

        .logo-circulo {
            width: 74px;
            height: 74px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--dorado), #e2c07a);
            color: var(--azul-marino);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 22px;
            margin: 0 auto;
            box-shadow: 0 4px 14px rgba(0,0,0,0.25);
            letter-spacing: 0.5px;
        }

        .nombre-clinica {
            color: var(--blanco);
            font-weight: 700;
            font-size: 19px;
            letter-spacing: 0.2px;
        }

        .subtitulo-clinica {
            color: #b9c9d8;
            margin-top: 2px;
        }

        .separador-identidad {
            border: none;
            border-top: 1px solid rgba(255,255,255,0.15);
            margin: 16px 0;
        }

        .perfil-admin { align-items: center; }

        .avatar-admin {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: rgba(255,255,255,0.10);
            border: 1px solid rgba(255,255,255,0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
        }

        .nombre-admin {
            color: var(--blanco);
            font-weight: 600;
            font-size: 13.5px;
            line-height: 1.3;
        }

        .rol-admin {
            color: var(--dorado);
            font-weight: 500;
            letter-spacing: 0.3px;
        }

        .menus-panel {
            padding: 8px 0 24px 0;
        }

        .menu-bloque {
            border-bottom: 1px solid var(--gris-fondo);
        }

        .menu-principal {
            font-weight: 600;
            font-size: 14.5px;
            color: var(--azul-marino);
            padding: 14px 20px !important;
            transition: background-color 0.15s ease;
        }

        .menu-principal:hover {
            background-color: var(--azul-claro) !important;
            color: var(--azul-acento) !important;
        }

        .flecha-submenu {
            transition: transform 0.2s ease;
            color: #9aa7b5;
        }

        .submenu-container {
            background-color: #fbfcfd;
        }

        .submenu-item {
            padding: 11px 20px 11px 52px !important;
            font-size: 13.5px;
            color: var(--gris-texto) !important;
            border-left: 3px solid transparent;
            transition: all 0.15s ease;
        }

        .submenu-item:hover {
            background-color: var(--azul-claro) !important;
            color: var(--azul-acento) !important;
            border-left: 3px solid var(--azul-acento);
        }

        /* ---------- CONTENIDO PRINCIPAL ---------- */
        .contenido-principal {
            margin-left: 270px;
        }

        header.w3-bar {
            margin-left: 270px;
            background-color: var(--blanco) !important;
            border-bottom: 1px solid var(--borde);
            padding: 4px 8px;
        }

        .titulo-header {
            color: var(--azul-marino);
            font-weight: 700;
            font-size: 17px;
            font-family: "Poppins", sans-serif;
        }

        .bienvenida-header {
            color: var(--gris-texto);
            font-size: 13.5px;
        }

        .encabezado-principal {
            color: var(--azul-marino);
            font-weight: 700;
            font-size: 26px;
            margin-bottom: 4px;
        }

        .descripcion-principal {
            color: var(--gris-texto);
            margin-bottom: 28px;
            font-size: 14.5px;
        }

        /* ---------- ALERTAS ---------- */
        .alerta {
            padding: 14px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
        }

        .alerta-exito {
            background-color: #e7f6ef;
            color: var(--verde);
            border: 1px solid #bfe8d4;
        }

        .alerta-error {
            background-color: #fbeceb;
            color: var(--rojo);
            border: 1px solid #f2c6c2;
        }

        /* ---------- TARJETAS RESUMEN ---------- */
        .tarjeta-resumen {
            background-color: var(--blanco);
            padding: 20px;
            border-radius: 10px;
            box-shadow: var(--sombra);
            border: 1px solid var(--borde);
            transition: box-shadow 0.2s ease, transform 0.2s ease;
        }

        .tarjeta-resumen:hover {
            box-shadow: var(--sombra-hover);
            transform: translateY(-2px);
        }

        .icono-circulo {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            color: white;
        }

        .icono-circulo.w3-blue   { background: linear-gradient(135deg, #1d5b8f, #2f79b8) !important; }
        .icono-circulo.w3-green  { background: linear-gradient(135deg, #1f8a5f, #2fae7a) !important; }
        .icono-circulo.w3-orange { background: linear-gradient(135deg, #d97b1f, #f0953a) !important; }
        .icono-circulo.w3-red    { background: linear-gradient(135deg, #c0392b, #e0574a) !important; }

        .valor-tarjeta {
            font-size: 22px;
            color: var(--azul-marino);
            font-weight: 700;
        }

        .titulo-tarjeta {
            color: var(--gris-texto);
            font-weight: 500;
        }

        /* ---------- PANEL / FORMULARIO ---------- */
        .panel-seccion {
            border-radius: 10px;
            box-shadow: var(--sombra);
            border: 1px solid var(--borde);
        }

        .titulo-seccion {
            color: var(--azul-marino);
            font-weight: 700;
            font-size: 20px;
            border-bottom: 2px solid var(--gris-fondo);
            padding-bottom: 16px;
            margin-bottom: 8px;
        }

        .icono-titulo {
            margin-right: 10px;
        }

        .contador-registros {
            color: var(--gris-texto);
            font-size: 13px;
            font-weight: 500;
        }

        .etiqueta-campo {
            color: var(--azul-marino);
            font-size: 13px;
            font-weight: 600;
            display: block;
            margin-bottom: 6px;
        }

        .campo-input {
            border: 1px solid var(--borde) !important;
            border-radius: 6px !important;
            padding: 10px 12px !important;
            font-size: 14px;
            background-color: #fbfcfd;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .campo-input:focus {
            border-color: var(--azul-acento) !important;
            box-shadow: 0 0 0 3px rgba(29, 91, 143, 0.12);
            background-color: var(--blanco);
            outline: none;
        }

        .campo-textarea {
            resize: vertical;
        }

        .boton-primario {
            background-color: var(--azul-marino) !important;
            color: var(--blanco) !important;
            border-radius: 6px !important;
            padding: 10px 22px !important;
            font-weight: 600;
            font-size: 14px;
            letter-spacing: 0.2px;
            transition: background-color 0.15s ease;
        }

        .boton-primario:hover {
            background-color: var(--azul-acento) !important;
        }

        .boton-secundario {
            background-color: var(--blanco) !important;
            color: var(--gris-texto) !important;
            border: 1px solid var(--borde) !important;
            border-radius: 6px !important;
            padding: 10px 22px !important;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
        }

        .boton-secundario:hover {
            background-color: var(--gris-fondo) !important;
        }

        /* ---------- TABLA DE PACIENTES ---------- */
        .tabla-pacientes {
            border-collapse: collapse;
            width: 100%;
        }

        .tabla-pacientes thead th {
            background-color: var(--azul-claro);
            color: var(--azul-marino);
            font-size: 12.5px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 12px 14px;
            border-bottom: 2px solid var(--borde);
            text-align: left;
        }

        .tabla-pacientes tbody td {
            padding: 12px 14px;
            font-size: 13.5px;
            border-bottom: 1px solid var(--gris-fondo);
            color: #33404d;
        }

        .tabla-pacientes tbody tr:hover {
            background-color: #f7fafc;
        }

        .sin-registros {
            color: var(--gris-texto);
            padding: 24px !important;
        }

        .acciones-tabla {
            white-space: nowrap;
        }

        .boton-icono {
            display: inline-block;
            text-decoration: none;
            font-size: 15px;
            padding: 6px 9px;
            border-radius: 6px;
            margin: 0 2px;
            transition: background-color 0.15s ease;
        }

        .boton-editar:hover {
            background-color: var(--azul-claro);
        }

        .boton-eliminar:hover {
            background-color: #fbeceb;
        }

        /* ---------- PAGINACIÓN ---------- */
        .paginacion {
            display: flex;
            justify-content: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .enlace-pagina {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 6px;
            border: 1px solid var(--borde);
            color: var(--azul-marino);
            font-size: 13.5px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .enlace-pagina:hover {
            background-color: var(--azul-claro);
            border-color: var(--azul-acento);
        }

        .enlace-pagina.activo {
            background-color: var(--azul-marino);
            border-color: var(--azul-marino);
            color: var(--blanco);
        }

        .enlace-pagina.deshabilitado {
            opacity: 0.4;
            pointer-events: none;
        }

        .panel-modulos {
            border-radius: 10px;
            box-shadow: var(--sombra);
            border: 1px solid var(--borde);
        }

        .panel-modulos h4 {
            color: var(--azul-marino);
            font-weight: 700;
            margin-bottom: 6px;
        }

        .panel-modulos p {
            color: var(--gris-texto);
        }

        .footer-panel {
            color: #9aa7b5;
            font-size: 12.5px;
            text-align: center;
            padding: 20px 0 10px 0;
        }

        .w3-margin-bottom-0 { margin-bottom: 0 !important; }

        @media (max-width: 992px) {
            .barra-lateral { display: none; }
            .contenido-principal, header.w3-bar { margin-left: 0; }
        }
    </style>
</head>
<body>

<?= $this->barraLateral->render() ?>

<header class="w3-bar w3-card">
    <span class="w3-bar-item titulo-header">🐶 Panel Administrativo</span>
    <span class="w3-bar-item w3-right bienvenida-header">Bienvenido, José Mariano Bonilla Velásquez</span>
</header>

<div class="contenido-principal w3-padding-24">

    <h1 class="encabezado-principal">Panel General</h1>
    <p class="descripcion-principal">
        Resumen general de las actividades de la clínica veterinaria.
    </p>

    <?= $this->renderMensaje() ?>

    <?= $this->renderTarjetas() ?>

    <?= $this->tabla->render() ?>

    <?= $this->formulario->render() ?>

    <div class="panel-modulos w3-padding-16 w3-margin-bottom">
        <h4>Módulos del Sistema</h4>
        <p class="w3-small">
            Utilice el menú lateral para navegar entre Mascotas, Cirugías, Vacunación, Farmacia,
            Facturación y Configuración.
        </p>
    </div>

    <p class="footer-panel">
        Clínica Veterinaria San Roque &middot; Administrado por José Mariano Bonilla Velásquez
    </p>

</div>

<script>
    function toggleSubmenu(id) {
        var panel = document.getElementById(id);
        var flecha = document.getElementById('flecha-' + id);
        if (panel.className.indexOf("w3-show") === -1) {
            panel.className = panel.className.replace("w3-hide", "w3-show");
            if (flecha) flecha.style.transform = "rotate(180deg)";
        } else {
            panel.className = panel.className.replace("w3-show", "w3-hide");
            if (flecha) flecha.style.transform = "rotate(0deg)";
        }
    }
</script>

</body>
</html>
        <?php
        return ob_get_clean();
    }
}

// =========================================================
//  LÓGICA DE DATOS
// =========================================================

$dao = new PacienteDAO($pdo);

// --- Paginación ---
$porPagina      = 5;
$paginaActual   = isset($_GET['pagina']) ? max(1, (int) $_GET['pagina']) : 1;
$totalRegistros = $dao->contarTotal();
$totalPaginas   = (int) max(1, ceil($totalRegistros / $porPagina));
$paginaActual   = min($paginaActual, $totalPaginas);

$pacientesPagina = $dao->listarPaginado($paginaActual, $porPagina);

// --- Modo edición (si viene ?editar=ID) ---
$pacienteEditar = null;
if (isset($_GET['editar'])) {
    $pacienteEditar = $dao->obtenerPorId((int) $_GET['editar']);
}

// --- Mensajes de éxito / error ---
$mensajes = [
    'creado'          => ['Paciente registrado correctamente.', 'exito'],
    'actualizado'     => ['Paciente actualizado correctamente.', 'exito'],
    'eliminado'       => ['Paciente eliminado correctamente.', 'exito'],
    'nombre_requerido'=> ['El nombre de la mascota es obligatorio.', 'error'],
    'guardar'         => ['Ocurrió un error al guardar el paciente.', 'error'],
    'eliminar'        => ['Ocurrió un error al eliminar el paciente.', 'error'],
];

$mensaje = null;
$tipoMensaje = 'exito';

if (isset($_GET['exito']) && isset($mensajes[$_GET['exito']])) {
    [$mensaje, $tipoMensaje] = $mensajes[$_GET['exito']];
} elseif (isset($_GET['error']) && isset($mensajes[$_GET['error']])) {
    [$mensaje, $tipoMensaje] = $mensajes[$_GET['error']];
}

// =========================================================
//  CONSTRUCCIÓN DE COMPONENTES
// =========================================================

// --- Barra lateral con identidad ---
$barra = new BarraLateral("Clínica Veterinaria San Roque", "José Mariano Bonilla Velásquez", "SR");

$menuMascotas = new MenuPrincipal("Mascotas", "🐾", "panelMascotas");
$menuMascotas->agregarSubMenu(new SubMenuItem("Lista de Mascotas", "#lista-mascotas"));
$menuMascotas->agregarSubMenu(new SubMenuItem("Registro de Pacientes", "#registro-pacientes"));
$menuMascotas->agregarSubMenu(new SubMenuItem("Actualizar Datos de Mascota", "#lista-mascotas"));
$barra->agregarMenu($menuMascotas);

$menuCirugias = new MenuPrincipal("Cirugías", "🩺", "panelCirugias");
$menuCirugias->agregarSubMenu(new SubMenuItem("Calendario de Cirugías", "#calendario-cirugias"));
$menuCirugias->agregarSubMenu(new SubMenuItem("Programar Cirugía", "#programar-cirugia"));
$menuCirugias->agregarSubMenu(new SubMenuItem("Seguimiento Postoperatorio", "#seguimiento-postop"));
$barra->agregarMenu($menuCirugias);

$menuVacunacion = new MenuPrincipal("Vacunación", "💉", "panelVacunacion");
$menuVacunacion->agregarSubMenu(new SubMenuItem("Historial de Vacunación", "#historial-vacunacion"));
$menuVacunacion->agregarSubMenu(new SubMenuItem("Registrar Nueva Vacuna", "#registrar-vacuna"));
$menuVacunacion->agregarSubMenu(new SubMenuItem("Próximas Vacunas", "#proximas-vacunas"));
$barra->agregarMenu($menuVacunacion);

$menuFarmacia = new MenuPrincipal("Farmacia", "💊", "panelFarmacia");
$menuFarmacia->agregarSubMenu(new SubMenuItem("Inventario de Farmacia", "#inventario-farmacia"));
$menuFarmacia->agregarSubMenu(new SubMenuItem("Entrada de Medicamentos", "#entrada-medicamentos"));
$menuFarmacia->agregarSubMenu(new SubMenuItem("Medicamentos por Vencer", "#medicamentos-vencer"));
$barra->agregarMenu($menuFarmacia);

$menuFacturacion = new MenuPrincipal("Facturación", "🧾", "panelFacturacion");
$menuFacturacion->agregarSubMenu(new SubMenuItem("Nueva Factura", "#nueva-factura"));
$menuFacturacion->agregarSubMenu(new SubMenuItem("Historial de Facturas", "#historial-facturas"));
$menuFacturacion->agregarSubMenu(new SubMenuItem("Pagos Pendientes", "#pagos-pendientes"));
$barra->agregarMenu($menuFacturacion);

$menuConfiguracion = new MenuPrincipal("Configuración", "⚙️", "panelConfiguracion");
$menuConfiguracion->agregarSubMenu(new SubMenuItem("Datos de la Clínica", "#datos-clinica"));
$menuConfiguracion->agregarSubMenu(new SubMenuItem("Usuarios del Sistema", "#usuarios-sistema"));
$menuConfiguracion->agregarSubMenu(new SubMenuItem("Cerrar Sesión", "#cerrar-sesion"));
$barra->agregarMenu($menuConfiguracion);

// --- Formulario de Registro / Edición de Pacientes ---
$formulario = new FormularioRegistroPacientes($pacienteEditar);

$v = fn($campo) => $pacienteEditar[$campo] ?? '';

$formulario->agregarCampo(new CampoFormulario("Nombre de la Mascota", "nombre_mascota", "text", "s6", "Ej. Firulais", $v('nombre_mascota')));
$formulario->agregarCampo(new CampoFormulario("Especie", "especie", "text", "s6", "Ej. Canino, Felino", $v('especie')));
$formulario->agregarCampo(new CampoFormulario("Raza", "raza", "text", "s6", "Ej. Labrador", $v('raza')));
$formulario->agregarCampo(new CampoFormulario("Peso (kg)", "peso", "number", "s6", "Ej. 12.5", $v('peso')));
$formulario->agregarCampo(new CampoFormulario("Nombre del Propietario", "nombre_propietario", "text", "s6", "Ej. María López", $v('nombre_propietario')));
$formulario->agregarCampo(new CampoFormulario("DNI del Propietario", "dni_propietario", "text", "s6", "Ej. 0801-1990-01234", $v('dni_propietario')));

// --- Tabla de pacientes (paginada) ---
$tabla = new TablaPacientes($pacientesPagina, $paginaActual, $totalPaginas, $totalRegistros);

// --- Dashboard principal ---
$dashboard = new DashboardVeterinario($barra, $formulario, $tabla, $mensaje, $tipoMensaje);
$dashboard->agregarTarjeta(new TarjetaResumen("Pacientes Registrados", (string) $totalRegistros, "🐾", "w3-blue"));
$dashboard->agregarTarjeta(new TarjetaResumen("Cirugías Programadas", "5", "🩺", "w3-green"));
$dashboard->agregarTarjeta(new TarjetaResumen("Vacunas Pendientes", "17", "💉", "w3-orange"));
$dashboard->agregarTarjeta(new TarjetaResumen("Facturas Pendientes", "9", "🧾", "w3-red"));

echo $dashboard->render();

// --- Cirugías, Vacunación, Farmacia y Facturación son módulos de ejemplo (sin datos reales todavía) ---
