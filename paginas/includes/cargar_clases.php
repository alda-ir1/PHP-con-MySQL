<?php
    spl_autoload_register("CargarClases");

    function CargarClases($class) {
        $ruta = "../modelo/";
        $extension = ".php";
        $ruta_completa = $ruta . $class . $extension;
        
        include_once($ruta_completa);
    }