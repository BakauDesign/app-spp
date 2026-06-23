<?php
namespace Model;

class Petugas
{
    private string $id_petugas;
    private string $username;
    private string $password;
    private string $nama_petugas;
    private string $level;

    public function getIdPetugas(): string { return $this->id_petugas; }
    public function setIdPetugas(string $id_petugas): void { $this->id_petugas = $id_petugas; }

    public function getUsername(): string { return $this->username; }
    public function setUsername(string $username): void { $this->username = $username; }

    public function getPassword(): string { return $this->password; }
    public function setPassword(string $password): void { $this->password = $password; }

    public function getNamaPetugas(): string { return $this->nama_petugas; }
    public function setNamaPetugas(string $nama_petugas): void { $this->nama_petugas = $nama_petugas; }

    public function getLevel(): string { return $this->level; }
    public function setLevel(string $level): void { $this->level = $level; }
}