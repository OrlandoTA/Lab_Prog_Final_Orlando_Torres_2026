<?php
namespace app\core\controllers;

use app\core\controllers\base\BaseController;
use app\core\services\AuthenticationService;
use app\libs\http\Request;
use app\libs\http\Response;

class AuthenticationController extends BaseController{

    public function __construct(){

    }

    public function index(Request $request, Response $response){
        require_once(APP_FILE_LOGIN);
    }
    
    public function login(Request $request, Response $response){
        if($request->getMethod() !== 'POST'){
            throw new \Exception('Método no permitido.');
        }

        $user = (string) $request->getParameterValue('usuario', '');
        $pass = (string) $request->getParameterValue('clave', '');

        try {
            $service = new AuthenticationService();
            $service->login($user, $pass);
        } catch (\Exception $e) {
            $_SESSION['error_login'] = $e->getMessage();
            $_SESSION['usuario_login'] = $user;
            header('Location: ' . APP_URL . '?controller=authentication&action=index');
            exit;
        }

        header('Location: ' . APP_URL . '?controller=home&action=index');
        exit;
    }

    public function logout(Request $request, Response $response){
        $service = new AuthenticationService();
        $service->logout();
        require_once(APP_FILE_LOGIN);
    }
}