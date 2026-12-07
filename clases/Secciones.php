<?php
class Secciones
{
    private $vinculo;
    private $texto;
    private $title;
    private $inMenu;
    private $acceso;
    private $miCuenta;

    public function getVinculo(): string
    {
        return $this->vinculo;
    }
    public function getTexto(): string
    {
        return $this->texto;
    }
    public function getTitle(): string
    {
        return $this->title;
    }
    public function getInMenu(): bool
    {
        if (!$this->inMenu) {
            return false;
        }

        $logueado = isset($_SESSION['loggedIn']);

        switch ($this->acceso) {
            case 'invitado':
                return !$logueado;
            case 'logueado':
                return $logueado;
            default:
                return true;
        }
    }
    public function getAcceso(): string
    {
        return $this->acceso;
    }
    public function getMiCuenta(): bool
    {
        return $this->miCuenta;
    }

    public static function secciones_del_sitio(): array
    {
        $secciones = [];
        $JSON = file_get_contents('data/secciones.json');
        $JSONData = json_decode($JSON);

        foreach ($JSONData as $value) {
            $p = new self();
            $p->vinculo = $value->vinculo;
            $p->texto = $value->texto;
            $p->title = $value->title;
            $p->inMenu = $value->inMenu;
            $p->acceso = $value->acceso ?? 'todos';
            $p->miCuenta = $value->miCuenta ?? false;
            $secciones[] = $p;
        }
        return $secciones;
    }
    public static function secciones_validas(): array
    {
        $secciones_validas = [];
        $JSON = file_get_contents('data/secciones.json');
        $JSONData = json_decode($JSON, true);

        foreach ($JSONData as $value) {
            $secciones_validas[] = $value["vinculo"];
        }
        return $secciones_validas;
    }

    public static function secciones_menu(): array
    {
        $secciones_validas = [];
        $JSON = file_get_contents('data/secciones.json');
        $JSONData = json_decode($JSON, true);

        foreach ($JSONData as $value) {
            if ($value["inMenu"]) {
                $secciones_validas[] = $value["vinculo"];
            }
        }
        return $secciones_validas;
    }

    public static function buscar(array $secciones, string $vinculo): ?self
    {
        foreach ($secciones as $s) {
            if ($s->getVinculo() === $vinculo) {
                return $s;
            }
        }
        return null;
    }
}
