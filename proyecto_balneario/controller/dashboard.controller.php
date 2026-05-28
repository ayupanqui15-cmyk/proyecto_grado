<?php 
class DashboardController
{
    public function __construct()
    {
        // Constructor del controlador del dashboard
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
        require_once 'view/dashboard.php';
        require_once 'view/footer.php';
    }
}
?>
