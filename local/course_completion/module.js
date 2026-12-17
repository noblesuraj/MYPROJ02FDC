
require(['jquery'], function($) {
$(document).ready(function(){
   $('#id_course').change(function() {
	   window.onbeforeunload = null;
       location.href = M.cfg.wwwroot+'/local/course_completion/index.php?course='+this.value;
   });
});
});