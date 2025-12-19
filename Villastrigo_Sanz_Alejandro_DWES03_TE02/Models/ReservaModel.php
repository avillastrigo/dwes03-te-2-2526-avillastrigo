<?php
class ReservaModel extends CsvModel {
    public function __construct() {
        parent::__construct('Reservas'); 
    }

    public function create(array $data) {
        $all = $this->readAll();
        $newId = $this->getNextId($all);
        
        $template = array_fill_keys($this->headers, '');
        
        $newReserva = array_merge($template, $data, [$this->idColumn => (string)$newId]); 
        
        $all[] = $newReserva;
        $this->writeAll($all);
        return $newReserva;
    }

    public function update(int $id, array $data) {
        $all = $this->readAll();
        $updatedItem = null;
        $found = false;

        foreach ($all as &$item) {
            if ((int)$item[$this->idColumn] === $id) {
                $item = array_merge($item, $data); 
                $updatedItem = $item;
                $found = true;
                break;
            }
        }
        unset($item);

        if ($found) {
            $this->writeAll($all);
            return $updatedItem;
        }
        return null; 
    }

    public function delete(int $id) {
        $all = $this->readAll();
        $initialCount = count($all);
        
        $idCol = $this->idColumn;
        $newAll = array_filter($all, function($item) use ($id, $idCol) {
            return (int)$item[$idCol] !== $id;
        });

        if (count($newAll) < $initialCount) {
            $this->writeAll($newAll);
            return true; 
        }
        return false; 
    }
}