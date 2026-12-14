<?php

/*=============================================
Configurar e iniciar la sesión PHP
=============================================*/

if(session_status() === PHP_SESSION_NONE){

    /*=============================================
    Activar el modo estricto de sesiones
    =============================================*/

    ini_set("session.use_strict_mode", "1");
    ini_set("session.use_only_cookies", "1");

    /*=============================================
    Detectar conexión segura HTTPS
    =============================================*/

    $secureSession = !empty($_SERVER["HTTPS"]) &&
                     $_SERVER["HTTPS"] !== "off";

    /*=============================================
    Configurar la seguridad de la cookie
    =============================================*/

    session_set_cookie_params(array(
        "lifetime" => 0,
        "path" => "/",
        "secure" => $secureSession,
        "httponly" => true,
        "samesite" => "Lax"
    ));

    /*=============================================
    Iniciar variables de sesión
    =============================================*/

    session_start();

}

/*=============================================
Comprobar si ha caducado el token del administrador
=============================================*/

function adminSessionExpired(){

    if(!isset($_SESSION["admin"])){

        return false;

    }

    $tokenExp = $_SESSION["admin"]->token_exp_admin ?? null;

    if(!is_numeric($tokenExp)){

        return true;

    }

    return time() >= (int)$tokenExp;

}

/*=============================================
Eliminar la sesión del administrador
=============================================*/

function destroyAdminSession(){

    $_SESSION = array();

    if(ini_get("session.use_cookies")){

        $params = session_get_cookie_params();

        setcookie(session_name(), "", array(
            "expires" => time() - 3600,
            "path" => $params["path"],
            "domain" => $params["domain"],
            "secure" => $params["secure"],
            "httponly" => $params["httponly"],
            "samesite" => $params["samesite"] ?? "Lax"
        ));

    }

    if(session_status() === PHP_SESSION_ACTIVE){

        session_destroy();

    }

}

/*=============================================
Validar la sesión del administrador en peticiones AJAX
=============================================*/

function validateAdminAjaxSession(){

    if(!isset($_SESSION["admin"]) || adminSessionExpired()){

        destroyAdminSession();

        http_response_code(401);

        header("Content-Type: application/json; charset=utf-8");

        echo json_encode(array(
            "status" => 401,
            "code" => "ADMIN_SESSION_EXPIRED",
            "results" => "La sesión ha finalizado"
        ));

        exit;

    }

}