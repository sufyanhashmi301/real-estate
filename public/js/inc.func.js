// JavaScript Document
$(document).ready(function(){
  $("input, select").focusin(function(){
    $(this).css("background-color", "black");
	$(this).css("color", "white");
  });
  $("input, select").focusout(function(){
    $(this).css("background-color", "#FFFFFF");
	 $(this).css("color", "black");
  });
});
$(document).on('focus', '.select2-selection.select2-selection--single', function (e) {
  $(this).closest(".select2-container").siblings('select:enabled').select2('open');
	//$(this).css("background-color", "red");
});

function pagination(total_rec, per_page, cur_page, to, func, paginateClass, id) {
    var arr;
    if(paginateClass!=undefined) {
        arr = paginateClass.split('-');
        arr = arr.slice(-1).pop();
    }
    var total = total_rec;
    get_data = func;
    no_ofPage = Math.ceil(total / per_page);
    if (cur_page >= 5) {
        start_loop = cur_page - 3;
        end_loop = Number(cur_page) + Number(2);
        if (no_ofPage - 1 == cur_page) {
            end_loop = no_ofPage;
        }
        if (cur_page == no_ofPage) {
            end_loop = no_ofPage;
        }
    } else {
        start_loop = 1;
        if (no_ofPage > 5)
            end_loop = 5;
        else
            end_loop = no_ofPage;
    }



    var htmlData = '';
    htmlData += '<ul class="pagination">' +
        '<li class="page-item previous disabled">' +
        '<a class="page-link" onclick="get_data(1)" aria-label="Previous"><i class="previous"></i></a>' +
        '</li>';
    for (i = start_loop; i <= end_loop; i++) {
        if (i == cur_page) {
            htmlData += '<li class="page-item active"><a class="page-link" onclick="get_data(' + i + ', \''+id+'\')">' + i + '</a></li>';
        } else {
            htmlData += '<li class="page-item"><a class="page-link" onclick="get_data(' + i + ', \''+id+'\')">' + i + '</a></li>';
        }
    }
    htmlData += '<li class="page-item next">' +
        '<a class="page-link" onclick="get_data(' + no_ofPage + ')" aria-label="Next">' +
        '<i class="next"></i>' +
        '</a>' +
        '</li>' +
        '</ul>';
    if(arr==undefined){
        $(".pagination-panel").html(htmlData);
    }else{
        $("."+paginateClass).html(htmlData);
    }

}
function del_rec(id, route) {
    var x = confirm('Are you Sure?');
    if (!x) {
        return false;
    }
    $.ajax({
        url: route,
        type: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function (data) {
            $("#" + id).hide();
        },
    })
}
function null_val(vl)
{
	if(vl==null)
	{
		return 'N/A';
	}
	else
	{
		return vl;
	}
}
//==================Loader=================
function success_loader()
{
	$("#success-loader").html('<div class="alert alert-success alert-dismissible col-md-4 offset-md-4" style="position:absolute; z-index:1;">'+
                '<button type="button" class="close" data-dismiss="alert">×</button>'+
                '<strong>Success!</strong> your Query Submitted Successfully.'+
              '</div>').css("display","block").delay(3000).fadeOut();
}
function error_loader()
{
	$("#error-loader").html('<div class="alert alert-danger col-md-4 offset-md-4" style="position:absolute; z-index:1;">'+
	 '<button type="button" class="close" data-dismiss="alert">×</button>'+
    '<strong>Alert!</strong> Something Wrong With your query.'+
  '</div>').css("display","block").delay(3000).fadeOut();
}
//number format 
function number_format(num)
{
	var numb=num.toLocaleString('en-US', {minimumFractionDigits: 2});
	return numb;
}
//simple format witout 00
function snf(num)
{
	return num.toLocaleString();
}
