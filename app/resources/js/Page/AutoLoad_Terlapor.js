$(document).ready(function(){
    $('.Menu').load('Admin_Page/Data_Laporan.php');
    Load();
});
function Load()
{
    setInterval(function(){
        $('.Menu').load('Admin_Page/Data_Laporan.php');
    },5000); 
}