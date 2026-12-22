<?php

namespace app\core\services;

use app\core\models\dao\OrderDao;
use app\core\models\dto\OrderDto;
use app\core\services\base\BaseService;
use  app\libs\database\Connection;

final class OrderService extends BaseService{
    
    private const ENTREGADO   = 5;
    private const MAX_TEXTO   = 60;     // marca, modelo, número de serie
    private const MAX_DETALLE = 1000;   // falla y observaciones
    private const POR_PAGINA  = 10;

    function  __construct(){
        parent::__construct(new OrderDao(Connection::get()));
    }

    public function save(OrderDto $dto):void{
        //Se valida el dto
        $this->validateForSave($dto);

        $this->dao->save($dto->toArrayForSave());

    }

    public function search(String $buscar):array{
        $this->dao->search();
    }

    public function list(array $filters):array{
        $this->dao->list($filters);
    }

    public function update(OrderDto $dto):void{

        $estadoActual = $this->dao->load($dto->getId()); 

        $this->validateForUpdate($dto);
        $this->dao->update($dto->toArrayForUpdate());

        //La fecha de entrega la decide el servidor
        $dto->setFechaEntrega($dto->getEstadoId()== self::ENTREGADO ? date('Y-m-d H:i:s'):null);


    }

    public function load(OrderDto $dto):array{
        $orden = $this->dao->load($dto->getId());
        $orden = $orden[0];

        $clienteDao = new CustomerDao(Connection::get());
        $cliente = $clienteDao->load($orden['cliente_id']);

        $tipoEquipoDao = new EquipmentTypeDao(Connection::get());
        $tipoEquipo = $tipoEquipoDao->load($orden['tipo_equipo_id']);

        $estadoDao = new EstadoDao(Connection::get());
        $estado = $estadoDao->load($orden['estado_id']);

        $orden['numero'] = str_pad((string)$orden['id'], 6, '0', STR_PAD_LEFT);
        $orden['cliente'] = $cliente[0]['apellido']. ',' . $cliente[0]['nombre'];
        $orden['dni'] = $cliente[0]['dni'];
        $orden['telefono'] = $cliente[0]['telefono'];
        $orden['tipo_equipo'] = $tipoEquipo[0]['nombre'];
        $orden['estado'] = $estado[0]['nombre'];

        return $orden;
    }

    private function validateForSave(OrderDto $dto): void{
        $errores = $this->validateDatoEquipo($dto);

        if($dto->getClienteId() <= 0 || !$this->orderDao->existsCliente($dto->getClienteId())){
            $errores['cliente_id'] = 'Seleccione un cliente válido.';
        }

        if($errores){
            throw new ValidationException($errores);
        }
    }

    //Se verifican los datos antes de actualizar la orden de trabajo
    public function validateForUpdate(OrderDto $dto, int $estadoaActual){
                
        if(!$this->puedePasar($estadoActual, $dto->getEstadoId())){
            $errores['estado_id'] = 'El cambio de estado no está permitido.';
        }

        $errores = $this->validateDatoEquipo($dto);


    }

    private function puedePasar(int $desde, int $hasta):bool{
        $transiciones = [
            1 => [2,4],  //Recibido --> [En reparacion, sin reparacion]
            2 => [3, 4], //En reparacion --> [Reparado, sin reparacion]
            3 => [5], // Reparado --> [Entregado]
            4 => [5] // Sin reparacion --> [Entregado]
        ];

        return $desde === $hasta || in_array($hasta, $transiciones[$desde] ?? [], true);
    }

    //Funcion para validar los datos del equipo
    public function validateDatoEquipo(OrderDto $dto):array{
        $errores = [];

        if($dto->getTipoEquipoId() <= 0 || !$this->orderDao->existsTipoEquipo($dto->getTipoEquipoId())){
            $errores['tipo_equipo_id'] = 'Seleccione un tipo de equipo válido.';
        }

        if($dto->getModelo() === ''){
            $errores['modelo'] = 'El modelo es obligatorio.';
        } elseif(mb_strlen($dto->getModelo()) > self::MAX_TEXTO){
            $errores['modelo'] = 'El modelo no puede superar los ' . self::MAX_TEXTO . ' caracteres.';
        }

        if($dto->getMarca() == ""){
           $errores['marca'] = 'La marca es obligatoria.';
        } elseif(mb_strlen($dto->getModelo()) > self::MAX_TEXTO){
            $errores['marca'] = 'La marca no puede superar los '. self::MAX_TEXTO . ' caracteres.';
        }

        if($dto->getFalla() === ""){
            $errores['falla'] = 'La descripción de la falla es obligatoria.';
        } elseif (mb_strlen($dto->getFalla() > self::MAX_TEXTO)) {
            $errores ['falla'] = 'La descripción de la falla no puede superar los '. self::MAX_TEXTO . ' caracteres.';
        }

        if($dto->getNumeroSerie() !== null && mb_strlen($dto->getNumeroSerie()) > self::MAX_TEXTO){
            $errores['numero_serie'] = 'El número de serie no puede superar los ' . self::MAX_TEXTO . ' caracteres.';
        }

        if($dto->getObservaciones() !== null && mb_strlen($dto->getObservaciones()) > self::MAX_TEXTO){
            $errores['observaciones'] = 'Las observaciones no puede superar los ' . self::MAX_TEXTO . 'caracteres. ';
        }

        return $errores;
    }
}