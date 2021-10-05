
<!doctype html>
<html style="height: 100%;box-sizing: border-box;">
<head>
<meta charset="utf-8">
<link rel="stylesheet" type="text/css" href="../../assets/plugins/bootstrap/css/bootstrap.min.css">
<link href="../../assets/css/font-awesome.min.css" type="text/css" rel="stylesheet">
<title>Balance Sheet</title>
<style>
	.page-footer, .page-footer-space {
	  height: 39px;
	}

	.page-footer {
	  position: absolute;
	  bottom: 0;
	  width: 100%;
		left: 0;
	}
	.headerDiv{position: relative;width: 33.33%;float: left;min-height: 1px;}
	#btns{position: relative;bottom: 0px;}
	.new-table th, td{font-size: 12px;}
	/*.footer{
		position: absolute;bottom: 0;height: 39px;
	}*/
	.pcontainer{
		position: relative;height: 100%; margin-bottom: 15px;padding-bottom: 39px;
	}
	@media print{
		#btns{ display:none;}
		@page { margin: 0 0.5cm; margin-top: 15px;}
		html, body {
			margin: 0;
			padding: 0;
		}
		#pnumber:after{
			counter-increment: page;
			content:"Page " counter(page);
		}
		.page-footer{position: fixed;}
		.new-table th, td{ font-size: 10px;}
	}
	
</style>
</head>

<body>
<div class="pcontainer col-sm-12" style="width: 1270px;margin: auto;">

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

					<h4 style="margin-bottom: 0px;margin-top: 5px;font-size: 14px;">Expenses Summary</h4>

					<h5 style="margin-bottom: 10px; margin-top: 2px; font-size: 12px;">From: 20-09-2019 | To: 15-09-2021</h5>

				</div>

				<div class="headerDiv">

					<h5 style="margin-bottom: 0px; margin-top: 2px; font-size: 11px;text-align: right;font-weight:100;">Printing Date: 2021-09-20 13:23:29</h5>

					<!--<h5 style="margin-bottom: 10px; margin-top: 2px; font-size: 11px;text-align: right;font-weight:100;" id="pnumber"></h5>-->

				</div>

			</td>

		</tr>
      <tr style="border: 1px solid #000;">
        <th style="border: 1px solid #000; padding: 3px;text-align: center">Account Name</th>
        <th style="border: 1px solid #000; padding: 3px;text-align: center">Amount</th>
      </tr>
    </thead>
    
		<tr>
    	<th colspan="2" align="left" style="padding-left:10px;">01. Assets</th>
    </tr><tr style="border-bottom:1px solid #000;">
			<th colspan="2" align="left" style="padding-left:20px;">001. Current Assets</th>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<th colspan="2" align="left" style="padding:3px; color:#7d7fc4; padding-left:30px;">0001. Petty Cash & Banks</th>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Cash In hand</td>
			<td style="text-align:right;padding-right:15px;">2,421,932.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Allied Bank </td>
			<td style="text-align:right;padding-right:15px;">6,507,674.46&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Meezan Bank</td>
			<td style="text-align:right;padding-right:15px;">2,504,411.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">MCB</td>
			<td style="text-align:right;padding-right:15px;">66,000.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">UBL</td>
			<td style="text-align:right;padding-right:15px;">201,250.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">HBL</td>
			<td style="text-align:right;padding-right:15px;">357,250.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Standard Charter Bank</td>
			<td style="text-align:right;padding-right:15px;">1,742,477.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">HABIB METRO POLITAN BANK</td>
			<td style="text-align:right;padding-right:15px;">300,000.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">bank masqat</td>
			<td style="text-align:right;padding-right:15px;">16,200.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #000; border-top: 1px solid #000;">
			<th style="text-align:right">Total  Petty Cash & Banks:</th>
			<th style="text-align:right;padding-right:15px;">14,117,194.46&nbsp; Dr</th>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<th colspan="2" align="left" style="padding:3px; color:#7d7fc4; padding-left:30px;">0002. Customer/Receivables</th>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Aqeel Dubai</td>
			<td style="text-align:right;padding-right:15px;">915,455.83&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">counter sale</td>
			<td style="text-align:right;padding-right:15px;">186,168.71&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Awais khokher</td>
			<td style="text-align:right;padding-right:15px;">106,915.76&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">ANIQA SALEEM C/O CH UMAIR</td>
			<td style="text-align:right;padding-right:15px;">(12,864.00)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">MUHAMMAD MUBASHIR C/O ZAIN BUTT</td>
			<td style="text-align:right;padding-right:15px;">29,193.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Muhammad Umair</td>
			<td style="text-align:right;padding-right:15px;">2,493,950.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Demo Account</td>
			<td style="text-align:right;padding-right:15px;">123,166.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Test Company</td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Test Client</td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Test 2</td>
			<td style="text-align:right;padding-right:15px;">3,000.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Azeem Testing</td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Azeem Ticket Testing</td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Muhammad tayyab</td>
			<td style="text-align:right;padding-right:15px;">113,950.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">abdul wahab</td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Faisal Ahmed</td>
			<td style="text-align:right;padding-right:15px;">(665,100.00)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">naeem</td>
			<td style="text-align:right;padding-right:15px;">(15,000.00)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Mudassir Sb</td>
			<td style="text-align:right;padding-right:15px;">68,303.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">MUHAMMAD ABID C/O SHAKIR</td>
			<td style="text-align:right;padding-right:15px;">129,000.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">AL FEEL TRAVEL & TOURS</td>
			<td style="text-align:right;padding-right:15px;">(42,387.50)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Raheel</td>
			<td style="text-align:right;padding-right:15px;">22,500.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Waqar bhai</td>
			<td style="text-align:right;padding-right:15px;">43,200.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Update Account </td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Dollar A/C</td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">farheen gallelio</td>
			<td style="text-align:right;padding-right:15px;">(6,593.00)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Ibrahim </td>
			<td style="text-align:right;padding-right:15px;">(164,800.00)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">saqib</td>
			<td style="text-align:right;padding-right:15px;">492,679.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Rahim A Sirohey </td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">FAHAD ANWAR</td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Rahim </td>
			<td style="text-align:right;padding-right:15px;">(242,299.00)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">hASSAAN</td>
			<td style="text-align:right;padding-right:15px;">(290,500.00)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Alflah</td>
			<td style="text-align:right;padding-right:15px;">(8,343.01)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Umer Sabir</td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">NAEEM SHAHZAD</td>
			<td style="text-align:right;padding-right:15px;">743,601.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">SABIR UMER</td>
			<td style="text-align:right;padding-right:15px;">142,000.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">HASHIM ALI</td>
			<td style="text-align:right;padding-right:15px;">78,000.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Sea Links</td>
			<td style="text-align:right;padding-right:15px;">191,500.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Ahsan </td>
			<td style="text-align:right;padding-right:15px;">210,600.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">saqlain travel</td>
			<td style="text-align:right;padding-right:15px;">(70,000.00)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">ASLAM SB</td>
			<td style="text-align:right;padding-right:15px;">265,560.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Azeem Mir</td>
			<td style="text-align:right;padding-right:15px;">409,000.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">SABIR ALI</td>
			<td style="text-align:right;padding-right:15px;">561,700.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Superior</td>
			<td style="text-align:right;padding-right:15px;">(95,000.00)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Bling Travel </td>
			<td style="text-align:right;padding-right:15px;">26,500.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">safre madinah</td>
			<td style="text-align:right;padding-right:15px;">37,000.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Kalachi</td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">INAM TRAVEL AGENCY</td>
			<td style="text-align:right;padding-right:15px;">(23,834.00)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Muhammad Iqbal</td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Huzaifa ali</td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">B2B</td>
			<td style="text-align:right;padding-right:15px;">(830.00)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Tayyab S</td>
			<td style="text-align:right;padding-right:15px;">5,500.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">asad textile</td>
			<td style="text-align:right;padding-right:15px;">69,000.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">VJ</td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #000; border-top: 1px solid #000;">
			<th style="text-align:right">Total  Customer/Receivables:</th>
			<th style="text-align:right;padding-right:15px;">5,829,891.79&nbsp; Dr</th>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<th colspan="2" align="left" style="padding:3px; color:#7d7fc4; padding-left:30px;">0003. Security & Deposits</th>
		</tr><tr style="border-bottom:1px solid #000; border-top: 1px solid #000;">
			<th style="text-align:right">Total  Security & Deposits:</th>
			<th style="text-align:right;padding-right:15px;">Nil</th>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<th colspan="2" align="left" style="padding:3px; color:#7d7fc4; padding-left:30px;">0004. Advances</th>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">WH Tax</td>
			<td style="text-align:right;padding-right:15px;">14,625.20&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #000; border-top: 1px solid #000;">
			<th style="text-align:right">Total  Advances:</th>
			<th style="text-align:right;padding-right:15px;">14,625.20&nbsp; Dr</th>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<th colspan="2" align="left" style="padding:3px; color:#7d7fc4; padding-left:30px;">0005. Airlines</th>
		</tr><tr style="border-bottom:1px solid #000; border-top: 1px solid #000;">
			<th style="text-align:right">Total  Airlines:</th>
			<th style="text-align:right;padding-right:15px;">Nil</th>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<th colspan="2" align="left" style="padding:3px; color:#7d7fc4; padding-left:30px;">0006.  Employee</th>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Kashif Ghulam Nabi</td>
			<td style="text-align:right;padding-right:15px;">(18,000.00)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Muhammad Umair</td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Azeem Staff</td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Nouman Staff</td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #000; border-top: 1px solid #000;">
			<th style="text-align:right">Total   Employee:</th>
			<th style="text-align:right;padding-right:15px;">(18,000.00)&nbsp; Cr</th>
		</tr><tr style="border-top:1px solid #000; border-top: 1px solid #000;">
			<th style="text-align:right">Total  Current Assets</th>
			<th style="text-align:right;padding-right:15px;">19,943,711.45&nbsp; Dr</th>
		</tr><tr style="border-bottom:1px solid #000;">
			<th colspan="2" align="left" style="padding-left:20px;">002. Fixed Assets</th>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<th colspan="2" align="left" style="padding:3px; color:#7d7fc4; padding-left:30px;">0001. Fixed Assets</th>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Land & Building</td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Furniture & Fixtures</td>
			<td style="text-align:right;padding-right:15px;">60,100.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Computers & Hardwares</td>
			<td style="text-align:right;padding-right:15px;">200.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Electrical Instruments</td>
			<td style="text-align:right;padding-right:15px;">(1,220.00)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #000; border-top: 1px solid #000;">
			<th style="text-align:right">Total  Fixed Assets:</th>
			<th style="text-align:right;padding-right:15px;">59,080.00&nbsp; Dr</th>
		</tr><tr style="border-top:1px solid #000; border-top: 1px solid #000;">
			<th style="text-align:right">Total  Fixed Assets</th>
			<th style="text-align:right;padding-right:15px;">59,080.00&nbsp; Dr</th>
		</tr><tr style="border-bottom:1px solid #000;">
			<th colspan="2" align="left" style="padding-left:20px;">003. Acc Depreciation </th>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<th colspan="2" align="left" style="padding:3px; color:#7d7fc4; padding-left:30px;">0001. Acc Depreciation </th>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Acc Furniture & Fixtures</td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Acc Land & Building</td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Acc Computer & Hardware</td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Acc Electrical Instruments</td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #000; border-top: 1px solid #000;">
			<th style="text-align:right">Total  Acc Depreciation :</th>
			<th style="text-align:right;padding-right:15px;">Nil</th>
		</tr><tr style="border-top:1px solid #000; border-top: 1px solid #000;">
			<th style="text-align:right">Total  Acc Depreciation </th>
			<th style="text-align:right;padding-right:15px;">Nil</th>
		</tr><tr style="border-bottom:1px solid #000;">
			<th colspan="2" align="left" style="padding-left:20px;">004. testing</th>
		</tr><tr style="border-top:1px solid #000; border-top: 1px solid #000;">
			<th style="text-align:right">Total  testing</th>
			<th style="text-align:right;padding-right:15px;">Nil</th>
		</tr><tr style="border-bottom:1px solid #000;">
			<th colspan="2" align="left" style="padding-left:20px;">005. testing11</th>
		</tr><tr style="border-top:1px solid #000; border-top: 1px solid #000;">
			<th style="text-align:right">Total  testing11</th>
			<th style="text-align:right;padding-right:15px;">Nil</th>
		</tr><tr style="border-bottom: 3px double #000;">
			<th style="text-align:right;color:#7d7fc4">Total  Assets:</th>
			<th style="text-align:right;padding-right:15px;">20,002,791.45&nbsp; Dr</th>
		</tr>
		<tr>
    	<th colspan="2" align="left" style="padding-left:10px;">02. Liability</th>
    </tr><tr style="border-bottom:1px solid #000;">
			<th colspan="2" align="left" style="padding-left:20px;">001. Current Liablities</th>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<th colspan="2" align="left" style="padding:3px; color:#7d7fc4; padding-left:30px;">0001. Credit Cards</th>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">SCB PLATINIUM</td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #000; border-top: 1px solid #000;">
			<th style="text-align:right">Total  Credit Cards:</th>
			<th style="text-align:right;padding-right:15px;">Nil</th>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<th colspan="2" align="left" style="padding:3px; color:#7d7fc4; padding-left:30px;">0002. Payable & Vendors</th>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Saudi Airline</td>
			<td style="text-align:right;padding-right:15px;">(745,924.00)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Al-Rawia</td>
			<td style="text-align:right;padding-right:15px;">(2,689,333.00)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">BSP</td>
			<td style="text-align:right;padding-right:15px;">(470,277.00)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Soniya Travel </td>
			<td style="text-align:right;padding-right:15px;">(2,390,041.00)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Bukhari Travel </td>
			<td style="text-align:right;padding-right:15px;">(2,564,646.00)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Muhammad</td>
			<td style="text-align:right;padding-right:15px;">(72,000.00)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Muhammad Abdullah</td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">MUAHAMMAD ABID C/O ZAHID</td>
			<td style="text-align:right;padding-right:15px;">(1,048,200.00)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Karwane johar</td>
			<td style="text-align:right;padding-right:15px;">(2,812,400.00)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Test payable</td>
			<td style="text-align:right;padding-right:15px;">(195,835.00)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Lial o Nihr</td>
			<td style="text-align:right;padding-right:15px;">(19,421.00)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">AIR ARABIA</td>
			<td style="text-align:right;padding-right:15px;">(505.00)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Haroon Travels</td>
			<td style="text-align:right;padding-right:15px;">357,000.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">MUFAQIR</td>
			<td style="text-align:right;padding-right:15px;">(99,000.00)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">ALEX</td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Rahim A sirohey </td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">RAHIM AHMED SIROHEY</td>
			<td style="text-align:right;padding-right:15px;">(275,000.00)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Makkah hotel</td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Madina hotel</td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Compass Air Aviation </td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">IBIS</td>
			<td style="text-align:right;padding-right:15px;">0.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Alex</td>
			<td style="text-align:right;padding-right:15px;">(573,500.00)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Umair Sarwer</td>
			<td style="text-align:right;padding-right:15px;">10,000.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Cash Purchase</td>
			<td style="text-align:right;padding-right:15px;">45,870.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">1256</td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">1256</td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">MATCHLESS </td>
			<td style="text-align:right;padding-right:15px;">(453,440.00)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">FLY ETIMAD TRAVEL AND TOURS</td>
			<td style="text-align:right;padding-right:15px;">(311,600.00)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">dubai vendor</td>
			<td style="text-align:right;padding-right:15px;">(186,070.00)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">other cur vednor</td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">BURAQ TRAVELS</td>
			<td style="text-align:right;padding-right:15px;">(22,600.00)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Polani Travels</td>
			<td style="text-align:right;padding-right:15px;">(31,000.00)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Other Currency Vendor</td>
			<td style="text-align:right;padding-right:15px;">(4,900.00)&nbsp; Cr</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">SCB V.P</td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Air-india</td>
			<td style="text-align:right;padding-right:15px;">93,700.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #000; border-top: 1px solid #000;">
			<th style="text-align:right">Total  Payable & Vendors:</th>
			<th style="text-align:right;padding-right:15px;">(14,459,122.00)&nbsp; Cr</th>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<th colspan="2" align="left" style="padding:3px; color:#7d7fc4; padding-left:30px;">0003. Short Term Loans</th>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Al Rawia International Group</td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #000; border-top: 1px solid #000;">
			<th style="text-align:right">Total  Short Term Loans:</th>
			<th style="text-align:right;padding-right:15px;">Nil</th>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<th colspan="2" align="left" style="padding:3px; color:#7d7fc4; padding-left:30px;">0004. Short Term Liabilities </th>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">PST</td>
			<td style="text-align:right;padding-right:15px;">10,646.00&nbsp; Dr</td>
		</tr><tr style="border-bottom:1px solid #000; border-top: 1px solid #000;">
			<th style="text-align:right">Total  Short Term Liabilities :</th>
			<th style="text-align:right;padding-right:15px;">10,646.00&nbsp; Dr</th>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<th colspan="2" align="left" style="padding:3px; color:#7d7fc4; padding-left:30px;">0005. Third Party Agents</th>
		</tr><tr style="border-bottom:1px solid #000; border-top: 1px solid #000;">
			<th style="text-align:right">Total  Third Party Agents:</th>
			<th style="text-align:right;padding-right:15px;">Nil</th>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<th colspan="2" align="left" style="padding:3px; color:#7d7fc4; padding-left:30px;">0006. Hotel Vendors</th>
		</tr><tr style="border-bottom:1px solid #000; border-top: 1px solid #000;">
			<th style="text-align:right">Total  Hotel Vendors:</th>
			<th style="text-align:right;padding-right:15px;">Nil</th>
		</tr><tr style="border-top:1px solid #000; border-top: 1px solid #000;">
			<th style="text-align:right">Total  Current Liablities</th>
			<th style="text-align:right;padding-right:15px;">(14,448,476.00)&nbsp; Cr</th>
		</tr><tr style="border-bottom:1px solid #000;">
			<th colspan="2" align="left" style="padding-left:20px;">002. Long Term Liabilities</th>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<th colspan="2" align="left" style="padding:3px; color:#7d7fc4; padding-left:30px;">0001. Long Term Liabilities</th>
		</tr><tr style="border-bottom:1px solid #000; border-top: 1px solid #000;">
			<th style="text-align:right">Total  Long Term Liabilities:</th>
			<th style="text-align:right;padding-right:15px;">Nil</th>
		</tr><tr style="border-top:1px solid #000; border-top: 1px solid #000;">
			<th style="text-align:right">Total  Long Term Liabilities</th>
			<th style="text-align:right;padding-right:15px;">Nil</th>
		</tr><tr style="border-bottom: 3px double #000;">
			<th style="text-align:right;color:#7d7fc4">Total  Liability:</th>
			<th style="text-align:right;padding-right:15px;">(14,448,476.00)&nbsp; Cr</th>
		</tr>
		<tr>
    	<th colspan="2" align="left" style="padding-left:10px;">03. Equity</th>
    </tr><tr style="border-bottom:1px solid #000;">
			<th colspan="2" align="left" style="padding-left:20px;">001. Capital Account</th>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<th colspan="2" align="left" style="padding:3px; color:#7d7fc4; padding-left:30px;">0001. Sole Proprietor </th>
		</tr><tr style="border-bottom:1px solid #000; border-top: 1px solid #000;">
			<th style="text-align:right">Total  Sole Proprietor :</th>
			<th style="text-align:right;padding-right:15px;">Nil</th>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<th colspan="2" align="left" style="padding:3px; color:#7d7fc4; padding-left:30px;">0002. Partenship</th>
		</tr><tr style="border-bottom:1px solid #000; border-top: 1px solid #000;">
			<th style="text-align:right">Total  Partenship:</th>
			<th style="text-align:right;padding-right:15px;">Nil</th>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<th colspan="2" align="left" style="padding:3px; color:#7d7fc4; padding-left:30px;">0003. Retained Earnings  </th>
		</tr><tr style="border-bottom:1px solid #000; border-top: 1px solid #000;">
			<th style="text-align:right">Total  Retained Earnings  :</th>
			<th style="text-align:right;padding-right:15px;">Nil</th>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<th colspan="2" align="left" style="padding:3px; color:#7d7fc4; padding-left:30px;">0004. Unappropriated Profit</th>
		</tr><tr style="border-bottom:1px solid #ccc;">
			<td style="text-align:left;padding-left:60px;">Unappropriated Profit</td>
			<td style="text-align:right;padding-right:15px;">Nil</td>
		</tr><tr style="border-bottom:1px solid #000; border-top: 1px solid #000;">
			<th style="text-align:right">Total  Unappropriated Profit:</th>
			<th style="text-align:right;padding-right:15px;">(3,495,855.97)&nbsp; Cr</th>
		</tr><tr style="border-top:1px solid #000; border-top: 1px solid #000;">
			<th style="text-align:right">Total  Capital Account</th>
			<th style="text-align:right;padding-right:15px;">(3,495,855.97)&nbsp; Cr</th>
		</tr><tr style="border-bottom: 3px double #000;">
			<th style="text-align:right;color:#7d7fc4">Total  Equity:</th>
			<th style="text-align:right;padding-right:15px;">(3,495,855.97)&nbsp; Cr</th>
		</tr>    <tbody>
      <tr>
        <th style="padding: 2px; text-align:right;">Difference</th>
        <th style="padding: 2px;text-align: right;padding-right: 15px;">2,058,459.48&nbsp; Dr</th>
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
<!--===============================modal------------================--> 
<!-- The Modal -->
<div class="modal" id="myModal">
  <div class="modal-dialog">
    <div class="modal-content">
    <form id="form">
    	<!--<input type="hidden" name="df" value="">
		<input type="hidden" name="dt" value="">-->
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
		url:"email_script/email_balance_sheet",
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
