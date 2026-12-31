<style>
/* FireBun - Update Product Image Page */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', Arial, sans-serif;
    background: #f4f5f9;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
    color: #252525;
}

form {
    width: 100%;
    max-width: 480px;
    background: #ffffff;
    padding: 35px;
    border-radius: 16px;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
    border-top: 5px solid #e6392f;
}

form label {
    display: block;
    font-size: 23px;
    font-weight: 700;
    margin-bottom: 22px;
    color: #222222;
}

input[type="file"] {
    display: block;
    width: 100%;
    padding: 15px;
    margin-bottom: 25px;
    background: #fff8f7;
    border: 2px dashed #e6392f;
    border-radius: 10px;
    font-size: 14px;
    cursor: pointer;
    color: #555555;
}

input[type="file"]::file-selector-button {
    background: #252525;
    color: #ffffff;
    border: none;
    padding: 10px 14px;
    margin-right: 12px;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.3s ease;
}

input[type="file"]::file-selector-button:hover {
    background: #444444;
}

input[type="submit"] {
    width: 100%;
    padding: 14px;
    background: #e6392f;
    color: #ffffff;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

input[type="submit"]:hover {
    background: #c9251d;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(230, 57, 47, 0.25);
}

input[type="file"]:focus,
input[type="submit"]:focus-visible {
    outline: 3px solid rgba(230, 57, 47, 0.25);
    outline-offset: 3px;
}

@media (max-width: 480px) {
    form {
        padding: 25px 20px;
    }

    form label {
        font-size: 20px;
    }
}
</style>

<?php 
include("../dbc.php");
$id=$_GET["id"];
$image=$_GET["img"];

$sql="select * from products ";
if(isset($_POST["changeImage"])){
    $image=$_FILES["image"]["name"];
    if(move_uploaded_file($_FILES["image"]["tmp_name"],"../img/".$image)){
        echo "image uploaded";
        $sql="update products set image='".$image."' where id =".$id;
        $res=$conn->query($sql);
        if($res){
            header("location:veiwmaterial.php");
        }
    }

}



?>
<form action="#" method="post" enctype="multipart/form-data">
    <label>Image:</label><input name="image" type="file" ><input name="changeImage" type="submit">


</form>


