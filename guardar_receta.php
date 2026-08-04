<?php

session_start();

require_once "conexion.php";

header("Content-Type: application/json; charset=UTF-8");

//=========================================
// RESPUESTA JSON
//=========================================

function responder($success,$datos=[]){

    echo json_encode(

        array_merge(

            [

                "success"=>$success

            ],

            $datos

        ),

        JSON_UNESCAPED_UNICODE

    );

    exit;

}

//=========================================
// VALIDAR SESIÓN
//=========================================

if(!isset($_SESSION["id"])){

    responder(false,[

        "error"=>"Debes iniciar sesión."

    ]);

}

//=========================================
// DATOS
//=========================================

$usuario = $_SESSION["id"];

$titulo = trim($_POST["titulo"] ?? "");

$receta = trim($_POST["receta"] ?? "");

if($titulo==="" || $receta===""){

    responder(false,[

        "error"=>"Faltan datos."

    ]);

}

//=========================================
// EVITAR DUPLICADOS
//=========================================

$sql = "

SELECT id

FROM recetas_guardadas

WHERE usuario_id=?

AND titulo=?

LIMIT 1

";

$stmt = $conexion->prepare($sql);

$stmt->bind_param(

    "is",

    $usuario,

    $titulo

);

$stmt->execute();

$resultado = $stmt->get_result();

if($resultado->num_rows>0){

    responder(false,[

        "error"=>"Ya tienes una receta con ese título."

    ]);

}

$stmt->close();

//=========================================
// GUARDAR
//=========================================

$sql = "

INSERT INTO recetas_guardadas

(

usuario_id,

titulo,

receta

)

VALUES

(

?,

?,

?

)

";

$stmt = $conexion->prepare($sql);

$stmt->bind_param(

    "iss",

    $usuario,

    $titulo,

    $receta

);

if(!$stmt->execute()){

    error_log($stmt->error);

    responder(false,[

        "error"=>"No fue posible guardar la receta."

    ]);

}

$stmt->close();

$conexion->close();

//=========================================
// RESPUESTA
//=========================================

responder(true,[

    "mensaje"=>"Receta guardada correctamente."

]);

?>