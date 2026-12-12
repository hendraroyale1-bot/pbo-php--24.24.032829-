<?php

abstract class BangunDatar
{
    abstract public function luas(): float;
    abstract public function keliling(): float;

    public function info(): string
    {
        $luas = round($this->luas(), 2);
        $keliling = round($this->keliling(), 2);
        return get_class($this) . " -> Luas: {$luas}, Keliling: {$keliling}";
    }
}

class Lingkaran extends BangunDatar
{
    public function __construct(private float $r) {}

    public function luas(): float
    {
        return pi() * $this->r * $this->r;
    }

    public function keliling(): float
    {
        return 2 * pi() * $this->r;
    }
}

class Persegi extends BangunDatar
{
    public function __construct(private float $sisi) {}

    public function luas(): float
    {
        return $this->sisi * $this->sisi;
    }

    public function keliling(): float
    {
        return 4 * $this->sisi;
    }
}

class PersegiPanjang extends BangunDatar
{
    public function __construct(
        private float $p,
        private float $l
    ) {}

    public function luas(): float
    {
        return $this->p * $this->l;
    }

    public function keliling(): float
    {
        return 2 * ($this->p + $this->l);
    }
}

class Segitiga extends BangunDatar
{
    public function __construct(
        private float $alas,
        private float $tinggi,
        private float $sisiA,
        private float $sisiB,
        private float $sisiC
    ) {}

    public function luas(): float
    {
        return 0.5 * $this->alas * $this->tinggi;
    }

    public function keliling(): float
    {
        return $this->sisiA + $this->sisiB + $this->sisiC;
    }
}
