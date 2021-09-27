
<!doctype html>
<html style="height: 100%;box-sizing: border-box;">
<head>
<meta charset="utf-8">
<link rel="stylesheet" type="text/css" href="../../assets/plugins/bootstrap/css/bootstrap.min.css">
<link href="../../assets/css/font-awesome.min.css" type="text/css" rel="stylesheet">
<title>Expenses Summary</title>
<style>
	.page-footer, .page-footer-space {
	  height: 39px;
	}

	.page-footer {
	  position: absolute;
	  bottom: 0;
	  width: 100%;
	}
	.headerDiv{position: relative;width: 33.33%;float: left;min-height: 1px;}
	#btns{position: relative;bottom: 0px;}
	/*.footer{
		position: absolute;bottom: 0;height: 39px;
	}*/
	.pcontainer{
		position: relative;height: 100%; margin-bottom: 15px;padding-bottom: 39px;
	}
	@media print{
		#btns{ display:none;}
		@page { margin: 0 0.5cm;}
		html, body {
			padding: 0;
			margin: 0;
		}
		#pnumber:after{
			counter-increment: page;
			content:"Page " counter(page);
		}
		.page-footer{position: fixed;}
		/*.pcontainer{position: relative;padding-bottom: 0px}*/
	}
</style>
</head>

<body>
<div class="pcontainer col-sm-12">
  <table width="100%" style="font-family: sans-serif;">
    <tr>
      <td width="33.33%"><img src="../../comp_logo/barcode_pakistan_2020.png" width="150" /></td>
      <td width="33.33%" style="text-align: center;"><h4 style="margin-bottom: 10px;margin-top: 5px;font-size: 14px;">Head Office</h4>
        <p style="margin-bottom: 2px;font-size: 12px;margin-top: 2px;">16 Ferozpur Road, Mozang Chungi, Lahore</p>
        <p style="margin-bottom: 2px;font-size: 12px;margin-top: 2px;"> Phone: 4298765432</p>
        <p style="margin-bottom: 2px;font-size: 12px;margin-top: 2px;">Email: azeem@shahtajtravel.com</p>
        <p style="margin-bottom: 2px;font-size: 12px;margin-top: 2px;">Govt. Lic No:321, IATA No: 133, NTN: 85212</p></td>
      <td width="33.33%" style="text-align: right;"><img src="../../iyata_logo/iata.png" width="100" /></td>
    </tr>
    <tr style="text-align: center;"><td></td><td></td><td></td></tr>
  </table>
  <table style="width: 100%; font-family: sans-serif;text-align: center; border-collapse: collapse;">
    <thead>
      <tr>
      	<td colspan="3">
      		<div class="headerDiv" style="text-align: left;"></div>
      		<div class="headerDiv">
      			<h4 style="margin-bottom: 0px;margin-top: 5px;font-size: 14px;">Expenses Summary</h4>
      			<h5 style="margin-bottom: 10px; margin-top: 2px; font-size: 12px;">From:  | To: </h5>
      		</div>
      		<div class="headerDiv">
      			<h5 style="margin-bottom: 0px; margin-top: 2px; font-size: 11px;text-align: right;font-weight:100;">Printing Date: 2021-09-24 15:21:33</h5>
        		<!--<h5 style="margin-bottom: 10px; margin-top: 2px; font-size: 11px;text-align: right;font-weight:100;" id="pnumber"></h5>-->
      		</div>
      	</td>
      </tr>
      <tr style="border: 1px solid #000;font-size: 12px;">
        <th style="border: 1px solid #000; padding: 3px;">Account Name</th>
        <th style="border: 1px solid #000; padding: 3px;">Total Transactions</th>
        <th style="border: 1px solid #000; padding: 3px;">Amount</th>
      </tr>
    </thead>
    <tr style="border-bottom:1px solid; border-bottom-style: dotted;">
			<th colspan="3" align="left" style="padding:10px; font-size:12px;">Financial Expenses </th>
		</tr><tr style="border-bottom:1px solid; border-bottom-style: dotted;">
			<td colspan="3" align="left" style="padding-left:40px; font-size:12px;">Head Office</td>
		</tr><tr style="border-bottom:1px solid; border-bottom-style: dotted;">
			<td colspan="2"  align="right" style="padding-left:100px; font-size:12px;">Total Branch</td>
			<td style="padding-left:100px; font-size:12px;">0.00</td>
		</tr><tr style="border-bottom:1px solid; border-bottom-style: dotted;">
			<td colspan="3" align="left" style="padding-left:40px; font-size:12px;">Islamabad Branch</td>
		</tr><tr style="border-bottom:1px solid; border-bottom-style: dotted;">
			<td colspan="2"  align="right" style="padding-left:100px; font-size:12px;">Total Branch</td>
			<td style="padding-left:100px; font-size:12px;">0.00</td>
		</tr><tr style="border-bottom:1px solid; border-bottom-style: dotted;">
			<td colspan="2"  align="right" style="padding-left:100px; font-size:12px;">Total Financial Expenses </td>
			<td style="padding-left:100px; font-size:12px;">0.00</td>
		</tr><tr style="border-bottom:1px solid; border-bottom-style: dotted;">
			<th colspan="3" align="left" style="padding:10px; font-size:12px;">Operating Expenses</th>
		</tr><tr style="border-bottom:1px solid; border-bottom-style: dotted;">
			<td colspan="3" align="left" style="padding-left:40px; font-size:12px;">Head Office</td>
		</tr><tr style="border-bottom:1px solid; border-bottom-style: dotted;">
			<td  align="left" style="padding-left:100px; font-size:12px;">Entertainment</td>
			<td  align="left" style="padding-left:100px; font-size:12px;"></td>
			<td style="padding-left:100px; font-size:12px;">900.00</td>
		</tr><tr style="border-bottom:1px solid; border-bottom-style: dotted;">
			<td  align="left" style="padding-left:100px; font-size:12px;">Water Bill</td>
			<td  align="left" style="padding-left:100px; font-size:12px;"></td>
			<td style="padding-left:100px; font-size:12px;">1,100.00</td>
		</tr><tr style="border-bottom:1px solid; border-bottom-style: dotted;">
			<td  align="left" style="padding-left:100px; font-size:12px;">Salaries </td>
			<td  align="left" style="padding-left:100px; font-size:12px;"></td>
			<td style="padding-left:100px; font-size:12px;">19,200.00</td>
		</tr><tr style="border-bottom:1px solid; border-bottom-style: dotted;">
			<td  align="left" style="padding-left:100px; font-size:12px;">Telephone & Internet Bills</td>
			<td  align="left" style="padding-left:100px; font-size:12px;"></td>
			<td style="padding-left:100px; font-size:12px;">115.00</td>
		</tr><tr style="border-bottom:1px solid; border-bottom-style: dotted;">
			<td  align="left" style="padding-left:100px; font-size:12px;">Rent</td>
			<td  align="left" style="padding-left:100px; font-size:12px;"></td>
			<td style="padding-left:100px; font-size:12px;">1,000.00</td>
		</tr><tr style="border-bottom:1px solid; border-bottom-style: dotted;">
			<td  align="left" style="padding-left:100px; font-size:12px;">ELECTRICITY BILLS</td>
			<td  align="left" style="padding-left:100px; font-size:12px;"></td>
			<td style="padding-left:100px; font-size:12px;">2,000.00</td>
		</tr><tr style="border-bottom:1px solid; border-bottom-style: dotted;">
			<td colspan="2"  align="right" style="padding-left:100px; font-size:12px;">Total Branch</td>
			<td style="padding-left:100px; font-size:12px;">24,315.00</td>
		</tr><tr style="border-bottom:1px solid; border-bottom-style: dotted;">
			<td colspan="3" align="left" style="padding-left:40px; font-size:12px;">Islamabad Branch</td>
		</tr><tr style="border-bottom:1px solid; border-bottom-style: dotted;">
			<td colspan="2"  align="right" style="padding-left:100px; font-size:12px;">Total Branch</td>
			<td style="padding-left:100px; font-size:12px;">0.00</td>
		</tr><tr style="border-bottom:1px solid; border-bottom-style: dotted;">
			<td colspan="2"  align="right" style="padding-left:100px; font-size:12px;">Total Operating Expenses</td>
			<td style="padding-left:100px; font-size:12px;">24,315.00</td>
		</tr>    <tbody>
      <tr style="border: 1px solid #000;">
        <td colspan="2" style="border: 1px solid #000; padding: 5px;font-size: 14px; text-align:right;"></td>
        <td style="border: 1px solid #000; padding: 5px;font-size: 12px;text-align: center;padding-left:100px;">24,315.00</td>
      </tr>
    </tbody>
    <tfoot style="border: 0px;">
    	<tr>
    		<td colspan="12"><div class="page-footer-space"></div></td>
    	</tr>
    </tfoot>
  </table>
  <div id="btns">
	<form method="post">
		<input type="hidden" name="df" value="">
		<input type="hidden" name="dt" value="">
		<input type="hidden" name="branch_id" value="0">
		<button class="btn btn-sm btn-info" formaction="excel/ex_expenses_summary" type="submit"><i class="fa fa-file-excel-o"></i> Excel</button>
		<button class="btn btn-sm btn-primary" type="submit" formaction="ms-word/w_expenses_summary"><i class="fa fa-file-word-o"></i> Word</button>
		<button class="btn btn-sm btn-outline-danger" type="button" onClick="window.print()"><i class="fa fa-file-pdf-o"></i> Print</button>
		<!--<button class="btn btn-sm btn-outline-primary" type="button" onClick="show_modal('sinv')"><i class="fa fa-envelope"></i> Email</button>-->
	</form>
  </div>
  <div class="page-footer">
	  <table class="footer" style="width: 100%; font-family: sans-serif;bottom: 0px;border-top: 1px solid #000; margin-top:5px;">
		<tr>
		  <td style="padding-top: 10px;padding-bottom: 10px;text-align: left;font-size: 12px;">Powered By: 7Skysoft</td>
		  <td style="padding-top: 10px;padding-bottom: 10px;text-align: center;font-size: 12px;">Website: www.7skysoft.com</td>
		  <td style="padding-top: 10px;padding-bottom: 10px;text-align: right;font-size: 12px;">Contact No: 042 37500125 - 03008117582</td>
		</tr>
	  </table>
  </div>
</div>
<script src="../dist/jspdf.min.js"></script> 
<script src="../dist/jspdf.debug.js"></script> 
<script>
function save_pdf(){
	 doc = new jsPDF('p','pt','a4');
	 document.getElementById("btns").style.display="none";
	doc.addHTML(document.body,function() {
		document.getElementById("btns").style.display="block";
		doc.save('expenses_summary.pdf');
	});
}
</script> 
<!--===============================modal------------================--> 
<!-- The Modal -->
<div class="modal" id="myModal">
  <div class="modal-dialog">
    <div class="modal-content">
    <form id="form">
    	<input type="hidden" name="df" value="">
		<input type="hidden" name="dt" value="">
   		<input type="hidden" name="branch_id" value="0">
    	<input type="hidden" name="type">
      <!-- Modal Header -->
      <div class="modal-header" style="padding:0px 0px 0px 10px;">
        <h4 class="modal-title">Send Email</h4>
        <button type="button" class="close" data-dismiss="modal" style="margin-top:-40px;">&times;</button>
      </div>
      <!-- Modal body -->
      <div class="modal-body">
      <div class="row">
      	<div class="col-md-6">
            <div class="form-group">
                <input type="text" class="form-control" name="subject" placeholder="Subject">
            </div>
      	</div>
      	<div class="col-md-6">
            <div class="form-group">
                <input type="text" class="form-control" name="sender_email" placeholder="Type Sender Email">
            </div>
      	</div>
        <div class="col-md-12">
            <div class="form-group">
                <input type="text" class="form-control" name="other_det" placeholder="Other Details...">
            </div>
      	</div>
      </div>
      </div>
      <!-- Modal footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-success" onClick="send_email()">Send</button>
        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
      </div>
      </form>
    </div>
  </div>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="../../assets/plugins/bootstrap/js/bootstrap.min.js"></script>
<script>
function show_modal(thisVal){
	$("#myModal").modal({ backdrop: 'static' });
	$("#form input[name~='type']").val(thisVal);
}
function send_email(){
	$(".btn-success").attr("disabled","disabled").html('<i class="fa fa-refresh fa-spin"></i>');
	$.ajax({
		url:"email_script/email_expenses_summary",
		type:"POST",
		data:$("#form").serialize(),
		success: function(data){
			if(data==2){
				alert('Email Sent Successfully...');
				document.getElementById("form").reset();
				$("#myModal").modal('hide');
			}
			else{
				alert("Something Wrong...");
			}
			$(".btn-success").removeAttr("disabled","disabled").text('Send');
		}
	});
}
</script>
</body>
</html>
