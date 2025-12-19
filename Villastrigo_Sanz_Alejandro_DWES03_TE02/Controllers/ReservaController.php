<?php


class ReservaController {
    private ReservaModel $model;
    private JsonView $view;

    public function __construct() {
        $this->model = new ReservaModel();
        $this->view = new JsonView();
    }


    public function getAll(): void {
        $data = $this->model->findAll();
        $this->view->render([
            'status' => 'success',
            'code' => 200,
            'message' => 'Lista de reservas obtenida correctamente.',
            'data' => $data
        ]);
    }

   
    public function getById(string $id): void {
        $id = (int)$id;
        $reserva = $this->model->find($id);

        if ($reserva) {
            $this->view->render([
                'status' => 'success',
                'code' => 200,
                'message' => "Reserva con ID {$id} encontrada.",
                'data' => $reserva
            ]);
        } else {
    
            $this->view->render([ 
                'status' => 'error',
                'code' => 404,
                'message' => "Elemento no encontrado: Reserva con ID {$id} no existe."
            ]);
        }
    }

  
    public function create(): void {

        $input = json_decode(file_get_contents('php://input'), true);


        if (!isset($input['usuario'], $input['fecha'])) {
            $this->view->render([
                'status' => 'error',
                'code' => 400,
                'message' => 'Datos incompletos. Se requiere usuario y fecha.'
            ]);
            return;
        }

        $newReserva = $this->model->create($input);
        
        $this->view->render([
            'status' => 'success',
            'code' => 201,
            'message' => 'Reserva creada correctamente.',
            'data' => $newReserva
        ]);
    }


    public function update(string $id): void {
        $id = (int)$id;
        $input = json_decode(file_get_contents('php://input'), true);

        $updatedReserva = $this->model->update($id, $input);

        if ($updatedReserva) {
            $this->view->render([
                'status' => 'success',
                'code' => 200,
                'message' => "Reserva con ID {$id} actualizada correctamente.",
                'data' => $updatedReserva
            ]);
        } else {
            
            $this->view->render([ 
                'status' => 'error',
                'code' => 404,
                'message' => "Elemento no encontrado: No se puede actualizar la Reserva con ID {$id}."
            ]);
        }
    }


    public function delete(string $id): void {
        $id = (int)$id;
        
        if ($this->model->delete($id)) {
            $this->view->render([
                'status' => 'success',
                'code' => 200,
                'message' => "Reserva con ID {$id} eliminada correctamente."
            ]);
        } else {
           
            $this->view->render([ 
                'status' => 'error',
                'code' => 404,
                'message' => "Elemento no encontrado: No se puede eliminar la Reserva con ID {$id}."
            ]);
        }
    }
}