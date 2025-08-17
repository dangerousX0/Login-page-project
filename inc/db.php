<?PHP
$conn=mysqli_connect("localhost", "root", "","project");
if(!$conn){
    echo "ERORR: ". mysqli_connect_error();
}
?>