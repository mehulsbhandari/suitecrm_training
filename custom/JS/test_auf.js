console.log("QWERTYUIO");

$(document).ready(function(){
    $("#tab-actions ul").append('<li><a href="javascript:void(0);" onclick="Test();">Testing JS</a></li>');
});


function Test()
{
    alert("Clicked ");
}