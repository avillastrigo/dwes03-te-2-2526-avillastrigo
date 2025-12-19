<?php


class JsonView {
    public function render(array $responseData): void {
        http_response_code($responseData['code']);
        header('Content-Type: application/json; charset=utf-8');
        
        echo json_encode($responseData, JSON_PRETTY_PRINT);
    }
}