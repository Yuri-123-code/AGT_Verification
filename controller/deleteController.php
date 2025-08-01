<?php

require_once '../model/connection.php';

class delete_company  extends conections {


    public function delete()
    {

        if (isset($_GET['delete'])) {
        
        
            $id = (int) $_GET['delete'];
            
    
            $statement = $this->getPDO()->prepare('DELETE FROM comapny WHERE `id` =  :id');
            $statement->execute(['id' => $id]);

    
        }


    }

}

?>

<script>

Window.alert('deseja mesmo deletar');
</script>
