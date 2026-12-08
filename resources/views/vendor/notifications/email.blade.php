<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
	<title>{{ config('app.name') }}</title>

</head>
	<body>
		<table cellpadding="0" cellspacing="0" width="100%" style="max-width:600px;">
			<tr>
				<td width="2%">&nbsp;</td>
				<td>
					<table cellpadding="0" cellspacing="0" width="100%">
						<tr>
							<td valign="middle" width="20%">
								<img src="http://rl.vitaplus.com/images/Vita_Plus_Logo_1.png" width="100%">
							</td>
							<td width="3%"></td>
							<td valign="middle">
								<h2><font size="4" color="#0A3359"><span style="color:#0A3359;font-size:18px;">{{ config('app.name') }}</span></font></h2>
							</td>
						</tr>
					</table>
				</td>
				<td width="2%">&nbsp;</td>
			</tr>
			<tr><td colspan="3" bgcolor="#0A3359" height="5"></td></tr>
			<tr><td colspan="3" height="15"></td></tr>
			@if (! empty($greeting))
				<tr>
					<td width="2%">&nbsp;</td>
					<td>
						<h3><font size="3" color="#0A3359"><span style="color:#0A3359;font-size:16px;">{{ $greeting }}</span></font></h3>
					</td>
					<td width="2%">&nbsp;</td>
				</tr>
				<tr><td colspan="3" height="15"></td></tr>
			@else
				@if ($level == 'error')
					<tr>
						<td width="2%">&nbsp;</td>
						<td>
							<h3><font size="3" color="#0A3359"><span style="color:#0A3359;font-size:16px;">Error!</span></font></h3>
						</td>
						<td width="2%">&nbsp;</td>
					</tr>
					<tr><td colspan="3" height="15"></td></tr>
				@endif
			@endif
			<tr>
				<td width="2%">&nbsp;</td>
				<td>
                    <!-- Intro -->
                    @foreach ($introLines as $line)
                        <p>{{ $line }}</p>
                    @endforeach
				</td>
				<td width="2%">&nbsp;</td>
			</tr>
			@if (isset($actionText))
				<tr>
					<td width="2%">&nbsp;</td>
					<td>
						<p style="text-align:center" align="middle"><a href="{{ $actionUrl }}" style="display:inline-block;padding:10px 16px;border-radius:4px;background-color:#0A3359;color:#fff;text-decoration:none;font-size:15px;">{{ $actionText }}</a></p>
						<p>{{ trans('email.linktrouble') }}</p>
						<p>{{ $actionUrl }}</p>
					</td>
					<td width="2%">&nbsp;</td>
				</tr>
			@endif
			<tr>
				<td width="2%">&nbsp;</td>
				<td>
                    <!-- Outro -->
                    @foreach ($outroLines as $line)
                        <p>{{ $line }}</p>
                    @endforeach
				</td>
				<td width="2%">&nbsp;</td>
			</tr>
			<tr><td colspan="3" bgcolor="#0A3359" height="2"></td></tr>
			<tr><td colspan="3" height="15"></td></tr>
			<tr>
				<td width="2%">&nbsp;</td>
				<td>
					<p><font size="1" color="#0A3359"><span style="color:#0A3359;font-size:10px;">{{ trans('email.footer') }}</span></font></p>
				</td>
				<td width="2%">&nbsp;</td>
			</tr>
		</table>
	</body>
</html>
