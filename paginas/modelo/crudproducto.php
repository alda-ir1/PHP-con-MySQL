<?php
    class CRUDProducto extends Conexion {
        public function ListarProducto() {
            $arr_prod = null;
            $cn = $this->Conectar();
            $sql = "call sp_listar_producto()";
            $snt = $cn->prepare($sql);
            $snt->execute();
            $arr_prod = $snt->fetchAll(PDO::FETCH_OBJ);
            $cn = null;
            return $arr_prod;
        }
    }