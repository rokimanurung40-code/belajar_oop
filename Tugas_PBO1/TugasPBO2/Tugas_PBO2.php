<?php

class PersegiPanjang
{
    private $panjang;
    private $lebar;
    public static $luas;
    public static $keliling;

    public function __construct($panjang,$lebar)
    {
        $this->panjang =$panjang;
        $this->lebar =$lebar;
    }

    public function LuasPersegiPanjang()
    {
        self::$luas =$this->panjang * $this->lebar;
        self::$keliling = (2 * $this->panjang) + (2 * $this->lebar);

        echo 'Luas Persegi Panjang' . PersegiPanjang::$luas . 'cm </br>';
        echo 'Lebar Persegi Panjang' . PersegiPanjang::$keliling . 'cm </br>';
    }
}

$PersegiPanjang = new PersegiPanjang(12,5);
$PersegiPanjang->LuasPersegiPanjang();
?>