<?php

abstract class CsvModel {
    protected $filePath;
    protected $idColumn = 'id';
    public $headers = array(); 

    public function __construct($filename) {
        $this->filePath = __DIR__ . '/../Data/' . $filename . '.csv';
    }

    protected function readAll() {
        $data = array();
        if (($handle = fopen($this->filePath, 'r')) !== FALSE) {
            
            $this->headers = fgetcsv($handle, 1000, ';'); 
            
            if ($this->headers) {
                while (($row = fgetcsv($handle, 1000, ';')) !== FALSE) {
                    
                    if (count($this->headers) === count($row)) {
                        $data[] = array_combine($this->headers, $row); 
                    }
                    
                }
            }
            fclose($handle);
        }
        return $data;
    }

    protected function writeAll($data) {
        
        if (($handle = fopen($this->filePath, 'w')) !== FALSE) {
            if (!empty($data)) {
                
                fputcsv($handle, array_keys($data[0]), ';'); 
                foreach ($data as $row) {
                    fputcsv($handle, $row, ';');
                }
            }
            fclose($handle);
        }
    }
    
    protected function getNextId($data) {
        $maxId = 0;
        foreach ($data as $item) {
            $maxId = max($maxId, (int)$item[$this->idColumn]);
        }
        return $maxId + 1;
    }

    public function find($id) {
        $data = $this->readAll();
        foreach ($data as $item) {
            if ((int)$item[$this->idColumn] === $id) { 
                return $item;
            }
        }
        return null; 
    }

    public function findAll() {
        return $this->readAll();
    }
}