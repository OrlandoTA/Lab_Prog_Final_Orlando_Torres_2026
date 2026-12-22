<?php

namespace app\core\controllers;

use app\core\controllers\base\BaseController;
use app\libs\http\Request;
use app\libs\http\Response;
use app\core\services\OrderService;
use app\core\models\dto\OrderDto;

class OrdersController extends BaseController{

    public function __construct(){

    }

    public function index(Request $request, Response $response){
        array_push($this->modules, "app/js/orders/index.js");

        $this->setCurrentView($request);
        require_once (APP_FILE_TEMPLATE);
    }

    public function create(Request $request, Response $response){
        array_push($this->modules, "app/js/orders/create.js");

        $this->setCurrentView($request);
        require_once (APP_FILE_TEMPLATE);
    }
    public function edit (Request $request, Response $response){
        array_push($this->modules, "app/js/orders/edit.js");

        $this->rsetCurrentView($request);
        require_once(APP_FILE_TEMPLATE);
    }

    //Datos en JSON
    public function list(Request $request, Response $response){
        $service = new OrderService();
        $result = $service->list($request->getDataFromInput() ?? []);
        $response->setData($result);
        $response->send();
    }

    public function catalogs(Request $resquest, Response $response){
        $service = new OrderService();
        $response->setData($service->catalogs());
        $response->send();
    }

    public function load(Request $resquest, Response $response){
        $data = $request->getDataFromInput();
        $dto = new OrdenDto(['id' => $data['id']]);
        $service = new OrderService();

        $response->setData($service->load($dto));
        $response->send();
    }

    public function save(Request $request, Response $response){
        $data = $request->getDataFromInput();
        $dto = new OrderDto($data);


        $service = new OrderService();
        $service->save($dto);

        $response->setMessage('La orden de trabajo se creo correctamente.');
        $response->send();
    }

    public function update(Request $request, Response $response){
        $data = $request->getDataFromInput();
        $dto = new OrderDto($data);

        $service = new OrderService();
        $service->update($dto);

        $response->setMessage('La orden de trabajo fue actualizada correctamente.');
        $response->send();
    }


    
}