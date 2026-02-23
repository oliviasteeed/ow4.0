<?php

//get descriptions from db
    function getProjectData(){
        global $db;
        $array = []; 
        $query_str = "SELECT id, title, description, link, preview_img, project_type FROM project ORDER BY id ASC";
        $result = $db->query($query_str); 

        while ($row = $result->fetch_array()) {   
            array_push($array, $row);
        };

        return $array;
    }

    ?>

