var cetak = document.getElementById("btnPDF");
var data = document.getElementById("Document");
cetak.addEventListener('click',function(){
    pr = window.open("");
    pr.document.write(data.outerHTML);
    pr.print();
    pr.close();
});