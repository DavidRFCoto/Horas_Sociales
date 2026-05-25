<?php
// Configuración de Supabase para el Club San Roque
$supabase_url = "https://rdxzkyoiffhsksywqthy.supabase.co"; 
$supabase_key = "sb_publishable_-mkNV9UWrkPCMkaWJMU0fg_xkcmbybi"; 

/**
 * Envía nuevos miembros a la base de datos
 */
function registrarMiembro($datos) {
    global $supabase_url, $supabase_key;
    $url = $supabase_url . "/rest/v1/miembros";
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($datos));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "apikey: " . $supabase_key,
        "Authorization: Bearer " . $supabase_key,
        "Content-Type: application/json",
        "Prefer: return=representation"
    ]);
    $respuesta = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ($httpCode >= 200 && $httpCode < 300);
}

/**
 * Trae la lista de todos los miembros para el Dashboard
 */
function obtenerMiembros() {
    global $supabase_url, $supabase_key;
    $url = $supabase_url . "/rest/v1/miembros?select=*&order=created_at.desc"; 
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "apikey: " . $supabase_key,
        "Authorization: Bearer " . $supabase_key,
        "Content-Type: application/json"
    ]);
    $respuesta = curl_exec($ch);
    curl_close($ch);
    return json_decode($respuesta, true);
}

/**
 * Elimina un miembro por su ID único
 */
function eliminarMiembro($id) {
    global $supabase_url, $supabase_key;
    $url = $supabase_url . "/rest/v1/miembros?id=eq." . $id;
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE"); 
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "apikey: " . $supabase_key,
        "Authorization: Bearer " . $supabase_key
    ]);
    $respuesta = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ($httpCode >= 200 && $httpCode < 300);
}
/**
 * Obtiene los datos de UN solo miembro por su ID para cargar el formulario de edición
 */
function obtenerMiembroPorId($id) {
    global $supabase_url, $supabase_key;
    $url = $supabase_url . "/rest/v1/miembros?id=eq." . $id . "&select=*";
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "apikey: " . $supabase_key,
        "Authorization: Bearer " . $supabase_key
    ]);
    
    $respuesta = curl_exec($ch);
    curl_close($ch);
    $data = json_decode($respuesta, true);
    return !empty($data) ? $data[0] : null;
}

/**
 * Actualiza los datos de un miembro existente en la nube
 */
function actualizarMiembro($id, $datos) {
    global $supabase_url, $supabase_key;
    $url = $supabase_url . "/rest/v1/miembros?id=eq." . $id;
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PATCH"); 
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($datos));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "apikey: " . $supabase_key,
        "Authorization: Bearer " . $supabase_key,
        "Content-Type: application/json",
        "Prefer: return=representation"
    ]);

    $respuesta = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return ($httpCode >= 200 && $httpCode < 300);
}
?>