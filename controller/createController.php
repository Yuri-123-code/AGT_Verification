<?php


require_once '../model/connection.php';

class create_company extends conections {


   public function store()
   {

        if(isset($_POST['create'])) {
           
            
            function inputValidateEmail($eml)
            {
                return filter_input(INPUT_POST,"$eml",FILTER_SANITIZE_EMAIL);
            }
    
            function inputValidateString($str)
            {
                return filter_input(INPUT_POST,"$str",FILTER_SANITIZE_SPECIAL_CHARS);
            }

            $name =  inputValidateString('name');
            $email = inputValidateEmail('email');
            $name =  inputValidateString('nif');
            $name =  inputValidateString(' Category');
            $name =  inputValidateString(' type');
            $name =  inputValidateString(' number_fiscal');
            $name =  inputValidateString(' create_at');
            $name =  inputValidateString(' local');
            $name =  inputValidateString(' county');
            $name =  inputValidateString(' street');
            $password  = inputValidateString('password');
    


         }

        }
}