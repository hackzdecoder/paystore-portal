<?php

require('../databases/config/db.config.php');

class ImageController extends Database {

    public function update_authorize_personnel_picture() {

        if (isset($_REQUEST['add_authorize_personnel_form'])) {

            if(!empty($_FILES)) {

                $clientID = $_REQUEST['client_id'];

                $client_ARID = $_REQUEST['client_ARID'];

                $date_time = date("Y-m-d h:i:s a");

                $uploadDir = "../public/img/authorized-personnel/";
    
                $fileName = basename($_FILES['file']['name']); 
    
                $uploadFilePath = $uploadDir . $fileName;
    
                if(move_uploaded_file($_FILES['file']['tmp_name'], $uploadFilePath)) {
                    
                    $query_upload_image = $this->connection->prepare(

                        "INSERT INTO authorized_representative_ids (client_ARID, client_id, image, created_at, updated_at) 
                        
                        VALUES (:client_ARID, :client_id, :image, :created_at, :updated_at)"
                        
                    );
                    
                    $query_upload_image->bindParam(':client_ARID', $client_ARID);
                    $query_upload_image->bindParam(':client_id', $clientID);
                    $query_upload_image->bindParam(':image', $fileName);
                    $query_upload_image->bindParam(':created_at', $date_time);
                    $query_upload_image->bindParam(':updated_at', $date_time);
                    $query_upload_image->execute();
    
                }
    
            }

        }

    }

    public function update_profile_picture() {

        if (isset($_REQUEST['profile_form'])) {

            $date_time = date("Y-m-d h:i:s a");

            if(!empty($_FILES)) {

                $uploadDir = "../public/img/avatars/";
    
                $fileName = basename($_FILES['file']['name']); 
    
                $uploadFilePath = $uploadDir . $fileName;
    
                if(move_uploaded_file($_FILES['file']['tmp_name'], $uploadFilePath)) {
                    
                    $query_upload_image = $this->connection->prepare(

                        "UPDATE users SET user_profile = :profile_picture, updated_at = :updated_at WHERE user_id = :user_id"
                        
                    );

                    $query_upload_image->bindParam(':user_id', $_REQUEST['user_id']);                    
                    $query_upload_image->bindParam(':profile_picture', $fileName);
                    $query_upload_image->bindParam(':updated_at', $date_time);
                    $query_upload_image->execute();
    
                }
    
            }

        }

    }

}

$image_upload = new ImageController();
$image_upload->update_authorize_personnel_picture();
$image_upload->update_profile_picture();

?>