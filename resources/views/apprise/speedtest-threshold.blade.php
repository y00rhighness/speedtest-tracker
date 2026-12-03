A new speedtest on **{{ config('app.name') }}** was completed using **{{ $service }}** on **{{ $isp }}** but a threshold was breached
### Failed Metrics
@foreach ($metrics as $item)
- **{{ $item['name'] }}**
  - **Threshold:** {{ $item['threshold'] }} | **Actual:** {{ $item['value'] }}
@endforeach
### Server Information
- **Server:** {{ $serverName }} (ID: {{ $serverId }})
- **ISP:** {{ $isp }}
### Links
@filled($speedtest_url)
- [View shared result]({{ $speedtest_url }})
@endfilled
- [View Dashboard]({{ $url }})
