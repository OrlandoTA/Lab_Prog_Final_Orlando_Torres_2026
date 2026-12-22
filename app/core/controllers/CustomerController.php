<?php

namespace app\core\controllers;

use app\core\controllers\base\BaseController;
use app\libs\http\Request;
use app\libs\http\Response;
use app\core\models\dto\CustomerDto;
use app\core\services\CustomerService;

class CustomerController extends BaseController{

    public function __construct(){
        parent::__construct();
    }

    /**VISTAS */
    public function index(Request $request, Response $response){
        
        $this->setCurrentView($request);
        require_once (APP_FILE_TEMPLATE);
    }

    public function create(Request $request, Response $response){
        $this->setCurrentView($request);
        require_once(APP_FILE_TEMPLATE);
    }

    public function edit(Request $request, Response $response){
        $this->setCurrentView($request);
        require_once(APP_FILE_TEMPLATE);
    }


    /**FUNCIONES PARA CADA VISTA */
    public function load(Request $request, Response $response){
        $data = $request->getDataFromInput();

        $dto = new CustomerDto(['id' => $data['id']]);
        $service = new CustomerService();

        $response->setData($service->load($dto));
        $response->send();
    }



    public function update(Request $request, Response $response){
        $data = $request->getDataFromInput();
        $dto = new CustomerDto($data);
        $service = new CustomerService();
        
        $service->update($dto);
        $response->send();


    }

    public function list(Request $request, Response $response){
        $service = new CustomerService();
        $result = $service->list($request->getDataFromInput());
        $response->setData($result);
        $response->send(); 

    }

    public function save(Response $request, Response $response){
        $data  = $request->getDataFromInput();
        $dto = new CustomerDto($data);
        $service = new CustomerService();

        $service->save($dto);
        $service->send();
    }

    public function delete(Request $request, Response $response){
        $data = $resquest->getDataFromInput();

        $dto = new CustomerDto(['id' => $data['id']]);

        $service = new CustomerService();

        $service->delete($dto);
        $service->send();
    }

}