<?php 
if (!empty($_GET['key']))
{
    $key = $_GET['key'];
}
else
{
    $key = '';
}
 
if ($key != '')
{
    include '../include/db.php';
    
    mysqli_select_db($conn,$db_name);

    $sql = "SELECT * FROM user WHERE activation_key = '$key'";
    $query = mysqli_query($conn,$sql);
    $rows = mysqli_num_rows($query);
    if ($rows == 1)
    {
        while($data = mysqli_fetch_array($query))
        {
            $is_active = $data['is_active'];
            if ($is_active == 0)
            {
                $update_sql = "UPDATE user SET is_active='1' WHERE activation_key = '$key' ";
                $update_query = mysqli_query($conn,$update_sql);
                if (!$update_query)
                {
                    echo "Error occured.";
                }
                else
                {
                    echo "Your email successfully varified.";
                }
            }
            else
            {
                echo "Your have already verify your email.";    
            }
        }
    }
}
else
{
    echo "Error occured. Please try again.";
}
?>