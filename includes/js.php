<!-- Bootstrap core JavaScript -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>


    <!-- Additional Scripts -->
    <script src="assets/js/custom.js"></script>
    <script src="assets/js/owl.js"></script>
    <script src="assets/js/slick.js"></script>
    <script src="assets/js/isotope.js"></script>
    <script src="assets/js/accordions.js"></script>
    <script src="assets/js/select2.min.js"></script>


    <!-- DataTables  & Plugins -->
<script src="./datatable/js/jquery.dataTables.min.js"></script>
<script src="./datatable/js/dataTables.bootstrap4.min.js"></script>
<script src="./datatable/js/dataTables.responsive.min.js"></script>
<script src="./datatable/js/responsive.bootstrap4.min.js"></script>
<script src="./datatable/js/dataTables.buttons.min.js"></script>
<script src="./datatable/js/buttons.bootstrap4.min.js"></script>
<script src="./datatable/js/jszip.min.js"></script>
<script src="./datatable/js/pdfmake.min.js"></script>
<script src="./datatable/js/vfs_fonts.js"></script>
<script src="./datatable/js/buttons.html5.min.js"></script>
<script src="./datatable/js/buttons.print.min.js"></script>
<script src="./datatable/js/buttons.colVis.min.js"></script>


<script>
  function appliqudataTable(idtable, optbuton) {
    var nomtab = "#" + idtable; //alert(optbuton);
    $(nomtab).DataTable({
      "responsive": true, "lengthChange": true, "autoWidth": false,
      "buttons": optbuton
    }).buttons().container().appendTo(nomtab + '_wrapper .col-md-6:eq(0)');
  }



  function typenumerique(X) {
    result = "";

    for (I = X.value.length - 1; I >= 0; I--) {
      character = X.value.charAt(I);
      if (!/[0-9]/.test(character))
        continue;
      result = character + result;
      //            cpt++;
      //            if (cpt % 3 === 0 && I > 0)
      //                result = " " + result;
    }
    X.value = result;
  }
  function typemontant(X) {
    result = "";
    cpt = 0;
    for (I = X.value.length - 1; I >= 0; I--) {
      character = X.value.charAt(I);
      if (!/[0-9]/.test(character))
        continue;
      result = character + result;
      cpt++;
      if (cpt % 3 === 0 && I > 0)
        result = " " + result;
    }
    X.value = result;
  }

  function typetelephone(X) { //alert(X.name);


    result = "";
    cpt = 0;

    //       if(X.value.length-1 < 10){
    for (I = X.value.length - 1; I >= 0; I--) {
      character = X.value.charAt(I);
      if (!/[0-9]/.test(character))
        continue;
      result = character + result;
      cpt++;

      if (cpt % 2 === 0 && I > 0)
        result = " " + result;
    }
    //       }
    X.value = result;
  }


    function sansEspace(chaine) {
        return chaine.replace(/\s/g, "");
    }


    function enMajuscule(idchamp, nbCar = 0){
        var m = document.getElementById(idchamp).value;
        //var t= parseInt(m.length);
        if (parseInt(nbCar) > 0) {
            if (parseInt(m.length) <= parseInt(nbCar))
                document.getElementById(idchamp).value = document.getElementById(idchamp).value.toUpperCase();
        } else {
            document.getElementById(idchamp).value = document.getElementById(idchamp).value.toUpperCase();
        }
    }
    function enMinuscule(idchamp, nbCar = 0){
        var m = document.getElementById(idchamp).value;
        //var t= parseInt(m.length);
        if (parseInt(nbCar) > 0) {
            if (parseInt(m.length) <= parseInt(nbCar))
                document.getElementById(idchamp).value = document.getElementById(idchamp).value.toLowerCase();
        } else {
            document.getElementById(idchamp).value = document.getElementById(idchamp).value.toLowerCase();
        }
    }


  var option = ["excel", "pdf", "print"];
  appliqudataTable('example1', option);

  // function appliqueDatatable(){
  //         $("#example1").DataTable({
  //         "responsive": true, "lengthChange": false, "autoWidth": false,
  //         "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
  //         }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
  //         $('#example2').DataTable({
  //         "paging": true,
  //         "lengthChange": false,
  //         "searching": false,
  //         "ordering": true,
  //         "info": true,
  //         "autoWidth": false,
  //         "responsive": true,
  //         });
  // }
  // appliqueDatatable();

  $('.select2').select2();


</script>