<?php  
namespace app\core\services;

use app\core\models\dao\CustomerDao;
use app\core\models\dto\CustomerDto;
use app\core\models\dao\OrderDao;
use app\core\services\base\BaseService;
use app\libs\database\Connection;

final class CustomerService extends BaseService{
    private CustomerDao $customerDao;
    private OrderDao $orderDao;

    public function __construct(){
        $conn = Connection::get();

        $this->customerDao = new CustomerDao($conn);
        $this->orderDao    = new OrderDao($conn);

        parent::__construct($this->customerDao);
    }

    public function save(CustomerDto $dto):void{
        $this->validateForSave($dto);
        $this->dao->save($dto->toArrayForSave());
    }

    public function update(CustomerDto $dto):void{
        $this->validateForUpdate($dto);
        $this->dao->update($dto->toArrayForUpdate());
    }

    public function delete(CustomerDto $dto):void{
        $this->validateForDelete($dto);
        $this->dao->delete($dto);
    }
    public function list(array $filters):void{
        $this->dao->list($filters);
    }



    
    public function load(CustomerDto $dto):array{
        $customerId = $dto->getId();

        $customer = $this->dao->load($customerId);
    }

    /**VALIDACIONES  */
    private function validateForDelete(CustomerDto $dto):void{
        if($dto->getId() <= 0){
            throw new \Exception("El cliente no existe.");
        }

        $cantidad = $this->orderDao->countByCustomer($dto->getId());

        if($cantidad > 0){
            throw new \Exception( "No se puede eliminar el cliente porque tiene {$cantidad} orden(es) de trabajo asociada(s).");
        }
    }

    private function validateForSave(CustomerDto $dto): void{
        if($dto->getDni() == 0){
            throw new \Exception("El campo <strong>DNI</strong> es obligatorio");
        }

        if($dto->getApellido() === ''){
            throw new \Exception("El campo <strong>APELLIDO</strong> es obligatorio");
        }
        if($dto->getNombre() === ''){
            throw new \Exception("El campo <strong>NOMBRE</strong> es obligatorio");
        }
        if($dto->getTelefono() === 0){
            throw new \Exception("El campo <strong>TELEFONO</strong> es obligatorio");
        }
        
    }
    private function validateForUpdate(CustomerDto $dto): void{
        if($dto->getId() <= 0){
            throw new \Exception("El Cliente no existe.");
        }
                
    }
}