
<!doctype html>
<html>
<head>
	<meta charset="utf-8">
	<link rel="stylesheet" type="text/css" href="../../assets/plugins/bootstrap/css/bootstrap.min.css">
	<link href="../../assets/css/font-awesome.min.css" type="text/css" rel="stylesheet">
	<title>Trail Balance Control Account </title>
	<style>
		.page-footer, .page-footer-space {
			height: 39px;
		}

		.page-footer {
			position: relative;
			bottom: 0;
			width: 100%;
			left: 0;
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
				margin: 0;
				padding: 0;
			}
			#pnumber:after{
				counter-increment: page;
				content:"Page " counter(page);
			}
			.page-footer{position: fixed;}
		}

	</style>
</head>

<body>
<div class="pcontainer col-sm-12 table2excel" style="width: 95%;margin: auto;">

	<table width="100%" style="font-family: sans-serif; line-height: 1.2">

		<tr>

			<td width="33.33%"><img src="{{ URL::asset('assets/media/logos/logo-default.png') }}" width="150"/>

			</td>

			<td width="33.33%" style="text-align: center;">

				<h4 style="margin-bottom: 10px;margin-top: 5px;font-size: 14px;">Real Estate<span style="font-size:12px"></span></h4>

				<p style="margin-bottom: 2px;font-size: 12px;margin-top: 2px;"> Phone: 4298765432</p>

			</td>

			<td width="33.33%" style="text-align: right;">
				{{--<img src="../../iyata_logo/iata.png" width="100"/>--}}

			</td>

		</tr>

	</table>


	<table class="new-table" style="width: 100%; font-family: sans-serif;text-align: center; border-collapse: collapse;" cellpadding="5">

		<thead>

		<tr>

			<td colspan="7">

				<div class="headerDiv" style="text-align: left;">
					<div id="btns" style="margin-bottom: 10px;">
						<form method="post">
							<input type="hidden" name="df" value="20-09-2019">
							<button class="btn btn-sm btn-outline-danger" type="button" onClick="window.print()"><i class="fa fa-print"></i> Print</button>
							<button class="btn btn-sm btn-info exportToExcel"  type="button"><i class="fa fa-file-excel-o"></i> Excel</button>

						</form>

					</div>

				</div>

				<div class="headerDiv">

					<h4 style="margin-bottom: 0px;margin-top: 5px;font-size: 14px;">Trail Balance Control Account</h4>

					<h5 style="margin-bottom: 10px; margin-top: 2px; font-size: 12px;">From: 20-09-2019 | To: 15-09-2021</h5>

				</div>

				<div class="headerDiv">

					<h5 style="margin-bottom: 0px; margin-top: 2px; font-size: 11px;text-align: right;font-weight:100;">Printing Date: 2021-09-20 13:23:29</h5>

					<!--<h5 style="margin-bottom: 10px; margin-top: 2px; font-size: 11px;text-align: right;font-weight:100;" id="pnumber"></h5>-->

				</div>

			</td>

		</tr>
		<tr style="border: 1px solid #000;">
			<th style="border: 1px solid #000; padding: 10px 5px;font-size:12px;">Account Name</th>
			<th style="border: 1px solid #000; padding: 10px 5px;font-size:12px;">Debit</th>
			<th style="border: 1px solid #000; padding: 10px 5px;font-size:12px;">Credit</th>
		</tr>
		</thead>
		 <tbody>
		 {!! $html !!}
		</tbody>
		<tfoot style="border: 0px;">
		<tr>
			<td colspan="12"><div class="page-footer-space"></div></td>
		</tr>
		</tfoot>
	</table>
	<div class="page-footer">

		<table class="footer" style="width: 100%; font-family: sans-serif;border-top: 1px solid #000;">

			<tr>

				<td style="padding: 8px 0px;text-align: left;font-size: 12px;">Powered By: Technofour Solutions</td>

				<td style="padding: 8px 0px;text-align: center;font-size: 12px;">Website: www.technofoursolutions.com</td>

				<td style="padding: 8px 0px;text-align: right;font-size: 12px;">Contact No: 0324-1234567</td>

			</tr>

		</table>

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
            url:"email_script/email_trial_balance",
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
<script src="{{ URL::asset('export_excel/jquery.table2excel.js') }}"></script>
<script>
    $(function() {
        $(".exportToExcel").click(function(e){
            var table = $('.table2excel');
            if(table && table.length){
                var preserveColors = (table.hasClass('table2excel_with_colors') ? true : false);
                $('.table2excel').table2excel({
                    exclude: "",
                    name: "Excel Document Name",
                    filename: "trial_balance" + new Date().toISOString().replace(/[\-\:\.]/g, "") + ".xls",
                    fileext: ".xls",
                    exclude_img: true,
                    exclude_links: true,
                    exclude_inputs: true,
                    preserveColors: true,
                });
            }
            $(".excel-heading").hide();
        });

    });
</script>
</body>
</html>
