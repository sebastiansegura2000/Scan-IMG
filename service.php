<?php

header("Content-Type: application/json");

$API_KEY = "";
$API_SECRET = "";

if ($_SERVER['REQUEST_METHOD'] == 'GET' || $_SERVER['REQUEST_METHOD'] == 'POST') {

    $accion = isset($_GET['accion']) ? $_GET['accion'] : '';

    switch ($accion) {

        case 'analizar_contenido':
            analizarContenido($API_KEY, $API_SECRET);
        break;

        case 'analizar_tags':
            analizarTags($API_KEY, $API_SECRET);
        break;

        case 'analizar_imagen_upload':
            analizarImagenUpload($API_KEY, $API_SECRET);
        break;

        case 'health':
            echo json_encode([
                "status" => "success",
                "message" => "Servicio REST activo"
            ]);
        break;

        default:
            echo json_encode([
                "status" => "error",
                "message" => "Acción no válida"
            ]);
        break;
    }

} else {
    echo json_encode([
        "status" => "error",
        "message" => "Método no permitido"
    ]);
}



function analizarContenido($API_KEY, $API_SECRET)
{

    if (!isset($_GET['image_url']) || empty($_GET['image_url'])) {
        echo json_encode([
            "status" => "error",
            "message" => "Parámetro image_url es obligatorio"
        ]);
        return;
    }

    $image_url = $_GET['image_url'];

    $url = "https://api.imagga.com/v2/categories/adult_content?image_url=" . urlencode($image_url);

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    curl_setopt($ch, CURLOPT_USERPWD, $API_KEY . ':' . $API_SECRET);

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        echo json_encode([
            "status" => "error",
            "message" => "Error en cURL: " . curl_error($ch)
        ]);
        return;
    }

    curl_close($ch);

    $data = json_decode($response, true);

    if (!isset($data['result']['categories'][0])) {
        echo json_encode([
            "status" => "error",
            "message" => "No se pudo procesar la imagen",
            "raw" => $data
        ]);
        return;
    }

    $categoria = $data['result']['categories'][0]['name']['en'];
    $confianza = $data['result']['categories'][0]['confidence'];

    $decision = "aprobado";

    if ($categoria == "explicit" && $confianza > 50) {
        $decision = "bloqueado";
    } elseif ($categoria == "suggestive" && $confianza > 50) {
        $decision = "requiere_revision";
    }

    echo json_encode([
        "status" => "success",
        "servicio" => "deteccion_contenido_adulto",
        "imagen" => $image_url,
        "resultado" => [
            "categoria" => $categoria,
            "confianza" => round($confianza, 2),
            "decision" => $decision
        ]
    ]);

}


function analizarTags($API_KEY, $API_SECRET)
{

    if (!isset($_GET['image_url']) || empty($_GET['image_url'])) {
        echo json_encode([
            "status" => "error",
            "message" => "Parámetro image_url es obligatorio"
        ]);
        return;
    }

    $image_url = $_GET['image_url'];

    $url = "https://api.imagga.com/v2/categories/adult_content?image_url=" . urlencode($image_url) . "&return_tags=true";

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERPWD, $API_KEY . ':' . $API_SECRET);

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        echo json_encode([
            "status" => "error",
            "message" => "Error en cURL: " . curl_error($ch)
        ]);
        curl_close($ch);
        return;
    }

    curl_close($ch);

    $data = json_decode($response, true);

    if (!isset($data['result']['categories'][0])) {
        echo json_encode([
            "status" => "error",
            "message" => "No se pudo procesar la imagen",
            "raw" => $data
        ]);
        return;
    }

    $categoria = $data['result']['categories'][0]['name']['en'];
    $confianza = $data['result']['categories'][0]['confidence'];

    $decision = "aprobado";

    if ($categoria == "explicit" && $confianza > 50) {
        $decision = "bloqueado";
    } elseif ($categoria == "suggestive" && $confianza > 50) {
        $decision = "requiere_revision";
    }

    $tags = [];

    if (isset($data['result']['tags'])) {
        foreach ($data['result']['tags'] as $tag) {
            $tags[] = [
                "nombre" => $tag['name']['en'],
                "confianza" => round($tag['confidence'], 2)
            ];
        }
    }

    echo json_encode([
        "status" => "success",
        "servicio" => "deteccion_contenido_adulto_tags",
        "imagen" => $image_url,
        "resultado" => [
            "categoria" => $categoria,
            "confianza" => round($confianza, 2),
            "decision" => $decision,
            "tags" => $tags
        ]
    ]);

}


function analizarImagenUpload($API_KEY, $API_SECRET)
{
    if (!isset($_FILES['imagen'])) {
        echo json_encode([
            "status" => "error",
            "message" => "Debe enviar un archivo en el campo 'imagen'"
        ]);
        return;
    }

    $imagen = $_FILES['imagen']['tmp_name'];

    $url = "https://api.imagga.com/v2/categories/adult_content";

    $ch = curl_init();

    $cfile = new CURLFile($imagen);

    $postData = [
        'image' => $cfile,
        'return_tags' => 'true'
    ];

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERPWD, $API_KEY . ':' . $API_SECRET);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        echo json_encode([
            "status" => "error",
            "message" => "Error en cURL: " . curl_error($ch)
        ]);
        curl_close($ch);
        return;
    }

    curl_close($ch);

    $data = json_decode($response, true);

    if (!isset($data['result']['categories'][0])) {
        echo json_encode([
            "status" => "error",
            "message" => "No se pudo procesar la imagen",
            "raw" => $data
        ]);
        return;
    }

    $categoria = $data['result']['categories'][0]['name']['en'];
    $confianza = $data['result']['categories'][0]['confidence'];

    $decision = "aprobado";

    if ($categoria == "explicit" && $confianza > 50) {
        $decision = "bloqueado";
    } elseif ($categoria == "suggestive" && $confianza > 50) {
        $decision = "requiere_revision";
    }

    $tags = [];

    if (isset($data['result']['tags'])) {
        foreach ($data['result']['tags'] as $tag) {
            $tags[] = [
                "nombre" => $tag['name']['en'],
                "confianza" => round($tag['confidence'], 2)
            ];
        }
    }

    echo json_encode([
        "status" => "success",
        "servicio" => "deteccion_upload_imagen",
        "resultado" => [
            "categoria" => $categoria,
            "confianza" => round($confianza, 2),
            "decision" => $decision,
            "tags" => $tags
        ]
    ]);
}



