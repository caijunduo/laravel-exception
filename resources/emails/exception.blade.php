<!DOCTYPE html>
<html>
<head>
    <title>Exception Occurred</title>
</head>
<body style="font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; line-height: 1.6; color: #333; width: 100%; margin: 0; padding: 20px 10px;">
{{-- Header Section --}}
<div style="margin-bottom: 30px; border-bottom: 2px solid #e74c3c; padding-bottom: 20px;">
    <h1 style="color: #e74c3c; font-size: 24px; margin-bottom: 10px;">
        🚨 [{{ strtoupper(config('app.env')) }}][{{ config('app.name') }}] {{ $exception->getMessage() }}
    </h1>
    <p style="color: #666; font-size: 14px;">
        Occurred at: {{ now()->toDateTimeString() }}
    </p>
</div>

{{-- Exception Overview --}}
<div style="background: #f9f9f9; border: 1px solid #eee; border-radius: 5px; padding: 15px; margin-bottom: 20px;">
    <h2 style="font-size: 18px; color: #e74c3c; margin-bottom: 10px;">Exception Details</h2>
    <table style="width: 100%; border-collapse: collapse;">
        <tr>
            <td style="padding: 8px; width: 120px; font-weight: bold;">Message</td>
            <td style="padding: 8px;">{{ $exception->getMessage() }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; width: 120px; font-weight: bold;">Error Code</td>
            <td style="padding: 8px;">{{ $exception->getCode() ?: 'N/A' }}</td>
        </tr>
        <tr style="background-color: #f2f2f2;">
            <td style="padding: 8px; font-weight: bold;">File</td>
            <td style="padding: 8px;">{{ $exception->getFile() }}:{{ $exception->getLine() }}</td>
        </tr>
    </table>
</div>

{{-- Request Details --}}
<div style="background: #f9f9f9; border: 1px solid #eee; border-radius: 5px; padding: 15px; margin-bottom: 20px;">
    <h2 style="font-size: 18px; color: #e74c3c; margin-bottom: 10px;">Request Details</h2>
    <table style="width: 100%; border-collapse: collapse;">
        <tr>
            <td style="padding: 8px; width: 120px; font-weight: bold;">Method/URL</td>
            <td style="padding: 8px;">{{ request()->method() }} - {{ request()->fullUrl() }}</td>
        </tr>

        {{-- Headers 详细展示 --}}
        <tr style="background-color: #f2f2f2;">
            <td style="padding: 8px; font-weight: bold; vertical-align: top;">Headers</td>
            <td style="padding: 8px;">
                <table style="width: 100%; border-collapse: collapse;">
                    @foreach(request()->header() as $name => $values)
                        <tr style="{{ $loop->even ? 'background-color: #f8f8f8;' : '' }}">
                            <td style="padding: 4px; font-weight: 500; width: 30%;">{{ $name }}</td>
                            <td style="padding: 4px;">
                                @if(is_array($values))
                                    {{ implode(', ', $values) }}
                                @else
                                    {{ $values }}
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </table>
            </td>
        </tr>

        <tr>
            <td style="padding: 8px; font-weight: bold; vertical-align: top;">Input</td>
            <td style="padding: 8px;">
                <pre style="margin: 0; font-family: monospace;">{{ json_encode(request()->input(), JSON_PRETTY_PRINT) }}</pre>
            </td>
        </tr>
    </table>
</div>

{{-- Stack Trace --}}
<div style="background: #f9f9f9; border: 1px solid #eee; border-radius: 5px; padding: 15px;">
    <h2 style="font-size: 18px; color: #e74c3c; margin-bottom: 10px;">Stack Trace</h2>
    <pre style="background: white; padding: 10px; border-radius: 3px; overflow-x: auto;
              font-family: 'Courier New', monospace; font-size: 12px; line-height: 1.4;
              white-space: pre-wrap; word-wrap: break-word;">{{ $exception->getTraceAsString() }}</pre>
</div>

{{-- Footer --}}
<div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee; color: #666; font-size: 12px;">
    <p>Server: {{ php_uname() }}<br>
        PHP Version: {{ phpversion() }} | Laravel Version: {{ app()->version() }}</p>
</div>
</body>
</html>
