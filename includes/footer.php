 
                            <script src="../super_admin/admin_assets/vendors/popper.js/dist/umd/popper.min.js"></script>

                         <!--    <script src="../admin/admin_assets/vendors/jquery-validation/dist/jquery.validate.min.js"></script> -->
                            <script src="../super_admin/admin_assets/vendors/jquery-validation-unobtrusive/dist/jquery.validate.unobtrusive.min.js"></script>

                            <script src="../super_admin/admin_assets/vendors/bootstrap/dist/js/bootstrap.min.js"></script>
                            <script src="../super_admin/admin_assets/js/main.js"></script>
                            <script src="../super_admin/admin_assets/js/ckeditors/ckeditor.js"></script> 

   <!--  <script src="../admin/admin_assets/vendors/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="../admin/admin_assets/vendors/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="../admin/admin_assets/vendors/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
    <script src="../admin/admin_assets/vendors/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js"></script>
    <script src="../admin/admin_assets/vendors/jszip/dist/jszip.min.js"></script>
    <script src="../admin/admin_assets/vendors/pdfmake/build/pdfmake.min.js"></script>
    <script src="../admin/admin_assets/vendors/pdfmake/build/vfs_fonts.js"></script>
    <script src="../admin/admin_assets/vendors/datatables.net-buttons/js/buttons.html5.min.js"></script>
    <script src="../admin/admin_assets/vendors/datatables.net-buttons/js/buttons.print.min.js"></script>
    <script src="../admin/admin_assets/vendors/datatables.net-buttons/js/buttons.colVis.min.js"></script>
    <script src="../admin/admin_assets/js/init-scripts/data-table/datatables-init.js"></script> -->
    <script src=" https://code.jquery.com/jquery-3.5.1.js"></script>
   <script src="../super_admin/admin_assets/js/lightbox-plus-jquery.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/buttons/1.6.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.jszip"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.print.min.js"></script>

   

</body>

  <script>
        (function($) {
            "use strict";

            jQuery('#vmap').vectorMap({
                map: 'world_en',
                backgroundColor: null,
                color: '#ffffff',
                hoverOpacity: 0.7,
                selectedColor: '#1de9b6',
                enableZoom: true,
                showTooltip: true,
                values: sample_data,
                scaleColors: ['#1de9b6', '#03a9f5'],
                normalizeFunction: 'polynomial'
            });
        })(jQuery);
    </script>

<script type="text/javascript">
// Replace the <textarea id="editor1"> with a CKEditor
// instance, using default configuration.
CKEDITOR.editorConfig = function (config) {
    config.language = 'es';
    config.uiColor = '#F7B42C';
    config.height = 200;
    config.width = 100;
    config.toolbarCanCollapse = true;

};
CKEDITOR.replace('description');  
  CKEDITOR.replace('description1');
</script>

<script>

/*script for accept only pdf of doc files validation and we have to use this script for images also*/
function check_image_type_and_size(val)
{
 var uploadField = document.getElementById(val);
 var FileName = uploadField.files[0].name;
 var FileExtension = FileName.split('.')[FileName.split('.').length - 1];
 //alert(FileExtension);
 if(uploadField.files[0].size >  2000000)
 {
   document.getElementById(val).value = "";
   alert("The file you are attempting to upload is larger than the permitted size 2MB");
 }
 if(!(FileExtension == 'jpg' || FileExtension == 'png' || FileExtension == 'JPG' || FileExtension == 'PNG' || FileExtension == 'JPEG'  || FileExtension == 'jpeg' ))
 {
   document.getElementById(val).value = "";
   alert("Please Upload png OR jpg OR jpeg Images Only");
 }
}
</script>

</html>