<?php
require_once '../datos/models/Cls_conexion.php';
header ('Access-Control-Allow-Origin: *');
header ('Access-Control-Allow-Credentials:true');
header ('Access-Control-Allow-Methods: PUT,GET,POST,DELETE,OPTIONS');
header ('Access-Control-Allow-Headers: Origin, Content-Type, Authorization, Accept, X-Requested-With, x-xsrf-token');
header ('ContentType:application/json; charset=utf-8');
$post=json_decode( file_get_contents('php://input'), true)?:$_GET;



if($post['accion']=="loggin")
{
    $conex= new Cls_conexion();
    $conex=$conex->conectar();
    $sentencia=sprintf("SELECT cod_persona from persona
    where ci_persona='%s' and clave_persona='%s'",
    $conex->real_escape_string($post['usuario']),
            $conex->real_escape_string($post['clave']));
    $rs= mysqli_query($conex,$sentencia);
    if(mysqli_num_rows($rs)>0)
    {
        $row= mysqli_fetch_assoc($rs);
        $respuesta=json_encode(array("estado"=>true, "codigo"=>$row['cod_persona']));
    }
    else
    {
        $respuesta=json_encode(array("estado"=>false, "mensaje"=>"Usuario o clave incorrecto"));
    }
echo $respuesta;
}
if($post['accion']=="listaContactos")
{
    $conex= new Cls_conexion();
    $conex=$conex->conectar();
    $sentencia=sprintf("SELECT p.nom_persona nom_usuario, p.ape_persona ape_usuario ,c.* 
    FROM contacto as c , persona as p 
    WHERE persona_cod_persona='%s' and c.persona_cod_persona=p.cod_persona;",
    $conex->real_escape_string($post['codigo']));
    $rs= mysqli_query($conex,$sentencia);
    $i=0;
    if(mysqli_num_rows($rs)>0)
    {
        $contactos = array();
        while($row = mysqli_fetch_assoc($rs)) {
            if ($i==0){
                $usuario=array(
                    "nombres"=>$row['nom_usuario'],
                    "apellidos"=>$row['ape_usuario']

                );
                $i++;
            }
            $contactos[] = array(
                "nombres" => $row['nom_contacto'],
                "apellidos" => $row['ape_contacto'],
                "telefono" => $row['telefono_contacto'],
                "correo" => $row['email_contacto']
            );
        }
        $respuesta = json_encode(array("usuario" => $usuario, "estado" => true, "contactos" => $contactos));

    }
    else
    {
        $respuesta=json_encode(array("estado"=>false, "mensaje"=>"Usuario o clave incorrecto"));
    }
echo $respuesta;
}
?>