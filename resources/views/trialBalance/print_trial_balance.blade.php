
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
<div class="pcontainer col-sm-12" style="width: 95%;margin: auto;">

	<table width="100%" style="font-family: sans-serif; line-height: 1.2">

		<tr>

			<td width="33.33%"><img src="{{ URL::asset('assets/media/logos/logo-default.png') }}" width="150"/>

			</td>

			<td width="33.33%" style="text-align: center;">

				<h4 style="margin-bottom: 10px;margin-top: 5px;font-size: 14px;">Real Estate<span style="font-size:12px"></span></h4>

				<p style="margin-bottom: 2px;font-size: 12px;margin-top: 2px;"> Phone: 4298765432</p>

				<p style="margin-bottom: 2px;font-size: 12px;margin-top: 2px;">Email:azeem@realestate.com</p>

				<p style="margin-bottom: 2px;font-size: 12px;margin-top: 2px;">Govt. Lic No:321, IATA No:133, NTN: 85212</p>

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

							<input type="hidden" name="dt" value="15-09-2021">

							<input type="hidden" name="acc_id" value="56">

							<input type="hidden" name="cur_type" value="">

							<button class="btn btn-sm btn-outline-danger" type="button" onClick="window.print()"><i class="fa fa-print"></i> Print</button>

							<button class="btn btn-sm btn-info" formaction="excel/ex_ledger" type="submit"><i class="fa fa-file-excel-o"></i> Excel</button>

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
			<th style="border: 1px solid #000; padding: 10px 5px;font-size:12px;">Amount</th>
		</tr>
		</thead>
		@foreach($ra_result as $item)
			<tr>
				<th colspan="2" align="left" style="padding-left:10px; font-size:12px">0{{ $item->id }} {{ $item->name }}</th>
			</tr>
			@foreach($h_res as $h_re)
				@if($item->id==$h_re->RID)
				<tr style="border-bottom:1px solid; border-bottom-style: dotted;">
					<th colspan="2" align="left" style="padding-left:20px; font-size:12px">00{{ $h_re->id }}. {{ $h_re->name }}</th>
				</tr>
					@foreach($sh_res as $sh_re)
						@if($h_re->id==$sh_re->HID)
							<tr style="border-bottom:1px solid; border-bottom-style: dotted;">
								<th colspan="2" align="left" style="padding:10px; font-size:12px; color:#7d7fc4;">000{{ $sh_re->id }}. {{ $sh_re->name }}</th>
							<tr style="border-bottom:1px solid; border-bottom-style: dotted;">
						@foreach($trans as $tran)
							@if($sh_re->id==$tran->PID)
							<tr style="border-bottom:1px solid; border-bottom-style: dotted;">
								<td style="font-size:12px;text-align:left;padding:5px 0px 5px 60px;">{{ $tran->Trans_Acc_Name }}</td>
								<td style="font-size:12px;text-align:right;">2,421,932.00&nbsp; Dr</td>
							</tr>
								@endif
							@endforeach
						@endif
					@endforeach
				@endif
			@endforeach
		@endforeach
		 <tbody>
		<tr style="border: 1px solid #000;">
			<th style="border: 1px solid #000; padding: 5px;font-size: 12px; text-align:right;">Grand Total</th>
			<th style="border: 1px solid #000; padding: 5px;font-size: 12px;text-align: right;padding-right: 15px;">2,060,459.48&nbsp; Dr</th>
		</tr>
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
</body>
</html>
