<?php
class SivitasAkademik {
    protected $nama;

    // Constructor
    public function __construct($nama) {
        $this->nama = $nama;
    }

    // Getter
    public function getNama() {
        return $this->nama;
    }
}
?>