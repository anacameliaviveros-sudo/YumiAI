<?php
set_time_limit(0);
ini_set('max_execution_time', 0);

header("Content-Type: application/json");

$imagen = $_FILES["imagen"] ?? null;

if (!$imagen) {
    echo json_encode([
        "estado" => "error",
        "mensaje" => "No se recibió ninguna imagen."
    ]);
    exit;
}

$tmpPath = $imagen["tmp_name"];
$tipoArchivo = mime_content_type($tmpPath);

if (!in_array($tipoArchivo, ["image/jpeg", "image/png"])) {
    echo json_encode([
        "estado" => "error",
        "mensaje" => "El archivo debe ser una imagen JPG o PNG."
    ]);
    exit;
}

$url = "http://localhost:11434/api/generate";
$modelo = "gemma3:4b";

$consultaUsuario = trim($_POST["consulta"] ?? "");

$prompt = "
Eres un chef profesional que responde únicamente en español.

Analiza la imagen del refrigerador e identifica únicamente los ingredientes visibles.

Con esos ingredientes crea UNA sola receta.

Reglas obligatorias:

- Responde únicamente en español.
- Está prohibido responder en inglés.
- No saludes.
- No expliques lo que estás haciendo.
- No escribas frases como Okay, Aquí tienes Basado en la imagen, Here's the recipe, etc.
- No uses Markdown.
- No uses **, #, ``` ni ningún otro formato.
- No agregues comentarios al inicio ni al final.
- Si falta algún ingrediente indispensable, puedes sugerirlo indicando que es opcional.

La respuesta debe contener EXCLUSIVAMENTE este formato:

TITULO:
(nombre de la receta)

TIEMPO:
...

CALORIAS:
...

INGREDIENTES:
- ...
- ...
- ...

PREPARACION:
1. ...
2. ...
3. ...
4. ...

No escribas nada fuera de ese formato.
";

$imagenB64 = base64_encode(file_get_contents($tmpPath));

$data = [
    "model" => $modelo,
    "prompt" => $prompt,
    "images" => [$imagenB64],
    "stream" => false,
    "options" => [
    "temperature" => 0.4,
    "num_predict" => 600,
    ]
];

$ch = curl_init($url);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
curl_setopt($ch, CURLOPT_TIMEOUT, 600);

$inicio = microtime(true);
$response = curl_exec($ch);
$fin = microtime(true);
$tiempo = round($fin - $inicio, 2);

if (curl_errno($ch)) {

    echo json_encode([
        "estado" => "error",
        "mensaje" => "Error de conexión con Ollama: " . curl_error($ch)
    ]);

    curl_close($ch);
    exit;
}

curl_close($ch);

$respuesta = json_decode($response, true);

if (isset($respuesta["response"])) {

echo json_encode([
    "estado" => "ok",
    "respuesta" => $respuesta["response"],
    "tiempo" => $tiempo
]);
} else {

    echo json_encode([
        "estado" => "error",
        "mensaje" => "Ollama no devolvió una respuesta válida.",
        "detalle" => $respuesta
    ]);

}
