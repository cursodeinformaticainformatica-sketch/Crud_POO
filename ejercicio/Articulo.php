<?php

require_once("conexion.php");

class articulo extends conexion{

    public function mostrar(){

        $sql = "SELECT * FROM articulo";
        return $this->conexion->query($sql);

    }

    public function mostrarUno($id){

        $sql = "SELECT * FROM articulo WHERE idproducto='$id'";
        return $this->conexion->query($sql);

    }

    public function guardar($descripcion,$fecha,$cantidad,$precio,$total){

        $sql = "INSERT INTO articulo(descripcion,fecha_adquisicion,cantidad,precio,total)
        VALUES('$descripcion','$fecha','$cantidad','$precio','$total')";

        return $this->conexion->query($sql);

    }

    public function actualizar($id,$descripcion,$fecha,$cantidad,$precio,$total){

        $sql = "UPDATE articulo SET
        descripcion='$descripcion',
        fecha_adquisicion='$fecha',
        cantidad='$cantidad',
        precio='$precio',
        total='$total'
        WHERE idproducto='$id'";

        return $this->conexion->query($sql);

    }

    public function eliminar($id){

        $sql = "DELETE FROM articulo WHERE idproducto='$id'";
        return $this->conexion->query($sql);

    }

}

?>