<?php
header('Content-Type: application/json');
require 'conexao.php';

$data = json_decode(file_get_contents('php://input'));
if (empty($data->token)) {
    echo json_encode(['status' => 'erro', 'message' => 'Token não informado.']);
    exit;
}

$token = $data->token;
$googleClientId = '914638142679-ta7orfvf6ja9skhni6j7h86l68u7tib1.apps.googleusercontent.com';

function verifyGoogleToken($token) {
    $url = 'https://oauth2.googleapis.com/tokeninfo?id_token=' . urlencode($token);
    if (function_exists('curl_version')) {
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_TIMEOUT, 10);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 2);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);
        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        if ($httpCode !== 200 || !$response) {
            return null;
        }
        return json_decode($response, true);
    }

    $response = @file_get_contents($url);
    if (!$response) {
        return null;
    }
    return json_decode($response, true);
}

$payload = verifyGoogleToken($token);

if (empty($payload) || ($payload['aud'] ?? '') !== $googleClientId) {
    echo json_encode(['status' => 'erro', 'message' => 'Token inválido ou não autorizado.']);
    exit;
}

$google_id = $payload['sub'] ?? '';
$nome = $payload['name'] ?? '';
$email = $payload['email'] ?? '';
$foto = $payload['picture'] ?? '';

if (empty($google_id) || empty($email)) {
    echo json_encode(['status' => 'erro', 'message' => 'Dados do usuário insuficientes.']);
    exit;
}

$sql = "SELECT id FROM usuarios WHERE google_id=? OR email=?";
$stmt = $conexao->prepare($sql);
if (!$stmt) {
    echo json_encode(['status' => 'erro', 'message' => 'Erro de consulta ao banco.']);
    exit;
}
$stmt->bind_param('ss', $google_id, $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $sql = "INSERT INTO usuarios (google_id, nome, email, foto) VALUES (?, ?, ?, ?)";
    $stmt = $conexao->prepare($sql);
    if (!$stmt) {
        echo json_encode(['status' => 'erro', 'message' => 'Erro ao preparar inserção.']);
        exit;
    }
    $stmt->bind_param('ssss', $google_id, $nome, $email, $foto);
    $stmt->execute();
}

session_start();
$_SESSION['usuario'] = $email;
$_SESSION['nome'] = $nome;
$_SESSION['foto'] = $foto;

echo json_encode(['status' => 'ok']);