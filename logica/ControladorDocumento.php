<?php
class ControladorDocumento
{
    public static function listar(): array
    {
        return (new DAODocumento(ConexionBD::conexionBaseDatos()))->listar();
    }

    public static function listarCategorias(): array
    {
        return (new DAOCategoria(ConexionBD::conexionBaseDatos()))->listar();
    }
}
