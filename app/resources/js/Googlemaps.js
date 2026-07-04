var hidden_post = document.getElementById("Location");
hidden_post.setAttribute("checked",true);
function getLocation(){
  if (navigator.geolocation){
    //aktivasi GPS by apps
    navigator.geolocation.getCurrentPosition(showPosition,showError);
  }
  else{
    coordinate.innerHTML = "Browser anda tidak mendukung geolokasi";
    hidden_post.setAttribute("value","Browser pelapor tidak mendukung geolokasi");
    hidden_post.setAttribute("placeholder","Tidak terhubung dengan geolokasi");
  }
}
function showPosition(position){
  var url="https://www.google.com/search?q="+position.coords.latitude+" , "+position.coords.longitude;
  hidden_post.setAttribute("value",url);
}
function showError(error){
  if(error.PERMISSION_DENIED){
    hidden_post.setAttribute("placeholder","izin geolocation ditolak");
    hidden_post.setAttribute("value","(pelapor menolak memberi tahu lokasinya)");
  }
}
getLocation();