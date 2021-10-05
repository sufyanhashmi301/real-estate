<!doctype html>

<html>

<head>

	<meta charset="utf-8">

	<link rel="stylesheet" type="text/css" href="{{ URL::asset('assets/plugins/custom/fullcalendar/fullcalendar.bundle.css') }}">

	<link href="../../assets/css/font-awesome.min.css" type="text/css" rel="stylesheet">

	<style>

		.page-footer,

		.page-footer-space {

			height: 39px;

		}

		.page-footer {

			position: absolute;

			bottom: 0;

			width: 100%;

			left:0;

		}



		.headerDiv {

			position: relative;

			width: 33.33%;

			float: left;

			min-height: 1px;

		}



		#btns {

			position: relative;


		}

		/*.footer{

        position: absolute;bottom: 0;height: 39px;

    }*/

		.new-table{font-size: 12px; color: black;}

		.new-table th{text-align: center;}

		.pcontainer {

			position: relative;

			height: 100%;

		}



		@media print {

			#btns {

				display: none;

			}

			@page {

				margin: 0 0.5cm;

				margin-top: 20px;

			}

			html,

			body {

				padding: 0;

				margin: 0;

			}

			#pnumber:after {

				counter-increment: page;

				content: "Page " counter(page);

			}

			.page-footer {

				position: fixed;

			}

			.table-break {

				page-break-before: always;

			}

			.new-table{font-size: 10px !important;}

			.new-table th{text-align: center;}

		}

	</style>

	<title>Ledger Report</title>

</head>

<body>

<div class="pcontainer col-sm-12 table2excel" style="width: 1270px;margin: auto;">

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

					<p style="margin: 10px 0;font-size: 12px;">Statement of : <strong> {{ $account }}</strong></p>

					<div id="btns" style="margin-bottom: 10px;">

		<form method="post">

			<input type="hidden" name="df" value="20-09-2019">

			<input type="hidden" name="dt" value="15-09-2021">

			<input type="hidden" name="acc_id" value="56">

			<input type="hidden" name="cur_type" value="">

			<button class="btn btn-sm btn-outline-danger" type="button" onClick="window.print()"><i class="fa fa-print"></i> Print</button>

			<button class="btn btn-sm btn-info exportToExcel"  type="button"><i class="fa fa-file-excel-o"></i> Excel</button>

		</form>

	</div>

				</div>

				<div class="headerDiv">

					<h4 style="margin-bottom: 0px;margin-top: 5px;font-size: 14px;">Sale Report Ledger</h4>

					<h5 style="margin-bottom: 10px; margin-top: 2px; font-size: 12px;">From: 20-09-2019 | To: 15-09-2021</h5>

				</div>

				<div class="headerDiv">

					<h5 style="margin-bottom: 0px; margin-top: 2px; font-size: 11px;text-align: right;font-weight:100;">Printing Date: 2021-09-20 13:23:29</h5>

					<!--<h5 style="margin-bottom: 10px; margin-top: 2px; font-size: 11px;text-align: right;font-weight:100;" id="pnumber"></h5>-->

				</div>

			</td>

		</tr>

		<tr style="border: 1px solid #000;">

			<th style="border: 1px solid #000;" width="10%">Date</th>

			<th style="border: 1px solid #000;" width="5%">VT</th>

			<th style="border: 1px solid #000;" width="5%">Voucher</th>

			<th style="border: 1px solid #000;">Description</th>

			<th style="border: 1px solid #000;" width="10%">Dr</th>

			<th style="border: 1px solid #000;" width="10%">Cr</th>

			<th style="border: 1px solid #000;" width="14%">Balance</th>

		</tr>

		</thead>
		<tbody>
		<tr>

			<td colspan="6" style="text-align:right">Opening Balance As At 20-09-2019</td>

			<td style="text-align:right">{{ App\Helpers\Account::show_bal($ob) }}</td>

		</tr>
		@php $tdr=0; $tcr=0; $cb=0; @endphp
		@foreach($result as $item)
			<?php
					if($item->dr_cr==1){
					    $tdr+=$item->amount;
					}
					if($item->dr_cr==2){
                        $tcr+=$item->amount;
					}
					$cb=$ob+($tdr-$tcr);
			?>
			<tr style="border-top: 1px solid #ccc;text-align:right !important;">

				<td style="text-align:center;">{{ $item->trans_date }}</td>

				<td style="text-align:center;">{{ App\Helpers\Account::vt($item->vt) }}</td>

				<td style="text-align:center;">{{ App\Helpers\Account::tcf($item->trans_code) }}</td>
				<td style="text-align:left;">{{ $item->narration }}</td>
				<td style="text-align:center;">@if($item->dr_cr==1) {{ number_format($item->amount,2) }} @else 0.00 @endif</td>
				<td style="text-align:center;">@if($item->dr_cr==2) {{ number_format($item->amount,2) }} @else 0.00 @endif</td>
				<td>{{ App\Helpers\Account::show_bal($cb) }}</td>

			</tr>
		@endforeach
		</tbody>

		<tfoot style="border: 0px;">

		<tr>

			<td colspan="12">

				<div class="page-footer-space"></div>

			</td>

		</tr>

		</tfoot>

	</table><br>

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
<script>

    function show_modal( thisVal ) {

        $( "#myModal" ).modal( {

            backdrop: 'static'

        } );

        $( "#form input[name~='type']" ).val( thisVal );

    }



    function send_email() {

        $( ".btn-success" ).attr( "disabled", "disabled" ).html( '<i class="fa fa-refresh fa-spin"></i>' );

        $.ajax( {

            url: "email_script/email_ledger",

            type: "POST",

            data: $( "#form" ).serialize(),

            success: function ( data ) {

                if ( data == 2 ) {

                    alert( 'Email Sent Successfully...' );

                    document.getElementById( "form" ).reset();

                    $( "#myModal" ).modal( 'hide' );

                } else {

                    alert( "Something Wrong..." );

                }

                $( ".btn-success" ).removeAttr( "disabled", "disabled" ).text( 'Send' );

            }

        } );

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
                    filename: "asset_component" + new Date().toISOString().replace(/[\-\:\.]/g, "") + ".xls",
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