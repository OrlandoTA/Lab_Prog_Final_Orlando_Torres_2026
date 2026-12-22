<?php

namespace app\core\models\dto;



final class CustomerDto{
    private string $apellido, $nombre,$mail, $domicilio, $dni;
    private int  $telefono, $id;


    public function __construct(array $data = []){
        $this->setId($data['id'] ?? 0);
        $this->setDni($data['dni'] ?? '');
        $this->setApellido($data['apellido'] ?? '');
        $this->setNombre($data['nombre'] ?? '');
        $this->setMail($data['mail'] ?? '');
        $this->setDomicilio($data['docimilio'] ?? '');
        $this->setDni($data['dni'] ?? 0);
        $this->setTelefono($data['telefono'] ?? 0);
    }

    /**GETTERS */

    public function getApellido(): string {
        return $this->apellido;
    }

    public function getId(): int{
        return $this->id;
    }


    public function getNombre(): string{
        return $this->nombre;
    }

    public function getMail(): string {
        return $this->mail;
    }

    public function getDomicilio(): string {
        return $this->domicilio;
    }

    public function getDni(): int{
        return $this->dni;
    }

    public function getTelefono(): int{
        return $this->telefono;
    }

    /**SETTERS */


    public function setId(int $id): void{
        $this->id = ($id > 0) ? $id : 0;
    }

    public function setApellido(string $apellido): void{
        $apellidoTrimeado = trim($apellido);
        $this->apellido = (strlen($apellidoTrimeado) > 0 && strlen($apellidoTrimeado) <= 100) ? $apellidoTrimeado : "";
    }

    public function setNombre(string $nombre): void{
         $nombreTrimeado = trim($nombre);
        $this->nombre = (strlen($nombreTrimeado) > 0 && strlen($nombreTrimeado) <= 100) ? $nombreTrimeado : "";
    }

    public function setDni(int $dni){
        $this->dni = ($dni> 0) ? $dni : 0;
    }

    public function setTelefono(int $telefono): void{
        $this->telefono = ($telefono > 0) ? $telefono : 0;
    }

    public function setEmail(?string $email): void{
        $email = trim((string)$email);
        $this->email = ($email !== '') ? $email : null;           // opcional
    }

    public function setDomicilio(?string $domicilio): void{
        $domicilio = trim((string)$domicilio);
        $this->domicilio = ($domicilio !== '') ? $domicilio : null;   // opcional
    }


    public function toArray(){
        return[
            'id' => $this->getId(),
            'apellido' => $this->getApellido(),
            'nombre' => $this->getNombre(),
            'dni' => $this->getDni(),
            'telefono' =>$this->getTelefono(),
            'email'     => $this->getEmail(),
            'domicilio' => $this->getDomicilio(),
        ];
    }

    public function toArrayForSave(): array{
        return [
            'dni'       => $this->getDni(),
            'apellido'  => $this->getApellido(),
            'nombre'    => $this->getNombre(),
            'telefono'  => $this->getTelefono(),
            'email'     => $this->getEmail(),
            'domicilio' => $this->getDomicilio(),
        ];
    }

    public function toArrayForUpdate(): array{
        return [
            'id'        => $this->getId(),
            'dni'       => $this->getDni(),
            'apellido'  => $this->getApellido(),
            'nombre'    => $this->getNombre(),
            'telefono'  => $this->getTelefono(),
            'email'     => $this->getEmail(),
            'domicilio' => $this->getDomicilio(),
        ];
    }
}