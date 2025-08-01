<?php


require_once '../model/connection.php';


class update_company extends conections {

    public function update(){

        if (isset($_GET['id'])) {

            
            $id = (int) $_GET['id'];


            if (isset($_POST['update'])) {

                
            function inputValidateEmail($eml)
            {
                return filter_input(INPUT_POST,"$eml",FILTER_SANITIZE_EMAIL);
            }
    
            function inputValidateString($str)
            {
                return filter_input(INPUT_POST,"$str",FILTER_SANITIZE_SPECIAL_CHARS);
            }

            
    
            id
            name
            email
            nif
            Category
            type
            number_fiscal
            create_at
            local
            county
            street

            $name =  inputValidateString('name');
            $name =  inputValidateString('name');
            $email = inputValidateEmail('email');
            $password  = inputValidateString('password');
          



            }


        }


    }


}