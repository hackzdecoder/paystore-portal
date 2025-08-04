<?php

class ActivityController extends Database {

    public function activity_lists(){

        if ($_SESSION['role'] == 0) {

            $query_activity_lists = $this->connection->prepare(
            
                "SELECT id, activity_id, user_id, role, description, created_at, updated_at FROM activity_logs ORDER BY created_at DESC"
    
            );
    
            $query_activity_lists->execute();
    
            $activity_lists = $query_activity_lists->fetchAll(PDO::FETCH_ASSOC);

            foreach ($activity_lists as $rows) {

                $query_user = $this->connection->prepare(
            
                    "SELECT name AS user_name FROM users WHERE user_id = '" . $rows['user_id'] . "'"
        
                );
        
                $query_user->execute();
        
                $user = $query_user->fetch(PDO::FETCH_ASSOC);

                ?>

                    <tr>
                        <td hidden><?php echo $rows['id'] ?></td>
                        <td><?php echo $user['user_name'] ?></td>
                        <td><?php echo $rows['description']?></td>
                        <td>
                            <strong><?php echo date('F d, Y', strtotime($rows['created_at']))?></strong><br/>
                            <small><?php echo date('h:i:s a', strtotime($rows['created_at']))?></small>
                        </td>
                    </tr>

                <?php

            }

        } else if ($_SESSION['role'] == 1) {

            $query_activity_lists = $this->connection->prepare(
            
                "SELECT id, activity_id, user_id, role, description, created_at, updated_at FROM activity_logs WHERE role = 1 ORDER BY created_at DESC"
    
            );
    
            $query_activity_lists->execute();
    
            $activity_lists = $query_activity_lists->fetchAll(PDO::FETCH_ASSOC);

            foreach ($activity_lists as $rows) {

                $query_user = $this->connection->prepare(
            
                    "SELECT name AS user_name FROM users WHERE user_id = '" . $rows['user_id'] . "'"
        
                );
        
                $query_user->execute();
        
                $user = $query_user->fetch(PDO::FETCH_ASSOC);

                ?>

                    <tr>
                        <td hidden><?php echo $rows['id'] ?></td>
                        <td><?php echo $user['user_name'] ?></td>
                        <td><?php echo $rows['description']?></td>
                        <td>
                            <strong><?php echo date('F d, Y', strtotime($rows['created_at']))?></strong><br/>
                            <small><?php echo date('h:i:s a', strtotime($rows['created_at']))?></small>
                        </td>
                    </tr>

                <?php

            }
            

        } else if ($_SESSION['role'] == 2) {

            $query_activity_lists = $this->connection->prepare(
            
                "SELECT id, activity_id, user_id, role, description, created_at, updated_at FROM activity_logs WHERE role = 2 ORDER BY created_at DESC"
    
            );
    
            $query_activity_lists->execute();
    
            $activity_lists = $query_activity_lists->fetchAll(PDO::FETCH_ASSOC);

            foreach ($activity_lists as $rows) {

                $query_user = $this->connection->prepare(
            
                    "SELECT name AS user_name FROM users WHERE user_id = '" . $rows['user_id'] . "'"
        
                );
        
                $query_user->execute();
        
                $user = $query_user->fetch(PDO::FETCH_ASSOC);

                ?>

                    <tr>
                        <td hidden><?php echo $rows['id'] ?></td>
                        <td><?php echo $user['user_name'] ?></td>
                        <td><?php echo $rows['description']?></td>
                        <td>
                            <strong><?php echo date('F d, Y', strtotime($rows['created_at']))?></strong><br/>
                            <small><?php echo date('h:i:s a', strtotime($rows['created_at']))?></small>
                        </td>
                    </tr>

                <?php
                
            }

        } else if ($_SESSION['role'] == 3) {

            $query_activity_lists = $this->connection->prepare(
            
                "SELECT id, activity_id, user_id, role, description, created_at, updated_at FROM activity_logs WHERE role = 3 ORDER BY created_at DESC"
    
            );
    
            $query_activity_lists->execute();
    
            $activity_lists = $query_activity_lists->fetchAll(PDO::FETCH_ASSOC);

            foreach ($activity_lists as $rows) {

                $query_user = $this->connection->prepare(
            
                    "SELECT name AS user_name FROM users WHERE user_id = '" . $rows['user_id'] . "'"
        
                );
        
                $query_user->execute();
        
                $user = $query_user->fetch(PDO::FETCH_ASSOC);

                ?>

                    <tr>
                        <td hidden><?php echo $rows['id'] ?></td>
                        <td><?php echo $user['user_name'] ?></td>
                        <td><?php echo $rows['description']?></td>
                        <td>
                            <strong><?php echo date('F d, Y', strtotime($rows['created_at']))?></strong><br/>
                            <small><?php echo date('h:i:s a', strtotime($rows['created_at']))?></small>
                        </td>
                    </tr>

                <?php
                
            }

        }

    }
    
}

$activity = new ActivityController();

?>