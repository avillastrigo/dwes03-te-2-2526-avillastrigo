<?php


class ClaseController {
    private ClaseModel $model;
    private JsonView $view;

    public function __construct() {
        $this->model = new ClaseModel();
        $this->view = new JsonView();
    }


    public function getAll(): void {
        $data = $this->model->findAll();
        $this->view->render([
            'status' => 'success',
            'code' => 200,
            'message' => 'Lista de clases obtenida correctamente.',
            'data' => $data
        ]);
    }

    
    public function getById(string $id): void {
        $id = (int)$id;
        $clase = $this->model->find($id);

        if ($clase) {
            $this->view->render([
                'status' => 'success',
                'code' => 200,
                'message' => "Clase con ID {$id} encontrada.",
                'data' => $clase
            ]);
        } else {
            
            $this->view->render([ 
                'status' => 'error',
                'code' => 404,
                'message' => "Elemento no encontrado: Clase con ID {$id} no existe."
            ]);
        }
    }

    
    public function create(): void {
       
        $input = json_decode(file_get_contents('php://input'), true);

     
        if (!isset($input['nombre'], $input['monitor'])) {
            $this->view->render([
                'status' => 'error',
                'code' => 400,
                'message' => 'Datos incompletos. Se requiere nombre y monitor.'
            ]);
            return;
        }

        $newClase = $this->model->create($input);
        
        $this->view->render([
            'status' => 'success',
            'code' => 201, 
            'message' => 'Clase creada correctamente.',
            'data' => $newClase
        ]);
    }

    
    public function update(string $id): void {
        $id = (int)$id;
        $input = json_decode(file_get_contents('php://input'), true);

        $updatedClase = $this->model->update($id, $input);

        if ($updatedClase) {
            $this->view->render([
                'status' => 'success',
                'code' => 200,
                'message' => "Clase con ID {$id} actualizada correctamente.",
                'data' => $updatedClase
            ]);
        } else {
         
            $this->view->render([ 
                'status' => 'error',
                'code' => 404,
                'message' => "Elemento no encontrado: No se puede actualizar la Clase con ID {$id}."
            ]);
        }
    }

   
    public function delete(string $id): void {
        $id = (int)$id;
        
        if ($this->model->delete($id)) {
            $this->view->render([
                'status' => 'success',
                'code' => 200,
                'message' => "Clase con ID {$id} eliminada correctamente."
            ]);
        } else {
        
            $this->view->render([ 
                'status' => 'error',
                'code' => 404,
                'message' => "Elemento no encontrado: No se puede eliminar la Clase con ID {$id}."
            ]);
        }
    }
}