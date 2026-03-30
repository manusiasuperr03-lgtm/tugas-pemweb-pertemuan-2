<?php
class Dosen extends SivitasAkademik {
    protected $nidn;

    public function __construct($nama, $nidn) {
        parent::__construct($nama); // ambil dari parent
        $this->nidn = $nidn;
    }

    public function getNidn() {
        return $this->nidn;
    }
}
?>