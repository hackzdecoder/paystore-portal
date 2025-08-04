<?php

class HomeRedirect {

    public function home_redirect(){

        $link = 1;

        switch ($link) {

            case 1:
                
                $link = "https://paystorecenter.com/paystore-admin";

                break;

            case 2:
                
                $link = "https://paystorecenter.com/paystore-admin-staging";

                break;

            case 3:
                
                $link = "../paystore-admin-staging";

                break;
            
            default:

                return false;
                    
                break;

        }

        echo $link;

    }

}

$redirect = new HomeRedirect();

?>