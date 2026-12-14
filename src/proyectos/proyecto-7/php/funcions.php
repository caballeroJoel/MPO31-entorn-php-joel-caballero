<?php

    function disArray($a) {
        echo ("<pre>");
        print_r ($a);
        echo ("</pre>");
    }

    function querys($n) {
        $q = [
            "last-4" => "SELECT *, img.ruta
            FROM `Productos` p
            LEFT JOIN `ImagenesProducto` img
            ON p.IdProducto = img.IdProducto
            WHERE img.Orden = 1
            ORDER BY `FechaPublicacion` DESC
            LIMIT 4"
            ,
            
            "last-4-filtrada" => "SELECT prod.*, img.ruta
            FROM `Productos` prod
            LEFT JOIN `Categorias` cat
                ON prod.IdCategoria= cat.IdCategoria
            LEFT JOIN `ImagenesProducto` img
                ON img.IdProducto = prod.IdProducto
                WHERE prod.IdCategoria = (
                    SELECT IdCategoria
                    FROM `Categorias`
                    WHERE Nombre LIKE :idcategoria
                    AND IdTipo = (
                        SELECT IdTipo
                        FROM `TiposProducto`
                        WHERE Nombre LIKE :idtipo
                    )
                )
            AND img.Orden = 1
            ORDER BY `FechaPublicacion` DESC
            LIMIT 4"
        ];

        return $q[$n];
    }