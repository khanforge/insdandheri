function select_disciplines_func()
{
var select = document.getElementById("programid");
var typevalue = select.options[select.selectedIndex].value;

if (typevalue == 'Certifications' )
{
document.getElementById("specializationid").innerHTML="<select name='program' id='specializationid' class='form-control architects-select validate[required]'>\
<option value='' selected='selected'>Select Your Specialization*</option>\
<option value='Certifications1'>MBA</option>\
</select>";
}

else if (typevalue == 'Degree')
{
document.getElementById("specializationid").innerHTML="<select name='program' id='specializationid' class='form-control validate[required]'>\
<option value='Degree1'>Fashion Design</option>\
<option value='Degree2'>Interior Design</option>\
<option value='Degree3'>Product Design</option>\
<option value='Degree4'>Visual Communication Design</option>\
<option value='Degree5'>Digital Media Design</option>\
<option value='Degree6'>Fashion Marketing & Management</option>\
<option value='Degree7'>Jewellery Design</option>\
<option value='Degree8'>Game & Animation Design</option>\
</select>";
}

}