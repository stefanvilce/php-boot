<?php
namespace app\Controller;


class IndexController
{
    
    
    public function __construct()
    {
        
    }
    
    public function index(): void
    {
        $nume = "Gigi Muschi";
        
        require __DIR__ . '/../View/index.php';
    }
}