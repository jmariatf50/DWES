<?php

class persona{

// Creacion de 8 atributos especificos de un carnet de identidad
public $nombre;
public $dni;
public $apellidos;
public $fechaEmision;
public $fechaValidez;
public $sexo;
public $nacionalidad;
public $fechaNacimiento;

//Creacion del constructor de los atributos anteriores
public function persona($nombre, $dni, $apellidos, $fechaEmision, $fechaValidez, $sexo, $nacionalidad, $fechaNacimiento){
    
    $this->nombre = $nombre;
    $this->dni = $dni;
    $this->apellidos = $apellidos;
    $this->fechaEmision = $fechaEmision;
    $this->fechaValidez = $fechaValidez;
    $this->sexo = $sexo;
    $this->nacionalidad = $nacionalidad;
    $this->fechaNacimiento = $fechaNacimiento;
    
}

//Getters de los atributos
public function getNombre(){
    return $this->nombre;
}
public function getDNi(){
    return $this->dni;
}
public function getApellidos(){
    return $this->apellidos;
}
public function getFechaEmision(){
    return $this->fechaEmision;
}
public function getFechaNacimiento(){
    return $this->fechaNacimiento;
}
public function getNacionalidad(){
    return $this->nacionalidad;
}
public function getFechaValidez(){
    return $this->sexo;
}
public function getSexo(){
    return $this->sexo;
}

//Setters de los atributos
public function setNombre($nombre){
    $this->nombre = $nombre;
}
public function setDNi($dni){
    $this->dni = $dni;
}
public function setApellidos($apellidos){
    $this->apellidos = $apellidos;
}
public function setFechaEmision($fechaEmision){
    $this->fechaEmision = $fechaEmision;
}
public function setFechaValidez($fechaValidez){
    $this->fechaValidez = $fechaValidez;
}
public function setSexo($sexo){
    $this->sexo = $sexo;
}

public function setNacionalidad($nacionalidad){
    $this-> nacionalidad = $nacionalidad;
}

public function setFechaNacimiento($fechaNacimiento){
    $this-> fechaNacimiento = $fechaNacimiento;
}

public function __destruct()
{
    echo "Conexión cerrada: {$this->nombre}<br>";
    echo "Conexión cerrada: {$this->dni}<br>";
    echo "Conexión cerrada: {$this->apellidos}<br>";
    echo "Conexión cerrada: {$this->fechaEmision}<br>";
    echo "Conexión cerrada: {$this->fechaValidez}<br>";
    echo "Conexión cerrada: {$this->sexo}<br>";
    echo "Conexión cerrada: {$this->nacionalidad}<br>";
    echo "Conexión cerrada: {$this->fechaNacimiento}<br>";

}

}

$persona1 = new Persona("Carmen", "99999999R", "Española Española", "02/06/2021", "02/06/2031", "F", "ESP", "01/01/1980" );

?>