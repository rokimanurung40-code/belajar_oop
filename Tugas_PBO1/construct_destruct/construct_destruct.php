<?php

class PegawaiNegeri
{
    private $namaPegawai;
    private $alamat;
    private $noTelp;
    private $NIP;

    public function _construct($nama, $alamat, $nomer, $noInduk)
    {
        $this->namaPegawai = $nama;
        $this->alamat = $alamat;
        $this->noTelp = $nomer;
        $this->NIP = $moInduk;
    }
}

$pegawai =new PegawaiNegeri('Rocky', 'Kota Bekasi', '0812999999', '01122388');