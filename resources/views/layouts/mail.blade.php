<!DOCTYPE html>
<html lang="en">
	<head>
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta charset="UTF-8">
		<title>{{ config('app.name') }}</title>
	</head>
	<body>
    <!--[if mso]>
 <center>
 <table><tr><td width="600" border="1">
<![endif]-->

    <div style="max-width:600px; margin:0 auto;">
		<table cellpadding="0" cellspacing="0" width="100%">
			<tr>
				<td width="2%">&nbsp;</td>
				<td width="96%">
					<table cellpadding="0" cellspacing="0" width="100%">
						<tr>
							<td valign="middle" width="20%">
								<img src="http://rl.vitaplus.com/images/Vita_Plus_Logo_0.png" width="100%">
							</td>
							<td width="3%"></td>
							<td valign="middle" width="77%">
								<h2><font size="4" color="#0A3359"><span style="color:#0A3359;font-size:18px;">{{ config('app.name') }}</span></font></h2>
							</td>
						</tr>
					</table>
				</td>
				<td width="2%">&nbsp;</td>
			</tr>
			<tr><td colspan="3" bgcolor="#0A3359" height="5"></td></tr>
			<tr><td colspan="3" height="15"></td></tr>
			<tr>
				<td width="2%">&nbsp;</td>
				<td width="96%">
					<h3><font size="3" color="#0A3359"><span style="color:#0A3359;font-size:16px;">@yield('title')</span></font></h3>
				</td>
				<td width="2%">&nbsp;</td>
			</tr>
			<tr><td colspan="3" height="15"></td></tr>
			<tr>
				<td width="2%">&nbsp;</td>
				<td width="96%">
					@yield('content')
				</td>
				<td width="2%">&nbsp;</td>
			</tr>
			@if(isset($link) && !empty($link))
			<tr>
				<td width="2%">&nbsp;</td>
				<td width="96%">
					<p style="text-align:center" align="middle"><a href="{{ $link }}" style="display:inline-block;padding:10px 16px;border-radius:4px;background-color:#0A3359;color:#fff;text-decoration:none;font-size:15px;">@yield('buttontext')</a></p>
					<p>{{ trans('email.linktrouble') }}</p>
					<p>{{ $link }}</p>
				</td>
				<td width="2%">&nbsp;</td>
			</tr>
			@endif
			<tr><td colspan="3" height="15">&nbsp;</td></tr>
			<tr><td colspan="3" bgcolor="#0A3359" height="2"></td></tr>
			<tr><td colspan="3" height="15"></td></tr>
			<tr>
				<td width="2%">&nbsp;</td>
				<td width="96%">
					<p><font size="1" color="#0A3359"><span style="color:#0A3359;font-size:10px;">{{ trans('email.footer') }}</span></font></p>
				</td>
				<td width="2%">&nbsp;</td>
			</tr>
		</table>
    </div><!--[if mso]>
 </td></tr></table>
 </center>
<![endif]-->
	</body>
</html>