<?php
require_once 'model/rol.php';


class rolcontroller
{
    private $model;


    public function __construct()
    {
        $this->model = new rol();
    }
    public function Index()
    {
        require_once 'view/header.php';
        require_once 'view/dashboard.php';
        require_once 'view/footer.php';
    }
    public function IndexPage()
    {
        require_once 'view/header.php';
        require_once 'view/vrol.php'; // formulario para rol
        require_once 'view/footer.php';
    }


}